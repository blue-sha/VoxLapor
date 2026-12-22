<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
  :root {
    --vox-blue: #1304E3;
    --vox-cyan: #22d3ee;
    --vox-gold: #FFC107;
  }

  #vox-splash {
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: #020308;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    overflow: hidden;
    transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.75s ease;
  }

  #vox-splash.is-done {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
  }

  .vox-grid-bg {
    position: absolute;
    inset: -20%;
    background-image:
      linear-gradient(rgba(56, 189, 248, 0.08) 1px, transparent 1px),
      linear-gradient(90deg, rgba(19, 4, 227, 0.14) 1px, transparent 1px);
    background-size: 56px 56px;
    transform: perspective(700px) rotateX(58deg) translateY(-10%);
    mask-image: radial-gradient(circle at 50% 50%, #000 18%, transparent 72%);
    animation: voxGridDrift 12s linear infinite;
  }

  .vox-aurora {
    position: absolute;
    width: 680px;
    height: 680px;
    border-radius: 50%;
    background: conic-gradient(
      from 0deg,
      transparent 0deg,
      rgba(19, 4, 227, 0.55) 95deg,
      rgba(34, 211, 238, 0.45) 185deg,
      rgba(255, 193, 7, 0.42) 275deg,
      transparent 360deg
    );
    filter: blur(70px);
    animation: voxSpin 9s linear infinite;
  }

  .vox-scanline {
    position: absolute;
    inset: 0;
    background: linear-gradient(
      to bottom,
      transparent 0%,
      rgba(255, 255, 255, 0.04) 48%,
      rgba(34, 211, 238, 0.14) 50%,
      transparent 52%,
      transparent 100%
    );
    animation: voxScan 2.6s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    pointer-events: none;
  }

  .vox-splash-stage {
    position: relative;
    z-index: 3;
    text-align: center;
    padding: 2rem 1.5rem;
    max-width: 720px;
  }

  .vox-emblem-wrap {
    position: relative;
    width: 156px;
    height: 156px;
    margin: 0 auto 1.6rem;
    display: grid;
    place-items: center;
  }

  .vox-ring {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    border: 1.5px solid transparent;
  }

  .vox-ring--outer {
    border-top-color: var(--vox-gold);
    border-right-color: rgba(255, 193, 7, 0.25);
    animation: voxSpin 2.8s linear infinite;
  }

  .vox-ring--inner {
    inset: 14px;
    border-bottom-color: var(--vox-cyan);
    border-left-color: rgba(34, 211, 238, 0.25);
    animation: voxSpinReverse 2.1s linear infinite;
  }

  .vox-logo-box {
    position: relative;
    width: 108px;
    height: 108px;
    border-radius: 28px;
    background: linear-gradient(145deg, rgba(255, 255, 255, 0.11), rgba(19, 4, 227, 0.22));
    border: 1px solid rgba(255, 255, 255, 0.22);
    backdrop-filter: blur(10px);
    box-shadow: 0 0 40px rgba(19, 4, 227, 0.55), inset 0 0 18px rgba(255, 255, 255, 0.08);
    display: grid;
    place-items: center;
    animation: voxEmblemPop 0.9s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
  }

  .vox-logo-box img {
    width: 72px;
    height: 72px;
    object-fit: contain;
    filter: drop-shadow(0 6px 18px rgba(0, 0, 0, 0.6));
  }

  .vox-eq {
    display: inline-flex;
    align-items: flex-end;
    gap: 4px;
    height: 22px;
    margin-bottom: 0.85rem;
  }

  .vox-eq span {
    width: 4px;
    height: 6px;
    border-radius: 999px;
    background: linear-gradient(to top, var(--vox-blue), var(--vox-cyan), var(--vox-gold));
    animation: voxEqBounce 0.9s ease-in-out infinite;
  }

  .vox-eq span:nth-child(2) { animation-delay: 0.12s; }
  .vox-eq span:nth-child(3) { animation-delay: 0.24s; }
  .vox-eq span:nth-child(4) { animation-delay: 0.36s; }
  .vox-eq span:nth-child(5) { animation-delay: 0.18s; }
  .vox-eq span:nth-child(6) { animation-delay: 0.3s; }

  .vox-title-glitch {
    position: relative;
    font-size: clamp(2.4rem, 7vw, 4.3rem);
    font-weight: 900;
    letter-spacing: 0.22em;
    margin: 0;
    text-transform: uppercase;
    background: linear-gradient(90deg, #ffffff 0%, #7dd3fc 45%, #fde047 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    animation: voxTitleSlam 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.35s both;
  }

  .vox-tagline {
    margin-top: 0.75rem;
    font-size: clamp(0.95rem, 2.2vw, 1.15rem);
    letter-spacing: 0.09em;
    color: rgba(226, 232, 240, 0.85);
    animation: voxFadeUp 0.75s ease 0.85s both;
  }

  .vox-meter {
    width: min(320px, 78vw);
    margin: 1.75rem auto 0;
    animation: voxFadeUp 0.6s ease 0.95s both;
  }

  .vox-meter-meta {
    display: flex;
    justify-content: space-between;
    font-size: 0.78rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.65);
    margin-bottom: 0.45rem;
  }

  .vox-meter-track {
    height: 4px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    overflow: hidden;
  }

  .vox-meter-fill {
    width: 0;
    height: 100%;
    background: linear-gradient(90deg, var(--vox-blue), var(--vox-cyan), var(--vox-gold));
    box-shadow: 0 0 16px rgba(34, 211, 238, 0.8);
    animation: voxFillBar 2.7s cubic-bezier(0.22, 1, 0.36, 1) 0.45s forwards;
  }

  .vox-audio-hint {
    margin-top: 0.9rem;
    font-size: 0.8rem;
    color: rgba(253, 224, 71, 0.9);
  }

  .vox-splash-controls {
    margin-top: 1.25rem;
    display: flex;
    gap: 0.65rem;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    animation: voxFadeUp 0.6s ease 1.1s both;
  }

  #vox-continue-btn {
    opacity: 0;
    transform: translateY(10px) scale(0.95);
    pointer-events: none;
    transition: opacity 0.4s ease, transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
    padding: 0.6rem 1.8rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    box-shadow: 0 0 24px rgba(255, 193, 7, 0.45);
  }

  #vox-continue-btn.is-ready {
    opacity: 1;
    transform: translateY(0) scale(1);
    pointer-events: auto;
  }

  body.vox-locked { overflow: hidden; }

  #vox-home-wrap {
    opacity: 0;
    transform: translateY(28px) scale(0.985);
    transition: opacity 0.85s ease, transform 0.85s cubic-bezier(0.22, 1, 0.36, 1);
  }

  #vox-home-wrap.is-visible {
    opacity: 1 !important;
    transform: translateY(0) scale(1) !important;
  }

  .hero-stagger {
    opacity: 0;
    transform: translateY(24px);
    transition: opacity 0.7s ease, transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
  }

  #vox-home-wrap.is-visible .hero-stagger {
    opacity: 1;
    transform: translateY(0);
  }

  .reveal-on-scroll {
    opacity: 0;
    transform: translateY(32px);
    transition: opacity 0.75s ease, transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
  }

  .reveal-on-scroll.is-inview {
    opacity: 1;
    transform: translateY(0);
  }

  .content-illustration { animation: voxFloat 4.5s ease-in-out infinite; }

  @keyframes voxSpin { to { transform: rotate(360deg); } }
  @keyframes voxSpinReverse { to { transform: rotate(-360deg); } }
  @keyframes voxGridDrift { from { background-position: 0 0; } to { background-position: 0 112px; } }
  @keyframes voxScan { 0% { transform: translateY(-100%); } 100% { transform: translateY(100%); } }
  @keyframes voxEmblemPop { from { opacity: 0; transform: scale(0.45) rotate(-12deg); } to { opacity: 1; transform: scale(1) rotate(0deg); } }
  @keyframes voxTitleSlam { from { opacity: 0; transform: translateY(28px) scale(1.12); letter-spacing: 0.45em; } to { opacity: 1; transform: translateY(0) scale(1); letter-spacing: 0.22em; } }
  @keyframes voxFadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
  @keyframes voxFillBar { to { width: 100%; } }
  @keyframes voxEqBounce { 0%, 100% { height: 6px; opacity: 0.55; } 50% { height: 22px; opacity: 1; } }
  @keyframes voxFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<audio id="vox-audio" src="<?= base_url('assets/vox-intro.mp3') ?>" preload="auto"></audio>

