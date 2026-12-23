<?php
/**
 * @var string $full_name
 * @var string $email
 * @var string $foto
 * @var string $jabatan
 */
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('styles') ?>
<style>
    .profile-settings {
        --profile-bg: #f0f4f8;
        --profile-surface: #fff;
        --profile-text: #111b50;
        --profile-muted: #56617f;
        --profile-border: #cbd2dc;
        --profile-accent: #1304e3;
        min-height: calc(100vh - 5rem);
        padding-block: clamp(1.5rem, 4vw, 3rem);
        background: var(--profile-bg);
        color: var(--profile-text);
    }

    .profile-settings[data-theme="dark"] {
        --profile-bg: #101827;
        --profile-surface: #1b2638;
        --profile-text: #f1f5ff;
        --profile-muted: #b7c2d6;
        --profile-border: #3a4960;
        --profile-accent: #9da8ff;
    }

    .profile-settings-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        max-width: 900px;
        margin-inline: auto;
    }

    .profile-settings-card {
        border: 1px solid var(--profile-border);
        border-radius: 1rem;
        background: var(--profile-surface);
        box-shadow: 0 0.25rem 1rem rgba(15, 23, 42, 0.04);
    }

    .profile-settings-back {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        width: fit-content;
        margin-bottom: 0.9rem;
        color: var(--profile-muted);
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
    }

    .profile-settings-back:hover {
        color: var(--profile-accent);
    }

    .profile-settings-content {
        display: grid;
        min-width: 0;
        gap: 1rem;
    }

    .profile-settings-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 0.15rem;
    }

    .profile-settings-header h1 {
        margin: 0;
        font-size: clamp(1.5rem, 3vw, 2rem);
        font-weight: 750;
    }

    .profile-settings-header p,
    .profile-settings-card p {
        color: var(--profile-muted);
    }

    .profile-settings-header p {
        margin: 0.25rem 0 0;
    }

    .profile-save-note {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 0.4rem;
        padding: 0.45rem 0.75rem;
        border-radius: 999px;
        background: color-mix(in srgb, var(--profile-accent) 12%, var(--profile-surface));
        color: var(--profile-text);
        font-size: 0.75rem;
        font-weight: 600;
    }

    .profile-settings-card {
        min-width: 0;
        padding: clamp(1rem, 2.5vw, 1.4rem);
    }

    .profile-settings-card h2 {
        margin: 0 0 1rem;
        font-size: 1.1rem;
        font-weight: 750;
    }

    .profile-account-info {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 1.25rem;
    }

    .profile-avatar-wrap {
        position: relative;
        flex: 0 0 auto;
        padding-right: 1.25rem;
        border-right: 1px solid var(--profile-border);
    }

    .profile-avatar {
        display: block;
        width: clamp(5.5rem, 12vw, 7rem);
        aspect-ratio: 1;
        border: 2px solid color-mix(in srgb, var(--profile-accent) 20%, var(--profile-border));
        border-radius: 50%;
        object-fit: cover;
    }

    .profile-avatar-edit {
        position: absolute;
        right: 0.8rem;
        bottom: 0.1rem;
        display: grid;
        width: 2rem;
        aspect-ratio: 1;
        place-items: center;
        border: 2px solid var(--profile-surface);
        border-radius: 50%;
        background: var(--profile-accent);
        color: #fff;
        cursor: pointer;
    }

    .profile-account-details {
        min-width: 0;
    }

    .profile-account-details h3 {
        margin: 0 0 0.35rem;
        overflow-wrap: anywhere;
        font-size: clamp(1.2rem, 2.5vw, 1.55rem);
        font-weight: 700;
    }

    .profile-account-email {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        margin-bottom: 0.7rem;
        overflow-wrap: anywhere;
        color: var(--profile-muted);
    }

    .profile-account-email i {
        color: var(--profile-text);
        font-size: 1.15rem;
    }

    .profile-job-badge {
        display: inline-block;
        max-width: 100%;
        padding: 0.3rem 0.8rem;
        overflow-wrap: anywhere;
        border-radius: 999px;
        background: var(--profile-accent);
        color: #fff;
        font-size: 0.8rem;
        font-weight: 650;
    }

    .profile-settings[data-theme="dark"] .profile-job-badge,
    .profile-settings[data-theme="dark"] .profile-avatar-edit {
        color: #101827;
    }

    .profile-avatar-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.6rem;
    }

    .profile-theme-card,
    .profile-logout-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .profile-theme-card h2,
    .profile-logout-card h2 {
        margin-bottom: 0.25rem;
    }

    .profile-theme-card p,
    .profile-logout-card p {
        margin: 0;
        font-size: 0.85rem;
    }

    .profile-theme-options {
        display: inline-flex;
        flex: 0 0 auto;
        padding: 0.2rem;
        border: 1px solid var(--profile-border);
        border-radius: 0.75rem;
        background: var(--profile-surface);
    }

    .profile-theme-options button {
        min-width: 5rem;
        padding: 0.5rem 0.8rem;
        border: 0;
        border-radius: 0.55rem;
        background: transparent;
        color: var(--profile-text);
        font: inherit;
        font-size: 0.85rem;
        font-weight: 650;
    }

    .profile-theme-options button[aria-pressed="true"] {
        background: #394665;
        color: #fff;
    }

    .profile-settings[data-theme="dark"] .profile-theme-options button[aria-pressed="true"] {
        background: #9da8ff;
        color: #101827;
    }

    .profile-logout-card .btn {
        min-width: 6rem;
    }

    @media (max-width: 767.98px) {
        .profile-settings-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .profile-settings-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (max-width: 480px) {
        .profile-account-info {
            align-items: center;
            flex-direction: column;
            text-align: center;
        }

        .profile-avatar-wrap {
            padding: 0;
            border: 0;
        }

        .profile-avatar-edit {
            right: -0.2rem;
        }

        .profile-account-email {
            justify-content: center;
        }

        .profile-avatar-actions {
            justify-content: center;
        }

        .profile-theme-card,
        .profile-logout-card {
            align-items: stretch;
            flex-direction: column;
        }

        .profile-theme-options {
            width: 100%;
        }

        .profile-theme-options button {
            flex: 1 1 50%;
        }

        .profile-logout-card .btn {
            width: 100%;
        }
    }
</style>
<?= $this->endsection() ?>

<?= $this->section('content') ?>
<section class="profile-settings" data-profile-settings data-theme="light">
    <div class="container">
        <div class="profile-settings-layout">
            <div class="profile-settings-content">
                <a class="profile-settings-back" href="<?= site_url('dashboard') ?>">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    <span>Kembali</span>
                </a>
                <header class="profile-settings-header">
                    <div>
                        <h1>Pengaturan</h1>
                        <p>Kelola akun dan pengaturan aplikasi Anda</p>
                    </div>
                    <span class="profile-save-note" role="status" data-theme-status>
                        <i class="bi bi-info-circle" aria-hidden="true"></i>
                        <span>Perubahan tampilan disimpan otomatis</span>
                    </span>
                </header>

                <section class="profile-settings-card" id="informasi-akun" aria-labelledby="profile-account-title">
                    <h2 id="profile-account-title">Informasi Akun</h2>
                    <div class="profile-account-info">
                        <div class="profile-avatar-wrap">
                            <img
                                id="preview"
                                class="profile-avatar"
                                src="<?= esc($foto, 'attr') ?>"
                                alt="Foto profil <?= esc($full_name, 'attr') ?>">
                            <form action="<?= site_url('avatar/update') ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field() ?>
                                <input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/webp" hidden>
                                <label for="foto" class="profile-avatar-edit" aria-label="Pilih foto profil" title="Pilih foto profil">
                                    <i class="bi bi-camera" aria-hidden="true"></i>
                                </label>
                                <div class="profile-avatar-actions">
                                    <button type="submit" class="btn btn-sm btn-primary" data-avatar-save hidden>Simpan foto</button>
                                </div>
                            </form>
                        </div>
                        <div class="profile-account-details">
                            <h3><?= esc($full_name) ?></h3>
                            <p class="profile-account-email">
                                <i class="bi bi-envelope" aria-hidden="true"></i>
                                <span><?= esc($email) ?></span>
                            </p>
                            <span class="profile-job-badge"><?= esc($jabatan ?: 'Jabatan belum diatur') ?></span>
                        </div>
                    </div>
                </section>

                <section class="profile-settings-card profile-theme-card" id="tampilan" aria-labelledby="profile-theme-title">
                    <div>
                        <h2 id="profile-theme-title">Tampilan</h2>
                        <p>Tema Aplikasi</p>
                        <p class="small">Pilih tema tampilan yang disukai</p>
                    </div>
                    <div class="profile-theme-options" role="group" aria-label="Pilih tema tampilan">
                        <button type="button" data-theme-option="light" aria-pressed="true">Terang</button>
                        <button type="button" data-theme-option="dark" aria-pressed="false">Gelap</button>
                    </div>
                </section>

                <section class="profile-settings-card profile-logout-card" id="logout" aria-labelledby="profile-logout-title">
                    <div>
                        <h2 id="profile-logout-title">Logout</h2>
                        <p>Logout untuk keluar dari akun Anda</p>
                    </div>
                    <a href="<?= url_to('logout') ?>" class="btn btn-primary btn-sm">Logout</a>
                </section>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const settings = document.querySelector('[data-profile-settings]');
        const themeButtons = document.querySelectorAll('[data-theme-option]');
        const themeStatus = document.querySelector('[data-theme-status] span');
        const savedTheme = localStorage.getItem('voxlapor-theme');
        const initialTheme = savedTheme === 'dark' ? 'dark' : 'light';

        function setTheme(theme) {
            settings.dataset.theme = theme;
            localStorage.setItem('voxlapor-theme', theme);
            themeButtons.forEach(function(button) {
                button.setAttribute('aria-pressed', button.dataset.themeOption === theme ? 'true' : 'false');
            });
            themeStatus.textContent = 'Perubahan tampilan disimpan otomatis';
        }

        setTheme(initialTheme);

        themeButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                setTheme(button.dataset.themeOption);
            });
        });

        const photoInput = document.getElementById('foto');
        const photoPreview = document.getElementById('preview');
        const savePhotoButton = document.querySelector('[data-avatar-save]');

        photoInput.addEventListener('change', function() {
            const file = photoInput.files[0];
            if (!file) {
                return;
            }

            photoPreview.src = URL.createObjectURL(file);
            savePhotoButton.hidden = false;
        });
    });
</script>
<?= $this->endsection() ?>
