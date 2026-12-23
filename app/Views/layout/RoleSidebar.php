<?php
$roleSidebar = strtolower((string) ($roleSidebar ?? 'admin'));
$isAdmin = $roleSidebar === 'admin';
$isPetugas = $roleSidebar === 'petugas';
$isPublic = $roleSidebar === 'public';
$roleLabel = match ($roleSidebar) {
    'admin' => 'Administrator',
    'petugas' => 'Petugas',
    'user' => 'Pengguna',
    default => 'Pengunjung',
};
$currentPath = trim((string) service('uri')->getPath(), '/');
$indexPage = trim((string) config('App')->indexPage, '/');
if ($indexPage !== '' && ($currentPath === $indexPage || str_starts_with($currentPath, $indexPage . '/'))) {
    $currentPath = trim(substr($currentPath, strlen($indexPage)), '/');
}
$displayName = $isPublic ? 'Pengunjung' : 'Pengguna';

helper('auth');
$currentUser = user();
if ($currentUser) {
    $displayName = $currentUser->full_name ?: $currentUser->username;
}

$items = match ($roleSidebar) {
    'admin' => [
        ['label' => 'Dashboard', 'url' => 'admin/dashboard', 'icon' => 'bi-speedometer2'],
        ['label' => 'Pengesahan', 'url' => 'admin/pengesahan', 'icon' => 'bi-patch-check'],
        ['label' => 'Pengguna', 'url' => 'admin/users', 'icon' => 'bi-people'],
        ['label' => 'Pengaturan', 'url' => 'admin/settings', 'icon' => 'bi-gear'],
    ],
    'petugas' => [
        ['label' => 'Beranda', 'url' => 'beranda', 'icon' => 'bi-house-door'],
        ['label' => 'Dashboard', 'url' => 'petugas/dashboard', 'icon' => 'bi-speedometer2'],
        ['label' => 'Daftar Keluhan', 'url' => 'petugas/keluhan', 'icon' => 'bi-chat-square-text'],
        ['label' => 'Ekspor', 'url' => 'ekspor/ekspor', 'icon' => 'bi-file-earmark-arrow-down'],
    ],
    'user' => [
        ['label' => 'Beranda', 'url' => 'beranda', 'icon' => 'bi-house-door'],
        ['label' => 'Dashboard', 'url' => 'user/dashboard', 'icon' => 'bi-speedometer2'],
        ['label' => 'Lapor', 'url' => 'user/lapor', 'icon' => 'bi-megaphone'],
        ['label' => 'Ekspor', 'url' => 'ekspor/ekspor', 'icon' => 'bi-file-earmark-arrow-down'],
        ['label' => 'Profil', 'url' => 'avatar/profil', 'icon' => 'bi-person'],
    ],
    default => [
        ['label' => 'Beranda', 'url' => 'beranda', 'icon' => 'bi-house-door'],
        ['label' => 'Panduan', 'url' => 'beranda#panduan', 'activeFragment' => 'panduan', 'icon' => 'bi-book'],
        ['label' => 'Tentang', 'url' => 'beranda#Tentang', 'activeFragment' => 'Tentang', 'icon' => 'bi-info-circle'],
    ],
};
?>
<style>
    :root {
        --role-sidebar-width: 5.25rem;
        --role-sidebar-expanded-width: 16.25rem;
        --role-sidebar-mobile-width: 4.5rem;
        --role-sidebar-bg: rgba(15, 23, 52, 0.36);
        --role-sidebar-text: #ffffff;
        --role-sidebar-muted: #d4dcf0;
        --role-sidebar-accent: #879cff;
    }

    body.role-sidebar-page {
        min-height: 100vh;
        margin: 0;
    }

    .role-sidebar {
        position: fixed;
        z-index: 1100;
        inset: 0.75rem auto auto 0.75rem;
        display: flex;
        box-sizing: border-box;
        width: var(--role-sidebar-width);
        height: calc(100vh - 1.5rem);
        flex-direction: column;
        padding: 0.65rem;
        overflow: visible;
        border: 1px solid rgba(255, 255, 255, 0.50);
        border-radius: 1.5rem;
        background:
            radial-gradient(ellipse at 0% 0%, rgba(108, 132, 255, 0.16), transparent 52%),
            linear-gradient(160deg, rgba(25, 38, 82, 0.36), var(--role-sidebar-bg));
        -webkit-backdrop-filter: blur(28px) saturate(165%);
        backdrop-filter: blur(28px) saturate(165%);
        color: var(--role-sidebar-text);
        text-shadow: 0 1px 3px rgba(2, 6, 23, 0.6);
        box-shadow: 0 18px 48px rgba(4, 10, 30, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.12);
        transition: width 0.5s ease 0.08s, height 0.5s ease 0.08s, box-shadow 0.5s ease, border-radius 0.5s ease;
    }

    .role-sidebar-brand-copy,
    .role-sidebar-toggle span,
    .role-sidebar-nav a span,
    .role-sidebar-footer a span {
        display: block;
        max-width: 0;
        overflow: hidden;
        opacity: 0;
        transform: translateX(-0.4rem);
        transition: max-width 0.45s ease, opacity 0.35s ease, transform 0.45s ease;
    }

    .role-sidebar.is-expanded {
        width: var(--role-sidebar-expanded-width);
        box-shadow: 0 22px 58px rgba(4, 10, 30, 0.36), inset 0 1px 0 rgba(255, 255, 255, 0.16);
        transition-delay: 0s;
    }

    .role-sidebar.is-logo-only {
        width: var(--role-sidebar-width);
        height: var(--role-sidebar-width);
        padding: 0.65rem;
        border-radius: 1.5rem;
    }

    .role-sidebar.is-logo-only > :not(.role-sidebar-brand) {
        display: none;
    }

    .role-sidebar-brand {
        position: relative;
        display: flex;
        width: 100%;
        align-items: center;
        justify-content: flex-start;
        gap: 0.75rem;
        padding: 0 0 0.85rem;
        border: 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        background: transparent;
        color: inherit;
        cursor: pointer;
        font: inherit;
        text-align: left;
        text-decoration: none;
    }

    .role-sidebar.is-logo-only .role-sidebar-brand {
        justify-content: flex-start;
        padding: 0;
        border: 0;
    }

    .role-sidebar-logo {
        display: flex;
        width: 100%;
        max-width: 3.65rem;
        height: 3.65rem;
        flex: 0 1 auto;
        align-items: center;
        justify-content: flex-start;
        gap: 0.75rem;
        padding: 0.4rem 0.45rem;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 1.15rem;
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.16), rgba(255, 255, 255, 0.04));
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12), 0 8px 22px rgba(4, 10, 30, 0.2);
        transition: max-width 0.8s ease-in-out, background-color 0.4s ease;
    }

    .role-sidebar-logo img {
        display: block;
        width: 2.6rem;
        height: 2.1rem;
        object-fit: contain;
    }

    .role-sidebar-brand-copy {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 0.15rem;
        min-width: 0;
        white-space: nowrap;
    }

    .role-sidebar-brand-copy strong {
        font-size: 1.05rem;
        letter-spacing: 0.02em;
    }

    .role-sidebar-brand-copy small {
        color: var(--role-sidebar-muted);
        font-size: 0.7rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .role-sidebar-identity {
        display: grid;
        box-sizing: border-box;
        height: 3.5rem;
        flex: 0 0 3.5rem;
        gap: 0.2rem;
        margin: 0.65rem 0.15rem;
        padding: 0.45rem 0.65rem;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.13);
        border-radius: 1rem;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.035));
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.4s ease, transform 0.4s ease;
    }

    .role-sidebar-identity span {
        color: var(--role-sidebar-muted);
        font-size: 0.7rem;
    }

    .role-sidebar-identity strong {
        overflow: hidden;
        font-size: 0.9rem;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .role-sidebar-nav {
        display: grid;
        gap: 0.45rem;
        padding-top: 0.55rem;
        transition: opacity 0.4s ease, transform 0.4s ease;
    }

    .role-sidebar-nav a,
    .role-sidebar-footer a {
        position: relative;
        display: flex;
        width: 100%;
        min-height: 3.45rem;
        align-items: center;
        justify-content: flex-start;
        gap: 0.85rem;
        margin-inline: 0;
        padding: 0.65rem 0.8rem;
        border: 1px solid transparent;
        border-radius: 1rem;
        color: var(--role-sidebar-text);
        font-size: 0.9rem;
        font-weight: 550;
        text-decoration: none;
        transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease, transform 0.18s ease;
    }

    .role-sidebar-nav a i,
    .role-sidebar-footer a i {
        width: 1.35rem;
        flex: 0 0 1.35rem;
        color: var(--role-sidebar-muted);
        font-size: 1.25rem;
        text-align: center;
    }

    .role-sidebar-nav a:hover,
    .role-sidebar-footer a:hover {
        transform: translateY(-1px);
        border-color: rgba(255, 255, 255, 0.12);
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
    }

    .role-sidebar-nav a:not([aria-current="page"]):hover,
    .role-sidebar-footer a:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .role-sidebar-nav a[aria-current="page"] {
        isolation: isolate;
        border-color: rgba(160, 176, 255, 0.3);
        background: linear-gradient(135deg, rgba(122, 145, 255, 0.34), rgba(98, 119, 228, 0.16));
        color: #fff;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12), 0 6px 18px rgba(75, 96, 211, 0.12);
    }

    .role-sidebar-nav a[aria-current="page"]::before {
        position: absolute;
        top: 50%;
        left: 0.16rem;
        width: 0.2rem;
        height: 1.25rem;
        transform: translateY(-50%);
        border-radius: 999px;
        background: #c9d2ff;
        box-shadow: 0 0 12px rgba(201, 210, 255, 0.7);
        content: "";
    }

    .role-sidebar-nav a[aria-current="page"] i {
        color: #c9d2ff;
    }

    .role-sidebar-footer {
        display: grid;
        gap: 0.45rem;
        margin-top: auto;
        padding-top: 0.85rem;
        border-top: 1px solid rgba(255, 255, 255, 0.14);
        transition: opacity 0.4s ease, transform 0.4s ease;
    }

    .role-sidebar-logout {
        color: #ffd1d5;
    }

    .role-sidebar-logout i {
        color: #ff9ba5;
    }

    .role-sidebar-register {
        border-color: rgba(135, 156, 255, 0.35) !important;
        background: rgba(114, 139, 255, 0.16);
    }

    .role-sidebar a:focus-visible,
    .role-sidebar-brand:focus-visible,
    .role-sidebar-toggle:focus-visible {
        outline: 2px solid #c9d2ff;
        outline-offset: 2px;
    }

    .role-sidebar-toggle {
        position: relative;
        display: flex;
        width: 100%;
        min-height: 3.25rem;
        align-items: center;
        justify-content: flex-start;
        gap: 0.8rem;
        margin: 0.7rem 0 0.3rem;
        padding: 0.65rem 0.8rem;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 1rem;
        background: rgba(255, 255, 255, 0.07);
        color: var(--role-sidebar-text);
        cursor: pointer;
        transition: width 0.5s ease, background-color 0.18s ease, border-color 0.18s ease, opacity 0.4s ease, transform 0.4s ease;
    }

    .role-sidebar-toggle:hover {
        border-color: rgba(255, 255, 255, 0.25);
        background: rgba(255, 255, 255, 0.14);
    }

    .role-sidebar-toggle i {
        width: 1.25rem;
        flex: 0 0 1.25rem;
        color: #c9d2ff;
        font-size: 1.05rem;
        text-align: center;
        transition: transform 0.45s ease;
    }

    .role-sidebar-toggle span {
        display: block;
        white-space: nowrap;
    }

    .role-sidebar-toggle::after,
    .role-sidebar-brand::after,
    .role-sidebar-nav a::after,
    .role-sidebar-footer a::after {
        position: absolute;
        z-index: 1050;
        top: 50%;
        left: calc(100% + 0.65rem);
        width: max-content;
        max-width: 13rem;
        padding: 0.55rem 0.75rem;
        transform: translateY(-50%) translateX(-0.2rem);
        border: 1px solid rgba(255, 255, 255, 0.50);
        border-radius: 0.75rem;
        background: rgba(31, 33, 97, 0.79);
        color: #fff;
        font-size: 0.8rem;
        font-weight: 600;
        line-height: 1.2;
        opacity: 0;
        box-shadow: 0 8px 24px rgba(4, 10, 30, 0.28);
        pointer-events: none;
        transition: opacity 0.16s ease, transform 0.16s ease;
        content: attr(data-tooltip);
    }

    .role-sidebar-toggle:hover::after,
    .role-sidebar-toggle:focus-visible::after,
    .role-sidebar-toggle:active::after,
    .role-sidebar-nav a:hover::after,
    .role-sidebar-nav a:focus-visible::after,
    .role-sidebar-nav a:active::after,
    .role-sidebar-footer a:hover::after,
    .role-sidebar-footer a:focus-visible::after,
    .role-sidebar-footer a:active::after {
        transform: translateY(-50%) translateX(0);
        opacity: 1;
    }

    .role-sidebar.is-logo-only .role-sidebar-brand:hover::after,
    .role-sidebar.is-logo-only .role-sidebar-brand:focus-visible::after {
        transform: translateY(-50%) translateX(0);
        opacity: 1;
    }

    .role-sidebar.is-expanded .role-sidebar-toggle::after,
    .role-sidebar.is-expanded .role-sidebar-nav a::after,
    .role-sidebar.is-expanded .role-sidebar-footer a::after {
        display: none;
    }

    .role-sidebar.is-restoring .role-sidebar-toggle,
    .role-sidebar.is-restoring .role-sidebar-identity,
    .role-sidebar.is-restoring .role-sidebar-nav,
    .role-sidebar.is-restoring .role-sidebar-footer {
        transform: translateY(-0.4rem);
        opacity: 0;
        pointer-events: none;
    }

    .role-sidebar.is-expanded .role-sidebar-toggle {
        width: 100%;
        justify-content: flex-start;
        padding-inline: 0.8rem;
    }

    .role-sidebar.is-expanded .role-sidebar-toggle i {
        transform: none;
    }

    .role-sidebar.is-expanded .role-sidebar-brand {
        justify-content: flex-start;
        padding-inline: 0;
    }

    .role-sidebar.is-expanded .role-sidebar-logo {
        width: 100%;
        max-width: 100%;
        flex: 0 1 auto;
        transition-delay: 0.15s;
    }

    .role-sidebar.is-expanded .role-sidebar-identity {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
    }

    .role-sidebar.is-expanded .role-sidebar-brand-copy {
        max-width: 11rem;
        opacity: 1;
        transform: translateX(0);
    }

    .role-sidebar.is-expanded .role-sidebar-nav a span,
    .role-sidebar.is-expanded .role-sidebar-footer a span,
    .role-sidebar.is-expanded .role-sidebar-toggle span {
        max-width: 14rem;
        opacity: 1;
        transform: translateX(0);
    }

    .role-sidebar.is-collapsing-to-logo .role-sidebar-brand-copy,
    .role-sidebar.is-collapsing-to-logo .role-sidebar-toggle,
    .role-sidebar.is-collapsing-to-logo .role-sidebar-identity,
    .role-sidebar.is-collapsing-to-logo .role-sidebar-nav,
    .role-sidebar.is-collapsing-to-logo .role-sidebar-footer {
        transform: translateY(-0.55rem);
        opacity: 0;
        pointer-events: none;
    }

    @media (max-width: 991.98px) {
        :root {
            --role-sidebar-width: var(--role-sidebar-mobile-width);
        }

        .role-sidebar {
            inset: 0.55rem auto auto 0.55rem;
            height: calc(100vh - 1.1rem);
            padding: 0.6rem 0.35rem;
            border-radius: 1.25rem;
        }

        .role-sidebar.is-logo-only {
            width: var(--role-sidebar-mobile-width);
            height: 5rem;
            padding: 0.6rem 0.35rem;
        }

        .role-sidebar-footer {
            padding-top: 0.75rem;
        }
    }

    @media (max-height: 520px) and (max-width: 991.98px) {
        .role-sidebar-nav a,
        .role-sidebar-footer a {
            min-height: 2.8rem;
        }

        .role-sidebar-nav {
            gap: 0.2rem;
        }
    }
</style>

<aside class="role-sidebar" id="roleSidebar" aria-label="Navigasi <?= esc($roleLabel) ?>">
    <button class="role-sidebar-brand" id="roleSidebarBrand" type="button" aria-label="Kecilkan navigasi menjadi logo" aria-expanded="true" aria-controls="roleSidebarNav" data-tooltip="Tampilkan navigasi     ">
        <span class="role-sidebar-logo">
            <img src="<?= base_url('assets/VoxLogo.svg') ?>" alt="">
            <span class="role-sidebar-brand-copy">
                <strong>VoxLapor</strong>
                <small><?= esc($roleLabel) ?></small>
            </span>
        </span>
    </button>

    <div class="role-sidebar-identity" id="roleSidebarIdentity" aria-hidden="true">
        <span>Masuk sebagai</span>
        <strong><?= esc($displayName) ?></strong>
    </div>
    
    <button class="role-sidebar-toggle" id="roleSidebarToggle" type="button" aria-label="Perluas navigasi" aria-expanded="false" aria-controls="roleSidebarNav" data-tooltip="Perluas navigasi">
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
        <span id="roleSidebarToggleLabel">Perluas navigasi</span>
    </button>
    
    <nav class="role-sidebar-nav" id="roleSidebarNav" aria-label="Menu utama">
        <?php foreach ($items as $item): ?>
            <?php
            $itemPath = trim((string) ($item['activePath'] ?? parse_url($item['url'], PHP_URL_PATH)), '/');
            $isCurrent = $itemPath === ''
                ? $currentPath === '' && empty($item['activeFragment'])
                : (($currentPath === $itemPath || str_starts_with($currentPath, $itemPath . '/')) && empty($item['activeFragment']));
            if ($isAdmin && $itemPath === 'admin/pengesahan' && str_starts_with($currentPath, 'admin/detail/')) {
                $isCurrent = true;
            } elseif ($isPetugas && $itemPath === 'petugas/keluhan' && preg_match('~^petugas/(detail|tanggap|lihat)/~', $currentPath)) {
                $isCurrent = true;
            }
            ?>
            <a href="<?= site_url($item['url']) ?>" aria-label="<?= esc($item['label'], 'attr') ?>" data-tooltip="<?= esc($item['label'], 'attr') ?>" <?= ! empty($item['activeFragment']) ? 'data-active-fragment="' . esc($item['activeFragment'], 'attr') . '"' : '' ?> <?= $isCurrent ? 'aria-current="page"' : '' ?>>
                <i class="bi <?= esc($item['icon'], 'attr') ?>" aria-hidden="true"></i>
                <span><?= esc($item['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="role-sidebar-footer">
        <?php if ($isPublic): ?>
            <a href="<?= url_to('login') ?>" aria-label="Masuk" data-tooltip="Masuk">
                <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                <span>Masuk</span>
            </a>
            <a class="role-sidebar-register" href="<?= site_url('register') ?>" aria-label="Daftar" data-tooltip="Daftar">
                <i class="bi bi-person-plus" aria-hidden="true"></i>
                <span>Daftar</span>
            </a>
        <?php else: ?>
            <a class="role-sidebar-logout" href="<?= url_to('logout') ?>" aria-label="Keluar" data-tooltip="Keluar">
                <i class="bi bi-box-arrow-left" aria-hidden="true"></i>
                <span>Keluar</span>
            </a>
        <?php endif; ?>
    </div>
</aside>

<script>
    document.body.classList.add('role-sidebar-page');

    const roleSidebar = document.getElementById('roleSidebar');
    const roleSidebarBrand = document.getElementById('roleSidebarBrand');
    const roleSidebarToggle = document.getElementById('roleSidebarToggle');
    const roleSidebarToggleLabel = document.getElementById('roleSidebarToggleLabel');
    const roleSidebarNav = document.getElementById('roleSidebarNav');
    const roleSidebarIdentity = document.getElementById('roleSidebarIdentity');
    const roleSidebarViewKey = 'voxLapor.sidebar.view';
    const roleSidebarPreviousViewKey = 'voxLapor.sidebar.previousView';
    let wasExpandedBeforeLogoOnly = false;
    let roleSidebarRestoreTimer;

    function setRoleSidebarExpanded(isExpanded) {
        roleSidebar.classList.toggle('is-expanded', isExpanded);
        roleSidebarToggle.setAttribute('aria-expanded', String(isExpanded));
        roleSidebarIdentity.setAttribute('aria-hidden', String(!isExpanded));

        const label = isExpanded ? 'Ciutkan navigasi' : 'Perluas navigasi';
        roleSidebarToggle.setAttribute('aria-label', label);
        roleSidebarToggle.setAttribute('data-tooltip', label);
        roleSidebarToggleLabel.textContent = label;
    }

    const savedRoleSidebarView = sessionStorage.getItem(roleSidebarViewKey);
    if (savedRoleSidebarView === 'logo-only') {
        wasExpandedBeforeLogoOnly = sessionStorage.getItem(roleSidebarPreviousViewKey) === 'expanded';
        setRoleSidebarExpanded(false);
        roleSidebar.classList.add('is-logo-only');
        roleSidebarBrand.setAttribute('aria-expanded', 'false');
        roleSidebarBrand.setAttribute('aria-label', 'Tampilkan navigasi');
        roleSidebarBrand.setAttribute('data-tooltip', 'Tampilkan navigasi');
        roleSidebarNav.setAttribute('aria-hidden', 'true');
    } else {
        wasExpandedBeforeLogoOnly = savedRoleSidebarView === 'expanded';
        setRoleSidebarExpanded(wasExpandedBeforeLogoOnly);
        roleSidebarBrand.setAttribute('aria-expanded', 'true');
        roleSidebarBrand.setAttribute('aria-label', 'Kecilkan navigasi menjadi logo');
        roleSidebarBrand.setAttribute('data-tooltip', 'Kecilkan navigasi menjadi logo');
        roleSidebarNav.removeAttribute('aria-hidden');
    }

    roleSidebarToggle.addEventListener('click', () => {
        const isExpanded = !roleSidebar.classList.contains('is-expanded');
        setRoleSidebarExpanded(isExpanded);
        sessionStorage.setItem(roleSidebarViewKey, isExpanded ? 'expanded' : 'rail');
    });

    function setRoleSidebarLogoOnly(isLogoOnly) {
        let label;
        window.clearTimeout(roleSidebarRestoreTimer);

        if (isLogoOnly) {
            roleSidebar.classList.remove('is-restoring');
            roleSidebar.classList.add('is-collapsing-to-logo');
            wasExpandedBeforeLogoOnly = roleSidebar.classList.contains('is-expanded');
            sessionStorage.setItem(roleSidebarPreviousViewKey, wasExpandedBeforeLogoOnly ? 'expanded' : 'rail');
            sessionStorage.setItem(roleSidebarViewKey, 'logo-only');
            roleSidebarBrand.setAttribute('aria-expanded', 'false');
            roleSidebarToggle.setAttribute('aria-expanded', 'false');
            roleSidebarIdentity.setAttribute('aria-hidden', 'true');
            roleSidebarNav.setAttribute('aria-hidden', 'true');
            label = 'Tampilkan navigasi';
            roleSidebarRestoreTimer = window.setTimeout(() => {
                roleSidebar.classList.remove('is-collapsing-to-logo');
                setRoleSidebarExpanded(false);
                roleSidebar.classList.add('is-logo-only');
            }, 260);
        } else {
            roleSidebar.classList.remove('is-logo-only');
            roleSidebar.classList.remove('is-collapsing-to-logo');
            roleSidebarNav.removeAttribute('aria-hidden');
            roleSidebar.classList.add('is-restoring');
            setRoleSidebarExpanded(wasExpandedBeforeLogoOnly);
            sessionStorage.setItem(roleSidebarViewKey, wasExpandedBeforeLogoOnly ? 'expanded' : 'rail');
            sessionStorage.removeItem(roleSidebarPreviousViewKey);
            roleSidebarBrand.setAttribute('aria-expanded', 'true');
            label = 'Kecilkan navigasi menjadi logo';
            roleSidebarRestoreTimer = window.setTimeout(() => {
                roleSidebar.classList.remove('is-restoring');
            }, 400);
        }

        roleSidebarBrand.setAttribute('aria-label', label);
        roleSidebarBrand.setAttribute('data-tooltip', label);
    }

    roleSidebarBrand.addEventListener('click', () => {
        if (roleSidebar.classList.contains('is-collapsing-to-logo')) {
            return;
        }
        setRoleSidebarLogoOnly(!roleSidebar.classList.contains('is-logo-only'));
    });

    roleSidebar.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && (roleSidebar.classList.contains('is-logo-only') || roleSidebar.classList.contains('is-collapsing-to-logo'))) {
            setRoleSidebarLogoOnly(false);
            roleSidebarBrand.focus();
        } else if (event.key === 'Escape' && roleSidebar.classList.contains('is-expanded')) {
            setRoleSidebarExpanded(false);
            sessionStorage.setItem(roleSidebarViewKey, 'rail');
            roleSidebarToggle.focus();
        }
    });

    function updateRoleSidebarActiveFragment() {
        const fragment = decodeURIComponent(window.location.hash.slice(1));
        if (!fragment) {
            return;
        }

        const activeLink = Array.from(roleSidebarNav.querySelectorAll('[data-active-fragment]'))
            .find((link) => link.dataset.activeFragment === fragment);

        if (activeLink) {
            roleSidebarNav.querySelectorAll('[aria-current="page"]').forEach((link) => {
                link.removeAttribute('aria-current');
            });
            activeLink.setAttribute('aria-current', 'page');
        }
    }

    window.addEventListener('hashchange', updateRoleSidebarActiveFragment);
    updateRoleSidebarActiveFragment();
</script>
