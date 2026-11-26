# Tambahan Desain: Daftar Laporan Petugas

## Desktop
```html
<!-- Kode hasil ekspor Stitch -->

<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "tertiary-container": "#605c57", "secondary": "#76583e", "primary-fixed": "#ffdcc3", "status-error-border": "#EED4D1", "on-surface-variant": "#4f453d", "primary": "#5c3f28", "on-tertiary": "#ffffff", "on-primary-container": "#f9ceae", "secondary-fixed": "#ffdcc0", "status-completed-text": "#356B4D", "primary-fixed-dim": "#e8be9f", "on-primary-fixed": "#2c1604", "status-verified-text": "#315E82", "error": "#ba1a1a", "surface-tint": "#78583f", "grid-line": "#EDE9E3", "on-background": "#1b1c1c", "surface-container-lowest": "#ffffff", "on-error": "#ffffff", "status-error-text": "#A4433A", "tertiary-fixed-dim": "#ccc5bf", "inverse-on-surface": "#f3f0ef", "on-secondary-container": "#795b40", "tertiary-fixed": "#e8e1da", "error-container": "#ffdad6", "surface-muted": "#F1EFEB", "outline-variant": "#d3c3ba", "on-primary": "#ffffff", "text-secondary": "#69645E", "surface-variant": "#e4e2e1", "status-verified-border": "#D4E2EF", "tertiary": "#484540", "on-tertiary-fixed-variant": "#4a4641", "on-error-container": "#93000a", "text-muted": "#89837B", "on-primary-fixed-variant": "#5e4029", "surface-dim": "#dcd9d9", "on-secondary-fixed": "#2b1703", "surface": "#FFFFFF", "canvas": "#F7F6F3", "inverse-surface": "#303030", "surface-container-low": "#f6f3f2", "primary-container": "#76563d", "background": "#fcf9f8", "surface-container": "#f0eded", "status-error-bg": "#F8EAE8", "status-waiting-text": "#8A5A13", "inverse-primary": "#e8be9f", "status-waiting-border": "#F0DDAF", "status-processing-bg": "#F1ECF8", "on-surface": "#1b1c1c", "on-secondary": "#ffffff", "outline": "#81756c", "status-processing-border": "#E0D7EF", "surface-bright": "#fcf9f8", "on-tertiary-container": "#dbd5ce", "status-verified-bg": "#EAF1F7", "surface-container-high": "#eae7e7", "status-waiting-bg": "#FBF1DD", "border": "#E5E0D9", "status-completed-border": "#D3E6D9", "on-tertiary-fixed": "#1e1b17", "secondary-fixed-dim": "#e6bf9e", "status-processing-text": "#68518B", "on-secondary-fixed-variant": "#5c4128", "secondary-container": "#fed5b3", "status-completed-bg": "#E9F3EC", "surface-container-highest": "#e4e2e1" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "space-md": "1rem", "space-sm": "0.5rem", "space-xs": "0.25rem", "gutter-desktop": "1.5rem", "margin": "1rem", "margin-desktop": "2rem", "space-xl": "2rem", "gutter": "1rem", "space-lg": "1.5rem" }, "fontFamily": { "headline-lg": ["Plus Jakarta Sans"], "caption": ["Plus Jakarta Sans"], "body-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-mobile": ["Plus Jakarta Sans"], "label-sm": ["Plus Jakarta Sans"], "display": ["Plus Jakarta Sans"], "body-strong": ["Plus Jakarta Sans"] }, "fontSize": { "headline-lg": ["20px", { "lineHeight": "28px", "letterSpacing": "-0.01em", "fontWeight": "600" }], "caption": ["12px", { "lineHeight": "16px", "fontWeight": "400" }], "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }], "headline-sm": ["16px", { "lineHeight": "24px", "fontWeight": "600" }], "label-md": ["13px", { "lineHeight": "18px", "fontWeight": "600" }], "display-mobile": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "label-sm": ["12px", { "lineHeight": "16px", "fontWeight": "600" }], "display": ["28px", { "lineHeight": "36px", "letterSpacing": "-0.02em", "fontWeight": "700" }], "body-strong": ["14px", { "lineHeight": "20px", "fontWeight": "500" }] } } } };</script></head><body class="bg-canvas font-body-md text-body-md text-on-surface antialiased"><aside class="fixed left-0 top-0 h-full w-64 bg-surface z-50 flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="flex flex-col"><div class="h-16 px-space-md flex items-center gap-space-sm"><div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center text-on-primary font-headline-sm text-headline-sm font-bold">S</div><div class="flex flex-col min-w-0"><span class="font-headline-sm text-headline-sm font-bold text-on-surface tracking-tight leading-tight truncate">SIPERUSAK</span><span class="font-caption text-caption text-text-muted truncate">Portal Petugas Sarpras</span></div></div><div class="px-space-md py-space-sm"><nav class="flex flex-col gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-body-strong"><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-muted hover:text-on-surface transition-colors" data-path="dashboard" href="#"><span class="material-symbols-outlined text-[20px]">dashboard</span><span class="font-body-md text-body-md">Dashboard</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-muted hover:text-on-surface transition-colors" data-path="data-barang" href="#"><span class="material-symbols-outlined text-[20px]">inventory_2</span><span class="font-body-md text-body-md">Data Barang</span></a><a aria-current="page" class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg transition-colors bg-primary-container text-on-primary font-body-strong" data-path="daftar-laporan" href="#"><span class="material-symbols-outlined text-[20px]">assignment</span><span class="font-body-md text-body-md">Daftar Laporan</span></a><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-muted hover:text-on-surface transition-colors" data-path="profil" href="#"><span class="material-symbols-outlined text-[20px]">person</span><span class="font-body-md text-body-md">Profil</span></a></nav></div></div><div class="p-space-md"><a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant hover:bg-surface-muted hover:text-on-surface transition-colors" data-path="bantuan-teknis" href="#"><span class="material-symbols-outlined text-[20px]">help_outline</span><span class="font-body-md text-body-md">Bantuan Teknis</span></a></div></aside><div class="pl-64"><header class="fixed top-0 left-64 right-0 h-16 bg-surface/90 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-16 w-full px-space-lg flex items-center justify-between"><div class="flex items-center gap-space-xs font-body-md text-body-md"><span class="text-text-muted">Portal Petugas</span><span class="text-text-muted font-caption text-caption">/</span><span class="font-body-strong text-body-strong text-on-surface">Daftar Laporan</span></div><div class="flex items-center gap-space-md"><button aria-label="Notifikasi" class="w-9 h-9 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-muted transition-colors relative"><span class="material-symbols-outlined text-[20px]">notifications</span><span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-primary-container"></span></button><div class="flex items-center gap-space-sm"><div class="flex flex-col text-right"><span class="font-body-strong text-body-strong text-on-surface leading-tight">Bambang Sudarsono, S.T.</span><span class="font-caption text-caption text-text-muted leading-tight">NIP: 198204152010121002 • Teknisi Sarpras</span></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></div></header><main class="relative pt-16 min-h-screen bg-canvas w-full px-space-lg py-space-lg"><div class="flex flex-col w-full gap-space-lg">
<!-- Header Section with Blueprint Texture & Quick Actions -->
<div class="relative bg-surface rounded-xl p-space-lg shadow-sm overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<!-- Subtle Blueprint Decorative Grid -->
<div class="absolute inset-0 opacity-[0.035] pointer-events-none" style="background-image: linear-gradient(to right, #484540 1px, transparent 1px), linear-gradient(to bottom, #484540 1px, transparent 1px); background-size: 24px 24px;"></div>
<div class="relative z-10 flex flex-col max-w-3xl">
<div class="flex items-center gap-space-xs text-text-muted font-label-sm text-label-sm uppercase tracking-wider mb-1">
<span class="inline-block w-2 h-2 rounded-full bg-primary-container"></span>
<span>SIPERUSAK • Modul Disposisi Kerusakan</span>
</div>
<h1 class="font-display text-display text-on-surface tracking-tight">Daftar Laporan</h1>
<p class="font-body-md text-body-md text-text-secondary mt-1 leading-relaxed">
        Kelola antrean dan pantau seluruh laporan kerusakan fasilitas kampus yang masuk dari mahasiswa untuk ditindaklanjuti secara teknis.
      </p>
</div>
<div class="relative z-10 flex items-center gap-space-sm self-start md:self-auto shrink-0">
<button class="h-[42px] px-space-md bg-surface-muted hover:bg-surface-variant text-on-surface font-body-strong text-body-strong rounded-lg flex items-center gap-space-xs transition-colors shadow-sm" onclick="window.print()" title="Cetak Antrean Tugas">
<span class="material-symbols-outlined text-[18px]">print</span>
<span>Cetak Rekap</span>
</button>
<button class="h-[42px] px-space-md bg-primary-container hover:bg-primary text-on-primary font-body-strong text-body-strong rounded-lg flex items-center gap-space-xs transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px]">sync</span>
<span>Perbarui Data</span>
</button>
</div>
</div>
<!-- Metric Summary Cards -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-space-sm">
<!-- Card 1: Total Laporan -->
<div class="bg-surface rounded-xl p-space-md shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex items-center justify-between">
<span class="font-caption text-caption uppercase text-text-muted font-semibold tracking-wider">Total Masuk</span>
<span class="w-7 h-7 rounded-lg bg-surface-muted flex items-center justify-center text-text-secondary">
<span class="material-symbols-outlined text-[16px]">folder_open</span>
</span>
</div>
<div class="mt-space-sm">
<div class="font-display text-display text-on-surface leading-none">38</div>
<p class="font-caption text-caption text-text-muted mt-1 truncate">Laporan tercatat</p>
</div>
</div>
<!-- Card 2: Menunggu -->
<div class="bg-surface rounded-xl p-space-md shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow border-l-4" style="border-left-color: #8A5A13;">
<div class="flex items-center justify-between">
<span class="font-caption text-caption uppercase text-status-waiting-text font-semibold tracking-wider">Menunggu</span>
<span class="w-7 h-7 rounded-lg bg-status-waiting-bg text-status-waiting-text flex items-center justify-center">
<span class="material-symbols-outlined text-[16px]">hourglass_top</span>
</span>
</div>
<div class="mt-space-sm">
<div class="font-display text-display text-status-waiting-text leading-none">5</div>
<p class="font-caption text-caption text-text-muted mt-1 truncate">Antrean verifikasi</p>
</div>
</div>
<!-- Card 3: Diverifikasi -->
<div class="bg-surface rounded-xl p-space-md shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow border-l-4" style="border-left-color: #315E82;">
<div class="flex items-center justify-between">
<span class="font-caption text-caption uppercase text-status-verified-text font-semibold tracking-wider">Diverifikasi</span>
<span class="w-7 h-7 rounded-lg bg-status-verified-bg text-status-verified-text flex items-center justify-center">
<span class="material-symbols-outlined text-[16px]">fact_check</span>
</span>
</div>
<div class="mt-space-sm">
<div class="font-display text-display text-status-verified-text leading-none">7</div>
<p class="font-caption text-caption text-text-muted mt-1 truncate">Siap ditindak</p>
</div>
</div>
<!-- Card 4: Diproses -->
<div class="bg-surface rounded-xl p-space-md shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow border-l-4" style="border-left-color: #68518B;">
<div class="flex items-center justify-between">
<span class="font-caption text-caption uppercase text-status-processing-text font-semibold tracking-wider">Diproses</span>
<span class="w-7 h-7 rounded-lg bg-status-processing-bg text-status-processing-text flex items-center justify-center">
<span class="material-symbols-outlined text-[16px]">engineering</span>
</span>
</div>
<div class="mt-space-sm">
<div class="font-display text-display text-status-processing-text leading-none">8</div>
<p class="font-caption text-caption text-text-muted mt-1 truncate">Penanganan teknisi</p>
</div>
</div>
<!-- Card 5: Selesai -->
<div class="bg-surface rounded-xl p-space-md shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow border-l-4" style="border-left-color: #356B4D;">
<div class="flex items-center justify-between">
<span class="font-caption text-caption uppercase text-status-completed-text font-semibold tracking-wider">Selesai</span>
<span class="w-7 h-7 rounded-lg bg-status-completed-bg text-status-completed-text flex items-center justify-center">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
</span>
</div>
<div class="mt-space-sm">
<div class="font-display text-display text-status-completed-text leading-none">16</div>
<p class="font-caption text-caption text-text-muted mt-1 truncate">Tuntas terpasang</p>
</div>
</div>
<!-- Card 6: Ditolak -->
<div class="bg-surface rounded-xl p-space-md shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow border-l-4" style="border-left-color: #A4433A;">
<div class="flex items-center justify-between">
<span class="font-caption text-caption uppercase text-status-error-text font-semibold tracking-wider">Ditolak</span>
<span class="w-7 h-7 rounded-lg bg-status-error-bg text-status-error-text flex items-center justify-center">
<span class="material-symbols-outlined text-[16px]">cancel</span>
</span>
</div>
<div class="mt-space-sm">
<div class="font-display text-display text-status-error-text leading-none">2</div>
<p class="font-caption text-caption text-text-muted mt-1 truncate">Tidak valid/duplikat</p>
</div>
</div>
</div>
<!-- Search, Filter & Quick-tabs Box -->
<div class="bg-surface rounded-xl p-space-md shadow-sm flex flex-col gap-space-md">
<!-- Top Filter Controls -->
<div class="flex flex-col lg:flex-row items-stretch lg:items-center gap-space-sm">
<!-- Search Input -->
<div class="relative flex-1">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-muted text-[20px]">search</span>
<input class="w-full h-[42px] pl-10 pr-4 bg-canvas text-on-surface placeholder:text-text-muted font-body-md text-body-md rounded-lg focus:outline-none focus:bg-surface focus:ring-2 focus:ring-primary-container transition-all" placeholder="Cari kode tiket (contoh: LPR-2026-0012) atau nama fasilitas / barang..." type="text"/>
</div>
<!-- Dropdown Status -->
<div class="relative min-w-[170px]">
<select class="w-full h-[42px] px-3 bg-canvas text-on-surface font-body-md text-body-md rounded-lg appearance-none cursor-pointer pr-9 focus:outline-none focus:bg-surface focus:ring-2 focus:ring-primary-container">
<option value="">Semua Status</option>
<option value="menunggu">Menunggu</option>
<option value="diverifikasi">Diverifikasi</option>
<option value="diproses">Diproses</option>
<option value="selesai">Selesai</option>
<option value="ditolak">Ditolak</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-text-muted pointer-events-none text-[18px]">expand_more</span>
</div>
<!-- Dropdown Prioritas -->
<div class="relative min-w-[160px]">
<select class="w-full h-[42px] px-3 bg-canvas text-on-surface font-body-md text-body-md rounded-lg appearance-none cursor-pointer pr-9 focus:outline-none focus:bg-surface focus:ring-2 focus:ring-primary-container">
<option value="">Semua Prioritas</option>
<option value="tinggi">Prioritas Tinggi</option>
<option value="sedang">Prioritas Sedang</option>
<option value="rendah">Prioritas Rendah</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-text-muted pointer-events-none text-[18px]">expand_more</span>
</div>
<!-- Reset Filter Button -->
<button class="h-[42px] px-space-md bg-canvas hover:bg-surface-muted text-text-secondary hover:text-on-surface font-body-strong text-body-strong rounded-lg flex items-center justify-center gap-space-xs transition-colors shrink-0">
<span class="material-symbols-outlined text-[18px]">restart_alt</span>
<span>Reset Filter</span>
</button>
</div>
<!-- Interactive Pill Filter Chips -->
<div class="flex items-center gap-space-xs overflow-x-auto pb-1 pt-1 scrollbar-none">
<button class="px-3.5 py-1.5 rounded-full font-label-sm text-label-sm bg-primary-container text-on-primary font-semibold transition-all shadow-sm">
        Semua Status (38)
      </button>
<button class="px-3.5 py-1.5 rounded-full font-label-sm text-label-sm bg-surface-muted hover:bg-status-waiting-bg text-status-waiting-text transition-colors">
        Menunggu (5)
      </button>
<button class="px-3.5 py-1.5 rounded-full font-label-sm text-label-sm bg-surface-muted hover:bg-status-verified-bg text-status-verified-text transition-colors">
        Diverifikasi (7)
      </button>
<button class="px-3.5 py-1.5 rounded-full font-label-sm text-label-sm bg-surface-muted hover:bg-status-processing-bg text-status-processing-text transition-colors">
        Diproses (8)
      </button>
<button class="px-3.5 py-1.5 rounded-full font-label-sm text-label-sm bg-surface-muted hover:bg-status-completed-bg text-status-completed-text transition-colors">
        Selesai (16)
      </button>
<button class="px-3.5 py-1.5 rounded-full font-label-sm text-label-sm bg-surface-muted hover:bg-status-error-bg text-status-error-text transition-colors">
        Ditolak (2)
      </button>
</div>
</div>
<!-- Primary Data Table Container -->
<div class="bg-surface rounded-xl shadow-sm overflow-hidden flex flex-col">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-muted text-text-muted font-caption text-caption uppercase tracking-wider h-11">
<th class="py-3 px-space-md font-semibold w-48">Kode Laporan</th>
<th class="py-3 px-space-md font-semibold min-w-[210px]">Pelapor &amp; Prodi</th>
<th class="py-3 px-space-md font-semibold min-w-[240px]">Fasilitas / Barang</th>
<th class="py-3 px-space-md font-semibold min-w-[180px]">Lokasi</th>
<th class="py-3 px-space-md font-semibold min-w-[150px]">Tanggal Masuk</th>
<th class="py-3 px-space-md font-semibold w-28">Prioritas</th>
<th class="py-3 px-space-md font-semibold w-32">Status</th>
<th class="py-3 px-space-md font-semibold text-right w-36">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-muted text-body-md font-body-md text-on-surface">
<!-- Row 1 -->
<tr class="hover:bg-canvas transition-colors h-[64px]">
<td class="py-3 px-space-md">
<div class="flex flex-col">
<span class="font-body-strong text-body-strong text-on-surface tracking-tight">LPR-2026-0012</span>
<span class="font-caption text-caption text-text-muted">#BRG: ELK-AC-A203-04</span>
</div>
</td>
<td class="py-3 px-space-md">
<div class="flex flex-col min-w-0">
<span class="font-body-strong text-body-strong text-on-surface truncate">Fikri Ramadhan</span>
<span class="font-caption text-caption text-text-muted truncate">NIM: 2205314012 • Teknik Informatika</span>
</div>
</td>
<td class="py-3 px-space-md">
<div class="flex flex-col min-w-0">
<span class="font-body-strong text-body-strong text-on-surface truncate">AC Panasonic 2 PK Standard</span>
<span class="font-caption text-caption text-text-muted truncate">Blower outdoor mati &amp; bocor</span>
</div>
</td>
<td class="py-3 px-space-md">
<span class="text-on-surface-variant font-body-md text-body-md">Gedung A, Lt. 2, Ruang A203</span>
</td>
<td class="py-3 px-space-md">
<span class="text-text-secondary font-caption text-caption">12 Mar 2026, 08.45 WIB</span>
</td>
<td class="py-3 px-space-md">
<span class="inline-flex items-center px-2 py-0.5 rounded-full font-label-sm text-label-sm bg-status-error-bg text-status-error-text font-medium">
                Tinggi
              </span>
</td>
<td class="py-3 px-space-md">
<span class="inline-flex items-center px-2.5 py-1 rounded-full font-label-sm text-label-sm bg-status-waiting-bg text-status-waiting-text font-semibold">
                Menunggu
              </span>
</td>
<td class="py-3 px-space-md text-right">
<a class="inline-flex items-center justify-center gap-1 h-[36px] px-3 rounded-lg bg-surface hover:bg-surface-muted text-on-surface font-body-strong text-body-strong transition-colors shadow-sm" href="#">
<span>Lihat Detail</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</a>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-canvas transition-colors h-[64px]">
<td class="py-3 px-space-md">
<div class="flex flex-col">
<span class="font-body-strong text-body-strong text-on-surface tracking-tight">LPR-2026-0014</span>
<span class="font-caption text-caption text-text-muted">#BRG: ELK-PRJ-B102-01</span>
</div>
</td>
<td class="py-3 px-space-md">
<div class="flex flex-col min-w-0">
<span class="font-body-strong text-body-strong text-on-surface truncate">Nadia Putri</span>
<span class="font-caption text-caption text-text-muted truncate">NIM: 2108102044 • Sistem Informasi</span>
</div>
</td>
<td class="py-3 px-space-md">
<div class="flex flex-col min-w-0">
<span class="font-body-strong text-body-strong text-on-surface truncate">Proyektor LCD Epson EB-X400</span>
<span class="font-caption text-caption text-text-muted truncate">Lampu redup &amp; mati berkala</span>
</div>
</td>
<td class="py-3 px-space-md">
<span class="text-on-surface-variant font-body-md text-body-md">Gedung B, Lt. 1, Ruang Seminar 102</span>
</td>
<td class="py-3 px-space-md">
<span class="text-text-secondary font-caption text-caption">12 Mar 2026, 08.10 WIB</span>
</td>
<td class="py-3 px-space-md">
<span class="inline-flex items-center px-2 py-0.5 rounded-full font-label-sm text-label-sm bg-status-waiting-bg text-status-waiting-text font-medium">
                Sedang
              </span>
</td>
<td class="py-3 px-space-md">
<span class="inline-flex items-center px-2.5 py-1 rounded-full font-label-sm text-label-sm bg-status-verified-bg text-status-verified-text font-semibold">
                Diverifikasi
              </span>
</td>
<td class="py-3 px-space-md text-right">
<a class="inline-flex items-center justify-center gap-1 h-[36px] px-3 rounded-lg bg-surface hover:bg-surface-muted text-on-surface font-body-strong text-body-strong transition-colors shadow-sm" href="#">
<span>Lihat Detail</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</a>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-canvas transition-colors h-[64px]">
<td class="py-3 px-space-md">
<div class="flex flex-col">
<span class="font-body-strong text-body-strong text-on-surface tracking-tight">LPR-2026-0015</span>
<span class="font-caption text-caption text-text-muted">#BRG: SAN-KRN-C101-02</span>
</div>
</td>
<td class="py-3 px-space-md">
<div class="flex flex-col min-w-0">
<span class="font-body-strong text-body-strong text-on-surface truncate">Bayu Pratama</span>
<span class="font-caption text-caption text-text-muted truncate">NIM: 2304101019 • Manajemen</span>
</div>
</td>
<td class="py-3 px-space-md">
<div class="flex flex-col min-w-0">
<span class="font-body-strong text-body-strong text-on-surface truncate">Kran Wastafel Sensor Otomatis</span>
<span class="font-caption text-caption text-text-muted truncate">Sensor tidak mendeteksi</span>
</div>
</td>
<td class="py-3 px-space-md">
<span class="text-on-surface-variant font-body-md text-body-md">Gedung C, Lt. 1, Toilet Pria</span>
</td>
<td class="py-3 px-space-md">
<span class="text-text-secondary font-caption text-caption">11 Mar 2026, 15.30 WIB</span>
</td>
<td class="py-3 px-space-md">
<span class="inline-flex items-center px-2 py-0.5 rounded-full font-label-sm text-label-sm bg-status-waiting-bg text-status-waiting-text font-medium">
                Sedang
              </span>
</td>
<td class="py-3 px-space-md">
<span class="inline-flex items-center px-2.5 py-1 rounded-full font-label-sm text-label-sm bg-status-processing-bg text-status-processing-text font-semibold">
                Diproses
              </span>
</td>
<td class="py-3 px-space-md text-right">
<a class="inline-flex items-center justify-center gap-1 h-[36px] px-3 rounded-lg bg-surface hover:bg-surface-muted text-on-surface font-body-strong text-body-strong transition-colors shadow-sm" href="#">
<span>Lihat Detail</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</a>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-canvas transition-colors h-[64px]">
<td class="py-3 px-space-md">
<div class="flex flex-col">
<span class="font-body-strong text-body-strong text-on-surface tracking-tight">LPR-2026-0009</span>
<span class="font-caption text-caption text-text-muted">#BRG: ELK-LMP-C303-01</span>
</div>
</td>
<td class="py-3 px-space-md">
<div class="flex flex-col min-w-0">
<span class="font-body-strong text-body-strong text-on-surface truncate">Rizky Pratama</span>
<span class="font-caption text-caption text-text-muted truncate">NIM: 2205314099 • Teknik Elektro</span>
</div>
</td>
<td class="py-3 px-space-md">
<div class="flex flex-col min-w-0">
<span class="font-body-strong text-body-strong text-on-surface truncate">Lampu LED Panel Koridor Lt.3</span>
<span class="font-caption text-caption text-text-muted truncate">Fasilitas mati total</span>
</div>
</td>
<td class="py-3 px-space-md">
<span class="text-on-surface-variant font-body-md text-body-md">Gedung C, Lt. 3, Selasar Koridor Barat</span>
</td>
<td class="py-3 px-space-md">
<span class="text-text-secondary font-caption text-caption">11 Mar 2026, 11.20 WIB</span>
</td>
<td class="py-3 px-space-md">
<span class="inline-flex items-center px-2 py-0.5 rounded-full font-label-sm text-label-sm bg-status-waiting-bg text-status-waiting-text font-medium">
                Sedang
              </span>
</td>
<td class="py-3 px-space-md">
<span class="inline-flex items-center px-2.5 py-1 rounded-full font-label-sm text-label-sm bg-status-processing-bg text-status-processing-text font-semibold">
                Diproses
              </span>
</td>
<td class="py-3 px-space-md text-right">
<a class="inline-flex items-center justify-center gap-1 h-[36px] px-3 rounded-lg bg-surface hover:bg-surface-muted text-on-surface font-body-strong text-body-strong transition-colors shadow-sm" href="#">
<span>Lihat Detail</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</a>
</td>
</tr>
<!-- Row 5 -->
<tr class="hover:bg-canvas transition-colors h-[64px]">
<td class="py-3 px-space-md">
<div class="flex flex-col">
<span class="font-body-strong text-body-strong text-on-surface tracking-tight">LPR-2026-0004</span>
<span class="font-caption text-caption text-text-muted">#BRG: MEJ-MHS-D201-34</span>
</div>
</td>
<td class="py-3 px-space-md">
<div class="flex flex-col min-w-0">
<span class="font-body-strong text-body-strong text-on-surface truncate">Siti Aminah</span>
<span class="font-caption text-caption text-text-muted truncate">NIM: 2206103011 • Akuntansi</span>
</div>
</td>
<td class="py-3 px-space-md">
<div class="flex flex-col min-w-0">
<span class="font-body-strong text-body-strong text-on-surface truncate">Meja Kuliah Tunggal Kayu Besi</span>
<span class="font-caption text-caption text-text-muted truncate">Kaki meja bengkok</span>
</div>
</td>
<td class="py-3 px-space-md">
<span class="text-on-surface-variant font-body-md text-body-md">Gedung D, Lt. 2, Ruang Kuliah 201</span>
</td>
<td class="py-3 px-space-md">
<span class="text-text-secondary font-caption text-caption">10 Mar 2026, 14.00 WIB</span>
</td>
<td class="py-3 px-space-md">
<span class="inline-flex items-center px-2 py-0.5 rounded-full font-label-sm text-label-sm bg-surface-muted text-text-secondary font-medium">
                Rendah
              </span>
</td>
<td class="py-3 px-space-md">
<span class="inline-flex items-center px-2.5 py-1 rounded-full font-label-sm text-label-sm bg-status-completed-bg text-status-completed-text font-semibold">
                Selesai
              </span>
</td>
<td class="py-3 px-space-md text-right">
<a class="inline-flex items-center justify-center gap-1 h-[36px] px-3 rounded-lg bg-surface hover:bg-surface-muted text-on-surface font-body-strong text-body-strong transition-colors shadow-sm" href="#">
<span>Lihat Detail</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</a>
</td>
</tr>
<!-- Row 6 -->
<tr class="hover:bg-canvas transition-colors h-[64px]">
<td class="py-3 px-space-md">
<div class="flex flex-col">
<span class="font-body-strong text-body-strong text-on-surface tracking-tight">LPR-2026-0002</span>
<span class="font-caption text-caption text-text-muted">#BRG: NON-INV-999</span>
</div>
</td>
<td class="py-3 px-space-md">
<div class="flex flex-col min-w-0">
<span class="font-body-strong text-body-strong text-on-surface truncate">Dimas Setiawan</span>
<span class="font-caption text-caption text-text-muted truncate">NIM: 2401102008 • Hukum</span>
</div>
</td>
<td class="py-3 px-space-md">
<div class="flex flex-col min-w-0">
<span class="font-body-strong text-body-strong text-on-surface truncate">Kipas Angin Portabel Pribadi</span>
<span class="font-caption text-caption text-text-muted truncate">Bukan aset kampus</span>
</div>
</td>
<td class="py-3 px-space-md">
<span class="text-on-surface-variant font-body-md text-body-md">Gedung Gazebo Mahasiswa</span>
</td>
<td class="py-3 px-space-md">
<span class="text-text-secondary font-caption text-caption">09 Mar 2026, 09.15 WIB</span>
</td>
<td class="py-3 px-space-md">
<span class="inline-flex items-center px-2 py-0.5 rounded-full font-label-sm text-label-sm bg-surface-muted text-text-secondary font-medium">
                Rendah
              </span>
</td>
<td class="py-3 px-space-md">
<span class="inline-flex items-center px-2.5 py-1 rounded-full font-label-sm text-label-sm bg-status-error-bg text-status-error-text font-semibold">
                Ditolak
              </span>
</td>
<td class="py-3 px-space-md text-right">
<a class="inline-flex items-center justify-center gap-1 h-[36px] px-3 rounded-lg bg-surface hover:bg-surface-muted text-on-surface font-body-strong text-body-strong transition-colors shadow-sm" href="#">
<span>Lihat Detail</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</a>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination & Footer Metadata -->
<div class="p-space-md bg-surface flex flex-col sm:flex-row items-center justify-between gap-space-md">
<div class="font-body-md text-body-md text-text-secondary">
        Menampilkan <span class="font-body-strong text-body-strong text-on-surface">1 - 6</span> dari <span class="font-body-strong text-body-strong text-on-surface">38</span> Laporan Masuk
      </div>
<div class="flex items-center gap-1">
<button class="h-9 px-3 rounded-lg bg-surface text-text-muted font-body-strong text-body-strong cursor-not-allowed opacity-60 flex items-center gap-1" disabled="">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
<span>Sebelumnya</span>
</button>
<button class="w-9 h-9 rounded-lg bg-primary-container text-on-primary font-body-strong text-body-strong flex items-center justify-center shadow-sm">
          1
        </button>
<button class="w-9 h-9 rounded-lg bg-surface hover:bg-surface-muted text-on-surface font-body-strong text-body-strong flex items-center justify-center transition-colors">
          2
        </button>
<button class="w-9 h-9 rounded-lg bg-surface hover:bg-surface-muted text-on-surface font-body-strong text-body-strong flex items-center justify-center transition-colors">
          3
        </button>
<span class="w-7 text-center text-text-muted font-body-strong">...</span>
<button class="w-9 h-9 rounded-lg bg-surface hover:bg-surface-muted text-on-surface font-body-strong text-body-strong flex items-center justify-center transition-colors">
          7
        </button>
<button class="h-9 px-3 rounded-lg bg-surface hover:bg-surface-muted text-on-surface font-body-strong text-body-strong flex items-center gap-1 transition-colors">
<span>Selanjutnya</span>
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Operational Notes / Standard Operating Procedure Card -->
<div class="bg-surface rounded-xl p-space-md shadow-sm flex items-start gap-space-md">
<div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">info</span>
</div>
<div class="flex flex-col gap-0.5">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Catatan Operasional Petugas Sarpras</h2>
<p class="font-body-md text-body-md text-text-secondary leading-relaxed">
        Tindakan verifikasi fisik, penugasan teknisi, dan pembaruan catatan perkembangan dilakukan melalui halaman <span class="font-semibold text-on-surface">Detail Laporan</span>. Sesuai SOP Sarpras, laporan baru berstatus <span class="font-semibold text-status-waiting-text">Menunggu</span> harap diperiksa dan diverifikasi dalam kurun waktu <span class="font-semibold text-on-surface">1x24 jam kerja</span>.
      </p>
</div>
</div>
</div></main></div></body></html>

<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport"/><meta content="mobile_tab" name="shell-type"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{width:100%;margin:0;padding:0;}body{overscroll-behavior-y:none;}.pb-safe{padding-bottom:env(safe-area-inset-bottom,0px);}.pt-safe{padding-top:env(safe-area-inset-top,0px);}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { colors: { "tertiary-container": "#605c57", "secondary": "#76583e", "primary-fixed": "#ffdcc3", "status-error-border": "#EED4D1", "on-surface-variant": "#4f453d", "primary": "#5c3f28", "on-tertiary": "#ffffff", "on-primary-container": "#f9ceae", "secondary-fixed": "#ffdcc0", "status-completed-text": "#356B4D", "primary-fixed-dim": "#e8be9f", "on-primary-fixed": "#2c1604", "status-verified-text": "#315E82", "error": "#ba1a1a", "surface-tint": "#78583f", "grid-line": "#EDE9E3", "on-background": "#1b1c1c", "surface-container-lowest": "#ffffff", "on-error": "#ffffff", "status-error-text": "#A4433A", "tertiary-fixed-dim": "#ccc5bf", "inverse-on-surface": "#f3f0ef", "on-secondary-container": "#795b40", "tertiary-fixed": "#e8e1da", "error-container": "#ffdad6", "surface-muted": "#F1EFEB", "outline-variant": "#d3c3ba", "on-primary": "#ffffff", "text-secondary": "#69645E", "surface-variant": "#e4e2e1", "status-verified-border": "#D4E2EF", "tertiary": "#484540", "on-tertiary-fixed-variant": "#4a4641", "on-error-container": "#93000a", "text-muted": "#89837B", "on-primary-fixed-variant": "#5e4029", "surface-dim": "#dcd9d9", "on-secondary-fixed": "#2b1703", "surface": "#FFFFFF", "canvas": "#F7F6F3", "inverse-surface": "#303030", "surface-container-low": "#f6f3f2", "primary-container": "#76563d", "background": "#fcf9f8", "surface-container": "#f0eded", "status-error-bg": "#F8EAE8", "status-waiting-text": "#8A5A13", "inverse-primary": "#e8be9f", "status-waiting-border": "#F0DDAF", "status-processing-bg": "#F1ECF8", "on-surface": "#1b1c1c", "on-secondary": "#ffffff", "outline": "#81756c", "status-processing-border": "#E0D7EF", "surface-bright": "#fcf9f8", "on-tertiary-container": "#dbd5ce", "status-verified-bg": "#EAF1F7", "surface-container-high": "#eae7e7", "status-waiting-bg": "#FBF1DD", "border": "#E5E0D9", "status-completed-border": "#D3E6D9", "on-tertiary-fixed": "#1e1b17", "secondary-fixed-dim": "#e6bf9e", "status-processing-text": "#68518B", "on-secondary-fixed-variant": "#5c4128", "secondary-container": "#fed5b3", "status-completed-bg": "#E9F3EC", "surface-container-highest": "#e4e2e1" }, borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, spacing: { "space-md": "1rem", "space-sm": "0.5rem", "space-xs": "0.25rem", "gutter-desktop": "1.5rem", "margin": "1rem", "margin-desktop": "2rem", "space-xl": "2rem", "gutter": "1rem", "space-lg": "1.5rem" }, fontFamily: { "headline-lg": ["Plus Jakarta Sans"], "caption": ["Plus Jakarta Sans"], "body-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-mobile": ["Plus Jakarta Sans"], "label-sm": ["Plus Jakarta Sans"], "display": ["Plus Jakarta Sans"], "body-strong": ["Plus Jakarta Sans"] }, fontSize: { "headline-lg": ["20px", { "lineHeight": "28px", "letterSpacing": "-0.01em", "fontWeight": "600" }], "caption": ["12px", { "lineHeight": "16px", "fontWeight": "400" }], "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }], "headline-sm": ["16px", { "lineHeight": "24px", "fontWeight": "600" }], "label-md": ["13px", { "lineHeight": "18px", "fontWeight": "600" }], "display-mobile": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "label-sm": ["12px", { "lineHeight": "16px", "fontWeight": "600" }], "display": ["28px", { "lineHeight": "36px", "letterSpacing": "-0.02em", "fontWeight": "700" }], "body-strong": ["14px", { "lineHeight": "20px", "fontWeight": "500" }] } } } };</script><style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
  </head><body class="bg-canvas text-on-surface antialiased flex flex-col min-h-screen"><header class="fixed top-0 w-full z-50 bg-surface/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] pt-safe"><div class="h-16 px-gutter flex items-center justify-between"><div class="flex items-center gap-space-sm"><button aria-label="Menu Utama" class="w-11 h-11 flex items-center justify-center text-on-surface hover:text-primary transition-colors focus:outline-none"><span class="material-symbols-outlined text-[24px]">menu</span></button><div class="flex flex-col"><span class="font-label-sm text-label-sm tracking-wider uppercase text-text-muted">SIPERUSAK</span><span class="font-headline-sm text-headline-sm text-on-surface leading-tight">Portal Petugas</span></div></div><div class="flex items-center gap-space-sm"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="flex flex-col relative w-full pt-16 pb-24 bg-canvas min-h-screen"><div class="flex flex-col w-full">
<!-- Architectural Blueprint Ambience Graphic Header -->
<div class="px-gutter pt-space-md pb-space-sm bg-surface shadow-sm">
<div class="flex items-center justify-between gap-space-sm mb-space-xs">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[15px]" style="font-variation-settings: 'FILL' 1;">sync</span>
        Sinkronisasi Realtime
      </span>
<span class="font-caption text-caption text-text-muted flex items-center gap-1">
<span class="inline-block w-2 h-2 rounded-full bg-status-completed-text animate-pulse"></span>
        Sistem Aktif
      </span>
</div>
<h1 class="font-display-mobile text-display-mobile text-on-surface">Daftar Laporan</h1>
<p class="font-body-md text-body-md text-text-secondary mt-1">
      Pantau dan tindak lanjuti laporan kerusakan fasilitas kampus yang masuk dari mahasiswa.
    </p>
</div>
<!-- Operational Notice Banner (SOP Sarpras) -->
<div class="px-gutter mt-space-md">
<div class="p-space-md rounded-xl bg-status-waiting-bg text-status-waiting-text shadow-sm flex items-start gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-surface flex items-center justify-center shrink-0 text-status-waiting-text shadow-sm">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">timer</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md leading-tight">SOP Sarpras Tanggap Cepat</span>
<span class="font-caption text-caption mt-0.5 text-status-waiting-text/90">
          Laporan berstatus <strong>Menunggu</strong> wajib diperiksa dan diverifikasi maksimal <strong>1×24 jam</strong> kerja.
        </span>
</div>
</div>
</div>
<!-- Metrics Summary: Horizontal Kinetic Ribbon -->
<div class="mt-space-md">
<div class="flex items-center justify-between px-gutter mb-space-xs">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-text-muted">Ringkasan Status Tiket</span>
<span class="font-caption text-caption text-primary font-body-strong">Total: 38</span>
</div>
<div class="flex gap-space-sm overflow-x-auto px-gutter pb-space-xs scrollbar-none snap-x snap-mandatory">
<!-- Total -->
<div class="min-w-[140px] p-space-md rounded-xl bg-surface shadow-sm snap-start flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-caption text-caption text-text-muted">Total Masuk</span>
<span class="material-symbols-outlined text-text-muted text-[18px]">folder_open</span>
</div>
<div class="mt-2">
<span class="font-display-mobile text-display-mobile text-on-surface">38</span>
<span class="font-caption text-caption text-text-muted block">Laporan tercatat</span>
</div>
</div>
<!-- Menunggu -->
<div class="min-w-[140px] p-space-md rounded-xl bg-status-waiting-bg text-status-waiting-text shadow-sm snap-start flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-caption text-caption">Menunggu</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">pending</span>
</div>
<div class="mt-2">
<span class="font-display-mobile text-display-mobile text-status-waiting-text">5</span>
<span class="font-caption text-caption text-status-waiting-text/80 block">Perlu verifikasi</span>
</div>
</div>
<!-- Diverifikasi -->
<div class="min-w-[140px] p-space-md rounded-xl bg-status-verified-bg text-status-verified-text shadow-sm snap-start flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-caption text-caption">Diverifikasi</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">fact_check</span>
</div>
<div class="mt-2">
<span class="font-display-mobile text-display-mobile text-status-verified-text">7</span>
<span class="font-caption text-caption text-status-verified-text/80 block">Disetujui kabag</span>
</div>
</div>
<!-- Diproses -->
<div class="min-w-[140px] p-space-md rounded-xl bg-status-processing-bg text-status-processing-text shadow-sm snap-start flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-caption text-caption">Diproses</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">engineering</span>
</div>
<div class="mt-2">
<span class="font-display-mobile text-display-mobile text-status-processing-text">8</span>
<span class="font-caption text-caption text-status-processing-text/80 block">Dalam perbaikan</span>
</div>
</div>
<!-- Selesai -->
<div class="min-w-[140px] p-space-md rounded-xl bg-status-completed-bg text-status-completed-text shadow-sm snap-start flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-caption text-caption">Selesai</span>
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">task_alt</span>
</div>
<div class="mt-2">
<span class="font-display-mobile text-display-mobile text-status-completed-text">16</span>
<span class="font-caption text-caption text-status-completed-text/80 block">Tuntas ditangani</span>
</div>
</div>
</div>
</div>
<!-- Search & Filter Controls -->
<div class="px-gutter mt-space-md flex flex-col gap-space-sm">
<!-- Search Bar -->
<div class="relative w-full">
<div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-text-muted">
<span class="material-symbols-outlined text-[20px]">search</span>
</div>
<input class="w-full h-[44px] pl-10 pr-10 bg-surface rounded-lg font-body-md text-body-md text-on-surface placeholder:text-text-muted shadow-sm focus:outline-none focus:bg-surface-bright transition-colors" placeholder="Cari kode tiket, pelapor, sarpras..." type="search"/>
<div class="absolute inset-y-0 right-0 pr-2 flex items-center">
<button aria-label="Bersihkan pencarian" class="p-1 rounded text-text-muted hover:text-on-surface transition-colors">
<span class="material-symbols-outlined text-[18px]">tune</span>
</button>
</div>
</div>
<!-- Dropdown Selectors Row -->
<div class="grid grid-cols-2 gap-space-sm">
<div class="relative bg-surface rounded-lg shadow-sm">
<select class="w-full h-[42px] pl-3 pr-8 bg-transparent appearance-none font-body-md text-body-md text-on-surface focus:outline-none">
<option value="">Semua Status</option>
<option value="menunggu">Menunggu (5)</option>
<option value="diverifikasi">Diverifikasi (7)</option>
<option value="diproses">Diproses (8)</option>
<option value="selesai">Selesai (16)</option>
<option value="ditolak">Ditolak (2)</option>
</select>
<span class="material-symbols-outlined text-[18px] text-text-muted absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none">expand_more</span>
</div>
<div class="relative bg-surface rounded-lg shadow-sm">
<select class="w-full h-[42px] pl-3 pr-8 bg-transparent appearance-none font-body-md text-body-md text-on-surface focus:outline-none">
<option value="">Prioritas: Semua</option>
<option value="tinggi">Prioritas Tinggi</option>
<option value="sedang">Prioritas Sedang</option>
<option value="rendah">Prioritas Rendah</option>
</select>
<span class="material-symbols-outlined text-[18px] text-text-muted absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none">expand_more</span>
</div>
</div>
<!-- Horizontal Pill Tabs -->
<div class="flex gap-1.5 overflow-x-auto pb-1 -mx-gutter px-gutter scrollbar-none">
<button class="px-3.5 py-1.5 rounded-full font-label-sm text-label-sm bg-primary text-on-primary whitespace-nowrap shadow-sm">
        Semua (38)
      </button>
<button class="px-3.5 py-1.5 rounded-full font-label-sm text-label-sm bg-surface text-text-secondary whitespace-nowrap shadow-sm hover:bg-surface-muted transition-colors">
        Menunggu (5)
      </button>
<button class="px-3.5 py-1.5 rounded-full font-label-sm text-label-sm bg-surface text-text-secondary whitespace-nowrap shadow-sm hover:bg-surface-muted transition-colors">
        Diverifikasi (7)
      </button>
<button class="px-3.5 py-1.5 rounded-full font-label-sm text-label-sm bg-surface text-text-secondary whitespace-nowrap shadow-sm hover:bg-surface-muted transition-colors">
        Diproses (8)
      </button>
<button class="px-3.5 py-1.5 rounded-full font-label-sm text-label-sm bg-surface text-text-secondary whitespace-nowrap shadow-sm hover:bg-surface-muted transition-colors">
        Selesai (16)
      </button>
<button class="px-3.5 py-1.5 rounded-full font-label-sm text-label-sm bg-surface text-text-secondary whitespace-nowrap shadow-sm hover:bg-surface-muted transition-colors">
        Ditolak (2)
      </button>
</div>
</div>
<!-- List of Report Cards -->
<div class="px-gutter mt-space-md flex flex-col gap-space-md">
<!-- Card 1: Menunggu -->
<div class="bg-surface rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm transition-transform active:scale-[0.99]">
<div class="flex items-center justify-between">
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-status-waiting-text"></span>
<span class="font-label-md text-label-md text-primary font-body-strong">#LPR-2026-0012</span>
</div>
<span class="px-2.5 py-0.5 rounded font-label-sm text-label-sm bg-status-waiting-bg text-status-waiting-text">
          Menunggu
        </span>
</div>
<div class="flex flex-col">
<h2 class="font-headline-sm text-headline-sm text-on-surface">AC Panasonic 2 PK Standard</h2>
<div class="flex items-center gap-1.5 mt-0.5 flex-wrap">
<span class="font-caption text-caption text-text-muted">Kode: ELK-AC-A203-04</span>
<span class="w-1 h-1 rounded-full bg-text-muted"></span>
<span class="font-caption text-caption text-status-error-text font-body-strong">Prioritas Tinggi</span>
</div>
</div>
<!-- Reporter & Facility Context -->
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1.5">
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-[17px] text-text-muted mt-0.5 shrink-0">account_circle</span>
<div class="flex flex-col min-w-0">
<span class="font-body-strong text-body-strong text-on-surface truncate">Fikri Ramadhan</span>
<span class="font-caption text-caption text-text-muted">NIM: 2205314012 • Teknik Informatika</span>
</div>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[17px] text-text-muted shrink-0">location_on</span>
<span class="font-body-md text-body-md text-on-surface-variant truncate">Gedung A, Lt. 2, Ruang A203</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[17px] text-text-muted shrink-0">schedule</span>
<span class="font-caption text-caption text-text-secondary">Hari ini, 08.45 WIB</span>
</div>
</div>
<!-- Action Button -->
<button class="w-full h-11 rounded-lg bg-surface-muted text-on-surface font-body-strong text-body-strong hover:bg-surface-variant transition-colors flex items-center justify-center gap-1.5 shadow-sm active:bg-secondary-fixed">
        Lihat Detail Laporan
        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</div>
<!-- Card 2: Diverifikasi -->
<div class="bg-surface rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm transition-transform active:scale-[0.99]">
<div class="flex items-center justify-between">
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-status-verified-text"></span>
<span class="font-label-md text-label-md text-primary font-body-strong">#LPR-2026-0014</span>
</div>
<span class="px-2.5 py-0.5 rounded font-label-sm text-label-sm bg-status-verified-bg text-status-verified-text">
          Diverifikasi
        </span>
</div>
<div class="flex flex-col">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Proyektor LCD Epson EB-X400</h2>
<div class="flex items-center gap-1.5 mt-0.5 flex-wrap">
<span class="font-caption text-caption text-text-muted">Kode: ELK-PRJ-B102-01</span>
<span class="w-1 h-1 rounded-full bg-text-muted"></span>
<span class="font-caption text-caption text-status-waiting-text font-body-strong">Prioritas Sedang</span>
</div>
</div>
<!-- Reporter & Facility Context -->
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1.5">
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-[17px] text-text-muted mt-0.5 shrink-0">account_circle</span>
<div class="flex flex-col min-w-0">
<span class="font-body-strong text-body-strong text-on-surface truncate">Nadia Putri</span>
<span class="font-caption text-caption text-text-muted">NIM: 2108102044 • Sistem Informasi</span>
</div>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[17px] text-text-muted shrink-0">location_on</span>
<span class="font-body-md text-body-md text-on-surface-variant truncate">Gedung B, Lt. 1, Ruang Seminar 102</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[17px] text-text-muted shrink-0">schedule</span>
<span class="font-caption text-caption text-text-secondary">Hari ini, 08.10 WIB</span>
</div>
</div>
<!-- Action Button -->
<button class="w-full h-11 rounded-lg bg-surface-muted text-on-surface font-body-strong text-body-strong hover:bg-surface-variant transition-colors flex items-center justify-center gap-1.5 shadow-sm active:bg-secondary-fixed">
        Lihat Detail Laporan
        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</div>
<!-- Card 3: Diproses -->
<div class="bg-surface rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm transition-transform active:scale-[0.99]">
<div class="flex items-center justify-between">
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-status-processing-text"></span>
<span class="font-label-md text-label-md text-primary font-body-strong">#LPR-2026-0015</span>
</div>
<span class="px-2.5 py-0.5 rounded font-label-sm text-label-sm bg-status-processing-bg text-status-processing-text">
          Diproses
        </span>
</div>
<div class="flex flex-col">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Kran Wastafel Sensor Otomatis</h2>
<div class="flex items-center gap-1.5 mt-0.5 flex-wrap">
<span class="font-caption text-caption text-text-muted">Kode: SAN-KRN-C101-02</span>
<span class="w-1 h-1 rounded-full bg-text-muted"></span>
<span class="font-caption text-caption text-status-waiting-text font-body-strong">Prioritas Sedang</span>
</div>
</div>
<!-- Reporter & Facility Context -->
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1.5">
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-[17px] text-text-muted mt-0.5 shrink-0">account_circle</span>
<div class="flex flex-col min-w-0">
<span class="font-body-strong text-body-strong text-on-surface truncate">Bayu Pratama</span>
<span class="font-caption text-caption text-text-muted">NIM: 2304101019 • Manajemen</span>
</div>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[17px] text-text-muted shrink-0">location_on</span>
<span class="font-body-md text-body-md text-on-surface-variant truncate">Gedung C, Lt. 1, Toilet Pria</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[17px] text-text-muted shrink-0">schedule</span>
<span class="font-caption text-caption text-text-secondary">11 Mar 2026, 15.30 WIB</span>
</div>
</div>
<!-- Action Button -->
<button class="w-full h-11 rounded-lg bg-surface-muted text-on-surface font-body-strong text-body-strong hover:bg-surface-variant transition-colors flex items-center justify-center gap-1.5 shadow-sm active:bg-secondary-fixed">
        Lihat Detail Laporan
        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</div>
<!-- Card 4: Selesai -->
<div class="bg-surface rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm transition-transform active:scale-[0.99]">
<div class="flex items-center justify-between">
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-status-completed-text"></span>
<span class="font-label-md text-label-md text-primary font-body-strong">#LPR-2026-0004</span>
</div>
<span class="px-2.5 py-0.5 rounded font-label-sm text-label-sm bg-status-completed-bg text-status-completed-text">
          Selesai
        </span>
</div>
<div class="flex flex-col">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Meja Kuliah Tunggal Kayu Besi</h2>
<div class="flex items-center gap-1.5 mt-0.5 flex-wrap">
<span class="font-caption text-caption text-text-muted">Kode: MEJ-MHS-D201-34</span>
<span class="w-1 h-1 rounded-full bg-text-muted"></span>
<span class="font-caption text-caption text-text-secondary font-body-strong">Prioritas Rendah</span>
</div>
</div>
<!-- Reporter & Facility Context -->
<div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1.5">
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-[17px] text-text-muted mt-0.5 shrink-0">account_circle</span>
<div class="flex flex-col min-w-0">
<span class="font-body-strong text-body-strong text-on-surface truncate">Siti Aminah</span>
<span class="font-caption text-caption text-text-muted">NIM: 2206103011 • Akuntansi</span>
</div>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[17px] text-text-muted shrink-0">location_on</span>
<span class="font-body-md text-body-md text-on-surface-variant truncate">Gedung D, Lt. 2, Ruang Kuliah 201</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[17px] text-text-muted shrink-0">schedule</span>
<span class="font-caption text-caption text-text-secondary">10 Mar 2026, 14.00 WIB</span>
</div>
</div>
<!-- Action Button -->
<button class="w-full h-11 rounded-lg bg-surface-muted text-on-surface font-body-strong text-body-strong hover:bg-surface-variant transition-colors flex items-center justify-center gap-1.5 shadow-sm active:bg-secondary-fixed">
        Lihat Detail Laporan
        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</div>
</div>
<!-- Mobile Pagination -->
<div class="px-gutter mt-space-lg mb-space-md flex flex-col items-center gap-space-sm">
<span class="font-caption text-caption text-text-muted">
      Menampilkan <strong>1 - 4</strong> dari <strong>38</strong> Laporan
    </span>
<div class="flex items-center gap-1">
<button class="h-10 px-3 rounded-lg bg-surface text-text-muted opacity-50 shadow-sm flex items-center gap-1 font-label-sm text-label-sm cursor-not-allowed" disabled="">
<span class="material-symbols-outlined text-[16px]">chevron_left</span>
        Sebelumnya
      </button>
<button class="w-10 h-10 rounded-lg bg-primary text-on-primary font-label-md text-label-md shadow-sm">
        1
      </button>
<button class="w-10 h-10 rounded-lg bg-surface text-on-surface hover:bg-surface-muted font-label-md text-label-md shadow-sm transition-colors">
        2
      </button>
<button class="w-10 h-10 rounded-lg bg-surface text-on-surface hover:bg-surface-muted font-label-md text-label-md shadow-sm transition-colors">
        3
      </button>
<button class="h-10 px-3 rounded-lg bg-surface text-on-surface hover:bg-surface-muted shadow-sm flex items-center gap-1 font-label-sm text-label-sm transition-colors">
        Selanjutnya
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
</button>
</div>
</div>
<!-- Floating Quick Log Action Button for Officers -->
<div class="px-gutter pb-space-sm">
<div class="p-space-md rounded-xl bg-surface shadow-sm flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-secondary-container text-on-secondary-container flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">qr_code_scanner</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Inspeksi di Lapangan?</span>
<span class="font-caption text-caption text-text-muted">Pindai barcode aset sarpras gedung</span>
</div>
</div>
<button class="h-[38px] px-3.5 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm flex items-center gap-1 shadow-sm active:bg-primary-container">
        Pindai
      </button>
</div>
</div>
</div></main><nav class="fixed bottom-0 w-full z-50 pb-safe bg-surface/90 backdrop-blur-xl shadow-[0_-1px_8px_rgba(0,0,0,0.04)]" data-active-classes="text-primary-container font-body-strong"><div class="flex justify-around items-center h-16 px-space-xs"><a class="flex flex-col items-center justify-center min-w-[64px] h-12 gap-0.5 text-text-muted hover:text-on-surface transition-colors" data-path="dashboard" href="#"><span class="material-symbols-outlined text-[22px]">dashboard</span><span class="font-caption text-caption">Dashboard</span></a><a class="flex flex-col items-center justify-center min-w-[64px] h-12 gap-0.5 text-text-muted hover:text-on-surface transition-colors" data-path="data-barang" href="#"><span class="material-symbols-outlined text-[22px]">inventory_2</span><span class="font-caption text-caption">Data Barang</span></a><a aria-current="page" class="flex flex-col items-center justify-center min-w-[64px] h-12 gap-0.5 transition-colors text-primary-container font-body-strong" data-path="daftar-laporan" href="#"><span class="material-symbols-outlined text-[22px]">assignment</span><span class="font-caption text-caption">Daftar Laporan</span></a><a class="flex flex-col items-center justify-center min-w-[64px] h-12 gap-0.5 text-text-muted hover:text-on-surface transition-colors" data-path="profil" href="#"><span class="material-symbols-outlined text-[22px]">manage_accounts</span><span class="font-caption text-caption">Profil</span></a></div></nav></body></html>


Jangan mengganti atau menghapus 55 blok desain yang sudah ada. Kita hanya menambahkan desain baru.

## 3. Setelah itu

Alur pengerjaannya:

<list connector="solid" marker="number" gap={2}>
  <list-item>Ekspor desain Daftar Laporan Petugas dari Stitch.</list-item>
  <list-item>Tambahkan kode ke `design.md` dan push ke GitHub.</list-item>
  <list-item>Buat branch baru dari `main` untuk implementasinya.</list-item>
  <list-item>Minta Arena membuat halaman khusus Petugas dan menghubungkan navigasinya.</list-item>
  <list-item>Uji hasilnya melalui XAMPP dan ajukan Pull Request.</list-item>
</list>

**Kita selesaikan kekurangan frontend ini dahulu.** Setelah seluruh halaman Petugas dan Admin sesuai PRD, baru kita mulai integrasi PHP Native dan MySQL.   