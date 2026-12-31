<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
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

.ku-section-head-line {
    padding-bottom: .9rem;
    margin-bottom: 1.15rem;
    border-bottom: 2px solid var(--glass-primary);
}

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
    min-width: 720px;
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
    padding: 1.75rem 1rem !important;
}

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
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="ku-wrap">
    <header class="ku-topbar">
        <div>
            <h1 class="ku-brand-title">Pengesahan Laporan</h1>
            <p class="ku-brand-sub">Riwayat laporan yang telah disahkan, belum disahkan, dan direvisi</p>
        </div>
        <div class="server-pill" aria-live="off">
            <i class="bi bi-clock" aria-hidden="true"></i>
            <span>Waktu Server: <strong id="kuServerClock"><?= date('H:i:s') ?> WIB</strong></span>
        </div>
    </header>

    <?php if (session()->getFlashdata('pesan')): ?>
        <div class="alert glass-alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>
            <?= esc(session()->getFlashdata('pesan')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <!-- 1. Daftar Laporan yang telah Disahkan -->
    <section class="glass-panel mb-4">
        <div class="section-head ku-section-head-line">
            <h2 class="section-heading">Daftar Laporan yang telah <span>Disahkan</span></h2>
            <span class="gt-muted small fw-semibold"><?= count($selesai ?? []) ?> Laporan</span>
        </div>

        <div class="ku-table-wrap">
            <table class="ku-table">
                <thead>
                    <tr>
                        <th>Nomor Laporan</th>
                        <th>Pelapor</th>
                        <th>Objek</th>
                        <th>Tanggal Disahkan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($selesai)): ?>
                        <tr><td colspan="5" class="ku-empty-row">Belum ada laporan yang disahkan.</td></tr>
                    <?php else: ?>
                        <?php foreach ($selesai as $one): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($one['laporan']['nomor_laporan'] ?? '-') ?></td>
                                <td><?= esc($one['laporan']['nama_pelapor'] ?? '-') ?></td>
                                <td><?= esc($one['laporan']['objek'] ?? '-') ?></td>
                                <td><?= esc($one['pengesahan'][2]['tanggal'] ?? '-') ?></td>
                                <td>
                                    <div class="ku-actions-cell">
                                        <button type="button"
                                            class="btn-detail btn-buka-detail"
                                            data-ref="<?= esc($one['laporan']['ref_token'] ?? '', 'attr') ?>">
                                            <i class="bi bi-eye" aria-hidden="true"></i> Detail
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- 2. Daftar Laporan Yang Belum Disahkan -->
    <section class="glass-panel mb-4">
        <div class="section-head ku-section-head-line">
            <h2 class="section-heading">Daftar Laporan Yang Belum <span>Disahkan</span></h2>
            <span class="gt-muted small fw-semibold"><?= count($menungguPengesahan ?? []) ?> Laporan</span>
        </div>

        <div class="ku-table-wrap">
            <table class="ku-table">
                <thead>
                    <tr>
                        <th>Nomor Laporan</th>
                        <th>Pelapor</th>
                        <th>Objek</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="laporan-body">
                    <?php if (empty($menungguPengesahan)): ?>
                        <tr><td colspan="5" class="ku-empty-row">Tidak ada laporan yang menunggu pengesahan.</td></tr>
                    <?php else: ?>
                        <?php foreach ($menungguPengesahan as $one): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($one['laporan']['nomor_laporan'] ?? '-') ?></td>
                                <td><?= esc($one['laporan']['nama_pelapor'] ?? '-') ?></td>
                                <td><?= esc($one['laporan']['objek'] ?? '-') ?></td>
                                <td><span class="status-badge status-warn"><?= esc($one['laporan']['status'] ?? '-') ?></span></td>
                                <td>
                                    <div class="ku-actions-cell">
                                        <button type="button"
                                            class="btn-glass-primary btn-sm btn-buka-detail"
                                            data-ref="<?= esc($one['laporan']['ref_token'] ?? '', 'attr') ?>">
                                            Sahkan
                                        </button>
                                        <button type="button"
                                            class="btn-detail btn-buka-detail"
                                            data-ref="<?= esc($one['laporan']['ref_token'] ?? '', 'attr') ?>">
                                            Detail
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- 3. Daftar Laporan Direvisi -->
    <section class="glass-panel">
        <div class="section-head ku-section-head-line">
            <h2 class="section-heading">Daftar Laporan <span>Direvisi</span></h2>
            <span class="gt-muted small fw-semibold"><?= count($direvisi ?? []) ?> Laporan</span>
        </div>

        <div class="ku-table-wrap">
            <table class="ku-table">
                <thead>
                    <tr>
                        <th>Nomor Laporan</th>
                        <th>Pelapor</th>
                        <th>Objek</th>
                        <th>Status Revisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($direvisi)): ?>
                        <tr><td colspan="5" class="ku-empty-row">Tidak ada laporan yang direvisi.</td></tr>
                    <?php else: ?>
                        <?php foreach ($direvisi as $one): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($one['laporan']['nomor_laporan'] ?? '-') ?></td>
                                <td><?= esc($one['laporan']['nama_pelapor'] ?? '-') ?></td>
                                <td><?= esc($one['laporan']['objek'] ?? '-') ?></td>
                                <td><span class="status-badge status-purple"><?= esc($one['tanggapan']['status_revisi'] ?? '-') ?></span></td>
                                <td>
                                    <div class="ku-actions-cell">
                                        <?php if (! empty($one['tanggapan']['jawaban_revisi'])): ?>
                                            <button type="button"
                                                class="btn-glass-secondary"
                                                data-type="info"
                                                data-open-modal="catatan-revisi"
                                                data-catatan="<?= esc($one['tanggapan']['catatan_revisi'] ?? '', 'attr') ?>"
                                                data-jawaban="<?= esc($one['tanggapan']['jawaban_revisi'] ?? '', 'attr') ?>"
                                                data-tanggaljawab="<?= esc($one['tanggapan']['tanggal_jawaban_revisi'] ?? '', 'attr') ?>">
                                                Revisi
                                            </button>
                                        <?php endif; ?>
                                        <button type="button"
                                            class="btn-detail btn-buka-detail"
                                            data-ref="<?= esc($one['laporan']['ref_token'] ?? '', 'attr') ?>">
                                            Detail
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<form id="formBukaDetail" action="<?= base_url('keluhan/detail') ?>" method="post" style="display:none;">
    <?= csrf_field() ?>
    <input type="hidden" name="ref" id="detRefInput" value="">
