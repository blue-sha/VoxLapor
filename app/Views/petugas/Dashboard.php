<?php
/**
 * @var int $total
 * @var int $baru
 * @var int $tindak_lanjut
 * @var int $ditolak
 * @var int $proses
 * @var int $menunggu_pengadaan
 * @var int $selesai
 * @var array $laporan
 * @var \CodeIgniter\Pager\Pager|null $pager
 */

$jmlMasuk       = $total ?? 0;
$jmlTindakLanjut = $tindak_lanjut ?? ($baru ?? 0);
$jmlDitolak     = $ditolak ?? 0;
$jmlProses      = $proses ?? 0;
$jmlPengadaan   = $menunggu_pengadaan ?? 0;
$jmlSelesai     = $selesai ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - VoxLapor</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <style>
        :root {
            --primary: #1428b8;
            --primary-dark: #0b1978;
            --bg-page: #f4f6fb;
            --bg-soft: #eef2ff;
            --border: #d5def2;
            --text: #1e293b;
            --muted: #64748b;
        }
        *, *::before, *::after {
            box-sizing: border-box;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        body {
            margin: 0;
            background: var(--bg-page);
            color: var(--text);
            overflow-x: hidden;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            background: #fff;
            padding: 12px 28px;
            border-bottom: 1px solid var(--border);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            color: var(--primary-dark);
        }
        .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px 22px;
        }
        .nav-links a {
            text-decoration: none;
            color: var(--primary);
            font-weight: 600;
            font-size: 0.92rem;
        }
        .nav-links a.logout { color: #b91c1c; }

        .hero {
            background: linear-gradient(rgba(15, 23, 82, 0.78), rgba(15, 23, 82, 0.78)), #1e3a8a;
            color: #fff;
            text-align: center;
            padding: 40px 16px;
        }
        .hero h1 { margin: 0 0 8px; font-size: clamp(1.5rem, 4vw, 2rem); }
        .hero .tagline { color: #fbbf24; font-weight: 700; margin-bottom: 6px; }
        .hero p { margin: 0 auto; max-width: 640px; font-size: 0.95rem; opacity: 0.92; }

        .page-title { text-align: center; margin: 28px 16px 20px; }
        .page-title h2 { margin: 0 0 4px; color: var(--primary-dark); font-size: clamp(1.25rem, 3.5vw, 1.5rem); }
        .page-title p { margin: 0; color: var(--muted); font-size: 0.9rem; }

        .container { max-width: 1120px; margin: 0 auto 40px; padding: 0 16px; }

        .panel {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 24px;
            box-shadow: 0 4px 16px rgba(15, 23, 82, 0.04);
        }
        .panel-heading { margin: 0 0 14px; font-size: 1.1rem; font-weight: 700; color: var(--primary-dark); }

        .search-wrap { margin-bottom: 16px; }
        .search-input {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.92rem;
            background: #f8faff;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }
        .stat-card {
            border-radius: 10px;
            padding: 18px 20px;
            color: #fff;
            text-decoration: none;
            display: block;
            transition: transform 0.15s ease;
        }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-num { font-size: clamp(1.45rem, 3vw, 1.8rem); font-weight: 800; line-height: 1.1; }
        .stat-lbl { font-size: 0.88rem; opacity: 0.95; margin-top: 6px; }
        .c-navy   { background: #0d217d; }
        .c-orange { background: #f59e0b; }
        .c-red    { background: #b91c1c; }
        .c-purple { background: #6d28d9; }
        .c-blue   { background: #1d4ed8; }
        .c-green  { background: #2e7d5b; }

        .table-card { padding: 0; overflow: hidden; }
        .table-header-bar {
            background: var(--primary);
            color: #fff;
            padding: 14px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .table-header-bar h3 { margin: 0; font-size: 1.05rem; }
        .btn-print {
            background: #fff;
            color: var(--primary-dark);
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
            font-weight: 700;
            font-size: 0.8rem;
            cursor: pointer;
        }
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        table.data-table {
            width: 100%;
            min-width: 600px;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        table.data-table thead th {
            background: var(--primary-dark);
            color: #fff;
            text-align: left;
            padding: 11px 16px;
            font-weight: 600;
            white-space: nowrap;
        }
        table.data-table tbody tr {
            background: var(--primary);
            color: #fff;
            border-bottom: 1px solid rgba(255,255,255,0.16);
        }
        table.data-table tbody td {
            padding: 12px 16px;
            vertical-align: middle;
        }
        .action-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        .action-btn {
            background: none;
            border: none;
            color: #fff;
            font-weight: 700;
            font-size: 0.82rem;
            cursor: pointer;
            text-decoration: underline;
            padding: 0;
        }
        .table-footer {
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            background: #fff;
            font-size: 0.88rem;
        }
        .more-link { color: var(--primary-dark); font-weight: 700; text-decoration: none; }

        .loc-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }
        .map-box {
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            background: #eef2ff;
            min-height: 280px;
            position: relative;
            z-index: 1;
        }
        #petaKampus {
            width: 100%;
            height: 280px;
        }
        .label-gedung-peta {
            background: #0b1978;
            color: #fff;
            border: 1px solid #fff;
            border-radius: 6px;
            padding: 3px 8px;
            font-size: 0.76rem;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(11, 25, 120, 0.35);
        }
        .label-gedung-peta.aktif {
            background: #d97706;
            color: #fff;
        }
        .label-gedung-peta::before {
            display: none;
        }
        .building-card {
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }
        .building-head {
            background: var(--primary);
            color: #fff;
            padding: 10px 14px;
            font-weight: 700;
            font-size: 0.9rem;
        }
        .building-body { padding: 14px; }
        .building-select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            margin-bottom: 12px;
            font-size: 0.88rem;
            background: #fff;
        }
        .building-photo {
            width: 100%;
            height: 125px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
            display: block;
            background: #eef2ff;
        }
        .building-name { margin: 0 0 8px; color: var(--primary-dark); font-size: 1rem; }
        .building-meta { font-size: 0.82rem; color: var(--muted); line-height: 1.6; }

        .stats-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr);
            gap: 18px;
        }
        .bars-wrap {
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            height: 180px;
            padding: 16px 12px 8px;
            border-bottom: 1px solid var(--border);
            gap: 8px;
        }
        .bar-col {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            max-width: 56px;
            height: 100%;
            justify-content: flex-end;
        }
        .bar-fill {
            width: 32px;
            max-width: 100%;
            background: var(--primary);
            border-radius: 6px 6px 0 0;
            min-height: 8px;
            transition: height 0.25s ease;
        }
        .bar-lbl { font-size: 0.78rem; color: var(--muted); margin-top: 6px; }
        .months-head {
            background: var(--primary-dark);
            color: #fff;
            padding: 10px 14px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .year-badge {
            background: #fff;
            color: var(--primary-dark);
            padding: 2px 10px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.8rem;
        }
        .month-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
        }
        .month-btn {
            border: 1px solid var(--border);
            background: #fff;
            color: var(--primary-dark);
            border-radius: 6px;
            padding: 7px 6px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
        }
        .month-btn.active {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        @media (max-width: 820px) {
            .stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .loc-grid, .stats-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 520px) {
            .stat-grid { grid-template-columns: 1fr; }
            .topbar { flex-direction: column; gap: 10px; padding: 12px 16px; }
            .month-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media print {
            .topbar, .hero, .search-wrap, .btn-print, .table-footer, dialog { display: none !important; }
        }
    </style>
</head>
<body>

<header class="topbar">
    <div class="brand">
        <span>VoxLapor</span>
    </div>
    <nav class="nav-links">
        <a href="<?= base_url('petugas/dashboard') ?>">Home</a>
        <a href="<?= base_url('petugas/riwayat') ?>">Riwayat</a>
        <a href="<?= base_url('petugas/keluhan') ?>">Keluhan</a>
        <a href="<?= url_to('logout') ?>" class="logout">Logout</a>
    </nav>
</header>

<section class="hero">
    <h1>Selamat Datang di VoxLapor</h1>
    <div class="tagline">Suara anda, Perubahan untuk Kita</div>
    <p>Sampaikan laporan dan pengaduan terkait fasilitas serta layanan prasarana kampus dengan mudah dan cepat.</p>
</section>

<div class="page-title">
    <h2>Dashboard Petugas</h2>
    <p>Kelola laporan, melakukan verifikasi, dan tindak lanjut.</p>
</div>

<main class="container">
    <?php if (session()->getFlashdata('pesan')): ?>
        <div class="panel" style="padding:12px 18px; color:#15803d; background:#dcfce7; border-color:#86efac;">
            <?= esc(session()->getFlashdata('pesan')) ?>
        </div>
    <?php endif ?>

    <!-- Kartu Statistik -->
    <section class="panel">
        <h3 class="panel-heading">Laporan Masuk</h3>
        <div class="search-wrap">
            <input type="search" id="cariLaporan" class="search-input" placeholder="Cari nama gedung atau ID..">
        </div>
        <div class="stat-grid">
            <a href="<?= base_url('petugas/keluhan?status=semua') ?>" class="stat-card c-navy">
                <div class="stat-num"><?= (int) $jmlMasuk ?></div>
                <div class="stat-lbl">Laporan Masuk</div>
            </a>
            <a href="<?= base_url('petugas/keluhan?status=menunggu') ?>" class="stat-card c-orange">
                <div class="stat-num"><?= (int) $jmlTindakLanjut ?></div>
                <div class="stat-lbl">Tindak lanjut</div>
            </a>
            <a href="<?= base_url('petugas/keluhan?status=ditolak') ?>" class="stat-card c-red">
                <div class="stat-num"><?= (int) $jmlDitolak ?></div>
                <div class="stat-lbl">Ditolak</div>
            </a>
            <a href="<?= base_url('petugas/keluhan?status=diproses') ?>" class="stat-card c-purple">
                <div class="stat-num"><?= (int) $jmlProses ?></div>
                <div class="stat-lbl">Proses</div>
            </a>
            <a href="<?= base_url('petugas/keluhan?status=menunggu_pengadaan') ?>" class="stat-card c-blue">
                <div class="stat-num"><?= (int) $jmlPengadaan ?></div>
                <div class="stat-lbl">Menunggu Pengadaan</div>
            </a>
            <a href="<?= base_url('petugas/keluhan?status=selesai') ?>" class="stat-card c-green">
                <div class="stat-num"><?= (int) $jmlSelesai ?></div>
                <div class="stat-lbl">Selesai</div>
            </a>
        </div>
    </section>

    <!-- Daftar Laporan -->
    <section class="panel table-card">
        <div class="table-header-bar">
            <h3>Daftar Laporan</h3>
            <button type="button" class="btn-print" onclick="window.print()">Export / Print</button>
        </div>
        <div class="table-responsive">
            <table class="data-table" id="tabelLaporan">
                <thead>
                    <tr>
                        <th>Nomor Pengaduan</th>
                        <th>Pelapor</th>
                        <th>Objek</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($laporan)): ?>
                        <tr>
                            <td colspan="5" style="text-align:center;">Belum ada riwayat laporan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($laporan as $l): ?>
                            <?php
                                $noLaporan = $l['nomor_laporan'] ?? ('LAP-' . $l['id']);
                                $gedung    = $l['gedung'] ?? '';
                            ?>
                            <tr data-search="<?= esc(strtolower($noLaporan . ' ' . $gedung . ' ' . ($l['nama_pelapor'] ?? '') . ' ' . ($l['objek'] ?? ''))) ?>">
                                <td><?= esc($noLaporan) ?></td>
                                <td><?= esc($l['nama_pelapor']) ?></td>
                                <td><?= esc($l['objek']) ?></td>
                                <td><?= esc(ucfirst(str_replace('_', ' ', $l['status']))) ?></td>
                                <td>
                                    <div class="action-links">
                                        <?php if ($l['status'] === 'menunggu'): ?>
                                            <form action="<?= base_url('petugas/setujui/' . $l['id']) ?>" method="post" style="display:inline;">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="action-btn">Approve</button>
                                            </form>
                                            <button type="button" class="action-btn" onclick="bukaTolak(<?= (int) $l['id'] ?>)">Reject</button>
                                        <?php endif ?>
                                        <a href="<?= base_url('petugas/detail/' . $l['id']) ?>" class="action-btn">Detail</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            <div><?= isset($pager) && $pager ? $pager->links() : '' ?></div>
            <a href="<?= base_url('petugas/keluhan') ?>" class="more-link">Selengkapnya &gt;</a>
        </div>
    </section>

    <!-- Lokasi Tempat Keluhan -->
    <section class="panel">
        <h3 class="panel-heading">Lokasi tempat keluhan</h3>
        <div class="loc-grid">
            <div class="map-box">
                <div id="petaKampus" aria-label="Peta Lokasi Kampus POLBAN"></div>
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
                        <div>Laboratorium Komputer, Ruang Kelas, Ruang Layanan</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik Bulanan -->
    <section class="panel">
        <div class="stats-grid">
            <div>
                <h3 id="judulStatistik" class="panel-heading">Statistik Bulan November</h3>
                <div class="bars-wrap" id="grafikMingguan">
                    <div class="bar-col"><div class="bar-fill" style="height:35px;"></div><span class="bar-lbl">w1</span></div>
                    <div class="bar-col"><div class="bar-fill" style="height:77px;"></div><span class="bar-lbl">w2</span></div>
                    <div class="bar-col"><div class="bar-fill" style="height:105px;"></div><span class="bar-lbl">w3</span></div>
                    <div class="bar-col"><div class="bar-fill" style="height:84px;"></div><span class="bar-lbl">w4</span></div>
                </div>
            </div>
            <div>
                <div class="months-head">
                    <span>Statistik bulanan</span>
                    <span class="year-badge"><?= date('Y') ?></span>
                </div>
                <div class="month-grid" id="daftarBulan">
                    <?php
                    $bulanList = [
                        'Januari', 'Februari', 'Maret', 'April',
                        'Mei', 'Juni', 'Juli', 'Agustus',
                        'September', 'Oktober', 'November', 'Desember'
                    ];
                    foreach ($bulanList as $idx => $b):
                        $active = ($b === 'November') ? 'active' : '';
                    ?>
                        <button type="button" class="month-btn <?= $active ?>" data-bulan="<?= esc($b) ?>" onclick="pilihBulan(this, <?= $idx ?>)">
                            <?= esc($b) ?>
                        </button>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Modal Tolak Laporan -->
<dialog id="popup-tolak" style="border:1px solid #d5def2; border-radius:10px; padding:20px; max-width:420px; width:90%;">
    <form method="post" id="form-tolak">
        <?= csrf_field() ?>
        <h3 style="margin-top:0; color:#0b1978;">Tolak Laporan</h3>
        <label for="alasan" style="display:block; margin-bottom:6px; font-weight:600;">Alasan penolakan:</label>
        <textarea name="alasan" id="alasan" rows="4" style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;" required></textarea>
        <div style="margin-top:14px; display:flex; gap:8px; justify-content:flex-end;">
            <button type="button" onclick="document.getElementById('popup-tolak').close()" style="padding:8px 14px; border-radius:6px; border:1px solid #cbd5e1; background:#fff; cursor:pointer;">Batal</button>
            <button type="submit" style="padding:8px 14px; border-radius:6px; border:none; background:#b91c1c; color:#fff; font-weight:600; cursor:pointer;">Tolak</button>
        </div>
    </form>
</dialog>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
function bukaTolak(id) {
    document.getElementById('form-tolak').action = '<?= base_url('petugas/tolak') ?>/' + id;
    document.getElementById('alasan').value = '';
    document.getElementById('popup-tolak').showModal();
}

document.getElementById('cariLaporan').addEventListener('input', function() {
    const q = this.value.trim().toLowerCase();
    const rows = document.querySelectorAll('#tabelLaporan tbody tr[data-search]');
    rows.forEach(row => {
        const hay = row.getAttribute('data-search') || '';
        row.style.display = hay.includes(q) ? '' : 'none';
    });
});

const dataGedung = {
    p2t: {
        nama: 'Gedung P2T',
        foto: '<?= base_url('assets/gedung-p2t.jpg') ?>',
        lat: -6.87185,
        lng: 107.57510,
        info: '<div>3 Lantai</div><div>Gedung Pelayanan Mahasiswa</div><div>Laboratorium Komputer, Ruang Kelas, Ruang Layanan</div>'
    },
    pendopo: {
        nama: 'Pendopo Tonny Soewandito',
        foto: '<?= base_url('assets/gedung-pendopo.jpg') ?>',
        lat: -6.87274,
        lng: 107.57420,
        info: '<div>4 Lantai</div><div>Pendopo Kampus POLBAN</div><div>Lab Jaringan, Ruang Dosen, Ruang Kelas</div>'
    },
    direktorat: {
        nama: 'Gedung Direktorat',
        foto: '<?= base_url('assets/gedung-rektorat.jpg') ?>',
        lat: -6.87229,
        lng: 107.57460,
        info: '<div>5 Lantai</div><div>Pusat Administrasi Kampus</div><div>Ruang Layanan Umum, Aula, Ruang Rapat</div>'
    }
};

const peta = L.map('petaKampus').setView([dataGedung.p2t.lat, dataGedung.p2t.lng], 17);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap'
}).addTo(peta);

const markerMap = {};

Object.keys(dataGedung).forEach((key) => {
    const item = dataGedung[key];
    const marker = L.marker([item.lat, item.lng])
        .addTo(peta)
        .bindPopup('<b>' + item.nama + '</b>');

    marker.bindTooltip(item.nama, {
        permanent: true,
        direction: 'top',
        offset: [0, -28],
        className: 'label-gedung-peta' + (key === 'p2t' ? ' aktif' : '')
    });

    marker.on('click', () => {
        document.getElementById('pilihGedung').value = key;
        ubahGedung();
    });

    markerMap[key] = marker;
});

function ubahGedung() {
    const key = document.getElementById('pilihGedung').value;
    const item = dataGedung[key] || dataGedung.p2t;
    document.getElementById('namaGedung').textContent = item.nama;
    document.getElementById('fotoGedung').src = item.foto;
    document.getElementById('fotoGedung').alt = 'Foto ' + item.nama;
    document.getElementById('infoGedung').innerHTML = item.info;

    Object.keys(markerMap).forEach((k) => {
        const tooltipEl = markerMap[k].getTooltip()?.getElement();
        if (tooltipEl) {
            tooltipEl.classList.toggle('aktif', k === key);
        }
    });

    peta.setView([item.lat, item.lng], 17);
    markerMap[key].openPopup();
}

const polaMingguan = [
    [20, 35, 30, 25], [30, 45, 40, 35], [40, 50, 60, 45], [25, 40, 55, 30],
    [35, 60, 50, 40], [45, 55, 70, 50], [30, 45, 40, 35], [50, 65, 55, 45],
    [40, 50, 65, 55], [35, 55, 60, 45], [25, 55, 75, 60], [30, 50, 65, 40]
];

function pilihBulan(btn, idx) {
    document.querySelectorAll('.month-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const namaBulan = btn.getAttribute('data-bulan');
    document.getElementById('judulStatistik').textContent = 'Statistik Bulan ' + namaBulan;

    const vals = polaMingguan[idx] || [25, 55, 75, 60];
    const bars = document.querySelectorAll('#grafikMingguan .bar-fill');
    bars.forEach((bar, i) => {
        const pct = vals[i] || 20;
        bar.style.height = Math.max(8, Math.round((pct / 100) * 140)) + 'px';
    });
}
</script>
</body>
</html>     