<?php
$laporan  = $laporan ?? null;
$isEdit   = $laporan !== null;
$sisaFoto = max(0, 5 - count($laporanFoto ?? []));

// Input lama (setelah validasi gagal) diutamakan, lalu data database
$isi = static fn(string $field, ?string $kolom = null): string => (string) old($field, $laporan[$kolom ?? $field] ?? '', false);

$unit        = explode('|', (string) ($laporan['unit_program'] ?? ''), 2);
$prodiLama   = (string) old('unitProgram', trim($unit[1] ?? $unit[0]), false);
$jurusanLama = (string) old('jurusanUnit', isset($unit[1]) ? trim($unit[0]) : '', false);
$gedungAwal  = $isi('gedung', 'gedung');
$lantaiAwal  = $isi('lantai', 'lantai');
$ruanganAwal = $isi('ruanganLab', 'ruangan');
$lokasiList  = $lokasiOptions ?? [];

$renderMasterSelect = static function (
    string $name,
    string $id,
    string $placeholder,
    array $rows,
    string $otherInputName,
    string $otherPlaceholder,
    string $selected = '',
    string $otherValue = '',
    string $icon = 'bi-list-ul'
): void {
    $labels = array_map(static fn($r) => trim((string) ($r['label'] ?? '')), $rows);
    // Nilai yang tidak ada di daftar dianggap isian "Lainnya"
    if ($selected !== '' && $selected !== 'lainnya' && ! in_array($selected, $labels, true)) {
        $otherValue = $selected;
        $selected   = 'lainnya';
    }
    $hasLainnya = false;
    foreach ($rows as $r) {
        if (strcasecmp(trim((string) ($r['label'] ?? '')), 'Lainnya') === 0) {
            $hasLainnya = true;
            break;
        }
    }
?>
    <div class="glass-input-group">
        <i class="bi <?= esc($icon, 'attr') ?>" aria-hidden="true"></i>
        <select name="<?= esc($name, 'attr') ?>" id="<?= esc($id, 'attr') ?>" class="selectDenganLainnya form-select">
            <option value="" <?= $selected === '' ? 'selected' : '' ?> disabled><?= esc($placeholder) ?></option>
            <?php foreach ($rows as $row): ?>
                <?php
                $label = trim((string) ($row['label'] ?? ''));
                if ($label === '') {
                    continue;
                }
                $isLainnya = strcasecmp($label, 'Lainnya') === 0;
                $val       = $isLainnya ? 'lainnya' : $label;
                ?>
                <option value="<?= esc($val, 'attr') ?>" <?= $selected === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
            <?php endforeach; ?>
            <?php if (! $hasLainnya): ?>
                <option value="lainnya" <?= $selected === 'lainnya' ? 'selected' : '' ?>>Lainnya</option>
            <?php endif; ?>
        </select>
    </div>
    <div class="lainnyaContainer mt-2" hidden>
        <div class="glass-input-group">
            <i class="bi bi-pencil-square" aria-hidden="true"></i>
            <input type="text" class="lainnya form-control" name="<?= esc($otherInputName, 'attr') ?>" value="<?= esc($otherValue, 'attr') ?>" aria-label="<?= esc($otherPlaceholder, 'attr') ?>" placeholder="<?= esc($otherPlaceholder, 'attr') ?>">
        </div>
        <button type="button" class="btn-glass-link mt-2" data-choose-from-list>
            <i class="bi bi-arrow-left-short" aria-hidden="true"></i>Pilih dari daftar
        </button>
    </div>
<?php
};
?>

