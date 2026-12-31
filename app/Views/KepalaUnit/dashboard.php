<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
/* Penyesuaian khusus Dashboard Kepala Unit (memakai token warna main.php) */
.ku-wrap {
    max-width: 1200px;
    margin: 0 auto;
    padding: clamp(4.25rem, 7vw, 5.25rem) clamp(1rem, 3vw, 1.5rem) 2.5rem;
}

.ku-topbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: .75rem 1rem;
    margin-bottom: 1.5rem;
}

.ku-brand-meta {
    display: flex;
    flex-direction: column;
    gap: .15rem;
}
.ku-brand-title {
    margin: 0;
    font-size: clamp(1.35rem, 2.8vw, 1.85rem);
    font-weight: 800;
    color: var(--gt-ink);
    letter-spacing: -.02em;
}
.ku-brand-sub {
    margin: 0;
    font-size: .92rem;
    color: var(--gt-muted);
}

/* Grid 4 kartu KPI seperti referensi */
.stat-grid-4 {
    grid-template-columns: repeat(4, minmax(0, 1fr));
}

/* Garis aksen oranye di bawah judul panel tabel */
.ku-section-head-line {
    padding-bottom: .9rem;
    margin-bottom: 1.15rem;
    border-bottom: 2px solid var(--glass-primary);
}

/* Baris pencarian & filter */
.ku-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: .75rem;
    margin-bottom: 1.15rem;
}
.ku-search-box {
    flex: 1 1 260px;
    min-width: 220px;
}
.ku-filter-group {
    display: flex;
    flex-wrap: wrap;
    gap: .5rem;
}
.ku-filter-btn {
    padding: .52rem 1.05rem;
    font-size: .86rem;
    white-space: nowrap;
}
.ku-filter-btn.active {
    background: linear-gradient(90deg, #ffc25c, var(--glass-primary));
    border-color: color-mix(in srgb, var(--gt-shine) 65%, var(--glass-primary));
    color: var(--gt-primary-ink);
    box-shadow: 0 6px 20px var(--gt-primary-glow), inset 0 1px 0 rgba(255, 255, 255, .45);
}

/* Tabel kaca transparan */
.ku-table-wrap {
    width: 100%;
    overflow-x: auto;
    border-radius: var(--gt-radius-input);
    border: 1px solid var(--gt-border);
    background: var(--gt-field);
}
.ku-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 760px;
    font-size: .9rem;
    color: var(--gt-ink);
}
.ku-table thead th {
    padding: .85rem .95rem;
    font-weight: 700;
    font-size: .84rem;
    color: var(--gt-muted);
    text-align: left;
    border-bottom: 1px solid var(--gt-border);
    background: linear-gradient(145deg, var(--gt-surface-top), var(--gt-surface-bottom));
    white-space: nowrap;
}
.ku-table tbody td {
    padding: .8rem .95rem;
    border-bottom: 1px solid var(--gt-border-soft);
    vertical-align: middle;
}
.ku-table tbody tr:last-child td {
    border-bottom: 0;
}
.ku-table tbody tr:hover {
    background: var(--gt-surface);
}
.ku-actions-cell {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: .45rem;
}
.ku-actions-cell :is(.btn-detail, .btn-glass-secondary) {
    width: auto;
    padding: .38rem .85rem;
    font-size: .8rem;
}

.ku-empty-row {
    text-align: center;
    color: var(--gt-muted);
    padding: 2rem 1rem !important;
}

/* Modal revisi */
.ku-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
    padding-bottom: .75rem;
    margin-bottom: .9rem;
    border-bottom: 1px solid var(--gt-border-soft);
}
.ku-modal-title {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 800;
    color: var(--gt-ink);
}
.ku-modal-close {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2rem;
    height: 2rem;
    border-radius: 50%;
    border: 1px solid var(--gt-border);
    background: var(--gt-surface);
    color: var(--gt-ink);
    cursor: pointer;
}
.ku-modal-close:hover {
    border-color: var(--glass-primary);
}
.ku-modal-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 1.1rem;
}

