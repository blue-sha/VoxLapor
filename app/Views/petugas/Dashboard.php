<?php

/**
 * @var int $total
 * @var int $totalLaporan
 * @var int $baru
 * @var int $tindak_lanjut
 * @var int $ditolak
 * @var int $diproses
 * @var int $menunggu_pengesahan
 * @var int $selesai
 * @var array $laporan
 * @var \CodeIgniter\Pager\Pager|null $pager
 */

$totalLaporan = count($laporan);
$jmlMasuk = (isset($total) && (int) $total > 0)
    ? (int) $total
    : ((isset($pager) && is_object($pager) && method_exists($pager, 'getTotal') && (int) $pager->getTotal() > 0)
        ? (int) $pager->getTotal()
        : $totalLaporan);

date_default_timezone_set('Asia/Jakarta');

$statusAktif     = $status ?? ($_GET['status'] ?? 'semua');
$jmlMasuk        = $total ?? 0;
$jmlTindakLanjut = $tindak_lanjut ?? ($baru ?? 0);
$jmlDitolak      = $ditolak ?? 0;
$jmlDiproses     = $diproses ?? 0;
$jmlPengesahan   = $menunggu_pengesahan ?? 0;
$jmlSelesai      = $selesai ?? 0;

$usernamePetugas = '';
if (function_exists('auth') && auth()->loggedIn() && auth()->user()) {
    $usernamePetugas = auth()->user()->username ?? (auth()->user()->email ?? '');
}
if ($usernamePetugas === '' && session()->has('username')) {
    $usernamePetugas = (string) session()->get('username');
}
if ($usernamePetugas === '') {
    $usernamePetugas = 'Petugas';
}

$bulanList = [
    'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember'
];

$hariList = [
    'Minggu',
    'Senin',
    'Selasa',
    'Rabu',
    'Kamis',
    'Jumat',
    'Sabtu'
];

$tahunServer     = (int) date('Y');
$idxBulanServer  = max(0, min(11, (int) date('n') - 1));
$bulanServerNama = $bulanList[$idxBulanServer];
$namaHariServer  = $hariList[(int) date('w')];
$waktuServerStr  = $namaHariServer . ', ' . date('d M Y, H:i:s') . ' WIB';
$timestampServer = time();

$laporanDashboard = $laporan ?? [];
$totalLaporanList = count($laporanDashboard);

$encrypter = \Config\Services::encrypter();
foreach ($laporanDashboard as &$row) {
    $id = (int) ($row['id'] ?? 0);
    $row['ref_token'] = $id > 0 ? bin2hex($encrypter->encrypt((string) $id)) : '';
}
unset($row);

$lokasiMap      = $lokasiMap ?? [];
$lokasiKeys     = array_keys($lokasiMap);
$firstLokasiKey = $lokasiKeys[0] ?? '';
$firstLokasi    = $firstLokasiKey !== '' ? $lokasiMap[$firstLokasiKey] : null;
$totalLokasi    = count($lokasiMap);
$totalBerTitik  = 0;
foreach ($lokasiMap as $loc) {
    if ($loc['lat'] !== null && $loc['lng'] !== null) {
        $totalBerTitik++;
    }
}

$statusBadgeMap = [
    'menunggu'            => 'status-warn',
    'diproses'            => 'status-purple',
    'tindak lanjut'       => 'status-orange',
    'menunggu pengesahan' => 'status-info',
    'menunggu_pengesahan' => 'status-info',
    'selesai'             => 'status-success',
    'ditolak'             => 'status-danger',
];

$prioritasBadgeMap = [
    'rendah'          => 'priority-rendah',
    'sedang'          => 'priority-sedang',
    'tinggi'          => 'priority-tinggi',
    'sangat mendesak' => 'priority-mendesak',
];
?>
<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Hero (Standar Dashboard User + Waktu Server) -->
<section class="container gt-hero">
    <div class="gt-hero-top">
        <div class="hero-badge">Layanan Aspirasi &amp; Pengaduan Sarana Prasarana</div>
        <div class="server-pill">
            <i class="bi bi-clock" aria-hidden="true"></i>
            <span>Waktu Server: <strong id="jamServerText"><?= esc($waktuServerStr) ?></strong></span>
        </div>
    </div>
    <h1 class="gt-hero-title">Vox<span class="gt-accent">Lapor</span></h1>
    <p class="gt-hero-welcome">Selamat datang <?= esc($usernamePetugas) ?> di dashboard petugas</p>
    <p class="gt-hero-sub">Kelola laporan, lakukan verifikasi dan tindak lanjut.</p>
</section>

