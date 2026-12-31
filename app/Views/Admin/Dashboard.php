<?= $this->extend('layout/main') ?>
<?php
/**
 * @var string $username
 * @var array $laporan
 * @var \CodeIgniter\Pager\Pager|null $pager
 */

date_default_timezone_set('Asia/Jakarta');

$hariList = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$namaHariServer  = $hariList[(int) date('w')];
$waktuServerStr  = $namaHariServer . ', ' . date('d M Y, H:i:s') . ' WIB';
$timestampServer = time();

$adminName = $username ?? 'Admin';
$daftarKategori = [];
foreach ($laporan as $item) {
    $kat = trim((string) ($item['objek'] ?? ''));
    if ($kat !== '' && !in_array($kat, $daftarKategori, true)) {
        $daftarKategori[] = $kat;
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
<?= $this->section('styles') ?>
<style>
    .admin-tile {
        position: relative;
        display: flex;
        align-items: center;
        gap: 1rem;
        height: 100%;
        padding: 1.15rem 1.25rem;
        overflow: hidden;
        border: 1px solid var(--gt-border);
        border-radius: 1.15rem;
        color: var(--gt-ink);
        text-decoration: none;
        background: linear-gradient(145deg, var(--gt-surface-top), var(--gt-surface-bottom));
        box-shadow: var(--gt-edge-ring), inset 0 1px 0 var(--gt-shine);
        -webkit-backdrop-filter: var(--gt-blur);
        backdrop-filter: var(--gt-blur);
        transition: translate .18s ease, border-color .18s ease, box-shadow .18s ease;
    }
    .admin-tile:is(:hover, :focus-visible) {
        color: var(--gt-ink);
        border-color: var(--glass-primary);
        translate: 0 -2px;
        box-shadow: 0 12px 28px var(--gt-primary-glow), inset 0 1px 0 var(--gt-shine);
    }
    .admin-tile-icon {
        display: grid;
        place-items: center;
        flex: 0 0 3.1rem;
        height: 3.1rem;
        border-radius: .95rem;
        font-size: 1.4rem;
        color: var(--gt-accent-text);
        background: var(--gt-primary-soft);
        border: 1px solid color-mix(in srgb, var(--glass-primary) 45%, var(--gt-border));
    }
    .admin-tile-arrow {
        margin-left: auto;
        color: var(--gt-accent-text);
        transition: translate .18s ease;
    }
    .admin-tile:hover .admin-tile-arrow {
        translate: 4px 0;
    }

    /* Grid kartu laporan seragam di ketiga dashboard (2 kartu per baris desktop) */
    .dash-report-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }
    .dash-report-grid .report-card {
        flex-direction: column;
        align-items: stretch;
        gap: 1rem;
        height: 100%;
    }
    .dash-report-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: .65rem;
        margin-bottom: .5rem;
    }
    .dash-report-foot {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: .6rem;
        margin-top: auto;
        padding-top: .35rem;
    }
    .dash-report-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .45rem;
    }
    .dash-report-actions :is(.btn-approve, .btn-reject, .btn-detail) {
        width: auto;
        padding: .4rem .85rem;
        font-size: .82rem;
    }
    .dash-report-desc-clamp {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .pagination-wrap button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 2.3rem;
        height: 2.3rem;
        padding: 0 .65rem;
        border-radius: .7rem;
        border: 1px solid var(--gt-border);
        background: linear-gradient(145deg, var(--gt-surface-top), var(--gt-surface-bottom));
        box-shadow: var(--gt-edge-ring), inset 0 1px 0 var(--gt-shine);
        color: var(--gt-ink);
        font-weight: 600;
        font-size: .88rem;
        cursor: pointer;
        transition: border-color .15s ease, background-color .15s ease;
    }
    .pagination-wrap button:hover:not(:disabled) {
        border-color: var(--glass-primary);
        background: var(--gt-primary-soft);
    }
    .pagination-wrap button:disabled {
        opacity: .45;
        cursor: not-allowed;
    }
    .pagination-wrap li.active button {
        background: var(--glass-primary);
        border-color: var(--glass-primary);
        color: var(--gt-primary-ink);
        font-weight: 700;
    }

    @media (max-width: 767.98px) {
        .dash-report-grid {
            grid-template-columns: 1fr;
        }
    }
    @media print {
        .admin-menu,
        .btn-print-export,
        .pagination-wrap,
        .dash-report-actions form {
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
            <span>Waktu Server: <strong id="adminJamServerText"><?= esc($waktuServerStr) ?></strong></span>
        </div>
    </div>
    <h1 class="gt-hero-title">Vox<span class="gt-accent">Lapor</span></h1>
    <p class="gt-hero-welcome">Selamat datang <?= esc($adminName) ?> di dashboard administrator</p>
    <p class="gt-hero-sub">Pantau laporan masuk, kelola pengguna, dan atur sistem.</p>
</section>

<div class="container d-flex flex-column gap-4 pb-5">
    <!-- Statistik Laporan Masuk -->
    <section class="glass-panel" aria-labelledby="statistik-admin-title">
        <h2 id="statistik-admin-title" class="section-heading">Laporan <span>masuk</span></h2>

        <div class="stat-grid">
            <button type="button" class="stat-card b-navy active-filter" data-admin-stat="semua">
                <div class="stat-num"><?= (int) ($total ?? 0) ?></div>
                <div class="stat-lbl">Laporan masuk</div>
            </button>
            <button type="button" class="stat-card b-slate" data-admin-stat="menunggu">
                <div class="stat-num"><?= (int) ($totalMenunggu ?? 0) ?></div>
                <div class="stat-lbl">Menunggu</div>
            </button>
            <button type="button" class="stat-card b-purple" data-admin-stat="diproses">
                <div class="stat-num"><?= (int) ($totalDiproses ?? 0) ?></div>
                <div class="stat-lbl">Proses</div>
            </button>
            <button type="button" class="stat-card b-orange" data-admin-stat="tindak lanjut">
                <div class="stat-num"><?= (int) ($totalTindakLanjut ?? 0) ?></div>
                <div class="stat-lbl">Tindak lanjut</div>
            </button>
            <button type="button" class="stat-card b-red" data-admin-stat="ditolak">
                <div class="stat-num"><?= (int) ($totalDitolak ?? 0) ?></div>
                <div class="stat-lbl">Ditolak</div>
            </button>
            <button type="button" class="stat-card b-blue" data-admin-stat="menunggu pengesahan">
                <div class="stat-num"><?= (int) ($totalMenungguPengesahan ?? 0) ?></div>
                <div class="stat-lbl">Menunggu Pengesahan</div>
            </button>
            <button type="button" class="stat-card b-green" data-admin-stat="selesai">
                <div class="stat-num"><?= (int) ($totalSelesai ?? 0) ?></div>
                <div class="stat-lbl">Selesai</div>
            </button>
        </div>
    </section>

    <!-- Menu Cepat Administrasi -->
    <nav class="admin-menu row g-3" aria-label="Menu administrasi">
        <div class="col-md-6">
            <a class="admin-tile" href="<?= url_to('admin/users') ?>">
                <span class="admin-tile-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                <span>
                    <strong class="d-block">User Management</strong>
                    <small class="gt-muted">Kelola akun dan peran pengguna</small>
                </span>
                <i class="bi bi-chevron-right admin-tile-arrow" aria-hidden="true"></i>
            </a>
        </div>
        <div class="col-md-6">
            <a class="admin-tile" href="<?= url_to('admin/settings') ?>">
                <span class="admin-tile-icon"><i class="bi bi-gear" aria-hidden="true"></i></span>
                <span>
                    <strong class="d-block">System Configuration</strong>
                    <small class="gt-muted">Atur pengaturan sistem</small>
                </span>
                <i class="bi bi-chevron-right admin-tile-arrow" aria-hidden="true"></i>
            </a>
        </div>
    </nav>

    <!-- Filter Data -->
    <section class="glass-panel" aria-labelledby="filter-admin-title">
        <div class="section-head">
            <h2 id="filter-admin-title" class="section-heading">Filter <span>Data</span></h2>
            <button type="button" class="btn btn-glass-secondary btn-sm btn-print-export" onclick="window.print()">
                <i class="bi bi-printer me-1" aria-hidden="true"></i>Export / Print
            </button>
        </div>

        <div class="filter-grid">
            <div>
                <label for="adminSearchInput" class="form-label fw-semibold">Cari data</label>
                <div class="glass-input-group">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="search" id="adminSearchInput" class="form-control" placeholder="Cari nama gedung, atau nomor">
                </div>
            </div>
            <div>
                <label for="adminStatusFilter" class="form-label fw-semibold">Status</label>
                <div class="glass-input-group">
                    <i class="bi bi-funnel" aria-hidden="true"></i>
                    <select id="adminStatusFilter" class="form-select">
                        <option value="semua" selected>Semua</option>
                        <option value="menunggu">Menunggu</option>
                        <option value="diproses">Diproses</option>
                        <option value="tindak lanjut">Tindak Lanjut</option>
                        <option value="menunggu pengesahan">Menunggu Pengesahan</option>
                        <option value="selesai">Selesai</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="filter-subgrid">
            <div>
                <label for="adminDateFilter" class="form-label fw-semibold">Tanggal</label>
                <div class="glass-input-group">
                    <i class="bi bi-calendar-event" aria-hidden="true"></i>
                    <input type="date" id="adminDateFilter" class="form-control">
                </div>
            </div>
            <div>
                <label for="adminCategoryFilter" class="form-label fw-semibold">Kategori</label>
                <div class="glass-input-group">
                    <i class="bi bi-tags" aria-hidden="true"></i>
                    <select id="adminCategoryFilter" class="form-select">
                        <option value="semua" selected>Semua</option>
                        <?php foreach ($daftarKategori as $kat): ?>
                            <option value="<?= esc(strtolower($kat), 'attr') ?>"><?= esc($kat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- Daftar Laporan Admin (seragam 2 kartu per baris + pagination 6 item) -->
    <section class="glass-panel" id="admin-daftar-section" aria-labelledby="daftar-admin-title">
        <h2 id="daftar-admin-title" class="section-heading">Daftar <span>Laporan</span></h2>

        <div id="admin-wadah-tabel" data-ajax-pagination>
            <div class="dash-report-grid" id="adminReportList">
                <?php foreach ($laporan as $l): ?>
                    <?php
                    $idLaporan = (int) ($l['id'] ?? 0);
                    $status = strtolower(trim((string) ($l['status'] ?? 'menunggu')));
                    $statusLbl = ucfirst(str_replace('_', ' ', $status));
                    $prioritas = strtolower(trim(str_replace('_', ' ', (string) ($l['prioritas'] ?? ''))));
                    $kategori = strtolower(trim((string) ($l['objek'] ?? '')));
                    $rawTanggal = $l['created_at'] ?? ($l['tanggal_laporan'] ?? '');
                    $tanggalFilter = !empty($rawTanggal) ? date('Y-m-d', strtotime((string) $rawTanggal)) : '';

                    $statusCls = $statusBadgeMap[$status] ?? '';
                    $prioritasCls = $prioritasBadgeMap[$prioritas] ?? 'priority-rendah';
                    $prioritasLabel = $prioritas === '' ? '-' : ucwords($prioritas);
                    $searchKeywords = strtolower(trim(($l['nomor_laporan'] ?? '') . ' ' . ($l['gedung'] ?? '') . ' ' . ($l['ruangan'] ?? '') . ' ' . ($l['objek'] ?? '')));
                    ?>
                    <article class="report-card"
                        data-report-row
                        data-status="<?= esc($status, 'attr') ?>"
                        data-category="<?= esc($kategori, 'attr') ?>"
                        data-date="<?= esc($tanggalFilter, 'attr') ?>"
                        data-search="<?= esc($searchKeywords, 'attr') ?>">
                        <div class="report-body">
                            <div class="dash-report-top">
                                <span class="report-code mb-0"><?= esc($l['nomor_laporan'] ?? '-') ?></span>
                                <span class="status-badge <?= esc($statusCls, 'attr') ?>"><?= esc($statusLbl) ?></span>
                            </div>

                            <h3 class="report-title"><?= esc($l['objek'] ?? '-') ?></h3>
                            <div class="report-loc">
                                <i class="bi bi-geo-alt me-1 gt-accent" aria-hidden="true"></i>
                                <?= esc($l['gedung'] ?? '-') ?>-Lantai <?= esc($l['lantai'] ?? '-') ?>-<?= esc($l['ruangan'] ?? '-') ?>
                            </div>

                            <?php if (!empty($l['keluhan'])): ?>
                                <p class="report-desc mb-0 dash-report-desc-clamp"><?= esc($l['keluhan']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="dash-report-foot">
                            <span class="priority-pill <?= esc($prioritasCls, 'attr') ?>">
                                Tingkat Prioritas: <?= esc($prioritasLabel) ?>
                            </span>

                            <div class="dash-report-actions">
                                <form action="<?= site_url('admin/approve/' . $idLaporan) ?>" method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-approve">
                                        <i class="bi bi-check-lg" aria-hidden="true"></i>Approve
                                    </button>
                                </form>

                                <form action="<?= site_url('admin/reject/' . $idLaporan) ?>" method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-reject">
                                        <i class="bi bi-x-lg" aria-hidden="true"></i>Reject
                                    </button>
                                </form>

                                <a href="<?= site_url('admin/detail/' . $idLaporan) ?>" class="btn-detail text-decoration-none">
                                    <i class="bi bi-eye" aria-hidden="true"></i>Detail
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div data-report-empty class="text-center gt-muted py-5 <?= count($laporan) > 0 ? 'd-none' : '' ?>">
                <?= count($laporan) > 0 ? 'Tidak ada laporan yang sesuai dengan filter ini.' : 'Belum ada laporan yang masuk.' ?>
            </div>

            <div class="pagination-wrap" id="adminClientPagination" hidden></div>
            <?php if (isset($pager) && $pager !== null && count($laporan) <= 6): ?>
                <div class="pagination-wrap">
                    <?= $pager->links() ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Jam server WIB real-time + cleanup PJAX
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

    const elJamServer = document.getElementById('adminJamServerText');
    if (elJamServer) {
        elJamServer.textContent = formatWaktuWIB(detikServer);
        const adminJamTimer = window.setInterval(function() {
            detikServer += 1;
            elJamServer.textContent = formatWaktuWIB(detikServer);
        }, 1000);
        window.VoxLaporRegisterCleanup?.(function() {
            window.clearInterval(adminJamTimer);
        });
    }

    // Filter & Pagination (6 laporan per halaman)
    const PER_PAGE = 6;
    let currentPage = 1;

    const searchInput = document.getElementById('adminSearchInput');
    const dateFilter = document.getElementById('adminDateFilter');
    const categoryFilter = document.getElementById('adminCategoryFilter');
    const statusFilter = document.getElementById('adminStatusFilter');
    const statCards = document.querySelectorAll('.stat-card[data-admin-stat]');
    const paginationWrap = document.getElementById('adminClientPagination');
    const listSection = document.getElementById('admin-daftar-section');

    function syncActiveStat(statusVal) {
        statCards.forEach(function(card) {
            card.classList.toggle('active-filter', card.dataset.adminStat === statusVal);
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
                currentPage = page;
                applyAdminFilters(false);
                listSection?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
            li.appendChild(btn);
            return li;
        };

        ul.appendChild(createBtn('‹', currentPage - 1, currentPage === 1, false, 'Halaman sebelumnya'));
        for (let p = 1; p <= totalPages; p++) {
            ul.appendChild(createBtn(String(p), p, false, p === currentPage, `Halaman ${p}`));
        }
        ul.appendChild(createBtn('›', currentPage + 1, currentPage === totalPages, false, 'Halaman berikutnya'));

        nav.appendChild(ul);
        paginationWrap.appendChild(nav);
    }

    function applyAdminFilters(resetPage = false) {
        if (resetPage) currentPage = 1;
        const query = (searchInput?.value || '').toLowerCase().trim();
        const dateVal = dateFilter?.value || '';
        const catVal = (categoryFilter?.value || 'semua').toLowerCase();
        const statVal = (statusFilter?.value || 'semua').toLowerCase();

        const reportRows = Array.from(document.querySelectorAll('#adminReportList [data-report-row]'));
        const emptyRow = document.querySelector('[data-report-empty]');

        const matched = reportRows.filter(function(row) {
            const rowSearch = row.dataset.search || '';
            const rowDate = row.dataset.date || '';
            const rowCat = row.dataset.category || '';
            const rowStat = row.dataset.status || '';

            return (query === '' || rowSearch.includes(query)) &&
                (dateVal === '' || rowDate === dateVal) &&
                (catVal === 'semua' || rowCat === catVal) &&
                (statVal === 'semua' || rowStat === statVal);
        });

        const totalPages = Math.max(1, Math.ceil(matched.length / PER_PAGE));
        if (currentPage > totalPages) currentPage = totalPages;

        const start = (currentPage - 1) * PER_PAGE;
        const end = start + PER_PAGE;

        reportRows.forEach((row) => row.classList.add('d-none'));
        matched.slice(start, end).forEach((row) => row.classList.remove('d-none'));

        if (emptyRow) emptyRow.classList.toggle('d-none', matched.length > 0);
        renderPagination(matched.length);
    }

    statCards.forEach(function(card) {
        card.addEventListener('click', function() {
            const val = card.dataset.adminStat || 'semua';
            if (statusFilter) {
                statusFilter.value = val;
                window.GlassTheme?.syncDropdown?.(statusFilter);
            }
            syncActiveStat(val);
            applyAdminFilters(true);
        });
    });

    [searchInput, dateFilter, categoryFilter, statusFilter].forEach(function(el) {
        if (!el) return;
        el.addEventListener('input', () => applyAdminFilters(true));
        el.addEventListener('change', function() {
            if (el === statusFilter) syncActiveStat((statusFilter.value || 'semua').toLowerCase());
            applyAdminFilters(true);
        });
    });

    applyAdminFilters(true);
});
</script>
<?= $this->endSection() ?>