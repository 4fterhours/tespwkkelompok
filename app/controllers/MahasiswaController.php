<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Constants.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Helper.php';
require_once __DIR__ . '/../core/Uploader.php';
require_once __DIR__ . '/../models/ReportModel.php';
require_once __DIR__ . '/../models/FacilityItemModel.php';
require_once __DIR__ . '/../models/MasterDataModel.php';

/**
 * Mahasiswa page controller.
 * Handles: report creation (store_report).
 */
final class MahasiswaController
{
    private const MAX_PHOTOS = 5;
    private const IDEMPOTENCY_KEY = 'report_idempotency';

    public function handle(): void
    {
        if (!Auth::check()) {
            Helper::redirect('pages/auth/login.php');
            return;
        }

        if (!Auth::hasRole(ROLE_MAHASISWA)) {
            Helper::flash('error', 'Halaman ini hanya untuk mahasiswa.');
            Helper::redirect('pages/auth/login.php');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'store_report') {
                $this->storeReport();
            }
        }
    }

    private function storeReport(): void
    {
        try {
            Helper::requireCsrf($_POST['csrf_token'] ?? null);
        } catch (RuntimeException $e) {
            Helper::flash('error', $e->getMessage());
            Helper::redirect('pages/mahasiswa/buat-laporan.php');
            return;
        }

        $idempotencyToken = (string)($_POST['idempotency_token'] ?? '');
        if ($idempotencyToken === '' || !$this->validateIdempotency($idempotencyToken)) {
            Helper::flash('error', 'Permintaan tidak valid atau sudah diproses. Silakan muat ulang halaman.');
            Helper::redirect('pages/mahasiswa/buat-laporan.php');
            return;
        }

        $idBarang = (int)($_POST['id_barang'] ?? 0);
        $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));
        $prioritas = (string)($_POST['prioritas'] ?? 'sedang');

        if ($idBarang <= 0) {
            Helper::flash('error', 'Barang fasilitas wajib dipilih.');
            Helper::redirect('pages/mahasiswa/buat-laporan.php');
            return;
        }

        if ($deskripsi === '') {
            Helper::flash('error', 'Deskripsi kerusakan wajib diisi.');
            Helper::redirect('pages/mahasiswa/buat-laporan.php');
            return;
        }

        if (strlen($deskripsi) > 2000) {
            Helper::flash('error', 'Deskripsi terlalu panjang (maksimal 2000 karakter).');
            Helper::redirect('pages/mahasiswa/buat-laporan.php');
            return;
        }

        if (!in_array($prioritas, PRIORITAS_LIST, true)) {
            Helper::flash('error', 'Prioritas tidak valid.');
            Helper::redirect('pages/mahasiswa/buat-laporan.php');
            return;
        }

        $itemModel = new FacilityItemModel();
        $item = $itemModel->find($idBarang);
        if (!$item || (int)$item['status_aktif'] !== 1) {
            Helper::flash('error', 'Barang fasilitas tidak valid atau tidak aktif.');
            Helper::redirect('pages/mahasiswa/buat-laporan.php');
            return;
        }

        $totalFiles = 0;
        if (isset($_FILES['photos']) && is_array($_FILES['photos']['name'])) {
            foreach ($_FILES['photos']['error'] as $error) {
                if ($error !== UPLOAD_ERR_NO_FILE) {
                    $totalFiles++;
                }
            }
        }

        if ($totalFiles > self::MAX_PHOTOS) {
            Helper::flash('error', 'Maksimal ' . self::MAX_PHOTOS . ' foto. Jumlah foto melebihi batas.');
            Helper::redirect('pages/mahasiswa/buat-laporan.php');
            return;
        }

        if (isset($_FILES['photos']) && is_array($_FILES['photos']['name'])) {
            foreach ($_FILES['photos']['error'] as $error) {
                if ($error !== UPLOAD_ERR_OK && $error !== UPLOAD_ERR_NO_FILE) {
                    Helper::flash('error', 'Terjadi kesalahan pada salah satu file yang diunggah. Silakan coba lagi.');
                    Helper::redirect('pages/mahasiswa/buat-laporan.php');
                    return;
                }
            }
        }

        $photos = [];
        if (isset($_FILES['photos']) && is_array($_FILES['photos']['name'])) {
            $uploader = new Uploader();
            foreach ($_FILES['photos']['name'] as $index => $name) {
                if ($_FILES['photos']['error'][$index] !== UPLOAD_ERR_OK) {
                    continue;
                }
                $fileData = [
                    'name'     => $name,
                    'type'     => $_FILES['photos']['type'][$index],
                    'tmp_name' => $_FILES['photos']['tmp_name'][$index],
                    'error'    => $_FILES['photos']['error'][$index],
                    'size'     => $_FILES['photos']['size'][$index],
                ];
                try {
                    $path = $uploader->store($fileData);
                    $photos[] = $path;
                } catch (InvalidArgumentException|RuntimeException $e) {
                    foreach ($photos as $photo) {
                        Uploader::delete($photo);
                    }
                    Helper::flash('error', 'Gagal mengunggah foto: ' . $e->getMessage());
                    Helper::redirect('pages/mahasiswa/buat-laporan.php');
                    return;
                } catch (Throwable $e) {
                    foreach ($photos as $photo) {
                        Uploader::delete($photo);
                    }
                    error_log('[MAHASISWA] upload unexpected error: ' . $e->getMessage());
                    Helper::flash('error', 'Terjadi kesalahan tak terduga saat mengunggah foto. Silakan coba lagi.');
                    Helper::redirect('pages/mahasiswa/buat-laporan.php');
                    return;
                }
            }
        }

        $reportModel = new ReportModel();
        try {
            $idLaporan = $reportModel->create(
                [
                    'id_pelapor'  => Auth::id(),
                    'id_barang'   => $idBarang,
                    'id_lokasi'   => (int)$item['id_lokasi'],
                    'deskripsi'   => $deskripsi,
                    'prioritas'   => $prioritas,
                ],
                $photos
            );
        } catch (Throwable $e) {
            foreach ($photos as $photo) {
                Uploader::delete($photo);
            }
            error_log('[MAHASISWA] create report failed: ' . $e->getMessage());
            Helper::flash('error', 'Gagal membuat laporan. Silakan coba lagi atau hubungi administrator.');
            Helper::redirect('pages/mahasiswa/buat-laporan.php');
            return;
        }

        $this->consumeIdempotency($idempotencyToken);
        $report = $reportModel->find($idLaporan);
        $kodeLaporan = $report && isset($report['kode_laporan']) ? $report['kode_laporan'] : '-';
        Helper::flash('success', 'Laporan berhasil dibuat dengan kode ' . $kodeLaporan);
        Helper::redirect('pages/mahasiswa/riwayat-laporan.php');
    }

    private function validateIdempotency(string $token): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return false;
        }
        $stored = $_SESSION[self::IDEMPOTENCY_KEY] ?? null;
        return is_string($stored) && hash_equals($stored, $token);
    }

    private function consumeIdempotency(string $token): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            unset($_SESSION[self::IDEMPOTENCY_KEY]);
        }
    }

    public static function generateIdempotencyToken(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            Auth::start();
        }
        $token = bin2hex(random_bytes(32));
        $_SESSION[self::IDEMPOTENCY_KEY] = $token;
        return $token;
    }
}