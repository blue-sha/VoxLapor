<?php
date_default_timezone_set('Asia/Jakarta');

$statusAktif     = $status ?? ($_GET['status'] ?? 'semua');
$jmlMasuk        = (int) ($total ?? 0);
$jmlTindakLanjut = (int) ($tindak_lanjut ?? ($baru ?? 0));
$jmlDitolak      = (int) ($ditolak ?? 0);
$jmlDiproses     = (int) ($diproses ?? 0);
$jmlPengesahan   = (int) ($menunggu_pengesahan ?? ($menunggu_pengadaan ?? 0));
$jmlSelesai      = (int) ($selesai ?? 0);

$bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$hariList  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

$tahunServer     = (int) date('Y');
$idxBulanServer  = max(0, min(11, (int) date('n') - 1));
$waktuServerStr  = $hariList[(int) date('w')] . ', ' . date('d M Y, H:i:s') . ' WIB';
$timestampServer = time();

// Ganti sesuai file JPG background Anda di public/assets/
$bgJpgUrl = base_url('assets/bg-voxlapor.jpg');

$fallbackKeluhan = [
    ['id' => 31, 'nomor_laporan' => 'LAP-202612-0031', 'nama_pelapor' => 'ilyas', 'gedung' => 'Gedung P2T', 'objek' => 'komputer', 'status' => 'selesai', 'deskripsi' => 'Unit komputer laboratorium bermasalah dan sudah diperbaiki.'],
    ['id' => 30, 'nomor_laporan' => 'LAP-202612-0030', 'nama_pelapor' => 'fasha el gasing', 'gedung' => 'Gedung P2T', 'objek' => 'ac', 'status' => 'menunggu', 'deskripsi' => 'AC ruang kelas kurang dingin.'],
    ['id' => 29, 'nomor_laporan' => 'LAP-202612-0029', 'nama_pelapor' => 'fasha el gasing', 'gedung' => 'Gedung P2T', 'objek' => 'ac', 'status' => 'diproses', 'deskripsi' => 'Pengecekan unit AC oleh teknisi.'],
    ['id' => 28, 'nomor_laporan' => 'LAP-202612-0028', 'nama_pelapor' => 'fasha el gasing', 'gedung' => 'Gedung Direktorat', 'objek' => 'ac', 'status' => 'diproses', 'deskripsi' => 'Perbaikan aliran udara AC ruangan.'],
    ['id' => 27, 'nomor_laporan' => 'LAP-202612-0027', 'nama_pelapor' => 'ppppp', 'gedung' => 'Pendopo Tonny Soewandito', 'objek' => 'ac', 'status' => 'diproses', 'deskripsi' => 'Pemeriksaan unit AC pada area kegiatan.'],
];

