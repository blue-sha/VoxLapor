<?php
$roleSidebar = strtolower((string) ($roleSidebar ?? 'admin'));
$isAdmin = $roleSidebar === 'admin';
$isPetugas = $roleSidebar === 'petugas';
$isKepalaUnit = $roleSidebar === 'kepalaunit';
$isPublic = $roleSidebar === 'public';
$roleLabel = match ($roleSidebar) {
    'admin' => 'Administrator',
    'petugas' => 'Petugas',
    'kepalaunit' => 'Kepala Unit',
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
        ['label' => 'Beranda', 'url' => 'beranda', 'icon' => 'bi-house-door'],
        ['label' => 'Dashboard', 'url' => 'admin/dashboard', 'icon' => 'bi-speedometer2'],
        ['label' => 'Pengguna', 'url' => 'admin/users', 'icon' => 'bi-people'],
        ['label' => 'Konfigurasi', 'url' => 'admin/settings', 'icon' => 'bi-gear'],
        ['label' => 'Ekspor', 'url' => 'ekspor', 'icon' => 'bi-file-earmark-arrow-down'],
        ['label' => 'Profil', 'url' => 'avatar/profil', 'icon' => 'bi-person'],
    ],
    'petugas' => [
        ['label' => 'Beranda', 'url' => 'beranda', 'icon' => 'bi-house-door'],
        ['label' => 'Dashboard', 'url' => 'petugas/dashboard', 'icon' => 'bi-speedometer2'],
        ['label' => 'Ekspor', 'url' => 'ekspor', 'icon' => 'bi-file-earmark-arrow-down'],
        ['label' => 'Profil', 'url' => 'avatar/profil', 'icon' => 'bi-person'],
    ],
    'user' => [
        ['label' => 'Beranda', 'url' => 'beranda', 'icon' => 'bi-house-door'],
        ['label' => 'Dashboard', 'url' => 'user/dashboard', 'icon' => 'bi-speedometer2'],
        ['label' => 'Lapor', 'url' => 'user/lapor', 'icon' => 'bi-megaphone'],
        ['label' => 'Ekspor', 'url' => 'ekspor', 'icon' => 'bi-file-earmark-arrow-down'],
        ['label' => 'Profil', 'url' => 'avatar/profil', 'icon' => 'bi-person'],
    ],
    'kepalaunit' => [
        ['label' => 'Beranda', 'url' => 'beranda', 'icon' => 'bi-house-door'],
        ['label' => 'Dashboard', 'url' => 'kepalaunit/dashboard', 'icon' => 'bi-speedometer2'],
        ['label' => 'Pengesahan', 'url' => 'kepalaunit/pengesahan', 'icon' => 'bi-patch-check'],
        ['label' => 'Ekspor', 'url' => 'ekspor', 'icon' => 'bi-file-earmark-arrow-down'],
        ['label' => 'Profil', 'url' => 'avatar/profil', 'icon' => 'bi-person'],
    ],
    default => [
        ['label' => 'Beranda', 'url' => 'beranda', 'icon' => 'bi-house-door'],
        ['label' => 'Latar Belakang', 'url' => 'beranda#latar-belakang', 'activeFragment' => 'latar-belakang', 'icon' => 'bi-journal-text'],
        ['label' => 'Panduan', 'url' => 'beranda#panduan', 'activeFragment' => 'panduan', 'icon' => 'bi-book'],
        ['label' => 'Kategori', 'url' => 'beranda#kategori', 'activeFragment' => 'kategori', 'icon' => 'bi-grid-1x2'],
    ],
};
?>
<style>
:root {
  --role-sidebar-width: 5.25rem;
  --role-sidebar-expanded-width: 16.25rem;
  --role-sidebar-mobile-width: 4.5rem;
  --rs-spring: cubic-bezier(.34, 1.56, .64, 1);
}

body.role-sidebar-page {
  min-height: 100vh;
  margin: 0;
}

