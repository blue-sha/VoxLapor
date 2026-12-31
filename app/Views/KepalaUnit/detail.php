<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
.ku-wrap {
    max-width: 1120px;
    margin: 0 auto;
    padding: clamp(4.25rem, 7vw, 5.25rem) clamp(1rem, 3vw, 1.5rem) 2.5rem;
}

.ku-detail-header {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: .85rem 1rem;
    margin-bottom: 1.5rem;
}
.ku-detail-title {
    margin: .5rem 0 0;
    font-size: clamp(1.35rem, 2.8vw, 1.85rem);
    font-weight: 800;
    color: var(--gt-ink);
    letter-spacing: -.02em;
}

.ku-detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1.25rem;
    margin-bottom: 1.25rem;
}
.ku-panel-title {
    margin: 0 0 .9rem;
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--gt-accent-text);
    padding-bottom: .55rem;
    border-bottom: 1px solid var(--gt-border-soft);
}

.ku-doc-grid {
    display: flex;
    flex-wrap: wrap;
    gap: .75rem;
}
.ku-doc-thumb {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: var(--gt-radius-input);
    border: 1px solid var(--gt-border);
    background: var(--gt-field);
}
.ku-ttd-img {
    max-width: 100%;
    max-height: 160px;
    border-radius: var(--gt-radius-input);
    border: 1px solid var(--gt-border);
    background: rgba(255, 255, 255, .92);
    padding: .5rem;
}

.ku-action-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: .65rem;
}

/* Modal detail lebih lega */
dialog.glass-dialog.ku-dialog-lg {
    width: min(94vw, 640px);
    max-width: 640px;
}
.ku-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
    padding-bottom: .75rem;
    margin-bottom: .95rem;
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
    flex-wrap: wrap;
    justify-content: flex-end;
    gap: .55rem;
    margin-top: 1.2rem;
    padding-top: .85rem;
    border-top: 1px solid var(--gt-border-soft);
}

.ku-role-card {
    padding: .95rem;
    margin-bottom: .85rem;
    border-radius: var(--gt-radius-input);
    border: 1px solid var(--gt-border-soft);
    background: var(--gt-field);
}
.ku-role-card:last-child {
    margin-bottom: 0;
}

.signature-canvas {
    display: block;
    width: 100%;
    max-width: 100%;
    height: auto;
    touch-action: none;
    cursor: crosshair;
    border-radius: var(--gt-radius-input);
    background: rgba(255, 255, 255, .94);
}

