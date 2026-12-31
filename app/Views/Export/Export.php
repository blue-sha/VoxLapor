<?php
$encrypter = \Config\Services::encrypter();
foreach ($laporanExportable as &$row) {
    $id = (int) ($row['id'] ?? 0);
    $row['ref_token'] = $id > 0 ? bin2hex($encrypter->encrypt((string) $id)) : '';
}
unset($row);

$statusClasses = [
    'selesai'             => 'status-success',
    'ditolak'             => 'status-danger',
    'menunggu'            => '',
    'menunggu_pengesahan' => 'status-info',
    'diproses'            => 'status-orange',
];
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('styles') ?>
<style>
    .ex-table {
        --bs-table-bg: transparent;
        --bs-table-color: var(--gt-ink);
        --bs-table-border-color: var(--gt-border);
        margin: 0;
        white-space: nowrap;
        text-align: center;
        vertical-align: middle;
    }
    .ex-table .form-check-input,
    .ex-panel .form-check-input {
        background-color: var(--gt-field);
        border-color: var(--gt-muted);
    }
    .ex-table .form-check-input:is(:checked, :indeterminate),
    .ex-panel .form-check-input:checked {
        background-color: var(--glass-primary);
        border-color: var(--glass-primary);
    }
    .ex-table .btn-detail { width: auto; }
    .ex-list {
        max-height: 220px;
        overflow-y: auto;
    }
    .ex-list li { border-bottom: 1px solid var(--gt-field-border); }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <h1 class="fw-bold display-6 mb-4">Export</h1>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger glass-alert"><?= esc(session()->getFlashdata('error')); ?></div>
    <?php endif; ?>

    <!-- Opsi Ekspor Periode -->
    <div class="glass-panel ex-panel mb-3">
        <div class="row g-4">
            <div class="col-lg-6">
                <form action="<?= base_url('ekspor/mingguan'); ?>" method="get">
                    <div class="fw-bold mb-2">Mingguan (<?= esc($weeklyRange ?? ''); ?>)</div>
                    <label class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" name="dokumentasi" value="1">
                        <span class="form-check-label">+ Dokumentasi (.zip)</span>
                    </label>
                    <button type="submit" class="btn btn-sm btn-glass-primary">Ekspor Mingguan</button>
                </form>
            </div>
            <div class="col-lg-6">
                <form action="<?= base_url('ekspor/bulanan'); ?>" method="get">
                    <div class="fw-bold mb-2">Bulanan</div>
                    <div class="glass-input-group mb-2">
                        <i class="bi bi-calendar3" aria-hidden="true"></i>
                        <select name="bulan" class="form-select" aria-label="Pilih bulan">
                            <?php $months = $bulanTersedia ?: [$defaultMonth ?? date('Ym')]; ?>
                            <?php foreach ($months as $ym): ?>
                                <option value="<?= esc($ym); ?>" <?= $ym === ($defaultMonth ?? '') ? 'selected' : ''; ?>>
                                    <?= esc(substr($ym, 0, 4) . '-' . substr($ym, 4, 2)); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <label class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" name="dokumentasi" value="1">
                        <span class="form-check-label">+ Dokumentasi (.zip)</span>
                    </label>
                    <button type="submit" class="btn btn-sm btn-glass-primary">Ekspor Bulanan</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Form Checkout Laporan Pilihan -->
    <form id="formPilihan" action="<?= base_url('ekspor/pilihan'); ?>" method="post">
        <?= csrf_field(); ?>

        <div id="checkoutPanel" hidden>
            <div class="glass-panel mb-3">
                <div class="fw-bold mb-2">Checkout Laporan Pilihan (<span id="selectedCount">0</span> dipilih)</div>
                <ul id="checkoutList" class="ex-list list-unstyled mb-3"></ul>
                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" name="mode" value="pdf" class="btn btn-sm btn-glass-primary">Ekspor Pilihan (PDF Only)</button>
                    <button type="submit" name="mode" value="zip" class="btn btn-sm btn-glass-secondary">Ekspor Pilihan (+ Dokumentasi .zip)</button>
                    <button type="button" id="btnClear" class="btn btn-sm btn-glass-danger">Kosongkan Pilihan</button>
                </div>
            </div>
        </div>

        <div class="glass-card p-3">
            <div class="table-responsive">
                <table class="table table-bordered ex-table">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="checkAll" class="form-check-input" aria-label="Pilih semua di halaman ini"></th>
                            <th>Nomor Laporan</th>
                            <th>Nama Lengkap</th>
                            <th>Tanggal Laporan</th>
                            <th>Status</th>
                            <th>Detail</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($laporanExportable)): ?>
                            <tr><td colspan="7" class="gt-muted py-4">Belum ada laporan yang bisa diekspor.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($laporanExportable as $exportable): ?>
                            <?php
                            $id          = (int) $exportable['id'];
                            $nomor       = (string) $exportable['nomor_laporan'];
                            $revisiBadge = $exportable['revisi_badge'] ?? null;
                            $statusKey   = str_replace(' ', '_', strtolower((string) $exportable['status']));
                            $waktu       = strtotime((string) $exportable['tanggal_laporan']);
                            $ref         = $exportable['ref_token'] ?? '';
                            ?>
                            <tr class="ex-row">
                                <td>
                                    <input type="checkbox"
                                        class="form-check-input row-check"
                                        name="laporan_ids[]"
                                        value="<?= $id; ?>"
                                        aria-label="Pilih <?= esc($nomor, 'attr'); ?>"
                                        data-nomor="<?= esc($nomor); ?>"
                                        data-pelapor="<?= esc($exportable['nama_pelapor']); ?>">
                                </td>
                                <td><?= esc($nomor); ?></td>
                                <td><?= esc($exportable['nama_pelapor']); ?></td>
                                <td><?= esc($waktu ? date('d-m-Y', $waktu) : $exportable['tanggal_laporan']); ?></td>
                                <td>
                                    <span class="status-badge <?= $statusClasses[$statusKey] ?? ''; ?>">
                                        <?= esc(ucwords(str_replace('_', ' ', $statusKey))); ?>
                                        <?php if ($revisiBadge !== null): ?>
                                            (<?= esc($revisiBadge); ?>)
                                        <?php endif; ?>
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="btn-detail btn-buka-detail" data-ref="<?= esc($ref, 'attr'); ?>">Detail</button>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-glass-secondary btn-ekspor-ref" data-action="download" data-ref="<?= esc($ref, 'attr'); ?>" title="Download PDF" aria-label="Download PDF">
                                        <i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i> PDF
                                    </button>
                                    <button type="button" class="btn btn-sm btn-glass-secondary btn-ekspor-ref" data-action="preview" data-ref="<?= esc($ref, 'attr'); ?>" title="Preview PDF" aria-label="Preview PDF">
                                        <i class="bi bi-eye" aria-hidden="true"></i> PDF
                                    </button>
                                    <button type="button" class="btn btn-sm btn-glass-secondary btn-ekspor-ref" data-action="zip" data-ref="<?= esc($ref, 'attr'); ?>" title="ZIP + Dokumentasi">
                                        <i class="bi bi-file-earmark-zip" aria-hidden="true"></i> ZIP + DOC
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap"><nav aria-label="Halaman laporan"><ul id="pager"></ul></nav></div>
        </div>
    </form>

    <form id="formBukaDetail" action="<?= base_url('keluhan/detail'); ?>" method="post" style="display:none;">
        <?= csrf_field(); ?>
        <input type="hidden" name="ref" id="detRefInput" value="">
    </form>

    <form id="formEksporRef" action="<?= base_url('ekspor/buka'); ?>" method="post" target="_blank" style="display:none;">
        <?= csrf_field(); ?>
        <input type="hidden" name="ref" id="expRefInput" value="">
        <input type="hidden" name="action" id="expActionInput" value="preview">
    </form>