<div id="vox-splash" role="dialog" aria-label="Pembuka VoxLapor">
  <div class="vox-grid-bg"></div>
  <div class="vox-aurora"></div>
  <div class="vox-scanline"></div>

  <div class="vox-splash-stage">
    <div class="vox-emblem-wrap">
      <div class="vox-ring vox-ring--outer"></div>
      <div class="vox-ring vox-ring--inner"></div>
      <div class="vox-logo-box">
        <img src="<?= base_url('/assets/Polban.png') ?>" alt="Logo VoxLapor">
      </div>
    </div>

    <div class="vox-eq" aria-hidden="true">
      <span></span><span></span><span></span><span></span><span></span><span></span>
    </div>

    <h1 class="vox-title-glitch">VOXLAPOR</h1>
    <p class="vox-tagline">Politeknik Negeri Bandung • Aspirasi &amp; Sarana Prasarana</p>

    <div class="vox-meter">
      <div class="vox-meter-meta">
        <span id="vox-status-text">Initializing System</span>
        <span id="vox-percent-text">0%</span>
      </div>
      <div class="vox-meter-track">
        <div class="vox-meter-fill"></div>
      </div>
    </div>

    <div id="vox-audio-hint" class="vox-audio-hint">Menyiapkan sistem...</div>

    <div class="vox-splash-controls">
      <button type="button" id="vox-continue-btn" class="btn btn-warning fw-bold">
        Lanjut
      </button>
      <button type="button" id="vox-replay-sfx" class="btn btn-sm btn-outline-info">
        Putar Ulang SFX
      </button>
      <button type="button" id="vox-skip-splash" class="btn btn-sm btn-outline-light">
        Lewati
      </button>
    </div>
  </div>
