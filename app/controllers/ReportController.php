<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Constants.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../core/Helper.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Uploader.php';
require_once __DIR__ . '/../models/ReportModel.php';
require_once __DIR__ . '/../models/FacilityItemModel.php';

/**
 * Handler pengiriman laporan baru oleh Mahasiswa.
 *
 * Satu aksi POST: store_report.
 *
 * Alur penanganan:
 * 1. RBAC Mahasiswa (Auth::guard).
 * 2. Deteksi body yang melebihi post_max_size (POST/FILES kosong).
 * 3. Validasi CSRF.
 * 4. Validasi input server-side (deskripsi, ID barang, foto).
 * 5. Validasi barang aktif via FacilityItemModel (anti manipulasi request);
 *    id_lokasi diambil dari database, bukan dari klien.
 * 6. Upload foto lewat Uploader (MIME asli, ukuran, nama file aman).
 * 7. Simpan laporan + relasi foto + riwayat awal dalam transaksi
 *    (ReportModel::create). Bila gagal, file foto yang sudah tersimpan
 *    dihapus agar tidak ada artefak yang tidak konsisten.
 * 8. Post/Redirect/Get dengan flash message.
 */
final class ReportController
{
    private ReportModel $reports;

    private FacilityItemModel $items;

    private string $redirectTarget = '/pages/mahasiswa/buat-laporan.php';

    public function __construct(
        ?ReportModel $reports = null,
        ?FacilityItemModel $items = null
    ) {
        $this->reports = $reports ?? new ReportModel();
        $this->items = $items ?? new FacilityItemModel();
    }

    /**
     * Dispatch aksi POST modul Mahasiswa untuk pengiriman laporan.
     */
    public function handle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Helper::redirect('/pages/mahasiswa/buat-laporan.php');
        }

        $user = Auth::guard([ROLE_MAHASISWA]);

        // post_max_size terlampaui: PHP mengosongkan $_POST dan $_FILES.
        $contentLength = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
        if ($_POST === [] && $_FILES === [] && $contentLength > 0) {
            Helper::flash(
                'error',
                'Ukuran data yang dikirim melebihi batas server. Kurangi jumlah atau ukuran foto, lalu coba lagi.',
                'error'
            );
            Helper::redirect('/pages/mahasiswa/buat-laporan.php');
        }

        $csrfToken = $_POST['csrf_token'] ?? null;
        if (!is_string($csrfToken) || !Helper::verifyCsrf($csrfToken)) {
            Helper::flash('error', 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.', 'error');
            Helper::redirect('/pages/mahasiswa/buat-laporan.php');
        }

        $action = (string) ($_POST['action'] ?? '');

        try {
            match ($action) {
                'store_report' => $this->storeReport($user),
                default => throw new InvalidArgumentException('Aksi tidak dikenal.'),
            };
        } catch (PDOException $exception) {
            error_log('[REPORT] ' . $exception->getMessage());
            Helper::flash('error', 'Laporan gagal disimpan karena gangguan sistem. Silakan coba lagi.', 'error');
        } catch (InvalidArgumentException | RuntimeException $exception) {
            Helper::flash('error', $exception->getMessage(), 'error');
        } catch (Throwable $exception) {
            error_log('[REPORT] ' . $exception->getMessage());
            Helper::flash('error', 'Terjadi kesalahan. Silakan coba lagi.', 'error');
        }

        Helper::redirect($this->redirectTarget);
    }

    /**
     * Validasi input + simpan laporan beserta foto bukti.
     *
     * @param array<string, mixed> $user User aktif dari Auth::guard().
     * @throws InvalidArgumentException|RuntimeException|Throwable
     */
    private function storeReport(array $user): void
    {
        $idUser = (int) ($user['id_user'] ?? 0);
        if ($idUser < 1) {
            throw new InvalidArgumentException('Sesi Anda tidak valid. Silakan masuk kembali.');
        }

        // ---------------------------------------------------------- Deskripsi
        $rawDeskripsi = $_POST['deskripsi'] ?? '';
        if (!is_string($rawDeskripsi)) {
            throw new InvalidArgumentException('Deskripsi kerusakan tidak valid.');
        }

        $deskripsi = trim($rawDeskripsi);
        if ($deskripsi === '') {
            throw new InvalidArgumentException('Deskripsi kerusakan wajib diisi.');
        }
        if (preg_match('//u', $deskripsi) !== 1) {
            throw new InvalidArgumentException('Deskripsi kerusakan harus teks UTF-8 yang valid.');
        }
        // reports.deskripsi bertipe TEXT (maksimal 65.535 byte).
        if (strlen($deskripsi) > 65535) {
            throw new InvalidArgumentException('Deskripsi kerusakan maksimal 65.535 byte.');
        }

        // ------------------------------------------------------------- Barang
        $rawIdBarang = $_POST['id_barang'] ?? '';
        if (!is_string($rawIdBarang) && !is_int($rawIdBarang)) {
            throw new InvalidArgumentException('Barang tidak valid.');
        }

        $idBarang = filter_var(
            $rawIdBarang,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($idBarang === false) {
            throw new InvalidArgumentException('Barang tidak valid. Pilih barang dari daftar fasilitas.');
        }
        $idBarang = (int) $idBarang;

        // Barang harus aktif pada view v_fasilitas (barang + jenis + kategori aktif).
        $catalogItem = $this->items->findFromCatalog($idBarang);
        if ($catalogItem === null) {
            throw new InvalidArgumentException('Barang tidak ditemukan atau sudah tidak aktif.');
        }

        $item = $this->items->find($idBarang);
        if ($item === null || (int) ($item['status_aktif'] ?? 0) !== 1) {
            throw new InvalidArgumentException('Barang tidak ditemukan atau sudah tidak aktif.');
        }

        // Lokasi diambil dari database, bukan dari input klien.
        $idLokasi = (int) ($item['id_lokasi'] ?? 0);
        if ($idLokasi < 1) {
            throw new InvalidArgumentException('Lokasi barang tidak valid.');
        }

        // -------------------------------------------------------------- Foto
        $files = $_FILES['photos'] ?? null;
        if (!is_array($files)) {
            throw new InvalidArgumentException('Foto bukti wajib diunggah (minimal 1 foto).');
        }

        // Uploader memvalidasi MIME asli (finfo), ukuran, dan nama file aman.
        // storeMany membersihkan file yang sudah tersimpan bila ada kegagalan.
        $storedPaths = Uploader::storeMany($files);

        if ($storedPaths === []) {
            throw new InvalidArgumentException('Foto bukti wajib diunggah (minimal 1 foto).');
        }

        // ------------------------------------------- Simpan dalam transaksi
        try {
            $this->reports->create([
                'id_pelapor' => $idUser,
                'id_barang'   => $idBarang,
                'id_lokasi'   => $idLokasi,
                'deskripsi'   => $deskripsi,
            ], $storedPaths);
        } catch (Throwable $exception) {
            // Transaksi database dibatalkan oleh model; hapus file foto
            // agar tidak ada artefak yatim di folder unggahan.
            foreach ($storedPaths as $path) {
                Uploader::delete((string) $path);
            }
            throw $exception;
        }

        $this->redirectTarget = '/pages/mahasiswa/riwayat-laporan.php';
        Helper::flash(
            'success',
            'Laporan berhasil dikirim. Pantau perkembangannya melalui menu Riwayat Laporan.',
            'success'
        );
    }
}