</div>

<script>
    (() => {
        const PER_PAGE = 5;
        const rows = Array.from(document.querySelectorAll('.ex-row'));
        const checks = Array.from(document.querySelectorAll('.row-check'));
        const checkAll = document.getElementById('checkAll');
        const panel = document.getElementById('checkoutPanel');
        const listEl = document.getElementById('checkoutList');
        const countEl = document.getElementById('selectedCount');
        const btnClear = document.getElementById('btnClear');
        const pager = document.getElementById('pager');
        const formDetail = document.getElementById('formBukaDetail');
        const detRefInput = document.getElementById('detRefInput');
        const formEksporRef = document.getElementById('formEksporRef');
        const expRefInput = document.getElementById('expRefInput');
        const expActionInput = document.getElementById('expActionInput');
        const totalPages = Math.max(1, Math.ceil(rows.length / PER_PAGE));
        let page = 1;

        document.addEventListener('click', (event) => {
            const detailBtn = event.target.closest('.btn-buka-detail');
            if (detailBtn) {
                const ref = detailBtn.dataset.ref || '';
                if (!ref) return;

                detRefInput.value = ref;
                formDetail.submit();
                return;
            }

            const btn = event.target.closest('.btn-ekspor-ref');
            if (!btn) return;

            const ref = btn.dataset.ref || '';
            if (!ref) return;

            const action = btn.dataset.action || 'preview';
            expRefInput.value = ref;
            expActionInput.value = action;
            // Preview PDF cocok di tab baru; download/zip bisa pakai _self
            formEksporRef.target = action === 'preview' ? '_blank' : '_self';
            formEksporRef.submit();
        });

        const pageChecks = () => checks.slice((page - 1) * PER_PAGE, page * PER_PAGE);

        function syncCheckAll() {
            const visible = pageChecks();
            const total = visible.filter(c => c.checked).length;
            checkAll.checked = visible.length > 0 && total === visible.length;
            checkAll.indeterminate = total > 0 && total < visible.length;
        }

        function renderCheckout() {
            const selected = checks.filter(c => c.checked);
            countEl.textContent = selected.length;
            panel.hidden = selected.length === 0;
            listEl.innerHTML = '';

            selected.forEach(c => {
                const li = document.createElement('li');
                li.className = 'd-flex justify-content-between align-items-center gap-2 py-2';

                const text = document.createElement('span');
                const nomor = document.createElement('strong');
                nomor.textContent = c.dataset.nomor;
                text.append(nomor, ` — ${c.dataset.pelapor}`);

                const rm = document.createElement('button');
                rm.type = 'button';
                rm.className = 'btn btn-glass-clear';
                rm.textContent = 'Hapus';
                rm.onclick = () => {
                    c.checked = false;
                    renderCheckout();
                };

                li.append(text, rm);
                listEl.appendChild(li);
            });

            syncCheckAll();
        }

        function pageItem(label, target, disabled) {
            const li = document.createElement('li');
            if (target === page && typeof label === 'number') li.className = 'active';
            const el = document.createElement(disabled ? 'span' : 'a');
            el.textContent = label;
            if (disabled) {
                el.style.opacity = '.45';
            } else {
                el.href = '#';
                el.onclick = (event) => {
                    event.preventDefault();
                    showPage(target);
                };
            }
            li.appendChild(el);
            return li;
        }

        function showPage(target) {
            page = target;
            rows.forEach((row, i) => row.hidden = Math.floor(i / PER_PAGE) !== page - 1);
            pager.innerHTML = '';
            if (totalPages > 1) {
                pager.appendChild(pageItem('‹', page - 1, page === 1));
                for (let i = 1; i <= totalPages; i++) pager.appendChild(pageItem(i, i, false));
                pager.appendChild(pageItem('›', page + 1, page === totalPages));
            }
            syncCheckAll();
        }

        checks.forEach(c => c.addEventListener('change', renderCheckout));
        checkAll.addEventListener('change', () => {
            pageChecks().forEach(c => c.checked = checkAll.checked);
            renderCheckout();
        });
        btnClear.addEventListener('click', () => {
            checks.forEach(c => c.checked = false);
            renderCheckout();
        });

        showPage(1);
        renderCheckout();
    })();
</script>
<?= $this->endSection() ?>