</div>

<div id="vox-home-wrap">
  <div class="sambutan-hero d-flex align-items-center" id="content-1">
    <div class="container text-light">
      <div class="row flex-column align-items-center justify-content-center text-center">
        <div class="col hero-stagger">
          <img src="<?= base_url('/assets/Polban.png') ?>" id="Polban" alt="Logo Politeknik Negeri Bandung">
        </div>
        <div class="col hero-stagger">
          <h1>Selamat datang di VoxLapor</h1>
        </div>
        <div class="mt-3 hero-stagger">
          <h4 class="text-warning">Suara anda, Perubahan untuk kita</h4>
          <p class="lead">Sampaikan aspirasi, laporan, dan pengaduan terkait fasilitas serta sarana prasarana kampus dengan mudah dan cepat</p>
        </div>
      </div>
    </div>
  </div>

  <section class="reveal-on-scroll">
    <div class="container-fluid border rounded-top-5 bg-light pb-5" id="content-2">
      <div class="row align-items-center g-4 p-5">
        <div class="col-12 col-lg-7">
          <h1 class="text-primary">Laporan Keluhan Pengaduan Sarana Prasarana</h1>
          <p class="content-deskripsi">
            VoxLapor adalah layanan pengaduan resmi bagi seluruh sivitas akademika Politeknik Negeri Bandung untuk menyampaikan keluhan terkait sarana dan prasarana kampus. Mulai dari ruang kelas, laboratorium, jaringan internet, toilet, hingga fasilitas umum lainnya, setiap laporan Anda akan kami catat dan tindak lanjuti agar lingkungan belajar semakin nyaman dan layak.
          </p>
          <p class="content-deskripsi mb-0">
            Cukup isi formulir pengaduan dengan menjelaskan lokasi, jenis kerusakan, dan waktu kejadian, lalu lampirkan foto pendukung bila ada. Laporan akan diverifikasi oleh bagian terkait dan statusnya dapat Anda pantau kapan saja melalui akun VoxLapor. Suara Anda sangat berarti bagi perbaikan fasilitas kampus kita bersama.
          </p>
          <a href="<?= base_url('user/lapor') ?>" class="btn my-3 d-none d-lg-inline-block" style="background-color: #1304E3; border-color: #1304E3; color: white;">Buat Pengaduan</a>
        </div>
        <div class="col-12 col-lg-5">
          <img class="content-illustration img-fluid" src="<?= base_url('assets/formulir-1.svg') ?>" alt="Formulir Laporan hal 1">
          <a href="<?= base_url('user/lapor') ?>" class="btn my-3 d-block mx-auto d-lg-none" style="background-color: #1304E3; border-color: #1304E3; color: white;">Buat Pengaduan</a>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
