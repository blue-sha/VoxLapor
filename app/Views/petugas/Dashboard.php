<?php

/**
 * @var int $total
 * @var int $baru
 * @var int $tindak_lanjut
 * @var int $ditolak
 * @var int $diproses
 * @var int $menunggu_pengesahan
 * @var int $selesai
 * @var array $laporan
 * @var \CodeIgniter\Pager\Pager|null $pager
 */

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

// Waktu server WIB
$tahunServer     = (int) date('Y');
$idxBulanServer  = max(0, min(11, (int) date('n') - 1));
$bulanServerNama = $bulanList[$idxBulanServer];
$namaHariServer  = $hariList[(int) date('w')];
$waktuServerStr  = $namaHariServer . ', ' . date('d M Y, H:i:s') . ' WIB';
$timestampServer = time();

$laporanDashboard = $laporan ?? [];
$statusBadgeMap = [
    'menunggu'            => 'status-warn',
    'diproses'            => 'status-purple',
    'tindak lanjut'       => 'status-orange',
    'ditolak'             => 'status-danger',
    'menunggu_pengesahan' => 'status-info',
    'selesai'             => 'status-success',
];
$priorityBadgeMap = [
    'rendah'          => 'priority-rendah',
    'sedang'          => 'priority-sedang',
    'tinggi'          => 'priority-tinggi',
    'sangat mendesak' => 'priority-mendesak',
];
?>
<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<style>
    /* Sembunyikan footer di halaman dashboard petugas */
    body > footer {
        display: none;
    }

    /* Statistik mingguan & bulanan */
    .stats-grid {
        display: grid;
        grid-template-columns: 1.35fr 1fr;
        gap: 1.35rem;
    }
    .chart-canvas-wrap {
        position: relative;
        height: 250px;
        padding: 14px 8px 34px 38px;
        display: flex;
        align-items: flex-end;
        justify-content: space-around;
        gap: 16px;
    }
    .chart-gridlines {
        position: absolute;
        inset: 14px 0 34px 38px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        pointer-events: none;
    }
    .chart-gridline {
        position: relative;
        border-bottom: 1px solid var(--gt-field-border);
        width: 100%;
        height: 0;
    }
    .chart-gridline span {
        position: absolute;
        left: -36px;
        top: -10px;
        font-size: .82rem;
        color: var(--gt-muted);
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }
    .bar-col {
        position: relative;
        z-index: 2;
        flex: 1;
        max-width: 72px;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
    }
    .bar-val {
        font-size: .8rem;
        font-weight: 700;
        color: var(--gt-accent-text);
        margin-bottom: 4px;
        font-variant-numeric: tabular-nums;
    }
    .bar-fill {
        width: 100%;
        max-width: 48px;
        min-height: 4px;
        border-radius: 10px 10px 0 0;
        background: linear-gradient(180deg, #ffc25c 0%, var(--glass-primary) 100%);
        box-shadow: 0 4px 14px var(--gt-primary-glow);
        transition: height .22s ease;
    }
    .bar-lbl {
        position: absolute;
        bottom: -26px;
        font-size: .86rem;
        color: var(--gt-muted);
        font-weight: 600;
    }

    .months-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: .75rem;
        margin-bottom: 1.15rem;
    }
    .year-badge {
        padding: .4rem 1.1rem;
        border-radius: var(--gt-radius-pill);
        border: 1px solid var(--gt-border);
        background: var(--gt-field);
        color: var(--gt-ink);
        font-weight: 700;
        font-size: .92rem;
        font-variant-numeric: tabular-nums;
    }
    .month-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: .7rem;
    }
    .month-btn {
        padding: .72rem .55rem;
        border-radius: var(--gt-radius-input);
        border: 1px solid var(--gt-field-border);
        background: var(--gt-field);
        color: var(--gt-ink);
        font-size: .88rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease;
    }
    .month-btn:hover {
        border-color: var(--glass-primary);
        background: var(--gt-primary-soft);
    }
    .month-btn.active {
        background: var(--gt-primary-soft);
        border-color: var(--glass-primary);
        color: var(--gt-accent-text);
        font-weight: 700;
    }

    /* Peta lokasi kampus & panel detail gedung */
    .loc-grid {
        display: grid;
        grid-template-columns: 1.42fr .88fr;
        gap: 1.35rem;
        align-items: stretch;
    }
    .map-shell {
        position: relative;
        isolation: isolate;
        z-index: 1;
        min-height: 410px;
        border-radius: 1.15rem;
        overflow: hidden;
        border: 1px solid var(--gt-border);
        box-shadow: var(--gt-edge-ring);
        background: var(--gt-field);
    }
    #petaKampus {
        width: 100%;
        height: 100%;
        min-height: 410px;
    }
    .label-gedung-peta {
        background: #18181b;
        color: #fff;
        border: 1px solid var(--glass-primary);
        border-radius: 8px;
        padding: 2px 8px;
        font-size: .72rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .label-gedung-peta.aktif {
        background: var(--glass-primary);
        color: var(--gt-primary-ink);
    }
    .building-panel {
        display: flex;
        flex-direction: column;
        gap: .9rem;
        padding: 1.25rem;
        border-radius: 1.15rem;
        border: 1px solid var(--gt-border);
        background: linear-gradient(145deg, var(--gt-surface-top), var(--gt-surface-bottom));
        box-shadow: var(--gt-edge-ring), inset 0 1px 0 var(--gt-shine);
    }
    .building-photo {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: var(--gt-radius-input);
        border: 1px solid var(--gt-border);
        background: var(--gt-field);
    }
    .building-name {
        margin: 0;
        font-size: 1.38rem;
        font-weight: 800;
        color: var(--gt-accent-text);
    }
    .building-meta {
        display: flex;
        flex-direction: column;
        gap: .65rem;
        font-size: .92rem;
        color: var(--gt-ink);
        line-height: 1.45;
    }
    .building-meta-item {
        display: flex;
        align-items: flex-start;
        gap: .6rem;
    }
    .building-meta-item i {
        color: var(--gt-accent-text);
        font-size: 1rem;
        margin-top: .12rem;
        flex-shrink: 0;
    }
    .coord-note {
        margin-top: auto;
        padding: .55rem .8rem;
        border-radius: .7rem;
        border: 1px solid var(--gt-field-border);
        background: var(--gt-field);
        color: var(--gt-muted);
        font-size: .78rem;
        font-variant-numeric: tabular-nums;
        word-break: break-word;
    }

    @media (max-width: 991.98px) {
        .stats-grid,
        .loc-grid {
            grid-template-columns: 1fr;
        }
    }
    @media print {
        body > footer,
        #btnExportAll,
        .pagination-wrap,
        .report-actions button,
        .report-actions form {
            display: none !important;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Hero -->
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
    <?php if (session()->getFlashdata('pesan')): ?>
        <div class="alert alert-success alert-dismissible fade show glass-alert mb-0" role="alert">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i><?= esc(session()->getFlashdata('pesan')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif ?>

    <!-- Laporan Masuk (2 baris x 3 kolom) -->
    <section class="glass-panel" id="statistik-ringkasan" aria-labelledby="ringkasan-title">
        <h2 id="ringkasan-title" class="section-heading">Laporan <span>masuk</span></h2>
        <div class="stat-grid">
            <button type="button" class="stat-card b-navy <?= $statusAktif === 'semua' ? 'active-filter' : '' ?>" data-status-filter="semua">
                <div class="stat-num"><?= (int) $jmlMasuk ?></div>
                <div class="stat-lbl">Laporan masuk</div>
            </button>
            <button type="button" class="stat-card b-purple <?= $statusAktif === 'diproses' ? 'active-filter' : '' ?>" data-status-filter="diproses">
                <div class="stat-num"><?= (int) $jmlDiproses ?></div>
                <div class="stat-lbl">Proses</div>
            </button>
            <button type="button" class="stat-card b-orange <?= $statusAktif === 'tindak lanjut' ? 'active-filter' : '' ?>" data-status-filter="tindak lanjut">
                <div class="stat-num"><?= (int) $jmlTindakLanjut ?></div>
                <div class="stat-lbl">Tindak lanjut</div>
            </button>
            <button type="button" class="stat-card b-red <?= $statusAktif === 'ditolak' ? 'active-filter' : '' ?>" data-status-filter="ditolak">
                <div class="stat-num"><?= (int) $jmlDitolak ?></div>
                <div class="stat-lbl">Ditolak</div>
            </button>
            <button type="button" class="stat-card b-blue <?= $statusAktif === 'menunggu_pengesahan' ? 'active-filter' : '' ?>" data-status-filter="menunggu_pengesahan">
                <div class="stat-num"><?= (int) $jmlPengesahan ?></div>
                <div class="stat-lbl">Menunggu Pengesahan</div>
            </button>
            <button type="button" class="stat-card b-green <?= $statusAktif === 'selesai' ? 'active-filter' : '' ?>" data-status-filter="selesai">
                <div class="stat-num"><?= (int) $jmlSelesai ?></div>
                <div class="stat-lbl">Selesai</div>
            </button>
        </div>
    </section>

    <!-- Filter Data (dengan satu tombol Export / Print global) -->
    <section class="glass-panel" id="filter-data" aria-labelledby="filter-title">
        <div class="section-head">
            <h2 id="filter-title" class="section-heading">Filter <span>Data</span></h2>
            <button type="button" class="btn btn-glass-secondary btn-sm" id="btnExportAll">
                <i class="bi bi-printer me-2" aria-hidden="true"></i>Export / Print
            </button>
        </div>

        <div class="filter-grid">
            <div>
                <label for="cariLaporan" class="form-label fw-semibold">Cari Laporan</label>
                <div class="glass-input-group">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="search" id="cariLaporan" class="form-control" placeholder="Cari nomor, nama, atau lainnya...">
                </div>
            </div>
            <div>
                <label for="filterStatus" class="form-label fw-semibold">Status</label>
                <div class="glass-input-group">
                    <i class="bi bi-funnel" aria-hidden="true"></i>
                    <select id="filterStatus" class="form-select">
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
                <label for="filterTanggal" class="form-label fw-semibold">Tanggal</label>
                <div class="glass-input-group">
                    <i class="bi bi-calendar-event" aria-hidden="true"></i>
                    <input type="date" id="filterTanggal" class="form-control">
                </div>
            </div>
            <div>
                <label for="filterKategori" class="form-label fw-semibold">Kategori</label>
                <div class="glass-input-group">
                    <i class="bi bi-tags" aria-hidden="true"></i>
                    <select id="filterKategori" class="form-select">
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

    <!-- Daftar Laporan -->
    <section class="glass-panel" id="daftar-laporan" aria-labelledby="daftar-title">
        <h2 id="daftar-title" class="section-heading">Daftar <span>Laporan</span></h2>

        <div class="report-list" id="listLaporan">
            <?php if (empty($laporanDashboard)): ?>
                <div class="report-card justify-content-center gt-muted">
                    Belum ada riwayat laporan.
                </div>
            <?php else: ?>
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
                    $prioritas    = (string) ($l['prioritas'] ?? ($l['tingkat_prioritas'] ?? 'Rendah'));
                    $prioritasKey = strtolower(trim($prioritas));
                    $prioritasCls = $priorityBadgeMap[$prioritasKey] ?? 'priority-rendah';
                    $tanggal      = $l['tanggal'] ?? ($l['created_at'] ?? '');
                    ?>
                    <article class="report-card"
                        data-status="<?= esc($statusRaw, 'attr') ?>"
                        data-kategori="<?= esc($kategori, 'attr') ?>"
                        data-tanggal="<?= esc($tanggal, 'attr') ?>"
                        data-search="<?= esc(strtolower($noLaporan . ' ' . $gedung . ' ' . $lokasi . ' ' . $pelapor . ' ' . $objek . ' ' . $deskripsi), 'attr') ?>">
                        <div class="report-body">
                            <div class="report-code"><?= esc($noLaporan) ?></div>
                            <h3 class="report-title"><?= esc($objek) ?></h3>
                            <div class="report-loc"><i class="bi bi-geo-alt me-1 gt-accent" aria-hidden="true"></i><?= esc($lokasi) ?></div>
                            <p class="report-desc"><?= esc($deskripsi) ?></p>
                            <span class="priority-pill <?= esc($prioritasCls, 'attr') ?>">Tingkat Prioritas: <?= esc(ucfirst($prioritas)) ?></span>
                        </div>

                        <div class="report-actions">
                            <span class="status-badge <?= esc($statusCls, 'attr') ?>"><?= esc($statusLbl) ?></span>

                            <?php if ($statusRaw === 'menunggu'): ?>
                                <form action="<?= base_url('petugas/setujui/' . $idLaporan) ?>" method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-approve">
                                        <i class="bi bi-check-lg" aria-hidden="true"></i>Approve
                                    </button>
                                </form>
                                <button type="button" class="btn-reject" data-tolak-id="<?= $idLaporan ?>">
                                    <i class="bi bi-x-lg" aria-hidden="true"></i>Reject
                                </button>
                            <?php endif ?>

                            <button type="button" class="btn-detail"
                                data-detail-id="<?= $idLaporan ?>"
                                data-nomor="<?= esc($noLaporan, 'attr') ?>"
                                data-pelapor="<?= esc($pelapor, 'attr') ?>"
                                data-gedung="<?= esc($gedung, 'attr') ?>"
                                data-objek="<?= esc($objek, 'attr') ?>"
                                data-status="<?= esc($statusLbl, 'attr') ?>"
                                data-deskripsi="<?= esc($deskripsi, 'attr') ?>">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                                <span>Detail</span>
                            </button>
                        </div>
                    </article>
                <?php endforeach ?>
            <?php endif ?>
        </div>

        <div class="pagination-wrap">
            <?= isset($pager) ? $pager->links() : '' ?>
        </div>
    </section>

    <!-- Statistik Mingguan & Bulanan -->
    <section class="stats-grid" id="statistik-bulanan" aria-label="Statistik laporan">
        <div class="glass-panel">
            <h2 class="section-heading" id="judulStatistik">Statistik Bulan <span><?= esc($bulanServerNama) ?></span></h2>
            <div class="chart-canvas-wrap" id="grafikMingguan">
                <div class="chart-gridlines" aria-hidden="true">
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

        <div class="glass-panel">
            <div class="months-head">
                <h2 class="section-heading mb-0">Statistik <span>Bulanan</span></h2>
                <span class="year-badge"><?= $tahunServer ?></span>
            </div>
            <div class="month-grid" id="daftarBulan">
                <?php foreach ($bulanList as $idx => $b): ?>
                    <button type="button" class="month-btn <?= ($idx === $idxBulanServer) ? 'active' : '' ?>" data-bulan="<?= esc($b, 'attr') ?>" data-bulan-idx="<?= $idx ?>">
                        <?= esc($b) ?>
                    </button>
                <?php endforeach ?>
            </div>
        </div>
    </section>

    <!-- Lokasi Tempat Keluhan -->
    <section class="glass-panel" id="lokasi-keluhan" aria-labelledby="lokasi-title">
        <h2 id="lokasi-title" class="section-heading">Lokasi tempat <span>keluhan</span></h2>
        <div class="loc-grid">
            <div class="map-shell">
                <div id="petaKampus" aria-label="Peta Lokasi Kampus POLBAN"></div>
            </div>

            <div class="building-panel">
                <label for="pilihGedung" class="form-label fw-semibold gt-muted mb-0">Detail gedung</label>
                <div class="glass-input-group">
                    <i class="bi bi-building" aria-hidden="true"></i>
                    <select id="pilihGedung" class="form-select">
                        <option value="p2t">Gedung P2T</option>
                        <option value="pendopo">Pendopo Tonny Soewandito</option>
                        <option value="direktorat">Gedung Direktorat</option>
                    </select>
                </div>
                <img id="fotoGedung" class="building-photo" src="<?= base_url('assets/gedung-p2t.jpg') ?>" alt="Foto Gedung P2T">
                <h3 id="namaGedung" class="building-name">Gedung P2T</h3>
                <div id="infoGedung" class="building-meta">
                    <div class="building-meta-item">
                        <i class="bi bi-layers" aria-hidden="true"></i>
                        <span>3 Lantai</span>
                    </div>
                    <div class="building-meta-item">
                        <i class="bi bi-building" aria-hidden="true"></i>
                        <span>Gedung Pelayanan Mahasiswa</span>
                    </div>
                    <div class="building-meta-item">
                        <i class="bi bi-grid-3x3-gap" aria-hidden="true"></i>
                        <span>Conference Room, Lab Komputer, Travel Lab, Pojok Bursa, Lab. Inkubator</span>
                    </div>
                </div>
                <div id="infoKoordinat" class="coord-note">Gedung P2T -&gt; lat: -6.87185, lng: 107.57395</div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Detail Laporan -->
<dialog id="popup-detail" class="glass-dialog" aria-labelledby="detHeading">
    <h3 id="detHeading" class="h5 fw-bold gt-accent mb-3">Detail Laporan</h3>
    <div class="detail-row"><span class="detail-label">Nomor Pengaduan</span><span class="detail-val" id="detNomor">-</span></div>
    <div class="detail-row"><span class="detail-label">Pelapor</span><span class="detail-val" id="detPelapor">-</span></div>
    <div class="detail-row"><span class="detail-label">Gedung</span><span class="detail-val" id="detGedung">-</span></div>
    <div class="detail-row"><span class="detail-label">Objek</span><span class="detail-val" id="detObjek">-</span></div>
    <div class="detail-row"><span class="detail-label">Status</span><span class="detail-val" id="detStatus">-</span></div>
    <div class="mt-3">
        <div class="detail-label mb-2">Keterangan / Deskripsi</div>
        <div id="detDeskripsi" class="detail-desc-box">-</div>
    </div>
    <div class="d-flex justify-content-end align-items-center gap-3 mt-4">
        <a id="detLinkPenuh" href="#" class="btn-glass-link">Halaman Detail <i class="bi bi-chevron-right" aria-hidden="true"></i></a>
        <button type="button" class="btn btn-glass-secondary btn-sm" data-close-dialog="popup-detail">Tutup</button>
    </div>
</dialog>

<!-- Modal Tolak Laporan -->
<dialog id="popup-tolak" class="glass-dialog" aria-labelledby="tolakHeading">
    <form method="post" id="form-tolak">
        <?= csrf_field() ?>
        <h3 id="tolakHeading" class="h5 fw-bold mb-3" style="color: var(--gt-danger-text);">Tolak Laporan</h3>
        <label for="alasan" class="form-label fw-semibold">Alasan penolakan</label>
        <div class="glass-textarea-group">
            <i class="bi bi-chat-left-text" aria-hidden="true"></i>
            <textarea name="alasan" id="alasan" rows="4" class="form-control" placeholder="Tuliskan alasan penolakan laporan..." required></textarea>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="button" class="btn btn-glass-secondary btn-sm" data-close-dialog="popup-tolak">Batal</button>
            <button type="submit" class="btn btn-glass-danger btn-sm">Tolak</button>
        </div>
    </form>
</dialog>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
(() => {
    const tahunServer = <?= (int) $tahunServer ?>;
    const bulanAktifAwal = <?= (int) $idxBulanServer ?>;
    const totalLaporanMasuk = <?= (int) $jmlMasuk ?>;
    const bulanDefaultNama = <?= json_encode($bulanServerNama, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    let detikServer = <?= (int) $timestampServer ?>;
    let statusTerpilih = <?= json_encode((string) $statusAktif, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;

    const namaHariArr = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const namaBulanSingkat = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    // Jam server WIB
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

    // Export / Print global
    document.getElementById('btnExportAll')?.addEventListener('click', () => window.print());

    // Modal <dialog> detail & tolak
    const popupDetail = document.getElementById('popup-detail');
    const popupTolak = document.getElementById('popup-tolak');
    const formTolak = document.getElementById('form-tolak');

    document.querySelectorAll('[data-close-dialog]').forEach((btn) => {
        btn.addEventListener('click', () => document.getElementById(btn.dataset.closeDialog)?.close());
    });
    [popupDetail, popupTolak].forEach((dlg) => {
        dlg?.addEventListener('click', (e) => {
            if (e.target === dlg) dlg.close();
        });
    });

    document.getElementById('listLaporan')?.addEventListener('click', (e) => {
        const btnDetail = e.target.closest('[data-detail-id]');
        if (btnDetail) {
            document.getElementById('detNomor').textContent = btnDetail.dataset.nomor || '-';
            document.getElementById('detPelapor').textContent = btnDetail.dataset.pelapor || '-';
            document.getElementById('detGedung').textContent = btnDetail.dataset.gedung || '-';
            document.getElementById('detObjek').textContent = btnDetail.dataset.objek || '-';
            document.getElementById('detStatus').textContent = btnDetail.dataset.status || '-';
            document.getElementById('detDeskripsi').textContent = btnDetail.dataset.deskripsi || '-';
            document.getElementById('detLinkPenuh').href = '<?= base_url('petugas/detail') ?>/' + btnDetail.dataset.detailId;
            popupDetail?.showModal();
            return;
        }
        const btnTolak = e.target.closest('[data-tolak-id]');
        if (btnTolak) {
            formTolak.action = '<?= base_url('petugas/tolak') ?>/' + btnTolak.dataset.tolakId;
            document.getElementById('alasan').value = '';
            popupTolak?.showModal();
        }
    });

    // Normalisasi format tanggal (ISO YYYY-MM-DD atau DD/MM/YYYY)
    function normalizeDateKey(raw) {
        const str = (raw || '').trim();
        const isoMatch = str.match(/^(\d{4}-\d{2}-\d{2})/);
        if (isoMatch) return isoMatch[1];
        const dmyMatch = str.match(/^(\d{2})\/(\d{2})\/(\d{4})/);
        if (dmyMatch) return `${dmyMatch[3]}-${dmyMatch[2]}-${dmyMatch[1]}`;
        return '';
    }

    const selectStatus = document.getElementById('filterStatus');
    const selectKategori = document.getElementById('filterKategori');
    const inputCari = document.getElementById('cariLaporan');
    const inputTanggal = document.getElementById('filterTanggal');
    const statCards = document.querySelectorAll('.stat-card[data-status-filter]');

    function syncActiveStatCard(statusKey) {
        statCards.forEach((card) => {
            card.classList.toggle('active-filter', card.dataset.statusFilter === statusKey);
        });
    }

    function terapkanFilter() {
        const q = (inputCari?.value || '').trim().toLowerCase();
        const st = (selectStatus?.value || statusTerpilih || 'semua').toLowerCase();
        const kat = (selectKategori?.value || 'semua').toLowerCase();
        const tgl = (inputTanggal?.value || '').trim();

        document.querySelectorAll('#listLaporan .report-card[data-search]').forEach((card) => {
            const hay = card.getAttribute('data-search') || '';
            const rowStatus = (card.getAttribute('data-status') || '').toLowerCase();
            const rowKat = (card.getAttribute('data-kategori') || '').toLowerCase();
            const rowTgl = normalizeDateKey(card.getAttribute('data-tanggal') || '');

            const cocokQ = !q || hay.includes(q);
            const cocokSt = st === 'semua' || rowStatus === st;
            const cocokKat = kat === 'semua' || rowKat.includes(kat);
            const cocokTgl = !tgl || rowTgl === tgl;

            card.style.display = (cocokQ && cocokSt && cocokKat && cocokTgl) ? '' : 'none';
        });
    }

    statCards.forEach((card) => {
        card.addEventListener('click', () => {
            statusTerpilih = card.dataset.statusFilter || 'semua';
            if (selectStatus) {
                selectStatus.value = statusTerpilih;
                window.GlassTheme?.syncDropdown?.(selectStatus);
            }
            syncActiveStatCard(statusTerpilih);
            terapkanFilter();
        });
    });

    selectStatus?.addEventListener('change', () => {
        statusTerpilih = selectStatus.value || 'semua';
        syncActiveStatCard(statusTerpilih);
        terapkanFilter();
    });
    selectKategori?.addEventListener('change', terapkanFilter);
    inputCari?.addEventListener('input', terapkanFilter);
    inputTanggal?.addEventListener('input', terapkanFilter);

    // Peta Kampus POLBAN (klik peta untuk kalibrasi pin tetap dipertahankan)
    const dataGedung = {
        p2t: {
            nama: 'Gedung P2T',
            foto: '<?= base_url('assets/gedung-p2t.jpg') ?>',
            lat: -6.87185,
            lng: 107.57395,
            meta: [
                { icon: 'bi-layers', text: '3 Lantai' },
                { icon: 'bi-building', text: 'Gedung Pelayanan Mahasiswa' },
                { icon: 'bi-grid-3x3-gap', text: 'Conference Room, Lab Komputer, Travel Lab, Pojok Bursa, Lab. Inkubator' }
            ]
        },
        pendopo: {
            nama: 'Pendopo Tonny Soewandito',
            foto: '<?= base_url('assets/gedung-pendopo.jpg') ?>',
            lat: -6.87235,
            lng: 107.57405,
            meta: [
                { icon: 'bi-layers', text: '4 Lantai' },
                { icon: 'bi-building', text: 'Pendopo Kampus POLBAN' },
                { icon: 'bi-grid-3x3-gap', text: 'Lab Jaringan, Ruang Dosen, Ruang Kelas' }
            ]
        },
        direktorat: {
            nama: 'Gedung Direktorat',
            foto: '<?= base_url('assets/gedung-rektorat.jpg') ?>',
            lat: -6.87298,
            lng: 107.57405,
            meta: [
                { icon: 'bi-layers', text: '5 Lantai' },
                { icon: 'bi-building', text: 'Pusat Administrasi Kampus' },
                { icon: 'bi-grid-3x3-gap', text: 'Ruang Layanan Umum, Aula, Ruang Rapat' }
            ]
        }
    };

    const selectGedung = document.getElementById('pilihGedung');
    const peta = window.L ? L.map('petaKampus').setView([-6.87235, 107.57405], 18) : null;
    const markerMap = {};

    function renderBuildingMeta(container, items) {
        container.textContent = '';
        items.forEach(({ icon, text }) => {
            const row = document.createElement('div');
            row.className = 'building-meta-item';
            const i = document.createElement('i');
            i.className = `bi ${icon}`;
            i.setAttribute('aria-hidden', 'true');
            const span = document.createElement('span');
            span.textContent = text;
            row.append(i, span);
            container.appendChild(row);
        });
    }

    function tampilkanKoordinatAktif(key) {
        const item = dataGedung[key];
        const elCoord = document.getElementById('infoKoordinat');
        if (elCoord && item) {
            elCoord.textContent = `${item.nama} -> lat: ${item.lat}, lng: ${item.lng}`;
        }
    }

    function ubahGedung(geserPeta = true) {
        const key = selectGedung?.value || 'p2t';
        const item = dataGedung[key] || dataGedung.p2t;
        document.getElementById('namaGedung').textContent = item.nama;
        const fotoEl = document.getElementById('fotoGedung');
        fotoEl.src = item.foto;
        fotoEl.alt = 'Foto ' + item.nama;
        renderBuildingMeta(document.getElementById('infoGedung'), item.meta);
        tampilkanKoordinatAktif(key);

        Object.keys(markerMap).forEach((k) => {
            markerMap[k].getTooltip()?.getElement()?.classList.toggle('aktif', k === key);
        });
        if (geserPeta && peta) {
            peta.setView([item.lat, item.lng], peta.getZoom());
        }
    }

    if (peta) {
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(peta);

        Object.keys(dataGedung).forEach((key) => {
            const item = dataGedung[key];
            const marker = L.marker([item.lat, item.lng])
                .addTo(peta)
                .bindPopup('<b>' + item.nama + '</b>');

            marker.bindTooltip(item.nama, {
                permanent: true,
                direction: 'top',
                offset: [0, -30],
                className: 'label-gedung-peta' + (key === 'p2t' ? ' aktif' : '')
            });

            marker.on('click', () => {
                if (selectGedung) {
                    selectGedung.value = key;
                    window.GlassTheme?.syncDropdown?.(selectGedung);
                }
                ubahGedung(false);
            });
            markerMap[key] = marker;
        });

        peta.on('click', (e) => {
            const key = selectGedung?.value || 'p2t';
            const lat = Number(e.latlng.lat.toFixed(6));
            const lng = Number(e.latlng.lng.toFixed(6));
            dataGedung[key].lat = lat;
            dataGedung[key].lng = lng;
            markerMap[key].setLatLng([lat, lng]);
            tampilkanKoordinatAktif(key);
        });
    }

    selectGedung?.addEventListener('change', () => ubahGedung(true));
    tampilkanKoordinatAktif('p2t');

    // Statistik mingguan (sinkron dengan total laporan masuk + fallback endpoint CI4)
    const polaMingguanFallback = Array.from({ length: 12 }, () => [0, 0, 0, 0]);

    function updateJudulStatistik(namaBulan, totalBulan = null) {
        const judulEl = document.getElementById('judulStatistik');
        if (!judulEl) return;
        judulEl.textContent = 'Statistik Bulan ';
        const span = document.createElement('span');
        span.textContent = namaBulan;
        judulEl.appendChild(span);
        if (totalBulan !== null) {
            const small = document.createElement('small');
            small.className = 'ms-2 gt-muted fw-semibold';
            small.style.fontSize = '.88rem';
            small.textContent = `(${totalBulan} laporan)`;
            judulEl.appendChild(small);
        }
    }

    function hitungStatistikLokalPerBulan(idxBulan) {
        const counts = [0, 0, 0, 0];
        document.querySelectorAll('#listLaporan .report-card[data-tanggal]').forEach((card) => {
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
        for (let i = 0; i < total; i++) counts[i % 4] += 1;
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

        document.querySelectorAll('#grafikMingguan .bar-col').forEach((col, i) => {
            const v = Number(vals[i] || 0);
            const fill = col.querySelector('.bar-fill');
            const lblVal = col.querySelector('.bar-val');
            if (lblVal) lblVal.textContent = String(v);
            if (fill) {
                const pct = maxSkala > 0 ? Math.min(1, v / maxSkala) : 0;
                fill.style.height = (v === 0 ? 4 : Math.max(14, Math.round(pct * 175))) + 'px';
            }
        });
    }

    async function pilihBulan(btn, idx) {
        document.querySelectorAll('.month-btn').forEach((b) => b.classList.remove('active'));
        if (btn) btn.classList.add('active');

        const namaBulan = btn ? (btn.dataset.bulan || bulanDefaultNama) : bulanDefaultNama;
        updateJudulStatistik(namaBulan);

        let vals = hitungStatistikLokalPerBulan(idx);
        let totalBulan = vals.reduce((a, b) => a + b, 0);

        if (idx === bulanAktifAwal && totalBulan < totalLaporanMasuk) {
            vals = distribusiTotal(totalLaporanMasuk);
            totalBulan = totalLaporanMasuk;
        } else if (totalBulan === 0) {
            vals = polaMingguanFallback[idx] || [0, 0, 0, 0];
        }

        renderGrafikMingguan(vals);
        updateJudulStatistik(namaBulan, totalBulan);

        try {
            const res = await fetch(`<?= base_url('petugas/statistik') ?>?bulan=${idx + 1}&tahun=${tahunServer}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (res.ok) {
                const json = await res.json();
                if (Array.isArray(json.mingguan) && json.mingguan.length === 4) {
                    const sumDb = json.mingguan.reduce((a, b) => a + Number(b || 0), 0);
                    renderGrafikMingguan(json.mingguan);
                    updateJudulStatistik(namaBulan, sumDb);
                }
            }
        } catch (_) {
            // Abaikan jika endpoint belum tersedia
        }
    }

    document.getElementById('daftarBulan')?.addEventListener('click', (e) => {
        const btn = e.target.closest('.month-btn');
        if (!btn) return;
        pilihBulan(btn, Number(btn.dataset.bulanIdx || 0));
    });

    pilihBulan(document.querySelector('#daftarBulan .month-btn.active'), bulanAktifAwal);
})();
</script>
<?= $this->endSection() ?>