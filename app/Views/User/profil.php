<?php
/**
 * @var string      $full_name
 * @var string      $email
 * @var string      $foto
 * @var string|null $jabatan
 * @var string|null $unit_program
 * @var string|null $jurusan
 * @var string|null $nip
 * @var string|null $no_identitas
 */
$namaTampil    = trim((string) ($full_name ?? ''));
$emailTampil   = trim((string) ($email ?? ''));
$fotoTampil    = trim((string) ($foto ?? ''));
$jabatanTampil = trim((string) ($jabatan ?? ''));
$unitTampil    = trim((string) ($unit_program ?? ($jurusan ?? '')));
$nipTampil     = trim((string) ($nip ?? ($no_identitas ?? '')));
?>

<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    .profil-page {
        padding-top: clamp(5rem, 10vw, 8rem);
        padding-bottom: 4rem;
        max-width: 820px;
    }

    .profil-card {
        position: relative;
        padding: clamp(1.5rem, 3.5vw, 2.35rem);
        border-radius: var(--gt-radius-card);
        background: linear-gradient(160deg, var(--gt-surface-top), var(--gt-surface-bottom));
        border: 1px solid var(--gt-border);
        box-shadow: var(--gt-shadow);
        backdrop-filter: blur(var(--gt-blur));
        -webkit-backdrop-filter: blur(var(--gt-blur));
    }

    .profil-kicker {
        font-size: .95rem;
        font-weight: 700;
        color: var(--gt-muted);
        letter-spacing: .02em;
        margin-bottom: 1.15rem;
    }

    .profil-layout {
        display: flex;
        align-items: center;
        gap: clamp(1.25rem, 3.5vw, 2.5rem);
    }

    /* Avatar lingkaran + tombol ganti overlay */
    .profil-avatar-wrap {
        position: relative;
        width: clamp(124px, 20vw, 156px);
        height: clamp(124px, 20vw, 156px);
        flex-shrink: 0;
        border-radius: 50%;
        background: var(--gt-field);
        border: 2px solid var(--gt-border);
        box-shadow: inset 0 1px 0 var(--gt-shine), 0 10px 26px rgba(0, 0, 0, .24);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .profil-avatar-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .profil-avatar-fallback {
        font-size: clamp(3.6rem, 8vw, 4.75rem);
        color: var(--gt-ink);
        opacity: .9;
        line-height: 1;
    }

    .profil-avatar-edit {
        position: absolute;
        inset: auto 0 0 0;
        padding: .42rem .5rem;
        background: rgba(12, 16, 28, .72);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        color: #fff;
        font-size: .78rem;
        font-weight: 600;
        text-align: center;
        cursor: pointer;
        border-top: 1px solid rgba(255, 255, 255, .14);
        transition: background-color .16s ease, opacity .16s ease;
        margin: 0;
    }

    .profil-avatar-edit:hover {
        background: var(--glass-primary);
        color: var(--gt-primary-ink);
    }

    .profil-divider {
        width: 1px;
        align-self: stretch;
        min-height: 112px;
        background: var(--gt-border);
        flex-shrink: 0;
    }

    .profil-info {
        min-width: 0;
        flex: 1 1 auto;
    }

    .profil-name {
        font-size: clamp(1.45rem, 3vw, 2rem);
        font-weight: 700;
        color: var(--gt-ink);
        line-height: 1.2;
        margin: 0 0 .7rem;
        word-break: break-word;
    }

    .profil-meta {
        display: flex;
        flex-direction: column;
        gap: .45rem;
    }

    .profil-meta-row {
        display: flex;
        align-items: center;
        gap: .65rem;
        color: var(--gt-ink);
        font-size: 1rem;
        min-width: 0;
    }

    .profil-meta-row i {
        color: var(--gt-accent-text);
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    .profil-meta-row span {
        overflow-wrap: anywhere;
    }

    .profil-nip {
        margin-top: .5rem;
        margin-left: 1.7rem;
        font-size: .86rem;
        color: var(--gt-muted);
        font-variant-numeric: tabular-nums;
    }

    .profil-actions {
        margin-top: 1.6rem;
        padding-top: 1.15rem;
        border-top: 1px solid var(--gt-border);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
    }

    .profil-file-note {
        font-size: .82rem;
        color: var(--gt-muted);
    }

    @media (max-width: 640px) {
        .profil-layout {
            flex-direction: column;
            text-align: center;
        }

        .profil-divider {
            width: 100%;
            height: 1px;
            min-height: 0;
        }

        .profil-meta-row {
            justify-content: center;
        }

        .profil-nip {
            margin-left: 0;
        }

        .profil-actions {
            justify-content: center;
        }
    }

    html[data-reduced-motion="true"] .profil-avatar-edit {
        transition: none !important;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container profil-page">
    <?php if (session()->getFlashdata('pesan')): ?>
        <div class="alert alert-success alert-dismissible fade show glass-alert mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i><?= esc(session()->getFlashdata('pesan')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show glass-alert mb-3" role="alert">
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
    <?php endif ?>

    <form id="formProfil" action="<?= base_url('avatar/update') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="file" name="foto" id="foto" accept="image/*" hidden>

        <section class="profil-card" aria-labelledby="profil-heading">
            <div id="profil-heading" class="profil-kicker">Profil</div>

            <div class="profil-layout">
                <div class="profil-avatar-wrap">
                    <img
                        id="preview"
                        class="profil-avatar-img"
                        src="<?= esc($fotoTampil, 'attr') ?>"
                        alt="Foto profil <?= esc($namaTampil ?: 'pengguna', 'attr') ?>"
                        <?= $fotoTampil === '' ? 'hidden' : '' ?>>
                    <i
                        id="avatarFallback"
                        class="bi bi-person-fill profil-avatar-fallback"
                        aria-hidden="true"
                        <?= $fotoTampil !== '' ? 'hidden' : '' ?>></i>
                    <label for="foto" class="profil-avatar-edit">
                        <i class="bi bi-camera me-1" aria-hidden="true"></i>Ganti
                    </label>
                </div>

                <div class="profil-divider" aria-hidden="true"></div>

                <div class="profil-info">
                    <h1 class="profil-name"><?= esc($namaTampil !== '' ? $namaTampil : 'Nama lengkap') ?></h1>

                    <div class="profil-meta">
                        <div class="profil-meta-row">
                            <i class="bi bi-envelope" aria-hidden="true"></i>
                            <span><?= esc($emailTampil !== '' ? $emailTampil : '-') ?></span>
                        </div>

                        <?php if ($unitTampil !== '' || $jabatanTampil !== ''): ?>
                            <div class="profil-meta-row">
                                <i class="bi bi-person-vcard" aria-hidden="true"></i>
                                <span>
                                    <?php if ($unitTampil !== '' && $jabatanTampil !== ''): ?>
                                        <?= esc($jabatanTampil) ?> &middot; <?= esc($unitTampil) ?>
                                    <?php else: ?>
                                        <?= esc($unitTampil !== '' ? $unitTampil : $jabatanTampil) ?>
                                    <?php endif ?>
                                </span>
                            </div>
                        <?php endif ?>
                    </div>

                    <?php if ($nipTampil !== ''): ?>
                        <div class="profil-nip">NIP/NIDN: <?= esc($nipTampil) ?></div>
                    <?php endif ?>
                </div>
            </div>

            <div class="profil-actions">
                <a href="<?= base_url('/') ?>" class="btn btn-glass-secondary">
                    <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Kembali
                </a>

                <div class="d-flex flex-wrap align-items-center gap-2 ms-sm-auto">
                    <span id="fotoSelectedNote" class="profil-file-note" hidden></span>
                    <button type="submit" id="btnSimpanProfil" class="btn btn-glass-primary" disabled>
                        <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Simpan
                    </button>
                </div>
            </div>
        </section>
    </form>
</div>

<script>
(() => {
    const form = document.getElementById('formProfil');
    const fotoInput = document.getElementById('foto');
    const previewImg = document.getElementById('preview');
    const fallbackIcon = document.getElementById('avatarFallback');
    const fileNote = document.getElementById('fotoSelectedNote');
    const btnSimpan = document.getElementById('btnSimpanProfil');
    let previewUrl = null;

    const showFallback = () => {
        if (previewImg) previewImg.hidden = true;
        if (fallbackIcon) fallbackIcon.hidden = false;
    };

    const showImage = (src) => {
        if (!previewImg) return;
        previewImg.src = src;
        previewImg.hidden = false;
        if (fallbackIcon) fallbackIcon.hidden = true;
    };

    if (previewImg) {
        previewImg.addEventListener('error', showFallback);
        if (!previewImg.getAttribute('src')) {
            showFallback();
        }
    }

    if (fotoInput) {
        fotoInput.addEventListener('change', () => {
            const file = fotoInput.files?.[0];
            if (!file) return;
            if (!file.type.startsWith('image/')) {
                if (fileNote) {
                    fileNote.textContent = 'Pilih file gambar yang valid.';
                    fileNote.hidden = false;
                }
                fotoInput.value = '';
                if (btnSimpan) btnSimpan.disabled = true;
                return;
            }
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            previewUrl = URL.createObjectURL(file);
            showImage(previewUrl);
            if (fileNote) {
                fileNote.textContent = file.name;
                fileNote.hidden = false;
            }
            if (btnSimpan) btnSimpan.disabled = false;
        });
    }

    form?.addEventListener('submit', () => {
        if (!btnSimpan) return;
        btnSimpan.disabled = true;
        btnSimpan.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan...';
    });

    if (typeof window.VoxLaporRegisterCleanup === 'function') {
        window.VoxLaporRegisterCleanup(() => {
            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }
        });
    }
})();
</script>
<?= $this->endSection() ?>