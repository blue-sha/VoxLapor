<?php

/**
 * @var String $nama
 * @var array $laporan
 * @var \CodeIgniter\Pager\Pager|null $pager
 */

helper('auth');

$laporan = is_array($laporan ?? null) ? $laporan : [];
$encrypter = \Config\Services::encrypter();
foreach ($laporan as &$row) {
    $id = (int) ($row['id'] ?? 0);
    $row['ref_token'] = $id > 0 ? bin2hex($encrypter->encrypt((string) $id)) : '';
}
unset($row);

$totalLaporan = count($laporan);
$jmlMasuk = (isset($total) && (int) $total > 0)
    ? (int) $total
    : ((isset($pager) && is_object($pager) && method_exists($pager, 'getTotal') && (int) $pager->getTotal() > 0)
        ? (int) $pager->getTotal()
        : $totalLaporan);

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
<style>
    .user-hero-desc {
        max-width: 720px;
        margin: 1.15rem 0 0;
        padding: .95rem 1.2rem;
        border-radius: var(--gt-radius-input);
        border: 1px solid var(--gt-field-border);
        background: var(--gt-field);
        color: var(--gt-muted);
        font-size: .96rem;
        line-height: 1.6;
    }
    .glass-count-box {
        display: inline-flex;
        align-items: baseline;
        gap: .65rem;
        padding: .75rem 1.4rem;
        border-radius: var(--gt-radius-input);
        border: 1.5px solid color-mix(in srgb, var(--glass-primary) 65%, var(--gt-border));
        background: var(--gt-field);
        box-shadow: inset 0 1px 0 var(--gt-shine);
    }
    .glass-count-number {
        color: var(--gt-accent-text);
        font-size: clamp(2.1rem, 4vw, 2.75rem);
        font-weight: 800;
        line-height: 1;
        font-variant-numeric: tabular-nums;
    }
    .img-crop-top {
        width: 100%;
        max-width: 340px;
        max-height: 230px;
        overflow: hidden;
        display: inline-block;
        border-radius: var(--gt-radius-input) var(--gt-radius-input) 0 0;
    }
    .img-crop-top img {
        width: 100%;
        height: auto;
        display: block;
        object-fit: cover;
        object-position: top center;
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
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-start;
        gap: .4rem .65rem;
        margin-bottom: .5rem;
    }
    .dash-report-top .report-code {
        min-width: 0;
        overflow-wrap: anywhere;
    }
    .dash-report-top .status-badge,
    .dash-report-foot .priority-pill {
        flex: 0 0 auto;
        white-space: nowrap;
        max-width: 100%;
        line-height: 1.25;
        font-size: .78rem;
        padding: .3rem .72rem;
    }
    @media (max-width: 420px) {
        .dash-report-top .status-badge,
        .dash-report-foot .priority-pill {
            font-size: .74rem;
            padding: .26rem .62rem;
        }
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
    .dash-report-actions .btn-detail {
        width: auto;
        padding: .4rem .85rem;
        font-size: .82rem;
    }
    /* Animasi perpindahan halaman daftar laporan (Directional Glass Glide) */
    @keyframes dashCardInNext {
        from { opacity: 0; translate: 14px 4px; scale: .985; }
        to   { opacity: 1; translate: 0 0; scale: 1; }
    }
    @keyframes dashCardInPrev {
        from { opacity: 0; translate: -14px 4px; scale: .985; }
        to   { opacity: 1; translate: 0 0; scale: 1; }
    }
    @keyframes dashCardInFilter {
        from { opacity: 0; translate: 0 10px; scale: .985; }
        to   { opacity: 1; translate: 0 0; scale: 1; }
    }
    .dash-report-grid .report-card.is-page-next {
        animation: dashCardInNext .3s cubic-bezier(.22, 1, .36, 1) both;
        animation-delay: calc(var(--card-i, 0) * 38ms);
    }
    .dash-report-grid .report-card.is-page-prev {
        animation: dashCardInPrev .3s cubic-bezier(.22, 1, .36, 1) both;
        animation-delay: calc(var(--card-i, 0) * 38ms);
    }
    .dash-report-grid .report-card.is-page-filter {
        animation: dashCardInFilter .28s cubic-bezier(.22, 1, .36, 1) both;
        animation-delay: calc(var(--card-i, 0) * 32ms);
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
        .dashboard-filter-wrap,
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
    </div>
    <h1 class="gt-hero-title">Vox<span class="gt-accent">Lapor</span></h1>
    <p class="gt-hero-welcome">Suara Anda, Perubahan <span class="gt-accent">Untuk Kita.</span></p>
    <p class="user-hero-desc">
        Sampaikan aspirasi, laporan, dan pengaduan terkait fasilitas serta sarana prasarana kampus Politeknik Negeri Bandung—mulai dari ruang kelas, laboratorium, jaringan internet, toilet, hingga fasilitas umum dan struktur bangunan.
    </p>
    <div class="mt-4">
        <a href="<?= site_url('user/lapor') ?>" class="btn btn-glass-primary d-inline-flex align-items-center gap-2">
            <i class="bi bi-megaphone" aria-hidden="true"></i>
            <span>Buat Pengaduan</span>
        </a>
    </div>
</section>

<div class="container d-flex flex-column gap-4 pb-5">
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show glass-alert mb-0" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i><?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif ?>

    <!-- Ringkasan Total Laporan -->
    <section class="glass-panel" aria-labelledby="ringkasan-user-title">
        <h2 id="ringkasan-user-title" class="section-heading">
            Layanan Pengaduan/Keluhan <span>Sarana Prasarana</span>
        </h2>

        <div class="row align-items-center g-4">
            <div class="col-md-6">
                <p class="fw-semibold gt-muted mb-3">Total Laporan Saya</p>
                <div class="glass-count-box">
                    <span class="glass-count-number" id="userTotalCount"><?= (int) $jmlMasuk ?></span>
                    <span class="fs-5 fw-bold">Laporan</span>
                </div>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <div class="img-crop-top">
                    <img src="<?= base_url('assets/formulir-1.svg') ?>" class="img-lapor" alt="Ilustrasi formulir pengaduan">
                </div>
            </div>
        </div>
    </section>

    <!-- Filter & Daftar Riwayat Pengaduan -->
    <section class="glass-panel" id="user-daftar-section" aria-labelledby="riwayat-title">
        <div class="dashboard-filter-wrap mb-4">
            <h2 id="riwayat-title" class="section-heading">Filter <span>Riwayat</span></h2>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-glass-primary btn-sm px-4 dashboard-filter-button" data-report-filter="semua" aria-pressed="true">Semua</button>
                <button type="button" class="btn btn-glass-secondary btn-sm px-4 dashboard-filter-button" data-report-filter="selesai" aria-pressed="false">Selesai</button>
                <button type="button" class="btn btn-glass-secondary btn-sm px-4 dashboard-filter-button" data-report-filter="diproses" aria-pressed="false">Diproses</button>
                <button type="button" class="btn btn-glass-secondary btn-sm px-4 dashboard-filter-button" data-report-filter="lainnya" aria-pressed="false">Lainnya</button>
            </div>
        </div>

        <div class="section-head">
            <h2 class="section-heading">
                Daftar Riwayat <span>Pengaduan</span>
                <small class="ms-2 gt-muted fw-semibold" style="font-size: .88rem;">(<span id="userVisibleCount"><?= (int) $totalLaporan ?></span> laporan)</small>
            </h2>
            <button type="button" class="btn btn-glass-secondary btn-sm btn-print-export" onclick="window.print()">
                <i class="bi bi-printer me-1" aria-hidden="true"></i>Cetak / Export
            </button>
        </div>

        <div id="user-wadah-tabel" data-ajax-pagination>
            <div class="dash-report-grid" id="userReportList">
                <?php foreach ($laporan as $l): ?>
                    <?php
                    $status = strtolower(trim((string) ($l['status'] ?? 'menunggu')));
                    $statusLbl = ucfirst(str_replace('_', ' ', $status));
                    $prioritas = strtolower(trim(str_replace('_', ' ', (string) ($l['prioritas'] ?? ''))));
                    $statusCls = $statusBadgeMap[$status] ?? '';
                    $prioritasCls = $prioritasBadgeMap[$prioritas] ?? 'priority-rendah';
                    $prioritasLabel = $prioritas === '' ? '-' : ucwords($prioritas);
                    ?>
                    <article class="report-card" data-report-row data-status="<?= esc($status, 'attr') ?>">
                        <div class="report-body">
                            <div class="dash-report-top">
                                <span class="report-code mb-0"><?= esc($l['nomor_laporan'] ?? '-') ?></span>
                                <span class="status-badge <?= esc($statusCls, 'attr') ?>"><?= esc($statusLbl) ?></span>
                            </div>

                            <h3 class="report-title"><?= esc($l['objek'] ?? '-') ?></h3>
                            <div class="report-loc">
                                <i class="bi bi-geo-alt me-1 gt-accent" aria-hidden="true"></i>
                                <?= esc($l['gedung'] ?? '-') ?>, Lantai <?= esc($l['lantai'] ?? '-') ?>, <?= esc($l['ruangan'] ?? '-') ?>
                            </div>

                            <?php if (!empty($l['keluhan'])): ?>
                                <p class="report-desc mb-0 dash-report-desc-clamp">
                                    <?= esc($l['keluhan']) ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="dash-report-foot">
                            <span class="priority-pill <?= esc($prioritasCls, 'attr') ?>">
                                Prioritas: <?= esc($prioritasLabel) ?>
                            </span>

                            <div class="dash-report-actions">
                                <form action="<?= base_url('keluhan/detail') ?>" method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="ref" value="<?= esc($l['ref_token'] ?? '', 'attr') ?>">
                                    <button type="submit" class="btn-detail">
                                        <i class="bi bi-eye" aria-hidden="true"></i>Detail
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div data-report-empty class="text-center gt-muted py-5 <?= $totalLaporan > 0 ? 'd-none' : '' ?>">
                <?= $totalLaporan > 0 ? 'Tidak ada laporan yang sesuai dengan filter ini.' : 'Anda belum memiliki laporan.' ?>
            </div>

            <div class="pagination-wrap" id="userClientPagination" hidden></div>
            <?php if (isset($pager) && $pager !== null && $totalLaporan <= 6): ?>
                <div class="pagination-wrap">
                    <?= $pager->links() ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const PER_PAGE = 6;
    let activeFilter = 'semua';
    let currentPage = 1;
    let lastDirection = 0;

    const filterButtons = document.querySelectorAll('[data-report-filter]');
    const paginationWrap = document.getElementById('userClientPagination');
    const listSection = document.getElementById('user-daftar-section');
    const visibleCountEl = document.getElementById('userVisibleCount');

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
                applyFilterAndPage(false);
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

    function applyFilterAndPage(resetPage = false) {
        if (resetPage) { currentPage = 1; lastDirection = 0; }
        const allRows = Array.from(document.querySelectorAll('#userReportList [data-report-row]'));
        const emptyRow = document.querySelector('[data-report-empty]');

        const matched = allRows.filter(function(row) {
            const status = row.dataset.status;
            return activeFilter === 'semua' ||
                status === activeFilter ||
                (activeFilter === 'lainnya' && status !== 'selesai' && status !== 'diproses');
        });

        const totalPages = Math.max(1, Math.ceil(matched.length / PER_PAGE));
        if (currentPage > totalPages) currentPage = totalPages;

        const start = (currentPage - 1) * PER_PAGE;
        const end = start + PER_PAGE;

        const visibleCards = matched.slice(start, end);
        allRows.forEach((row) => {
            row.classList.add('d-none');
            row.classList.remove('is-page-next', 'is-page-prev', 'is-page-filter');
        });
        visibleCards.forEach((row) => row.classList.remove('d-none'));
        animateVisibleCards(visibleCards, lastDirection);

        if (visibleCountEl) visibleCountEl.textContent = String(matched.length);
        if (emptyRow) emptyRow.classList.toggle('d-none', matched.length > 0);
        renderPagination(matched.length);
    }

    filterButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            activeFilter = button.dataset.reportFilter || 'semua';
            filterButtons.forEach(function(filterButton) {
                const active = filterButton === button;
                filterButton.classList.toggle('btn-glass-primary', active);
                filterButton.classList.toggle('btn-glass-secondary', !active);
                filterButton.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            applyFilterAndPage(true);
        });
    });

    applyFilterAndPage(true);
});
</script>
<?= $this->endSection() ?>