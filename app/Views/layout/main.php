<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'VoxLapor') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/skeleton.css') ?>">
    <style>
/* VoxLapor Glass Theme */
:root{
  --glass-primary:#FC9406; --glass-secondary:#1e3a5f;
  color-scheme:dark;
  --gt-tint:var(--glass-secondary);
  --gt-base:color-mix(in srgb,var(--gt-tint) 50%,#0a0c12);
  --gt-ink:#f8fafc; --gt-muted:#d3d9e4; --gt-accent-text:#ffb347;
  --gt-surface:rgba(255,255,255,.08); --gt-field:rgba(5,8,15,.38); --gt-pop:rgba(20,23,32,.94);
  --gt-border:rgba(255,255,255,.26); --gt-shine:rgba(255,255,255,.3);
  --gt-shadow:0 16px 40px rgba(0,0,0,.34);
  /* variabel lama yang masih mungkin dipakai halaman */
  --primary:var(--glass-primary); --primary-dark:#7a4300; --text:#172033; --muted:#526077; --border:#f0dcc0;
}
:root[data-theme="light"]{
  color-scheme:light;
  --gt-base:color-mix(in srgb,var(--gt-tint) 45%,#fbfcfe);
  --gt-ink:#141c2e; --gt-muted:#3f4a5f; --gt-accent-text:#8a4b00;
  --gt-surface:rgba(255,255,255,.52); --gt-field:rgba(255,255,255,.75); --gt-pop:rgba(255,255,255,.96);
  --gt-border:rgba(20,28,46,.2); --gt-shine:rgba(255,255,255,.95);
  --gt-shadow:0 14px 34px rgba(30,41,70,.14);
}
/* warna apa pun dinormalkan: gelap untuk mode gelap, lembut untuk mode terang */
@supports (color:oklch(from red l c h)){
  :root{--gt-tint:oklch(from var(--glass-secondary) .42 min(c,.13) h)}
  :root[data-theme="light"]{--gt-tint:oklch(from var(--glass-secondary) .85 min(c,.08) h)}
}

html{background:var(--gt-base);scroll-behavior:smooth;scrollbar-width:none}
html::-webkit-scrollbar{display:none}
body{min-height:100vh;margin:0;background:transparent;color:var(--gt-ink);overflow-x:hidden}
body::before{content:"";position:fixed;inset:-15%;z-index:-1;pointer-events:none;
  background:
    radial-gradient(34rem at 18% 20%,rgba(252,148,6,.42),transparent 70%),
    radial-gradient(42rem at 82% 28%,var(--gt-tint),transparent 70%),
    radial-gradient(32rem at 70% 82%,rgba(252,148,6,.28),transparent 70%),
    radial-gradient(44rem at 20% 85%,var(--gt-tint),transparent 70%);
  animation:gt-aurora 24s ease-in-out infinite alternate}
@keyframes gt-aurora{50%{transform:translate3d(4%,-3%,0) scale(1.08)}100%{transform:translate3d(-4%,3%,0) rotate(4deg)}}
.sambutan-hero,.user-dashboard{background:transparent}

/* kartu */
.glass-card,.glass-card-orange,.glass-card-light,.glass-form-card,.stat-glass-item,.glass-icon-box{
  background:linear-gradient(150deg,var(--gt-surface),transparent 130%),var(--gt-surface);
  border:1px solid var(--gt-border);color:var(--gt-ink);
  box-shadow:var(--gt-shadow),inset 0 1px 0 var(--gt-shine);
  -webkit-backdrop-filter:blur(18px) saturate(170%);backdrop-filter:blur(18px) saturate(170%);
  transition:border-color .25s,box-shadow .25s,translate .25s}
.glass-card,.glass-card-orange,.glass-card-light,.glass-form-card{border-radius:1.5rem}
.glass-card-orange{border-color:var(--glass-primary)}
.glass-form-card{position:relative;z-index:1;padding:2rem}
.glass-form-card:focus-within{z-index:20}
.stat-glass-item:hover{translate:0 -4px;border-color:var(--glass-primary);box-shadow:0 14px 30px rgba(252,148,6,.25)}
main :is(.glass-card,.glass-card-orange,.glass-form-card){animation:gt-rise .5s ease-out backwards}
@keyframes gt-rise{from{opacity:0;translate:0 16px}}
.glass-icon-box{display:flex;align-items:center;justify-content:center;width:100px;height:100px;min-width:72px;border-radius:1.15rem}
.glass-icon-box i{font-size:4.5rem;transform:rotate(-15deg)}
.step-badge{display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:50%;background:var(--glass-primary);color:#2a1600;font-weight:700}
.step-title{color:var(--gt-accent-text);font-weight:700;font-size:1.35rem}

/* form */
.glass-input-group,.glass-textarea-group,.glass-upload-box,.glass-signature-wrapper,.glass-file-input{
  background:var(--gt-field)!important;border:1px solid var(--gt-border)!important;color:var(--gt-ink)!important;
  transition:border-color .2s,box-shadow .2s}
.glass-input-group{display:flex;align-items:center;gap:.6rem;padding:.2rem 1rem;border-radius:50rem}
.glass-textarea-group{display:flex;align-items:flex-start;gap:.65rem;padding:.75rem 1rem;border-radius:1.25rem}
:is(.glass-input-group,.glass-textarea-group,.glass-file-input):focus-within,.glass-upload-box:hover{
  border-color:var(--glass-primary)!important;box-shadow:0 0 0 .22rem rgba(252,148,6,.35)}
:is(.glass-input-group,.glass-textarea-group) :is(.form-control,.form-select){
  background-color:transparent!important;border:0!important;box-shadow:none!important;color:var(--gt-ink)!important;padding-left:0}
:is(.glass-input-group,.glass-textarea-group) .form-control::placeholder{color:var(--gt-muted);opacity:1}
.glass-textarea-group textarea{resize:vertical}
.glass-input-group .form-control:-webkit-autofill{-webkit-text-fill-color:var(--gt-ink)!important;transition:background-color 9999s}
.form-select option{background:var(--gt-pop);color:var(--gt-ink)}
input[type="date"]::-webkit-calendar-picker-indicator{cursor:pointer}
.glass-upload-box{border:2px dashed var(--gt-border)!important;border-radius:1.25rem}
.glass-file-input{border-radius:50rem}
.glass-file-input::file-selector-button{margin-right:.85rem;padding:.45rem 1.1rem;border:0;border-radius:50rem;background:var(--glass-primary);color:#2a1600;font-weight:600}
.glass-signature-wrapper{padding:.5rem;overflow:hidden;border-radius:1.25rem}
/* kanvas tanda tangan selalu terang agar tinta gelap terlihat */
.glass-signature-wrapper canvas{display:block;width:100%;height:auto;cursor:crosshair;border-radius:.85rem;background:rgba(255,255,255,.88)}
.glass-radio .form-check-input{cursor:pointer;border-color:var(--gt-muted);background-color:var(--gt-field)}
.glass-radio .form-check-input:checked{background-color:var(--glass-primary);border-color:var(--glass-primary)}
.glass-radio .form-check-label{color:var(--gt-ink);cursor:pointer}

/* dropdown */
.glass-dropdown-menu{width:100%;max-height:250px;overflow-y:auto;padding:.5rem!important;border-radius:1.25rem!important;
  background:var(--gt-pop)!important;border:1px solid var(--gt-border)!important;box-shadow:var(--gt-shadow)}
.glass-dropdown-menu .dropdown-item{color:var(--gt-ink);border-radius:.85rem;padding:.55rem 1rem;transition:background-color .15s,padding .15s}
.glass-dropdown-menu .dropdown-item:is(:hover,:focus){background:rgba(252,148,6,.2);padding-left:1.25rem}
.glass-dropdown-menu .dropdown-item.active{background:var(--glass-primary);color:#2a1600;font-weight:600}

/* tombol */
.btn-glass-primary,.btn-glass-secondary,.btn-glass-danger,.btn-glass-clear{
  border-radius:50rem;font-weight:600;transition:translate .2s,box-shadow .25s,background-color .2s,scale .15s}
.btn-glass-secondary,.btn-glass-danger,.btn-glass-clear{background:var(--gt-field);border:1px solid var(--gt-border);color:var(--gt-ink);padding:.7rem 1.75rem}
.btn-glass-primary{padding:.7rem 1.75rem}
.btn-glass-clear{padding:.4rem 1.1rem}
.btn-glass-primary{background:linear-gradient(90deg,#ffc25c,var(--glass-primary));border:1px solid var(--gt-shine);color:#2a1600;box-shadow:0 6px 20px rgba(252,148,6,.35)}
:is(.btn-glass-primary,.btn-glass-secondary,.btn-glass-danger,.btn-glass-clear):is(:hover,:focus-visible){translate:0 -2px;color:var(--gt-ink);border-color:var(--glass-primary);box-shadow:0 8px 22px rgba(252,148,6,.3)}
.btn-glass-primary:is(:hover,:focus-visible){color:#2a1600;background:linear-gradient(90deg,#ffb733,#f08a00)}
:is(.btn-glass-danger,.btn-glass-clear):hover{background:#b42318;border-color:#b42318;color:#fff}
.btn:active{scale:.96}
:is(a,button,input,select,textarea,summary):focus-visible{outline:2px solid var(--glass-primary);outline-offset:2px}

/* penyesuaian kelas bawaan halaman */
.text-white:not(.btn,.badge){color:var(--gt-ink)!important}
.text-white-50{color:var(--gt-muted)!important}
:root[data-theme="light"] main [style*="color: #FC9406"]{color:var(--gt-accent-text)!important}
:root[data-theme="light"] main .badge:is(.text-warning,.text-info,.text-success,.text-danger){filter:brightness(.55)}
.admin-tile{color:var(--gt-ink)!important;background:var(--gt-surface)!important;border-color:var(--gt-border)!important}

/* sidebar */
html[data-theme] .role-sidebar{color:var(--gt-ink);border-color:var(--gt-border);
  background:linear-gradient(160deg,var(--gt-surface),transparent),var(--gt-surface);
  box-shadow:var(--gt-shadow),inset 0 1px 0 var(--gt-shine),inset 0 -1px 0 rgba(252,148,6,.5)}
html[data-theme] .role-sidebar :is(.role-sidebar-nav a,.role-sidebar-footer a,.role-sidebar-toggle){color:var(--gt-ink)}
html[data-theme] .role-sidebar :is(a,button)::after,html[data-theme] .sidebar-peek-handle{background:var(--gt-pop);color:var(--gt-ink);border-color:var(--gt-border)}
html[data-theme="light"] .role-sidebar{text-shadow:none}
html[data-theme="light"] .role-sidebar i{filter:none}
html[data-theme="light"] .role-sidebar :is(.role-sidebar-logo,.role-sidebar-identity,.role-sidebar-toggle,.role-sidebar-footer a){border-color:var(--gt-border)}
html[data-theme] .role-sidebar .role-sidebar-brand-copy small{color:var(--gt-accent-text)}
html[data-theme="light"] .role-sidebar .role-sidebar-footer .role-sidebar-logout,html[data-theme="light"] .role-sidebar .role-sidebar-logout i{color:#a61b12!important}

/* panel tampilan */
.gt-toggle,.gt-panel{position:fixed;right:1rem;z-index:1200;border:1px solid var(--gt-border);color:var(--gt-ink);box-shadow:var(--gt-shadow),inset 0 1px 0 var(--gt-shine);
  -webkit-backdrop-filter:blur(18px) saturate(170%);backdrop-filter:blur(18px) saturate(170%)}
.gt-toggle{bottom:1rem;width:3rem;height:3rem;border-radius:50%;background:var(--gt-pop);font-size:1.3rem;transition:rotate .3s}
.gt-toggle:hover{rotate:25deg}
.gt-panel{bottom:4.75rem;width:min(18rem,calc(100vw - 2rem));padding:1rem;border-radius:1.25rem;background:var(--gt-pop);animation:gt-rise .25s ease-out}
.gt-panel[hidden]{display:none}
.gt-panel button{cursor:pointer}
.gt-row{display:flex;align-items:center;justify-content:space-between;gap:.5rem;margin-bottom:.85rem}
.gt-btn{flex:1;padding:.45rem;border:1px solid var(--gt-border);border-radius:.75rem;background:transparent;color:inherit}
.gt-btn[aria-pressed="true"]{background:var(--glass-primary);color:#2a1600;font-weight:600}
.gt-swatch,.gt-color{width:2rem;height:2rem;padding:0;border:2px solid var(--gt-border);border-radius:50%;background:var(--c,transparent)}
.gt-swatch[aria-pressed="true"]{outline:3px solid var(--glass-primary);outline-offset:1px}
.gt-color::-webkit-color-swatch-wrapper{padding:0}.gt-color::-webkit-color-swatch{border:0;border-radius:50%}

@media print{html,body{background:#fff!important;color:#000}body::before,.gt-toggle,.gt-panel{display:none!important}}
@view-transition{navigation:auto}

/* transisi halaman */
::view-transition-old(root){animation:220ms ease-out both gt-out}
::view-transition-new(root){animation:220ms ease-out both gt-in}
@keyframes gt-out{to{opacity:0}}
@keyframes gt-in{from{opacity:0}}
.glass-dropdown-menu{z-index:1050}
.btn-glass-primary i{font-size:1.15rem;rotate:-12deg}
.gt-switch[aria-checked="true"]{background:var(--glass-primary);color:#2a1600;font-weight:600}

/* kurangi gerak (dipilih user atau bawaan sistem) */
html[data-reduced-motion="true"]{scroll-behavior:auto}
html[data-reduced-motion="true"] *,html[data-reduced-motion="true"] *::before,html[data-reduced-motion="true"] *::after{animation:none!important;transition:none!important}
html[data-reduced-motion="true"] :is(.btn,.stat-glass-item,.admin-tile,.gt-toggle,[class*="btn-glass"]):is(:hover,:active,:focus-visible){translate:none!important;scale:none!important;rotate:none!important;transform:none!important}
html[data-reduced-motion="true"] .role-sidebar a i{transform:none!important}
html[data-reduced-motion="true"]::view-transition-group(*),html[data-reduced-motion="true"]::view-transition-old(*),html[data-reduced-motion="true"]::view-transition-new(*){animation:none!important}
/* cadangan bila JavaScript mati */
@media (prefers-reduced-motion:reduce){html:not([data-reduced-motion]) *,html:not([data-reduced-motion]) *::before{animation:none!important;transition:none!important}}
    </style>
    <script>
/* VoxLapor Glass Theme: muat di <head> tanpa defer agar warna tidak berkedip */
(() => {
    if (window.GlassTheme) return;
    const root = document.documentElement;
    const KEY_MODE = 'voxLapor.theme';
    const KEY_COLOR = 'voxLapor.bgSecondary';
    const KEY_MOTION = 'voxLapor.reducedMotion';
    const DEFAULT_COLOR = '#1e3a5f';
    const PRESETS = { 'Biru malam': DEFAULT_COLOR, 'Ungu': '#4c2a6e', 'Teal': '#0f6b70', 'Zamrud': '#1f5c45', 'Arang': '#3a3f4b' };
    const system = window.matchMedia('(prefers-color-scheme: light)');
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');

    const read = (key) => { try { return localStorage.getItem(key); } catch (e) { return null; } };
    const write = (key, value) => {
        try { value === null ? localStorage.removeItem(key) : localStorage.setItem(key, value); } catch (e) {}
    };
    const state = {};

    function load() {
        const mode = read(KEY_MODE);
        const color = read(KEY_COLOR);
        state.mode = mode === 'light' || mode === 'dark' ? mode : (system.matches ? 'light' : 'dark');
        const motion = read(KEY_MOTION);
        state.reducedMotion = motion === null ? reduced.matches : motion === 'true';
        state.color = /^#[0-9a-f]{6}$/i.test(color || '') ? color.toLowerCase() : DEFAULT_COLOR;
    }

    function render() {
        root.dataset.theme = root.dataset.bsTheme = state.mode;
        root.style.setProperty('--glass-secondary', state.color);
        root.dataset.reducedMotion = String(state.reducedMotion);
        document.querySelector('.gt-switch')?.setAttribute('aria-checked', String(state.reducedMotion));
        document.querySelectorAll('[data-gt-mode]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.gtMode === state.mode)));
        document.querySelectorAll('[data-gt-color]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.gtColor === state.color)));
        const input = document.querySelector('.gt-color');
        if (input) input.value = state.color;
    }

    function setMode(mode) {
        state.mode = mode;
        write(KEY_MODE, mode);
        if (document.startViewTransition && !state.reducedMotion) document.startViewTransition(render);
        else render();
    }
    function setColor(color) { state.color = color.toLowerCase(); write(KEY_COLOR, state.color); render(); }
    function setReducedMotion(value) { state.reducedMotion = Boolean(value); write(KEY_MOTION, String(state.reducedMotion)); render(); }
    function reset() { [KEY_MODE, KEY_COLOR, KEY_MOTION].forEach((key) => write(key, null)); load(); render(); }

    function buildPanel() {
        const swatches = Object.entries(PRESETS).map(([name, c]) =>
            `<button type="button" class="gt-swatch" data-gt-color="${c}" style="--c:${c}" title="${name}" aria-label="${name}"></button>`).join('');
        document.body.insertAdjacentHTML('beforeend', `
            <button type="button" class="gt-toggle" aria-label="Pengaturan tampilan" aria-expanded="false" aria-controls="gtPanel"><i class="bi bi-palette" aria-hidden="true"></i></button>
            <div class="gt-panel" id="gtPanel" role="dialog" aria-label="Pengaturan tampilan" hidden>
                <div class="gt-row">
                    <button type="button" class="gt-btn" data-gt-mode="light">Terang</button>
                    <button type="button" class="gt-btn" data-gt-mode="dark">Gelap</button>
                </div>
                <div class="gt-row">${swatches}</div>
                <label class="gt-row">Warna bebas <input type="color" class="gt-color"></label>
                <div class="gt-row"><button type="button" class="gt-btn gt-switch" role="switch" data-gt-motion>Kurangi gerak</button></div>
                <div class="gt-row mb-0"><button type="button" class="gt-btn" data-gt-reset>Kembalikan bawaan</button></div>
            </div>`);
        const toggle = document.querySelector('.gt-toggle');
        const panel = document.getElementById('gtPanel');
        const open = (value) => { panel.hidden = !value; toggle.setAttribute('aria-expanded', String(value)); };

        toggle.addEventListener('click', () => open(panel.hidden));
        panel.addEventListener('click', (event) => {
            const button = event.target.closest('button');
            if (!button) return;
            if (button.dataset.gtMode) setMode(button.dataset.gtMode);
            if (button.dataset.gtColor) setColor(button.dataset.gtColor);
            if ('gtMotion' in button.dataset) setReducedMotion(!state.reducedMotion);
            if ('gtReset' in button.dataset) reset();
        });
        panel.querySelector('.gt-color').addEventListener('input', (event) => setColor(event.target.value));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !panel.hidden) { open(false); toggle.focus(); }
        });
        document.addEventListener('pointerdown', (event) => {
            if (!panel.contains(event.target) && !toggle.contains(event.target)) open(false);
        });
        render();
    }

    load();
    render();
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', buildPanel, { once: true });
    else buildPanel();

    // sinkron antar tab
    window.addEventListener('storage', () => { load(); render(); });
    reduced.addEventListener('change', () => { load(); render(); });
    window.GlassTheme = { setMode, setColor, setReducedMotion, reset };
})();
    </script>
    <!-- page-styles-start -->
    <?= $this->renderSection('styles') ?>
    <!-- page-styles-end -->
</head>

<body>
    <?php if (empty($hideNavbar)): ?>
        <?php
        helper('auth');
        $navbarRole = 'public';

        if (logged_in()) {
            if (in_groups('admin')) {
                $navbarRole = 'admin';
            } elseif (in_groups('petugas')) {
                $navbarRole = 'petugas';
            } elseif (in_groups('user')) {
                $navbarRole = 'user';
            }
        }
        ?>
        <?= view('layout/RoleSidebar', ['roleSidebar' => $navbarRole]) ?>
    <?php endif ?>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <?php if (empty($hideFooter)): ?>
        <?= $this->include('layout/footer') ?>
    <?php endif ?>
    <script src="<?= base_url('assets/js/app.js') ?>" defer></script>
</body>

</html>