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
/* VoxLapor Glass Theme — Transparent Frosted Glass (Gradasi Murni Warna Pilihan User) */
:root{
  --glass-primary:#FC9406;
  --glass-secondary:#3a3f4b;
  --gt-radius-card:1.35rem;
  --gt-radius-input:.875rem;
  --gt-radius-pill:50rem;
  --gt-blur:blur(16px) saturate(170%);
  --gt-blur-pop:blur(20px) saturate(180%);
  --gt-primary-ink:#2a1600;
  --gt-primary-soft:color-mix(in srgb,var(--glass-primary) 18%,transparent);
  --gt-primary-ring:color-mix(in srgb,var(--glass-primary) 34%,transparent);
  --gt-primary-glow:color-mix(in srgb,var(--glass-primary) 28%,transparent);

  color-scheme:dark;
  --gt-tint:var(--glass-secondary);
  --gt-tint-hi:color-mix(in srgb,var(--gt-tint) 75%,#ffffff);
  --gt-tint-lo:color-mix(in srgb,var(--gt-tint) 78%,#000000);
  --gt-base:color-mix(in srgb,var(--gt-tint) 26%,#09090b);
  --gt-ink:#fafafa;
  --gt-muted:#d4d4d8;
  --gt-accent-text:#ffb347;
  --gt-surface:rgba(255,255,255,.075);
  --gt-surface-top:rgba(255,255,255,.15);
  --gt-surface-bottom:rgba(255,255,255,.03);
  --gt-field:rgba(0,0,0,.26);
  --gt-pop:color-mix(in srgb,var(--gt-base) 76%,transparent);
  --gt-border:rgba(255,255,255,.26);
  --gt-field-border:rgba(255,255,255,.22);
  --gt-shine:rgba(255,255,255,.36);
  --gt-inner-bottom:rgba(255,255,255,.07);
  --gt-edge-ring:0 0 0 0 transparent;
  --gt-shadow:0 16px 40px rgba(0,0,0,.34);

  /* Warna semantik siklus aduan, prioritas & alert (bernuansa kaca transparan) */
  --gt-info-bg:rgba(56,189,248,.18); --gt-info-border:rgba(56,189,248,.42); --gt-info-text:#bae6fd;
  --gt-purple-bg:rgba(167,139,250,.18); --gt-purple-border:rgba(167,139,250,.44); --gt-purple-text:#ddd6fe;
  --gt-orange-bg:rgba(252,148,6,.18); --gt-orange-border:rgba(252,148,6,.48); --gt-orange-text:#ffd180;
  --gt-warn-bg:rgba(251,191,36,.18); --gt-warn-border:rgba(251,191,36,.44); --gt-warn-text:#fde68a;
  --gt-success-bg:rgba(34,197,94,.18); --gt-success-border:rgba(34,197,94,.44); --gt-success-text:#bbf7d0;
  --gt-danger-bg:rgba(239,68,68,.18); --gt-danger-border:rgba(239,68,68,.44); --gt-danger-text:#fca5a5;

  /* Variabel lama untuk kompatibilitas halaman terdahulu */
  --primary:var(--glass-primary);
  --primary-dark:#7a4300;
  --text:#172033;
  --muted:#526077;
  --border:#f0dcc0;
}
:root[data-theme="light"]{
  color-scheme:light;
  /* Fallback pastel aman jika browser belum mendukung oklch(from ...) */
  --gt-tint:color-mix(in srgb,var(--glass-secondary) 26%,#f6f6f7);
  --gt-tint-hi:color-mix(in srgb,var(--gt-tint) 82%,#ffffff);
  --gt-tint-lo:color-mix(in srgb,var(--gt-tint) 82%,var(--glass-secondary) 18%);
  --gt-base:color-mix(in srgb,var(--gt-tint) 38%,#f7f7f8);
  --gt-ink:#18181b;
  --gt-muted:#3f3f46;
  --gt-accent-text:#8a4b00;
  --gt-surface:rgba(255,255,255,.34);
  --gt-surface-top:rgba(255,255,255,.58);
  --gt-surface-bottom:rgba(255,255,255,.18);
  --gt-field:rgba(255,255,255,.46);
  --gt-pop:rgba(255,255,255,.76);
  --gt-border:rgba(255,255,255,.72);
  --gt-field-border:rgba(24,24,27,.16);
  --gt-shine:rgba(255,255,255,.95);
  --gt-inner-bottom:rgba(255,255,255,.32);
  --gt-edge-ring:0 0 0 1px rgba(24,24,27,.08);
  --gt-shadow:0 14px 32px rgba(0,0,0,.1);

  --gt-info-bg:rgba(2,132,199,.14); --gt-info-border:rgba(2,132,199,.36); --gt-info-text:#075985;
  --gt-purple-bg:rgba(124,58,237,.12); --gt-purple-border:rgba(124,58,237,.34); --gt-purple-text:#5b21b6;
  --gt-orange-bg:rgba(234,88,12,.12); --gt-orange-border:rgba(234,88,12,.38); --gt-orange-text:#9a3412;
  --gt-warn-bg:rgba(217,119,6,.16); --gt-warn-border:rgba(217,119,6,.4); --gt-warn-text:#92400e;
  --gt-success-bg:rgba(22,163,74,.14); --gt-success-border:rgba(22,163,74,.38); --gt-success-text:#14532d;
  --gt-danger-bg:rgba(220,38,38,.14); --gt-danger-border:rgba(220,38,38,.36); --gt-danger-text:#991b1b;
}
/* Normalisasi warna pilihan pengguna menjadi 3 tingkat terang/gelap senada */
@supports (color:oklch(from red l c h)){
  :root{
    --gt-tint:oklch(from var(--glass-secondary) .42 min(c,.13) h);
    --gt-tint-hi:oklch(from var(--glass-secondary) .55 min(c,.14) h);
    --gt-tint-lo:oklch(from var(--glass-secondary) .27 min(c,.10) h);
  }
  :root[data-theme="light"]{
    --gt-tint:oklch(from var(--glass-secondary) .83 min(c,.10) h);
    --gt-tint-hi:oklch(from var(--glass-secondary) .93 min(c,.05) h);
    --gt-tint-lo:oklch(from var(--glass-secondary) .72 min(c,.12) h);
  }
}

html{
  background:var(--gt-base);
  scroll-behavior:smooth;
  scrollbar-width:thin;
  scrollbar-color:var(--gt-border) transparent;
}
html::-webkit-scrollbar{width:8px;height:8px}
html::-webkit-scrollbar-track{background:transparent}
html::-webkit-scrollbar-thumb{background:var(--gt-border);border-radius:999px}
html::-webkit-scrollbar-thumb:hover{background:var(--gt-muted)}

body{
  position:relative;
  isolation:isolate;
  min-height:100vh;
  margin:0;
  background:transparent;
  color:var(--gt-ink);
  font-family:system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
  overflow-x:clip;
  padding-bottom:calc(1rem + env(safe-area-inset-bottom,0px));
}
/* Latar gradien statis murni dari warna pilihan user (tanpa oranye & tanpa biru bawaan) */
body::before{
  content:"";
  position:fixed;
  inset:0;
  z-index:-1;
  pointer-events:none;
  background:
    radial-gradient(48rem circle at 14% 16%,color-mix(in srgb,var(--gt-tint-hi) 68%,transparent),transparent 62%),
    radial-gradient(46rem circle at 86% 22%,color-mix(in srgb,var(--gt-tint) 85%,transparent),transparent 64%),
    radial-gradient(50rem circle at 80% 84%,color-mix(in srgb,var(--gt-tint-hi) 52%,transparent),transparent 62%),
    radial-gradient(44rem circle at 18% 82%,color-mix(in srgb,var(--gt-tint-lo) 90%,transparent),transparent 65%),
    linear-gradient(140deg,var(--gt-tint-lo),var(--gt-base) 55%,color-mix(in srgb,var(--gt-tint) 45%,var(--gt-base)));
}
:root[data-theme="light"] body::before{
  background:
    radial-gradient(48rem circle at 14% 16%,color-mix(in srgb,var(--gt-tint-lo) 55%,transparent),transparent 62%),
    radial-gradient(46rem circle at 86% 22%,color-mix(in srgb,var(--gt-tint) 80%,transparent),transparent 64%),
    radial-gradient(48rem circle at 80% 84%,color-mix(in srgb,var(--gt-tint-lo) 45%,transparent),transparent 62%),
    radial-gradient(44rem circle at 18% 82%,color-mix(in srgb,var(--gt-tint-hi) 85%,transparent),transparent 65%),
    linear-gradient(140deg,var(--gt-tint-hi),var(--gt-base) 55%,var(--gt-tint));
}
.sambutan-hero,.user-dashboard{background:transparent}

/* Utilitas warna tema */
.gt-accent{color:var(--gt-accent-text)}
.gt-muted{color:var(--gt-muted)}

/* Kartu & panel kaca transparan */
.glass-card,.glass-card-orange,.glass-card-light,.glass-form-card,.glass-panel,.stat-glass-item,.glass-icon-box{
  background:linear-gradient(145deg,var(--gt-surface-top) 0%,var(--gt-surface) 45%,var(--gt-surface-bottom) 100%);
  border:1px solid var(--gt-border);
  color:var(--gt-ink);
  box-shadow:var(--gt-shadow),var(--gt-edge-ring),inset 0 1px 0 var(--gt-shine),inset 0 -1px 0 var(--gt-inner-bottom);
  -webkit-backdrop-filter:var(--gt-blur);
  backdrop-filter:var(--gt-blur);
  transition:border-color .18s ease,box-shadow .18s ease,translate .18s ease;
}
.glass-card,.glass-card-orange,.glass-card-light,.glass-form-card,.glass-panel{border-radius:var(--gt-radius-card)}
.glass-card-orange{border-color:color-mix(in srgb,var(--glass-primary) 72%,var(--gt-shine))}
.glass-form-card,.glass-panel{position:relative;z-index:1;padding:clamp(1.25rem,3vw,1.9rem)}
:is(.glass-form-card,.glass-panel):is(:focus-within,.has-open-dropdown){z-index:30}
.stat-glass-item:hover{
  translate:0 -3px;
  border-color:var(--glass-primary);
  box-shadow:0 12px 28px var(--gt-primary-glow),inset 0 1px 0 var(--gt-shine);
}

.glass-icon-box{
  display:flex;
  align-items:center;
  justify-content:center;
  width:clamp(68px,10vw,92px);
  height:clamp(68px,10vw,92px);
  flex-shrink:0;
  border-radius:1.15rem;
}
.glass-icon-box i{font-size:clamp(2.2rem,5vw,3.4rem);color:var(--gt-ink);transform:rotate(-12deg)}

.step-badge{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  width:34px;
  height:34px;
  flex-shrink:0;
  border-radius:50%;
  background:linear-gradient(145deg,#ffc25c,var(--glass-primary));
  color:var(--gt-primary-ink);
  box-shadow:0 4px 14px var(--gt-primary-glow),inset 0 1px 0 rgba(255,255,255,.45);
  font-weight:700;
  font-size:1rem;
}
.step-title{color:var(--gt-accent-text);font-weight:700;font-size:clamp(1.1rem,2vw,1.3rem)}

/* Hero & Pill waktu server (reusable untuk dashboard Admin/Petugas/User) */
.gt-hero{padding-top:clamp(4.25rem,8vw,6.25rem);padding-bottom:1.75rem}
.gt-hero-top{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem;margin-bottom:1.35rem}
.hero-badge,.server-pill{
  display:inline-flex;
  align-items:center;
  gap:.55rem;
  padding:.48rem 1rem;
  border-radius:var(--gt-radius-pill);
  background:linear-gradient(145deg,var(--gt-surface-top),var(--gt-surface-bottom));
  box-shadow:var(--gt-edge-ring),inset 0 1px 0 var(--gt-shine);
  -webkit-backdrop-filter:var(--gt-blur);
  backdrop-filter:var(--gt-blur);
  font-size:.85rem;
  font-weight:500;
  color:var(--gt-ink);
}
.hero-badge{border:1px solid color-mix(in srgb,var(--glass-primary) 55%,var(--gt-border))}
.hero-badge::before{
  content:"";
  width:9px;
  height:9px;
  border-radius:50%;
  background:var(--glass-primary);
  box-shadow:0 0 10px var(--gt-primary-glow);
  flex-shrink:0;
}
.server-pill{border:1px solid var(--gt-border);color:var(--gt-muted);font-variant-numeric:tabular-nums;white-space:nowrap}
.server-pill strong{color:var(--gt-ink);font-weight:700}
.gt-hero-title{margin:0 0 .65rem;font-size:clamp(2.35rem,5.5vw,3.9rem);font-weight:800;line-height:1.05;letter-spacing:-.03em;color:var(--gt-ink)}
.gt-hero-welcome{margin:0 0 .35rem;font-size:clamp(1.1rem,2.3vw,1.5rem);font-weight:700;color:var(--gt-ink)}
.gt-hero-sub{margin:0;font-size:clamp(1.15rem,2.4vw,1.65rem);font-weight:700;color:var(--gt-accent-text);line-height:1.3;max-width:720px}

/* Heading seksi dashboard */
.section-head{display:flex;justify-content:space-between;align-items:center;gap:.75rem;margin-bottom:1.25rem;flex-wrap:wrap}
.section-heading{margin:0 0 1.25rem;font-size:clamp(1.18rem,2.2vw,1.48rem);font-weight:800;color:var(--gt-ink);letter-spacing:-.01em}
.section-head .section-heading{margin-bottom:0}
.section-heading span{color:var(--gt-accent-text)}

/* Grid statistik / KPI (2 baris x 3 kolom di desktop) */
.stat-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.95rem}
.stat-card{
  width:100%;
  padding:1.1rem 1.2rem;
  border-radius:1.1rem;
  border:1px solid var(--gt-border);
  border-left-width:4px;
  background:linear-gradient(145deg,var(--gt-surface-top),var(--gt-surface-bottom));
  box-shadow:var(--gt-edge-ring),inset 0 1px 0 var(--gt-shine);
  color:var(--gt-ink);
  text-align:left;
  cursor:pointer;
  transition:translate .16s ease,border-color .16s ease,box-shadow .16s ease,background-color .16s ease;
}
.stat-card:hover{translate:0 -2px;box-shadow:0 10px 24px rgba(0,0,0,.14),inset 0 1px 0 var(--gt-shine)}
.stat-card.active-filter{
  border-color:var(--glass-primary);
  box-shadow:0 0 0 .18rem var(--gt-primary-ring),inset 0 1px 0 var(--gt-shine);
}
.stat-num{font-size:clamp(1.6rem,2.6vw,2.05rem);font-weight:800;line-height:1.1;color:var(--gt-ink);font-variant-numeric:tabular-nums}
.stat-lbl{margin-top:.45rem;font-size:.88rem;color:var(--gt-muted);font-weight:500}
.b-navy{border-left-color:#3b82f6}
.b-slate{border-left-color:var(--gt-muted)}
.b-purple{border-left-color:#8b5cf6}
.b-orange{border-left-color:var(--glass-primary)}
.b-red{border-left-color:#ef4444}
.b-blue{border-left-color:#2563eb}
.b-green{border-left-color:#10b981}

/* Grid filter data */
.filter-grid{display:grid;grid-template-columns:1.35fr 1fr;gap:1rem 1.25rem}
.filter-subgrid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem 1.25rem;margin-top:1rem}

/* Daftar & kartu laporan */
.report-list{display:flex;flex-direction:column;gap:1rem}
.report-card{
  display:flex;
  justify-content:space-between;
  align-items:flex-start;
  gap:1.25rem;
  padding:clamp(1.1rem,2.4vw,1.45rem);
  border-radius:1.15rem;
  border:1px solid var(--gt-border);
  background:linear-gradient(145deg,var(--gt-surface-top),var(--gt-surface-bottom));
  box-shadow:var(--gt-edge-ring),inset 0 1px 0 var(--gt-shine);
  color:var(--gt-ink);
  transition:border-color .16s ease,box-shadow .16s ease;
}
.report-card:hover{border-color:color-mix(in srgb,var(--glass-primary) 55%,var(--gt-border))}
.report-body{flex:1;min-width:0}
.report-code{font-size:.83rem;color:var(--gt-muted);margin-bottom:.35rem;font-weight:600;letter-spacing:.01em}
.report-title{margin:0 0 .35rem;font-size:1.22rem;font-weight:800;color:var(--gt-ink)}
.report-loc{font-size:.96rem;font-weight:600;color:var(--gt-ink);margin-bottom:.5rem;opacity:.92}
.report-desc{margin:0 0 .85rem;font-size:.93rem;color:var(--gt-muted);line-height:1.5;max-width:680px}
.report-actions{display:flex;flex-direction:column;align-items:stretch;gap:.55rem;min-width:162px;flex-shrink:0}

/* Navigasi langkah ringkas bernuansa kaca */
.gt-step-nav{display:flex;flex-wrap:wrap;gap:.5rem;margin-top:1.25rem}
.gt-step-chip{
  display:inline-flex;
  align-items:center;
  gap:.45rem;
  padding:.38rem .85rem;
  border-radius:var(--gt-radius-pill);
  border:1px solid var(--gt-border);
  background:linear-gradient(145deg,var(--gt-surface-top),var(--gt-surface-bottom));
  box-shadow:var(--gt-edge-ring),inset 0 1px 0 var(--gt-shine);
  -webkit-backdrop-filter:var(--gt-blur);
  backdrop-filter:var(--gt-blur);
  color:var(--gt-muted);
  text-decoration:none;
  font-size:.85rem;
  font-weight:500;
  transition:border-color .16s ease,color .16s ease,background-color .16s ease;
}
.gt-step-chip:is(:hover,:focus-visible){border-color:var(--glass-primary);color:var(--gt-ink);background:var(--gt-primary-soft)}
.gt-step-chip span{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  width:1.35rem;
  height:1.35rem;
  border-radius:50%;
  background:var(--gt-primary-soft);
  color:var(--gt-accent-text);
  font-weight:700;
  font-size:.75rem;
}

/* Alert kaca */
.glass-alert{
  border-radius:var(--gt-radius-input);
  border:1px solid var(--gt-border);
  background:var(--gt-surface);
  color:var(--gt-ink);
  -webkit-backdrop-filter:var(--gt-blur);
  backdrop-filter:var(--gt-blur);
  box-shadow:var(--gt-shadow),var(--gt-edge-ring),inset 0 1px 0 var(--gt-shine);
}
.glass-alert.alert-success{background:var(--gt-success-bg);border-color:var(--gt-success-border);color:var(--gt-success-text)}
.glass-alert.alert-danger{background:var(--gt-danger-bg);border-color:var(--gt-danger-border);color:var(--gt-danger-text)}
.glass-alert.alert-warning{background:var(--gt-warn-bg);border-color:var(--gt-warn-border);color:var(--gt-warn-text)}
.glass-alert.alert-info{background:var(--gt-info-bg);border-color:var(--gt-info-border);color:var(--gt-info-text)}
:root[data-theme="light"] .glass-alert .btn-close{filter:none}
:root:not([data-theme="light"]) .glass-alert .btn-close{filter:invert(1) grayscale(100%) brightness(180%)}

/* Badge status siklus aduan & pill prioritas */
.status-badge,.priority-pill{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:.35rem;
  padding:.34rem .8rem;
  border-radius:var(--gt-radius-pill);
  font-size:.82rem;
  font-weight:700;
  border:1px solid var(--gt-border);
  background:var(--gt-surface);
  color:var(--gt-ink);
  -webkit-backdrop-filter:blur(8px);
  backdrop-filter:blur(8px);
  text-align:center;
}
.status-info,.priority-sedang{background:var(--gt-info-bg);border-color:var(--gt-info-border);color:var(--gt-info-text)}
.status-purple{background:var(--gt-purple-bg);border-color:var(--gt-purple-border);color:var(--gt-purple-text)}
.status-orange,.priority-tinggi{background:var(--gt-orange-bg);border-color:var(--gt-orange-border);color:var(--gt-orange-text)}
.status-warn{background:var(--gt-warn-bg);border-color:var(--gt-warn-border);color:var(--gt-warn-text)}
.status-success,.priority-rendah{background:var(--gt-success-bg);border-color:var(--gt-success-border);color:var(--gt-success-text)}
.status-danger,.priority-mendesak{background:var(--gt-danger-bg);border-color:var(--gt-danger-border);color:var(--gt-danger-text)}

/* Pagination kaca (kompatibel CodeIgniter Pager) */
.pagination-wrap{margin-top:1.35rem;display:flex;justify-content:flex-end}
.pagination-wrap nav ul{display:flex;gap:.45rem;list-style:none;margin:0;padding:0;flex-wrap:wrap}
.pagination-wrap nav ul li a,.pagination-wrap nav ul li span{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  min-width:2.3rem;
  height:2.3rem;
  padding:0 .65rem;
  border-radius:.7rem;
  border:1px solid var(--gt-border);
  background:linear-gradient(145deg,var(--gt-surface-top),var(--gt-surface-bottom));
  box-shadow:var(--gt-edge-ring),inset 0 1px 0 var(--gt-shine);
  color:var(--gt-ink);
  text-decoration:none;
  font-weight:600;
  font-size:.88rem;
  transition:border-color .15s ease,background-color .15s ease;
}
.pagination-wrap nav ul li a:hover{border-color:var(--glass-primary);background:var(--gt-primary-soft)}
.pagination-wrap nav ul li.active a,.pagination-wrap nav ul li.active span,
.pagination-wrap nav ul li a[aria-current="page"],.pagination-wrap nav ul li span[aria-current="page"]{
  background:var(--glass-primary);
  border-color:var(--glass-primary);
  color:var(--gt-primary-ink);
  font-weight:700;
}

/* Modal <dialog> kaca */
dialog.glass-dialog{
  margin:auto;
  padding:clamp(1.25rem,3vw,1.65rem);
  width:min(92vw,500px);
  max-width:500px;
  border-radius:var(--gt-radius-card);
  border:1px solid var(--gt-border);
  background:var(--gt-pop);
  -webkit-backdrop-filter:var(--gt-blur-pop);
  backdrop-filter:var(--gt-blur-pop);
  color:var(--gt-ink);
  box-shadow:var(--gt-shadow),var(--gt-edge-ring),inset 0 1px 0 var(--gt-shine);
}
dialog.glass-dialog::backdrop{
  background:rgba(0,0,0,.48);
  -webkit-backdrop-filter:blur(6px);
  backdrop-filter:blur(6px);
}
.detail-row{
  display:flex;
  justify-content:space-between;
  gap:.85rem;
  padding:.58rem 0;
  border-bottom:1px solid var(--gt-field-border);
  font-size:.9rem;
}
.detail-label{color:var(--gt-muted);font-weight:600}
.detail-val{color:var(--gt-ink);font-weight:700;text-align:right}
.detail-desc-box{
  padding:.8rem .95rem;
  border-radius:var(--gt-radius-input);
  border:1px solid var(--gt-field-border);
  background:var(--gt-field);
  color:var(--gt-ink);
  line-height:1.5;
  white-space:pre-wrap;
}

/* Form transparan */
.form-label,legend{color:var(--gt-ink)}
.glass-input-group,.glass-textarea-group,.glass-upload-box,.glass-signature-wrapper,.glass-file-input{
  background:var(--gt-field)!important;
  border:1px solid var(--gt-field-border)!important;
  color:var(--gt-ink)!important;
  box-shadow:inset 0 1px 0 color-mix(in srgb,var(--gt-shine) 42%,transparent);
  transition:border-color .16s ease,box-shadow .16s ease,background-color .16s ease;
}
.glass-input-group{
  position:relative;
  display:flex;
  align-items:center;
  gap:.65rem;
  min-height:2.85rem;
  padding:.2rem .9rem;
  border-radius:var(--gt-radius-input);
}
.glass-textarea-group{
  display:flex;
  align-items:flex-start;
  gap:.65rem;
  padding:.75rem .9rem;
  border-radius:var(--gt-radius-input);
}
:is(.glass-input-group,.glass-textarea-group) > i{
  color:var(--gt-muted);
  font-size:1.05rem;
  flex-shrink:0;
}
.glass-textarea-group > i{margin-top:.2rem}
:is(.glass-input-group,.glass-textarea-group,.glass-file-input):is(:focus-within,.is-open),.glass-upload-box:hover{
  border-color:var(--glass-primary)!important;
  box-shadow:0 0 0 .2rem var(--gt-primary-ring),inset 0 1px 0 color-mix(in srgb,var(--gt-shine) 50%,transparent);
}
:is(.glass-input-group,.glass-textarea-group) :is(.form-control,.form-select){
  background-color:transparent!important;
  border:0!important;
  box-shadow:none!important;
  color:var(--gt-ink)!important;
  padding-left:0;
  caret-color:var(--gt-ink);
}
:is(.glass-input-group,.glass-textarea-group) .form-control::placeholder{color:var(--gt-muted);opacity:.9}
:is(.glass-input-group,.glass-textarea-group) .form-control:is([readonly],:disabled){
  background-color:transparent!important;
  color:var(--gt-muted)!important;
  opacity:.95;
}
.glass-textarea-group textarea{resize:vertical}
:is(.glass-input-group,.glass-textarea-group) .form-control:-webkit-autofill,
:is(.glass-input-group,.glass-textarea-group) .form-control:-webkit-autofill:is(:hover,:focus,:active){
  -webkit-text-fill-color:var(--gt-ink)!important;
  -webkit-box-shadow:0 0 0 1000px transparent inset!important;
  box-shadow:0 0 0 1000px transparent inset!important;
  transition:background-color 9999s ease-in-out 0s;
}
.form-select option{background:var(--gt-pop);color:var(--gt-ink)}
input[type="date"]::-webkit-calendar-picker-indicator{cursor:pointer;opacity:.85}

.glass-upload-box{border-style:dashed!important;border-width:1.5px!important;border-radius:var(--gt-radius-card)}
.glass-file-input{border-radius:var(--gt-radius-pill)}
.glass-file-input::file-selector-button{
  margin-right:.8rem;
  padding:.42rem 1rem;
  border:0;
  border-radius:var(--gt-radius-pill);
  background:linear-gradient(90deg,#ffc25c,var(--glass-primary));
  color:var(--gt-primary-ink);
  font-weight:600;
  cursor:pointer;
}
.glass-upload-preview{
  display:flex;
  align-items:center;
  gap:.75rem;
  padding:.6rem;
  margin-top:.85rem;
  border-radius:var(--gt-radius-input);
  border:1px solid var(--gt-field-border);
  background:var(--gt-surface);
  text-align:left;
}
.glass-upload-preview[hidden]{display:none}
.glass-upload-preview img{width:56px;height:56px;object-fit:cover;border-radius:.6rem;flex-shrink:0}

.glass-signature-wrapper{padding:.5rem;overflow:hidden;border-radius:var(--gt-radius-card)}
/* Bingkai tetap kaca transparan, area gores terang agar tinta gelap jelas & ekspor PNG bersih */
.glass-signature-wrapper canvas{
  display:block;
  width:100%;
  height:auto;
  cursor:crosshair;
  touch-action:none;
  border-radius:var(--gt-radius-input);
  background:rgba(255,255,255,.92);
}
.glass-radio .form-check-input{cursor:pointer;border-color:var(--gt-muted);background-color:var(--gt-field)}
.glass-radio .form-check-input:checked{background-color:var(--glass-primary);border-color:var(--glass-primary)}
.glass-radio .form-check-label{color:var(--gt-ink);cursor:pointer}

/* Dropdown kaca buram */
.glass-dropdown-wrapper{position:relative;flex:1;min-width:0}
.glass-dropdown-wrapper.is-open{z-index:40}
.glass-dropdown-toggle{
  width:100%;
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:.5rem;
  padding:.38rem 0;
  border:0;
  background:transparent;
  color:var(--gt-ink);
  text-align:left;
  cursor:pointer;
}
.glass-dropdown-toggle.is-placeholder{color:var(--gt-muted)}
.glass-dropdown-toggle i{color:var(--gt-muted);font-size:.9rem;flex-shrink:0;transition:transform .16s ease}
.glass-dropdown-wrapper.is-open .glass-dropdown-toggle i{transform:rotate(180deg)}

.glass-dropdown-menu{
  position:absolute;
  top:calc(100% + .45rem);
  left:0;
  z-index:1060;
  width:100%;
  max-height:240px;
  overflow-y:auto;
  margin:0;
  padding:.45rem!important;
  list-style:none;
  border-radius:var(--gt-radius-input)!important;
  background:var(--gt-pop)!important;
  -webkit-backdrop-filter:var(--gt-blur-pop);
  backdrop-filter:var(--gt-blur-pop);
  border:1px solid var(--gt-border)!important;
  box-shadow:var(--gt-shadow),var(--gt-edge-ring),inset 0 1px 0 var(--gt-shine);
  scrollbar-width:thin;
  scrollbar-color:var(--gt-border) transparent;
}
.glass-dropdown-menu .dropdown-item{
  width:100%;
  text-align:left;
  border:0;
  background:transparent;
  color:var(--gt-ink);
  border-radius:.6rem;
  padding:.52rem .85rem;
  font-size:.94rem;
  transition:background-color .14s ease,color .14s ease;
}
.glass-dropdown-menu .dropdown-item:is(:hover,:focus-visible){background:var(--gt-primary-soft);color:var(--gt-accent-text)}
.glass-dropdown-menu .dropdown-item.active{background:var(--glass-primary);color:var(--gt-primary-ink);font-weight:600}

/* Tombol kaca & aksi laporan */
.btn-glass-primary,.btn-glass-secondary,.btn-glass-danger,.btn-glass-clear,.btn-approve,.btn-reject,.btn-detail{
  border-radius:var(--gt-radius-pill);
  font-weight:600;
  padding:.68rem 1.65rem;
  cursor:pointer;
  transition:translate .16s ease,box-shadow .16s ease,background-color .16s ease,border-color .16s ease,color .16s ease;
}
.btn-sm:is(.btn-glass-primary,.btn-glass-secondary,.btn-glass-danger){padding:.44rem 1.1rem;font-size:.875rem}
.btn-glass-clear{padding:.38rem 1rem;font-size:.875rem}
:is(.btn-approve,.btn-reject,.btn-detail){
  width:100%;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:.45rem;
  padding:.5rem 1rem;
  font-size:.86rem;
}
.btn-glass-primary{
  background:linear-gradient(90deg,#ffc25c,var(--glass-primary));
  border:1px solid color-mix(in srgb,var(--gt-shine) 65%,var(--glass-primary));
  color:var(--gt-primary-ink);
  box-shadow:0 6px 20px var(--gt-primary-glow),inset 0 1px 0 rgba(255,255,255,.45);
}
.btn-glass-primary:is(:hover,:focus-visible){
  translate:0 -2px;
  color:var(--gt-primary-ink);
  background:linear-gradient(90deg,#ffb733,#f08a00);
  box-shadow:0 9px 24px var(--gt-primary-glow),inset 0 1px 0 rgba(255,255,255,.5);
}
.btn-glass-secondary,.btn-glass-clear{
  background:linear-gradient(145deg,var(--gt-surface-top),var(--gt-surface-bottom));
  border:1px solid var(--gt-border);
  color:var(--gt-ink);
  box-shadow:var(--gt-edge-ring),inset 0 1px 0 var(--gt-shine);
  -webkit-backdrop-filter:var(--gt-blur);
  backdrop-filter:var(--gt-blur);
}
.btn-glass-secondary:is(:hover,:focus-visible){
  translate:0 -2px;
  color:var(--gt-ink);
  border-color:var(--glass-primary);
  box-shadow:0 8px 20px var(--gt-primary-soft),inset 0 1px 0 var(--gt-shine);
}
.btn-approve{
  background:var(--gt-success-bg);
  border:1px solid var(--gt-success-border);
  color:var(--gt-success-text);
  box-shadow:inset 0 1px 0 color-mix(in srgb,var(--gt-shine) 40%,transparent);
}
.btn-approve:is(:hover,:focus-visible){translate:0 -1px;background:#15803d;border-color:#15803d;color:#fff}
.btn-glass-danger,.btn-reject{
  background:var(--gt-danger-bg);
  border:1px solid var(--gt-danger-border);
  color:var(--gt-danger-text);
  box-shadow:inset 0 1px 0 color-mix(in srgb,var(--gt-shine) 45%,transparent);
}
.btn-glass-danger{-webkit-backdrop-filter:var(--gt-blur);backdrop-filter:var(--gt-blur)}
:is(.btn-glass-danger,.btn-glass-clear,.btn-reject):is(:hover,:focus-visible){
  translate:0 -2px;
  background:#b42318;
  border-color:#b42318;
  color:#fff;
}
.btn-detail{
  background:var(--gt-primary-soft);
  border:1px solid color-mix(in srgb,var(--glass-primary) 55%,var(--gt-border));
  color:var(--gt-accent-text);
}
.btn-detail:is(:hover,:focus-visible){translate:0 -1px;background:var(--glass-primary);border-color:var(--glass-primary);color:var(--gt-primary-ink)}
.btn-glass-link{
  display:inline-flex;
  align-items:center;
  gap:.2rem;
  padding:0;
  border:0;
  background:transparent;
  color:var(--gt-accent-text);
  font-size:.875rem;
  font-weight:500;
  text-decoration:none;
  cursor:pointer;
}
.btn-glass-link:is(:hover,:focus-visible){text-decoration:underline;color:var(--gt-accent-text)}
.btn:active{scale:.97}
:is(a,button,input,select,textarea,summary):focus-visible{outline:2px solid var(--glass-primary);outline-offset:2px}

/* Penyesuaian kelas bawaan halaman lama */
.text-white:not(.btn,.badge){color:var(--gt-ink)!important}
.text-white-50{color:var(--gt-muted)!important}
:root[data-theme="light"] main [style*="color: #FC9406"],
:root[data-theme="light"] main .text-warning{color:var(--gt-accent-text)!important}
.admin-tile{color:var(--gt-ink)!important;background:var(--gt-surface)!important;border-color:var(--gt-border)!important}

/* Sidebar kaca transparan */
html[data-theme] .role-sidebar{
  color:var(--gt-ink);
  border-color:var(--gt-border);
  background:linear-gradient(155deg,var(--gt-surface-top) 0%,var(--gt-surface) 50%,var(--gt-surface-bottom) 100%);
  -webkit-backdrop-filter:var(--gt-blur);
  backdrop-filter:var(--gt-blur);
  box-shadow:var(--gt-shadow),var(--gt-edge-ring),inset 0 1px 0 var(--gt-shine),inset 0 -1px 0 color-mix(in srgb,var(--glass-primary) 50%,transparent);
}
html[data-theme] .role-sidebar :is(.role-sidebar-nav a,.role-sidebar-footer a,.role-sidebar-toggle){color:var(--gt-ink)}
html[data-theme] .role-sidebar :is(a,button)::after,
html[data-theme] .sidebar-peek-handle{
  background:var(--gt-pop);
  color:var(--gt-ink);
  border-color:var(--gt-border);
  -webkit-backdrop-filter:var(--gt-blur-pop);
  backdrop-filter:var(--gt-blur-pop);
}
html[data-theme="light"] .role-sidebar{text-shadow:none}
html[data-theme="light"] .role-sidebar i{filter:none}
html[data-theme="light"] .role-sidebar :is(.role-sidebar-logo,.role-sidebar-identity,.role-sidebar-toggle,.role-sidebar-footer a){border-color:var(--gt-field-border)}
html[data-theme] .role-sidebar .role-sidebar-brand-copy small{color:var(--gt-accent-text)}
html[data-theme="light"] .role-sidebar .role-sidebar-footer .role-sidebar-logout,
html[data-theme="light"] .role-sidebar .role-sidebar-logout i{color:var(--gt-danger-text)!important}

/* Panel pengaturan tampilan */
.gt-toggle,.gt-panel{
  position:fixed;
  right:1rem;
  z-index:1200;
  border:1px solid var(--gt-border);
  color:var(--gt-ink);
  box-shadow:var(--gt-shadow),var(--gt-edge-ring),inset 0 1px 0 var(--gt-shine);
  -webkit-backdrop-filter:var(--gt-blur-pop);
  backdrop-filter:var(--gt-blur-pop);
}
.gt-toggle{
  bottom:calc(1rem + env(safe-area-inset-bottom,0px));
  width:2.85rem;
  height:2.85rem;
  border-radius:50%;
  background:var(--gt-pop);
  font-size:1.25rem;
  transition:border-color .16s ease,rotate .22s ease;
}
.gt-toggle:hover{border-color:var(--glass-primary);rotate:18deg}
.gt-panel{
  bottom:calc(4.5rem + env(safe-area-inset-bottom,0px));
  width:min(18rem,calc(100vw - 2rem));
  padding:1rem;
  border-radius:var(--gt-radius-card);
  background:var(--gt-pop);
  animation:gt-panel-in .16s ease-out;
}
.gt-panel[hidden]{display:none}
.gt-panel button{cursor:pointer}
.gt-label{font-size:.78rem;color:var(--gt-muted);margin-bottom:.45rem;font-weight:600}
.gt-row{display:flex;align-items:center;justify-content:space-between;gap:.5rem;margin-bottom:.8rem}
.gt-btn{
  flex:1;
  padding:.45rem .6rem;
  border:1px solid var(--gt-field-border);
  border-radius:.7rem;
  background:var(--gt-surface);
  color:inherit;
  font-size:.9rem;
  transition:background-color .15s ease,border-color .15s ease;
}
.gt-btn:hover{border-color:var(--glass-primary);background:var(--gt-primary-soft)}
.gt-btn[aria-pressed="true"],.gt-switch[aria-checked="true"]{
  background:var(--glass-primary);
  border-color:var(--glass-primary);
  color:var(--gt-primary-ink);
  font-weight:600;
}
.gt-swatch,.gt-color{width:2rem;height:2rem;padding:0;border:2px solid var(--gt-border);border-radius:50%;background:var(--c,transparent)}
.gt-swatch:hover{border-color:var(--glass-primary)}
.gt-swatch[aria-pressed="true"]{outline:3px solid var(--glass-primary);outline-offset:1px}
.gt-color::-webkit-color-swatch-wrapper{padding:0}
.gt-color::-webkit-color-swatch{border:0;border-radius:50%}

@keyframes gt-panel-in{from{opacity:0;translate:0 6px}}

@media (max-width:767.98px){
  .stat-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
  .filter-grid,.filter-subgrid{grid-template-columns:1fr}
  .report-card{flex-direction:column;align-items:stretch}
  .report-actions{min-width:0}
  main{padding-bottom:3.75rem}
}
@media (max-width:420px){
  .stat-grid{grid-template-columns:1fr}
}

@media print{
  html,body{background:#fff!important;color:#000!important}
  body::before,.gt-toggle,.gt-panel,.role-sidebar,dialog{display:none!important}
  .glass-card,.glass-card-orange,.glass-card-light,.glass-form-card,.glass-panel,.glass-alert,.gt-step-chip,.stat-card,.report-card{
    background:#fff!important;
    color:#0f172a!important;
    border-color:#cbd5e1!important;
    box-shadow:none!important;
    -webkit-backdrop-filter:none!important;
    backdrop-filter:none!important;
  }
}

/* Transisi halaman ringan */
@view-transition{navigation:auto}
::view-transition-old(root){animation:150ms ease-out both gt-out}
::view-transition-new(root){animation:150ms ease-out both gt-in}
@keyframes gt-out{to{opacity:0}}
@keyframes gt-in{from{opacity:0}}

/* Kurangi gerak (dipilih user atau bawaan sistem) */
html[data-reduced-motion="true"]{scroll-behavior:auto}
html[data-reduced-motion="true"] *,
html[data-reduced-motion="true"] *::before,
html[data-reduced-motion="true"] *::after{animation:none!important;transition:none!important}
html[data-reduced-motion="true"] :is(.btn,.stat-glass-item,.stat-card,.admin-tile,.gt-toggle,[class*="btn-glass"],.btn-approve,.btn-reject,.btn-detail):is(:hover,:active,:focus-visible){translate:none!important;scale:none!important;rotate:none!important;transform:none!important}
html[data-reduced-motion="true"] .role-sidebar a i{transform:none!important}
html[data-reduced-motion="true"]::view-transition-group(*),
html[data-reduced-motion="true"]::view-transition-old(*),
html[data-reduced-motion="true"]::view-transition-new(*){animation:none!important}
@media (prefers-reduced-motion:reduce){
  html:not([data-reduced-motion]) *,
  html:not([data-reduced-motion]) *::before{animation:none!important;transition:none!important}
}
    </style>
    <script>
/* VoxLapor Glass Theme: dimuat di <head> tanpa defer agar warna tidak berkedip */
(() => {
    if (window.GlassTheme) return;
    const root = document.documentElement;
    const KEY_MODE = 'voxLapor.theme';
    const KEY_COLOR = 'voxLapor.bgSecondary';
    const KEY_MOTION = 'voxLapor.reducedMotion';
    const DEFAULT_COLOR = '#3a3f4b';
    const PRESETS = { 'Arang': DEFAULT_COLOR, 'Biru Polban': '#1e3a5f', 'Ungu': '#4c2a6e', 'Teal': '#0f6b70', 'Zamrud': '#1f5c45' };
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
        document.querySelectorAll('[data-gt-color]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.gtColor.toLowerCase() === state.color)));
        const input = document.querySelector('.gt-color');
        if (input) input.value = state.color;
    }

    function setMode(mode) {
        if (mode !== 'light' && mode !== 'dark') return;
        state.mode = mode;
        write(KEY_MODE, mode);
        if (document.startViewTransition && !state.reducedMotion) document.startViewTransition(render);
        else render();
    }
    function setColor(color) {
        if (!/^#[0-9a-f]{6}$/i.test(color || '')) return;
        state.color = color.toLowerCase();
        write(KEY_COLOR, state.color);
        render();
    }
    function setReducedMotion(value) { state.reducedMotion = Boolean(value); write(KEY_MOTION, String(state.reducedMotion)); render(); }
    function reset() { [KEY_MODE, KEY_COLOR, KEY_MOTION].forEach((key) => write(key, null)); load(); render(); }

    /* Helper global dropdown kaca kustom (seragam untuk Lapor.php, Dashboard Petugas & Admin) */
    const customControls = [];
    const dropdownMap = new WeakMap();
    let dropdownDocBound = false;

    function closeAllDropdowns(except = null) {
        customControls.forEach((ctrl) => {
            if (ctrl !== except) ctrl.close();
        });
    }

    function syncDropdown(selectEl) {
        dropdownMap.get(selectEl)?.syncLabel();
    }

    function initDropdowns(scope = document) {
        if (!dropdownDocBound) {
            dropdownDocBound = true;
            document.addEventListener('click', (e) => {
                if (!customControls.some((ctrl) => ctrl.wrapper.contains(e.target))) {
                    closeAllDropdowns();
                }
            });
        }

        scope.querySelectorAll('.glass-input-group .form-select').forEach((selectEl, idx) => {
            if (selectEl.dataset.glassInit) return;
            selectEl.dataset.glassInit = 'true';

            const inputGroup = selectEl.closest('.glass-input-group');
            const card = selectEl.closest('.glass-form-card, .glass-panel, .chart-card');
            const fieldWrap = inputGroup?.parentElement;
            const lainnyaContainer = fieldWrap?.querySelector(':scope > .lainnyaContainer') || null;
            const lainnyaInput = lainnyaContainer?.querySelector('.lainnya') || null;
            const chooseBtn = lainnyaContainer?.querySelector('[data-choose-from-list]') || null;

            selectEl.classList.add('d-none');

            const wrapper = document.createElement('div');
            wrapper.className = 'glass-dropdown-wrapper';

            const menuId = `glassMenu-${selectEl.id || idx}-${customControls.length}`;
            const toggleBtn = document.createElement('button');
            toggleBtn.type = 'button';
            toggleBtn.className = 'glass-dropdown-toggle';
            toggleBtn.setAttribute('aria-haspopup', 'listbox');
            toggleBtn.setAttribute('aria-expanded', 'false');
            toggleBtn.setAttribute('aria-controls', menuId);

            const labelSpan = document.createElement('span');
            labelSpan.className = 'text-truncate';

            const arrowIcon = document.createElement('i');
            arrowIcon.className = 'bi bi-chevron-down';
            arrowIcon.setAttribute('aria-hidden', 'true');
            toggleBtn.append(labelSpan, arrowIcon);

            const menu = document.createElement('ul');
            menu.id = menuId;
            menu.className = 'glass-dropdown-menu d-none';
            menu.setAttribute('role', 'listbox');

            const ctrl = {
                wrapper,
                close() {
                    menu.classList.add('d-none');
                    wrapper.classList.remove('is-open');
                    inputGroup?.classList.remove('is-open');
                    card?.classList.remove('has-open-dropdown');
                    toggleBtn.setAttribute('aria-expanded', 'false');
                },
                open() {
                    closeAllDropdowns(ctrl);
                    menu.classList.remove('d-none');
                    wrapper.classList.add('is-open');
                    inputGroup?.classList.add('is-open');
                    card?.classList.add('has-open-dropdown');
                    toggleBtn.setAttribute('aria-expanded', 'true');
                },
                syncLabel() {
                    const selectedOpt = selectEl.options[selectEl.selectedIndex];
                    const isPlaceholder = !selectedOpt || selectedOpt.disabled || selectedOpt.value === '';
                    labelSpan.textContent = selectedOpt ? selectedOpt.text : 'Pilih opsi';
                    toggleBtn.classList.toggle('is-placeholder', isPlaceholder);
                    menu.querySelectorAll('[role="option"]').forEach((item) => {
                        const active = !isPlaceholder && item.dataset.value === selectedOpt.value;
                        item.classList.toggle('active', active);
                        item.setAttribute('aria-selected', String(active));
                    });
                },
                toggleLainnya(focusInput = false) {
                    if (!lainnyaContainer || !lainnyaInput || !inputGroup) return;
                    const isLainnya = selectEl.value === 'lainnya';
                    if (isLainnya) {
                        ctrl.close();
                        inputGroup.hidden = true;
                        lainnyaContainer.hidden = false;
                        lainnyaInput.required = true;
                        if (focusInput) lainnyaInput.focus();
                    } else {
                        inputGroup.hidden = false;
                        lainnyaContainer.hidden = true;
                        lainnyaInput.required = false;
                        lainnyaInput.value = '';
                    }
                }
            };
            customControls.push(ctrl);
            dropdownMap.set(selectEl, ctrl);

            function renderOptions() {
                menu.innerHTML = '';
                Array.from(selectEl.options).forEach((opt) => {
                    if (opt.disabled) return;
                    const li = document.createElement('li');
                    li.setAttribute('role', 'none');
                    const item = document.createElement('button');
                    item.type = 'button';
                    item.className = 'dropdown-item';
                    item.dataset.value = opt.value;
                    item.setAttribute('role', 'option');
                    item.textContent = opt.text;

                    item.addEventListener('click', (e) => {
                        e.stopPropagation();
                        selectEl.value = opt.value;
                        ctrl.close();
                        selectEl.dispatchEvent(new Event('change', { bubbles: true }));
                        if (opt.value === 'lainnya' && lainnyaInput) lainnyaInput.focus();
                    });

                    li.appendChild(item);
                    menu.appendChild(li);
                });
                ctrl.syncLabel();
            }

            toggleBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                if (menu.classList.contains('d-none')) ctrl.open();
                else ctrl.close();
            });
            toggleBtn.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') ctrl.close();
            });
            menu.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    ctrl.close();
                    toggleBtn.focus();
                }
            });
            selectEl.addEventListener('change', () => {
                ctrl.syncLabel();
                ctrl.toggleLainnya(false);
            });
            if (chooseBtn) {
                chooseBtn.addEventListener('click', () => {
                    selectEl.value = '';
                    ctrl.syncLabel();
                    ctrl.toggleLainnya(false);
                    selectEl.dispatchEvent(new Event('change', { bubbles: true }));
                    toggleBtn.focus();
                });
            }

            new MutationObserver(renderOptions).observe(selectEl, { childList: true, subtree: true });
            renderOptions();
            ctrl.toggleLainnya(false);
            wrapper.append(toggleBtn, menu);
            selectEl.parentNode.appendChild(wrapper);
        });
    }

    function buildPanel() {
        const swatches = Object.entries(PRESETS).map(([name, c]) =>
            `<button type="button" class="gt-swatch" data-gt-color="${c}" style="--c:${c}" title="${name}" aria-label="${name}"></button>`).join('');
        document.body.insertAdjacentHTML('beforeend', `
            <button type="button" class="gt-toggle" aria-label="Pengaturan tampilan" aria-expanded="false" aria-controls="gtPanel"><i class="bi bi-palette" aria-hidden="true"></i></button>
            <div class="gt-panel" id="gtPanel" role="dialog" aria-label="Pengaturan tampilan" hidden>
                <div class="gt-label">Mode tampilan</div>
                <div class="gt-row">
                    <button type="button" class="gt-btn" data-gt-mode="light">Terang</button>
                    <button type="button" class="gt-btn" data-gt-mode="dark">Gelap</button>
                </div>
                <div class="gt-label">Warna tema latar</div>
                <div class="gt-row">${swatches}</div>
                <label class="gt-row small">Warna bebas <input type="color" class="gt-color"></label>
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

    function onReady() {
        buildPanel();
        initDropdowns();
    }

    load();
    render();
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', onReady, { once: true });
    else onReady();

    // Sinkron antar tab & perubahan tema/gerak OS
    window.addEventListener('storage', () => { load(); render(); });
    system.addEventListener('change', () => { load(); render(); });
    reduced.addEventListener('change', () => { load(); render(); });
    window.GlassTheme = { setMode, setColor, setReducedMotion, reset, initDropdowns, syncDropdown };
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