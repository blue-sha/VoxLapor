<?= $this->extend('layout/main') ?>
<?php

/**
 * @var String $nama
 * @var array $laporan
 * @var \CodeIgniter\Pager\Pager|null $pager
 */

$jmlMasuk = $total ?? 0;
helper('auth'); ?>

<?= $this->section('styles') ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
<script>document.documentElement.classList.add('vl-js');</script>
<style>
    /* ============ VoxLapor – Glassmorphism ============ */
    :root {
        --vl-orange: #ff9a3c;
        --vl-orange-2: #ff7a1a;
        --vl-ink: #1b1006;
        --vl-dim: rgba(255, 255, 255, .74);
        --vl-ease: cubic-bezier(.2, .7, .2, 1);
    }

    body { background: #0b0910; }

    .vl-page {
        position: relative;
        font-family: 'Poppins', system-ui, sans-serif;
        color: #fff;
        overflow-x: clip;
    }
    .vl-page .vl-dim { color: var(--vl-dim); }

    /* ---------- Latar: blob cahaya yang bergerak pelan ---------- */
    .vl-bg { position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none; }
    .vl-blob { position: absolute; border-radius: 50%; filter: blur(100px); will-change: transform; }
    .vl-blob.b1 { width: 560px; height: 560px; left: -160px; top: -120px; background: #3b3fd8; opacity: .5; animation: vlDrift1 22s ease-in-out infinite alternate; }
    .vl-blob.b2 { width: 620px; height: 620px; right: -180px; top: 180px; background: #c2641c; opacity: .45; animation: vlDrift2 26s ease-in-out infinite alternate; }
    .vl-blob.b3 { width: 520px; height: 520px; left: 20%; bottom: -200px; background: #7a4a22; opacity: .5; animation: vlDrift3 30s ease-in-out infinite alternate; }
    @keyframes vlDrift1 { to { transform: translate(160px, 110px) scale(1.15); } }
    @keyframes vlDrift2 { to { transform: translate(-190px, 90px) scale(.9); } }
    @keyframes vlDrift3 { to { transform: translate(140px, -120px) scale(1.2); } }

    .vl-content { position: relative; z-index: 1; }
    .vl-shell { display: flex; flex-direction: column; gap: 24px; padding-bottom: 56px; }

    /* ---------- Panel kaca + sorotan mengikuti kursor ---------- */
    .vl-glass {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(255, 255, 255, .15), rgba(255, 255, 255, .05));
        border: 1px solid rgba(255, 255, 255, .18);
        -webkit-backdrop-filter: blur(22px) saturate(140%);
        backdrop-filter: blur(22px) saturate(140%);
        box-shadow: 0 20px 50px rgba(0, 0, 0, .35), inset 0 1px 0 rgba(255, 255, 255, .22);
        border-radius: 24px;
    }
    .vl-glass::before {
        content: "";
        position: absolute; inset: 0;
        pointer-events: none;
        background: radial-gradient(420px circle at var(--mx, 50%) var(--my, 0%), rgba(255, 255, 255, .16), transparent 60%);
        opacity: 0;
        transition: opacity .35s;
    }
    .vl-glass:hover::before { opacity: 1; }
    .vl-pad { padding: 32px; }
    .vl-head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; padding: 22px 32px 0; }
    .vl-head h2 { margin: 0; font-size: 1.1rem; font-weight: 600; }

    /* ---------- Animasi masuk & scroll reveal ---------- */
    .vl-up { animation: vlUp .9s var(--vl-ease) backwards; animation-delay: calc(var(--d, 0) * 1ms); }
    @keyframes vlUp { from { opacity: 0; transform: translateY(28px); filter: blur(8px); } }

    .vl-js .vl-reveal {
        opacity: 0;
        transform: translateY(34px) scale(.98);
        transition: opacity .8s var(--vl-ease), transform .8s var(--vl-ease);
        transition-delay: calc(var(--d, 0) * 1ms);
    }
    .vl-js .vl-reveal.is-visible { opacity: 1; transform: none; }

    @keyframes vlFloat { 50% { transform: translateY(-12px); } }

    /* ---------- Hero ---------- */
    .vl-hero { padding: 56px 0 24px; text-align: center; }
    .vl-hero #Polban { width: 96px; height: auto; animation: vlFloat 6s ease-in-out infinite; filter: drop-shadow(0 12px 28px rgba(255, 154, 60, .45)); }
    .vl-hero h1 { margin: 20px 0 0; font-weight: 700; font-size: clamp(2rem, 4.5vw, 3rem); line-height: 1.15; letter-spacing: -.5px; }
    .vl-tag {
        margin: 14px 0 6px; font-size: 1.15rem; font-weight: 600;
        background: linear-gradient(90deg, #ffb066, #ffffff, #ff7a1a, #ffb066);
        background-size: 300% 100%;
        -webkit-background-clip: text; background-clip: text; color: transparent;
        animation: vlShimmer 6s linear infinite;
    }
    @keyframes vlShimmer { to { background-position: -300% 0; } }
    .vl-hero .vl-lead { max-width: 600px; margin: 0 auto; font-size: .95rem; line-height: 1.7; }

    /* ---------- Layanan / ringkasan ---------- */
    .vl-overview h2 { margin: 0 0 28px; text-align: center; font-size: clamp(1.3rem, 2.6vw, 1.7rem); font-weight: 600; }
    .vl-two { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr); gap: 32px; align-items: center; }
    .vl-stat { position: relative; padding: 24px; border-radius: 20px; background: rgba(0, 0, 0, .28); border: 1px solid rgba(255, 255, 255, .14); }
    .vl-stat p { margin: 0; }
    .vl-num { font-size: 4rem; font-weight: 700; line-height: 1; color: #ffb066; font-variant-numeric: tabular-nums; }
    .vl-illus { display: flex; justify-content: center; animation: vlFloat 7s ease-in-out infinite; }
    .vl-illus img { max-width: 100%; max-height: 320px; filter: drop-shadow(0 24px 40px rgba(0, 0, 0, .45)); }

    /* ---------- Tombol ---------- */
    .vl-btn {
        position: relative; overflow: hidden;
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        min-height: 44px; padding: 0 22px;
        border-radius: 999px; border: 1px solid rgba(255, 255, 255, .28);
        background: rgba(255, 255, 255, .1); color: #fff;
        font: 500 14px 'Poppins', system-ui, sans-serif; text-decoration: none; cursor: pointer;
        transition: transform .25s var(--vl-ease), background .25s, box-shadow .25s, color .25s;
    }
    .vl-btn:hover { background: rgba(255, 255, 255, .2); color: #fff; transform: translateY(-2px); }
    .vl-btn:active { transform: scale(.96); }
    .vl-btn:focus-visible { outline: 3px solid #ffd2a3; outline-offset: 3px; }
    .vl-btn::after {
        content: ""; position: absolute; top: 0; left: -60%; width: 40%; height: 100%;
        background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .4), transparent);
        transform: skewX(-20deg); transition: left .6s;
    }
    .vl-btn:hover::after { left: 130%; }
    .vl-btn-pri {
        background: linear-gradient(135deg, #ffa94d, var(--vl-orange-2)); border-color: transparent;
        color: var(--vl-ink); font-weight: 600;
        box-shadow: 0 10px 28px rgba(255, 122, 26, .35);
        animation: vlPulse 2.8s infinite;
    }
    .vl-btn-pri:hover { color: var(--vl-ink); background: linear-gradient(135deg, #ffb566, #ff861f); }
    @keyframes vlPulse {
        0%   { box-shadow: 0 10px 28px rgba(255, 122, 26, .35), 0 0 0 0 rgba(255, 154, 60, .55); }
        70%  { box-shadow: 0 10px 28px rgba(255, 122, 26, .35), 0 0 0 16px rgba(255, 154, 60, 0); }
        100% { box-shadow: 0 10px 28px rgba(255, 122, 26, .35), 0 0 0 0 rgba(255, 154, 60, 0); }
    }
    .vl-ripple { position: absolute; border-radius: 50%; background: rgba(255, 255, 255, .5); transform: scale(0); animation: vlRipple .6s linear; pointer-events: none; }
    @keyframes vlRipple { to { transform: scale(4); opacity: 0; } }

    /* ---------- Filter ---------- */
    .vl-filter { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; padding: 20px 32px 28px; }
    .vl-chip { min-height: 48px; border-radius: 16px; font-size: .95rem; }
    .vl-chip.is-active { background: linear-gradient(135deg, #ffa94d, var(--vl-orange-2)); border-color: transparent; color: var(--vl-ink); font-weight: 600; animation: vlPop .4s var(--vl-ease); }
    @keyframes vlPop { 50% { transform: scale(1.06); } }

    /* ---------- Daftar riwayat (tabel dibuat sebagai kartu kaca) ---------- */
    .vl-history .table-responsive { overflow: visible; }
    .vl-table.table { display: block; width: 100%; margin: 0; --bs-table-bg: transparent; --bs-table-color: #fff; }
    .vl-table.table tbody { display: flex; flex-direction: column; gap: 12px; padding: 20px 32px 28px; }
    .vl-table.table tbody tr {
        display: grid; grid-template-columns: minmax(110px, .8fr) minmax(0, 1.3fr) minmax(0, 1.3fr) auto auto;
        gap: 16px; align-items: center;
        padding: 18px 22px; border-radius: 20px;
        background: rgba(0, 0, 0, .26); border: 1px solid rgba(255, 255, 255, .12);
        transition: transform .3s var(--vl-ease), background .3s, border-color .3s, box-shadow .3s;
    }
    .vl-table.table tbody tr:hover { transform: translateY(-3px); background: rgba(255, 154, 60, .1); border-color: rgba(255, 154, 60, .4); box-shadow: 0 14px 30px rgba(0, 0, 0, .35); }
    .vl-table.table td { display: block; padding: 0; border: 0; background: transparent; color: #fff; box-shadow: none; }
    .vl-table.table tr.vl-empty-row { display: block; text-align: center; }
    .vl-table.table tr.vl-empty-row:hover { transform: none; background: rgba(0, 0, 0, .26); border-color: rgba(255, 255, 255, .12); box-shadow: none; }
    .vl-table .vl-empty-row.d-none { display: none; }
    .vl-row-in { animation: vlRowIn .6s var(--vl-ease) backwards; animation-delay: calc(var(--i, 0) * 70ms); }
    @keyframes vlRowIn { from { opacity: 0; transform: translateX(-30px) scale(.98); } }

    .vl-obj { display: block; font-size: 1.05rem; font-weight: 600; }
    .vl-meta { font-size: .8rem; color: var(--vl-dim); }
    .vl-badge { display: inline-flex; align-items: center; gap: 7px; padding: 6px 14px; border-radius: 999px; font-size: .75rem; font-weight: 600; border: 1px solid; white-space: nowrap; }
    .vl-badge::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
    .vl-st-menunggu { color: #d6d9e6; background: rgba(255, 255, 255, .1); border-color: rgba(255, 255, 255, .25); }
    .vl-st-diproses { color: #ffbb7a; background: rgba(255, 154, 60, .18); border-color: rgba(255, 154, 60, .4); }
    .vl-st-diproses::before { animation: vlBlink 1.4s ease-in-out infinite; }
    .vl-st-tindak-lanjut { color: #a9bbff; background: rgba(100, 120, 255, .2); border-color: rgba(130, 150, 255, .45); }
    .vl-st-selesai { color: #7ee2a8; background: rgba(60, 200, 120, .16); border-color: rgba(90, 220, 150, .4); }
    .vl-st-ditolak { color: #ffa0a0; background: rgba(255, 90, 90, .16); border-color: rgba(255, 120, 120, .4); }
    @keyframes vlBlink { 50% { opacity: .25; transform: scale(.7); } }
    .vl-btn.vl-detail { min-height: 40px; padding: 0 18px; }
    .vl-btn.vl-detail i { transition: transform .3s var(--vl-ease); }
    .vl-btn.vl-detail:hover i { transform: scale(1.25) rotate(-8deg); }

    /* ---------- Pagination CodeIgniter ---------- */
    .vl-pager { padding: 0 32px 28px; }
    .vl-pager .pagination { justify-content: center; flex-wrap: wrap; gap: 6px; margin: 0; }
    .vl-pager .page-link { border-radius: 12px !important; background: rgba(255, 255, 255, .08); color: #fff; border: 1px solid rgba(255, 255, 255, .18); transition: transform .25s var(--vl-ease), background .25s; }
    .vl-pager .page-link:hover { background: rgba(255, 255, 255, .2); color: #fff; transform: translateY(-2px); }
    .vl-pager .active > .page-link { background: linear-gradient(135deg, #ffa94d, var(--vl-orange-2)); border-color: transparent; color: var(--vl-ink); font-weight: 600; }
    .vl-pager .disabled > .page-link { opacity: .45; background: rgba(255, 255, 255, .04); color: #fff; }

    /* ============ Animasi tambahan ============ */
    .vl-progress { position: fixed; top: 0; left: 0; right: 0; height: 3px; z-index: 2000; transform-origin: 0 50%; transform: scaleX(0); background: linear-gradient(90deg, #ffa94d, #ff7a1a, #3b3fd8); box-shadow: 0 0 12px rgba(255, 154, 60, .8); pointer-events: none; }
    .vl-parallax { position: absolute; inset: -60px; transition: transform .6s ease-out; will-change: transform; }
    .vl-dot { position: absolute; bottom: -12px; border-radius: 50%; background: rgba(255, 200, 140, .85); box-shadow: 0 0 10px rgba(255, 170, 90, .8); opacity: 0; animation: vlRise linear infinite; }
    @keyframes vlRise { 10% { opacity: .85; } 90% { opacity: .5; } 100% { transform: translate(40px, -110vh); opacity: 0; } }

    .vl-content { transition: opacity .3s ease, transform .3s ease, filter .3s ease; }
    .vl-leaving .vl-content { opacity: 0; transform: scale(.985); filter: blur(6px); }

    .vl-hero > .container { will-change: transform, opacity; }
    .vl-hero h1 { perspective: 600px; }
    .vl-js .vl-split { visibility: hidden; animation: vlShowFallback 0s 2s forwards; }
    .vl-split.is-split { visibility: visible; animation: none; }
    @keyframes vlShowFallback { to { visibility: visible; } }
    .vl-split .vl-word { display: inline-block; animation: vlWord .85s var(--vl-ease) backwards; animation-delay: calc(var(--w) * 110ms + 150ms); }
    @keyframes vlWord { from { opacity: 0; transform: translateY(40px) rotateX(-55deg); filter: blur(10px); } }

    .vl-overview h2::after { content: ""; display: block; height: 3px; width: 80px; margin: 14px auto 0; border-radius: 2px; background: linear-gradient(90deg, #ffa94d, #ff7a1a); transition: width .9s var(--vl-ease) .5s; }
    .vl-js .vl-overview:not(.is-visible) h2::after { width: 0; }

    .vl-tilt { transform: perspective(900px) rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg)); transition: transform .2s ease-out; will-change: transform; }
    .vl-magnet { display: inline-block; padding: 10px; margin: calc(1.5rem - 10px) -10px -10px; transition: transform .25s var(--vl-ease); }

    @property --vl-angle { syntax: '<angle>'; inherits: false; initial-value: 0deg; }
    @keyframes vlAngle { to { --vl-angle: 360deg; } }
    .vl-stat::after {
        content: ""; position: absolute; inset: 0; border-radius: inherit; padding: 1.5px; pointer-events: none;
        background: conic-gradient(from var(--vl-angle), transparent 0 70%, #ffb066 85%, transparent 100%);
        -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0); -webkit-mask-composite: xor;
        mask: linear-gradient(#000 0 0) content-box exclude, linear-gradient(#000 0 0);
        animation: vlAngle 4s linear infinite;
    }

    .vl-illus { position: relative; isolation: isolate; }
    .vl-illus::before {
        content: ""; position: absolute; z-index: -1; width: min(300px, 80%); aspect-ratio: 1; border-radius: 50%;
        background: conic-gradient(rgba(255, 154, 60, 0), rgba(255, 154, 60, .6), rgba(59, 63, 216, .55), rgba(255, 154, 60, 0));
        filter: blur(30px); animation: vlSpin 10s linear infinite;
    }
    @keyframes vlSpin { to { transform: rotate(360deg); } }

    .vl-filter { position: relative; }
    .vl-chip { z-index: 1; }
    .vl-indicator { position: absolute; top: 0; left: 0; z-index: 0; border-radius: 16px; background: linear-gradient(135deg, #ffa94d, var(--vl-orange-2)); box-shadow: 0 8px 22px rgba(255, 122, 26, .35); opacity: 0; pointer-events: none; transition: transform .45s var(--vl-ease), width .45s var(--vl-ease), height .45s var(--vl-ease); }
    .vl-indicator.is-ready { opacity: 1; }
    .vl-js .vl-chip.is-active, .vl-js .vl-chip.is-active:hover { background: transparent; border-color: transparent; transform: none; animation: none; }

    .vl-table.table tbody tr { position: relative; overflow: hidden; }
    .vl-table.table tbody tr::before { content: ""; position: absolute; top: 0; left: -40%; width: 30%; height: 100%; background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .12), transparent); transform: skewX(-20deg); transition: left .7s; pointer-events: none; }
    .vl-table.table tbody tr:hover::before { left: 120%; }
    .vl-row-out { animation: vlRowOut .22s ease forwards; }
    @keyframes vlRowOut { to { opacity: 0; transform: translateX(30px) scale(.97); } }

    @media print { .vl-progress { display: none !important; } }

    /* ---------- Responsif ---------- */
    @media (max-width: 860px) {
        .vl-two { grid-template-columns: 1fr; }
        .vl-pad { padding: 22px; }
        .vl-head { padding: 20px 22px 0; }
        .vl-filter { grid-template-columns: repeat(2, minmax(0, 1fr)); padding: 18px 22px 24px; }
        .vl-table.table tbody { padding: 16px 22px 24px; }
        .vl-table.table tbody tr { grid-template-columns: 1fr; gap: 8px; }
        .vl-pager { padding: 0 22px 24px; }
    }

    /* ---------- Aksesibilitas & cetak ---------- */
    @media (prefers-reduced-motion: reduce) {
        .vl-page *, .vl-page *::before, .vl-page *::after { animation: none !important; transition: none !important; }
        .vl-js .vl-reveal { opacity: 1; transform: none; }
    }
    @media print {
        body { background: #fff; }
        .vl-bg, .vl-hero, .vl-filter, .vl-btn, .vl-pager { display: none !important; }
        .vl-page, .vl-table.table td { color: #000; }
        .vl-glass { background: #fff; box-shadow: none; border-color: #ccc; -webkit-backdrop-filter: none; backdrop-filter: none; }
        .vl-table.table tbody tr { background: #fff; border-color: #ccc; }
        .vl-page .vl-dim, .vl-meta { color: #333; }
        .vl-js .vl-reveal { opacity: 1; transform: none; }
    }
</style>
<?= $this->endsection() ?>

<?= $this->section('content') ?>

<div class="vl-page">
    <div class="vl-progress" aria-hidden="true"></div>
    <div class="vl-bg" aria-hidden="true">
        <div class="vl-parallax">
            <div class="vl-blob b1"></div>
            <div class="vl-blob b2"></div>
            <div class="vl-blob b3"></div>
        </div>
    </div>

    <div class="vl-content">
        <div class="vl-hero" id="content-1">
            <div class="container">
                <div class="vl-up" style="--d:0">
                    <img src="<?= base_url('/assets/Polban.png') ?>" id="Polban" alt="Logo Politeknik Negeri Bandung">
                </div>
                <h1 class="vl-split">Selamat datang di VoxLapor</h1>
                <h4 class="vl-tag vl-up" style="--d:800">Suara anda, Perubahan untuk kita</h4>
                <p class="vl-lead vl-dim vl-up" style="--d:1000">Sampaikan aspirasi, laporan, dan pengaduan terkait fasilitas serta sarana prasarana kampus dengan mudah dan cepat</p>
            </div>
        </div>

        <?php $totalLaporan = count($laporan); ?>
        <section class="vl-dashboard">
            <div class="container vl-shell">

                <div class="vl-glass vl-pad vl-overview vl-reveal">
                    <h2>Layanan Pengaduan/Keluhan Sarana Prasarana</h2>
                    <div class="vl-two">
                        <div>
                            <div class="vl-tilt">
                            <div class="vl-stat vl-reveal" style="--d:150">
                                <p class="vl-dim fw-medium mb-2">Total Laporan Saya</p>
                                <p class="d-flex align-items-baseline gap-2">
                                    <span class="vl-num" data-count="<?= (int) $jmlMasuk ?>"><?= (int) $jmlMasuk ?></span>
                                    <span class="vl-dim">Laporan</span>
                                </p>
                            </div>
                            </div>
                            <div class="vl-magnet">
                                <a href="<?= site_url('user/lapor') ?>" class="vl-btn vl-btn-pri">
                                    <i class="bi bi-plus-circle" aria-hidden="true"></i>Buat Pengaduan
                                </a>
                            </div>
                        </div>
                        <div class="vl-tilt">
                            <div class="vl-illus">
                                <img
                                    src="<?= base_url('assets/formulir-1.svg') ?>"
                                    class="img-lapor"
                                    alt="Ilustrasi formulir pengaduan">
                            </div>
                        </div>
                    </div>
                </div>

                <section class="vl-glass vl-reveal vl-history" aria-labelledby="riwayat-title">
                    <div class="vl-head">
                        <h2 id="riwayat-title">Filter Riwayat</h2>
                        <button type="button" class="vl-btn" onclick="window.print()">
                            <i class="bi bi-printer" aria-hidden="true"></i>Cetak / Export
                        </button>
                    </div>

                    <div class="vl-filter">
                        <span class="vl-indicator" aria-hidden="true"></span>
                        <button type="button" class="vl-btn vl-chip dashboard-filter-button is-active" data-report-filter="semua" aria-pressed="true">Semua</button>
                        <button type="button" class="vl-btn vl-chip dashboard-filter-button" data-report-filter="selesai" aria-pressed="false">Selesai</button>
                        <button type="button" class="vl-btn vl-chip dashboard-filter-button" data-report-filter="diproses" aria-pressed="false">Diproses</button>
                        <button type="button" class="vl-btn vl-chip dashboard-filter-button" data-report-filter="lainnya" aria-pressed="false">Lainnya</button>
                    </div>

                    <div class="vl-head" style="padding-top:0">
                        <h2>Daftar Riwayat Pengaduan</h2>
                        <span class="small vl-dim"><?= (int) $totalLaporan ?> laporan</span>
                    </div>

                    <div class="wadah-tabel" id="user-wadah-tabel" data-ajax-pagination>
                        <div class="table-responsive">
                            <table class="table align-middle vl-table mb-0" role="table">
                                <tbody role="rowgroup">
                                    <?php foreach ($laporan as $l): ?>
                                        <?php
                                        $status = strtolower(trim((string) ($l['status'] ?? 'menunggu')));
                                        $prioritas = strtolower(trim(str_replace('_', ' ', (string) ($l['prioritas'] ?? ''))));
                                        $statusKey = str_replace(' ', '-', $status);
                                        $statusClass = in_array($statusKey, ['menunggu', 'diproses', 'tindak-lanjut', 'selesai', 'ditolak'], true)
                                            ? 'vl-st-' . $statusKey
                                            : 'vl-st-menunggu';
                                        $prioritasLabel = $prioritas === '' ? '-' : ucwords($prioritas);
                                        ?>
                                        <tr role="row" data-report-row data-status="<?= esc($status, 'attr') ?>">
                                            <td role="cell" class="dashboard-history-reporter">
                                                <div class="vl-meta">Nama</div>
                                                <div class="fw-semibold"><?= esc($l['nama_pelapor']) ?></div>
                                            </td>
                                            <td role="cell">
                                                <span class="vl-obj dashboard-history-object"><?= esc($l['objek'] ?? '-') ?></span>
                                                <div class="vl-meta dashboard-history-priority">Prioritas: <?= esc($prioritasLabel) ?></div>
                                                <div class="vl-meta dashboard-history-number"><?= esc($l['nomor_laporan'] ?? '-') ?></div>
                                            </td>
                                            <td role="cell">
                                                <div class="fw-medium small"><?= esc($l['gedung'] ?? '-') ?>, Lantai <?= esc($l['lantai'] ?? '-') ?>, <?= esc($l['ruangan'] ?? '-') ?></div>
                                            </td>
                                            <td role="cell"><span class="vl-badge <?= esc($statusClass, 'attr') ?>"><?= esc(ucfirst($status)) ?></span></td>
                                            <td role="cell">
                                                <a href="<?= site_url('user/detail/' . (int) ($l['id'] ?? 0)) ?>" class="vl-btn vl-detail">
                                                    <i class="bi bi-eye" aria-hidden="true"></i>Detail
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr role="row" data-report-empty class="vl-empty-row <?= $totalLaporan > 0 ? 'd-none' : '' ?>">
                                        <td role="cell" class="vl-dim py-3">
                                            <?= $totalLaporan > 0 ? 'Tidak ada laporan yang sesuai dengan filter ini.' : 'Anda belum memiliki laporan.' ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="pagination-wrap vl-pager">
                            <?= $pager ? $pager->links() : '' ?>
                        </div>
                    </div>
                </section>
            </div>
        </section>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const fine = window.matchMedia('(pointer: fine)').matches;
        const hasIO = 'IntersectionObserver' in window;
        const page = document.querySelector('.vl-page');
        const $$ = function(sel) { return Array.from(document.querySelectorAll(sel)); };

        /* 1. Judul hero muncul kata demi kata */
        const split = document.querySelector('.vl-split');
        if (split) {
            if (!reduce) {
                const esc = function(t) { return t.replace(/[&<>]/g, function(c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;'}[c]; }); };
                const words = split.textContent.trim().split(/\s+/);
                split.setAttribute('aria-label', words.join(' '));
                split.innerHTML = words.map(function(w, i) {
                    return '<span class="vl-word" aria-hidden="true" style="--w:' + i + '">' + esc(w) + '</span>';
                }).join(' ');
            }
            split.classList.add('is-split');
        }

        /* 2. Scroll reveal */
        const revealIO = hasIO ? new IntersectionObserver(function(entries) {
            entries.forEach(function(e) {
                if (e.isIntersecting) { e.target.classList.add('is-visible'); revealIO.unobserve(e.target); }
            });
        }, { threshold: .12 }) : null;
        $$('.vl-reveal').forEach(function(el) { revealIO ? revealIO.observe(el) : el.classList.add('is-visible'); });

        /* 3. Hitung naik untuk "Total Laporan Saya" */
        const countIO = hasIO && !reduce ? new IntersectionObserver(function(entries) {
            entries.forEach(function(e) {
                if (!e.isIntersecting) return;
                const el = e.target, target = parseInt(el.dataset.count, 10) || 0;
                countIO.unobserve(el);
                if (target === 0) return;
                const t0 = performance.now(), dur = 1400;
                (function tick(t) {
                    const p = Math.min((t - t0) / dur, 1);
                    el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(tick);
                })(t0);
            });
        }, { threshold: .6 }) : null;
        $$('[data-count]').forEach(function(el) { if (countIO) { el.textContent = '0'; countIO.observe(el); } });

        /* 4. Sorotan kaca mengikuti kursor */
        $$('.vl-glass').forEach(function(el) {
            el.addEventListener('pointermove', function(e) {
                const r = el.getBoundingClientRect();
                el.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                el.style.setProperty('--my', (e.clientY - r.top) + 'px');
            });
        });

        /* 5. Ripple pada tombol */
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.vl-btn');
            if (!btn || reduce) return;
            const r = btn.getBoundingClientRect(), size = Math.max(r.width, r.height);
            const dot = document.createElement('span');
            dot.className = 'vl-ripple';
            dot.style.cssText = 'width:' + size + 'px;height:' + size + 'px;left:' + (e.clientX - r.left - size / 2) + 'px;top:' + (e.clientY - r.top - size / 2) + 'px';
            btn.appendChild(dot);
            setTimeout(function() { dot.remove(); }, 650);
        });

        /* 6. Transisi keluar halaman saat membuka tautan tombol */
        document.addEventListener('click', function(e) {
            const a = e.target.closest('a.vl-btn[href]');
            if (!a || reduce || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || a.target === '_blank') return;
            const url = new URL(a.href, location.href);
            if (url.origin !== location.origin || (url.pathname === location.pathname && url.hash)) return;
            e.preventDefault();
            page.classList.add('vl-leaving');
            setTimeout(function() { location.href = a.href; }, 300);
        });
        window.addEventListener('pageshow', function() { page.classList.remove('vl-leaving'); });

        /* 7. Partikel cahaya + parallax latar mengikuti kursor */
        const layer = document.querySelector('.vl-parallax');
        if (layer && !reduce) {
            for (let i = 0; i < 16; i++) {
                const d = document.createElement('i'), size = 2 + Math.random() * 4;
                d.className = 'vl-dot';
                d.style.cssText = 'left:' + (Math.random() * 100) + '%;width:' + size + 'px;height:' + size + 'px;animation-duration:' + (16 + Math.random() * 18) + 's;animation-delay:-' + (Math.random() * 30) + 's';
                layer.appendChild(d);
            }
            if (fine) {
                window.addEventListener('pointermove', function(e) {
                    const x = e.clientX / window.innerWidth - .5, y = e.clientY / window.innerHeight - .5;
                    layer.style.transform = 'translate3d(' + (x * -50) + 'px,' + (y * -40) + 'px,0)';
                }, { passive: true });
            }
        }

        /* 8. Kartu miring 3D + tombol magnetis */
        if (!reduce && fine) {
            $$('.vl-tilt').forEach(function(el) {
                el.addEventListener('pointermove', function(e) {
                    const r = el.getBoundingClientRect();
                    el.style.setProperty('--ry', (((e.clientX - r.left) / r.width - .5) * 14) + 'deg');
                    el.style.setProperty('--rx', (-((e.clientY - r.top) / r.height - .5) * 14) + 'deg');
                });
                el.addEventListener('pointerleave', function() { el.style.setProperty('--rx', '0deg'); el.style.setProperty('--ry', '0deg'); });
            });
            $$('.vl-magnet').forEach(function(el) {
                el.addEventListener('pointermove', function(e) {
                    const r = el.getBoundingClientRect();
                    el.style.transform = 'translate(' + ((e.clientX - r.left - r.width / 2) * .25) + 'px,' + ((e.clientY - r.top - r.height / 2) * .35) + 'px)';
                });
                el.addEventListener('pointerleave', function() { el.style.transform = ''; });
            });
        }

        /* 9. Progress scroll + hero parallax */
        const bar = document.querySelector('.vl-progress');
        const heroBox = document.querySelector('.vl-hero > .container');
        let ticking = false;
        function onScroll() {
            ticking = false;
            const max = document.documentElement.scrollHeight - window.innerHeight, sy = window.scrollY;
            if (bar) bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(sy / max, 1) : 0) + ')';
            if (heroBox && !reduce && sy < 900) {
                heroBox.style.transform = 'translateY(' + (sy * .28) + 'px)';
                heroBox.style.opacity = Math.max(0, 1 - sy / 650);
            }
        }
        window.addEventListener('scroll', function() { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
        onScroll();

        /* 10. Filter riwayat: indikator geser, baris keluar-masuk */
        const filterButtons = $$('[data-report-filter]');
        const indicator = document.querySelector('.vl-indicator');
        let currentFilter = 'semua';

        function moveIndicator(instant) {
            const a = document.querySelector('.vl-chip.is-active');
            if (!a || !indicator) return;
            if (instant) indicator.style.transition = 'none';
            indicator.style.width = a.offsetWidth + 'px';
            indicator.style.height = a.offsetHeight + 'px';
            indicator.style.transform = 'translate(' + a.offsetLeft + 'px,' + a.offsetTop + 'px)';
            indicator.classList.add('is-ready');
            if (instant) { void indicator.offsetWidth; indicator.style.transition = ''; }
        }
        moveIndicator(true);
        window.addEventListener('resize', function() { moveIndicator(true); });
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(function() { moveIndicator(true); });

        function applyFilter(filter, animate) {
            const rows = $$('[data-report-row]');
            const emptyRow = document.querySelector('[data-report-empty]');
            let visible = 0;
            rows.forEach(function(row) {
                const status = row.dataset.status;
                const matches = filter === 'semua' || status === filter ||
                    (filter === 'lainnya' && status !== 'selesai' && status !== 'diproses');
                clearTimeout(row._out);
                if (matches) visible++;
                if (!matches && animate && !reduce && !row.classList.contains('d-none')) {
                    row.classList.add('vl-row-out');
                    row._out = setTimeout(function() { row.classList.add('d-none'); row.classList.remove('vl-row-out'); }, 220);
                } else {
                    row.classList.remove('vl-row-out');
                    row.classList.toggle('d-none', !matches);
                }
            });
            if (emptyRow) emptyRow.classList.toggle('d-none', visible > 0);
        }

        function playRows() {
            if (reduce) return;
            let i = 0;
            $$('[data-report-row]:not(.d-none)').forEach(function(row) {
                row.classList.remove('vl-row-in');
                void row.offsetWidth;
                row.style.setProperty('--i', i++);
                row.classList.add('vl-row-in');
            });
        }

        filterButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                currentFilter = button.dataset.reportFilter;
                filterButtons.forEach(function(b) {
                    const active = b === button;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                moveIndicator(false);
                applyFilter(currentFilter, true);
                setTimeout(playRows, reduce ? 0 : 240);
            });
        });

        /* Baris tampil berurutan saat daftar pertama kali terlihat */
        const table = document.getElementById('user-wadah-tabel');
        if (table && hasIO) {
            const tableIO = new IntersectionObserver(function(entries) {
                if (entries[0].isIntersecting) { playRows(); tableIO.disconnect(); }
            }, { threshold: .15 });
            tableIO.observe(table);
        }

        /* Setelah pagination AJAX mengganti isi tabel: terapkan filter aktif + animasikan ulang */
        const host = document.querySelector('.vl-history');
        if (host) {
            let queued = false;
            new MutationObserver(function(records) {
                const real = records.some(function(r) {
                    return Array.from(r.addedNodes).concat(Array.from(r.removedNodes)).some(function(n) {
                        return !(n.classList && n.classList.contains('vl-ripple'));
                    });
                });
                if (!real || queued) return;
                queued = true;
                requestAnimationFrame(function() {
                    queued = false;
                    applyFilter(currentFilter, false);
                    playRows();
                });
            }).observe(host, { childList: true, subtree: true });
        }
    });
</script>

<?= $this->endsection() ?>