(() => {
  const splash = document.getElementById('vox-splash');
  const homeWrap = document.getElementById('vox-home-wrap');
  const btnContinue = document.getElementById('vox-continue-btn');
  const btnSkip = document.getElementById('vox-skip-splash');
  const btnReplay = document.getElementById('vox-replay-sfx');
  const audioEl = document.getElementById('vox-audio');
  const statusEl = document.getElementById('vox-status-text');
  const percentEl = document.getElementById('vox-percent-text');
  const hintEl = document.getElementById('vox-audio-hint');

  if (!splash || !homeWrap) return;

  let finished = false;
  let audioUnlocked = false;
  let synthCtx = null;

  function getCtx() {
    const Ctx = window.AudioContext || window.webkitAudioContext;
    if (!Ctx) return null;
    if (!synthCtx) synthCtx = new Ctx();
    return synthCtx;
  }

  function runSynthSequence(ctx) {
    const now = ctx.currentTime;
    const master = ctx.createGain();
    master.gain.value = 0.95;
    master.connect(ctx.destination);

    const sub = ctx.createOscillator();
    const subGain = ctx.createGain();
    sub.type = 'sine';
    sub.frequency.setValueAtTime(165, now);
    sub.frequency.exponentialRampToValueAtTime(36, now + 0.85);
    subGain.gain.setValueAtTime(0.001, now);
    subGain.gain.exponentialRampToValueAtTime(0.6, now + 0.02);
    subGain.gain.exponentialRampToValueAtTime(0.0001, now + 1.4);
    sub.connect(subGain).connect(master);
    sub.start(now);
    sub.stop(now + 1.45);

    [293.66, 440.0, 587.33, 739.99, 880.0].forEach((freq, i) => {
      const t = now + 0.35 + i * 0.1;
      const osc = ctx.createOscillator();
      const lp = ctx.createBiquadFilter();
      const gain = ctx.createGain();
      osc.type = i < 2 ? 'sawtooth' : 'triangle';
      osc.frequency.setValueAtTime(freq, t);
      lp.type = 'lowpass';
      lp.frequency.setValueAtTime(800, t);
      lp.frequency.exponentialRampToValueAtTime(4800, t + 1.1);
      gain.gain.setValueAtTime(0.001, t);
      gain.gain.exponentialRampToValueAtTime(0.16, t + 0.04);
      gain.gain.exponentialRampToValueAtTime(0.0001, t + 1.5);
      osc.connect(lp).connect(gain).connect(master);
      osc.start(t);
      osc.stop(t + 1.55);
    });
  }

  async function tryAutoSound(force = false) {
    if (audioUnlocked && !force) return;

    if (audioEl) {
      try {
        audioEl.currentTime = 0;
        audioEl.volume = 0.95;
        await audioEl.play();
        audioUnlocked = true;
        if (hintEl) hintEl.textContent = 'Audio aktif.';
        return;
      } catch (_) {}
    }

    const ctx = getCtx();
    if (!ctx) return;

    try {
      if (ctx.state === 'suspended') await ctx.resume();
      if (ctx.state === 'running') {
        runSynthSequence(ctx);
        audioUnlocked = true;
        if (hintEl) hintEl.textContent = 'Synth SFX aktif.';
      }
    } catch (_) {}
  }

  const unlockEvents = ['pointerdown', 'click', 'keydown', 'touchstart'];
  function handleGesture() {
    const ctx = getCtx();
    if (ctx && ctx.state === 'suspended') {
      ctx.resume().then(() => {
        runSynthSequence(ctx);
        audioUnlocked = true;
        if (hintEl) hintEl.textContent = 'Synth SFX aktif.';
      }).catch(() => {});
    }
    tryAutoSound(false);
  }

  function finishIntro() {
    if (finished) return;
    finished = true;
    unlockEvents.forEach((ev) => window.removeEventListener(ev, handleGesture));

    document.body.classList.remove('vox-locked');
    homeWrap.style.opacity = '1';
    homeWrap.style.transform = 'translateY(0) scale(1)';
    homeWrap.classList.add('is-visible');

    splash.classList.add('is-done');
    setTimeout(() => splash.remove(), 800);
  }

  // Mulai animasi bar sinkron dengan tickMeter (delay 0.45s + durasi 2.7s = 3.15s)
  const delayMs = 450;
  const duration = 2700;
  const startTime = performance.now() + delayMs;
  const stages = [
    [0, 'Initializing System'],
    [28, 'Loading Polban Core'],
    [62, 'Syncing Complaint Engine'],
    [88, 'Finalizing Assets'],
    [100, 'Ready — Klik Lanjut'],
  ];

  function unlockContinueButton() {
    if (statusEl) statusEl.textContent = 'Ready — Klik Lanjut';
    if (hintEl) hintEl.textContent = 'Loading selesai. Tekan tombol Lanjut untuk masuk ke beranda.';
    btnContinue?.classList.add('is-ready');
    btnSkip?.classList.add('d-none');
  }

  function tickMeter(now) {
    if (finished) return;
    const elapsed = Math.max(0, now - startTime);
    const p = Math.min(100, Math.round((elapsed / duration) * 100));

    if (percentEl) percentEl.textContent = `${p}%`;
    if (statusEl) {
      for (let i = stages.length - 1; i >= 0; i--) {
        if (p >= stages[i][0]) {
          statusEl.textContent = stages[i][1];
          break;
        }
      }
    }

    if (p < 100) {
      requestAnimationFrame(tickMeter);
    } else {
      unlockContinueButton();
    }
  }
  requestAnimationFrame(tickMeter);

  document.body.classList.add('vox-locked');
  unlockEvents.forEach((ev) => window.addEventListener(ev, handleGesture, { passive: true }));
  setTimeout(() => tryAutoSound(false), 120);

  btnContinue?.addEventListener('click', (e) => {
    e.stopPropagation();
    tryAutoSound(false);
    finishIntro();
  });

  btnReplay?.addEventListener('click', (e) => {
    e.stopPropagation();
    tryAutoSound(true);
  });

  btnSkip?.addEventListener('click', (e) => {
    e.stopPropagation();
    unlockContinueButton();
  });

  const revealEls = document.querySelectorAll('.reveal-on-scroll');
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-inview');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    revealEls.forEach((el) => observer.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-inview'));
  }
})();
</script>
<?= $this->endSection() ?>