</form>

<dialog id="appModal" class="glass-dialog">
    <header class="ku-modal-header">
        <h2 id="modalTitle" class="ku-modal-title">Modal</h2>
        <button type="button" id="closeModalBtn" class="ku-modal-close" aria-label="Tutup">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    </header>

    <div id="modalInfoContainer" hidden>
        <div id="modalInfoBody"></div>
        <div class="ku-modal-actions">
            <button type="button" id="closeInfoBtn" class="btn-glass-secondary btn-sm">Kembali</button>
        </div>
    </div>
</dialog>

<template id="tpl-catatan-revisi" data-title="Detail Revisi">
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
        <div class="detail-desc-box" id="jawaban">-</div>
    </div>
</template>

<script>
(() => {
    const clockEl = document.getElementById('kuServerClock');
    if (clockEl) {
        let serverMs = <?= (int) (time() * 1000) ?>;
        const pad = (n) => String(n).padStart(2, '0');
        setInterval(() => {
            const d = new Date(serverMs);
            clockEl.textContent = `${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())} WIB`;
            serverMs += 1000;
        }, 1000);
    }

    const modal = document.getElementById('appModal');
    const modalTitle = document.getElementById('modalTitle');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const modalInfoContainer = document.getElementById('modalInfoContainer');
    const modalInfoBody = document.getElementById('modalInfoBody');
    const closeInfoBtn = document.getElementById('closeInfoBtn');
    const formDetail = document.getElementById('formBukaDetail');
    const detRefInput = document.getElementById('detRefInput');

    document.addEventListener('click', (event) => {
        const btn = event.target.closest('.btn-buka-detail');
        if (!btn) return;
        const ref = btn.dataset.ref || '';
        if (!ref) return;
        detRefInput.value = ref;
        formDetail.submit();
    });

    function openModalFromTrigger(trigger) {
        const key = trigger.dataset.openModal;
        const mode = trigger.dataset.type || 'form';
        const template = document.getElementById(`tpl-${key}`);
        if (!template) return;

        modalTitle.textContent = template.dataset.title || 'Informasi';
        const fragment = template.content.cloneNode(true);

        if (mode === 'info') {
            modalInfoContainer.hidden = false;
            modalInfoBody.replaceChildren(fragment);

            document.getElementById('catatan').textContent = trigger.dataset.catatan || '-';
            document.getElementById('jawaban').textContent = trigger.dataset.jawaban || '-';
            document.getElementById('tglJwb').textContent = trigger.dataset.tanggaljawab || '-';
        }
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
})();
</script>
<?= $this->endSection() ?>