@media (max-width: 767.98px) {
    .ku-detail-grid {
        grid-template-columns: 1fr;
    }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$inisiasiRevisi = ! empty($tanggapan['catatan_revisi']) && empty($tanggapan['jawaban_revisi']) && empty($tanggapan['tanggal_jawaban_revisi']);
$isProsesRevisi = ! empty($tanggapan['jawaban_revisi']) && ! empty($tanggapan['status_revisi']) && ! empty($tanggapan['tanggal_jawaban_revisi']);
$pernahDirevisi = ! empty($tanggapan['catatan_revisi']) && ! empty($tanggapan['jawaban_revisi']) && ! empty($tanggapan['tanggal_jawaban_revisi']) && ($tanggapan['status_revisi'] ?? '') === 'selesai';

$encrypter = \Config\Services::encrypter();
$id = (int) ($laporan['id'] ?? 0);
$laporan['ref_token'] = $id > 0 ? bin2hex($encrypter->encrypt((string) $id)) : '';
$backUrl = previous_url() ?: base_url('kepalaunit/dashboard');
?>

<div class="ku-wrap">
    <header class="ku-detail-header">
        <div>
            <a href="<?= esc($backUrl) ?>" class="btn-glass-secondary btn-sm text-decoration-none d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali
            </a>
            <h1 class="ku-detail-title">Detail Laporan <?= esc($laporan['nama_pelapor'] ?? '') ?></h1>
        </div>
        <span class="status-badge status-warn"><?= esc($laporan['status'] ?? '-') ?></span>
    </header>

    <div class="ku-detail-grid">
        <section class="glass-panel">
            <h2 class="ku-panel-title">Detail Laporan</h2>
            <div class="detail-row">
                <span class="detail-label">Nomor Laporan</span>
                <span class="detail-val"><?= esc($laporan['nomor_laporan'] ?? '-') ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Waktu Pengaduan</span>
                <span class="detail-val"><?= esc($laporan['tanggal_laporan'] ?? '-') ?></span>
            </div>
            <div class="detail-row border-0">
                <span class="detail-label">Objek Aduan</span>
                <span class="detail-val"><?= esc($laporan['objek'] ?? '-') ?></span>
            </div>
        </section>

        <section class="glass-panel">
            <h2 class="ku-panel-title">Identitas Pelapor</h2>
            <div class="detail-row">
                <span class="detail-label">Nama</span>
                <span class="detail-val"><?= esc($laporan['nama_pelapor'] ?? '-') ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Kontak</span>
                <span class="detail-val"><?= esc($laporan['kontak'] ?? '-') ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">No. Identitas</span>
                <span class="detail-val"><?= esc($laporan['no_identitas'] ?? '-') ?></span>
            </div>
            <div class="detail-row border-0">
                <span class="detail-label">Jabatan</span>
                <span class="detail-val"><?= esc($laporan['jabatan'] ?? '-') ?></span>
            </div>
        </section>

        <section class="glass-panel">
            <h2 class="ku-panel-title">Informasi Lokasi</h2>
            <div class="detail-row">
                <span class="detail-label">Gedung</span>
                <span class="detail-val"><?= esc($laporan['gedung'] ?? '-') ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Lantai</span>
                <span class="detail-val"><?= esc($laporan['lantai'] ?? '-') ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Ruangan</span>
                <span class="detail-val"><?= esc($laporan['ruangan'] ?? '-') ?></span>
            </div>
            <div class="detail-row border-0">
                <span class="detail-label">Tanggal Ditemukan</span>
                <span class="detail-val"><?= esc($laporan['tanggal_ditemukan'] ?? '-') ?></span>
            </div>
        </section>

        <section class="glass-panel">
            <h2 class="ku-panel-title">Dampak & Prioritas</h2>
            <div class="detail-desc-box mb-3"><?= esc($laporan['dampak'] ?? '-') ?></div>
            <div class="detail-row border-0">
                <span class="detail-label">Tingkat Prioritas</span>
                <span class="priority-pill priority-sedang"><?= esc($laporan['prioritas'] ?? '-') ?></span>
            </div>
        </section>
    </div>

    <section class="glass-panel mb-4">
        <h2 class="ku-panel-title">Uraian Keluhan</h2>
        <div class="detail-desc-box"><?= esc($laporan['keluhan'] ?? '-') ?></div>
    </section>

    <div class="ku-detail-grid">
        <section class="glass-panel">
            <h2 class="ku-panel-title">Dokumentasi</h2>
            <?php if (! empty($laporanFoto)): ?>
                <div class="ku-doc-grid">
                    <?php foreach ($laporanFoto as $foto): ?>
                        <img src="<?= esc(base_url($foto['file_path'])) ?>" alt="Foto Dokumentasi" class="ku-doc-thumb">
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="gt-muted mb-0">Tidak ada foto dokumentasi.</p>
            <?php endif; ?>
        </section>

        <section class="glass-panel">
            <h2 class="ku-panel-title">Tanda Tangan Pelapor</h2>
            <?php if (! empty($laporan['tanda_tangan'])): ?>
                <img src="<?= esc(base_url('uploads/tanda_tangan/pelapor/' . $laporan['tanda_tangan'])) ?>" alt="Tanda tangan pelapor" class="ku-ttd-img">
            <?php else: ?>
                <p class="gt-muted mb-0">Tidak ada tanda tangan.</p>
            <?php endif; ?>
        </section>
    </div>

    <section class="glass-panel">
        <h2 class="ku-panel-title">Tindakan</h2>
        <div class="ku-action-bar">
            <?php $statusTanggapan = $tanggapan['status_penanganan'] ?? null; ?>
            <?php if (($laporan['status'] ?? '') === 'menunggu pengesahan' || $inisiasiRevisi): ?>
                <button
                    type="button"
                    class="btn-glass-primary"
                    data-type="form"
                    data-open-modal="sahkan"
                    data-action="<?= esc(base_url('kepalaunit/pengesahan/' . ($laporan['id'] ?? '')), 'attr') ?>"
                    data-method="POST">
                    <i class="bi bi-patch-check me-1" aria-hidden="true"></i> Sahkan
                </button>
                <?php if ($isProsesRevisi): ?>
                    <button type="button"
                        class="btn-glass-secondary"
                        data-type="info"
                        data-open-modal="catatan-revisi">
                        Hasil Revisi
                    </button>
                <?php else: ?>
                    <button
                        type="button"
                        class="btn-glass-danger"
                        data-open-modal="revisi"
                        data-type="form"
                        data-action="<?= esc(base_url('kepalaunit/revisi/' . ($laporan['id'] ?? '')), 'attr') ?>"
                        data-method="POST"
                        <?php if ($inisiasiRevisi): ?>
                        data-hide-reset="1"
                        data-hide-submit="1"
                        <?php endif; ?>>
                        Revisi
                    </button>
                <?php endif; ?>
                <button type="button" class="btn-glass-secondary" data-open-modal="tanggap" data-type="info">
                    Lihat Tanggapan Petugas
                </button>
            <?php elseif (($laporan['status'] ?? '') === 'tindak lanjut' || $statusTanggapan === 'dalam proses'): ?>
                <?php if ($isProsesRevisi || $inisiasiRevisi || $pernahDirevisi): ?>
                    <button type="button"
                        class="btn-glass-secondary"
                        data-type="info"
                        data-open-modal="catatan-revisi">
                        Lihat Revisi
                    </button>
                <?php endif; ?>
                <button type="button" class="btn-glass-secondary" data-open-modal="tanggap" data-type="info">
                    Lihat Tanggapan Petugas
                </button>
            <?php elseif (($laporan['status'] ?? '') === 'selesai'): ?>
                <button type="button" class="btn-glass-primary" data-open-modal="pengesahan" data-type="info">
                    Lihat Pengesahan
                </button>
                <?php if ($pernahDirevisi): ?>
                    <button type="button"
                        class="btn-glass-secondary"
                        data-type="info"
                        data-open-modal="catatan-revisi">
                        Riwayat Revisi
                    </button>
                <?php endif; ?>
                <button type="button" class="btn-glass-secondary" data-open-modal="tanggap" data-type="info">
                    Lihat Tanggapan Petugas
                </button>
                <button type="button"
                    class="btn-detail w-auto btn-ekspor-ref"
                    data-action="preview"
                    data-ref="<?= esc($laporan['ref_token'] ?? '', 'attr') ?>">
                    <i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i> Ekspor
                </button>
            <?php else: ?>
                <button type="button" class="btn-glass-secondary" disabled>Belum ada tanggapan</button>
            <?php endif; ?>
        </div>
    </section>
</div>

<dialog id="appModal" class="glass-dialog ku-dialog-lg">
    <header class="ku-modal-header">
        <h2 id="modalTitle" class="ku-modal-title">Modal</h2>
        <button type="button" id="closeModalBtn" class="ku-modal-close" aria-label="Tutup">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    </header>

    <form id="modalForm" hidden>
        <?= csrf_field() ?>
        <div id="modalBody"></div>
        <div class="ku-modal-actions" id="formActions">
            <button type="button" id="cancelBtn" class="btn-glass-secondary btn-sm">Batal</button>
            <button type="reset" id="resetBtn" class="btn-glass-clear">Reset</button>
            <button type="submit" id="submitBtn" class="btn-glass-primary btn-sm">Simpan</button>
        </div>
    </form>

    <div id="modalInfoContainer" hidden>
        <div id="modalInfoBody"></div>
        <div class="ku-modal-actions">
            <button type="button" id="closeInfoBtn" class="btn-glass-secondary btn-sm">Kembali</button>
        </div>
    </div>
</dialog>

<template id="tpl-tanggap" data-title="Tanggapan Petugas">
    <?php if (($laporan['status'] ?? '') !== 'ditolak'): ?>
        <div class="detail-row">
            <span class="detail-label">Status Penanganan</span>
            <span class="detail-val"><?= esc($tanggapan['status_penanganan'] ?? '-') ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Tanggal Pemeriksaan</span>
            <span class="detail-val"><?= esc($tanggapan['tanggal_pemeriksaan'] ?? '-') ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Petugas</span>
            <span class="detail-val"><?= esc($laporan['petugas_nama_lengkap'] ?? '-') ?></span>
        </div>
        <div class="mt-3">
            <div class="detail-label mb-1">Hasil Pemeriksaan</div>
            <div class="detail-desc-box"><?= esc($tanggapan['hasil_pemeriksaan'] ?? '-') ?></div>
        </div>
        <div class="mt-3">
            <div class="detail-label mb-1">Tindakan Yang Dilakukan</div>
            <div class="detail-desc-box"><?= esc($tanggapan['tindakan_dilakukan'] ?? '-') ?></div>
        </div>
        <div class="mt-3">
            <div class="detail-label mb-1">Tanda Tangan Petugas</div>
            <?php if (! empty($tanggapan['tanda_tangan'])): ?>
                <img src="<?= esc(base_url('uploads/tanda_tangan/petugas/' . $tanggapan['tanda_tangan'])) ?>" alt="Tanda tangan petugas" class="ku-ttd-img">
            <?php else: ?>
                <p class="gt-muted small mb-0">Tidak ada tanda tangan petugas</p>
            <?php endif; ?>
        </div>
        <?php if (! empty($tanggapanFoto)): ?>
            <div class="mt-3">
                <div class="detail-label mb-1">Foto Dokumentasi Petugas</div>
                <div class="ku-doc-grid">
                    <?php foreach ($tanggapanFoto as $tFoto): ?>
                        <img src="<?= esc(base_url($tFoto['file_path'])) ?>" alt="Foto Dokumentasi Petugas" class="ku-doc-thumb">
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="detail-row">
            <span class="detail-label">Status</span>
            <span class="detail-val"><?= esc($laporan['status'] ?? '-') ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Tanggal Pemeriksaan</span>
            <span class="detail-val"><?= esc($laporan['updated_at'] ?? '-') ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Petugas</span>
            <span class="detail-val"><?= esc($laporan['petugas_nama_lengkap'] ?? '-') ?></span>
        </div>
        <div class="mt-3">
            <div class="detail-label mb-1">Hasil Analisis Petugas</div>
            <div class="detail-desc-box"><?= esc($laporan['alasan_ditolak'] ?? '-') ?></div>
        </div>
    <?php endif; ?>
    <?php if (! $isProsesRevisi): ?>
        <div class="mt-3">
            <button
                type="button"
                class="btn-glass-danger btn-sm"
                data-open-modal="revisi"
                data-type="form"
                data-action="<?= esc(base_url('kepalaunit/revisi/' . ($laporan['id'] ?? '')), 'attr') ?>"
                data-method="POST"
                <?php if ($inisiasiRevisi): ?>
                data-hide-reset="1"
                data-hide-submit="1"
                <?php endif; ?>>
                Revisi
            </button>
        </div>
    <?php endif; ?>
</template>

<template id="tpl-sahkan" data-title="Pengesahan Laporan" data-submit-text="Sahkan">
    <?php if (! empty($pengesahan)): ?>
        <?php foreach ($pengesahan as $role): ?>
            <?php $pihakRole = $role['pihak_role'] ?? ''; ?>
            <div class="ku-role-card">
                <p class="mb-2 fw-bold">
                    <?= esc($pihakRole) ?>
                    <?php if (! empty($role['pihak_label'])): ?>
                        <span class="gt-muted fw-normal"> | <?= esc($role['pihak_label']) ?></span>
                    <?php endif; ?>
                </p>

                <?php if ($pihakRole !== 'kepala_unit'): ?>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold" for="<?= esc('nama_' . $pihakRole, 'attr') ?>">Nama</label>
                        <div class="glass-input-group">
                            <input type="text" class="form-control" name="<?= esc('nama_' . $pihakRole, 'attr') ?>" id="<?= esc('nama_' . $pihakRole, 'attr') ?>" value="<?= esc($role['nama'] ?? '', 'attr') ?>" disabled>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold" for="nama_kepala_unit">Nama</label>
                        <div class="glass-input-group">
                            <input type="text" class="form-control" name="nama" id="nama_kepala_unit" value="<?= esc(user()->full_name ?? '', 'attr') ?>">
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (! empty($role['jabatan']) && $pihakRole !== 'kepala_unit'): ?>
                    <div class="detail-row">
                        <span class="detail-label">Jabatan</span>
                        <span class="detail-val"><?= esc($role['jabatan']) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($pihakRole !== 'kepala_unit'): ?>
                    <div class="detail-row">
                        <span class="detail-label">Tanggal Disahkan</span>
                        <span class="detail-val"><?= esc($role['tanggal'] ?? '-') ?></span>
                    </div>
                <?php else: ?>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold" for="jabatan">Jabatan</label>
                        <div class="glass-input-group">
                            <input type="text" class="form-control" name="jabatan" id="jabatan" value="<?= esc(user()->jabatan ?? '', 'attr') ?>">
                        </div>
                    </div>
                <?php endif; ?>

                <div class="mt-2">
                    <div class="detail-label small mb-1">Tanda Tangan</div>
                    <?php if (! empty($role['tanda_tangan'])): ?>
                        <img src="<?= esc(base_url('uploads/tanda_tangan/' . $pihakRole . '/' . $role['tanda_tangan'])) ?>" alt="Tanda tangan pihak" class="ku-ttd-img mb-1">
                        <div class="small text-success fw-semibold">Sudah Terisi</div>
                    <?php elseif ($pihakRole === 'kepala_unit'): ?>
                        <button type="button" id="toggleTtdBtn" class="btn-glass-secondary btn-sm">Isi Tanda Tangan</button>
                        <div id="inlineTtdBox" hidden class="mt-2">
                            <div class="glass-signature-wrapper mb-2">
                                <canvas id="ttd" class="signature-canvas" width="600" height="220" aria-label="Area tanda tangan"></canvas>
                            </div>
                            <input type="hidden" name="ttdData" id="ttdData">
                            <button type="button" id="clearSignature" class="btn-glass-clear">Hapus tanda tangan</button>
                        </div>
                    <?php else: ?>
                        <span class="gt-muted small">Manual / Belum Terisi</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</template>

<template id="tpl-revisi" data-title="Revisi Tanggapan" data-submit-text="Teruskan">
    <div class="mb-2">
        <label for="revisi" class="form-label fw-semibold">Uraian Revisi</label>
        <div class="glass-textarea-group">
            <textarea
                name="revisi"
                id="revisi"
                class="form-control"
                rows="6"
                maxlength="500"
                <?= ! empty($tanggapan['catatan_revisi']) ? 'disabled' : '' ?>><?= esc($tanggapan['catatan_revisi'] ?? '') ?></textarea>
        </div>
    </div>

    <?php if (! empty($tanggapan['catatan_revisi'])): ?>
        <button type="button" id="btnEditRevisi" class="btn-glass-secondary btn-sm mt-2">Edit</button>
    <?php endif; ?>
</template>

<template id="tpl-pengesahan" data-title="Hasil Pengesahan">
    <?php foreach ($pengesahan as $role): ?>
        <div class="ku-role-card">
            <div class="detail-row">
                <span class="detail-label">Pihak</span>
                <span class="detail-val"><?= esc($role['pihak_role'] ?? '-') ?></span>
            </div>
            <?php if (! empty($role['jabatan'])): ?>
                <div class="detail-row">
                    <span class="detail-label">Jabatan</span>
                    <span class="detail-val"><?= esc($role['jabatan']) ?></span>
                </div>
            <?php endif; ?>
            <div class="detail-row">
                <span class="detail-label">Nama</span>
                <span class="detail-val"><?= esc($role['nama'] ?? '-') ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Tanggal</span>
                <span class="detail-val"><?= esc($role['tanggal'] ?? '-') ?></span>
            </div>
            <div class="mt-2">
                <div class="detail-label small mb-1">Tanda Tangan</div>
                <?php if (! empty($role['tanda_tangan'])): ?>
                    <img src="<?= esc(base_url('uploads/tanda_tangan/' . $role['pihak_role'] . '/' . $role['tanda_tangan'])) ?>" alt="Tanda tangan pihak" class="ku-ttd-img mb-1">
                    <div class="small text-success fw-semibold">Sudah Terisi</div>
                <?php else: ?>
                    <span class="gt-muted small">Tanda tangan diisi manual</span>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</template>

<template id="tpl-catatan-revisi" data-title="Detail Revisi">
    <div class="detail-row">
        <span class="detail-label">Tanggal Dijawab</span>
        <span class="detail-val"><?= esc($tanggapan['tanggal_jawaban_revisi'] ?? '-') ?></span>
    </div>
    <div class="mt-3">
        <div class="detail-label mb-1">Catatan Revisi</div>
        <div class="detail-desc-box"><?= esc($tanggapan['catatan_revisi'] ?? 'Belum ada catatan') ?></div>
    </div>
    <div class="mt-3">
        <div class="detail-label mb-1">Jawaban Petugas</div>
        <div class="detail-desc-box"><?= esc($tanggapan['jawaban_revisi'] ?? 'Belum ada jawaban dari petugas') ?></div>
    </div>
</template>

<form id="formEksporRef" action="<?= base_url('ekspor/buka') ?>" method="post" target="_blank" style="display:none;">
    <?= csrf_field() ?>
    <input type="hidden" name="ref" id="expRefInput" value="">
    <input type="hidden" name="action" id="expActionInput" value="preview">
</form>

<script>
(() => {
    const modal = document.getElementById('appModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalForm = document.getElementById('modalForm');
    const modalBody = document.getElementById('modalBody');
    const submitBtn = document.getElementById('submitBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const modalInfoContainer = document.getElementById('modalInfoContainer');
    const modalInfoBody = document.getElementById('modalInfoBody');
    const closeInfoBtn = document.getElementById('closeInfoBtn');
    const resetBtn = document.getElementById('resetBtn');
    const formEksporRef = document.getElementById('formEksporRef');
    const expRefInput = document.getElementById('expRefInput');
    const expActionInput = document.getElementById('expActionInput');

    let activeSignature = null;

    document.addEventListener('click', (event) => {
        const btn = event.target.closest('.btn-ekspor-ref');
        if (!btn) return;
        const ref = btn.dataset.ref || '';
        if (!ref) return;
        const action = btn.dataset.action || 'preview';
        expRefInput.value = ref;
        expActionInput.value = action;
        formEksporRef.target = action === 'preview' ? '_blank' : '_self';
        formEksporRef.submit();
    });

    function initSignaturePad(container) {
        const canvas = container.querySelector('#ttd');
        const input = container.querySelector('#ttdData');
        const clearBtn = container.querySelector('#clearSignature');
        if (!canvas || !input) return null;

        const ctx = canvas.getContext('2d');
        ctx.strokeStyle = 'black';
        ctx.lineWidth = 3;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        let drawing = false;
        let hasStroke = false;

        function getPos(event) {
            const rect = canvas.getBoundingClientRect();
            return {
                x: (event.clientX - rect.left) * (canvas.width / rect.width),
                y: (event.clientY - rect.top) * (canvas.height / rect.height),
            };
        }

        canvas.addEventListener('pointerdown', (event) => {
            drawing = true;
            hasStroke = true;
            canvas.setPointerCapture(event.pointerId);
            const pos = getPos(event);
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
        });

        canvas.addEventListener('pointermove', (event) => {
            if (!drawing) return;
            const pos = getPos(event);
            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
        });

        const stopDrawing = () => { drawing = false; };
        canvas.addEventListener('pointerup', stopDrawing);
        canvas.addEventListener('pointercancel', stopDrawing);

        clearBtn?.addEventListener('click', () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            input.value = '';
            hasStroke = false;
        });

        return {
            exportToInput() {
                input.value = hasStroke ? canvas.toDataURL('image/png') : '';
            },
            reset() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                input.value = '';
                hasStroke = false;
            },
        };
    }

    function openModalFromTrigger(trigger) {
        const key = trigger.dataset.openModal;
        const mode = trigger.dataset.type || 'form';
        const template = document.getElementById(`tpl-${key}`);
        if (!template) return;

        modalTitle.textContent = template.dataset.title || 'Informasi';
        const fragment = template.content.cloneNode(true);
        activeSignature = null;

        if (mode === 'info') {
            modalForm.hidden = true;
            modalInfoContainer.hidden = false;
            modalInfoBody.replaceChildren(fragment);
        } else {
            modalInfoContainer.hidden = true;
            modalForm.hidden = false;
            modalForm.reset();
            modalForm.action = trigger.dataset.action || template.dataset.action || '';
            modalForm.method = (trigger.dataset.method || template.dataset.method || 'POST').toUpperCase();
            submitBtn.textContent = template.dataset.submitText || 'Kirim';

            resetBtn.hidden = trigger.dataset.hideReset === '1';
            submitBtn.hidden = trigger.dataset.hideSubmit === '1';

            modalBody.replaceChildren(fragment);

            const btnEditRevisi = modalBody.querySelector('#btnEditRevisi');
            const textareaRevisi = modalBody.querySelector('#revisi');
            if (btnEditRevisi && textareaRevisi) {
                btnEditRevisi.addEventListener('click', () => {
                    textareaRevisi.disabled = false;
                    textareaRevisi.removeAttribute('disabled');
                    textareaRevisi.readOnly = false;
                    textareaRevisi.focus();
                    btnEditRevisi.hidden = true;
                    submitBtn.hidden = false;
                });
            }

            const toggleTtdBtn = modalBody.querySelector('#toggleTtdBtn');
            const inlineTtdBox = modalBody.querySelector('#inlineTtdBox');
            if (toggleTtdBtn && inlineTtdBox) {
                toggleTtdBtn.addEventListener('click', () => {
                    inlineTtdBox.hidden = !inlineTtdBox.hidden;
                    if (!inlineTtdBox.hidden && !activeSignature) {
                        activeSignature = initSignaturePad(inlineTtdBox);
                    }
                });
            }
        }

        if (!modal.open) modal.showModal();
    }

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-open-modal]');
        if (!trigger) return;
        openModalFromTrigger(trigger);
    });

    modalForm?.addEventListener('submit', () => {
        if (activeSignature) activeSignature.exportToInput();
    });

    modalForm?.addEventListener('reset', () => {
        if (activeSignature) activeSignature.reset();
    });

    closeModalBtn?.addEventListener('click', () => modal.close());
    cancelBtn?.addEventListener('click', () => modal.close());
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