$sumberLaporan    = (! empty($laporan) && is_array($laporan)) ? $laporan : $fallbackKeluhan;
$laporanDashboard = array_slice($sumberLaporan, 0, 5);
$statistikBulanan = (! empty($statistik_bulanan) && is_array($statistik_bulanan)) ? $statistik_bulanan : [];
$statLaporanMasuk = ['masuk' => $jmlMasuk ?: count($sumberLaporan), 'proses' => $jmlDiproses, 'selesai' => $jmlSelesai, 'ditolak' => $jmlDitolak];
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token-name" content="<?= esc(csrf_token()) ?>">
    <meta name="csrf-token-value" content="<?= esc(csrf_hash()) ?>">
    <title>VoxLapor – Dashboard Petugas</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <style>
        :root {
            --accent: #ffa21a;
            --accent2: #ffc15e;
            --ink: #fff;
            --muted: #d9d5ec;
            --glass: rgba(16, 18, 48, .42);
            --glass-hi: rgba(255, 255, 255, .11);
            --glass-b: rgba(255, 255, 255, .28);
            --field: rgba(10, 12, 36, .38);
            color-scheme: dark;
            box-sizing: border-box
        }

        *,
        *::before,
        *::after {
            box-sizing: inherit
        }

        body {
            margin: 0;
            font-family: Poppins, system-ui, sans-serif;
            color: var(--ink);
            min-height: 100vh;
            overflow-x: hidden;
            background: linear-gradient(180deg, rgba(14, 22, 64, .48), rgba(28, 18, 56, .62)), url("<?= esc($bgJpgUrl) ?>") center/cover fixed no-repeat #0d1033
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 40;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 12px 22px;
            background: rgba(15, 24, 72, .52);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--glass-b)
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0
        }

        .burger {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            border: 1px solid var(--glass-b);
            background: var(--glass-hi);
            color: #fff;
            display: grid;
            place-items: center;
            cursor: pointer;
            flex: none
        }

        .burger span {
            display: block;
            width: 18px;
            height: 2px;
            background: #fff;
            box-shadow: 0 -5px 0 #fff, 0 5px 0 #fff
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #fff;
            font-weight: 700;
            font-size: 21px;
            white-space: nowrap
        }

        .brand b {
            color: var(--accent)
        }

        .brand-sub {
            font-size: 13px;
            color: var(--muted);
            padding-left: 14px;
            border-left: 1px solid var(--glass-b);
            white-space: nowrap
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap
        }

        .clock-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 999px;
            border: 1px solid var(--glass-b);
            background: var(--field);
            font-size: 12px;
            white-space: nowrap
        }

        .logout-btn {
            text-decoration: none;
            background: #fff;
            color: #14182f;
            font-weight: 600;
            font-size: 13px;
            padding: 8px 18px;
            border-radius: 999px;
            white-space: nowrap
        }

        .drawer-backdrop {
            position: fixed;
            inset: 0;
            z-index: 50;
            background: rgba(6, 8, 24, .55);
            backdrop-filter: blur(4px);
            display: none
        }

        .drawer-backdrop.open {
            display: block
        }

        .drawer {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 260px;
            z-index: 60;
            padding: 20px 16px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            background: rgba(14, 18, 52, .82);
            backdrop-filter: blur(20px);
            border-right: 1px solid var(--glass-b);
            transform: translateX(-100%);
            transition: transform .2s ease
        }

        .drawer.open {
            transform: translateX(0)
        }

        .drawer a {
            color: #fff;
            text-decoration: none;
            padding: 10px 14px;
            border-radius: 12px;
            border: 1px solid transparent;
            font-size: 14px
        }

        .drawer a:hover,
        .drawer a.on {
            background: rgba(255, 162, 26, .16);
            border-color: var(--accent);
            color: var(--accent2)
        }

        .hero {
            padding: 26px clamp(16px, 3vw, 36px) 8px
        }

        .hero h1 {
            margin: 8px 0 4px;
            font-size: clamp(26px, 4vw, 40px);
            text-shadow: 0 2px 18px rgba(0, 0, 0, .45)
        }

        .hero h1 span {
            color: var(--accent)
        }

        .hero p {
            margin: 0;
            color: var(--muted);
            font-size: 13.5px
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            border: 1px solid var(--accent);
            border-radius: 99px;
            padding: 4px 14px;
            background: var(--glass);
            backdrop-filter: blur(12px)
        }

        .badge i {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--accent)
        }

        main.container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 14px clamp(16px, 3vw, 36px) 52px
        }

        .panel {
            background: var(--glass);
            border: 1px solid var(--glass-b);
            border-radius: 24px;
            padding: 22px;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            margin-bottom: 20px;
            box-shadow: 0 12px 32px rgba(4, 6, 22, .28)
        }

        .panel-heading {
            margin: 0 0 14px;
            font-size: 18px;
            font-weight: 600
        }

        .search-input,
        .building-select {
            width: 100%;
            font: inherit;
            font-size: 13px;
            color: #fff;
            background: var(--field);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-b);
            border-radius: 12px;
            padding: 9px 12px
        }

        select option {
            background: #15183d;
            color: #fff
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(155px, 1fr));
            gap: 12px;
            margin-top: 14px
        }

        .stat-card {
            background: var(--field);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-b);
            border-radius: 16px;
            padding: 14px 16px
        }

        .stat-num {
            display: block;
            font-size: 28px;
            font-weight: 700;
            line-height: 1.1
        }

        .stat-lbl {
            font-size: 12px;
            color: var(--muted);
            margin-top: 4px
        }

        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 14px
        }

        .filter-link {
            text-decoration: none;
            padding: 6px 15px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid var(--glass-b);
            color: var(--muted);
            background: var(--glass);
            backdrop-filter: blur(12px)
        }

        .filter-link.active {
            background: rgba(255, 162, 26, .22);
            color: var(--accent2);
            border-color: var(--accent)
        }

        .table-card {
            padding: 0;
            overflow: hidden
        }

        .table-header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 22px;
            border-bottom: 1px solid var(--glass-b);
            background: var(--glass-hi)
        }

        .table-header-bar h3 {
            margin: 0;
            font-size: 18px
        }

        .table-header-bar h3 span {
            color: var(--accent)
        }

        .btn-print,
        .action-btn {
            font: inherit;
            font-size: 12px;
            font-weight: 600;
            color: var(--accent2);
            background: var(--field);
            border: 1px solid var(--glass-b);
            border-radius: 999px;
            padding: 5px 14px;
            cursor: pointer;
            text-decoration: none
        }

        .btn-print:hover,
        .action-btn:hover {
            border-color: var(--accent);
            background: rgba(255, 162, 26, .16)
        }

        .table-responsive {
            overflow-x: auto;
            background: var(--field)
        }

        table.data-table {
            width: 100%;
            min-width: 640px;
            border-collapse: collapse;
            font-size: 13px
        }

        table.data-table th,
        table.data-table td {
            padding: 11px 14px;
            border: 1px solid var(--glass-b);
            text-align: left;
            vertical-align: middle
        }

        table.data-table th {
            font-size: 11px;
            text-transform: uppercase;
            color: var(--muted);
            background: rgba(255, 255, 255, .04)
        }

        .action-links {
            display: flex;
            flex-wrap: wrap;
            gap: 6px
        }

        .table-footer {
            padding: 11px 22px;
            font-size: 12px;
            color: var(--muted);
            border-top: 1px solid var(--glass-b);
            background: var(--glass-hi)
        }

        .pagination-wrap {
            margin: 12px 0;
            display: flex;
            justify-content: center
        }

        .pagination-wrap ul {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            list-style: none;
            margin: 0;
            padding: 0
        }

        .pagination-wrap ul li a,
        .pagination-wrap ul li span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 10px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 12px;
            color: #fff;
            border: 1px solid var(--glass-b);
            background: var(--field)
        }

        .pagination-wrap ul li.active span,
        .pagination-wrap ul li a[aria-current="page"] {
            background: var(--accent);
            color: #2a1500;
            font-weight: 700
        }

        .loc-grid,
        .stats-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr);
            gap: 18px;
            align-items: start
        }

        .map-box,
        #petaKampus {
            width: 100%;
            height: 310px;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--glass-b);
            background: var(--field)
        }

        .building-card {
            border: 1px solid var(--glass-b);
            border-radius: 16px;
            overflow: hidden;
            background: var(--field);
            backdrop-filter: blur(12px)
        }

        .building-head {
            padding: 11px 16px;
            font-size: 12px;
            text-transform: uppercase;
            color: var(--muted);
            border-bottom: 1px solid var(--glass-b);
            background: var(--glass-hi)
        }

        .building-body {
            padding: 14px
        }

        .building-select {
            margin-bottom: 10px
        }

        .building-photo {
            width: 100%;
            height: 125px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 10px;
            display: block
        }

        .building-name {
            margin: 0 0 4px;
            color: var(--accent);
            font-size: 19px
        }

        .building-meta {
            font-size: 13px;
            color: var(--muted)
        }

        .coord-box {
            margin-top: 10px;
            padding: 8px 10px;
            border-radius: 10px;
            border: 1px dashed var(--glass-b);
            font-size: 11.5px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap
        }

        /* Pin label gedung ala referensi (draggable) */
        .pin-gedung {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px 11px;
            border-radius: 7px;
            background: #14225c;
            color: #fff;
            border: 1.5px solid rgba(255, 255, 255, .88);
            font-family: Poppins, system-ui, sans-serif;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .38);
            cursor: grab;
            transform: translate(-50%, -50%)
        }

        .pin-gedung.aktif {
            background: #ffa21a;
            color: #241300;
            border-color: #fff3d6
        }

        .pin-gedung:active {
            cursor: grabbing
        }

        .bars-wrap {
            position: relative;
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            height: 210px;
            padding: 24px 12px 10px 38px;
            border: 1px solid var(--glass-b);
            border-radius: 16px;
            background: var(--field);
            backdrop-filter: blur(12px);
            gap: 10px;
            overflow: hidden
        }

        .grid-lines {
            position: absolute;
            inset: 24px 12px 28px 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            pointer-events: none
        }

        .grid-line {
            position: relative;
            width: 100%;
            border-top: 1px dashed rgba(255, 255, 255, .2)
        }

        .grid-line span {
            position: absolute;
            left: -34px;
            top: -9px;
            font-size: 10px;
            color: var(--muted);
            width: 28px;
            text-align: right
        }

        .bar-col {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            height: 100%;
            justify-content: flex-end
        }

        .bar-val {
            font-size: 11px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 4px
        }

        .bar-fill {
            width: 36px;
            max-width: 100%;
            background: var(--accent);
            border-radius: 8px 8px 0 0;
            min-height: 6px;
            transition: height .25s
        }

        .bar-lbl {
            font-size: 11px;
            color: var(--muted);
            margin-top: 6px
        }

        .months-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 14px;
            border-radius: 12px;
            border: 1px solid var(--glass-b);
            background: var(--field);
            margin-bottom: 12px
        }

        .year-badge {
            font-size: 12px;
            border: 1px solid var(--glass-b);
            border-radius: 99px;
            padding: 2px 12px;
            color: var(--accent2)
        }

        .month-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px
        }

        .month-btn {
            font: inherit;
            font-size: 12px;
            color: #fff;
            background: var(--field);
            border: 1px solid var(--glass-b);
            border-radius: 10px;
            padding: 8px 6px;
            cursor: pointer
        }

        .month-btn.active {
            background: var(--accent);
            color: #2a1500;
            font-weight: 700
        }

        #area-print-satuan {
            display: none;
            background: var(--glass);
            border: 1px solid var(--glass-b);
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 20px
        }

        .print-satuan-head {
            padding: 14px 18px;
            border-bottom: 1px solid var(--glass-b);
            background: var(--field)
        }

        .print-satuan-head h3 {
            margin: 0;
            color: var(--accent)
        }

        .print-satuan-body {
            padding: 18px
        }

        .print-card {
            border: 1px solid var(--glass-b);
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 12px;
            background: var(--field)
        }

        .print-card-head {
            padding: 8px 14px;
            font-size: 12px;
            color: var(--accent2);
            border-bottom: 1px solid var(--glass-b)
        }

        .print-card-body {
            padding: 12px 14px;
            font-size: 13px
        }

        .print-meta-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 18px
        }

        .print-item-lbl {
            font-size: 11px;
            color: var(--muted)
        }

        .print-item-val {
            font-weight: 600
        }

        .print-uraian-box {
            border: 1px solid var(--glass-b);
            border-radius: 10px;
            padding: 10px 12px;
            white-space: pre-line
        }

        .print-doc-img {
            max-width: 100%;
            max-height: 220px;
            object-fit: contain;
            border-radius: 10px
        }

        @media(max-width:1000px) {

            .loc-grid,
            .stats-grid {
                grid-template-columns: 1fr
            }
        }

        @media(max-width:760px) {

            .brand-sub,
            .clock-pill {
                display: none
            }

            .navbar {
                padding: 10px 14px
            }
        }

        @media print {

            .navbar,
            .drawer,
            .drawer-backdrop,
            .hero,
            .filter-bar,
            .search-wrap,
            .btn-print,
            .table-footer {
                display: none !important
            }

            body {
                background: #fff;
                color: #000
            }

            body.print-satuan main.container>section:not(#area-print-satuan) {
                display: none !important
            }

            body.print-satuan #area-print-satuan {
                display: block !important;
                background: #fff;
                color: #000
            }
        }
    </style>
