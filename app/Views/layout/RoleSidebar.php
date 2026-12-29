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
        ['label' => 'Pengguna', 'url' => 'admin/users', 'icon' => 'bi-people'],
        ['label' => 'Pengaturan', 'url' => 'admin/settings', 'icon' => 'bi-gear'],
        ['label' => 'Ekspor', 'url' => 'ekspor', 'icon' => 'bi-file-earmark-arrow-down'],
        ['label' => 'Profil', 'url' => 'avatar/profil', 'icon' => 'bi-person'],
    ],
    'petugas' => [
        ['label' => 'Beranda', 'url' => 'beranda', 'icon' => 'bi-house-door'],
        ['label' => 'Dashboard', 'url' => 'petugas/dashboard', 'icon' => 'bi-speedometer2'],
        ['label' => 'Daftar Keluhan', 'url' => 'petugas/keluhan', 'icon' => 'bi-chat-square-text'],
        ['label' => 'Ekspor', 'url' => 'ekspor', 'icon' => 'bi-file-earmark-arrow-down'],
    ],
    'user' => [
        ['label' => 'Beranda', 'url' => 'beranda', 'icon' => 'bi-house-door'],
        ['label' => 'Dashboard', 'url' => 'user/dashboard', 'icon' => 'bi-speedometer2'],
        ['label' => 'Lapor', 'url' => 'user/lapor', 'icon' => 'bi-megaphone'],
        ['label' => 'Ekspor', 'url' => 'ekspor', 'icon' => 'bi-file-earmark-arrow-down'],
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
:root{--role-sidebar-width:5.25rem;--role-sidebar-expanded-width:16.25rem;--role-sidebar-mobile-width:4.5rem;--role-sidebar-text:#fff}
body.role-sidebar-page{min-height:100vh;margin:0}
.role-sidebar{position:fixed;z-index:1100;inset:.75rem auto auto .75rem;display:flex;box-sizing:border-box;width:var(--role-sidebar-width);height:calc(100vh - 1.5rem);flex-direction:column;padding:.65rem;border:1px solid;border-radius:1.5rem;background:radial-gradient(ellipse at 0 0,rgba(252,148,6,.15),transparent 55%),var(--role-sidebar-bg,rgba(18,20,26,.55));color:var(--role-sidebar-text);text-shadow:0 1px 3px rgba(0,0,0,.55);box-shadow:0 18px 48px rgba(0,0,0,.35),inset 0 1px 0 rgba(255,255,255,.15)}
.role-sidebar.is-expanded{width:var(--role-sidebar-expanded-width)}
.role-sidebar.is-logo-only{width:var(--role-sidebar-width);height:var(--role-sidebar-width)}
.role-sidebar.is-logo-only>:not(.role-sidebar-brand){display:none}
.role-sidebar-brand{position:relative;display:flex;width:100%;padding:0 0 .85rem;border:0;border-bottom:1px solid rgba(255,255,255,.16);background:transparent;color:inherit;cursor:pointer;font:inherit;text-align:left}
.role-sidebar.is-logo-only .role-sidebar-brand{padding:0;border:0}
.role-sidebar-logo{display:flex;width:100%;max-width:3.65rem;height:3.65rem;align-items:center;gap:.75rem;padding:.4rem .45rem;overflow:hidden;border:1px solid rgba(255,255,255,.25);border-radius:1.15rem;background:rgba(255,255,255,.08);transition:max-width .8s ease-in-out}
.role-sidebar.is-expanded .role-sidebar-logo{max-width:100%}
.role-sidebar-logo img{width:2.6rem;height:2.1rem;object-fit:contain}
.role-sidebar-brand-copy{display:grid;gap:.15rem;white-space:nowrap}
.role-sidebar-brand-copy small{color:#FC9406;font-size:.7rem;font-weight:600;text-transform:uppercase}
.role-sidebar-brand-copy,.role-sidebar-toggle span,.role-sidebar-nav a span,.role-sidebar-footer a span{max-width:0;overflow:hidden;opacity:0;transition:max-width .45s,opacity .35s}
.role-sidebar.is-expanded :is(.role-sidebar-brand-copy,.role-sidebar-toggle span,.role-sidebar-nav a span,.role-sidebar-footer a span){max-width:14rem;opacity:1}
.role-sidebar-identity{display:grid;box-sizing:border-box;flex:0 0 3.5rem;margin:.65rem .15rem;padding:.45rem .65rem;overflow:hidden;border:1px solid rgba(255,255,255,.16);border-radius:1rem;opacity:0;transition:opacity .4s}
.role-sidebar.is-expanded .role-sidebar-identity{opacity:1}
.role-sidebar-identity span{font-size:.7rem}
.role-sidebar-identity strong{overflow:hidden;font-size:.9rem;text-overflow:ellipsis;white-space:nowrap}
.role-sidebar-nav{display:grid;gap:.45rem;padding-top:.55rem}
.role-sidebar-footer{display:grid;gap:.45rem;margin-top:auto;padding-top:.85rem;border-top:1px solid rgba(255,255,255,.16)}
.role-sidebar-nav a,.role-sidebar-footer a,.role-sidebar-toggle{position:relative;display:flex;box-sizing:border-box;width:100%;min-height:3.45rem;align-items:center;gap:.85rem;padding:.65rem .8rem;border:1px solid transparent;border-radius:1rem;color:#fff;font-size:.9rem;text-decoration:none;cursor:pointer}
.role-sidebar-toggle{min-height:3.25rem;margin:.7rem 0 .3rem;border-color:rgba(255,255,255,.16);background:rgba(255,255,255,.08)}
.role-sidebar-toggle span{white-space:nowrap}
.role-sidebar-nav a i,.role-sidebar-footer a i,.role-sidebar-toggle i{width:1.35rem;flex:0 0 1.35rem;font-size:1.25rem;text-align:center}
.role-sidebar-toggle i,.role-sidebar-nav a:hover i,.role-sidebar-nav a[aria-current="page"] i{color:#FC9406}
.role-sidebar-nav a[aria-current="page"]::before{content:"";position:absolute;left:.16rem;top:calc(50% - .65rem);width:.22rem;height:1.3rem;border-radius:9px;background:#FC9406;box-shadow:0 0 12px #FC9406}
.role-sidebar-footer a:hover{background:rgba(252,148,6,.12);border-color:rgba(252,148,6,.35)}
.role-sidebar-logout,.role-sidebar-logout i{color:#fca5a5!important}
.role-sidebar-logout:hover{background:rgba(239,68,68,.16)!important;border-color:rgba(239,68,68,.45)!important}
.role-sidebar-register{background:rgba(252,148,6,.16);border-color:rgba(252,148,6,.45)!important}
.role-sidebar a:focus-visible,.role-sidebar button:focus-visible{outline:2px solid #FC9406;outline-offset:2px}
.role-sidebar-toggle::after,.role-sidebar-brand::after,.role-sidebar-nav a::after,.role-sidebar-footer a::after{content:attr(data-tooltip);position:absolute;z-index:1050;top:50%;left:calc(100% + .65rem);width:max-content;max-width:13rem;padding:.55rem .75rem;transform:translateY(-50%);border:1px solid rgba(252,148,6,.45);border-radius:.75rem;background:rgba(22,24,30,.9);color:#fff;font-size:.8rem;font-weight:600;opacity:0;pointer-events:none;transition:opacity .16s}
:is(.role-sidebar-toggle,.role-sidebar-nav a,.role-sidebar-footer a):is(:hover,:focus-visible,:active)::after,.role-sidebar.is-logo-only .role-sidebar-brand:is(:hover,:focus-visible)::after{opacity:1}
.role-sidebar.is-expanded :is(.role-sidebar-toggle,.role-sidebar-nav a,.role-sidebar-footer a)::after{display:none}
.role-sidebar:is(.is-restoring,.is-collapsing-to-logo) :is(.role-sidebar-toggle,.role-sidebar-identity),.role-sidebar.is-collapsing-to-logo .role-sidebar-brand-copy{opacity:0;pointer-events:none}
@media (max-width:991.98px){:root{--role-sidebar-width:var(--role-sidebar-mobile-width)}.role-sidebar{inset:.55rem auto auto .55rem;height:calc(100vh - 1.1rem);padding:.6rem .35rem}.role-sidebar.is-logo-only{height:5rem}}
@media (max-height:520px) and (max-width:991.98px){.role-sidebar-nav a,.role-sidebar-footer a{min-height:2.8rem}.role-sidebar-nav{gap:.2rem}}

/* ===== Dark Glassmorphism ===== */
:root {
    --role-sidebar-bg: rgba(18, 20, 26, 0.55);
    --role-sidebar-muted: #ffffff;
    --rs-spring: cubic-bezier(.34, 1.56, .64, 1);
}

/* 1. Dynamic Island: min-width/height menahan pantulan agar tidak terlalu kecil */
.role-sidebar {
    min-width: var(--role-sidebar-width);
    min-height: var(--role-sidebar-width);
    border-color: rgba(255, 255, 255, 0.25);
    -webkit-backdrop-filter: blur(16px);
    backdrop-filter: blur(16px);
    transition: width .6s var(--rs-spring), height .7s cubic-bezier(.34, 1.25, .5, 1),
        border-radius .5s ease, box-shadow .5s ease,
        transform .45s cubic-bezier(.22, 1, .36, 1), visibility 0s;
}

/* 2. Accordion fold / unfurl */
@keyframes rs-unfurl {
    from { opacity: 0; transform: perspective(600px) rotateX(-90deg); }
    to   { opacity: 1; transform: perspective(600px) rotateX(0); }
}
.role-sidebar-nav a,
.role-sidebar-footer a { transform-origin: top center; }

.role-sidebar.is-unfurling .role-sidebar-nav,
.role-sidebar.is-unfurling .role-sidebar-footer,
.role-sidebar.is-collapsing-to-logo .role-sidebar-nav,
.role-sidebar.is-collapsing-to-logo .role-sidebar-footer {
    opacity: 1;
    transform: none;
    transition: none;
}
.role-sidebar.is-unfurling .role-sidebar-nav a,
.role-sidebar.is-unfurling .role-sidebar-footer a {
    animation: rs-unfurl .55s var(--rs-spring) both;
    animation-delay: calc(120ms + var(--i) * 70ms);
}
.role-sidebar.is-collapsing-to-logo .role-sidebar-nav a,
.role-sidebar.is-collapsing-to-logo .role-sidebar-footer a {
    opacity: 0;
    transform: perspective(600px) rotateX(-90deg);
    transition: transform .17s ease-in, opacity .17s ease-in;
    transition-delay: calc(var(--i-rev) * 14ms);
}

/* 3. Dock magnification (mode rail). --mag bernilai 0 sampai 1 */
.role-sidebar:not(.is-expanded) :is(.role-sidebar-nav, .role-sidebar-footer) a i {
    transform: translateX(calc(var(--mag, 0) * 6px)) scale(calc(1 + var(--mag, 0) * .22));
    filter: drop-shadow(0 0 8px rgba(252, 148, 6, var(--mag, 0)));
    transition: transform .3s var(--rs-spring), filter .2s ease, color .2s ease;
}
.role-sidebar:not(.is-expanded) :is(.role-sidebar-nav, .role-sidebar-footer) a:focus-visible i { --mag: 1; }

/* 4. Sliding glass pill */
.role-sidebar-nav { position: relative; }
.sliding-glass-bg {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 0;
    border: 1px solid rgba(252, 148, 6, .6);
    border-radius: 1rem;
    background: linear-gradient(135deg, rgba(252, 148, 6, .34), rgba(252, 148, 6, .12));
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, .2), 0 6px 18px rgba(252, 148, 6, .2);
    opacity: 0;
    pointer-events: none;
}
.sliding-glass-bg.is-ready {
    transition: transform .45s cubic-bezier(.34, 1.3, .5, 1), height .3s ease, opacity .2s ease;
}
/* latar hover/aktif lama diganti oleh pill */
.role-sidebar .role-sidebar-nav a,
.role-sidebar .role-sidebar-nav a:hover,
.role-sidebar .role-sidebar-nav a[aria-current="page"] {
    border-color: transparent;
    background: transparent;
    box-shadow: none;
}
.role-sidebar-nav a:hover { transform: none; }

/* 5. Auto-hide & edge peek */
.role-sidebar.is-hidden {
    visibility: hidden;
    transform: translateX(-115%);
    transition: transform .45s cubic-bezier(.22, 1, .36, 1), visibility 0s .45s;
}
.sidebar-peek-handle {
    position: fixed;
    z-index: 1101;
    top: 50%;
    left: 0;
    width: 1.5rem;
    height: 4.5rem;
    padding: 0;
    border: 1px solid rgba(255, 255, 255, .25);
    border-left: 0;
    border-radius: 0 1rem 1rem 0;
    background: rgba(18, 20, 26, .55);
    -webkit-backdrop-filter: blur(16px);
    backdrop-filter: blur(16px);
    color: #FC9406;
    cursor: pointer;
    visibility: hidden;
    transform: translate(-100%, -50%);
    transition: transform .3s ease, visibility 0s .3s;
}
.sidebar-peek-handle.is-visible {
    visibility: visible;
    transform: translate(0, -50%);
    transition: transform .3s ease;
}
.sidebar-peek-handle:focus-visible { outline: 2px solid #FC9406; outline-offset: 2px; }

/* ===== Tampilan kaca seragam ===== */
.role-sidebar-logo,.role-sidebar-identity,.role-sidebar-toggle,.role-sidebar-footer a,.sidebar-peek-handle{
    border:1px solid rgba(255,255,255,.25);
    background:linear-gradient(145deg,rgba(255,255,255,.16),rgba(255,255,255,.03));
    box-shadow:inset 0 1px 0 rgba(255,255,255,.22),0 6px 16px rgba(0,0,0,.2);
}
.role-sidebar-footer a.role-sidebar-register{background:rgba(252,148,6,.2)}
.role-sidebar-toggle{transition:background-color .25s,border-color .25s}
.role-sidebar-toggle:hover{border-color:#FC9406;background:rgba(252,148,6,.18)}
.role-sidebar-toggle i{transition:transform .5s var(--rs-spring)}
.role-sidebar.is-expanded .role-sidebar-toggle i{transform:rotate(180deg)}
.role-sidebar-footer a{transition:background-color .25s,border-color .25s}
.role-sidebar-nav a::after,.role-sidebar-footer a::after,.role-sidebar-toggle::after,.role-sidebar-brand::after{
    border-color:rgba(255,255,255,.25);
    -webkit-backdrop-filter:blur(16px);backdrop-filter:blur(16px);
    background:rgba(18,20,26,.75);
    transform:translate(-.5rem,-50%);
    transition:opacity .25s,transform .35s var(--rs-spring);
}
.role-sidebar :is(a,button):is(:hover,:focus-visible)::after{transform:translate(0,-50%)}

/* Animasi 1: cahaya kaca mengikuti kursor */
.role-sidebar::before{
    content:"";position:absolute;inset:0;border-radius:inherit;pointer-events:none;
    background:radial-gradient(9rem circle at var(--mx,50%) var(--my,0),rgba(255,255,255,.2),rgba(252,148,6,.1) 45%,transparent 70%);
    opacity:0;transition:opacity .4s;
}
.role-sidebar:hover::before{opacity:1}

/* Animasi 2: kilau menyapu saat sidebar muncul */
@keyframes rs-sheen{from{background-position:130% 0}to{background-position:-30% 0}}
.role-sidebar:not(.is-hidden)::after{
    content:"";position:absolute;inset:0;border-radius:inherit;pointer-events:none;
    background:linear-gradient(115deg,transparent 35%,rgba(255,255,255,.28) 50%,transparent 65%) 130% 0/250% 100% no-repeat;
    animation:rs-sheen 1.1s ease-out .2s;
}

/* Animasi 3: riak saat diklik */
@keyframes rs-ripple{from{opacity:.8;transform:scale(.2)}to{opacity:0;transform:scale(3)}}
.rs-ripple{
    position:absolute;width:3rem;height:3rem;margin:-1.5rem;border-radius:50%;opacity:0;pointer-events:none;
    border:1px solid rgba(255,255,255,.6);
    background:radial-gradient(circle,rgba(252,148,6,.55),transparent 70%);
    animation:rs-ripple .6s ease-out;
}


/* ===== Kaca lebih dalam ===== */
.role-sidebar{
    -webkit-backdrop-filter:blur(20px) saturate(180%);backdrop-filter:blur(20px) saturate(180%);
    background:
        radial-gradient(circle,rgba(252,148,6,.28),transparent 65%) 0 0/18rem 18rem no-repeat,
        radial-gradient(circle,rgba(255,255,255,.14),transparent 65%) 100% 100%/16rem 16rem no-repeat,
        linear-gradient(160deg,rgba(255,255,255,.1),transparent 30%),
        rgba(18,20,26,.5);
    box-shadow:0 24px 60px rgba(0,0,0,.4),0 0 0 1px rgba(0,0,0,.18),
        inset 0 1px 1px rgba(255,255,255,.5),inset 1px 0 1px rgba(255,255,255,.18),
        inset 0 -1px 1px rgba(252,148,6,.45);
    /* 4. aurora bergerak pelan di dalam kaca */
    animation:rs-aurora 12s ease-in-out infinite alternate;
}
@keyframes rs-aurora{to{background-position:100% 100%,0 0,0 0,0 0}}

/* 5. pill melentur seperti cairan saat berpindah */
@keyframes rs-liquid{40%{scale:.94 1.22}70%{scale:1.03 .94}}
.sliding-glass-bg.is-liquid{animation:rs-liquid .5s ease-out}

/* 6. ikon bergoyang saat di-hover (mode lebar) */
@keyframes rs-wiggle{30%{rotate:-14deg}60%{rotate:10deg}80%{rotate:-4deg}}
.role-sidebar.is-expanded a:hover i{animation:rs-wiggle .55s ease-out}

/* 7. pita panah berdenyut */
@keyframes rs-pulse{50%{box-shadow:0 0 22px 4px rgba(252,148,6,.6),inset 0 1px 0 rgba(255,255,255,.3)}}
.sidebar-peek-handle.is-visible{animation:rs-pulse 2s ease-in-out infinite}

/* ===== Kaca bening (tanpa dark glass) ===== */
.role-sidebar{
    -webkit-backdrop-filter:blur(12px) saturate(180%);backdrop-filter:blur(12px) saturate(180%);
    background:
        radial-gradient(circle,rgba(252,148,6,.22),transparent 65%) 0 0/18rem 18rem no-repeat,
        radial-gradient(circle,rgba(255,255,255,.2),transparent 65%) 100% 100%/16rem 16rem no-repeat,
        linear-gradient(160deg,rgba(255,255,255,.2),rgba(255,255,255,.04) 45%),
        rgba(255,255,255,.06);
    border-color:rgba(255,255,255,.55);
    box-shadow:0 16px 40px rgba(0,0,0,.18),inset 0 1px 1px rgba(255,255,255,.8),
        inset 1px 0 1px rgba(255,255,255,.35),inset 0 -1px 1px rgba(252,148,6,.5);
    text-shadow:0 1px 2px rgba(0,0,0,.65),0 0 8px rgba(0,0,0,.35);
}
.role-sidebar i{filter:drop-shadow(0 1px 2px rgba(0,0,0,.6))}
.role-sidebar-nav a::after,.role-sidebar-footer a::after,.role-sidebar-toggle::after,.role-sidebar-brand::after,
.sidebar-peek-handle{
    background:rgba(255,255,255,.14);
    border-color:rgba(255,255,255,.55);
    -webkit-backdrop-filter:blur(12px) saturate(180%);backdrop-filter:blur(12px) saturate(180%);
}
.role-sidebar-brand-copy small{color:#ffb445}
</style>

<aside class="role-sidebar" id="roleSidebar" aria-label="Navigasi <?= esc($roleLabel) ?>">
    <button class="role-sidebar-brand" id="roleSidebarBrand" type="button" aria-label="Kecilkan navigasi menjadi logo" aria-expanded="true" aria-controls="roleSidebarNav" data-tooltip="Tampilkan navigasi">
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
        <span class="sliding-glass-bg" aria-hidden="true"></span>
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

<button class="sidebar-peek-handle" id="sidebarPeekHandle" type="button" aria-label="Tampilkan sidebar" aria-controls="roleSidebar">
    <i class="bi bi-chevron-right" aria-hidden="true"></i>
</button>

<script>
    document.body.classList.add('role-sidebar-page');
    const $id = (id) => document.getElementById(id);
    const roleSidebar = $id('roleSidebar');
    const roleSidebarBrand = $id('roleSidebarBrand');
    const roleSidebarToggle = $id('roleSidebarToggle');
    const roleSidebarToggleLabel = $id('roleSidebarToggleLabel');
    const roleSidebarNav = $id('roleSidebarNav');
    const roleSidebarIdentity = $id('roleSidebarIdentity');
    const roleSidebarViewKey = 'voxLapor.sidebar.view';
    const roleSidebarPreviousViewKey = 'voxLapor.sidebar.previousView';
    const roleSidebarVisibilityKey = 'voxLapor.sidebar.visibility';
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
    function setBrandState(isOpen) {
        const label = isOpen ? 'Kecilkan navigasi menjadi logo' : 'Tampilkan navigasi';
        roleSidebarBrand.setAttribute('aria-expanded', String(isOpen));
        roleSidebarBrand.setAttribute('aria-label', label);
        roleSidebarBrand.setAttribute('data-tooltip', label);
        if (isOpen) {
            roleSidebarNav.removeAttribute('aria-hidden');
        } else {
            roleSidebarNav.setAttribute('aria-hidden', 'true');
        }
    }

    const savedRoleSidebarView = sessionStorage.getItem(roleSidebarViewKey);
    if (savedRoleSidebarView === 'logo-only') {
        wasExpandedBeforeLogoOnly = sessionStorage.getItem(roleSidebarPreviousViewKey) === 'expanded';
        setRoleSidebarExpanded(false);
        roleSidebar.classList.add('is-logo-only');
        setBrandState(false);
    } else {
        wasExpandedBeforeLogoOnly = savedRoleSidebarView === 'expanded';
        setRoleSidebarExpanded(wasExpandedBeforeLogoOnly);
        setBrandState(true);
    }

    roleSidebarToggle.addEventListener('click', () => {
        const isExpanded = !roleSidebar.classList.contains('is-expanded');
        setRoleSidebarExpanded(isExpanded);
        sessionStorage.setItem(roleSidebarViewKey, isExpanded ? 'expanded' : 'rail');
    });

    function setRoleSidebarLogoOnly(isLogoOnly) {
        window.clearTimeout(roleSidebarRestoreTimer);
        setBrandState(!isLogoOnly);
        if (isLogoOnly) {
            roleSidebar.classList.remove('is-restoring', 'is-unfurling');
            roleSidebar.classList.add('is-collapsing-to-logo');
            wasExpandedBeforeLogoOnly = roleSidebar.classList.contains('is-expanded');
            sessionStorage.setItem(roleSidebarPreviousViewKey, wasExpandedBeforeLogoOnly ? 'expanded' : 'rail');
            sessionStorage.setItem(roleSidebarViewKey, 'logo-only');
            roleSidebarToggle.setAttribute('aria-expanded', 'false');
            roleSidebarIdentity.setAttribute('aria-hidden', 'true');
            roleSidebarRestoreTimer = window.setTimeout(() => {
                roleSidebar.classList.remove('is-collapsing-to-logo');
                setRoleSidebarExpanded(false);
                roleSidebar.classList.add('is-logo-only');
            }, 260);
        } else {
            roleSidebar.classList.remove('is-logo-only', 'is-collapsing-to-logo');
            roleSidebar.classList.add('is-restoring');
            setRoleSidebarExpanded(wasExpandedBeforeLogoOnly);
            sessionStorage.setItem(roleSidebarViewKey, wasExpandedBeforeLogoOnly ? 'expanded' : 'rail');
            sessionStorage.removeItem(roleSidebarPreviousViewKey);
            unfurlRoleSidebar();
            roleSidebarRestoreTimer = window.setTimeout(() => {
                roleSidebar.classList.remove('is-restoring');
            }, 400);
        }
    }

    roleSidebarBrand.addEventListener('click', () => {
        if (!roleSidebar.classList.contains('is-collapsing-to-logo')) {
            setRoleSidebarLogoOnly(!roleSidebar.classList.contains('is-logo-only'));
        }
    });
    roleSidebar.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }
        if (roleSidebar.classList.contains('is-logo-only') || roleSidebar.classList.contains('is-collapsing-to-logo')) {
            setRoleSidebarLogoOnly(false);
            roleSidebarBrand.focus();
        } else if (roleSidebar.classList.contains('is-expanded')) {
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
            roleSidebarNav.querySelectorAll('[aria-current="page"]').forEach((link) => link.removeAttribute('aria-current'));
            activeLink.setAttribute('aria-current', 'page');
        }
    }
    window.addEventListener('hashchange', updateRoleSidebarActiveFragment);
    updateRoleSidebarActiveFragment();

    // ===== Urutan item untuk accordion =====
    const roleSidebarLinks = roleSidebar.querySelectorAll('.role-sidebar-nav a, .role-sidebar-footer a');
    roleSidebarLinks.forEach((link, i) => {
        link.style.setProperty('--i', i);
        link.style.setProperty('--i-rev', roleSidebarLinks.length - 1 - i);
    });

    let roleSidebarUnfurlTimer;
    function unfurlRoleSidebar() {
        window.clearTimeout(roleSidebarUnfurlTimer);
        roleSidebar.classList.add('is-unfurling');
        roleSidebarUnfurlTimer = window.setTimeout(() => {
            roleSidebar.classList.remove('is-unfurling');
        }, 700 + roleSidebarLinks.length * 70);
    }

    // ===== Dock magnification =====
    function resetMagnification() {
        roleSidebarLinks.forEach((link) => link.querySelector('i').style.removeProperty('--mag'));
    }
    roleSidebar.addEventListener('pointermove', (event) => {
        if (event.pointerType !== 'mouse' || roleSidebar.classList.contains('is-expanded')) {
            resetMagnification();
            return;
        }
        roleSidebarLinks.forEach((link) => {
            const box = link.getBoundingClientRect();
            const distance = Math.abs(event.clientY - (box.top + box.height / 2));
            link.querySelector('i').style.setProperty('--mag', Math.max(0, 1 - distance / 80).toFixed(2));
        });
    });
    roleSidebar.addEventListener('pointerleave', resetMagnification);

    // ===== Sliding glass pill =====
    const glassPill = roleSidebarNav.querySelector('.sliding-glass-bg');
    function moveGlassPill(target) {
        const link = target || roleSidebarNav.querySelector('a[aria-current="page"]');
        if (!link || !link.offsetHeight) {
            glassPill.style.opacity = '0';
            return;
        }
        glassPill.style.height = link.offsetHeight + 'px';
        glassPill.style.transform = `translateY(${link.offsetTop}px)`;
        glassPill.style.opacity = '1';
    }
    roleSidebarNav.querySelectorAll('a').forEach((link) => {
        link.addEventListener('mouseenter', () => moveGlassPill(link));
        link.addEventListener('focus', () => moveGlassPill(link));
        link.addEventListener('blur', () => moveGlassPill());
    });
    roleSidebarNav.addEventListener('mouseleave', () => moveGlassPill());
    window.addEventListener('hashchange', () => moveGlassPill());
    new ResizeObserver(() => moveGlassPill()).observe(roleSidebarNav);
    moveGlassPill();
    requestAnimationFrame(() => requestAnimationFrame(() => glassPill.classList.add('is-ready')));

    // ===== Auto-hide & edge peek =====
    const canHover = window.matchMedia('(hover: hover)');
    const scrollPositions = new WeakMap([[document, window.scrollY]]);
    const peekHandle = $id('sidebarPeekHandle');
    if (sessionStorage.getItem(roleSidebarVisibilityKey) === 'hidden') {
        roleSidebar.classList.add('is-hidden');
        peekHandle.classList.add('is-visible');
    }
    let idleTimer;

    function restartIdleTimer() {
        window.clearTimeout(idleTimer);
        idleTimer = window.setTimeout(hideRoleSidebar, 4000);
    }
    function hideRoleSidebar() {
        // jangan sembunyikan saat sedang dipakai
        if ((canHover.matches && roleSidebar.matches(':hover')) || roleSidebar.querySelector(':focus-visible')) {
            restartIdleTimer();
            return;
        }
        roleSidebar.classList.add('is-hidden');
        peekHandle.classList.add('is-visible');
        sessionStorage.setItem(roleSidebarVisibilityKey, 'hidden');
    }
    function showRoleSidebar() {
        roleSidebar.classList.remove('is-hidden');
        peekHandle.classList.remove('is-visible');
        sessionStorage.removeItem(roleSidebarVisibilityKey);
        restartIdleTimer();
    }

    peekHandle.addEventListener('click', (event) => {
        showRoleSidebar();
        if (event.detail === 0) { // diaktifkan lewat keyboard
            roleSidebarBrand.focus();
        }
    });
    document.addEventListener('scroll', (event) => {
        const target = event.target;
        if (target !== document && roleSidebar.contains(target)) {
            return;
        }
        const position = target === document ? window.scrollY : target.scrollTop;
        const change = position - (scrollPositions.get(target) ?? 0);
        if (Math.abs(change) < 6) {
            return;
        }
        scrollPositions.set(target, position);
        if (change > 0) {
            hideRoleSidebar();
        } else {
            showRoleSidebar();
        }
    }, { capture: true, passive: true });

    document.addEventListener('pointermove', (event) => {
        if (event.pointerType === 'mouse' && event.clientX <= 12) {
            showRoleSidebar();
        } else if (!roleSidebar.classList.contains('is-hidden')) {
            restartIdleTimer();
        }
    }, { passive: true });

    ['pointerdown', 'keydown'].forEach((type) => {
        document.addEventListener(type, () => {
            if (!roleSidebar.classList.contains('is-hidden')) {
                restartIdleTimer();
            }
        }, { passive: true });
    });
    restartIdleTimer();

    // Cahaya mengikuti kursor dan riak klik
    function localPoint(event) {
        const box = roleSidebar.getBoundingClientRect();
        return [event.clientX - box.left - 1, event.clientY - box.top - 1];
    }
    roleSidebar.addEventListener('pointermove', (event) => {
        const [x, y] = localPoint(event);
        roleSidebar.style.setProperty('--mx', x + 'px');
        roleSidebar.style.setProperty('--my', y + 'px');
    });
    roleSidebar.addEventListener('pointerdown', (event) => {
        const [x, y] = localPoint(event);
        const ripple = document.createElement('span');
        ripple.className = 'rs-ripple';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        roleSidebar.append(ripple);
        window.setTimeout(() => ripple.remove(), 600);
    });

    // Pill melentur setiap pindah ke menu lain
    let lastPillTarget = '';
    new MutationObserver(() => {
        const target = glassPill.style.transform;
        if (target === lastPillTarget) {
            return;
        }
        lastPillTarget = target;
        glassPill.classList.remove('is-liquid');
        void glassPill.offsetWidth; // mulai ulang animasi
        glassPill.classList.add('is-liquid');
    }).observe(glassPill, { attributes: true, attributeFilter: ['style'] });

    let pageMain;
    let currentPage = window.location.pathname + window.location.search;
    let activePageController = new AbortController();
    let navigationController;

    function replacePageStyles(nextDocument) {
        const findMarker = (head, marker) => Array.from(head.childNodes)
            .find((node) => node.nodeType === Node.COMMENT_NODE && node.nodeValue.trim() === marker);
        const currentStart = findMarker(document.head, 'page-styles-start');
        const currentEnd = findMarker(document.head, 'page-styles-end');
        const nextStart = findMarker(nextDocument.head, 'page-styles-start');
        const nextEnd = findMarker(nextDocument.head, 'page-styles-end');
        if (!currentStart || !currentEnd || !nextStart || !nextEnd) {
            return false;
        }

        while (currentStart.nextSibling && currentStart.nextSibling !== currentEnd) {
            currentStart.nextSibling.remove();
        }
        for (let node = nextStart.nextSibling; node && node !== nextEnd; node = node.nextSibling) {
            currentEnd.before(node.cloneNode(true));
        }
        return true;
    }

    function trackPageListeners() {
        const readyCallbacks = [];
        const originalDocumentAdd = document.addEventListener;
        const originalWindowAdd = window.addEventListener;
        const signal = activePageController.signal;

        function addTrackedListener(original, target) {
            return function (type, listener, options) {
                if (type === 'DOMContentLoaded') {
                    readyCallbacks.push(() => {
                        if (typeof listener === 'function') {
                            listener.call(target, new Event(type));
                        } else {
                            listener.handleEvent(new Event(type));
                        }
                    });
                    return;
                }
                const trackedOptions = typeof options === 'boolean'
                    ? { capture: options, signal }
                    : { ...(options || {}), signal: options && options.signal ? options.signal : signal };
                return original.call(target, type, listener, trackedOptions);
            };
        }

        document.addEventListener = addTrackedListener(originalDocumentAdd, document);
        window.addEventListener = addTrackedListener(originalWindowAdd, window);
        return () => {
            document.addEventListener = originalDocumentAdd;
            window.addEventListener = originalWindowAdd;
            readyCallbacks.forEach((callback) => callback());
        };
    }

    function activatePageScripts(main) {
        const scripts = Array.from(main.querySelectorAll('script'));
        const finishTracking = trackPageListeners();
        const functionNames = (code) => Array.from(code.matchAll(/(?:^|\n)\s*function\s+([\w$]+)\s*\(/g))
            .map((match) => match[1]);

        return scripts.reduce((pending, oldScript) => pending.then(() => new Promise((resolve, reject) => {
            const script = document.createElement('script');
            Array.from(oldScript.attributes).forEach((attribute) => script.setAttribute(attribute.name, attribute.value));
            if (!oldScript.src && (!oldScript.type || /^(text|application)\/(javascript|ecmascript)$/i.test(oldScript.type))) {
                const exposedFunctions = functionNames(oldScript.textContent)
                    .map((name) => `if (typeof ${name} === 'function') window.${name} = ${name};`)
                    .join('\n');
                script.textContent = `(function(){\n${oldScript.textContent}\n${exposedFunctions}\n}).call(window);`;
                oldScript.replaceWith(script);
                resolve();
                return;
            }
            if (oldScript.src) {
                script.async = false;
                script.addEventListener('load', resolve, { once: true });
                script.addEventListener('error', () => reject(new Error(`Gagal memuat script: ${oldScript.src}`)), { once: true });
            }
            oldScript.replaceWith(script);
            if (!oldScript.src) {
                resolve();
            }
        })), Promise.resolve()).then(finishTracking, (error) => {
            finishTracking();
            throw error;
        });
    }

    function updateActiveMenu() {
        const currentUrl = new URL(window.location.href);
        const links = Array.from(roleSidebarNav.querySelectorAll('a[href]'));
        links.forEach((link) => link.removeAttribute('aria-current'));
        let activeLink = links
            .filter((link) => {
                const linkUrl = new URL(link.href);
                return linkUrl.origin === currentUrl.origin &&
                    (currentUrl.pathname === linkUrl.pathname || currentUrl.pathname.startsWith(linkUrl.pathname + '/'));
            })
            .sort((a, b) => new URL(b.href).pathname.length - new URL(a.href).pathname.length)[0];

        if (!activeLink && currentUrl.pathname.includes('/admin/detail/')) {
            activeLink = links.find((link) => new URL(link.href).pathname.endsWith('/admin/pengesahan'));
        } else if (!activeLink && /\/petugas\/(detail|tanggap|lihat)\//.test(currentUrl.pathname)) {
            activeLink = links.find((link) => new URL(link.href).pathname.endsWith('/petugas/keluhan'));
        }
        if (activeLink) {
            activeLink.setAttribute('aria-current', 'page');
            moveGlassPill(activeLink);
        }
    }

    const reduceMotion = { get matches() { return document.documentElement.dataset.reducedMotion === 'true'; } };

function animateMenuSwitch(link) {
    const previous = roleSidebarNav.querySelector('a[aria-current="page"]');
    roleSidebarNav.querySelectorAll('a').forEach((a) => a.removeAttribute('aria-current'));
    link.setAttribute('aria-current', 'page');
    moveGlassPill(link);
    if (reduceMotion.matches || !previous || previous === link) {
        return;
    }
    glassPill.animate(
        [{ transform: `translateY(${previous.offsetTop}px)` }, { transform: `translateY(${link.offsetTop}px)` }],
        { duration: 550, easing: 'cubic-bezier(.22, 1, .36, 1)' }
    );
    link.querySelector('i').animate(
        [{ scale: 1 }, { scale: 1.4 }, { scale: 0.9 }, { scale: 1 }],
        { duration: 500, easing: 'ease-out' }
    );
}

    async function loadPartialPage(url, { push = true, scrollY = 0 } = {}) {
        pageMain = pageMain || document.querySelector('body > main');
        window.clearTimeout(idleTimer);
        navigationController?.abort();
        navigationController = new AbortController();
        const response = await fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            signal: navigationController.signal,
            credentials: 'same-origin',
        });
        if (!response.ok || !response.headers.get('content-type')?.includes('text/html')) {
            throw new Error(`Navigasi gagal (${response.status})`);
        }

        const html = await response.text();
        const nextDocument = new DOMParser().parseFromString(html, 'text/html');
        const nextMain = nextDocument.querySelector('body > main');
        const nextSidebar = nextDocument.getElementById('roleSidebar');
        if (!nextMain || !nextSidebar ||
            nextSidebar.getAttribute('aria-label') !== roleSidebar.getAttribute('aria-label') ||
            new URL(response.url).origin !== window.location.origin ||
            !replacePageStyles(nextDocument)) {
            window.location.assign(response.url);
            return;
        }

        if (push) {
            history.replaceState({ ...(history.state || {}), voxLaporPartial: true, scrollY: window.scrollY }, '');
            history.pushState({ voxLaporPartial: true, scrollY: 0 }, '', response.url);
        }

        activePageController.abort();
        activePageController = new AbortController();
        pageMain.replaceChildren(...Array.from(nextMain.childNodes));
        if (!reduceMotion.matches) {
    pageMain.animate(
        [{ opacity: 0, translate: '0 16px' }, { opacity: 1, translate: '0 0' }],
        { duration: 400, easing: 'ease-out' }
    );
}
        document.title = nextDocument.title;
        currentPage = window.location.pathname + window.location.search;
        await activatePageScripts(pageMain);
        updateActiveMenu();
        updateRoleSidebarActiveFragment();
        window.scrollTo(0, scrollY);
        restartIdleTimer();
        document.dispatchEvent(new CustomEvent('voxLapor:page-load', { detail: { url: response.url } }));
    }

    roleSidebarNav.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]');
        if (!link || event.defaultPrevented || event.button !== 0 ||
            event.metaKey || event.ctrlKey || event.shiftKey || event.altKey ||
            link.target || link.hasAttribute('download')) {
            return;
        }
        const url = new URL(link.href);
        if (url.origin !== window.location.origin ||
            (url.pathname === window.location.pathname && url.hash)) {
            return;
        }
        event.preventDefault();
        loadPartialPage(url.href).catch((error) => {
            if (error.name !== 'AbortError') {
                console.error('Navigasi parsial gagal; menggunakan navigasi biasa.', error);
                window.location.assign(url.href);
            }
        });
        animateMenuSwitch(link);
    });

    window.addEventListener('popstate', (event) => {
        if (window.location.pathname + window.location.search === currentPage) {
            return;
        }
        if (event.state?.voxLaporPartial) {
            loadPartialPage(window.location.href, { push: false, scrollY: event.state.scrollY || 0 })
                .catch((error) => {
                    console.error('Pemulihan navigasi parsial gagal; memuat ulang halaman.', error);
                    window.location.reload();
                });
        } else {
            window.location.reload();
        }
    });
</script>