@media (max-width: 991.98px) {
    .stat-grid-4 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 575.98px) {
    .stat-grid-4 {
        grid-template-columns: 1fr;
    }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$jmlBelum    = count($laporan['semua'] ?? []);
$jmlDirevisi = count($laporan['direvisi'] ?? []);
$jmlSelesai  = count($laporan['selesai'] ?? []);

$uniqMasuk = [];
foreach (array_merge($laporan['semua'] ?? [], $laporan['direvisi'] ?? [], $laporan['selesai'] ?? []) as $row) {
    $rid = $row['id'] ?? null;
    if ($rid !== null && !isset($uniqMasuk[$rid])) {
        $uniqMasuk[$rid] = true;
    }
}
$jmlMasuk = count($uniqMasuk);
?>

<div class="ku-wrap">
    <!-- Topbar ringkas + Waktu Server (tanpa logout karena ada di sidebar) -->
    <header class="ku-topbar">
        <div class="ku-brand-meta">
            <h1 class="ku-brand-title">Dashboard Kepala Unit</h1>
            <p class="ku-brand-sub">Selamat datang, <strong><?= esc(user()->username ?? 'Kepala Unit') ?></strong></p>
        </div>
        <div class="server-pill" aria-live="off">
            <i class="bi bi-clock" aria-hidden="true"></i>
            <span>Waktu Server: <strong id="kuServerClock"><?= date('H:i:s') ?> WIB</strong></span>
        </div>
    </header>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert glass-alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <!-- Panel 1: Ringkasan KPI (Laporan masuk) -->
    <section class="glass-panel mb-4" aria-labelledby="kuKpiHeading">
        <h2 id="kuKpiHeading" class="section-heading">Laporan <span>masuk</span></h2>
        <div class="stat-grid stat-grid-4">
            <button type="button" class="stat-card b-navy active-filter" data-filter="gabungan">
                <div class="stat-num"><?= $jmlMasuk ?></div>
                <div class="stat-lbl">Laporan masuk</div>
            </button>
            <button type="button" class="stat-card b-slate" data-filter="semua">
                <div class="stat-num"><?= $jmlBelum ?></div>
                <div class="stat-lbl">Belum disahkan</div>
            </button>
            <button type="button" class="stat-card b-purple" data-filter="direvisi">
                <div class="stat-num"><?= $jmlDirevisi ?></div>
                <div class="stat-lbl">Direvisi</div>
            </button>
            <button type="button" class="stat-card b-orange" data-filter="selesai">
                <div class="stat-num"><?= $jmlSelesai ?></div>
                <div class="stat-lbl">Disahkan</div>
            </button>
        </div>
    </section>

    <!-- Panel 2: Tabel Laporan yang perlu disahkan -->
    <section class="glass-panel" aria-labelledby="kuTableHeading">
        <div class="section-head ku-section-head-line">
            <h2 id="kuTableHeading" class="section-heading">Laporan yang perlu <span>disahkan</span></h2>
            <span class="gt-muted small fw-semibold" id="kuRowCount"><?= count($initialRows ?? []) ?> Laporan</span>
        </div>

        <div class="ku-toolbar">
            <div class="glass-input-group ku-search-box">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" id="kuSearchInput" class="form-control" placeholder="Cari nomor laporan, pelapor, lokasi, atau objek...">
            </div>

            <div class="ku-filter-group" role="group" aria-label="Filter laporan">
                <button type="button" class="btn-glass-secondary ku-filter-btn active" data-filter="gabungan">Semua + Revisi</button>
                <button type="button" class="btn-glass-secondary ku-filter-btn" data-filter="semua">Menunggu Saja</button>
                <button type="button" class="btn-glass-secondary ku-filter-btn" data-filter="direvisi">Revisi</button>
                <button type="button" class="btn-glass-secondary ku-filter-btn" data-filter="hariIni">Hari Ini</button>
                <button type="button" class="btn-glass-secondary ku-filter-btn" data-filter="kemarin">Kemarin</button>
            </div>
        </div>

        <div class="ku-table-wrap">
            <table class="ku-table">
                <thead>
                    <tr>
                        <th>Nomor laporan</th>
                        <th>Nama Lengkap</th>
                        <th>Lokasi</th>
                        <th>Tanggal laporan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="laporan-body"></tbody>
            </table>
        </div>

        <div class="pagination-wrap" id="kuPaginationWrap" hidden>
            <nav aria-label="Navigasi halaman laporan">
                <ul id="kuPaginationList"></ul>
            </nav>
        </div>
    </section>
</div>

<!-- Modal Catatan Revisi -->
<dialog id="appModal" class="glass-dialog">
    <header class="ku-modal-header">
        <h2 id="modalTitle" class="ku-modal-title">Detail Revisi</h2>
        <button type="button" id="closeModalBtn" class="ku-modal-close" aria-label="Tutup">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    </header>

    <div id="modalInfoContainer">
        <div id="modalInfoBody"></div>
        <div class="ku-modal-actions">
            <button type="button" id="closeInfoBtn" class="btn-glass-secondary btn-sm">Kembali</button>
        </div>
    </div>
</dialog>

<template id="tpl-catatan-revisi" data-title="Detail Revisi">
    <div class="detail-row">
        <span class="detail-label">Status Revisi</span>
        <span class="detail-val" id="statusRevisi">-</span>
    </div>
    <div class="detail-row">
        <span class="detail-label">Tanggal Dijawab</span>
        <span class="detail-val" id="tglJwb">-</span>
    </div>
    <div class="mt-3">
        <div class="detail-label mb-1">Catatan Revisi</div>
        <div class="detail-desc-box" id="catatan">-</div>
    </div>
    <div class="mt-3">
        <div class="detail-label mb-1">Jawaban Petugas</div>
        <div class="detail-desc-box" id="jawaban">Belum dijawab petugas</div>
    </div>
</template>

<script>
(() => {
    // 1. Jam server real-time (sinkron dari waktu server PHP)
    const clockEl = document.getElementById('kuServerClock');
    if (clockEl) {
        let serverMs = <?= (int) (time() * 1000) ?>;
        const pad = (n) => String(n).padStart(2, '0');
        const tick = () => {
            const d = new Date(serverMs);
            clockEl.textContent = `${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())} WIB`;
            serverMs += 1000;
        };
        setInterval(tick, 1000);
    }

    // 2. Modal catatan revisi
    const modal = document.getElementById('appModal');
    const modalTitle = document.getElementById('modalTitle');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const modalInfoBody = document.getElementById('modalInfoBody');
    const closeInfoBtn = document.getElementById('closeInfoBtn');

    function openModalFromTrigger(trigger) {
        const key = trigger.dataset.openModal;
        const template = document.getElementById(`tpl-${key}`);
        if (!template) return;

        modalTitle.textContent = template.dataset.title || 'Detail Revisi';
        const fragment = template.content.cloneNode(true);
        modalInfoBody.replaceChildren(fragment);

        document.getElementById('statusRevisi').textContent = trigger.dataset.statusrevisi || 'menunggu';
        document.getElementById('catatan').textContent = trigger.dataset.catatan || '-';
        document.getElementById('jawaban').textContent = trigger.dataset.jawaban || 'Belum dijawab petugas';
        document.getElementById('tglJwb').textContent = trigger.dataset.tanggaljawab || '-';

        if (!modal.open) modal.showModal();
    }

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-open-modal]');
        if (!trigger) return;
        openModalFromTrigger(trigger);
    });
    closeModalBtn?.addEventListener('click', () => modal.close());
    closeInfoBtn?.addEventListener('click', () => modal.close());
    modal?.addEventListener('click', (event) => {
        const rect = modal.getBoundingClientRect();
        const outside =
            event.clientX < rect.left ||
            event.clientX > rect.right ||
            event.clientY < rect.top ||
            event.clientY > rect.bottom;
        if (outside) modal.close();
    });

    // 3. Data, Filter, Pencarian & Pagination
    const detailPostUrl = <?= json_encode(base_url('keluhan/detail')) ?>;
    const csrfName = <?= json_encode(csrf_token()) ?>;
    const csrfHash = <?= json_encode(csrf_hash()) ?>;
    const dataLaporan = <?= json_encode($laporan, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

    function mergeUniqueById(primary, secondary) {
        const map = new Map();
        [...(primary || []), ...(secondary || [])].forEach((row) => {
            if (row && !map.has(row.id)) map.set(row.id, row);
        });
        return Array.from(map.values());
    }
    dataLaporan.gabungan = mergeUniqueById(dataLaporan.semua, dataLaporan.direvisi);

    const tbody = document.getElementById('laporan-body');
    const rowCountEl = document.getElementById('kuRowCount');
    const searchInput = document.getElementById('kuSearchInput');
    const pagerWrap = document.getElementById('kuPaginationWrap');
    const pagerList = document.getElementById('kuPaginationList');

    const PAGE_SIZE = 6;
    let activeFilter = 'gabungan';
    let currentPage = 1;

    function escapeHtml(val) {
        return String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function statusBadgeClass(label, isRevisi) {
        const lower = String(label ?? '').toLowerCase();
        if (isRevisi) return 'status-purple';
        if (lower.includes('selesai')) return 'status-success';
        if (lower.includes('menunggu')) return 'status-warn';
        if (lower.includes('tindak lanjut')) return 'status-orange';
        return 'status-info';
    }

    function getFilteredRows() {
        const baseRows = dataLaporan[activeFilter] || [];
        const q = (searchInput?.value || '').trim().toLowerCase();
        if (!q) return baseRows;
        return baseRows.filter((row) => {
            const haystack = [
                row.nomor_laporan,
                row.nama_pelapor,
                row.lokasi,
                row.objek,
                row.tanggal_laporan,
                row.status_label
            ].join(' ').toLowerCase();
            return haystack.includes(q);
        });
    }

    function renderPagination(totalPages) {
        if (totalPages <= 1) {
            pagerWrap.hidden = true;
            pagerList.innerHTML = '';
            return;
        }
        pagerWrap.hidden = false;
        let html = '';

        html += `<li><button type="button" data-page="1" ${currentPage === 1 ? 'disabled' : ''} aria-label="Halaman pertama">&laquo;</button></li>`;
        html += `<li><button type="button" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''} aria-label="Sebelumnya">&lsaquo;</button></li>`;

        for (let i = 1; i <= totalPages; i++) {
            const isActive = i === currentPage;
            html += `<li class="${isActive ? 'active' : ''}"><button type="button" data-page="${i}" ${isActive ? 'aria-current="page"' : ''}>${i}</button></li>`;
        }

        html += `<li><button type="button" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''} aria-label="Berikutnya">&rsaquo;</button></li>`;
        html += `<li><button type="button" data-page="${totalPages}" ${currentPage === totalPages ? 'disabled' : ''} aria-label="Halaman terakhir">&raquo;</button></li>`;
        pagerList.innerHTML = html;
    }

    function renderTable() {
        const rows = getFilteredRows();
        const total = rows.length;
        const totalPages = Math.max(1, Math.ceil(total / PAGE_SIZE));
        if (currentPage > totalPages) currentPage = totalPages;

        rowCountEl.textContent = `${total} Laporan`;

        if (total === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="ku-empty-row">Tidak ada laporan yang cocok.</td></tr>';
            renderPagination(0);
            return;
        }

        const start = (currentPage - 1) * PAGE_SIZE;
        const pageRows = rows.slice(start, start + PAGE_SIZE);

        tbody.innerHTML = pageRows.map((one) => {
            const statusRevisi = one.status_revisi || '';
            const isRevisi = Boolean(one.is_revisi) || ['menunggu', 'diproses', 'selesai'].includes(statusRevisi);
            const badgeCls = statusBadgeClass(one.status_label, isRevisi);
            const labelRevisi = statusRevisi === 'menunggu' ? 'Lihat Revisi' : 'Detail Revisi';

            const revisiBtn = isRevisi
                ? `<button type="button" class="btn-glass-secondary" data-open-modal="catatan-revisi"
                    data-statusrevisi="${escapeHtml(statusRevisi)}"
                    data-catatan="${escapeHtml(one.catatan_revisi)}"
                    data-jawaban="${escapeHtml(one.jawaban_revisi)}"
                    data-tanggaljawab="${escapeHtml(one.tanggal_jawaban_revisi)}">${escapeHtml(labelRevisi)}</button>`
                : '';

            const detailForm = `
                <form class="form-buka-detail m-0" action="${escapeHtml(detailPostUrl)}" method="post">
                    <input type="hidden" name="${escapeHtml(csrfName)}" value="${escapeHtml(csrfHash)}">
                    <input type="hidden" name="ref" value="${escapeHtml(one.ref_token || '')}">
                    <button type="submit" class="btn-detail">
                        <i class="bi bi-eye" aria-hidden="true"></i> Lihat detail
                    </button>
                </form>`;

            return `
                <tr>
                    <td class="fw-semibold">${escapeHtml(one.nomor_laporan)}</td>
                    <td>${escapeHtml(one.nama_pelapor)}</td>
                    <td>${escapeHtml(one.lokasi || one.objek || '-')}</td>
                    <td>${escapeHtml(one.tanggal_laporan || '-')}</td>
                    <td><span class="status-badge ${badgeCls}">${escapeHtml(one.status_label)}</span></td>
                    <td>
                        <div class="ku-actions-cell">
                            ${detailForm}
                            ${revisiBtn}
                        </div>
                    </td>
                </tr>`;
        }).join('');

        renderPagination(totalPages);
    }

    function setFilter(filterKey) {
        activeFilter = filterKey;
        currentPage = 1;

        document.querySelectorAll('.ku-filter-btn').forEach((btn) => {
            btn.classList.toggle('active', btn.dataset.filter === filterKey);
        });
        document.querySelectorAll('.stat-card[data-filter]').forEach((card) => {
            card.classList.toggle('active-filter', card.dataset.filter === filterKey);
        });

        renderTable();
    }

    document.querySelectorAll('[data-filter]').forEach((el) => {
        el.addEventListener('click', () => setFilter(el.dataset.filter));
    });

    searchInput?.addEventListener('input', () => {
        currentPage = 1;
        renderTable();
    });

    pagerList?.addEventListener('click', (event) => {
        const btn = event.target.closest('button[data-page]');
        if (!btn || btn.disabled) return;
        const page = parseInt(btn.dataset.page, 10);
        if (!Number.isNaN(page) && page >= 1) {
            currentPage = page;
            renderTable();
        }
    });

    renderTable();
})();
</script>
<?= $this->endSection() ?>