<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    .lapor-header {
        padding-top: clamp(4.75rem, 9vw, 7.5rem);
    }

    .lapor-section {
        scroll-margin-top: 5.5rem;
    }

    /* ===== Dropdown Berkelompok Unit Program Studi (1 Daftar + Cari Cepat) ===== */
    .prodi-select {
        position: relative;
        width: 100%;
    }

    .prodi-select.is-open {
        z-index: 40;
    }

    .prodi-trigger {
        width: 100%;
        min-height: 2.95rem;
        text-align: left;
        padding: .625rem 1rem .625rem 2.75rem;
        background: var(--gt-field);
        color: var(--gt-ink);
        border: 1px solid var(--gt-field-border);
        border-radius: var(--gt-radius-input);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: .5rem;
        cursor: pointer;
        transition: border-color .18s ease, box-shadow .18s ease, background-color .18s ease;
    }

    .prodi-trigger .prodi-icon {
        position: absolute;
        left: .95rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gt-muted);
        pointer-events: none;
        font-size: 1rem;
    }

    .prodi-trigger.is-placeholder {
        color: var(--gt-muted);
    }

    .prodi-trigger:focus-visible,
    .prodi-select.open .prodi-trigger {
        border-color: var(--glass-primary);
        box-shadow: 0 0 0 .2rem var(--gt-primary-ring);
        outline: none;
    }

    .prodi-menu {
        list-style: none;
        margin: 0;
        padding: 0 .4rem .45rem;
        background: var(--gt-pop);
        color: var(--gt-ink);
        border: 1px solid var(--gt-border);
        border-radius: var(--gt-radius-input);
        box-shadow: var(--gt-shadow);
        backdrop-filter: blur(var(--gt-blur-pop));
        -webkit-backdrop-filter: blur(var(--gt-blur-pop));
        display: none;
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        width: 100%;
        max-height: 320px;
        overflow-y: auto;
        z-index: 1050;
    }

    .prodi-select.open>.prodi-menu {
        display: block;
    }

    .prodi-group-label {
        padding: .55rem .7rem .25rem;
        font-size: .74rem;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
        color: var(--gt-accent-text);
        user-select: none;
    }

    .prodi-group-label:not(:first-of-type) {
        margin-top: .25rem;
        border-top: 1px solid var(--gt-border);
        padding-top: .6rem;
    }

    .prodi-option-btn {
        font: inherit;
        font-size: .9rem;
        color: var(--gt-ink);
        background: transparent;
        border: 0;
        border-radius: calc(var(--gt-radius-input) - .35rem);
        width: 100%;
        text-align: left;
        padding: .48rem .75rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
        transition: background-color .14s ease, color .14s ease;
    }

    .prodi-option-btn:hover,
    .prodi-option-btn:focus-visible {
        background: var(--gt-primary-soft);
        color: var(--gt-accent-text);
        outline: none;
    }

    .prodi-option-btn.is-selected {
        background: var(--gt-primary-soft);
        color: var(--gt-accent-text);
        font-weight: 600;
    }

    /* Sinkronisasi state disabled pada dropdown kaca (#lantai) */
    .glass-input-group .glass-dropdown-toggle:disabled {
        opacity: .58;
        cursor: not-allowed;
    }

    /* ===== Lampiran Multi-Foto & Pratinjau ===== */
    .foto-thumb {
        width: 112px;
        height: 92px;
        object-fit: cover;
        border-radius: calc(var(--gt-radius-input) - .15rem);
        border: 1px solid var(--gt-border);
        background: var(--gt-field);
    }

    .foto-item-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: .35rem;
        padding: .4rem;
        border-radius: var(--gt-radius-input);
        background: var(--gt-surface);
        border: 1px solid var(--gt-border);
    }

    .hapus-foto-label {
        font-size: .78rem;
        color: var(--gt-danger-text);
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        cursor: pointer;
    }

    /* ===== Kamera Live (Glass Dialog) ===== */
    .kamera-dialog {
        border: 1px solid var(--gt-border);
        border-radius: var(--gt-radius-card);
        padding: 1.15rem;
        width: min(92vw, 560px);
        background: var(--gt-pop);
        color: var(--gt-ink);
        box-shadow: var(--gt-shadow);
        backdrop-filter: blur(var(--gt-blur-pop));
        -webkit-backdrop-filter: blur(var(--gt-blur-pop));
    }

    .kamera-dialog::backdrop {
        background: rgba(0, 0, 0, .62);
        backdrop-filter: blur(4px);
    }

    .kamera-dialog video {
        display: block;
        width: 100%;
        max-height: 60vh;
        background: #000;
        border-radius: var(--gt-radius-input);
        object-fit: contain;
    }

    /* ===== Pratinjau Tanda Tangan Lama (Mode Edit) ===== */
    .ttd-lama-box {
        display: inline-block;
        padding: .6rem;
        border-radius: var(--gt-radius-input);
        border: 1px solid var(--gt-border);
        background: #fff;
    }

    .ttd-lama-box img {
        display: block;
        max-width: 320px;
        width: 100%;
        height: auto;
    }

    /* ===== Peningkatan UX ===== */
    .gt-step-chip.is-active {
        border-color: var(--glass-primary);
        background: var(--gt-primary-soft);
        color: var(--gt-accent-text);
    }

    .field-error-msg {
        margin-top: .4rem;
        font-size: .82rem;
        color: var(--gt-danger-text);
        display: flex;
        align-items: center;
        gap: .35rem;
    }

    .prodi-trigger.is-invalid {
        border-color: var(--gt-danger-border);
        box-shadow: 0 0 0 .2rem color-mix(in srgb, var(--gt-danger-border) 28%, transparent);
    }

    .glass-signature-wrapper.is-invalid {
        border-color: var(--gt-danger-border);
        box-shadow: 0 0 0 .2rem color-mix(in srgb, var(--gt-danger-border) 28%, transparent);
    }

    .glass-upload-box.is-dragover {
        border-color: var(--glass-primary);
        background: var(--gt-primary-soft);
    }

    .char-counter {
        font-size: .8rem;
        color: var(--gt-muted);
        font-variant-numeric: tabular-nums;
    }

    .char-counter.is-warn {
        color: var(--gt-warn-text);
    }

    .char-counter.is-max {
        color: var(--gt-danger-text);
        font-weight: 600;
    }

    .foto-quota-pill {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .22rem .65rem;
        border-radius: var(--gt-radius-pill);
        font-size: .78rem;
        font-weight: 600;
        background: var(--gt-primary-soft);
        color: var(--gt-accent-text);
        border: 1px solid var(--gt-primary-ring);
    }

    .field-hint {
        font-size: .8rem;
        color: var(--gt-muted);
    }

    .btn-glass-primary .spinner-border {
        width: 1rem;
        height: 1rem;
        border-width: .15em;
    }

    html[data-reduced-motion="true"] .prodi-trigger,
    html[data-reduced-motion="true"] .glass-upload-box {
        transition: none !important;
    }

    /* ===== Peningkatan UX Lanjutan ===== */
    .req-mark {
        color: var(--gt-danger-text);
        font-weight: 700;
        margin-left: .15rem;
    }

    .opt-tag {
        font-size: .78rem;
        font-weight: 500;
        color: var(--gt-muted);
        margin-left: .25rem;
    }

    .gt-step-chip.is-done>span {
        background: var(--gt-success-bg);
        color: var(--gt-success-text);
        border-color: var(--gt-success-border);
    }

    /* Sembunyikan spinner panah pada input type="number" (NIP/NIDN) */
    input#noIdentitas::-webkit-outer-spin-button,
    input#noIdentitas::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input#noIdentitas {
        -moz-appearance: textfield;
        appearance: textfield;
    }

    /* Kotak pencarian di dalam dropdown bertingkat prodi */
    .prodi-search-wrap {
        padding: .45rem .1rem .4rem;
        position: sticky;
        top: 0;
        background: var(--gt-pop);
        z-index: 2;
    }

    .prodi-search-input {
        width: 100%;
        padding: .45rem .75rem;
        font-size: .88rem;
        border-radius: calc(var(--gt-radius-input) - .2rem);
        border: 1px solid var(--gt-field-border);
        background: var(--gt-field);
        color: var(--gt-ink);
    }

    .prodi-search-input:focus {
        outline: none;
        border-color: var(--glass-primary);
        box-shadow: 0 0 0 .16rem var(--gt-primary-ring);
    }

    .foto-thumb {
        cursor: zoom-in;
        transition: transform .16s ease, border-color .16s ease;
    }

    .foto-thumb:hover {
        transform: scale(1.03);
        border-color: var(--glass-primary);
    }

    .foto-preview-large {
        display: block;
        width: 100%;
        max-height: 70vh;
        object-fit: contain;
        border-radius: var(--gt-radius-input);
        background: #000;
    }

    .draft-banner {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .65rem;
        padding: .75rem 1rem;
        border-radius: var(--gt-radius-input);
        background: var(--gt-info-bg);
        border: 1px solid var(--gt-info-border);
        color: var(--gt-info-text);
        font-size: .88rem;
    }

    .prioritas-hint {
        min-height: 1.25rem;
        margin-top: .5rem;
        font-size: .82rem;
        color: var(--gt-muted);
    }

    html[data-reduced-motion="true"] .foto-thumb {
        transition: none !important;
    }

    /* ===== Interaktif: Progress Bar, Kartu Prioritas, Foto Kontrol, Toast, Review ===== */
    .step-progress-track {
        height: 4px;
        border-radius: 999px;
        background: var(--gt-field-border);
        overflow: hidden;
        margin-top: .45rem;
    }

    .step-progress-fill {
        height: 100%;
        width: 0%;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--glass-primary), var(--gt-accent-text));
        transition: width .3s cubic-bezier(.22, 1, .36, 1);
    }

    .priority-card-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .65rem;
    }

    @media (max-width: 480px) {
        .priority-card-grid {
            grid-template-columns: 1fr;
        }
    }

    .priority-card-opt {
        position: relative;
        margin: 0;
    }

    .priority-card-opt .form-check-input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .priority-card-label {
        display: flex;
        align-items: center;
        gap: .6rem;
        width: 100%;
        padding: .68rem .85rem;
        border-radius: var(--gt-radius-input);
        border: 1px solid var(--gt-field-border);
        background: var(--gt-field);
        color: var(--gt-ink);
        font-weight: 600;
        font-size: .9rem;
        cursor: pointer;
        user-select: none;
        transition: transform .14s ease, border-color .18s ease, background-color .18s ease, box-shadow .18s ease;
    }

    .priority-card-label:hover {
        border-color: var(--glass-primary);
    }

    .priority-card-label:active {
        transform: scale(.985);
    }

    .priority-card-opt .form-check-input:focus-visible+.priority-card-label {
        box-shadow: 0 0 0 .2rem var(--gt-primary-ring);
        border-color: var(--glass-primary);
    }

    .priority-card-opt[data-level="rendah"] .form-check-input:checked+.priority-card-label {
        background: var(--gt-success-bg);
        border-color: var(--gt-success-border);
        color: var(--gt-success-text);
    }

    .priority-card-opt[data-level="sedang"] .form-check-input:checked+.priority-card-label {
        background: var(--gt-info-bg);
        border-color: var(--gt-info-border);
        color: var(--gt-info-text);
    }

    .priority-card-opt[data-level="tinggi"] .form-check-input:checked+.priority-card-label {
        background: var(--gt-orange-bg);
        border-color: var(--gt-orange-border);
        color: var(--gt-orange-text);
    }

    .priority-card-opt[data-level="sangat mendesak"] .form-check-input:checked+.priority-card-label {
        background: var(--gt-danger-bg);
        border-color: var(--gt-danger-border);
        color: var(--gt-danger-text);
    }

    .foto-item-card {
        animation: fotoPopIn .22s ease;
    }

    @keyframes fotoPopIn {
        from {
            opacity: 0;
            transform: scale(.92);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .foto-mini-actions {
        display: flex;
        align-items: center;
        gap: .25rem;
    }

    .foto-mini-btn {
        border: 1px solid var(--gt-border);
        background: var(--gt-field);
        color: var(--gt-ink);
        border-radius: .45rem;
        padding: .18rem .4rem;
        font-size: .75rem;
        line-height: 1.1;
        cursor: pointer;
    }

    .foto-mini-btn:hover:not(:disabled) {
        border-color: var(--glass-primary);
        color: var(--gt-accent-text);
    }

    .foto-mini-btn:disabled {
        opacity: .38;
        cursor: not-allowed;
    }

    /* Garis panduan halus pada kanvas TTD */
    .glass-signature-wrapper {
        position: relative;
    }

    .signature-baseline {
        position: absolute;
        left: 7%;
        right: 7%;
        bottom: 24%;
        border-bottom: 1px dashed rgba(20, 32, 51, .28);
        pointer-events: none;
    }

    /* Toast Kaca Ringan */
    .lapor-toast-stack {
        position: fixed;
        right: 1rem;
        bottom: 1rem;
        z-index: 1090;
        display: flex;
        flex-direction: column;
        gap: .5rem;
        pointer-events: none;
        max-width: min(92vw, 340px);
    }

    .lapor-toast {
        pointer-events: auto;
        display: flex;
        align-items: center;
        gap: .55rem;
        padding: .62rem .9rem;
        border-radius: var(--gt-radius-input);
        background: var(--gt-pop);
        color: var(--gt-ink);
        border: 1px solid var(--gt-border);
        box-shadow: var(--gt-shadow);
        backdrop-filter: blur(var(--gt-blur-pop));
        -webkit-backdrop-filter: blur(var(--gt-blur-pop));
        font-size: .85rem;
        animation: toastSlideUp .22s ease;
    }

    @keyframes toastSlideUp {
        from {
            opacity: 0;
            transform: translateY(8px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    html[data-reduced-motion="true"] .step-progress-fill,
    html[data-reduced-motion="true"] .priority-card-label,
    html[data-reduced-motion="true"] .foto-item-card,
    html[data-reduced-motion="true"] .lapor-toast {
        transition: none !important;
        animation: none !important;
    }

    /* ===== Garis Progres Tipis 3px di Tepi Atas Layar ===== */
    .top-hairline-progress {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        z-index: 1080;
        background: transparent;
        pointer-events: none;
        opacity: 0;
        transition: opacity .22s ease;
    }

    .top-hairline-progress.is-visible {
        opacity: 1;
    }

    .top-hairline-progress>span {
        display: block;
        height: 100%;
        width: 0%;
        background: linear-gradient(90deg, var(--glass-primary), var(--gt-accent-text));
        transition: width .3s cubic-bezier(.22, 1, .36, 1);
    }

    html[data-reduced-motion="true"] .top-hairline-progress,
    html[data-reduced-motion="true"] .top-hairline-progress>span {
        transition: none !important;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="container lapor-header pb-2">
    <div class="d-flex align-items-center gap-3 gap-md-4">
        <div class="glass-icon-box" aria-hidden="true">
            <i class="bi bi-megaphone"></i>
        </div>
        <div>
            <h1 class="fw-bold mb-1 display-5">
                <?= $isEdit ? 'Edit Laporan <span class="gt-accent">Aduan</span>' : 'Laporan <span class="gt-accent">Aduan</span>' ?>
            </h1>
            <p class="fw-medium gt-muted mb-0" style="max-width: 650px;">
                <?= $isEdit
                    ? 'Perbarui data laporan sarana dan prasarana Anda, lalu simpan perubahan.'
                    : 'Sampaikan kritik, saran, dan keluhan fasilitas kampus Anda untuk ditampung, ditindaklanjuti, dan dikonfirmasi hingga tuntas.' ?>
            </p>
        </div>
    </div>

    <nav class="gt-step-nav" aria-label="Navigasi langkah laporan">
        <a href="#step-1" class="gt-step-chip"><span>1</span> Identitas</a>
        <a href="#step-2" class="gt-step-chip"><span>2</span> Lokasi &amp; Keluhan</a>
        <a href="#step-3" class="gt-step-chip"><span>3</span> Dampak &amp; Foto</a>
        <a href="#step-4" class="gt-step-chip"><span>4</span> Tanda Tangan</a>
    </nav>
</header>

<?php if (! $isEdit): ?>
    <div id="draftBannerWrap" class="container pt-3" hidden>
        <div class="draft-banner" role="status">
            <span><i class="bi bi-cloud-check me-2" aria-hidden="true"></i>Draf isian sebelumnya dipulihkan otomatis.</span>
            <button type="button" id="btnBuangDraf" class="btn btn-sm btn-glass-clear">Buang draf</button>
        </div>
    </div>
<?php endif ?>

<?php if (session()->getFlashdata('pesan')): ?>
    <div class="container pt-3">
        <div class="alert alert-success alert-dismissible fade show glass-alert mb-0" role="alert">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i><?= esc(session()->getFlashdata('pesan')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    </div>
<?php endif ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="container pt-3">
        <div class="alert alert-danger alert-dismissible fade show glass-alert mb-0" role="alert">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-octagon-fill mt-1" aria-hidden="true"></i>
                <div>
                    <div><?= esc(session()->getFlashdata('error')) ?></div>
                    <?php foreach (session()->getFlashdata('errors') ?? [] as $galat): ?>
                        <div class="small mt-1"><?= esc($galat) ?></div>
                    <?php endforeach ?>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    </div>
<?php endif ?>

<form id="formLapor" action="<?= base_url($isEdit ? 'user/lapor/update/' . $laporan['id'] : 'user/lapor/simpan') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <!-- 1. Identitas Pelapor -->
    <section id="step-1" class="container py-3 py-md-4 lapor-section" aria-labelledby="identitas-title">
        <div class="glass-form-card">
            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="step-badge">1</span>
                <h2 id="identitas-title" class="step-title mb-0">Identitas Pelapor</h2>
            </div>

            <div class="row g-3 g-md-4">
                <div class="col-md-6">
                    <label for="namaPelapor" class="form-label fw-semibold">Nama Pelapor<span class="req-mark" aria-hidden="true">*</span></label>
                    <div class="glass-input-group">
                        <i class="bi bi-person-fill" aria-hidden="true"></i>
                        <input type="text" class="form-control" name="namaPelapor" id="namaPelapor" value="<?= esc($isi('namaPelapor', 'nama_pelapor'), 'attr') ?>" required placeholder="Masukkan nama Anda">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="unitProgramTrigger" class="form-label fw-semibold">Unit Program Studi<span class="req-mark" aria-hidden="true">*</span></label>
                    <div class="prodi-select" id="unitProgramSelect">
                        <button type="button" id="unitProgramTrigger" class="prodi-trigger <?= $prodiLama === '' ? 'is-placeholder' : '' ?>" aria-expanded="false" aria-controls="unitProgramMenu">
                            <i class="bi bi-mortarboard prodi-icon" aria-hidden="true"></i>
                            <span id="unitProgramLabel" class="text-truncate"><?= esc($prodiLama ?: 'Pilih program studi') ?></span>
                            <i class="bi bi-chevron-down flex-shrink-0" aria-hidden="true"></i>
                        </button>
                        <ul class="prodi-menu" id="unitProgramMenu"></ul>
                        <input type="hidden" name="unitProgram" id="unitProgram" value="<?= esc($prodiLama, 'attr') ?>" required>
                        <input type="hidden" name="jurusanUnit" id="jurusanUnit" value="<?= esc($jurusanLama, 'attr') ?>">
                    </div>
                    <div id="unitProgramError" class="field-error-msg" role="alert" hidden>
                        <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                        <span>Pilih program studi terlebih dahulu.</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="noIdentitas" class="form-label fw-semibold">NIP/NIDN<span class="req-mark" aria-hidden="true">*</span></label>
                    <div class="glass-input-group">
                        <i class="bi bi-person-vcard" aria-hidden="true"></i>
                        <input type="number" class="form-control" name="noIdentitas" id="noIdentitas" value="<?= esc($isi('noIdentitas', 'no_identitas'), 'attr') ?>" required placeholder="Masukkan NIP/NIDN">
                    </div>
                </div>

                <fieldset class="col-md-6">
                    <label for="jabatan" class="form-label fw-semibold">Jabatan Pelapor</label>
                    <?php $renderMasterSelect('jabatan', 'jabatan', 'Jabatan', $jabatanOptions ?? [], 'jabatanLainnya', 'Masukkan jabatan lainnya', $isi('jabatan', 'jabatan'), (string) old('jabatanLainnya', '', false), 'bi-briefcase'); ?>
                </fieldset>

                <div class="col-md-6">
                    <label for="telEmail" class="form-label fw-semibold">No. HP/Email<span class="req-mark" aria-hidden="true">*</span></label>
                    <div class="glass-input-group">
                        <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                        <input type="text" class="form-control" name="telEmail" id="telEmail" value="<?= esc($isi('telEmail', 'kontak'), 'attr') ?>" required placeholder="Masukkan nomor HP atau email">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Informasi Lokasi & Keluhan -->
    <section id="step-2" class="container py-3 py-md-4 lapor-section" aria-labelledby="keluhan-title">
        <div class="glass-form-card">
            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="step-badge">2</span>
                <h2 id="keluhan-title" class="step-title mb-0">Informasi Lokasi, Jenis Keluhan dan Uraian Keluhan</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="gedungTrigger" class="form-label fw-semibold">Gedung<span class="req-mark" aria-hidden="true">*</span></label>
                            <select name="gedung" id="gedung" class="d-none" required>
                                <option value="" <?= $gedungAwal === '' ? 'selected' : '' ?> disabled>Pilih gedung / lokasi</option>
                                <?php foreach ($lokasiList as $lok): ?>
                                    <?php
                                    $namaLok  = trim((string) ($lok['nama_lokasi'] ?? ''));
                                    $jmlLtRaw = trim((string) ($lok['jumlah_lantai'] ?? ''));
                                    if ($namaLok === '') {
                                        continue;
                                    }
                                    ?>
                                    <option
                                        value="<?= esc($namaLok, 'attr') ?>"
                                        data-lantai="<?= esc($jmlLtRaw, 'attr') ?>"
                                        data-tipe="<?= esc((string) ($lok['tipe_lokasi'] ?? ''), 'attr') ?>"
                                        <?= $gedungAwal === $namaLok ? 'selected' : '' ?>>
                                        <?= esc($namaLok) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="prodi-select" id="gedungSearchSelect">
                                <button type="button" id="gedungTrigger" class="prodi-trigger <?= $gedungAwal === '' ? 'is-placeholder' : '' ?>" aria-expanded="false" aria-controls="gedungMenu">
                                    <i class="bi bi-building prodi-icon" aria-hidden="true"></i>
                                    <span id="gedungLabel" class="text-truncate"><?= esc($gedungAwal ?: 'Pilih gedung / lokasi') ?></span>
                                    <i class="bi bi-chevron-down flex-shrink-0" aria-hidden="true"></i>
                                </button>
                                <ul class="prodi-menu" id="gedungMenu"></ul>
                            </div>
                            <div id="gedungError" class="field-error-msg" role="alert" hidden>
                                <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                                <span>Pilih gedung terlebih dahulu.</span>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="lantai" class="form-label fw-semibold">Lantai<span class="req-mark" aria-hidden="true">*</span></label>
                            <div class="glass-input-group">
                                <i class="bi bi-layers" aria-hidden="true"></i>
                                <select
                                    name="lantai"
                                    id="lantai"
                                    class="form-select"
                                    data-initial="<?= esc($lantaiAwal, 'attr') ?>"
                                    required
                                    <?= $gedungAwal === '' ? 'disabled' : '' ?>>
                                    <option value="" selected disabled>Pilih gedung terlebih dahulu</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="ruanganLab" class="form-label fw-semibold">Ruangan/Laboratorium<span class="req-mark" aria-hidden="true">*</span></label>
                            <div class="glass-input-group">
                                <i class="bi bi-door-open" aria-hidden="true"></i>
                                <input
                                    type="text"
                                    name="ruanganLab"
                                    id="ruanganLab"
                                    value="<?= esc($ruanganAwal, 'attr') ?>"
                                    required
                                    class="form-control"
                                    placeholder="<?= $gedungAwal === '' ? 'Pilih gedung terlebih dahulu' : 'Contoh: R.204 / Lab Jaringan' ?>"
                                    <?= $gedungAwal === '' ? 'disabled' : '' ?>>
                            </div>
                            <div id="lokasiHint" class="field-hint mt-1" <?= $gedungAwal !== '' ? ' hidden' : '' ?>>
                                <i class="bi bi-info-circle me-1" aria-hidden="true"></i>Pilih gedung terlebih dahulu agar lantai dan ruangan dapat diisi.
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <label for="objekFasil" class="form-label fw-semibold mb-0">Jenis Keluhan</label>
                                <span id="objekTipeBadge" class="field-hint"></span>
                            </div>
                            <div class="mt-1">
                                <?php $renderMasterSelect('objekFasil', 'objekFasil', 'Pilih jenis keluhan', $jenisOptions ?? [], 'objekFasilLainnya', 'Masukkan jenis keluhan lainnya', $isi('objekFasil', 'objek'), (string) old('objekFasilLainnya', '', false), 'bi-tools'); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 d-flex flex-column justify-content-between">
                    <div class="mb-3">
                        <label for="keluhan" class="form-label fw-semibold">Uraian Keluhan<span class="req-mark" aria-hidden="true">*</span></label>
                        <div class="glass-textarea-group">
                            <i class="bi bi-chat-left-text" aria-hidden="true"></i>
                            <textarea class="form-control" id="keluhan" name="keluhan" rows="5" maxlength="2000" placeholder="Jelaskan kondisi atau permasalahan yang ditemukan..." required><?= esc($isi('keluhan')) ?></textarea>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <span class="field-hint">Ceritakan detail kondisi agar petugas lebih cepat menangani.</span>
                            <span id="keluhanCounter" class="char-counter" aria-live="polite">0 / 2000</span>
                        </div>
                    </div>

                    <div>
                        <label for="tanggaldi" class="form-label fw-semibold">Tanggal Ditemukan<span class="opt-tag">(Opsional)</span></label>
                        <div class="glass-input-group">
                            <i class="bi bi-calendar-event" aria-hidden="true"></i>
                            <input type="date" name="tanggaldi" id="tanggaldi" max="<?= date('Y-m-d') ?>" value="<?= esc($isi('tanggaldi', 'tanggal_ditemukan'), 'attr') ?>" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Dampak & Dokumentasi -->
    <section id="step-3" class="container py-3 py-md-4 lapor-section" aria-labelledby="dampak-title">
        <div class="glass-form-card">
            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="step-badge">3</span>
                <h2 id="dampak-title" class="step-title mb-0">Dampak yang Ditimbulkan &amp; Dokumentasi</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <label for="dampak" class="form-label fw-semibold">Dampak dari Keluhan</label>
                    <?php $renderMasterSelect('dampak', 'dampak', 'Pilih dampak keluhan', $dampakOptions ?? [], 'DampaknyaLainnya', 'Masukkan dampak lainnya', $isi('dampak', 'dampak'), (string) old('DampaknyaLainnya', '', false), 'bi-exclamation-triangle-fill'); ?>

                    <fieldset class="mt-4">
                        <legend class="fs-6 fw-semibold mb-3">Tingkat Prioritas<span class="req-mark" aria-hidden="true">*</span></legend>
                        <div class="priority-card-grid" role="radiogroup" aria-label="Tingkat Prioritas">
                            <div class="priority-card-opt" data-level="rendah">
                                <input class="form-check-input" type="radio" id="prioritasRendah" name="prioritas" value="rendah" <?= $isi('prioritas') === 'rendah' ? 'checked' : '' ?> required>
                                <label class="priority-card-label" for="prioritasRendah">
                                    <i class="bi bi-check-circle" aria-hidden="true"></i><span>Rendah</span>
                                </label>
                            </div>
                            <div class="priority-card-opt" data-level="sedang">
                                <input class="form-check-input" type="radio" id="prioritasSedang" name="prioritas" value="sedang" <?= $isi('prioritas') === 'sedang' ? 'checked' : '' ?>>
                                <label class="priority-card-label" for="prioritasSedang">
                                    <i class="bi bi-info-circle" aria-hidden="true"></i><span>Sedang</span>
                                </label>
                            </div>
                            <div class="priority-card-opt" data-level="tinggi">
                                <input class="form-check-input" type="radio" id="prioritasTinggi" name="prioritas" value="tinggi" <?= $isi('prioritas') === 'tinggi' ? 'checked' : '' ?>>
                                <label class="priority-card-label" for="prioritasTinggi">
                                    <i class="bi bi-exclamation-triangle" aria-hidden="true"></i><span>Tinggi</span>
                                </label>
                            </div>
                            <div class="priority-card-opt" data-level="sangat mendesak">
                                <input class="form-check-input" type="radio" id="prioritasSangatMendesak" name="prioritas" value="sangat mendesak" <?= $isi('prioritas') === 'sangat mendesak' ? 'checked' : '' ?>>
                                <label class="priority-card-label" for="prioritasSangatMendesak">
                                    <i class="bi bi-lightning-charge-fill" aria-hidden="true"></i><span>Sangat Mendesak</span>
                                </label>
                            </div>
                        </div>
                        <p id="prioritasHint" class="prioritas-hint mb-0" aria-live="polite">Pilih tingkat prioritas sesuai urgensi penanganan.</p>
                    </fieldset>
                </div>

                <!-- Lampiran foto: kamera live atau file (maks. 5) -->
                <div class="col-md-6">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <label class="form-label fw-semibold mb-0">Lampiran Foto (Opsional)</label>
                        <span id="fotoQuota" class="foto-quota-pill" aria-live="polite">Sisa <?= (int) $sisaFoto ?> dari 5 slot</span>
                    </div>

                    <?php if ($isEdit && ! empty($laporanFoto)): ?>
                        <p class="small gt-muted mb-2">Centang foto yang mau dihapus, lalu tekan Simpan Perubahan.</p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <?php foreach ($laporanFoto as $foto): ?>
                                <div class="foto-item-card">
                                    <img src="<?= base_url($foto['file_path']) ?>" class="foto-thumb" data-zoom-src="<?= esc(base_url($foto['file_path']), 'attr') ?>" data-zoom-title="Foto laporan tersimpan" alt="Foto lama">
                                    <label class="hapus-foto-label">
                                        <input type="checkbox" class="form-check-input mt-0 hapus-foto" name="hapusFoto[]" value="<?= esc($foto['id'], 'attr') ?>">
                                        <span>Hapus</span>
                                    </label>
                                </div>
                            <?php endforeach ?>
                        </div>
                    <?php endif ?>

                    <div class="glass-upload-box p-4 text-center">
                        <i class="bi bi-camera fs-1 gt-accent" aria-hidden="true"></i>
                        <p class="small gt-muted mt-2 mb-3">Ambil foto dengan kamera, pilih file, atau tarik &amp; lepas gambar ke area ini</p>

                        <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                            <button type="button" id="btnKamera" class="btn btn-sm btn-glass-primary">
                                <i class="bi bi-camera-fill me-1" aria-hidden="true"></i>Ambil dengan Kamera
                            </button>
                            <button type="button" id="btnPilihFile" class="btn btn-sm btn-glass-secondary">
                                <i class="bi bi-image me-1" aria-hidden="true"></i>Pilih dari File
                            </button>
                        </div>

                        <!-- yang dikirim ke server -->
                        <input type="file" name="foto[]" id="foto" multiple class="d-none">
                        <!-- hanya untuk memilih -->
                        <input type="file" id="fotoPilih" accept="image/*" multiple class="d-none">
                        <input type="file" id="fotoKamera" accept="image/*" capture="environment" class="d-none">

                        <div id="fotoDaftar" class="d-flex flex-wrap justify-content-center gap-2 mt-3"></div>
                        <div id="fotoError" class="small mt-2" style="color: var(--gt-danger-text);" role="alert" hidden></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Tanda Tangan Pelapor -->
    <section id="step-4" class="container py-3 py-md-4 lapor-section" aria-labelledby="signature-title">
        <div class="glass-form-card">
            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="step-badge">4</span>
                <h2 id="signature-title" class="step-title mb-0">
                    <?= $isEdit ? 'Tanda Tangan Baru (kosongkan jika tidak diganti)' : 'Tanda Tangan Pelapor' ?>
                </h2>
            </div>

            <?php if ($isEdit && ! empty($laporan['tanda_tangan'])): ?>
                <div class="mb-4">
                    <p class="form-label fw-semibold mb-2">Tanda Tangan Saat Ini</p>
                    <div class="ttd-lama-box">
                        <img src="<?= base_url('uploads/tanda_tangan/pelapor/' . $laporan['tanda_tangan']) ?>" alt="Tanda tangan pelapor">
                    </div>
                </div>
            <?php endif ?>

            <div class="glass-signature-wrapper mb-3">
                <canvas id="ttd" width="600" height="220" aria-label="Area tanda tangan"></canvas>
                <div class="signature-baseline" aria-hidden="true"></div>
            </div>

            <input type="hidden" name="ttdData" id="ttdData">
            <div id="ttdError" class="field-error-msg mb-2" role="alert" hidden>
                <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                <span>Tanda tangan wajib diisi sebelum mengirim laporan.</span>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="small gt-muted">
                    <i class="bi bi-info-circle me-1" aria-hidden="true"></i>Goreskan tanda tangan di kotak putih
                </span>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" id="undoSignature" class="btn btn-sm btn-glass-secondary" disabled>
                        <i class="bi bi-arrow-90deg-left me-1" aria-hidden="true"></i>Urungkan
                    </button>
                    <button type="button" id="clearSignature" class="btn btn-sm btn-glass-clear">
                        <i class="bi bi-eraser me-1" aria-hidden="true"></i>Hapus tanda tangan
                    </button>
                </div>
            </div>
        </div>
    </section>

    <div class="container pt-2 pb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('/') ?>" class="btn btn-glass-secondary">
                    <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Kembali
                </a>
                <button type="button" id="btnResetTrigger" class="btn btn-glass-danger">
                    <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>Reset Form
                </button>
            </div>

            <button type="submit" id="btnSubmitLapor" class="btn btn-glass-primary ms-auto">
                <i class="bi <?= $isEdit ? 'bi-check2-circle' : 'bi-send-fill' ?> me-2" aria-hidden="true"></i><span><?= $isEdit ? 'Simpan Perubahan' : 'Kirim Laporan' ?></span>
            </button>
        </div>
    </div>
</form>

<!-- Jendela kamera live -->
<dialog id="dialogKamera" class="kamera-dialog">
    <video id="kameraVideo" autoplay playsinline muted></video>
    <canvas id="kameraCanvas" hidden></canvas>
    <div class="d-flex flex-wrap justify-content-between gap-2 mt-3">
        <button type="button" id="btnBatalKamera" class="btn btn-glass-secondary">Batal</button>
        <button type="button" id="btnGantiKamera" class="btn btn-glass-secondary" hidden>
            <i class="bi bi-arrow-repeat me-1" aria-hidden="true"></i>Ganti Kamera
        </button>
        <button type="button" id="btnJepret" class="btn btn-glass-primary">
            <i class="bi bi-camera-fill me-1" aria-hidden="true"></i>Ambil Foto
        </button>
    </div>
</dialog>

<!-- Pratinjau foto ukuran besar -->
<dialog id="dialogFotoPreview" class="kamera-dialog" aria-labelledby="fotoPreviewTitle">
    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
        <strong id="fotoPreviewTitle" class="small text-truncate">Pratinjau Foto</strong>
        <button type="button" id="btnTutupPreview" class="btn btn-sm btn-glass-clear" aria-label="Tutup pratinjau">Tutup</button>
    </div>
    <img id="fotoPreviewLargeImg" class="foto-preview-large" alt="Pratinjau foto ukuran besar">
</dialog>

<!-- Konfirmasi Reset Form (tema kaca) -->
<dialog id="dialogResetConfirm" class="kamera-dialog" aria-labelledby="resetConfirmTitle">
    <h3 id="resetConfirmTitle" class="h6 fw-bold mb-2">Reset formulir?</h3>
    <p class="small gt-muted mb-3">Semua isian teks, foto baru yang dipilih, dan tanda tangan akan dikosongkan.</p>
    <div class="d-flex justify-content-end gap-2">
        <button type="button" id="btnBatalReset" class="btn btn-sm btn-glass-secondary">Batal</button>
        <button type="button" id="btnKonfirmasiReset" class="btn btn-sm btn-glass-danger">Ya, Reset</button>
    </div>
</dialog>

<!-- Garis Progres Tipis 3px di Tepi Atas Layar -->
<div id="topHairlineProgress" class="top-hairline-progress" aria-hidden="true">
    <span id="topHairlineFill"></span>
</div>

<div id="laporToastStack" class="lapor-toast-stack" aria-live="polite" aria-atomic="true"></div>
<script>
    window.__DEBUG_JENIS__ = JENIS_BY_TIPE;
</script>
<script>
    (() => {
        const formLapor = document.getElementById('formLapor');
        if (!formLapor) return;

        // Pastikan dropdown kaca global dari main.php aktif (termasuk setelah navigasi PJAX)
        window.GlassTheme?.initDropdowns?.(formLapor);

        const wajibTtd = <?= $isEdit ? 'false' : 'true' ?>;
        const initialProdi = <?= json_encode($prodiLama, JSON_UNESCAPED_UNICODE); ?>;
        const initialJurusan = <?= json_encode($jurusanLama, JSON_UNESCAPED_UNICODE); ?>;
        const JENIS_BY_TIPE = <?= json_encode($jenisByTipeLokasi ?? [], JSON_UNESCAPED_UNICODE); ?>;
        const objekInitialValue = <?= json_encode((string) old('objekFasil', $laporan['objek'] ?? '', false), JSON_UNESCAPED_UNICODE); ?>;
        const objekInitialLainnya = <?= json_encode((string) old('objekFasilLainnya', '', false), JSON_UNESCAPED_UNICODE); ?>;
        const cleanups = [];

        // ===== Referensi Umum =====
        const stepChips = Array.from(document.querySelectorAll('.gt-step-chip'));
        const keluhanEl = document.getElementById('keluhan');
        const keluhanCounterEl = document.getElementById('keluhanCounter');
        const objekSelect = document.getElementById('objekFasil');
        const objekTipeBadge = document.getElementById('objekTipeBadge');
        let objekHydrated = false;

        const updateKeluhanCounter = () => {
            if (!keluhanEl || !keluhanCounterEl) return;
            const max = Number(keluhanEl.getAttribute('maxlength') || 2000);
            const len = keluhanEl.value.length;
            keluhanCounterEl.textContent = `${len} / ${max}`;
            keluhanCounterEl.classList.toggle('is-warn', len >= max * 0.85 && len < max);
            keluhanCounterEl.classList.toggle('is-max', len >= max);
        };
        keluhanEl?.addEventListener('input', updateKeluhanCounter);

        // ===== Tanda Tangan =====
        const canvas = document.getElementById('ttd');
        const sigWrap = canvas.closest('.glass-signature-wrapper');
        const ttdError = document.getElementById('ttdError');
        const btnSubmit = document.getElementById('btnSubmitLapor');
        const submitLabelDefault = btnSubmit ? btnSubmit.innerHTML : '';
        const ctx = canvas.getContext('2d');
        const ttdDataInput = document.getElementById('ttdData');
        const clearSignatureButton = document.getElementById('clearSignature');
        const prodiError = document.getElementById('unitProgramError');
        const lokasiHint = document.getElementById('lokasiHint');
        let lagiGambar = false;
        let adaTtd = false;
        let isSubmitting = false;

        const prefersReducedMotion = () => document.documentElement.getAttribute('data-reduced-motion') === 'true';
        const scrollToEl = (el) => {
            if (!el) return;
            el.scrollIntoView({
                behavior: prefersReducedMotion() ? 'auto' : 'smooth',
                block: 'center'
            });
        };

        const toastStack = document.getElementById('laporToastStack');
        const showToast = (msg, icon = 'bi-check-circle') => {
            if (!toastStack || !msg) return;
            const el = document.createElement('div');
            el.className = 'lapor-toast';
            const i = document.createElement('i');
            i.className = 'bi ' + icon + ' gt-accent';
            i.setAttribute('aria-hidden', 'true');
            const span = document.createElement('span');
            span.textContent = msg;
            el.append(i, span);
            toastStack.appendChild(el);
            setTimeout(() => el.remove(), 2600);
        };

        ctx.strokeStyle = '#142033';
        ctx.lineWidth = 2.8;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        function posisiCanvas(event) {
            const bounds = canvas.getBoundingClientRect();
            return {
                x: (event.clientX - bounds.left) * (canvas.width / bounds.width),
                y: (event.clientY - bounds.top) * (canvas.height / bounds.height)
            };
        }

        const undoSigBtn = document.getElementById('undoSignature');
        let sigHistory = [];

        function syncUndoBtn() {
            if (undoSigBtn) undoSigBtn.disabled = sigHistory.length === 0;
        }

        function clearSignature() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ttdDataInput.value = '';
            adaTtd = false;
            sigHistory = [];
            syncUndoBtn();
            if (ttdError) ttdError.hidden = true;
            sigWrap?.classList.remove('is-invalid');
        }

        undoSigBtn?.addEventListener('click', () => {
            if (sigHistory.length === 0) return;
            const prev = sigHistory.pop();
            ctx.putImageData(prev, 0, 0);
            adaTtd = sigHistory.length > 0;
            syncUndoBtn();
            updateStepCompletion?.();
            showToast('Goresan terakhir diurungkan.', 'bi-arrow-90deg-left');
        });

        canvas.addEventListener('pointerdown', (event) => {
            sigHistory.push(ctx.getImageData(0, 0, canvas.width, canvas.height));
            if (sigHistory.length > 25) sigHistory.shift();
            syncUndoBtn();
            lagiGambar = true;
            adaTtd = true;
            if (ttdError) ttdError.hidden = true;
            sigWrap?.classList.remove('is-invalid');
            canvas.setPointerCapture(event.pointerId);
            const pos = posisiCanvas(event);
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
        });

        canvas.addEventListener('pointermove', (event) => {
            if (!lagiGambar) return;
            const pos = posisiCanvas(event);
            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
        });

        const stopDrawing = () => {
            lagiGambar = false;
        };
        canvas.addEventListener('pointerup', stopDrawing);
        canvas.addEventListener('pointercancel', stopDrawing);
        clearSignatureButton.addEventListener('click', clearSignature);

        formLapor.addEventListener('submit', (event) => {
            if (isSubmitting) {
                event.preventDefault();
                return;
            }

            const prodiVal = document.getElementById('unitProgram')?.value?.trim() || '';
            const prodiTrig = document.getElementById('unitProgramTrigger');
            if (!prodiVal) {
                event.preventDefault();
                if (prodiError) prodiError.hidden = false;
                prodiTrig?.classList.add('is-invalid');
                scrollToEl(prodiTrig);
                prodiTrig?.focus();
                return;
            } else {
                if (prodiError) prodiError.hidden = true;
                prodiTrig?.classList.remove('is-invalid');
            }

            const gedungVal = document.getElementById('gedung')?.value?.trim() || '';
            const gedungTrig = document.getElementById('gedungTrigger');
            const gedungErr = document.getElementById('gedungError');
            if (!gedungVal) {
                event.preventDefault();
                if (gedungErr) gedungErr.hidden = false;
                gedungTrig?.classList.add('is-invalid');
                scrollToEl(gedungTrig);
                gedungTrig?.focus();
                return;
            } else {
                if (gedungErr) gedungErr.hidden = true;
                gedungTrig?.classList.remove('is-invalid');
            }

            if (wajibTtd && !adaTtd) {
                event.preventDefault();
                if (ttdError) ttdError.hidden = false;
                sigWrap?.classList.add('is-invalid');
                scrollToEl(sigWrap);
                return;
            }

            ttdDataInput.value = adaTtd ? canvas.toDataURL('image/png') : '';
            isSubmitting = true;
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.innerHTML = '<span class="spinner-border me-2" role="status" aria-hidden="true"></span><span><?= $isEdit ? 'Menyimpan...' : 'Mengirim...' ?></span>';
            }
        });

        // Pulihkan tombol jika validasi HTML5 gagal di browser
        formLapor.addEventListener('invalid', (event) => {
            isSubmitting = false;
            if (btnSubmit) {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = submitLabelDefault;
            }
            const firstInvalid = formLapor.querySelector(':invalid');
            if (event.target === firstInvalid) {
                scrollToEl(firstInvalid.closest('.glass-input-group, .glass-textarea-group, .glass-radio') || firstInvalid);
            }
        }, true);

        // ===== Gedung -> Lantai, Ruangan & Jenis Keluhan Cascading =====
        const gedungSelect = document.getElementById('gedung');
        const lantaiSelect = document.getElementById('lantai');
        const ruanganInput = document.getElementById('ruanganLab');

        function syncGlassDisabled(selectEl) {
            const toggleBtn = selectEl?.closest('.glass-input-group')?.querySelector('.glass-dropdown-toggle');
            if (toggleBtn) {
                toggleBtn.disabled = !!selectEl.disabled;
            }
        }

        function syncJenisByGedung(selectedOpt, preserveValue = '') {
            if (!objekSelect) return;

            const hasGedung = !!(selectedOpt && selectedOpt.value);
            const tipeLokasi = hasGedung ? String(selectedOpt.dataset.tipe || '').trim() : '';
            const container = objekSelect.closest('.col-12') || formLapor;
            const lainnyaWrap = container.querySelector('.lainnyaContainer');
            const lainnyaInput = lainnyaWrap?.querySelector('input.lainnya');
            const chooseBtn = lainnyaWrap?.querySelector('[data-choose-from-list]');

            if (objekTipeBadge) {
                objekTipeBadge.textContent = tipeLokasi ? `Tipe: ${tipeLokasi}` : '';
            }

            if (!hasGedung) {
                objekSelect.innerHTML = '<option value="" selected disabled>Pilih gedung terlebih dahulu</option>';
                objekSelect.disabled = true;
                if (lainnyaInput) lainnyaInput.disabled = true;
                if (chooseBtn) chooseBtn.disabled = true;
                if (lainnyaWrap) lainnyaWrap.hidden = true;
                syncGlassDisabled(objekSelect);
                window.GlassTheme?.syncDropdown?.(objekSelect);
                return;
            }

            const norm = (s) => String(s ?? '').trim().toLowerCase().replace(/\s+/g, ' ');
            const targetKey = norm(tipeLokasi);

            let rows = [];
            if (JENIS_BY_TIPE && typeof JENIS_BY_TIPE === 'object') {
                const matchedKey = Object.keys(JENIS_BY_TIPE).find((k) => norm(k) === targetKey);
                if (matchedKey && Array.isArray(JENIS_BY_TIPE[matchedKey])) {
                    rows = JENIS_BY_TIPE[matchedKey];
                }
            }

            const activeRows = rows.filter((r) => Number(r.is_aktif ?? 1) === 1);
            const labels = activeRows.map((r) => String(r.label ?? '').trim()).filter(Boolean);
            const hasLainnyaRow = activeRows.some((r) => norm(r.label) === 'lainnya');

            let targetVal = preserveValue;
            let targetLainnya = lainnyaInput ? lainnyaInput.value : '';

            if (targetVal && targetVal !== 'lainnya' && !labels.includes(targetVal)) {
                targetLainnya = targetVal;
                targetVal = 'lainnya';
            }

            objekSelect.innerHTML = '';
            const ph = document.createElement('option');
            ph.value = '';
            ph.disabled = true;
            ph.textContent = activeRows.length ?
                `Pilih jenis keluhan (${tipeLokasi})` :
                `Belum ada jenis keluhan untuk (${tipeLokasi})`;
            objekSelect.appendChild(ph);

            activeRows.forEach((row) => {
                const label = String(row.label ?? '').trim();
                if (!label) return;
                const isLainnya = norm(label) === 'lainnya';
                const opt = document.createElement('option');
                opt.value = isLainnya ? 'lainnya' : label;
                opt.textContent = label;
                if (targetVal && opt.value === targetVal) opt.selected = true;
                objekSelect.appendChild(opt);
            });

            if (!hasLainnyaRow) {
                const optLain = document.createElement('option');
                optLain.value = 'lainnya';
                optLain.textContent = 'Lainnya';
                if (targetVal === 'lainnya') optLain.selected = true;
                objekSelect.appendChild(optLain);
            }

            if (!targetVal) ph.selected = true;

            objekSelect.disabled = false;
            if (lainnyaInput) {
                lainnyaInput.disabled = false;
                if (targetLainnya) lainnyaInput.value = targetLainnya;
            }
            if (chooseBtn) chooseBtn.disabled = false;
            if (lainnyaWrap) lainnyaWrap.hidden = targetVal !== 'lainnya';

            syncGlassDisabled(objekSelect);
            objekSelect.dispatchEvent(new Event('change', {
                bubbles: true
            }));
            window.GlassTheme?.syncDropdown?.(objekSelect);
        }


        const gedungWrapper = document.getElementById('gedungSearchSelect');
        const gedungMenu = document.getElementById('gedungMenu');
        const gedungTrigger = document.getElementById('gedungTrigger');
        const gedungLabelEl = document.getElementById('gedungLabel');
        const gedungErrorEl = document.getElementById('gedungError');

        const syncGedungTriggerLabel = () => {
            if (!gedungSelect || !gedungLabelEl || !gedungTrigger) return;
            const val = gedungSelect.value;
            gedungLabelEl.textContent = val || 'Pilih gedung / lokasi';
            gedungTrigger.classList.toggle('is-placeholder', !val);
            if (val) {
                gedungTrigger.classList.remove('is-invalid');
                if (gedungErrorEl) gedungErrorEl.hidden = true;
            }
            gedungMenu?.querySelectorAll('.prodi-option-btn').forEach((btn) => {
                const match = btn.dataset.gedung === val;
                btn.classList.toggle('is-selected', match);
                let check = btn.querySelector('.prodi-check-icon');
                if (match && !check) {
                    check = document.createElement('i');
                    check.className = 'bi bi-check2 prodi-check-icon';
                    check.setAttribute('aria-hidden', 'true');
                    btn.appendChild(check);
                } else if (!match && check) {
                    check.remove();
                }
            });
        };

        function populateLantai(selectedOpt, preferredValue = '', shouldAutoFocus = false) {
            if (!gedungSelect || !lantaiSelect || !ruanganInput) return;

            if (!selectedOpt || !selectedOpt.value) {
                lantaiSelect.innerHTML = '<option value="" selected disabled>Pilih gedung terlebih dahulu</option>';
                lantaiSelect.disabled = true;
                ruanganInput.disabled = true;
                ruanganInput.placeholder = 'Pilih gedung terlebih dahulu';
                if (lokasiHint) lokasiHint.hidden = false;
                syncGlassDisabled(lantaiSelect);
                window.GlassTheme?.syncDropdown?.(lantaiSelect);
                return;
            }

            const rawLantai = String(selectedOpt.dataset.lantai || '').trim();
            const matchAngka = rawLantai.match(/\d+/);
            const jumlah = matchAngka ? parseInt(matchAngka[0], 10) : 0;

            lantaiSelect.innerHTML = '';

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'Pilih lantai';
            placeholder.disabled = true;
            lantaiSelect.appendChild(placeholder);

            let autoSingleValue = '';
            if (jumlah > 0) {
                for (let i = 1; i <= jumlah; i++) {
                    const opt = document.createElement('option');
                    opt.value = String(i);
                    opt.textContent = 'Lantai ' + i;
                    lantaiSelect.appendChild(opt);
                }
                if (jumlah === 1) autoSingleValue = '1';
            } else {
                const labelFallback = rawLantai !== '' ? rawLantai : 'Tidak tercatat';
                const opt = document.createElement('option');
                opt.value = labelFallback;
                opt.textContent = labelFallback;
                lantaiSelect.appendChild(opt);
                autoSingleValue = labelFallback;
            }

            lantaiSelect.disabled = false;
            ruanganInput.disabled = false;
            ruanganInput.placeholder = 'Contoh: R.204 / Lab Jaringan';
            if (lokasiHint) lokasiHint.hidden = true;

            if (preferredValue !== '') {
                const exists = Array.from(lantaiSelect.options).some((o) => o.value === preferredValue);
                if (exists) {
                    lantaiSelect.value = preferredValue;
                } else if (autoSingleValue !== '') {
                    lantaiSelect.value = autoSingleValue;
                } else {
                    placeholder.selected = true;
                }
            } else if (autoSingleValue !== '') {
                lantaiSelect.value = autoSingleValue;
            } else {
                placeholder.selected = true;
            }

            syncGlassDisabled(lantaiSelect);
            window.GlassTheme?.syncDropdown?.(lantaiSelect);

            if (shouldAutoFocus) {
                setTimeout(() => {
                    if (autoSingleValue !== '') {
                        ruanganInput.focus();
                    } else {
                        const lantaiToggle = lantaiSelect.closest('.glass-input-group')?.querySelector('.glass-dropdown-toggle');
                        (lantaiToggle || lantaiSelect).focus();
                    }
                }, 30);
            }
        }

        if (gedungSelect && lantaiSelect && ruanganInput) {
            let gedungChangeFromUser = false;
            gedungSelect.addEventListener('change', () => {
                const selectedOpt = gedungSelect.options[gedungSelect.selectedIndex];
                populateLantai(selectedOpt, '', gedungChangeFromUser);
                syncGedungTriggerLabel();

                const nextObjVal = !objekHydrated ? objekInitialValue : '';
                if (!objekHydrated && objekInitialLainnya && objekSelect) {
                    const inp = objekSelect.closest('.col-12')?.querySelector('input.lainnya');
                    if (inp && !inp.value) inp.value = objekInitialLainnya;
                }
                syncJenisByGedung(selectedOpt, nextObjVal);
                objekHydrated = true;
                gedungChangeFromUser = false;
            });

            if (gedungWrapper && gedungMenu && gedungTrigger) {
                let gSearchInput = null;

                const setGedungOpen = (open) => {
                    gedungWrapper.classList.toggle('open', open);
                    gedungWrapper.classList.toggle('is-open', open);
                    gedungWrapper.closest('.glass-form-card')?.classList.toggle('has-open-dropdown', open);
                    gedungTrigger.setAttribute('aria-expanded', String(open));
                    if (open) {
                        syncGedungTriggerLabel();
                        if (gSearchInput) setTimeout(() => gSearchInput.focus(), 10);
                    }
                };

                const gSearchWrap = document.createElement('li');
                gSearchWrap.className = 'prodi-search-wrap';
                gSearchInput = document.createElement('input');
                gSearchInput.type = 'search';
                gSearchInput.className = 'prodi-search-input';
                gSearchInput.placeholder = 'Cari gedung atau lokasi...';
                gSearchInput.setAttribute('aria-label', 'Cari gedung atau lokasi');
                gSearchWrap.appendChild(gSearchInput);
                gedungMenu.appendChild(gSearchWrap);

                const gOptions = Array.from(gedungSelect.options).filter((o) => !o.disabled && o.value !== '');
                const gEmptyLi = document.createElement('li');
                gEmptyLi.className = 'px-3 py-2 small gt-muted';
                gEmptyLi.textContent = 'Gedung atau lokasi tidak ditemukan.';
                gEmptyLi.hidden = gOptions.length > 0;

                gOptions.forEach((opt) => {
                    const li = document.createElement('li');
                    li.className = 'prodi-option-item';
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'prodi-option-btn';
                    btn.dataset.gedung = opt.value;
                    const floorText = opt.dataset.lantai ? ' (' + opt.dataset.lantai + ' Lantai)' : '';
                    btn.textContent = opt.textContent.trim();
                    if (floorText && !opt.textContent.toLowerCase().includes('lantai')) {
                        const meta = document.createElement('span');
                        meta.className = 'small gt-muted ms-auto';
                        meta.textContent = opt.dataset.lantai + ' Lantai';
                        btn.appendChild(meta);
                    }
                    li.appendChild(btn);
                    gedungMenu.appendChild(li);
                });
                gedungMenu.appendChild(gEmptyLi);

                gSearchInput.addEventListener('input', () => {
                    const q = gSearchInput.value.trim().toLowerCase();
                    let vis = 0;
                    gedungMenu.querySelectorAll('.prodi-option-item').forEach((li) => {
                        const txt = (li.textContent || '').toLowerCase();
                        const show = !q || txt.includes(q);
                        li.hidden = !show;
                        if (show) vis++;
                    });
                    gEmptyLi.hidden = vis > 0;
                });

                gedungTrigger.addEventListener('click', () => setGedungOpen(!gedungWrapper.classList.contains('open')));
                gedungMenu.addEventListener('click', (e) => {
                    const btn = e.target.closest('button[data-gedung]');
                    if (!btn) return;
                    gedungSelect.value = btn.dataset.gedung;
                    gedungChangeFromUser = true;
                    gedungSelect.dispatchEvent(new Event('change', {
                        bubbles: true
                    }));
                    setGedungOpen(false);
                });

                const onGOutside = (e) => {
                    if (!gedungWrapper.contains(e.target)) setGedungOpen(false);
                };
                const onGEscape = (e) => {
                    if (e.key === 'Escape' && gedungWrapper.classList.contains('open')) {
                        setGedungOpen(false);
                        gedungTrigger.focus();
                    }
                };
                document.addEventListener('click', onGOutside);
                document.addEventListener('keydown', onGEscape);
                cleanups.push(() => {
                    document.removeEventListener('click', onGOutside);
                    document.removeEventListener('keydown', onGEscape);
                });
            }

            const initialOpt = gedungSelect.value ? gedungSelect.options[gedungSelect.selectedIndex] : null;
            const initialLantai = lantaiSelect.dataset.initial || '';
            populateLantai(initialOpt, initialLantai, false);
            syncGedungTriggerLabel();
            syncJenisByGedung(initialOpt, objekInitialValue);
            objekHydrated = true;
        }

        // ===== Lampiran Foto: Kamera Live + File (Maks. 5) =====
        const inputFoto = document.getElementById('foto');
        const inputPilih = document.getElementById('fotoPilih');
        const inputKamera = document.getElementById('fotoKamera');
        const btnKamera = document.getElementById('btnKamera');
        const btnPilihFile = document.getElementById('btnPilihFile');
        const daftarEl = document.getElementById('fotoDaftar');
        const errorBox = document.getElementById('fotoError');

        const dialog = document.getElementById('dialogKamera');
        const video = document.getElementById('kameraVideo');
        const canvasFoto = document.getElementById('kameraCanvas');
        const btnJepret = document.getElementById('btnJepret');
        const btnBatal = document.getElementById('btnBatalKamera');
        const btnGanti = document.getElementById('btnGantiKamera');

        const SISA_FOTO_AWAL = <?= (int) $sisaFoto ?>;
        let MAKS_FOTO = SISA_FOTO_AWAL;
        let daftar = [];
        let stream = null;
        let facing = 'environment';

        const MAKS_MB = 2;
        const MAKS_SISI = 1600;
        const KOMPRES_ATAS = 1.5 * 1024 * 1024;
        const bisaKamera = !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia && window.isSecureContext);

        const fotoQuotaEl = document.getElementById('fotoQuota');
        const uploadBox = btnKamera?.closest('.glass-upload-box');

        function updateFotoQuota() {
            if (!fotoQuotaEl) return;
            const sisa = Math.max(0, MAKS_FOTO - daftar.length);
            fotoQuotaEl.textContent = sisa > 0 ? 'Sisa ' + sisa + ' dari 5 slot' : 'Slot foto penuh (5/5)';
        }

        document.querySelectorAll('.hapus-foto').forEach((cek) => {
            cek.addEventListener('change', () => {
                MAKS_FOTO += cek.checked ? 1 : -1;
                updateFotoQuota();
            });
        });

        if (uploadBox) {
            ['dragenter', 'dragover'].forEach((evName) => {
                uploadBox.addEventListener(evName, (e) => {
                    e.preventDefault();
                    uploadBox.classList.add('is-dragover');
                });
            });
            ['dragleave', 'drop'].forEach((evName) => {
                uploadBox.addEventListener(evName, (e) => {
                    e.preventDefault();
                    uploadBox.classList.remove('is-dragover');
                });
            });
            uploadBox.addEventListener('drop', async (e) => {
                const files = Array.from(e.dataTransfer?.files || []);
                if (files.length) await tambahFoto(files);
            });
        }

        function tampilError(pesan) {
            errorBox.textContent = pesan || '';
            errorBox.hidden = !pesan;
        }

        function perbaruiFoto() {
            const dt = new DataTransfer();
            daftar.forEach((item) => dt.items.add(item.file));
            inputFoto.files = dt.files;

            daftarEl.innerHTML = '';
            daftar.forEach((item, i) => {
                const kotak = document.createElement('div');
                kotak.className = 'foto-item-card';

                const img = document.createElement('img');
                img.src = item.url;
                img.alt = 'Foto ' + (i + 1);
                img.className = 'foto-thumb';
                img.dataset.zoomSrc = item.url;
                img.dataset.zoomTitle = item.file?.name || ('Foto ' + (i + 1));

                const actions = document.createElement('div');
                actions.className = 'foto-mini-actions';

                const btnLeft = document.createElement('button');
                btnLeft.type = 'button';
                btnLeft.className = 'foto-mini-btn';
                btnLeft.title = 'Geser ke kiri';
                btnLeft.setAttribute('aria-label', 'Geser foto ke kiri');
                btnLeft.innerHTML = '<i class="bi bi-arrow-left" aria-hidden="true"></i>';
                btnLeft.disabled = i === 0;
                btnLeft.addEventListener('click', () => {
                    if (i <= 0) return;
                    [daftar[i - 1], daftar[i]] = [daftar[i], daftar[i - 1]];
                    perbaruiFoto();
                });

                const btnRotate = document.createElement('button');
                btnRotate.type = 'button';
                btnRotate.className = 'foto-mini-btn';
                btnRotate.title = 'Putar 90°';
                btnRotate.setAttribute('aria-label', 'Putar foto 90 derajat');
                btnRotate.innerHTML = '<i class="bi bi-arrow-clockwise" aria-hidden="true"></i>';
                btnRotate.addEventListener('click', async () => {
                    btnRotate.disabled = true;
                    const urlTmp = URL.createObjectURL(item.file);
                    const image = new Image();
                    image.onload = () => {
                        const c = document.createElement('canvas');
                        c.width = image.naturalHeight;
                        c.height = image.naturalWidth;
                        const cctx = c.getContext('2d');
                        cctx.translate(c.width / 2, c.height / 2);
                        cctx.rotate(Math.PI / 2);
                        cctx.drawImage(image, -image.naturalWidth / 2, -image.naturalHeight / 2);
                        URL.revokeObjectURL(urlTmp);
                        c.toBlob((blob) => {
                            if (blob) {
                                URL.revokeObjectURL(item.url);
                                const rotated = new File([blob], item.file.name.replace(/\.[^.]+$/, '') + '.jpg', {
                                    type: 'image/jpeg'
                                });
                                daftar[i] = {
                                    file: rotated,
                                    url: URL.createObjectURL(rotated)
                                };
                                perbaruiFoto();
                                showToast('Foto diputar 90°.', 'bi-arrow-clockwise');
                            } else {
                                btnRotate.disabled = false;
                            }
                        }, 'image/jpeg', 0.88);
                    };
                    image.onerror = () => {
                        URL.revokeObjectURL(urlTmp);
                        btnRotate.disabled = false;
                    };
                    image.src = urlTmp;
                });

                const btnRight = document.createElement('button');
                btnRight.type = 'button';
                btnRight.className = 'foto-mini-btn';
                btnRight.title = 'Geser ke kanan';
                btnRight.setAttribute('aria-label', 'Geser foto ke kanan');
                btnRight.innerHTML = '<i class="bi bi-arrow-right" aria-hidden="true"></i>';
                btnRight.disabled = i === daftar.length - 1;
                btnRight.addEventListener('click', () => {
                    if (i >= daftar.length - 1) return;
                    [daftar[i + 1], daftar[i]] = [daftar[i], daftar[i + 1]];
                    perbaruiFoto();
                });

                actions.append(btnLeft, btnRotate, btnRight);

                const hapus = document.createElement('button');
                hapus.type = 'button';
                hapus.className = 'btn btn-sm btn-glass-clear w-100';
                hapus.textContent = 'Hapus';
                hapus.addEventListener('click', () => {
                    URL.revokeObjectURL(item.url);
                    daftar.splice(i, 1);
                    tampilError('');
                    perbaruiFoto();
                    showToast('Foto dihapus.', 'bi-trash');
                });

                kotak.append(img, actions, hapus);
                daftarEl.appendChild(kotak);
            });
            updateFotoQuota();
        }
        updateFotoQuota();

        function bersihkanSemuaFotoBaru() {
            daftar.forEach((item) => URL.revokeObjectURL(item.url));
            daftar = [];
            tampilError('');
            perbaruiFoto();
        }

        function kompres(file) {
            return new Promise((resolve) => {
                const url = URL.createObjectURL(file);
                const img = new Image();
                img.onload = () => {
                    const skala = Math.min(1, MAKS_SISI / Math.max(img.naturalWidth, img.naturalHeight));
                    canvasFoto.width = Math.round(img.naturalWidth * skala);
                    canvasFoto.height = Math.round(img.naturalHeight * skala);
                    canvasFoto.getContext('2d').drawImage(img, 0, 0, canvasFoto.width, canvasFoto.height);
                    URL.revokeObjectURL(url);
                    canvasFoto.toBlob((blob) => {
                        resolve(blob ? new File([blob], 'foto-' + Date.now() + '.jpg', {
                            type: 'image/jpeg'
                        }) : file);
                    }, 'image/jpeg', 0.85);
                };
                img.onerror = () => {
                    URL.revokeObjectURL(url);
                    resolve(file);
                };
                img.src = url;
            });
        }

        async function tambahFoto(files) {
            tampilError('');
            for (let file of files) {
                if (daftar.length >= MAKS_FOTO) {
                    tampilError('Maksimal ' + MAKS_FOTO + ' foto.');
                    break;
                }
                const jpgAtauPng = file.type === 'image/jpeg' || file.type === 'image/png';
                if (!jpgAtauPng || file.size > KOMPRES_ATAS) {
                    file = await kompres(file);
                }
                if (!['image/jpeg', 'image/png'].includes(file.type) || file.size > MAKS_MB * 1024 * 1024) {
                    tampilError('Ada file yang bukan gambar atau terlalu besar.');
                    continue;
                }
                daftar.push({
                    file,
                    url: URL.createObjectURL(file)
                });
            }
            perbaruiFoto();
        }

        function hentikanStream() {
            if (stream) {
                stream.getTracks().forEach((t) => t.stop());
                stream = null;
            }
            video.srcObject = null;
        }

        async function mulaiStream() {
            hentikanStream();
            stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: {
                        ideal: facing
                    },
                    width: {
                        ideal: 1920
                    },
                    height: {
                        ideal: 1080
                    }
                },
                audio: false
            });
            video.srcObject = stream;
            const perangkat = await navigator.mediaDevices.enumerateDevices();
            btnGanti.hidden = perangkat.filter((d) => d.kind === 'videoinput').length < 2;
        }

        async function bukaKamera() {
            tampilError('');
            if (daftar.length >= MAKS_FOTO) {
                tampilError('Maksimal ' + MAKS_FOTO + ' foto.');
                return;
            }
            if (!bisaKamera) {
                inputKamera.click();
                return;
            }
            try {
                await mulaiStream();
                dialog.showModal();
            } catch (e) {
                hentikanStream();
                tampilError('Kamera tidak bisa diakses. Izinkan akses kamera di browser, atau pakai "Pilih dari File".');
            }
        }

        btnKamera.addEventListener('click', bukaKamera);
        btnBatal.addEventListener('click', () => dialog.close());
        dialog.addEventListener('close', hentikanStream);

        btnGanti.addEventListener('click', async () => {
            facing = facing === 'environment' ? 'user' : 'environment';
            try {
                await mulaiStream();
            } catch (e) {
                tampilError('Tidak bisa berpindah kamera.');
            }
        });

        btnJepret.addEventListener('click', () => {
            if (!video.videoWidth) return;
            const skala = Math.min(1, MAKS_SISI / Math.max(video.videoWidth, video.videoHeight));
            canvasFoto.width = Math.round(video.videoWidth * skala);
            canvasFoto.height = Math.round(video.videoHeight * skala);
            canvasFoto.getContext('2d').drawImage(video, 0, 0, canvasFoto.width, canvasFoto.height);
            canvasFoto.toBlob((blob) => {
                if (!blob) {
                    tampilError('Gagal mengambil foto, coba lagi.');
                    return;
                }
                dialog.close();
                tambahFoto([new File([blob], 'kamera-' + Date.now() + '.jpg', {
                    type: 'image/jpeg'
                })]);
            }, 'image/jpeg', 0.85);
        });

        btnPilihFile.addEventListener('click', () => inputPilih.click());
        [inputPilih, inputKamera].forEach((input) => {
            input.addEventListener('change', async () => {
                const files = Array.from(input.files);
                input.value = '';
                await tambahFoto(files);
            });
        });

        // ===== Dropdown Berkelompok Unit Program Studi =====
        const prodiData = <?= json_encode($unitProgramTree ?? [], JSON_UNESCAPED_UNICODE); ?>;
        const wrapper = document.getElementById('unitProgramSelect');
        const menu = document.getElementById('unitProgramMenu');
        const trigger = document.getElementById('unitProgramTrigger');
        const labelEl = document.getElementById('unitProgramLabel');
        const valueEl = document.getElementById('unitProgram');
        const jurusanEl = document.getElementById('jurusanUnit');

        if (wrapper && menu && trigger && labelEl && valueEl) {
            let searchInput = null;

            const syncSelectedHighlight = () => {
                const curVal = valueEl.value;
                const curJur = jurusanEl?.value || '';
                menu.querySelectorAll('.prodi-option-btn').forEach((btn) => {
                    const match = btn.dataset.prodi === curVal && (!curJur || btn.dataset.jurusan === curJur);
                    btn.classList.toggle('is-selected', match);
                    let check = btn.querySelector('.prodi-check-icon');
                    if (match && !check) {
                        check = document.createElement('i');
                        check.className = 'bi bi-check2 prodi-check-icon';
                        check.setAttribute('aria-hidden', 'true');
                        btn.appendChild(check);
                    } else if (!match && check) {
                        check.remove();
                    }
                });
            };

            const setOpen = (open) => {
                wrapper.classList.toggle('open', open);
                wrapper.classList.toggle('is-open', open);
                wrapper.closest('.glass-form-card')?.classList.toggle('has-open-dropdown', open);
                trigger.setAttribute('aria-expanded', String(open));
                if (open) {
                    syncSelectedHighlight();
                    if (searchInput) setTimeout(() => searchInput.focus(), 10);
                }
            };

            const searchWrap = document.createElement('li');
            searchWrap.className = 'prodi-search-wrap';
            searchInput = document.createElement('input');
            searchInput.type = 'search';
            searchInput.className = 'prodi-search-input';
            searchInput.placeholder = 'Cari program studi atau jurusan...';
            searchInput.setAttribute('aria-label', 'Cari program studi atau jurusan');
            searchWrap.appendChild(searchInput);
            menu.appendChild(searchWrap);

            const emptySearchLi = document.createElement('li');
            emptySearchLi.className = 'px-3 py-2 small gt-muted';
            emptySearchLi.textContent = 'Program studi atau jurusan tidak ditemukan.';
            emptySearchLi.hidden = true;

            const entries = Object.entries(prodiData || {});
            if (entries.length === 0) {
                const li = document.createElement('li');
                li.className = 'px-3 py-2 small gt-muted';
                li.textContent = 'Data jurusan / program studi belum tersedia.';
                menu.appendChild(li);
            } else {
                entries.forEach(([jurusan, prodiList]) => {
                    const groupLi = document.createElement('li');
                    groupLi.className = 'prodi-group-label';
                    groupLi.dataset.group = jurusan;
                    groupLi.setAttribute('role', 'presentation');
                    groupLi.textContent = jurusan;
                    menu.appendChild(groupLi);

                    (prodiList || []).forEach((prodi) => {
                        const optLi = document.createElement('li');
                        optLi.className = 'prodi-option-item';
                        optLi.dataset.group = jurusan;

                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'prodi-option-btn';
                        btn.dataset.prodi = prodi;
                        btn.dataset.jurusan = jurusan;
                        btn.textContent = prodi;

                        optLi.appendChild(btn);
                        menu.appendChild(optLi);
                    });
                });
                menu.appendChild(emptySearchLi);

                searchInput.addEventListener('input', () => {
                    const q = searchInput.value.trim().toLowerCase();
                    let totalVisible = 0;

                    entries.forEach(([jurusan]) => {
                        const jurMatch = !q || jurusan.toLowerCase().includes(q);
                        const opts = menu.querySelectorAll(`.prodi-option-item[data-group="${CSS.escape(jurusan)}"]`);
                        let groupVisible = 0;

                        opts.forEach((optLi) => {
                            const pText = (optLi.textContent || '').toLowerCase();
                            const show = !q || jurMatch || pText.includes(q);
                            optLi.hidden = !show;
                            if (show) groupVisible++;
                        });

                        const header = menu.querySelector(`.prodi-group-label[data-group="${CSS.escape(jurusan)}"]`);
                        if (header) header.hidden = groupVisible === 0;
                        totalVisible += groupVisible;
                    });

                    emptySearchLi.hidden = totalVisible > 0;
                });
            }

            trigger.addEventListener('click', () => setOpen(!wrapper.classList.contains('open')));
            menu.addEventListener('click', (e) => {
                const btn = e.target.closest('button[data-prodi]');
                if (!btn) return;
                const prodi = btn.dataset.prodi;
                const jurusan = btn.dataset.jurusan || '';

                labelEl.textContent = prodi;
                trigger.classList.remove('is-placeholder', 'is-invalid');
                if (prodiError) prodiError.hidden = true;
                valueEl.value = prodi;
                if (jurusanEl) jurusanEl.value = jurusan;
                valueEl.dispatchEvent(new Event('change', {
                    bubbles: true
                }));
                setOpen(false);
                trigger.focus();
            });

            const onOutsideClick = (e) => {
                if (!wrapper.contains(e.target)) setOpen(false);
            };
            const onEscapeKey = (e) => {
                if (e.key === 'Escape' && wrapper.classList.contains('open')) {
                    setOpen(false);
                    trigger.focus();
                }
            };

            document.addEventListener('click', onOutsideClick);
            document.addEventListener('keydown', onEscapeKey);
            cleanups.push(() => {
                document.removeEventListener('click', onOutsideClick);
                document.removeEventListener('keydown', onEscapeKey);
            });
        }

        // ===== Anti scroll-ubah nilai pada NIP/NIDN =====
        const noIdentitasInput = document.getElementById('noIdentitas');
        if (noIdentitasInput) {
            noIdentitasInput.addEventListener('wheel', (e) => {
                if (document.activeElement === noIdentitasInput) e.preventDefault();
            }, {
                passive: false
            });
        }

        // ===== Pratinjau Foto Besar (Lightbox) =====
        const previewDialog = document.getElementById('dialogFotoPreview');
        const previewImgEl = document.getElementById('fotoPreviewLargeImg');
        const previewTitleEl = document.getElementById('fotoPreviewTitle');
        const btnTutupPreview = document.getElementById('btnTutupPreview');

        formLapor.addEventListener('click', (e) => {
            const img = e.target.closest('img[data-zoom-src]');
            if (!img || !previewDialog || !previewImgEl) return;
            previewImgEl.src = img.dataset.zoomSrc;
            if (previewTitleEl) previewTitleEl.textContent = img.dataset.zoomTitle || 'Pratinjau Foto';
            previewDialog.showModal();
        });
        btnTutupPreview?.addEventListener('click', () => previewDialog?.close());
        previewDialog?.addEventListener('click', (e) => {
            if (e.target === previewDialog) previewDialog.close();
        });

        // ===== Keterangan Singkat Tingkat Prioritas =====
        const prioritasHint = document.getElementById('prioritasHint');
        const prioritasDesc = {
            'rendah': 'Gangguan ringan, tidak menghambat aktivitas belajar/kerja.',
            'sedang': 'Cukup mengganggu kenyamanan, namun aktivitas masih berjalan.',
            'tinggi': 'Menghambat kuliah/praktikum/layanan dan perlu segera ditangani.',
            'sangat mendesak': 'Berpotensi membahayakan keselamatan atau merusak aset penting.'
        };
        const updatePrioritasHint = () => {
            if (!prioritasHint) return;
            const checked = formLapor.querySelector('input[name="prioritas"]:checked');
            prioritasHint.textContent = checked ?
                (prioritasDesc[checked.value] || '') :
                'Pilih tingkat prioritas sesuai urgensi penanganan.';
        };
        formLapor.querySelectorAll('input[name="prioritas"]').forEach((r) => {
            r.addEventListener('change', updatePrioritasHint);
        });
        updatePrioritasHint();

        // ===== Indikator Langkah Selesai pada Step Nav =====
        const updateStepCompletion = () => {
            const s1Done = !!(
                document.getElementById('namaPelapor')?.value.trim() &&
                document.getElementById('unitProgram')?.value.trim() &&
                document.getElementById('noIdentitas')?.value.trim() &&
                document.getElementById('telEmail')?.value.trim()
            );
            const s2Done = !!(
                document.getElementById('gedung')?.value &&
                document.getElementById('lantai')?.value &&
                document.getElementById('ruanganLab')?.value.trim() &&
                document.getElementById('keluhan')?.value.trim()
            );
            const s3Done = !!formLapor.querySelector('input[name="prioritas"]:checked');
            const s4Done = !wajibTtd || adaTtd;
            const doneMap = {
                '#step-1': s1Done,
                '#step-2': s2Done,
                '#step-3': s3Done,
                '#step-4': s4Done
            };
            let doneCount = 0;
            stepChips.forEach((chip) => {
                const ok = !!doneMap[chip.getAttribute('href')];
                if (ok) doneCount++;
                chip.classList.toggle('is-done', ok);
            });
            const pct = Math.round((doneCount / 4) * 100);
            const topFill = document.getElementById('topHairlineFill');
            if (topFill) topFill.style.width = pct + '%';
        };
        formLapor.addEventListener('input', updateStepCompletion);
        formLapor.addEventListener('change', updateStepCompletion);
        canvas.addEventListener('pointerup', updateStepCompletion);
        updateStepCompletion();
        updateKeluhanCounter();

        // ===== Auto-save Draf Lokal & Peringatan Unsaved Changes =====
        const DRAFT_KEY = 'voxLapor.draft.lapor';
        const IS_EDIT = <?= $isEdit ? 'true' : 'false' ?>;
        const draftBannerWrap = document.getElementById('draftBannerWrap');
        const btnBuangDraf = document.getElementById('btnBuangDraf');
        let isDirty = false;
        let draftTimer = null;

        const DRAFT_FIELDS = ['namaPelapor', 'noIdentitas', 'jabatan', 'telEmail', 'gedung', 'ruanganLab', 'objekFasil', 'keluhan', 'tanggaldi', 'dampak'];

        const saveDraft = () => {
            if (IS_EDIT) return;
            const data = {
                prodi: document.getElementById('unitProgram')?.value || '',
                jurusan: document.getElementById('jurusanUnit')?.value || '',
                lantai: document.getElementById('lantai')?.value || '',
                prioritas: formLapor.querySelector('input[name="prioritas"]:checked')?.value || '',
                fields: {}
            };
            DRAFT_FIELDS.forEach((id) => {
                const el = document.getElementById(id);
                if (el) data.fields[id] = el.value;
            });
            try {
                localStorage.setItem(DRAFT_KEY, JSON.stringify(data));
            } catch (_) {}
        };

        const clearDraft = () => {
            try {
                localStorage.removeItem(DRAFT_KEY);
            } catch (_) {}
            if (draftBannerWrap) draftBannerWrap.hidden = true;
        };

        if (!IS_EDIT) {
            try {
                const raw = localStorage.getItem(DRAFT_KEY);
                if (raw) {
                    const saved = JSON.parse(raw);
                    let restored = false;
                    if (saved?.fields && typeof saved.fields === 'object') {
                        DRAFT_FIELDS.forEach((id) => {
                            if (id === 'gedung' || id === 'objekFasil') return;
                            const el = document.getElementById(id);
                            const val = saved.fields[id];
                            if (el && typeof val === 'string' && val !== '' && !el.value) {
                                el.value = val;
                                restored = true;
                                if (el.tagName === 'SELECT') {
                                    el.dispatchEvent(new Event('change', {
                                        bubbles: true
                                    }));
                                    window.GlassTheme?.syncDropdown?.(el);
                                }
                            }
                        });
                    }
                    if (saved?.prodi && !document.getElementById('unitProgram')?.value) {
                        const pVal = document.getElementById('unitProgram');
                        const jVal = document.getElementById('jurusanUnit');
                        const pLbl = document.getElementById('unitProgramLabel');
                        const pTrig = document.getElementById('unitProgramTrigger');
                        if (pVal && pLbl && pTrig) {
                            pVal.value = saved.prodi;
                            if (jVal) jVal.value = saved.jurusan || '';
                            pLbl.textContent = saved.prodi;
                            pTrig.classList.remove('is-placeholder');
                            restored = true;
                        }
                    }
                    if (saved?.fields?.gedung && gedungSelect && !gedungSelect.value) {
                        gedungSelect.value = saved.fields.gedung;
                        syncGedungTriggerLabel();
                        const gOpt = gedungSelect.options[gedungSelect.selectedIndex];
                        if (gOpt && gOpt.value) {
                            populateLantai(gOpt, saved.lantai || '', false);
                            syncJenisByGedung(gOpt, saved.fields.objekFasil || '');
                            objekHydrated = true;
                            restored = true;
                        }
                    }
                    if (saved?.prioritas && !formLapor.querySelector('input[name="prioritas"]:checked')) {
                        const pr = formLapor.querySelector(`input[name="prioritas"][value="${CSS.escape(saved.prioritas)}"]`);
                        if (pr) {
                            pr.checked = true;
                            restored = true;
                        }
                    }
                    if (restored) {
                        if (draftBannerWrap) draftBannerWrap.hidden = false;
                        updateKeluhanCounter();
                        updatePrioritasHint();
                        updateStepCompletion();
                    }
                }
            } catch (_) {}

            const scheduleDraft = () => {
                isDirty = true;
                clearTimeout(draftTimer);
                draftTimer = setTimeout(saveDraft, 400);
            };
            formLapor.addEventListener('input', scheduleDraft);
            formLapor.addEventListener('change', scheduleDraft);
            btnBuangDraf?.addEventListener('click', () => {
                clearDraft();
                formLapor.reset();
            });
        }

        formLapor.addEventListener('submit', () => {
            if (!IS_EDIT) clearDraft();
            isDirty = false;
        });

        const onBeforeUnload = (e) => {
            if (!isDirty || isSubmitting) return;
            e.preventDefault();
            e.returnValue = '';
        };
        window.addEventListener('beforeunload', onBeforeUnload);
        cleanups.push(() => {
            window.removeEventListener('beforeunload', onBeforeUnload);
            clearTimeout(draftTimer);
        });

        // ===== Reset Form lewat Dialog Kaca =====
        const resetDialog = document.getElementById('dialogResetConfirm');
        const btnResetTrigger = document.getElementById('btnResetTrigger');
        const btnBatalReset = document.getElementById('btnBatalReset');
        const btnKonfirmasiReset = document.getElementById('btnKonfirmasiReset');

        btnResetTrigger?.addEventListener('click', () => {
            if (resetDialog) resetDialog.showModal();
            else formLapor.reset();
        });
        btnBatalReset?.addEventListener('click', () => resetDialog?.close());
        btnKonfirmasiReset?.addEventListener('click', () => {
            resetDialog?.close();
            clearDraft();
            isDirty = false;
            formLapor.reset();
        });
        resetDialog?.addEventListener('click', (e) => {
            if (e.target === resetDialog) resetDialog.close();
        });

        formLapor.addEventListener('reset', () => {
            setTimeout(() => {
                updatePrioritasHint();
                updateStepCompletion();
                isSubmitting = false;
                if (btnSubmit) {
                    btnSubmit.disabled = false;
                    btnSubmit.innerHTML = submitLabelDefault;
                }
                if (prodiError) prodiError.hidden = true;
                document.getElementById('unitProgramTrigger')?.classList.remove('is-invalid');
                updateKeluhanCounter();

                formLapor.querySelectorAll('.selectDenganLainnya').forEach((sel) => {
                    if (sel.id === 'objekFasil') return;
                    sel.dispatchEvent(new Event('change', {
                        bubbles: true
                    }));
                    window.GlassTheme?.syncDropdown?.(sel);
                });

                if (labelEl && valueEl && trigger) {
                    valueEl.value = initialProdi;
                    if (jurusanEl) jurusanEl.value = initialJurusan;
                    labelEl.textContent = initialProdi || 'Pilih program studi';
                    trigger.classList.toggle('is-placeholder', !initialProdi);
                }

                if (gedungSelect && lantaiSelect) {
                    const opt = gedungSelect.value ? gedungSelect.options[gedungSelect.selectedIndex] : null;
                    populateLantai(opt, lantaiSelect.dataset.initial || '', false);
                    syncGedungTriggerLabel();
                    syncJenisByGedung(opt, objekInitialValue);
                    if (gedungErrorEl) gedungErrorEl.hidden = true;
                }

                MAKS_FOTO = SISA_FOTO_AWAL;
                bersihkanSemuaFotoBaru();
                clearSignature();
            }, 0);
        });

        // ===== Visibilitas Garis Progres 3px saat Scroll Melewati Header =====
        const topHairline = document.getElementById('topHairlineProgress');
        const headerEl = document.querySelector('.lapor-header');
        const syncHairlineVisibility = () => {
            const threshold = headerEl ? Math.max(120, headerEl.offsetHeight - 60) : 140;
            topHairline?.classList.toggle('is-visible', window.scrollY > threshold);
        };
        window.addEventListener('scroll', syncHairlineVisibility, {
            passive: true
        });
        syncHairlineVisibility();
        cleanups.push(() => window.removeEventListener('scroll', syncHairlineVisibility));

        // Bersihkan resource kamera & listener global saat navigasi PJAX
        cleanups.push(() => {
            hentikanStream();
            daftar.forEach((item) => URL.revokeObjectURL(item.url));
        });

        if (typeof window.VoxLaporRegisterCleanup === 'function') {
            window.VoxLaporRegisterCleanup(() => {
                cleanups.forEach((fn) => {
                    try {
                        fn();
                    } catch (_) {}
                });
            });
        }
    })();
</script>
<?= $this->endSection() ?>