</head>

<body>
    <header class="navbar">
        <div class="nav-left">
            <button type="button" class="burger" id="btnMenu" aria-label="Buka menu" onclick="toggleMenu()"><span></span></button>
            <a class="brand" href="#">Vox<b>Lapor</b></a>
            <span class="brand-sub">Politeknik Negeri Bandung</span>
        </div>
        <div class="nav-right">
            <span class="clock-pill">&#9201; <strong id="jamServerText"><?= esc($waktuServerStr) ?></strong></span>
            <a href="<?= url_to('logout') ?>" class="logout-btn">Logout</a>
        </div>
    </header>

    <div class="drawer-backdrop" id="drawerBackdrop" onclick="toggleMenu(false)"></div>
    <aside class="drawer" id="drawerMenu" aria-label="Navigasi">
        <a class="on" href="#" onclick="toggleMenu(false)">Dashboard</a>
        <a href="#tabelLaporan" onclick="toggleMenu(false)">Daftar Laporan</a>
        <a href="#petaKampus" onclick="toggleMenu(false)">Lokasi Keluhan</a>
        <a href="#grafikBatang" onclick="toggleMenu(false)">Statistik</a>
    </aside>

    <section class="hero">
        <span class="badge"><i></i>Panel Petugas Sarana Prasarana</span>
        <h1>Dashboard <span>Petugas</span></h1>
        <p>Kelola laporan, melakukan verifikasi, dan tindak lanjut.</p>
    </section>

    <main class="container">
        <?php if (session()->getFlashdata('pesan')): ?>
            <div class="panel" style="padding:12px 18px;color:#7be0a0;"><?= esc(session()->getFlashdata('pesan')) ?></div>
        <?php endif ?>

        <section id="area-print-satuan">
            <div class="print-satuan-head">
                <h3>Informasi Detail Keluhan - VoxLapor POLBAN</h3>
                <p style="margin:4px 0 0;font-size:12px;color:var(--muted);">Dicetak: <span id="psWaktu"><?= esc($waktuServerStr) ?></span></p>
            </div>
            <div class="print-satuan-body">
                <div class="print-card">
                    <div class="print-card-body print-meta-grid" style="text-align:center;">
                        <div>
                            <div class="print-item-lbl">Nomor Pengaduan</div>
                            <div class="print-item-val" id="psNomor">-</div>
                        </div>
                        <div>
                            <div class="print-item-lbl">Waktu Pengaduan</div>
                            <div class="print-item-val" id="psTanggal">-</div>
                        </div>
                        <div>
                            <div class="print-item-lbl">Jenis Keluhan</div>
                            <div class="print-item-val" id="psObjek">-</div>
                        </div>
                        <div>
                            <div class="print-item-lbl">Status</div>
                            <div class="print-item-val" id="psStatus">-</div>
                        </div>
                    </div>
                </div>
                <div class="print-card">
                    <div class="print-card-head">Identitas Pelapor</div>
                    <div class="print-card-body">
                        <div class="print-item-val" id="psPelapor">-</div>
                        <div id="psIdentitasDetail" style="font-size:12px;color:var(--muted);margin-top:4px;">-</div>
                    </div>
                </div>
                <div class="print-meta-grid" style="margin-bottom:12px;">
                    <div class="print-card" style="margin:0;">
                        <div class="print-card-head">Uraian Keluhan</div>
                        <div class="print-card-body">
                            <div class="print-uraian-box" id="psDeskripsi">-</div>
                        </div>
                    </div>
                    <div class="print-card" style="margin:0;">
                        <div class="print-card-head">Informasi Lokasi</div>
                        <div class="print-card-body">
                            <div class="print-item-lbl">Gedung / Lantai / Ruangan</div>
                            <div class="print-item-val" id="psGedung" style="margin-bottom:8px;">-</div>
                            <div class="print-item-lbl">Tanggal Ditemukan</div>
                            <div class="print-item-val" id="psTglDitemukan">-</div>
                        </div>
                    </div>
                </div>
                <div class="print-meta-grid">
                    <div class="print-card" style="margin:0;">
                        <div class="print-card-head">Dampak &amp; Prioritas</div>
                        <div class="print-card-body">
                            <div class="print-item-lbl">Dampak</div>
                            <div class="print-item-val" id="psDampak" style="margin-bottom:8px;">-</div>
                            <div class="print-item-lbl">Tingkat Prioritas</div>
                            <div class="print-item-val" id="psPrioritas">-</div>
                        </div>
                    </div>
                    <div class="print-card" style="margin:0;">
                        <div class="print-card-head">Dokumentasi</div>
                        <div class="print-card-body" id="psDokumentasiWrap"><span style="color:var(--muted);">Tidak ada foto dokumentasi.</span></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="panel">
            <h3 class="panel-heading">Laporan Masuk</h3>
            <input type="search" id="cariLaporan" class="search-input" placeholder="Cari nomor pengaduan, pelapor, objek, status, atau gedung...">
            <div class="stat-grid">
                <?php foreach ([[$jmlMasuk, 'Laporan Masuk'], [$jmlTindakLanjut, 'Tindak lanjut'], [$jmlDitolak, 'Ditolak'], [$jmlDiproses, 'Proses'], [$jmlPengesahan, 'Menunggu Pengesahan'], [$jmlSelesai, 'Selesai']] as [$num, $lbl]): ?>
                    <div class="stat-card"><span class="stat-num"><?= $num ?></span><span class="stat-lbl"><?= $lbl ?></span></div>
                <?php endforeach ?>
            </div>
        </section>

        <div class="filter-bar">
            <?php foreach (['menunggu' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'semua' => 'Semua'] as $key => $label): ?>
                <a href="?status=<?= esc($key) ?>" class="filter-link <?= $statusAktif === $key ? 'active' : '' ?>"><?= esc($label) ?></a>
            <?php endforeach ?>
        </div>

        <section class="panel table-card">
            <div class="table-header-bar">
                <h3>Daftar <span>Laporan</span></h3><button type="button" class="btn-print" onclick="printSemuaLaporan()">Export / Print</button>
            </div>
            <div class="table-responsive">
                <table class="data-table" id="tabelLaporan">
                    <thead>
                        <tr>
                            <th>No. Pengaduan</th>
                            <th>Pelapor</th>
                            <th>Objek</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($laporanDashboard)): ?>
                            <tr>
                                <td colspan="5" style="text-align:center;">Belum ada riwayat laporan.</td>
                            </tr>
                            <?php else: foreach ($laporanDashboard as $l):
                                $noLaporan = $l['nomor_laporan'];
                                $gedung = $l['gedung'] ?? '-';
                                $pelapor = $l['nama_pelapor'] ?? 'Unknown';
                                $objek = $l['objek'] ?? '-';
                                $statusRaw = (string) ($l['status'] ?? '');
                                $statusLbl = $statusRaw !== '' ? ucfirst(str_replace('_', ' ', $statusRaw)) : '-';
                                $deskripsi = $l['keluhan'] ?? ($l['deskripsi'] ?? ($l['keterangan'] ?? ($l['alasan'] ?? '-')));
                                $lokasi = trim(implode(' / ', array_filter([$l['gedung'] ?? '', !empty($l['lantai']) ? 'Lt. ' . $l['lantai'] : '', $l['ruangan'] ?? ''])));
                                $identitas = trim(implode(' • ', array_filter([$l['kontak'] ?? '', $l['unit_program'] ?? '', $l['jabatan'] ?? ''])));
                                $fotoFile = !empty($l['foto']) ? basename((string)$l['foto']) : '';
                                $fotoUrl = $fotoFile !== '' ? base_url('uploads/laporan/' . $fotoFile) : '';
                            ?>
                                <tr data-search="<?= esc(strtolower("$noLaporan $gedung $pelapor $objek $statusLbl")) ?>">
                                    <td><?= esc($noLaporan) ?></td>
                                    <td><?= esc($pelapor) ?></td>
                                    <td><?= esc($objek) ?></td>
                                    <td><?= esc($statusLbl) ?></td>
                                    <td>
                                        <div class="action-links">
                                            <button type="button" class="action-btn" data-id="<?= (int)$l['id'] ?>" onclick="bukaDetail(this)">Detail</button>
                                            <button type="button" class="action-btn"
                                                data-nomor="<?= esc($noLaporan) ?>" data-tanggal="<?= esc($l['tanggal_pengaduan'] ?? ($l['tanggal_ditemukan'] ?? '-')) ?>"
                                                data-tgl-ditemukan="<?= esc($l['tanggal_ditemukan'] ?? '-') ?>" data-pelapor="<?= esc($pelapor) ?>"
                                                data-identitas-sub="<?= esc($identitas ?: '-') ?>" data-gedung="<?= esc($lokasi ?: '-') ?>"
                                                data-objek="<?= esc($objek) ?>" data-status="<?= esc($statusLbl) ?>"
                                                data-dampak="<?= esc($l['dampak'] ?? '-') ?>" data-prioritas="<?= esc($l['prioritas'] ?? '-') ?>"
                                                data-foto="<?= esc($fotoUrl) ?>" data-deskripsi="<?= esc((string)$deskripsi) ?>"
                                                onclick="exportSatuanPrint(this)">Export</button>
                                            <?php if ($statusRaw === 'menunggu'): ?>
                                                <form action="<?= base_url('petugas/setujui/' . (int)$l['id']) ?>" method="post" style="display:inline;"><?= csrf_field() ?><button type="submit" class="action-btn">Approve</button></form>
                                                <button type="button" class="action-btn" onclick="bukaTolak(<?= (int)$l['id'] ?>)">Reject</button>
                                            <?php endif ?>
                                        </div>
                                    </td>
                                </tr>
                        <?php endforeach;
                        endif ?>
                    </tbody>
                </table>
                <?php if (!empty($pager)): ?><div class="pagination-wrap"><?= $pager->links() ?></div><?php endif ?>
            </div>
            <div class="table-footer"><span id="infoJumlah">Menampilkan <?= count($laporanDashboard) ?> data</span></div>
        </section>

        <section class="panel">
            <h3 class="panel-heading">Lokasi tempat keluhan</h3>
            <div class="loc-grid">
                <div class="map-box">
                    <div id="petaKampus"></div>
                </div>
                <div class="building-card">
                    <div class="building-head">Detail Gedung</div>
                    <div class="building-body">
                        <select id="pilihGedung" class="building-select" onchange="ubahGedung()">
                            <option value="p2t">Gedung P2T</option>
                            <option value="pendopo">Pendopo Tonny Soewandito</option>
                            <option value="direktorat">Gedung Direktorat</option>
                        </select>
                        <img id="fotoGedung" class="building-photo" src="<?= base_url('assets/gedung-p2t.jpg') ?>" alt="Foto Gedung">
                        <h4 id="namaGedung" class="building-name">Gedung P2T</h4>
                        <div id="infoGedung" class="building-meta">
                            <div>3 Lantai</div>
                            <div>Gedung Pelayanan Mahasiswa</div>
                        </div>
                        <div class="coord-box">
                            <span id="coordText">[-6.87151, 107.57396]</span>
                            <button type="button" class="action-btn" onclick="salinKoordinat()">Salin</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="panel">
            <h3 class="panel-heading">Statistik (Berdasarkan Laporan Masuk)</h3>
            <div class="stats-grid">
                <div class="bars-wrap" id="grafikBatang">
                    <div class="grid-lines" id="gridLines"></div>
                    <div class="bar-col"><span class="bar-val" id="valMasuk">0</span>
                        <div class="bar-fill" id="batangMasuk"></div><span class="bar-lbl">Masuk</span>
                    </div>
                    <div class="bar-col"><span class="bar-val" id="valProses">0</span>
                        <div class="bar-fill" id="batangProses"></div><span class="bar-lbl">Proses</span>
                    </div>
                    <div class="bar-col"><span class="bar-val" id="valSelesai">0</span>
                        <div class="bar-fill" id="batangSelesai"></div><span class="bar-lbl">Selesai</span>
                    </div>
                    <div class="bar-col"><span class="bar-val" id="valDitolak">0</span>
                        <div class="bar-fill" id="batangDitolak"></div><span class="bar-lbl">Ditolak</span>
                    </div>
                </div>
                <div>
                    <div class="months-head"><span>Pilih Bulan</span><span class="year-badge"><?= $tahunServer ?></span></div>
                    <div class="month-grid" id="daftarBulan">
                        <?php foreach ($bulanList as $idx => $namaBln): ?>
                            <button type="button" class="month-btn <?= $idx === $idxBulanServer ? 'active' : '' ?>" onclick="pilihBulanStatistik(<?= $idx ?>,this)"><?= esc(substr($namaBln, 0, 3)) ?></button>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        function toggleMenu(force) {
            const open = typeof force === "boolean" ? force : !drawerMenu.classList.contains("open");
            drawerMenu.classList.toggle("open", open);
            drawerBackdrop.classList.toggle("open", open);
        }

        const baseDetailUrl = "<?= base_url('petugas/detail/') ?>",
            baseTolakUrl = "<?= base_url('petugas/tolak/') ?>";
        const csrfName = document.querySelector('meta[name="csrf-token-name"]')?.content || "";
        const csrfHash = document.querySelector('meta[name="csrf-token-value"]')?.content || "";
        const dataStatistikBulan = <?= json_encode($statistikBulanan, JSON_UNESCAPED_UNICODE) ?>;
        const statLaporanMasuk = <?= json_encode($statLaporanMasuk) ?>,
            idxBulanServer = <?= $idxBulanServer ?>;
        const hariId = <?= json_encode($hariList, JSON_UNESCAPED_UNICODE) ?>,
            blnShort = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
        let serverNowMs = <?= $timestampServer * 1000 ?>;

        function renderJamWib() {
            const d = new Date(serverNowMs);
            const p = (n) => String(n).padStart(2, "0");
            const str = `${hariId[d.getDay()]}, ${p(d.getDate())} ${blnShort[d.getMonth()]} ${d.getFullYear()}, ${p(d.getHours())}:${p(d.getMinutes())}:${p(d.getSeconds())} WIB`;
            jamServerText.textContent = str;
            if (typeof psWaktu !== "undefined" && psWaktu) psWaktu.textContent = str;
            serverNowMs += 1000;
        }
        renderJamWib();
        setInterval(renderJamWib, 1000);

        const bukaDetail = (b) => b?.dataset?.id && (location.href = baseDetailUrl + encodeURIComponent(b.dataset.id));

        function bukaTolak(id) {
            const alasan = prompt("Masukkan alasan penolakan laporan:");
            if (alasan === null) return;
            const f = document.createElement("form");
            f.method = "post";
            f.action = baseTolakUrl + encodeURIComponent(id);
            const add = (n, v) => {
                const i = document.createElement("input");
                i.type = "hidden";
                i.name = n;
                i.value = v;
                f.appendChild(i);
            };
            if (csrfName && csrfHash) add(csrfName, csrfHash);
            add("alasan_ditolak", alasan);
            document.body.appendChild(f);
            f.submit();
        }

        function updateStatistik(idx) {
            const key = String(idx + 1).padStart(2, "0");
            const item = dataStatistikBulan[key] || dataStatistikBulan[String(idx + 1)] || (idx === idxBulanServer ? statLaporanMasuk : {
                masuk: 0,
                proses: 0,
                selesai: 0,
                ditolak: 0
            });
            const vals = [+(item.masuk ?? item.total ?? 0), +(item.proses ?? item.diproses ?? 0), +(item.selesai ?? 0), +(item.ditolak ?? 0)];
            const max = Math.max(5, Math.ceil(Math.max(...vals) / 5) * 5 || 5);
            gridLines.innerHTML = [4, 3, 2, 1, 0].map(i => `<div class="grid-line"><span>${Math.round(max/4*i)}</span></div>`).join("");
            [
                ["valMasuk", "batangMasuk"],
                ["valProses", "batangProses"],
                ["valSelesai", "batangSelesai"],
                ["valDitolak", "batangDitolak"]
            ].forEach(([t, b], i) => {
                document.getElementById(t).textContent = vals[i];
                document.getElementById(b).style.height = Math.max(6, Math.round(vals[i] / max * 100)) + "%";
            });
        }

        function pilihBulanStatistik(idx, btn) {
            document.querySelectorAll("#daftarBulan .month-btn").forEach(b => b.classList.remove("active"));
            btn.classList.add("active");
            updateStatistik(idx);
        }
        updateStatistik(idxBulanServer);

        const STORAGE_KEY = "voxlapor_coords_gedung_v1";
        const dataGedung = {
            p2t: {
                nama: "Gedung P2T",
                coords: [-6.87151, 107.57396],
                foto: "<?= base_url('assets/gedung-p2t.jpg') ?>",
                info: "<div>3 Lantai</div><div>Gedung Pelayanan Mahasiswa</div>"
            },
            pendopo: {
                nama: "Pendopo Tonny Soewandito",
                coords: [-6.87195, 107.57485],
                foto: "<?= base_url('assets/pendopo.jpg') ?>",
                info: "<div>Area Terbuka &amp; Aula</div><div>Kegiatan Kampus &amp; Pertemuan</div>"
            },
            direktorat: {
                nama: "Gedung Direktorat",
                coords: [-6.87245, 107.57445],
                foto: "<?= base_url('assets/gedung-direktorat.jpg') ?>",
                info: "<div>Pusat Administrasi</div><div>Layanan Pimpinan &amp; Umum</div>"
            }
        };

        try {
            const saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || "null");
            if (saved && typeof saved === "object") {
                Object.keys(dataGedung).forEach((k) => {
                    if (Array.isArray(saved[k]) && saved[k].length === 2) {
                        dataGedung[k].coords = [+saved[k][0], +saved[k][1]];
                    }
                });
            }
        } catch (_) {}

        function buatIconGedung(nama, aktif) {
            return L.divIcon({
                className: "",
                html: `<div class="pin-gedung ${aktif ? "aktif" : ""}">${nama}</div>`,
                iconSize: [0, 0],
                iconAnchor: [0, 0]
            });
        }

        const markerGedung = {};
        let peta;
        if (typeof L !== "undefined" && petaKampus) {
            peta = L.map("petaKampus").setView(dataGedung.p2t.coords, 17);
            L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                maxZoom: 19,
                attribution: "&copy; OpenStreetMap"
            }).addTo(peta);
            Object.entries(dataGedung).forEach(([k, g]) => {
                const m = L.marker(g.coords, {
                    draggable: true,
                    icon: buatIconGedung(g.nama, k === "p2t")
                }).addTo(peta);
                m.on("click", () => {
                    pilihGedung.value = k;
                    ubahGedung();
                });
                const syncCoord = (e) => {
                    const {
                        lat,
                        lng
                    } = e.latlng;
                    g.coords = [+lat.toFixed(5), +lng.toFixed(5)];
                    if (pilihGedung.value === k) coordText.textContent = `[${g.coords[0]}, ${g.coords[1]}]`;
                };
                m.on("drag", syncCoord);
                m.on("dragend", (e) => {
                    syncCoord(e);
                    try {
                        const out = {};
                        Object.keys(dataGedung).forEach((key) => out[key] = dataGedung[key].coords);
                        localStorage.setItem(STORAGE_KEY, JSON.stringify(out));
                    } catch (_) {}
                    pilihGedung.value = k;
                    ubahGedung(false);
                });
                markerGedung[k] = m;
            });
        }

        function ubahGedung(center = true) {
            const k = pilihGedung.value,
                g = dataGedung[k] || dataGedung.p2t;
            namaGedung.textContent = g.nama;
            fotoGedung.src = g.foto;
            infoGedung.innerHTML = g.info;
            coordText.textContent = `[${g.coords[0]}, ${g.coords[1]}]`;
            Object.entries(markerGedung).forEach(([key, m]) => m.setIcon(buatIconGedung(dataGedung[key].nama, key === k)));
            if (center) peta?.setView(g.coords, 17);
        }

        function salinKoordinat() {
            const k = pilihGedung.value,
                g = dataGedung[k];
            navigator.clipboard?.writeText(`${k}: [${g.coords[0]}, ${g.coords[1]}]`);
            coordText.textContent = `Tersalin: [${g.coords[0]}, ${g.coords[1]}]`;
        }

        function exportSatuanPrint(btn) {
            const d = btn.dataset;
            psNomor.textContent = d.nomor || "-";
            psTanggal.textContent = d.tanggal || "-";
            psTglDitemukan.textContent = d.tglDitemukan || "-";
            psObjek.textContent = d.objek || "-";
            psStatus.textContent = d.status || "-";
            psPelapor.textContent = d.pelapor || "-";
            psIdentitasDetail.textContent = d.identitasSub || "-";
            psGedung.textContent = d.gedung || "-";
            psDampak.textContent = d.dampak || "-";
            psPrioritas.textContent = d.prioritas || "-";
            psDeskripsi.textContent = d.deskripsi || "-";
            psDokumentasiWrap.textContent = "";
            if (d.foto) {
                const img = document.createElement("img");
                img.className = "print-doc-img";
                img.src = d.foto;
                img.alt = "Dokumentasi";
                psDokumentasiWrap.appendChild(img);
            } else psDokumentasiWrap.innerHTML = '<span style="color:var(--muted);">Tidak ada foto dokumentasi.</span>';
            document.body.classList.add("print-satuan");
            window.print();
        }
        window.addEventListener("afterprint", () => document.body.classList.remove("print-satuan"));
        const printSemuaLaporan = () => {
            document.body.classList.remove("print-satuan");
            window.print();
        };

        cariLaporan?.addEventListener("input", function() {
            const q = this.value.toLowerCase().trim();
            let n = 0;
            document.querySelectorAll("#tabelLaporan tbody tr[data-search]").forEach(tr => {
                const show = !q || tr.dataset.search.includes(q);
                tr.style.display = show ? "" : "none";
                if (show) n++;
            });
            infoJumlah.textContent = `Menampilkan ${n} data`;
        });
    </script>
</body>

</html>