/* Container utama sidebar — satu blok bersih, token --gt-* dari main.php + animasi lengkap */
.role-sidebar {
  position: fixed;
  z-index: 1100;
  inset: .75rem auto auto .75rem;
  display: flex;
  flex-direction: column;
  box-sizing: border-box;
  width: var(--role-sidebar-width);
  min-width: var(--role-sidebar-width);
  height: calc(100vh - 1.5rem);
  min-height: var(--role-sidebar-width);
  padding: .65rem;
  overflow: visible;
  border-radius: 1.5rem;
  border: 1px solid var(--gt-border, rgba(255, 255, 255, .28));
  background:
    radial-gradient(circle, color-mix(in srgb, var(--glass-primary, #FC9406) 24%, transparent), transparent 65%) 0 0 / 18rem 18rem no-repeat,
    radial-gradient(circle, color-mix(in srgb, var(--gt-shine, #fff) 16%, transparent), transparent 65%) 100% 100% / 16rem 16rem no-repeat,
    linear-gradient(
      155deg,
      var(--gt-surface-top, rgba(255, 255, 255, .15)) 0%,
      var(--gt-surface, rgba(255, 255, 255, .075)) 50%,
      var(--gt-surface-bottom, rgba(255, 255, 255, .03)) 100%
    );
  color: var(--gt-ink, #fafafa);
  box-shadow:
    var(--gt-shadow, 0 16px 40px rgba(0, 0, 0, .34)),
    var(--gt-edge-ring, 0 0 0 0 transparent),
    inset 0 1px 0 var(--gt-shine, rgba(255, 255, 255, .36)),
    inset 0 -1px 0 color-mix(in srgb, var(--glass-primary, #FC9406) 45%, transparent);
  -webkit-backdrop-filter: var(--gt-blur, blur(16px) saturate(170%));
  backdrop-filter: var(--gt-blur, blur(16px) saturate(170%));
  transition:
    width .58s var(--rs-spring),
    height .65s cubic-bezier(.34, 1.25, .5, 1),
    border-radius .45s ease,
    box-shadow .45s ease,
    transform .42s cubic-bezier(.22, 1, .36, 1),
    visibility 0s;
  animation: rs-aurora 12s ease-in-out infinite alternate;
}
.role-sidebar.is-expanded {
  width: var(--role-sidebar-expanded-width);
}
.role-sidebar.is-logo-only {
  width: var(--role-sidebar-width);
  height: var(--role-sidebar-width);
}
.role-sidebar.is-logo-only > :not(.role-sidebar-brand) {
  display: none;
}
.role-sidebar.is-hidden {
  visibility: hidden;
  transform: translateX(-115%);
  transition: transform .42s cubic-bezier(.22, 1, .36, 1), visibility 0s .42s;
}

/* Animasi 1: cahaya kaca mengikuti kursor */
.role-sidebar::before {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: inherit;
  pointer-events: none;
  background: radial-gradient(9rem circle at var(--mx, 50%) var(--my, 0), rgba(255, 255, 255, .2), rgba(252, 148, 6, .1) 45%, transparent 70%);
  opacity: 0;
  transition: opacity .35s ease;
}
.role-sidebar:hover::before {
  opacity: 1;
}

/* Animasi 2: kilau menyapu saat sidebar tampil */
@keyframes rs-sheen {
  from { background-position: 130% 0; }
  to   { background-position: -30% 0; }
}
.role-sidebar:not(.is-hidden)::after {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: inherit;
  pointer-events: none;
  background: linear-gradient(115deg, transparent 35%, rgba(255, 255, 255, .26) 50%, transparent 65%) 130% 0 / 250% 100% no-repeat;
  animation: rs-sheen 1.1s ease-out .15s;
}

/* Animasi 3: aurora bergerak pelan di dalam kaca */
@keyframes rs-aurora {
  to { background-position: 100% 100%, 0 0, 0 0; }
}

/* Animasi 4: riak saat diklik */
@keyframes rs-ripple {
  from { opacity: .8; transform: scale(.2); }
  to   { opacity: 0; transform: scale(3); }
}
.rs-ripple {
  position: absolute;
  width: 3rem;
  height: 3rem;
  margin: -1.5rem;
  border-radius: 50%;
  opacity: 0;
  pointer-events: none;
  border: 1px solid rgba(255, 255, 255, .6);
  background: radial-gradient(circle, rgba(252, 148, 6, .55), transparent 70%);
  animation: rs-ripple .6s ease-out;
}

/* Header brand */
.role-sidebar-brand {
  position: relative;
  display: flex;
  width: 100%;
  padding: 0 0 .85rem;
  border: 0;
  border-bottom: 1px solid var(--gt-field-border, rgba(255, 255, 255, .18));
  background: transparent;
  color: inherit;
  cursor: pointer;
  font: inherit;
  text-align: left;
}
.role-sidebar.is-logo-only .role-sidebar-brand {
  padding: 0;
  border: 0;
}
.role-sidebar-logo {
  display: flex;
  width: 100%;
  max-width: 3.65rem;
  height: 3.65rem;
  align-items: center;
  gap: .75rem;
  padding: .4rem .45rem;
  overflow: hidden;
  border: 1px solid var(--gt-field-border, rgba(255, 255, 255, .25));
  border-radius: 1.15rem;
  background: linear-gradient(145deg, var(--gt-surface-top, rgba(255, 255, 255, .16)), var(--gt-surface-bottom, rgba(255, 255, 255, .03)));
  box-shadow: inset 0 1px 0 var(--gt-shine, rgba(255, 255, 255, .22)), 0 6px 16px rgba(0, 0, 0, .18);
  transition: max-width .55s ease-in-out;
}
.role-sidebar.is-expanded .role-sidebar-logo {
  max-width: 100%;
}
.role-sidebar-logo img {
  width: 2.6rem;
  height: 2.1rem;
  flex-shrink: 0;
  object-fit: contain;
}
.role-sidebar-brand-copy {
  display: grid;
  gap: .15rem;
  white-space: nowrap;
}
.role-sidebar-brand-copy small {
  color: var(--gt-accent-text, #ffb347);
  font-size: .7rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .03em;
}

/* Transisi teks saat expand/collapse */
.role-sidebar-brand-copy,
.role-sidebar-toggle span,
.role-sidebar-hide span,
.role-sidebar-nav a span,
.role-sidebar-footer a span {
  max-width: 0;
  overflow: hidden;
  opacity: 0;
  transition: max-width .42s ease, opacity .3s ease;
}
.role-sidebar.is-expanded :is(.role-sidebar-brand-copy, .role-sidebar-toggle span, .role-sidebar-hide span, .role-sidebar-nav a span, .role-sidebar-footer a span) {
  max-width: 14rem;
  opacity: 1;
}

/* Identitas user */
.role-sidebar-identity {
  display: grid;
  box-sizing: border-box;
  flex: 0 0 auto;
  margin: .65rem .1rem 0;
  padding: 0 .65rem;
  max-height: 0;
  overflow: hidden;
  opacity: 0;
  border: 1px solid transparent;
  border-radius: 1rem;
  background: var(--gt-field, rgba(0, 0, 0, .2));
  transition: max-height .32s ease, padding .32s ease, opacity .28s ease, border-color .25s ease;
}
.role-sidebar.is-expanded .role-sidebar-identity {
  max-height: 4rem;
  padding: .45rem .65rem;
  opacity: 1;
  border-color: var(--gt-field-border, rgba(255, 255, 255, .18));
}
.role-sidebar-identity span {
  font-size: .7rem;
  color: var(--gt-muted, #d4d4d8);
}
.role-sidebar-identity strong {
  overflow: hidden;
  font-size: .9rem;
  text-overflow: ellipsis;
  white-space: nowrap;
}

/* Navigasi & footer */
.role-sidebar-nav {
  position: relative;
  display: grid;
  gap: .4rem;
  padding-top: .5rem;
}
.role-sidebar-footer {
  display: grid;
  gap: .4rem;
  margin-top: auto;
  padding-top: .8rem;
  border-top: 1px solid var(--gt-field-border, rgba(255, 255, 255, .18));
}
.role-sidebar-nav a,
.role-sidebar-footer a,
.role-sidebar-toggle,
.role-sidebar-hide {
  position: relative;
  display: flex;
  box-sizing: border-box;
  width: 100%;
  min-height: 3.3rem;
  align-items: center;
  gap: .85rem;
  padding: .6rem .8rem;
  border: 1px solid transparent;
  border-radius: 1rem;
  background: transparent;
  color: var(--gt-ink, #fafafa);
  font-size: .9rem;
  font-weight: 500;
  text-decoration: none;
  cursor: pointer;
  transform-origin: top center;
  transition: background-color .22s ease, border-color .22s ease, color .22s ease;
}
.role-sidebar-toggle {
  min-height: 3.1rem;
  margin: .65rem 0 .25rem;
  border-color: var(--gt-field-border, rgba(255, 255, 255, .18));
  background: linear-gradient(145deg, var(--gt-surface-top, rgba(255, 255, 255, .14)), var(--gt-surface-bottom, rgba(255, 255, 255, .03)));
  box-shadow: inset 0 1px 0 var(--gt-shine, rgba(255, 255, 255, .2)), 0 6px 16px rgba(0, 0, 0, .14);
}
.role-sidebar-toggle span,
.role-sidebar-hide span {
  white-space: nowrap;
}
.role-sidebar-toggle i {
  transition: transform .5s var(--rs-spring);
}
.role-sidebar.is-expanded .role-sidebar-toggle i {
  transform: rotate(180deg);
}
.role-sidebar-toggle:hover,
.role-sidebar-hide:hover {
  border-color: var(--glass-primary, #FC9406);
  background: var(--gt-primary-soft, rgba(252, 148, 6, .18));
}

.role-sidebar-nav a i,
.role-sidebar-footer a i,
.role-sidebar-toggle i,
.role-sidebar-hide i {
  width: 1.35rem;
  flex: 0 0 1.35rem;
  font-size: 1.2rem;
  text-align: center;
  transition: transform .3s var(--rs-spring), filter .2s ease, color .2s ease;
}
.role-sidebar-toggle i,
.role-sidebar-nav a:hover i,
.role-sidebar-nav a[aria-current="page"] i {
  color: var(--glass-primary, #FC9406);
}
.role-sidebar-nav a[aria-current="page"]::before {
  content: "";
  position: absolute;
  left: .16rem;
  top: calc(50% - .65rem);
  width: .22rem;
  height: 1.3rem;
  border-radius: 9px;
  background: var(--glass-primary, #FC9406);
  box-shadow: 0 0 12px var(--gt-primary-glow, rgba(252, 148, 6, .45));
}

/* Animasi 5: Accordion fold / unfurl saat kecilkan/buka logo-only */
@keyframes rs-unfurl {
  from { opacity: 0; transform: perspective(600px) rotateX(-90deg); }
  to   { opacity: 1; transform: perspective(600px) rotateX(0); }
}
.role-sidebar.is-unfurling :is(.role-sidebar-nav a, .role-sidebar-footer a, .role-sidebar-hide) {
  animation: rs-unfurl .55s var(--rs-spring) both;
  animation-delay: calc(100ms + var(--i, 0) * 65ms);
}
.role-sidebar.is-collapsing-to-logo :is(.role-sidebar-nav a, .role-sidebar-footer a, .role-sidebar-hide) {
  opacity: 0;
  transform: perspective(600px) rotateX(-90deg);
  transition: transform .17s ease-in, opacity .17s ease-in;
  transition-delay: calc(var(--i-rev, 0) * 14ms);
}
.role-sidebar:is(.is-restoring, .is-collapsing-to-logo) :is(.role-sidebar-toggle, .role-sidebar-identity),
.role-sidebar.is-collapsing-to-logo .role-sidebar-brand-copy {
  opacity: 0;
  pointer-events: none;
}

/* Animasi 6: Dock magnification (mode rail) */
.role-sidebar:not(.is-expanded) :is(.role-sidebar-nav, .role-sidebar-footer) :is(a, .role-sidebar-hide) i {
  transform: translateX(calc(var(--mag, 0) * 6px)) scale(calc(1 + var(--mag, 0) * .22));
  filter: drop-shadow(0 0 8px rgba(252, 148, 6, var(--mag, 0)));
}
.role-sidebar:not(.is-expanded) :is(.role-sidebar-nav, .role-sidebar-footer) :is(a, .role-sidebar-hide):focus-visible i {
  --mag: 1;
}

/* Animasi 7: ikon bergoyang saat di-hover (mode lebar) */
@keyframes rs-wiggle {
  30% { rotate: -14deg; }
  60% { rotate: 10deg; }
  80% { rotate: -4deg; }
}
.role-sidebar.is-expanded :is(a, .role-sidebar-hide):hover i {
  animation: rs-wiggle .55s ease-out;
}

/* Animasi 8: Sliding liquid glass pill */
.sliding-glass-bg {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 0;
  border: 1px solid color-mix(in srgb, var(--glass-primary, #FC9406) 62%, transparent);
  border-radius: 1rem;
  background: linear-gradient(
    135deg,
    color-mix(in srgb, var(--glass-primary, #FC9406) 32%, transparent),
    color-mix(in srgb, var(--glass-primary, #FC9406) 12%, transparent)
  );
  box-shadow: inset 0 1px 0 var(--gt-shine, rgba(255, 255, 255, .25)), 0 6px 18px var(--gt-primary-glow, rgba(252, 148, 6, .2));
  opacity: 0;
  pointer-events: none;
}
.sliding-glass-bg.is-ready {
  transition: transform .45s cubic-bezier(.34, 1.3, .5, 1), height .3s ease, opacity .2s ease;
}
@keyframes rs-liquid {
  40% { scale: .94 1.22; }
  70% { scale: 1.03 .94; }
}
.sliding-glass-bg.is-liquid {
  animation: rs-liquid .5s ease-out;
}

/* Footer actions */
.role-sidebar-footer a,
.role-sidebar-hide {
  border-color: var(--gt-field-border, rgba(255, 255, 255, .18));
  background: linear-gradient(145deg, var(--gt-surface-top, rgba(255, 255, 255, .12)), var(--gt-surface-bottom, rgba(255, 255, 255, .03)));
  box-shadow: inset 0 1px 0 var(--gt-shine, rgba(255, 255, 255, .2)), 0 6px 16px rgba(0, 0, 0, .14);
}
.role-sidebar-footer a:hover {
  background: var(--gt-primary-soft, rgba(252, 148, 6, .16));
  border-color: color-mix(in srgb, var(--glass-primary, #FC9406) 55%, transparent);
}
.role-sidebar-footer .role-sidebar-register {
  background: var(--gt-primary-soft, rgba(252, 148, 6, .18));
  border-color: color-mix(in srgb, var(--glass-primary, #FC9406) 55%, transparent);
}
.role-sidebar-footer .role-sidebar-logout,
.role-sidebar-footer .role-sidebar-logout i {
  color: var(--gt-danger-text, #fca5a5);
}
.role-sidebar-footer .role-sidebar-logout:hover {
  background: var(--gt-danger-bg, rgba(239, 68, 68, .18));
  border-color: var(--gt-danger-border, rgba(239, 68, 68, .44));
}

/* Tooltip saat mode rail / logo-only */
.role-sidebar-toggle::after,
.role-sidebar-hide::after,
.role-sidebar-brand::after,
.role-sidebar-nav a::after,
.role-sidebar-footer a::after {
  content: attr(data-tooltip);
  position: absolute;
  z-index: 1050;
  top: 50%;
  left: calc(100% + .65rem);
  width: max-content;
  max-width: 13rem;
  padding: .48rem .72rem;
  transform: translate(-.5rem, -50%);
  border: 1px solid var(--gt-border, rgba(255, 255, 255, .28));
  border-radius: .7rem;
  background: var(--gt-pop, rgba(22, 24, 30, .86));
  color: var(--gt-ink, #fafafa);
  font-size: .8rem;
  font-weight: 600;
  opacity: 0;
  pointer-events: none;
  -webkit-backdrop-filter: var(--gt-blur-pop, blur(18px));
  backdrop-filter: var(--gt-blur-pop, blur(18px));
  transition: opacity .22s ease, transform .35s var(--rs-spring);
}
:is(.role-sidebar-toggle, .role-sidebar-hide, .role-sidebar-nav a, .role-sidebar-footer a):is(:hover, :focus-visible)::after,
.role-sidebar.is-logo-only .role-sidebar-brand:is(:hover, :focus-visible)::after {
  opacity: 1;
  transform: translate(0, -50%);
}
.role-sidebar.is-expanded :is(.role-sidebar-toggle, .role-sidebar-hide, .role-sidebar-nav a, .role-sidebar-footer a)::after {
  display: none;
}

/* Animasi 9: Handle tepi kiri berdenyut saat sidebar disembunyikan */
@keyframes rs-pulse {
  50% { box-shadow: 0 0 22px 4px color-mix(in srgb, var(--glass-primary, #FC9406) 55%, transparent), inset 0 1px 0 var(--gt-shine, rgba(255, 255, 255, .3)); }
}
.sidebar-peek-handle {
  position: fixed;
  z-index: 1101;
  top: 50%;
  left: 0;
  width: 1.65rem;
  height: 4.5rem;
  padding: 0;
  border: 1px solid var(--gt-border, rgba(255, 255, 255, .3));
  border-left: 0;
  border-radius: 0 1rem 1rem 0;
  background: var(--gt-pop, rgba(22, 24, 30, .82));
  color: var(--glass-primary, #FC9406);
  box-shadow: var(--gt-shadow, 0 10px 26px rgba(0, 0, 0, .25));
  -webkit-backdrop-filter: var(--gt-blur, blur(14px));
  backdrop-filter: var(--gt-blur, blur(14px));
  cursor: pointer;
  visibility: hidden;
  transform: translate(-100%, -50%);
  transition: transform .3s ease, visibility 0s .3s;
}
.sidebar-peek-handle.is-visible {
  visibility: visible;
  transform: translate(0, -50%);
  transition: transform .3s ease;
  animation: rs-pulse 2s ease-in-out infinite;
}

.role-sidebar a:focus-visible,
.role-sidebar button:focus-visible,
.sidebar-peek-handle:focus-visible {
  outline: 2px solid var(--glass-primary, #FC9406);
  outline-offset: 2px;
}

@media (max-width: 991.98px) {
  :root {
    --role-sidebar-width: var(--role-sidebar-mobile-width);
  }
  .role-sidebar {
    inset: .55rem auto auto .55rem;
    height: calc(100vh - 1.1rem);
    padding: .55rem .35rem;
  }
  .role-sidebar.is-logo-only {
    height: 4.5rem;
  }
}
@media (max-height: 520px) and (max-width: 991.98px) {
  .role-sidebar-nav a,
  .role-sidebar-footer a,
  .role-sidebar-hide {
    min-height: 2.7rem;
  }
  .role-sidebar-nav {
    gap: .2rem;
  }
}
@media print {
  .role-sidebar,
  .sidebar-peek-handle {
    display: none !important;
  }
}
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
            if ($isAdmin && $itemPath === 'admin/dashboard' && str_starts_with($currentPath, 'admin/detail/')) {
                $isCurrent = true;
            } elseif ($isPetugas && $itemPath === 'petugas/keluhan' && preg_match('~^petugas/(detail|tanggap|lihat)/~', $currentPath)) {
                $isCurrent = true;
            } elseif ($isKepalaUnit && $itemPath === 'kepalaunit/dashboard' && str_starts_with($currentPath, 'kepalaunit/detail/')) {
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
(() => {
    document.body.classList.add('role-sidebar-page');
    const $id = (id) => document.getElementById(id);
    const roleSidebar = $id('roleSidebar');
    const roleSidebarBrand = $id('roleSidebarBrand');
    const roleSidebarToggle = $id('roleSidebarToggle');
    const roleSidebarToggleLabel = $id('roleSidebarToggleLabel');
    const roleSidebarHide = $id('roleSidebarHide');
    const roleSidebarNav = $id('roleSidebarNav');
    const roleSidebarIdentity = $id('roleSidebarIdentity');
    const peekHandle = $id('sidebarPeekHandle');

    const VIEW_KEY = 'voxLapor.sidebar.view';
    const PREV_VIEW_KEY = 'voxLapor.sidebar.previousView';
    const VISIBILITY_KEY = 'voxLapor.sidebar.visibility';

    const reduceMotion = {
        get matches() {
            return document.documentElement.dataset.reducedMotion === 'true';
        }
    };

    // Registry cleanup agar interval/library di view (mis. jam server, Leaflet map) dibersihkan saat pindah halaman PJAX
    const pageCleanups = new Set();
    window.VoxLaporRegisterCleanup = (fn) => {
        if (typeof fn === 'function') pageCleanups.add(fn);
    };
    function runPageCleanups() {
        pageCleanups.forEach((fn) => {
            try { fn(); } catch (_) {}
        });
        pageCleanups.clear();
        document.dispatchEvent(new CustomEvent('voxLapor:before-unload'));
    }

    let wasExpandedBeforeLogoOnly = false;
    let restoreTimer;
    let unfurlTimer;

    const sidebarControls = roleSidebar.querySelectorAll('.role-sidebar-nav a, .role-sidebar-footer a, .role-sidebar-hide');
    sidebarControls.forEach((el, i) => {
        el.style.setProperty('--i', i);
        el.style.setProperty('--i-rev', sidebarControls.length - 1 - i);
    });

    function unfurlSidebar() {
        window.clearTimeout(unfurlTimer);
        roleSidebar.classList.add('is-unfurling');
        unfurlTimer = window.setTimeout(() => {
            roleSidebar.classList.remove('is-unfurling');
        }, 700 + sidebarControls.length * 65);
    }

    function setExpanded(isExpanded) {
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
        if (isOpen) roleSidebarNav.removeAttribute('aria-hidden');
        else roleSidebarNav.setAttribute('aria-hidden', 'true');
    }

    function setLogoOnly(isLogoOnly) {
        window.clearTimeout(restoreTimer);
        setBrandState(!isLogoOnly);
        if (isLogoOnly) {
            roleSidebar.classList.remove('is-restoring', 'is-unfurling');
            roleSidebar.classList.add('is-collapsing-to-logo');
            wasExpandedBeforeLogoOnly = roleSidebar.classList.contains('is-expanded');
            sessionStorage.setItem(PREV_VIEW_KEY, wasExpandedBeforeLogoOnly ? 'expanded' : 'rail');
            sessionStorage.setItem(VIEW_KEY, 'logo-only');
            roleSidebarToggle.setAttribute('aria-expanded', 'false');
            roleSidebarIdentity.setAttribute('aria-hidden', 'true');
            restoreTimer = window.setTimeout(() => {
                roleSidebar.classList.remove('is-collapsing-to-logo');
                setExpanded(false);
                roleSidebar.classList.add('is-logo-only');
            }, 260);
        } else {
            roleSidebar.classList.remove('is-logo-only', 'is-collapsing-to-logo');
            roleSidebar.classList.add('is-restoring');
            setExpanded(wasExpandedBeforeLogoOnly);
            sessionStorage.setItem(VIEW_KEY, wasExpandedBeforeLogoOnly ? 'expanded' : 'rail');
            sessionStorage.removeItem(PREV_VIEW_KEY);
            unfurlSidebar();
            restoreTimer = window.setTimeout(() => {
                roleSidebar.classList.remove('is-restoring');
            }, 400);
        }
    }

    // ===== Auto-hide & edge peek (sesuai versi awal, tanpa auto-open saat scroll atas) =====
    const canHover = window.matchMedia('(hover: hover)');
    const scrollPositions = new WeakMap([[document, window.scrollY]]);
    let idleTimer;

    function restartIdleTimer() {
        window.clearTimeout(idleTimer);
        idleTimer = window.setTimeout(hideSidebar, 4000);
    }

    function hideSidebar(force = false) {
        if (!force && ((canHover.matches && roleSidebar.matches(':hover')) || roleSidebar.querySelector(':focus-visible'))) {
            restartIdleTimer();
            return;
        }
        window.clearTimeout(idleTimer);
        roleSidebar.classList.add('is-hidden');
        peekHandle.classList.add('is-visible');
        sessionStorage.setItem(VISIBILITY_KEY, 'hidden');
    }

    function showSidebar() {
        roleSidebar.classList.remove('is-hidden');
        peekHandle.classList.remove('is-visible');
        sessionStorage.removeItem(VISIBILITY_KEY);
        restartIdleTimer();
    }

    // Pulihkan state terakhir
    const savedView = sessionStorage.getItem(VIEW_KEY);
    if (savedView === 'logo-only') {
        wasExpandedBeforeLogoOnly = sessionStorage.getItem(PREV_VIEW_KEY) === 'expanded';
        setExpanded(false);
        roleSidebar.classList.add('is-logo-only');
        setBrandState(false);
    } else {
        wasExpandedBeforeLogoOnly = savedView === 'expanded';
        setExpanded(wasExpandedBeforeLogoOnly);
        setBrandState(true);
    }
    if (sessionStorage.getItem(VISIBILITY_KEY) === 'hidden') {
        hideSidebar(true);
    } else {
        restartIdleTimer();
    }

    roleSidebarToggle.addEventListener('click', () => {
        const next = !roleSidebar.classList.contains('is-expanded');
        setExpanded(next);
        sessionStorage.setItem(VIEW_KEY, next ? 'expanded' : 'rail');
    });

    roleSidebarBrand.addEventListener('click', () => {
        if (!roleSidebar.classList.contains('is-collapsing-to-logo')) {
            setLogoOnly(!roleSidebar.classList.contains('is-logo-only'));
        }
    });

    peekHandle.addEventListener('click', (event) => {
        showSidebar();
        if (event.detail === 0) roleSidebarBrand.focus();
    });

    // Scroll ke bawah menyembunyikan sidebar; scroll ke atas TIDAK auto-open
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
            hideSidebar();
        }
    }, { capture: true, passive: true });

    // Hover tepi kiri (mouse <= 12px) membuka sidebar; interaksi lain me-reset timer 4 detik
    const OPEN_ZONE_PX = 32;    // jarak dari tepi kiri untuk membuka sidebar
const CLOSE_BUFFER_PX = 60; // jarak ekstra dari sisi kanan sidebar sebelum menutup
const CLOSE_DELAY_MS = 0; // jeda tutup setelah kursor menjauh (ms)
let closeDelayTimer;

document.addEventListener('pointermove', (event) => {
    if (event.pointerType !== 'mouse') return; // HP/touch tetap pakai tombol klik

    const isHidden = roleSidebar.classList.contains('is-hidden');
    const sidebarRight = roleSidebar.getBoundingClientRect().right;

    if (event.clientX <= OPEN_ZONE_PX) {
        window.clearTimeout(closeDelayTimer);
        if (isHidden) showSidebar();
        return;
    }

    if (!isHidden) {
        if (event.clientX > sidebarRight + CLOSE_BUFFER_PX && !roleSidebar.matches(':hover')) {
            window.clearTimeout(closeDelayTimer);
            closeDelayTimer = window.setTimeout(() => {
                if (!roleSidebar.matches(':hover') && !roleSidebar.querySelector(':focus-visible')) {
                    hideSidebar();
                }
            }, CLOSE_DELAY_MS);
        } else {
            window.clearTimeout(closeDelayTimer);
        }
    }
}, { passive: true });

    ['pointerdown', 'keydown'].forEach((type) => {
        document.addEventListener(type, () => {
            if (!roleSidebar.classList.contains('is-hidden')) {
                restartIdleTimer();
            }
        }, { passive: true });
    });

    roleSidebar.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        if (roleSidebar.classList.contains('is-logo-only') || roleSidebar.classList.contains('is-collapsing-to-logo')) {
            setLogoOnly(false);
            roleSidebarBrand.focus();
        } else if (roleSidebar.classList.contains('is-expanded')) {
            setExpanded(false);
            sessionStorage.setItem(VIEW_KEY, 'rail');
            roleSidebarToggle.focus();
        }
    });

    // Dock magnification (mode rail) + cahaya mengikuti kursor + riak klik
    function resetMagnification() {
        sidebarControls.forEach((el) => el.querySelector('i')?.style.removeProperty('--mag'));
    }
    function localPoint(event) {
        const box = roleSidebar.getBoundingClientRect();
        return [event.clientX - box.left - 1, event.clientY - box.top - 1];
    }

    roleSidebar.addEventListener('pointermove', (event) => {
        const [x, y] = localPoint(event);
        roleSidebar.style.setProperty('--mx', x + 'px');
        roleSidebar.style.setProperty('--my', y + 'px');

        if (event.pointerType !== 'mouse' || roleSidebar.classList.contains('is-expanded')) {
            resetMagnification();
            return;
        }
        sidebarControls.forEach((el) => {
            const box = el.getBoundingClientRect();
            const distance = Math.abs(event.clientY - (box.top + box.height / 2));
            el.querySelector('i')?.style.setProperty('--mag', Math.max(0, 1 - distance / 80).toFixed(2));
        });
    });
    roleSidebar.addEventListener('pointerleave', resetMagnification);

    roleSidebar.addEventListener('pointerdown', (event) => {
        if (reduceMotion.matches) return;
        const [x, y] = localPoint(event);
        const ripple = document.createElement('span');
        ripple.className = 'rs-ripple';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        roleSidebar.append(ripple);
        window.setTimeout(() => ripple.remove(), 600);
    });

    // Active fragment hash
    function updateActiveFragment() {
        const fragment = decodeURIComponent(window.location.hash.slice(1));
        if (!fragment) return;
        const activeLink = Array.from(roleSidebarNav.querySelectorAll('[data-active-fragment]'))
            .find((link) => link.dataset.activeFragment === fragment);
        if (activeLink) {
            roleSidebarNav.querySelectorAll('[aria-current="page"]').forEach((link) => link.removeAttribute('aria-current'));
            activeLink.setAttribute('aria-current', 'page');
        }
    }
    window.addEventListener('hashchange', updateActiveFragment);
    updateActiveFragment();

    // Sliding liquid glass pill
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

    let lastPillTarget = '';
    new MutationObserver(() => {
        const target = glassPill.style.transform;
        if (target === lastPillTarget || reduceMotion.matches) return;
        lastPillTarget = target;
        glassPill.classList.remove('is-liquid');
        void glassPill.offsetWidth;
        glassPill.classList.add('is-liquid');
    }).observe(glassPill, { attributes: true, attributeFilter: ['style'] });

    function animateMenuSwitch(link) {
        const previous = roleSidebarNav.querySelector('a[aria-current="page"]');
        roleSidebarNav.querySelectorAll('a').forEach((a) => a.removeAttribute('aria-current'));
        link.setAttribute('aria-current', 'page');
        moveGlassPill(link);
        if (reduceMotion.matches || !previous || previous === link) return;
        glassPill.animate(
            [{ transform: `translateY(${previous.offsetTop}px)` }, { transform: `translateY(${link.offsetTop}px)` }],
            { duration: 520, easing: 'cubic-bezier(.22, 1, .36, 1)' }
        );
        link.querySelector('i')?.animate(
            [{ scale: 1 }, { scale: 1.4 }, { scale: 0.9 }, { scale: 1 }],
            { duration: 480, easing: 'ease-out' }
        );
    }

    // Navigasi parsial AJAX (PJAX)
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
        if (!currentStart || !currentEnd || !nextStart || !nextEnd) return false;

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
                        if (typeof listener === 'function') listener.call(target, new Event(type));
                        else listener.handleEvent(new Event(type));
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
            readyCallbacks.forEach((cb) => cb());
        };
    }

    function activatePageScripts(main) {
        const scripts = Array.from(main.querySelectorAll('script'));
        const finishTracking = trackPageListeners();
        const functionNames = (code) => Array.from(code.matchAll(/(?:^|\n)\s*function\s+([\w$]+)\s*\(/g))
            .map((match) => match[1]);

        return scripts.reduce((pending, oldScript) => pending.then(() => new Promise((resolve, reject) => {
            const script = document.createElement('script');
            Array.from(oldScript.attributes).forEach((attr) => script.setAttribute(attr.name, attr.value));
            if (!oldScript.src && (!oldScript.type || /^(text|application)\/(javascript|ecmascript)$/i.test(oldScript.type))) {
                const exposed = functionNames(oldScript.textContent)
                    .map((name) => `if (typeof ${name} === 'function') window.${name} = ${name};`)
                    .join('\n');
                script.textContent = `(function(){\n${oldScript.textContent}\n${exposed}\n}).call(window);`;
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
            if (!oldScript.src) resolve();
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
            activeLink = links.find((link) => new URL(link.href).pathname.endsWith('/admin/dashboard'));
        } else if (!activeLink && /\/petugas\/(detail|tanggap|lihat)\//.test(currentUrl.pathname)) {
            activeLink = links.find((link) => new URL(link.href).pathname.endsWith('/petugas/keluhan'));
        } else if (!activeLink && currentUrl.pathname.includes('/kepalaunit/detail/')) {
            activeLink = links.find((link) => new URL(link.href).pathname.endsWith('/kepalaunit/dashboard'));
        }
        if (activeLink) {
            activeLink.setAttribute('aria-current', 'page');
            moveGlassPill(activeLink);
        }
    }

    async function loadPartialPage(url, { push = true, scrollY = 0 } = {}) {
        pageMain = pageMain || document.querySelector('body > main');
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

        runPageCleanups();
        activePageController.abort();
        activePageController = new AbortController();

        pageMain.replaceChildren(...Array.from(nextMain.childNodes));
        if (!reduceMotion.matches) {
            pageMain.animate(
                [{ opacity: 0, translate: '0 16px' }, { opacity: 1, translate: '0 0' }],
                { duration: 380, easing: 'ease-out' }
            );
        }

        document.title = nextDocument.title;
        currentPage = window.location.pathname + window.location.search;
        await activatePageScripts(pageMain);
        window.GlassTheme?.initDropdowns?.(pageMain);
        updateActiveMenu();
        updateActiveFragment();
        window.scrollTo(0, scrollY);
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
        animateMenuSwitch(link);

        loadPartialPage(url.href).catch((error) => {
            if (error.name !== 'AbortError') {
                console.error('Navigasi parsial gagal; menggunakan navigasi biasa.', error);
                window.location.assign(url.href);
            }
        });
    });

    window.addEventListener('popstate', (event) => {
        if (window.location.pathname + window.location.search === currentPage) return;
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
})();
</script>