<div class="container d-flex flex-column gap-4 pb-5">
    <!-- Flash Message -->
    <?php if (session()->getFlashdata('pesan')): ?>
        <div class="alert alert-success alert-dismissible fade show glass-alert mb-0" role="alert">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i><?= esc(session()->getFlashdata('pesan')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show glass-alert mb-0" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i><?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif ?>

    <!-- 1. Laporan Masuk (2 Baris x 3 Kolom) -->
    <section class="glass-panel" id="statistik-ringkasan">
        <h2 class="section-heading">Laporan <span>masuk</span></h2>
        <div class="stat-grid">
            <button type="button" class="stat-card b-navy <?= $statusAktif === 'semua' ? 'active-filter' : '' ?>" onclick="filterByStatus('semua', this)">
                <div class="stat-num"><?= (int) $jmlMasuk ?></div>
                <div class="stat-lbl">Laporan masuk</div>
            </button>
            <button type="button" class="stat-card b-purple <?= $statusAktif === 'diproses' ? 'active-filter' : '' ?>" onclick="filterByStatus('diproses', this)">
                <div class="stat-num"><?= (int) $jmlDiproses ?></div>
                <div class="stat-lbl">Proses</div>
            </button>
            <button type="button" class="stat-card b-orange <?= $statusAktif === 'tindak lanjut' ? 'active-filter' : '' ?>" onclick="filterByStatus('tindak lanjut', this)">
                <div class="stat-num"><?= (int) $jmlTindakLanjut ?></div>
                <div class="stat-lbl">Tindak lanjut</div>
            </button>
            <button type="button" class="stat-card b-red <?= $statusAktif === 'ditolak' ? 'active-filter' : '' ?>" onclick="filterByStatus('ditolak', this)">
                <div class="stat-num"><?= (int) $jmlDitolak ?></div>
                <div class="stat-lbl">Ditolak</div>
            </button>
            <button type="button" class="stat-card b-blue <?= $statusAktif === 'menunggu_pengesahan' ? 'active-filter' : '' ?>" onclick="filterByStatus('menunggu_pengesahan', this)">
                <div class="stat-num"><?= (int) $jmlPengesahan ?></div>
                <div class="stat-lbl">Menunggu Pengesahan</div>
            </button>
            <button type="button" class="stat-card b-green <?= $statusAktif === 'selesai' ? 'active-filter' : '' ?>" onclick="filterByStatus('selesai', this)">
                <div class="stat-num"><?= (int) $jmlSelesai ?></div>
                <div class="stat-lbl">Selesai</div>
            </button>
        </div>
    </section>

    <!-- 2. Filter Data -->
    <section class="glass-panel" id="filter-data">
        <div class="section-head">
            <h2 class="section-heading">Filter <span>Data</span></h2>
            <a href="<?= base_url('ekspor'); ?>" class="btn btn-glass-secondary btn-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-printer" aria-hidden="true"></i>
                <span>Export/print</span>
            </a>
        </div>

        <div class="filter-grid">
            <div>
                <label for="cariLaporan" class="form-label fw-semibold small gt-muted">Cari Laporan</label>
                <div class="glass-input-group">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="search" id="cariLaporan" class="form-control" placeholder="Cari nomor, nama pelapor, lokasi, atau lainnya...">
                </div>
            </div>
            <div>
                <label for="filterStatus" class="form-label fw-semibold small gt-muted">Status</label>
                <div class="glass-input-group">
                    <i class="bi bi-funnel" aria-hidden="true"></i>
                    <select id="filterStatus" class="form-select" onchange="terapkanFilter(true)">
                        <?php
                        $filters = [
                            'semua'               => 'Semua',
                            'diproses'            => 'Proses',
                            'tindak lanjut'       => 'Tindak Lanjut',
                            'ditolak'             => 'Ditolak',
                            'menunggu_pengesahan' => 'Menunggu Pengesahan',
                            'selesai'             => 'Selesai',
                        ];
                        foreach ($filters as $key => $label):
                        ?>
                            <option value="<?= esc($key) ?>" <?= $statusAktif === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="filter-subgrid">
            <div>
                <label for="filterTanggal" class="form-label fw-semibold small gt-muted">Rentang Tanggal</label>
                <div class="glass-input-group">
                    <i class="bi bi-calendar3" aria-hidden="true"></i>
                    <input type="text" id="filterTanggal" class="form-control" placeholder="DD/MM/YYYY">
                </div>
            </div>
            <div>
                <label for="filterKategori" class="form-label fw-semibold small gt-muted">Kategori</label>
                <div class="glass-input-group">
                    <i class="bi bi-tags" aria-hidden="true"></i>
                    <select id="filterKategori" class="form-select" onchange="terapkanFilter(true)">
                        <option value="semua">Semua</option>
                        <?php
                        $kategoriSet = [];
                        foreach ($laporanDashboard as $row) {
                            $kat = trim((string) ($row['kategori'] ?? ($row['objek'] ?? '')));
                            if ($kat !== '') {
                                $kategoriSet[$kat] = $kat;
                            }
                        }
                        foreach ($kategoriSet as $kat):
                        ?>
                            <option value="<?= esc(strtolower($kat)) ?>"><?= esc($kat) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- Daftar Laporan (Struktur & Pagination dari Dashboard User, Isi Card tetap Petugas) -->
    <section class="glass-panel" id="petugas-daftar-section" aria-labelledby="daftar-laporan-title">
        <div class="section-head">
            <h2 id="daftar-laporan-title" class="section-heading">
                Daftar <span>Laporan</span>
                <small class="ms-2 gt-muted fw-semibold" style="font-size: .88rem;">(<span id="petugasVisibleCount"><?= (int) $totalLaporanList ?></span> laporan)</small>
            </h2>
        </div>

        <div id="petugas-wadah-tabel" data-ajax-pagination>
            <div class="dash-report-grid" id="listLaporan">
                <?php foreach ($laporanDashboard as $l): ?>
                    <?php
                    $idLaporan    = (int) ($l['id'] ?? 0);
                    $noLaporan    = $l['nomor_laporan'] ?? ($l['nomor_pengaduan'] ?? '-');
                    $gedung       = $l['gedung'] ?? '-';
                    $lokasi       = $l['lokasi'] ?? $gedung;
                    $pelapor      = $l['nama_pelapor'] ?? 'Unknown';
                    $objek        = $l['objek'] ?? '-';
                    $kategori     = strtolower((string) ($l['kategori'] ?? $objek));
                    $statusRaw    = strtolower(trim((string) ($l['status'] ?? '')));
                    $statusLbl    = $statusRaw !== '' ? ucfirst(str_replace('_', ' ', $statusRaw)) : '-';
                    $statusCls    = $statusBadgeMap[$statusRaw] ?? '';
                    $deskripsi    = $l['deskripsi'] ?? ($l['keluhan'] ?? ($l['keterangan'] ?? '-'));
                    $prioritas    = strtolower(trim(str_replace('_', ' ', (string) ($l['prioritas'] ?? ($l['tingkat_prioritas'] ?? 'Rendah')))));
                    $prioritasCls = $prioritasBadgeMap[$prioritas] ?? 'priority-rendah';
                    $tanggalRaw   = (string) (($l['tanggal_laporan'] ?? ''));
                    ?>
                    <article class="report-card"
                        data-report-row
                        data-status="<?= esc($statusRaw, 'attr') ?>"
                        data-kategori="<?= esc($kategori, 'attr') ?>"
                        data-tanggal="<?= esc($tanggalRaw, 'attr') ?>"
                        data-search="<?= esc(strtolower($noLaporan . ' ' . $gedung . ' ' . $lokasi . ' ' . $pelapor . ' ' . $objek . ' ' . $deskripsi), 'attr') ?>">
                        <div class="report-body">
                            <div class="dash-report-top">
                                <span class="report-code mb-0"><?= esc($noLaporan) ?></span>
                                <span class="status-badge <?= esc($statusCls, 'attr') ?>"><?= esc($statusLbl) ?></span>
                            </div>

                            <div class="small gt-muted mb-1">
                                <i class="bi bi-person me-1 gt-accent" aria-hidden="true"></i>Pelapor: <strong style="color:var(--gt-ink);"><?= esc($pelapor) ?></strong>
                            </div>
                            <h3 class="report-title"><?= esc($objek) ?></h3>
                            <div class="report-loc">
                                <i class="bi bi-geo-alt me-1 gt-accent" aria-hidden="true"></i><?= esc($lokasi) ?>
                            </div>
                            <?php if (!empty($deskripsi) && $deskripsi !== '-'): ?>
                                <p class="report-desc mb-0 dash-report-desc-clamp">
                                    <?= esc($deskripsi) ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="dash-report-foot">
                            <span class="priority-pill <?= esc($prioritasCls, 'attr') ?>">
                                Prioritas: <?= esc(ucwords($prioritas)) ?>
                            </span>

                            <div class="dash-report-actions">
                                <?php if ($statusRaw === 'menunggu'): ?>
                                    <form action="<?= base_url('petugas/setujui/' . $idLaporan) ?>" method="post" class="m-0">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn-approve">Approve</button>
                                    </form>
                                    <button type="button" class="btn-reject" onclick="bukaTolak(<?= $idLaporan ?>)">Reject</button>
                                <?php endif ?>

                                <form action="<?= base_url('keluhan/detail') ?>" method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="ref" value="<?= esc($l['ref_token'] ?? '', 'attr') ?>">
                                    <button type="submit" class="btn-detail">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                        <span>Detail</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div data-report-empty class="text-center gt-muted py-5 <?= $totalLaporanList > 0 ? 'd-none' : '' ?>">
                <?= $totalLaporanList > 0 ? 'Tidak ada laporan yang sesuai dengan filter ini.' : 'Belum ada riwayat laporan.' ?>
            </div>

            <div class="pagination-wrap" id="petugasClientPagination" hidden></div>
        </div>
    </section>

    <!-- 4. Statistik Mingguan & Bulanan -->
    <section class="stats-grid" id="statistik-bulanan">
        <div class="chart-card">
            <h2 class="section-heading" id="judulStatistik">Statistik Bulan <span><?= esc($bulanServerNama) ?></span></h2>
            <div class="chart-canvas-wrap" id="grafikMingguan">
                <div class="chart-gridlines">
                    <div class="chart-gridline"><span>10</span></div>
                    <div class="chart-gridline"><span>8</span></div>
                    <div class="chart-gridline"><span>5</span></div>
                    <div class="chart-gridline"><span>3</span></div>
                    <div class="chart-gridline"><span>0</span></div>
                </div>
                <div class="bar-col">
                    <span class="bar-val" id="val-w1">0</span>
                    <div class="bar-fill" style="height:4px;"></div>
                    <span class="bar-lbl">w1</span>
                </div>
                <div class="bar-col">
                    <span class="bar-val" id="val-w2">0</span>
                    <div class="bar-fill" style="height:4px;"></div>
                    <span class="bar-lbl">w2</span>
                </div>
                <div class="bar-col">
                    <span class="bar-val" id="val-w3">0</span>
                    <div class="bar-fill" style="height:4px;"></div>
                    <span class="bar-lbl">w3</span>
                </div>
                <div class="bar-col">
                    <span class="bar-val" id="val-w4">0</span>
                    <div class="bar-fill" style="height:4px;"></div>
                    <span class="bar-lbl">w4</span>
                </div>
            </div>
        </div>

        <div class="chart-card">
            <div class="months-head">
                <h2 class="section-heading mb-0">Statistik <span>Bulanan</span></h2>
                <span class="year-badge"><?= $tahunServer ?></span>
            </div>
            <div class="month-grid" id="daftarBulan">
                <?php foreach ($bulanList as $idx => $b): ?>
                    <?php $active = ($idx === $idxBulanServer) ? 'active' : ''; ?>
                    <button type="button" class="month-btn <?= $active ?>" data-bulan="<?= esc($b) ?>" onclick="pilihBulan(this, <?= $idx ?>)">
                        <?= esc($b) ?>
                    </button>
                <?php endforeach ?>
            </div>
        </div>
    </section>

    <!-- 5. Lokasi Tempat Keluhan (Tanpa Menu Pencarian) -->
    <section class="glass-panel" id="lokasi-keluhan">
        <div class="section-head">
            <h2 class="section-heading">Lokasi tempat <span>keluhan</span></h2>
            <div class="loc-header-actions">
                <span class="loc-counter-note">
                    Titik di peta: <?= (int) $totalBerTitik ?>/<?= (int) $totalLokasi ?> lokasi (Read-only)
                </span>
                <button type="button" class="btn btn-glass-secondary btn-sm" onclick="lihatSemuaTitikPetugas()">Lihat Semua Titik</button>
            </div>
        </div>

        <div class="loc-grid">
            <div class="map-shell">
                <div id="petaKampus" aria-label="Peta Lokasi Kampus POLBAN"></div>
            </div>

            <div class="building-panel">
                <div class="building-label">Detail lokasi (hanya lihat)</div>

                <!-- Dropdown Lokasi -->
                <div class="glass-input-group">
                    <i class="bi bi-building" aria-hidden="true"></i>
                    <select id="pilihGedung" class="form-select" onchange="ubahGedung(true)">
                        <?php if (empty($lokasiMap)): ?>
                            <option value="">Data lokasi belum tersedia</option>
                        <?php else: ?>
                            <?php foreach ($lokasiMap as $key => $loc): ?>
                                <?php $punyaTitik = ($loc['lat'] !== null && $loc['lng'] !== null); ?>
                                <option value="<?= esc($key, 'attr') ?>">
                                    <?= esc($loc['nama']) ?><?= $punyaTitik ? '' : ' • belum ada titik' ?>
                                </option>
                            <?php endforeach ?>
                        <?php endif ?>
                    </select>
                </div>

                <h3 id="namaGedung" class="building-name"><?= esc($firstLokasi['nama'] ?? '-') ?></h3>
                <div id="infoGedung" class="building-meta">
                    <?php if ($firstLokasi): ?>
                        <div class="building-meta-item"><span><strong>Tipe:</strong> <?= esc($firstLokasi['tipe_lokasi']) ?></span></div>
                        <div class="building-meta-item"><span><strong>Lantai:</strong> <?= esc($firstLokasi['jumlah_lantai']) ?></span></div>
                        <div class="building-meta-item"><span><strong>Fungsi:</strong> <?= esc($firstLokasi['fungsi']) ?></span></div>
                        <div class="building-meta-item"><span><strong>Ruangan:</strong> <?= esc($firstLokasi['ruangan_singkat'] ?: 'Belum tercatat') ?></span></div>
                    <?php else: ?>
                        <div class="building-meta-item"><span>Belum ada data lokasi di database.</span></div>
                    <?php endif ?>
                </div>
                <div id="infoKoordinat" class="coord-note">
                    <?php if ($firstLokasi && $firstLokasi['lat'] !== null && $firstLokasi['lng'] !== null): ?>
                        <?= esc($firstLokasi['nama']) ?> -&gt; lat: <?= esc((string) $firstLokasi['lat']) ?>, lng: <?= esc((string) $firstLokasi['lng']) ?>
                    <?php else: ?>
                        Koordinat belum diatur oleh admin.
                    <?php endif ?>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Tolak Laporan -->
<dialog id="popup-tolak" class="glass-dialog">
    <form method="post" id="form-tolak">
        <?= csrf_field() ?>
        <h3 class="fs-5 fw-bold mb-3" style="color:var(--gt-danger-text);">Tolak Laporan</h3>
        <label for="alasan" class="form-label fw-semibold small gt-muted">Alasan penolakan:</label>
        <div class="glass-textarea-group">
            <i class="bi bi-chat-left-text" aria-hidden="true"></i>
            <textarea name="alasan" id="alasan" rows="4" class="form-control" required></textarea>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="button" class="btn btn-glass-secondary btn-sm" onclick="document.getElementById('popup-tolak').close()">Batal</button>
            <button type="submit" class="btn btn-glass-danger btn-sm">Tolak</button>
        </div>
    </form>
</dialog>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    const tahunServer = <?= (int) $tahunServer ?>;
    const bulanAktifAwal = <?= (int) $idxBulanServer ?>;
    const totalLaporanMasuk = <?= (int) $jmlMasuk ?>;
    let detikServer = <?= (int) $timestampServer ?>;
    const namaHariArr = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const namaBulanSingkat = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    function formatWaktuWIB(epochSec) {
        const d = new Date((epochSec + 25200) * 1000);
        const hari = namaHariArr[d.getUTCDay()];
        const tgl = String(d.getUTCDate()).padStart(2, '0');
        const bln = namaBulanSingkat[d.getUTCMonth()];
        const thn = d.getUTCFullYear();
        const jam = String(d.getUTCHours()).padStart(2, '0');
        const mnt = String(d.getUTCMinutes()).padStart(2, '0');
        const dtk = String(d.getUTCSeconds()).padStart(2, '0');
        return `${hari}, ${tgl} ${bln} ${thn}, ${jam}:${mnt}:${dtk} WIB`;
    }

    const elJamServer = document.getElementById('jamServerText');
    if (elJamServer) {
        elJamServer.textContent = formatWaktuWIB(detikServer);
        setInterval(() => {
            detikServer += 1;
            elJamServer.textContent = formatWaktuWIB(detikServer);
        }, 1000);
    }

    function bukaTolak(id) {
        document.getElementById('form-tolak').action = '<?= base_url('petugas/tolak') ?>/' + id;
        document.getElementById('alasan').value = '';
        document.getElementById('popup-tolak').showModal();
    }

    // Filter + Pager versi User (2 kolom x 3 baris = 6 kartu/halaman)
    const PER_PAGE = 6;
    let statusTerpilih = <?= json_encode($statusAktif) ?>;
    let currentPage = 1;
    let lastDirection = 0;

    const paginationWrap = document.getElementById('petugasClientPagination');
    const listSection = document.getElementById('daftar-laporan');
    const visibleCountEl = document.getElementById('petugasVisibleCount');
    const emptyEl = document.getElementById('petugasReportEmpty');

    function animateVisibleCards(cards, direction) {
        const reduced = document.documentElement.dataset.reducedMotion === 'true';
        const animClass = direction > 0 ? 'is-page-next' : (direction < 0 ? 'is-page-prev' : 'is-page-filter');
        cards.forEach((card, i) => {
            card.classList.remove('is-page-next', 'is-page-prev', 'is-page-filter');
            card.style.setProperty('--card-i', String(i));
            if (reduced) return;
            void card.offsetWidth;
            card.classList.add(animClass);
        });
    }

    function renderPagination(totalItems) {
        if (!paginationWrap) return;
        const totalPages = Math.ceil(totalItems / PER_PAGE);
        paginationWrap.innerHTML = '';
        if (totalPages <= 1) {
            paginationWrap.hidden = true;
            return;
        }
        paginationWrap.hidden = false;
        const nav = document.createElement('nav');
        nav.setAttribute('aria-label', 'Navigasi halaman laporan');
        const ul = document.createElement('ul');

        const createBtn = (label, page, disabled = false, active = false, ariaLabel = '') => {
            const li = document.createElement('li');
            if (active) li.className = 'active';
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = label;
            btn.disabled = disabled;
            if (ariaLabel) btn.setAttribute('aria-label', ariaLabel);
            if (active) btn.setAttribute('aria-current', 'page');
            btn.addEventListener('click', () => {
                if (page === currentPage || disabled) return;
                lastDirection = page > currentPage ? 1 : -1;
                currentPage = page;
                terapkanFilter(false);
                listSection?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });
            li.appendChild(btn);
            return li;
        };

        // First: tampil di semua halaman kecuali halaman pertama
        if (currentPage > 1) {
            ul.appendChild(createBtn('First', 1, false, false, 'Halaman pertama'));
        }

        // Panah sebelumnya (seperti Dashboard User)
        ul.appendChild(createBtn('‹', currentPage - 1, currentPage === 1, false, 'Halaman sebelumnya'));

        // Nomor halaman
        for (let p = 1; p <= totalPages; p++) {
            ul.appendChild(createBtn(String(p), p, false, p === currentPage, `Halaman ${p}`));
        }

        // Panah berikutnya (seperti Dashboard User)
        ul.appendChild(createBtn('›', currentPage + 1, currentPage === totalPages, false, 'Halaman berikutnya'));

        // Last: tampil di semua halaman kecuali halaman terakhir
        if (currentPage < totalPages) {
            ul.appendChild(createBtn('Last', totalPages, false, false, 'Halaman terakhir'));
        }

        nav.appendChild(ul);
        paginationWrap.appendChild(nav);
    }

    function filterByStatus(statusKey, cardEl) {
        statusTerpilih = statusKey;
        const selectStatus = document.getElementById('filterStatus');
        if (selectStatus) {
            selectStatus.value = statusKey;
            window.GlassTheme?.syncDropdown(selectStatus);
        }
        document.querySelectorAll('.stat-card').forEach(c => c.classList.remove('active-filter'));
        if (cardEl) cardEl.classList.add('active-filter');

        terapkanFilter(true);
    }

    function terapkanFilter(resetPage = false) {
        if (resetPage) {
            currentPage = 1;
            lastDirection = 0;
        }
        const q = (document.getElementById('cariLaporan')?.value || '').trim().toLowerCase();
        const st = (document.getElementById('filterStatus')?.value || statusTerpilih || 'semua').toLowerCase();
        const kat = (document.getElementById('filterKategori')?.value || 'semua').toLowerCase();
        const tgl = (document.getElementById('filterTanggal')?.value || '').trim().toLowerCase();

        const allCards = Array.from(document.querySelectorAll('#listLaporan .report-card[data-search]'));
        const matched = allCards.filter(card => {
            const hay = card.getAttribute('data-search') || '';
            const rowStatus = (card.getAttribute('data-status') || '').toLowerCase();
            const rowKat = (card.getAttribute('data-kategori') || '').toLowerCase();
            const rowTgl = (card.getAttribute('data-tanggal') || '').toLowerCase();

            const cocokQ = !q || hay.includes(q);
            const cocokSt = st === 'semua' || rowStatus === st;
            const cocokKat = kat === 'semua' || rowKat.includes(kat);
            const cocokTgl = !tgl || rowTgl.includes(tgl);
            return cocokQ && cocokSt && cocokKat && cocokTgl;
        });

        const totalPages = Math.max(1, Math.ceil(matched.length / PER_PAGE));
        if (currentPage > totalPages) currentPage = totalPages;

        const start = (currentPage - 1) * PER_PAGE;
        const visibleCards = matched.slice(start, start + PER_PAGE);

        allCards.forEach(card => {
            card.classList.add('d-none');
            card.classList.remove('is-page-next', 'is-page-prev', 'is-page-filter');
        });
        visibleCards.forEach(card => card.classList.remove('d-none'));
        animateVisibleCards(visibleCards, lastDirection);

        if (visibleCountEl) visibleCountEl.textContent = String(matched.length);
        if (emptyEl) emptyEl.classList.toggle('d-none', matched.length > 0);
        renderPagination(matched.length);
    }

    document.getElementById('cariLaporan')?.addEventListener('input', () => terapkanFilter(true));
    document.getElementById('filterTanggal')?.addEventListener('input', () => terapkanFilter(true));
    terapkanFilter(true);

    // Peta Kampus POLBAN (Read-Only + Filter Titik dari Dropdown)
    const dataGedung = <?= json_encode($lokasiMap ?? [], JSON_UNESCAPED_UNICODE); ?>;
    const lokasiKeys = Object.keys(dataGedung);
    const firstKey = lokasiKeys[0] || '';

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function buildInfoHtml(item) {
        const jmlLap = Number(item.jumlah_laporan ?? 0);
        return `
            <div class="building-meta-item"><span><strong>Jumlah Laporan:</strong> ${jmlLap}</span></div>
            <div class="building-meta-item"><span><strong>Tipe:</strong> ${escapeHtml(item.tipe_lokasi)}</span></div>
            <div class="building-meta-item"><span><strong>Lantai:</strong> ${escapeHtml(item.jumlah_lantai)}</span></div>
            <div class="building-meta-item"><span><strong>Fungsi:</strong> ${escapeHtml(item.fungsi)}</span></div>
            <div class="building-meta-item"><span><strong>Ruangan:</strong> ${escapeHtml(item.ruangan_singkat || 'Belum tercatat')}</span></div>
        `;
    }

    function hasCoord(item) {
        return item && item.lat !== null && item.lng !== null && !Number.isNaN(Number(item.lat)) && !Number.isNaN(Number(item.lng));
    }

    const peta = window.L ? L.map('petaKampus').setView([-6.87235, 107.57405], 17) : null;
    const markerMap = {};

    if (peta) {
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(peta);

        lokasiKeys.forEach((key) => {
            const item = dataGedung[key];
            if (!hasCoord(item)) return;

            const lat = Number(item.lat);
            const lng = Number(item.lng);
            const marker = L.marker([lat, lng], {
                draggable: false
            }).addTo(peta);
            const jmlLap = Number(item.jumlah_laporan ?? 0);

            marker.bindTooltip(
                `<div><strong>${escapeHtml(item.nama)}</strong></div>` +
                `<div>Laporan: <strong>${jmlLap}</strong></div>` +
                `<div>Lat: ${lat}, Lng: ${lng}</div>`, {
                    direction: 'top',
                    offset: [0, -28],
                    sticky: true,
                    className: 'label-gedung-peta' + (key === firstKey ? ' aktif' : '')
                }
            );

            marker.on('click', () => {
                const sel = document.getElementById('pilihGedung');
                if (sel) {
                    sel.value = key;
                    window.GlassTheme?.syncDropdown(sel);
                }
                ubahGedung(false);
            });

            markerMap[key] = marker;
        });
    }

    function tampilkanKoordinatAktif(key) {
        const item = dataGedung[key];
        const elCoord = document.getElementById('infoKoordinat');
        if (!elCoord) return;

        if (item && hasCoord(item)) {
            elCoord.textContent = `${item.nama} -> lat: ${item.lat}, lng: ${item.lng}`;
        } else if (item) {
            elCoord.textContent = `${item.nama} -> koordinat belum diatur oleh admin.`;
        } else {
            elCoord.textContent = 'Koordinat belum tersedia.';
        }
    }

    function tampilkanMarkerTerfilter(visibleKeys) {
        if (!peta) return;
        const setVisible = new Set(visibleKeys);
        Object.keys(markerMap).forEach((k) => {
            const marker = markerMap[k];
            if (setVisible.has(k)) {
                if (!peta.hasLayer(marker)) marker.addTo(peta);
            } else {
                if (peta.hasLayer(marker)) peta.removeLayer(marker);
            }
        });
    }

    function ubahGedung(geserPeta = true) {
        const sel = document.getElementById('pilihGedung');
        const key = sel ? sel.value : firstKey;
        const item = dataGedung[key];
        if (!item) return;

        document.getElementById('namaGedung').textContent = item.nama;
        document.getElementById('infoGedung').innerHTML = buildInfoHtml(item);
        tampilkanKoordinatAktif(key);

        tampilkanMarkerTerfilter([key]);

        Object.keys(markerMap).forEach((k) => {
            const tooltipEl = markerMap[k].getTooltip()?.getElement();
            if (tooltipEl) {
                tooltipEl.classList.toggle('aktif', k === key);
            }
        });

        if (geserPeta && peta && hasCoord(item)) {
            peta.setView([Number(item.lat), Number(item.lng)], 18);
        }
    }

    function lihatSemuaTitikPetugas() {
        if (!peta) return;
        tampilkanMarkerTerfilter(lokasiKeys);

        const markers = Object.values(markerMap);
        if (markers.length === 0) return;
        const bounds = L.latLngBounds(markers.map((m) => m.getLatLng()));
        peta.fitBounds(bounds.pad(0.18));
    }

    if (firstKey) {
        tampilkanKoordinatAktif(firstKey);
        lihatSemuaTitikPetugas();
    }

    // Statistik mingguan & bulanan
    const polaMingguanFallback = Array.from({
        length: 12
    }, () => [0, 0, 0, 0]);

    function hitungStatistikLokalPerBulan(idxBulan) {
        const counts = [0, 0, 0, 0];
        document.querySelectorAll('#listLaporan .report-card[data-tanggal]').forEach(card => {
            const raw = (card.getAttribute('data-tanggal') || '').trim();
            if (!raw) return;
            const d = new Date(raw.replace(' ', 'T'));
            if (Number.isNaN(d.getTime())) return;
            if (d.getFullYear() === tahunServer && d.getMonth() === idxBulan) {
                const weekIdx = Math.min(3, Math.floor((d.getDate() - 1) / 7));
                counts[weekIdx] += 1;
            }
        });
        return counts;
    }

    function distribusiTotal(total) {
        const counts = [0, 0, 0, 0];
        for (let i = 0; i < total; i++) {
            counts[i % 4] += 1;
        }
        return counts;
    }

    function updateSkalaY(maxSkala) {
        const labels = document.querySelectorAll('#grafikMingguan .chart-gridline span');
        if (labels.length === 5) {
            labels[0].textContent = Math.round(maxSkala);
            labels[1].textContent = Math.round(maxSkala * 0.75);
            labels[2].textContent = Math.round(maxSkala * 0.5);
            labels[3].textContent = Math.round(maxSkala * 0.25);
            labels[4].textContent = '0';
        }
    }

    function renderGrafikMingguan(vals) {
        const maxVal = Math.max(0, ...vals);
        const maxSkala = Math.max(10, Math.ceil(maxVal / 5) * 5);
        updateSkalaY(maxSkala);

        const cols = document.querySelectorAll('#grafikMingguan .bar-col');
        cols.forEach((col, i) => {
            const v = Number(vals[i] || 0);
            const fill = col.querySelector('.bar-fill');
            const lblVal = col.querySelector('.bar-val');
            if (lblVal) lblVal.textContent = String(v);
            if (fill) {
                const pct = maxSkala > 0 ? Math.min(1, v / maxSkala) : 0;
                fill.style.height = (v === 0 ? 4 : Math.max(14, Math.round(pct * 185))) + 'px';
            }
        });
    }

    async function pilihBulan(btn, idx) {
        document.querySelectorAll('.month-btn').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');

        const namaBulan = btn ? btn.getAttribute('data-bulan') : '<?= esc($bulanServerNama) ?>';
        const judulEl = document.getElementById('judulStatistik');
        judulEl.innerHTML = `Statistik Bulan <span>${namaBulan}</span>`;

        let vals = hitungStatistikLokalPerBulan(idx);
        let totalBulan = vals.reduce((a, b) => a + b, 0);

        if (idx === bulanAktifAwal && totalBulan < totalLaporanMasuk) {
            vals = distribusiTotal(totalLaporanMasuk);
            totalBulan = totalLaporanMasuk;
        } else if (totalBulan === 0) {
            vals = polaMingguanFallback[idx] || [0, 0, 0, 0];
        }

        renderGrafikMingguan(vals);
        judulEl.innerHTML = `Statistik Bulan <span>${namaBulan}</span> <small class="gt-muted fw-semibold" style="font-size:0.9rem;">(${totalBulan} laporan)</small>`;

        try {
            const res = await fetch(`<?= base_url('petugas/statistik') ?>?bulan=${idx + 1}&tahun=${tahunServer}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (res.ok) {
                const json = await res.json();
                if (Array.isArray(json.mingguan) && json.mingguan.length === 4) {
                    const sumDb = json.mingguan.reduce((a, b) => a + Number(b || 0), 0);
                    renderGrafikMingguan(json.mingguan);
                    judulEl.innerHTML = `Statistik Bulan <span>${namaBulan}</span> <small class="gt-muted fw-semibold" style="font-size:0.9rem;">(${sumDb} laporan)</small>`;
                }
            }
        } catch (_) {}
    }

    const btnBulanAktif = document.querySelector('#daftarBulan .month-btn.active');
    pilihBulan(btnBulanAktif, bulanAktifAwal);
</script>
<?= $this->endSection() ?>