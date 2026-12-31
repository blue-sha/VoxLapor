<?php /** @var \Config\Auth $config */ ?>
<?php
	$hasAuthError  = (bool) (session('error') || session('errors'));
	$hasEmailErr   = (bool) session('errors.email');
	$hasUserErr    = (bool) session('errors.username');
	$hasNamaErr    = (bool) session('errors.nama');
	$hasPwdErr     = (bool) session('errors.password');
	$hasConfirmErr = (bool) session('errors.pass_confirm');
?>
<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="theme-color" content="#0a1019">
	<title><?= lang('Auth.register') ?></title>

	<!-- Bootstrap 4 CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

	<style>
		/* =====================================================================
		   VoxLapor Glassmorphism Register Theme — Frosted Utility Glass (Full Motion)
		   Sinkron penuh dengan layout/main & login.php (tanpa navbar luar)
		===================================================================== */

		:root {
			color-scheme: dark;

			/* 1. Warna inti (Primary #FC9406, Secondary dinamis) */
			--glass-primary: #FC9406;
			--gt-primary-rgb: 252, 148, 6;
			--gt-primary-bright: #ffc25c;
			--gt-primary-hover: #ea8500;
			--gt-on-primary: #261400;
			--gt-primary-soft: rgba(var(--gt-primary-rgb), 0.20);
			--gt-primary-ring: rgba(var(--gt-primary-rgb), 0.34);

			--bg-secondary: #1e3a5f;
			--glass-secondary: var(--bg-secondary);

			/* 2. Lapisan latar hasil harmonisasi (fallback HSL dari skrip) */
			--gt-tint: var(--gt-tint-fb, #27446b);
			--gt-tint-soft: var(--gt-tint-soft-fb, #345680);
			--gt-base: var(--gt-base-fb, #0a1019);

			--gt-orb-primary-1: rgba(var(--gt-primary-rgb), 0.30);
			--gt-orb-primary-2: rgba(var(--gt-primary-rgb), 0.18);
			--gt-orb-tint-1: var(--gt-tint);
			--gt-orb-tint-2: var(--gt-tint-soft);
			--gt-grid-line: rgba(255, 255, 255, 0.032);
			--gt-beam-color: rgba(255, 215, 148, 0.10);
			--gt-spotlight: rgba(var(--gt-primary-rgb), 0.16);
			--gt-sheen: linear-gradient(
				135deg,
				rgba(255, 255, 255, 0.05) 0%,
				transparent 38%,
				rgba(var(--gt-primary-rgb), 0.04) 72%,
				rgba(0, 0, 0, 0.32) 100%
			);
			--gt-noise: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.82' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.036'/%3E%3C/svg%3E");

			/* 3. Elevasi kaca, tipografi, border & radius konsentris (Mode Gelap) */
			--gt-ink: #f4f7fb;
			--gt-muted: #cbd5e1;
			--gt-accent-text: #ffb84d;

			--gt-surface: rgba(255, 255, 255, 0.075);
			--gt-surface-strong: rgba(255, 255, 255, 0.12);
			--gt-field: rgba(6, 10, 20, 0.50);
			--gt-field-hover: rgba(10, 16, 28, 0.64);
			--gt-pop: rgba(15, 20, 31, 0.93);

			--gt-border: rgba(255, 255, 255, 0.20);
			--gt-border-soft: rgba(255, 255, 255, 0.12);
			--gt-shine: rgba(255, 255, 255, 0.28);
			--gt-shadow: 0 24px 60px rgba(0, 0, 0, 0.44);
			--gt-blur: blur(18px) saturate(165%);
			--gt-blur-pop: blur(22px) saturate(180%);

			--gt-radius-card: 1.5rem;
			--gt-radius-inner: 0.95rem;
			--gt-radius-control: 0.85rem;
			--gt-radius-pill: 50rem;

			/* 4. Warna status alert & validasi */
			--gt-danger-bg: rgba(220, 38, 38, 0.18);
			--gt-danger-border: rgba(248, 113, 113, 0.48);
			--gt-danger-text: #fecaca;
			--gt-success-bg: rgba(16, 185, 129, 0.18);
			--gt-success-border: rgba(52, 211, 153, 0.46);
			--gt-success-text: #a7f3d0;
			--gt-warning-bg: rgba(252, 148, 6, 0.18);
			--gt-warning-border: rgba(252, 184, 77, 0.48);
			--gt-warning-text: #fde68a;
			--gt-info-bg: rgba(56, 189, 248, 0.18);
			--gt-info-border: rgba(125, 211, 252, 0.45);
			--gt-info-text: #bae6fd;

			--gt-ease: cubic-bezier(0.22, 1, 0.36, 1);
			--gt-spring: cubic-bezier(0.34, 1.56, 0.64, 1);

			--primary: var(--glass-primary);
			--primary-dark: var(--gt-accent-text);
			--text: var(--gt-ink);
			--muted: var(--gt-muted);
			--border: var(--gt-border);
		}

		/* Mode Terang (Frosted Acrylic) */
		:root[data-theme="light"] {
			color-scheme: light;

			--gt-tint: var(--gt-tint-fb, #c7d6ea);
			--gt-tint-soft: var(--gt-tint-soft-fb, #dde7f4);
			--gt-base: var(--gt-base-fb, #f4f7fb);

			--gt-orb-primary-1: rgba(var(--gt-primary-rgb), 0.22);
			--gt-orb-primary-2: rgba(var(--gt-primary-rgb), 0.14);
			--gt-grid-line: rgba(20, 28, 46, 0.042);
			--gt-beam-color: rgba(255, 255, 255, 0.55);
			--gt-spotlight: rgba(255, 255, 255, 0.52);
			--gt-sheen: linear-gradient(
				135deg,
				rgba(255, 255, 255, 0.62) 0%,
				transparent 42%,
				rgba(var(--gt-primary-rgb), 0.06) 76%,
				rgba(30, 41, 70, 0.05) 100%
			);
			--gt-noise: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.82' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.026'/%3E%3C/svg%3E");

			--gt-ink: #090d16;
			--gt-muted: #1e293b;
			--gt-accent-text: #ea580c;

			--gt-surface: rgba(255, 255, 255, 0.58);
			--gt-surface-strong: rgba(255, 255, 255, 0.80);
			--gt-field: rgba(255, 255, 255, 0.82);
			--gt-field-hover: rgba(255, 255, 255, 0.96);
			--gt-pop: rgba(255, 255, 255, 0.95);

			--gt-border: rgba(20, 28, 46, 0.16);
			--gt-border-soft: rgba(20, 28, 46, 0.10);
			--gt-shine: rgba(255, 255, 255, 0.95);
			--gt-shadow: 0 22px 48px rgba(30, 41, 70, 0.15);

			--gt-primary-soft: rgba(var(--gt-primary-rgb), 0.16);
			--gt-primary-ring: rgba(var(--gt-primary-rgb), 0.30);

			--gt-danger-bg: rgba(220, 38, 38, 0.10);
			--gt-danger-border: rgba(185, 28, 28, 0.40);
			--gt-danger-text: #991b1b;
			--gt-success-bg: rgba(16, 185, 129, 0.12);
			--gt-success-border: rgba(4, 120, 87, 0.38);
			--gt-success-text: #065f46;
			--gt-warning-bg: rgba(252, 148, 6, 0.15);
			--gt-warning-border: rgba(180, 83, 9, 0.38);
			--gt-warning-text: #92400e;
			--gt-info-bg: rgba(14, 165, 233, 0.12);
			--gt-info-border: rgba(3, 105, 161, 0.35);
			--gt-info-text: #075985;
		}

		@media (prefers-color-scheme: light) {
			:root:not([data-theme]) {
				color-scheme: light;
				--gt-tint: #c7d6ea;
				--gt-tint-soft: #dde7f4;
				--gt-base: #f4f7fb;
				--gt-orb-primary-1: rgba(var(--gt-primary-rgb), 0.22);
				--gt-orb-primary-2: rgba(var(--gt-primary-rgb), 0.14);
				--gt-grid-line: rgba(20, 28, 46, 0.042);
				--gt-beam-color: rgba(255, 255, 255, 0.55);
				--gt-spotlight: rgba(255, 255, 255, 0.52);
				--gt-sheen: linear-gradient(135deg, rgba(255, 255, 255, 0.62) 0%, transparent 42%, rgba(var(--gt-primary-rgb), 0.06) 76%, rgba(30, 41, 70, 0.05) 100%);
				--gt-noise: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.82' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.026'/%3E%3C/svg%3E");
				--gt-ink: #090d16;
				--gt-muted: #1e293b;
				--gt-accent-text: #ea580c;
				--gt-surface: rgba(255, 255, 255, 0.58);
				--gt-surface-strong: rgba(255, 255, 255, 0.80);
				--gt-field: rgba(255, 255, 255, 0.82);
				--gt-field-hover: rgba(255, 255, 255, 0.96);
				--gt-pop: rgba(255, 255, 255, 0.95);
				--gt-border: rgba(20, 28, 46, 0.16);
				--gt-border-soft: rgba(20, 28, 46, 0.10);
				--gt-shine: rgba(255, 255, 255, 0.95);
				--gt-shadow: 0 22px 48px rgba(30, 41, 70, 0.15);
				--gt-primary-soft: rgba(var(--gt-primary-rgb), 0.16);
				--gt-primary-ring: rgba(var(--gt-primary-rgb), 0.30);
				--gt-danger-bg: rgba(220, 38, 38, 0.10);
				--gt-danger-border: rgba(185, 28, 28, 0.40);
				--gt-danger-text: #991b1b;
				--gt-success-bg: rgba(16, 185, 129, 0.12);
				--gt-success-border: rgba(4, 120, 87, 0.38);
				--gt-success-text: #065f46;
				--gt-warning-bg: rgba(252, 148, 6, 0.15);
				--gt-warning-border: rgba(180, 83, 9, 0.38);
				--gt-warning-text: #92400e;
				--gt-info-bg: rgba(14, 165, 233, 0.12);
				--gt-info-border: rgba(3, 105, 161, 0.35);
				--gt-info-text: #075985;
			}
		}

		@supports (color: oklch(from red l c h)) {
			:root {
				--gt-tint: oklch(from var(--glass-secondary) 0.34 min(c, 0.22) h);
				--gt-tint-soft: oklch(from var(--glass-secondary) 0.46 min(c, 0.25) h);
				--gt-base: color-mix(in srgb, oklch(from var(--glass-secondary) 0.20 min(c, 0.19) h) 64%, #090c12);
			}

			:root[data-tone="bright"] {
				--gt-tint: oklch(from var(--glass-secondary) 0.48 min(c, 0.24) h);
				--gt-tint-soft: oklch(from var(--glass-secondary) 0.62 min(c, 0.27) h);
				--gt-base: color-mix(in srgb, oklch(from var(--glass-secondary) 0.30 min(c, 0.20) h) 64%, #090c12);
			}

			:root[data-theme="light"] {
				--gt-tint: oklch(from var(--glass-secondary) 0.84 min(c, 0.15) h);
				--gt-tint-soft: oklch(from var(--glass-secondary) 0.92 min(c, 0.08) h);
				--gt-base: oklch(from var(--glass-secondary) 0.96 min(c, 0.04) h);
			}
		}

		@supports (color: color-mix(in srgb, red 50%, transparent)) {
			:root {
				--gt-orb-tint-1: color-mix(in srgb, var(--gt-tint) 70%, transparent);
				--gt-orb-tint-2: color-mix(in srgb, var(--gt-tint-soft) 54%, transparent);
			}

			:root[data-theme="light"] {
				--gt-orb-tint-1: color-mix(in srgb, var(--gt-tint) 48%, transparent);
				--gt-orb-tint-2: color-mix(in srgb, var(--gt-tint-soft) 56%, transparent);
			}
		}

		/* ---------------------------------------------------------------------
		   Lapisan 0: Living Background (Aurora Orbs, Grid, Beam & Particle Canvas)
		--------------------------------------------------------------------- */
		html {
			background-color: var(--gt-base);
			scroll-behavior: smooth;
			overflow-x: hidden;
			transition: background-color 0.35s var(--gt-ease);
		}

		body {
			min-height: 100vh;
			margin: 0;
			padding: 0;
			display: flex;
			flex-direction: column;
			background: transparent;
			color: var(--gt-ink);
			overflow-x: hidden;
			transition: color 0.3s var(--gt-ease);
		}

		.vox-login-bg {
			position: fixed;
			inset: 0;
			z-index: 0;
			overflow: hidden;
			pointer-events: none;
		}

		/* Ambient mesh dasar */
		.vox-login-bg::before {
			content: "";
			position: absolute;
			inset: -20%;
			background:
				radial-gradient(36rem circle at 16% 18%, var(--gt-orb-primary-1), transparent 68%),
				radial-gradient(46rem circle at 84% 24%, var(--gt-orb-tint-1), transparent 68%),
				radial-gradient(34rem circle at 74% 82%, var(--gt-orb-primary-2), transparent 68%),
				radial-gradient(48rem circle at 22% 86%, var(--gt-orb-tint-2), transparent 70%);
			animation: gt-aurora-drift 26s ease-in-out infinite alternate;
			will-change: transform;
		}

		/* Grid halus + diagonal sheen + noise grain */
		.vox-login-bg::after {
			content: "";
			position: absolute;
			inset: 0;
			background-image:
				var(--gt-noise),
				var(--gt-sheen),
				linear-gradient(var(--gt-grid-line) 1px, transparent 1px),
				linear-gradient(90deg, var(--gt-grid-line) 1px, transparent 1px);
			background-repeat: repeat, no-repeat, repeat, repeat;
			background-size: 160px 160px, 100% 100%, 56px 56px, 56px 56px;
			mask-image: radial-gradient(ellipse 90% 85% at 50% 50%, #000 45%, transparent 100%);
			-webkit-mask-image: radial-gradient(ellipse 90% 85% at 50% 50%, #000 45%, transparent 100%);
		}

		.vox-orb {
			position: absolute;
			border-radius: 50%;
			filter: blur(52px);
			opacity: 0.72;
			will-change: transform;
		}

		.vox-orb-1 {
			top: -8%;
			left: 6%;
			width: 26rem;
			height: 26rem;
			background: radial-gradient(circle, var(--gt-orb-primary-1) 0%, transparent 70%);
			animation: gt-orb-float-1 19s ease-in-out infinite alternate;
		}

		.vox-orb-2 {
			right: -6%;
			bottom: -10%;
			width: 30rem;
			height: 30rem;
			background: radial-gradient(circle, var(--gt-orb-tint-1) 0%, transparent 70%);
			animation: gt-orb-float-2 24s ease-in-out infinite alternate;
		}

		.vox-orb-3 {
			top: 48%;
			left: 52%;
			width: 20rem;
			height: 20rem;
			background: radial-gradient(circle, var(--gt-orb-primary-2) 0%, transparent 72%);
			animation: gt-orb-float-3 22s ease-in-out infinite alternate;
		}

		.vox-bg-beam {
			position: absolute;
			top: -50%;
			left: -30%;
			width: 48vw;
			height: 200%;
			background: linear-gradient(
				90deg,
				transparent 0%,
				var(--gt-beam-color) 50%,
				transparent 100%
			);
			transform: rotate(24deg) translate3d(-120%, 0, 0);
			animation: gt-beam-sweep 14s ease-in-out infinite;
			will-change: transform;
		}

		#voxParticleCanvas {
			position: absolute;
			inset: 0;
			width: 100%;
			height: 100%;
			display: block;
		}

		/* ---------------------------------------------------------------------
		   Kumpulan Keyframes Animasi
		--------------------------------------------------------------------- */
		@keyframes gt-aurora-drift {
			0% { transform: translate3d(0, 0, 0) scale(1) rotate(0deg); }
			50% { transform: translate3d(3.5%, -2.5%, 0) scale(1.06) rotate(2deg); }
			100% { transform: translate3d(-3.5%, 2.5%, 0) scale(1.04) rotate(-2deg); }
		}

		@keyframes gt-orb-float-1 {
			0% { transform: translate3d(0, 0, 0) scale(1); }
			50% { transform: translate3d(14vw, 8vh, 0) scale(1.16); }
			100% { transform: translate3d(6vw, 22vh, 0) scale(0.94); }
		}

		@keyframes gt-orb-float-2 {
			0% { transform: translate3d(0, 0, 0) scale(1.05); }
			50% { transform: translate3d(-12vw, -10vh, 0) scale(0.92); }
			100% { transform: translate3d(-20vw, 4vh, 0) scale(1.14); }
		}

		@keyframes gt-orb-float-3 {
			0% { transform: translate3d(-50%, -50%, 0) scale(0.9); }
			50% { transform: translate3d(-28%, -64%, 0) scale(1.22); }
			100% { transform: translate3d(-68%, -34%, 0) scale(1.02); }
		}

		@keyframes gt-beam-sweep {
			0% { transform: rotate(24deg) translate3d(-120%, 0, 0); opacity: 0; }
			18% { opacity: 1; }
			52% { transform: rotate(24deg) translate3d(260%, 0, 0); opacity: 0.9; }
			55%, 100% { transform: rotate(24deg) translate3d(260%, 0, 0); opacity: 0; }
		}

		@keyframes gt-card-enter {
			0% {
				opacity: 0;
				transform: perspective(1100px) translate3d(0, 32px, 0) scale(0.94) rotateX(6deg);
			}
			100% {
				opacity: 1;
				transform: perspective(1100px) translate3d(0, 0, 0) scale(1) rotateX(0deg);
			}
		}

		@keyframes gt-rise {
			from { opacity: 0; transform: translate3d(0, 18px, 0); }
			to { opacity: 1; transform: translate3d(0, 0, 0); }
		}

		@keyframes gt-slide-right {
			from { opacity: 0; transform: translate3d(-18px, 0, 0); }
			to { opacity: 1; transform: translate3d(0, 0, 0); }
		}

		@keyframes gt-logo-float {
			0%, 100% { transform: translate3d(0, 0, 0); }
			50% { transform: translate3d(0, -4px, 0); }
		}

		@keyframes gt-pulse-ring {
			0% { transform: scale(0.86); opacity: 0.85; }
			70%, 100% { transform: scale(2.15); opacity: 0; }
		}

		@keyframes gt-edge-glint {
			0% { transform: translateX(-110%); }
			38%, 100% { transform: translateX(220%); }
		}

		@keyframes gt-btn-sheen {
			0% { transform: skewX(-24deg) translateX(-160%); }
			24%, 100% { transform: skewX(-24deg) translateX(300%); }
		}

		@keyframes gt-gradient-flow {
			0% { background-position: 0% 50%; }
			50% { background-position: 100% 50%; }
			100% { background-position: 0% 50%; }
		}

		@keyframes gt-shake {
			0%, 100% { transform: translate3d(0, 0, 0); }
			18% { transform: translate3d(-9px, 0, 0); }
			36% { transform: translate3d(8px, 0, 0); }
			54% { transform: translate3d(-6px, 0, 0); }
			72% { transform: translate3d(4px, 0, 0); }
			88% { transform: translate3d(-2px, 0, 0); }
		}

		@keyframes gt-ripple {
			from { transform: scale(0); opacity: 0.55; }
			to { transform: scale(1); opacity: 0; }
		}

		@keyframes gt-icon-pop {
			0% { transform: scale(0.75) rotate(-12deg); opacity: 0.5; }
			100% { transform: scale(1) rotate(0deg); opacity: 1; }
		}

		@keyframes gt-hint-pop {
			from { opacity: 0; transform: translate3d(0, -6px, 0); }
			to { opacity: 1; transform: translate3d(0, 0, 0); }
		}

		@keyframes gt-bar-pop {
			0% { transform: scaleY(1); }
			50% { transform: scaleY(1.55); }
			100% { transform: scaleY(1); }
		}

		@keyframes gt-spin {
			to { transform: rotate(360deg); }
		}

		@keyframes gt-pop-in-up {
			from { opacity: 0; transform: translate3d(0, 10px, 0) scale(0.97); }
			to { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
		}

		/* ---------------------------------------------------------------------
		   Lapisan 1: Wrapper & Split Glass Card (3D Tilt + Spotlight Glare)
		--------------------------------------------------------------------- */
		.vox-login-wrapper {
			position: relative;
			z-index: 1;
			flex: 1 0 auto;
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: clamp(1.25rem, 3.8vw, 2.5rem) 15px 4.75rem;
		}

		.vox-auth-shell {
			width: 100%;
			max-width: 980px;
			margin: 0 auto;
		}

		.vox-login-card {
			--rx: 0deg;
			--ry: 0deg;
			--mx: 50%;
			--my: 50%;
			--spot-o: 0;

			position: relative;
			display: grid;
			grid-template-columns: minmax(0, 0.78fr) minmax(0, 1.22fr);
			background: linear-gradient(148deg, var(--gt-surface-strong), transparent 68%), var(--gt-surface);
			border: 1px solid var(--gt-border);
			border-radius: var(--gt-radius-card);
			color: var(--gt-ink);
			box-shadow: var(--gt-shadow), inset 0 1px 0 var(--gt-shine);
			-webkit-backdrop-filter: var(--gt-blur);
			backdrop-filter: var(--gt-blur);
			overflow: hidden;
			transform: perspective(1100px) rotateX(var(--rx)) rotateY(var(--ry));
			transition: transform 0.35s var(--gt-ease), box-shadow 0.3s var(--gt-ease), border-color 0.3s var(--gt-ease);
			animation: gt-card-enter 0.68s var(--gt-ease) 0.06s backwards;
		}

		.vox-login-card.is-tilting {
			transition: transform 0.07s linear, box-shadow 0.3s var(--gt-ease), border-color 0.3s var(--gt-ease);
		}

		.vox-login-card.has-auth-error {
			animation:
				gt-card-enter 0.56s var(--gt-ease) 0.05s backwards,
				gt-shake 0.48s var(--gt-ease) 0.64s backwards;
		}

		.vox-login-card.is-shaking {
			animation: gt-shake 0.44s var(--gt-ease);
		}

		/* Cahaya spotlight mengikuti kursor */
		.vox-login-card::after {
			content: "";
			position: absolute;
			inset: 0;
			background: radial-gradient(
				460px circle at var(--mx) var(--my),
				var(--gt-spotlight),
				transparent 58%
			);
			opacity: var(--spot-o);
			pointer-events: none;
			z-index: 1;
			transition: opacity 0.28s var(--gt-ease);
		}

		/* Garis kilau melintas di tepi atas kartu */
		.vox-card-beam {
			position: absolute;
			top: 0;
			left: 0;
			width: 45%;
			height: 2px;
			background: linear-gradient(90deg, transparent, var(--gt-primary-bright), var(--glass-primary), transparent);
			pointer-events: none;
			z-index: 4;
			animation: gt-edge-glint 6.5s ease-in-out infinite;
		}

		.vox-stagger {
			animation: gt-rise 0.52s var(--gt-ease) var(--d, 0.1s) backwards;
		}

		.vox-stagger-x {
			animation: gt-slide-right 0.52s var(--gt-ease) var(--d, 0.1s) backwards;
		}

		/* ---------------------------------------------------------------------
		   Panel Kiri: Showcase VoxLapor
		--------------------------------------------------------------------- */
		.vox-brand-panel {
			position: relative;
			z-index: 2;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			gap: 1.85rem;
			padding: 2.3rem 1.95rem;
			border-right: 1px solid var(--gt-border-soft);
			background:
				radial-gradient(24rem circle at 12% 4%, rgba(var(--gt-primary-rgb), 0.20), transparent 68%),
				linear-gradient(165deg, var(--gt-surface-strong), transparent 76%);
		}

		.vox-brand-head {
			display: flex;
			align-items: center;
			gap: 0.85rem;
			text-decoration: none;
			color: var(--gt-ink);
		}

		.vox-brand-head:hover {
			text-decoration: none;
			color: var(--gt-ink);
		}

		.vox-logo-stage {
			position: relative;
			display: grid;
			place-items: center;
			width: 52px;
			height: 52px;
			flex: 0 0 52px;
			border-radius: 0.95rem;
			background: var(--gt-field);
			border: 1px solid var(--gt-border);
			box-shadow: 0 8px 22px rgba(var(--gt-primary-rgb), 0.18), inset 0 1px 0 var(--gt-shine);
			animation: gt-logo-float 4.8s ease-in-out infinite;
		}

		.vox-logo-stage img {
			width: 100%;
			height: 100%;
			object-fit: contain;
			padding: 0.28rem;
		}

		.vox-brand-copy {
			display: flex;
			flex-direction: column;
			line-height: 1.18;
		}

		.vox-brand-copy small {
			font-size: 0.72rem;
			font-weight: 500;
			color: var(--gt-muted);
		}

		.vox-brand-copy strong {
			font-size: 1.28rem;
			font-weight: 800;
			background: linear-gradient(95deg, var(--gt-primary-bright), var(--glass-primary), #ffda8a);
			background-size: 200% auto;
			-webkit-background-clip: text;
			background-clip: text;
			color: transparent;
			animation: gt-gradient-flow 6s ease infinite;
			letter-spacing: -0.015em;
		}

		:root[data-theme="light"] .vox-brand-copy strong {
			background: linear-gradient(95deg, #b86100, #fc9406, #8c4c00);
			background-size: 200% auto;
			-webkit-background-clip: text;
			background-clip: text;
			color: transparent;
		}

		.vox-live-badge {
			display: inline-flex;
			align-items: center;
			gap: 0.48rem;
			padding: 0.28rem 0.74rem;
			margin-bottom: 0.9rem;
			border-radius: var(--gt-radius-pill);
			background: var(--gt-field);
			border: 1px solid var(--gt-border-soft);
			font-size: 0.74rem;
			font-weight: 600;
			color: var(--gt-muted);
		}

		.vox-live-dot {
			position: relative;
			width: 8px;
			height: 8px;
			border-radius: 50%;
			background: var(--glass-primary);
		}

		.vox-live-dot::after {
			content: "";
			position: absolute;
			inset: 0;
			border-radius: 50%;
			background: var(--glass-primary);
			animation: gt-pulse-ring 2s ease-out infinite;
		}

		.vox-pitch h2 {
			font-size: clamp(1.28rem, 2.1vw, 1.62rem);
			font-weight: 700;
			line-height: 1.26;
			letter-spacing: -0.02em;
			margin-bottom: 0.65rem;
			color: var(--gt-ink);
		}

		.vox-pitch p {
			font-size: 0.88rem;
			line-height: 1.56;
			color: var(--gt-muted);
			margin-bottom: 1.25rem;
		}

		.vox-highlights {
			list-style: none;
			padding: 0;
			margin: 0;
			display: grid;
			gap: 0.68rem;
		}

		.vox-highlights li {
			position: relative;
			display: flex;
			align-items: center;
			gap: 0.72rem;
			padding: 0.52rem 0.68rem;
			border-radius: var(--gt-radius-control);
			border: 1px solid transparent;
			font-size: 0.85rem;
			color: var(--gt-ink);
			transition: transform 0.24s var(--gt-ease), background-color 0.24s var(--gt-ease), border-color 0.24s var(--gt-ease);
		}

		.vox-highlights li:hover {
			transform: translate3d(5px, 0, 0);
			background: var(--gt-field);
			border-color: var(--gt-border-soft);
		}

		.vox-hi-icon {
			display: grid;
			place-items: center;
			width: 34px;
			height: 34px;
			flex: 0 0 34px;
			border-radius: 0.72rem;
			background: var(--gt-primary-soft);
			border: 1px solid rgba(var(--gt-primary-rgb), 0.34);
			color: var(--gt-accent-text);
			transition: transform 0.28s var(--gt-spring), background-color 0.2s var(--gt-ease);
		}

		.vox-hi-icon svg {
			width: 1rem;
			height: 1rem;
		}

		.vox-highlights li:hover .vox-hi-icon {
			transform: scale(1.1) rotate(-6deg);
			background: rgba(var(--gt-primary-rgb), 0.28);
		}

		.vox-back-link {
			display: inline-flex;
			align-items: center;
			gap: 0.45rem;
			width: fit-content;
			font-size: 0.86rem;
			font-weight: 600;
			color: var(--gt-muted);
			text-decoration: none;
			transition: color 0.18s var(--gt-ease), transform 0.2s var(--gt-ease);
		}

		.vox-back-link svg {
			width: 1rem;
			height: 1rem;
			transition: transform 0.2s var(--gt-ease);
		}

		.vox-back-link:hover {
			color: var(--gt-accent-text);
			text-decoration: none;
		}

		.vox-back-link:hover svg {
			transform: translate3d(-4px, 0, 0);
		}

		/* ---------------------------------------------------------------------
		   Panel Kanan: Form Registrasi & Micro-Interactions
		--------------------------------------------------------------------- */
		.vox-form-panel {
			position: relative;
			z-index: 2;
			padding: 2.25rem 2.35rem;
			display: flex;
			flex-direction: column;
			justify-content: center;
		}

		.vox-form-header {
			margin-bottom: 1.35rem;
		}

		.vox-form-eyebrow {
			display: inline-flex;
			align-items: center;
			gap: 0.38rem;
			padding: 0.27rem 0.74rem;
			margin-bottom: 0.68rem;
			border-radius: var(--gt-radius-pill);
			background: var(--gt-primary-soft);
			border: 1px solid rgba(var(--gt-primary-rgb), 0.34);
			color: var(--gt-accent-text);
			font-size: 0.73rem;
			font-weight: 700;
			letter-spacing: 0.03em;
			text-transform: uppercase;
		}

		.vox-form-eyebrow svg {
			width: 0.9rem;
			height: 0.9rem;
		}

		.vox-card-title {
			font-size: 1.62rem;
			font-weight: 700;
			letter-spacing: -0.02em;
			margin: 0 0 0.26rem;
			color: var(--gt-ink);
		}

		.vox-card-subtitle {
			font-size: 0.9rem;
			color: var(--gt-muted);
			margin: 0;
		}

		.vox-login-card .form-group {
			margin-bottom: 0.98rem;
		}

		.vox-login-card label {
			color: var(--gt-ink);
			font-weight: 600;
			font-size: 0.86rem;
			margin-bottom: 0.36rem;
		}

		.vox-input-group {
			display: flex;
			align-items: center;
			gap: 0.56rem;
			padding: 0.1rem 0.45rem 0.1rem 0.85rem;
			background: var(--gt-field);
			border: 1px solid var(--gt-border);
			border-radius: var(--gt-radius-control);
			transition:
				background-color 0.2s var(--gt-ease),
				border-color 0.2s var(--gt-ease),
				box-shadow 0.22s var(--gt-ease),
				transform 0.2s var(--gt-ease);
		}

		.vox-input-group:hover {
			background: var(--gt-field-hover);
		}

		.vox-input-group:focus-within {
			background: var(--gt-field-hover);
			border-color: var(--glass-primary);
			box-shadow: 0 0 0 0.24rem var(--gt-primary-ring), 0 8px 22px rgba(var(--gt-primary-rgb), 0.12);
			transform: translate3d(0, -1px, 0);
		}

		.vox-input-group.is-invalid {
			border-color: var(--gt-danger-border);
		}

		.vox-input-group.is-invalid:focus-within {
			box-shadow: 0 0 0 0.24rem rgba(220, 38, 38, 0.22);
		}

		.vox-input-icon {
			display: grid;
			place-items: center;
			flex: 0 0 1.12rem;
			color: var(--gt-muted);
			transition: color 0.2s var(--gt-ease), transform 0.28s var(--gt-spring);
		}

		.vox-input-icon svg {
			width: 1.04rem;
			height: 1.04rem;
		}

		.vox-input-group:focus-within .vox-input-icon {
			color: var(--gt-accent-text);
			transform: scale(1.14) rotate(-6deg);
		}

		.vox-input-group.is-invalid .vox-input-icon {
			color: var(--gt-danger-text);
		}

		.vox-input-group .form-control {
			flex: 1 1 auto;
			min-width: 0;
			height: calc(1.5em + 0.94rem);
			padding: 0.46rem 0.3rem 0.46rem 0;
			background-color: transparent !important;
			border: 0 !important;
			box-shadow: none !important;
			color: var(--gt-ink) !important;
			font-size: 0.92rem;
		}

		.vox-input-group .form-control.is-invalid {
			background-image: none;
			padding-right: 0.3rem;
		}

		.vox-input-group .form-control::placeholder {
			color: var(--gt-muted);
			opacity: 0.88;
		}

		.vox-input-group .form-control:-webkit-autofill,
		.vox-input-group .form-control:-webkit-autofill:hover,
		.vox-input-group .form-control:-webkit-autofill:focus,
		.vox-input-group .form-control:-webkit-autofill:active {
			-webkit-text-fill-color: var(--gt-ink) !important;
			-webkit-box-shadow: 0 0 0 1000px transparent inset !important;
			box-shadow: 0 0 0 1000px transparent inset !important;
			transition: background-color 9999s ease-in-out 0s;
		}

		.vox-pwd-toggle {
			display: grid;
			place-items: center;
			flex: 0 0 2.02rem;
			width: 2.02rem;
			height: 2.02rem;
			padding: 0;
			border: 0;
			border-radius: 0.56rem;
			background: transparent;
			color: var(--gt-muted);
			cursor: pointer;
			transition: background-color 0.16s var(--gt-ease), color 0.16s var(--gt-ease), transform 0.2s var(--gt-spring);
		}

		.vox-pwd-toggle svg {
			width: 1.04rem;
			height: 1.04rem;
		}

		.vox-pwd-toggle.is-popped svg {
			animation: gt-icon-pop 0.26s var(--gt-spring);
		}

		.vox-pwd-toggle:hover {
			background: var(--gt-surface-strong);
			color: var(--gt-ink);
		}

		.vox-pwd-toggle:active {
			transform: scale(0.9);
		}

		.vox-helper-text {
			display: block;
			margin-top: 0.34rem;
			font-size: 0.77rem;
			color: var(--gt-muted) !important;
		}

		.vox-login-card .invalid-feedback {
			color: var(--gt-danger-text);
			font-size: 0.8rem;
			font-weight: 500;
			margin-top: 0.32rem;
			animation: gt-hint-pop 0.22s var(--gt-ease) backwards;
		}

		/* Password strength meter beranimasi */
		.vox-strength {
			margin-top: 0.45rem;
		}

		.vox-strength-bars {
			display: grid;
			grid-template-columns: repeat(4, 1fr);
			gap: 0.3rem;
			height: 4px;
		}

		.vox-strength-bars span {
			border-radius: 50rem;
			background: var(--gt-border-soft);
			transform-origin: center;
			transition: background-color 0.28s var(--gt-ease), box-shadow 0.28s var(--gt-ease);
		}

		.vox-strength[data-level="1"] .vox-strength-bars span:nth-child(-n+1) {
			background: #ef4444;
			box-shadow: 0 0 8px rgba(239, 68, 68, 0.45);
			animation: gt-bar-pop 0.26s var(--gt-spring);
		}

		.vox-strength[data-level="2"] .vox-strength-bars span:nth-child(-n+2) {
			background: #f59e0b;
			box-shadow: 0 0 8px rgba(245, 158, 11, 0.45);
			animation: gt-bar-pop 0.26s var(--gt-spring);
		}

		.vox-strength[data-level="3"] .vox-strength-bars span:nth-child(-n+3) {
			background: #38bdf8;
			box-shadow: 0 0 8px rgba(56, 189, 248, 0.45);
			animation: gt-bar-pop 0.26s var(--gt-spring);
		}

		.vox-strength[data-level="4"] .vox-strength-bars span:nth-child(-n+4) {
			background: #10b981;
			box-shadow: 0 0 10px rgba(16, 185, 129, 0.55);
			animation: gt-bar-pop 0.28s var(--gt-spring);
		}

		.vox-strength-label {
			display: block;
			margin-top: 0.28rem;
			font-size: 0.75rem;
			font-weight: 600;
			color: var(--gt-muted);
			min-height: 1.05em;
			transition: color 0.22s var(--gt-ease);
		}

		.vox-strength[data-level="1"] .vox-strength-label { color: var(--gt-danger-text); }
		.vox-strength[data-level="2"] .vox-strength-label { color: var(--gt-warning-text); }
		.vox-strength[data-level="3"] .vox-strength-label { color: var(--gt-info-text); }
		.vox-strength[data-level="4"] .vox-strength-label { color: var(--gt-success-text); }

		.vox-match-hint {
			display: flex;
			align-items: center;
			gap: 0.34rem;
			margin-top: 0.42rem;
			font-size: 0.75rem;
			font-weight: 600;
			min-height: 1.05em;
			transition: color 0.2s var(--gt-ease);
		}

		.vox-match-hint svg {
			width: 0.88rem;
			height: 0.88rem;
			flex: 0 0 0.88rem;
		}

		.vox-match-hint[data-state] {
			animation: gt-hint-pop 0.22s var(--gt-ease) backwards;
		}

		.vox-match-hint[data-state="ok"] { color: var(--gt-success-text); }
		.vox-match-hint[data-state="err"] { color: var(--gt-danger-text); }
		.vox-match-hint[data-state="caps"] { color: var(--gt-warning-text); }

		/* Alert Myth\Auth (_message_block) */
		.vox-login-card .alert {
			border-radius: var(--gt-radius-inner);
			padding: 0.72rem 0.95rem;
			font-size: 0.87rem;
			border: 1px solid var(--gt-border);
			margin-bottom: 1.1rem;
			animation: gt-hint-pop 0.32s var(--gt-ease) backwards;
		}

		.vox-login-card .alert .close {
			color: inherit;
			opacity: 0.75;
			text-shadow: none;
		}

		.vox-login-card .alert .close:hover {
			opacity: 1;
		}

		.vox-login-card .alert ul {
			padding-left: 1.15rem;
			margin-bottom: 0;
		}

		.vox-login-card .alert-danger {
			background-color: var(--gt-danger-bg);
			border-color: var(--gt-danger-border);
			color: var(--gt-danger-text);
		}

		.vox-login-card .alert-success {
			background-color: var(--gt-success-bg);
			border-color: var(--gt-success-border);
			color: var(--gt-success-text);
		}

		.vox-login-card .alert-warning {
			background-color: var(--gt-warning-bg);
			border-color: var(--gt-warning-border);
			color: var(--gt-warning-text);
		}

		.vox-login-card .alert-info {
			background-color: var(--gt-info-bg);
			border-color: var(--gt-info-border);
			color: var(--gt-info-text);
		}

		/* Divider & Footer Link */
		.vox-divider {
			display: flex;
			align-items: center;
			gap: 0.75rem;
			margin: 1.15rem 0 0.8rem;
			font-size: 0.8rem;
			color: var(--gt-muted);
		}

		.vox-divider::before,
		.vox-divider::after {
			content: "";
			flex: 1;
			height: 1px;
			background: var(--gt-border-soft);
		}

		.vox-login-footer {
			margin: 0;
			text-align: center;
			font-size: 0.89rem;
			color: var(--gt-muted);
		}

		.vox-login-card a:not(.btn):not(.vox-brand-head):not(.vox-back-link) {
			color: var(--gt-accent-text);
			font-weight: 600;
			text-decoration: none;
			transition: color 0.16s var(--gt-ease);
		}

		.vox-login-card a:not(.btn):not(.vox-brand-head):not(.vox-back-link):hover,
		.vox-login-card a:not(.btn):not(.vox-brand-head):not(.vox-back-link):focus {
			color: var(--gt-ink);
			text-decoration: underline;
		}

		/* ---------------------------------------------------------------------
		   Tombol Kaca (Shimmer Sweep + Tactile Ripple + Loading Spinner)
		--------------------------------------------------------------------- */
		.btn-glass-primary,
		.btn-glass-secondary {
			position: relative;
			overflow: hidden;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 0.5rem;
			border-radius: var(--gt-radius-control);
			font-weight: 600;
			transition:
				transform 0.22s var(--gt-spring),
				background-color 0.2s var(--gt-ease),
				border-color 0.2s var(--gt-ease),
				color 0.2s var(--gt-ease),
				box-shadow 0.22s var(--gt-ease);
		}

		.btn-glass-primary svg,
		.btn-glass-secondary svg {
			width: 1.04rem;
			height: 1.04rem;
			transition: transform 0.22s var(--gt-spring);
		}

		.vox-login-card .btn-glass-primary {
			padding: 0.74rem 1.25rem;
			margin-top: 0.35rem;
			width: 100%;
		}

		.btn-glass-primary {
			background: linear-gradient(95deg, var(--gt-primary-bright), var(--glass-primary));
			border: 1px solid rgba(255, 255, 255, 0.36);
			color: var(--gt-on-primary);
			box-shadow: 0 6px 22px rgba(var(--gt-primary-rgb), 0.32);
		}

		.btn-glass-primary::after {
			content: "";
			position: absolute;
			top: 0;
			bottom: 0;
			left: 0;
			width: 45%;
			background: linear-gradient(
				90deg,
				transparent 0%,
				rgba(255, 255, 255, 0.44) 50%,
				transparent 100%
			);
			transform: skewX(-24deg) translateX(-160%);
			pointer-events: none;
			animation: gt-btn-sheen 4.8s ease-in-out infinite;
		}

		.btn-glass-primary:hover,
		.btn-glass-primary:focus {
			transform: translate3d(0, -2.5px, 0);
			background: linear-gradient(95deg, #ffb733, var(--gt-primary-hover));
			border-color: var(--glass-primary);
			color: var(--gt-on-primary);
			box-shadow: 0 10px 28px rgba(var(--gt-primary-rgb), 0.44);
		}

		.btn-glass-primary:hover svg {
			transform: translate3d(3px, 0, 0);
		}

		.btn-glass-primary:disabled {
			opacity: 0.82;
			cursor: wait;
			transform: none;
		}

		.btn-glass-primary:disabled::after {
			animation: none;
			opacity: 0;
		}

		.btn-glass-primary:focus {
			box-shadow: 0 0 0 0.22rem var(--gt-primary-ring);
			outline: none;
		}

		.btn-glass-primary:active {
			transform: scale(0.965);
		}

		.vox-ripple {
			position: absolute;
			border-radius: 50%;
			background: rgba(255, 255, 255, 0.42);
			pointer-events: none;
			animation: gt-ripple 0.6s var(--gt-ease) forwards;
		}

		.vox-btn-spinner {
			width: 1rem;
			height: 1rem;
			border: 2px solid currentColor;
			border-right-color: transparent;
			border-radius: 50%;
			animation: gt-spin 0.7s linear infinite;
		}

		:is(a, button, input, select, textarea, summary):focus-visible {
			outline: 2px solid var(--glass-primary);
			outline-offset: 2px;
		}

		/* ---------------------------------------------------------------------
		   Responsif Tablet & Ponsel
		--------------------------------------------------------------------- */
		@media (max-width: 991.98px) {
			.vox-auth-shell {
				max-width: 560px;
			}

			.vox-login-card {
				grid-template-columns: 1fr;
			}

			.vox-brand-panel {
				padding: 1.35rem 1.5rem 1.15rem;
				gap: 0.85rem;
				border-right: 0;
				border-bottom: 1px solid var(--gt-border-soft);
			}

			.vox-pitch,
			.vox-highlights,
			.vox-live-badge {
				display: none;
			}

			.vox-form-panel {
				padding: 1.6rem 1.5rem 1.8rem;
			}
		}

		@media (max-width: 575.98px) {
			.vox-login-wrapper {
				padding: 16px 10px 76px;
				align-items: flex-start;
			}

			.vox-brand-panel {
				padding: 1.15rem 1.15rem 1rem;
			}

			.vox-form-panel {
				padding: 1.35rem 1.15rem 1.5rem;
			}

			.vox-card-title {
				font-size: 1.42rem;
			}
		}

		/* ---------------------------------------------------------------------
		   Lapisan 3: Panel Pengaturan Tampilan Glassmorphism
		--------------------------------------------------------------------- */
		.gt-toggle,
		.gt-panel {
			position: fixed;
			right: 1rem;
			z-index: 1200;
			border: 1px solid var(--gt-border);
			color: var(--gt-ink);
			box-shadow: var(--gt-shadow), inset 0 1px 0 var(--gt-shine);
			-webkit-backdrop-filter: var(--gt-blur-pop);
			backdrop-filter: var(--gt-blur-pop);
		}

		.gt-toggle {
			bottom: 1rem;
			display: grid;
			place-items: center;
			width: 3.1rem;
			height: 3.1rem;
			padding: 0;
			border-radius: 50%;
			background: var(--gt-pop);
			cursor: pointer;
			transition: transform 0.24s var(--gt-ease), border-color 0.2s var(--gt-ease);
		}

		.gt-toggle svg { width: 1.32rem; height: 1.32rem; }

		.gt-toggle:hover,
		.gt-toggle[aria-expanded="true"] {
			border-color: var(--glass-primary);
		}

		.gt-toggle:hover { transform: rotate(18deg); }
		.gt-toggle[aria-expanded="true"] { transform: rotate(45deg); }
		.gt-toggle:active { transform: scale(0.94); }

		.gt-panel {
			bottom: 4.85rem;
			width: min(19.5rem, calc(100vw - 2rem));
			max-height: calc(100dvh - 6rem);
			overflow-y: auto;
			padding: 1rem;
			border-radius: 1.35rem;
			background: linear-gradient(160deg, var(--gt-surface), transparent 55%), var(--gt-pop);
			transform-origin: bottom right;
			animation: gt-pop-in-up 0.22s var(--gt-ease) backwards;
		}

		.gt-panel[hidden] { display: none; }
		.gt-panel button { cursor: pointer; }

		.gt-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 0.5rem;
			padding-bottom: 0.7rem;
			margin-bottom: 0.85rem;
			border-bottom: 1px solid var(--gt-border-soft);
		}

		.gt-title {
			display: flex;
			align-items: center;
			gap: 0.45rem;
			font-weight: 700;
			font-size: 0.96rem;
			margin: 0;
		}

		.gt-title svg { width: 1rem; height: 1rem; color: var(--gt-accent-text); }

		.gt-close {
			display: grid;
			place-items: center;
			width: 1.9rem;
			height: 1.9rem;
			padding: 0;
			border: 1px solid transparent;
			border-radius: 50%;
			background: transparent;
			color: var(--gt-muted);
			transition: background-color 0.16s var(--gt-ease), color 0.16s var(--gt-ease);
		}

		.gt-close svg { width: 0.95rem; height: 0.95rem; }
		.gt-close:hover { background: var(--gt-surface-strong); color: var(--gt-ink); }

		.gt-section { margin-bottom: 0.9rem; }

		.gt-label {
			display: block;
			font-size: 0.75rem;
			font-weight: 600;
			letter-spacing: 0.03em;
			text-transform: uppercase;
			color: var(--gt-muted);
			margin-bottom: 0.45rem;
		}

		.gt-segmented {
			position: relative;
			display: grid;
			grid-template-columns: repeat(2, 1fr);
			gap: 0.35rem;
			padding: 0.25rem;
			border: 1px solid var(--gt-border-soft);
			border-radius: var(--gt-radius-inner);
			background: var(--gt-field);
		}

		.gt-segmented-thumb {
			position: absolute;
			top: 0.25rem;
			bottom: 0.25rem;
			left: 0.25rem;
			width: calc((100% - 0.5rem - 0.35rem) / 2);
			border-radius: 0.65rem;
			background: linear-gradient(95deg, var(--gt-primary-bright), var(--glass-primary));
			box-shadow: 0 3px 12px rgba(var(--gt-primary-rgb), 0.28);
			pointer-events: none;
			transition: transform 0.26s var(--gt-ease);
		}

		.gt-segmented[data-active="dark"] .gt-segmented-thumb {
			transform: translateX(calc(100% + 0.35rem));
		}

		.gt-btn {
			position: relative;
			z-index: 1;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 0.4rem;
			padding: 0.48rem 0.6rem;
			border: 1px solid transparent;
			border-radius: 0.65rem;
			background: transparent;
			color: var(--gt-ink);
			font-size: 0.88rem;
			font-weight: 500;
			transition: color 0.18s var(--gt-ease), background-color 0.18s var(--gt-ease);
		}

		.gt-btn svg { width: 0.95rem; height: 0.95rem; }
		.gt-btn:hover { background: var(--gt-surface); }

		.gt-btn[aria-pressed="true"],
		.gt-btn[aria-pressed="true"]:hover {
			background: transparent;
			color: var(--gt-on-primary);
			font-weight: 700;
		}

		.gt-tone-label {
			font-size: 0.7rem;
			color: var(--gt-muted);
			margin-bottom: 0.3rem;
			opacity: 0.9;
		}

		.gt-swatches {
			display: grid;
			grid-template-columns: repeat(5, 1fr);
			gap: 0.5rem;
			margin-bottom: 0.65rem;
		}

		.gt-swatch {
			position: relative;
			display: grid;
			place-items: center;
			aspect-ratio: 1;
			width: 100%;
			padding: 0;
			border: 2px solid var(--gt-border);
			border-radius: 50%;
			background: var(--c, transparent);
			color: #fff;
			transition: transform 0.18s var(--gt-spring), border-color 0.16s var(--gt-ease);
		}

		.gt-swatch:hover { transform: scale(1.12); }

		.gt-swatch svg {
			width: 0.9rem;
			height: 0.9rem;
			opacity: 0;
			transition: opacity 0.16s var(--gt-ease);
			filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.7));
		}

		.gt-swatch[aria-pressed="true"] {
			border-color: var(--glass-primary);
			outline: 2px solid var(--glass-primary);
			outline-offset: 2px;
		}

		.gt-swatch[aria-pressed="true"] svg { opacity: 1; }

		.gt-color-row {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 0.6rem;
			padding: 0.42rem 0.65rem;
			margin-bottom: 0;
			border: 1px solid var(--gt-border-soft);
			border-radius: var(--gt-radius-control);
			background: var(--gt-field);
			cursor: pointer;
			font-size: 0.86rem;
		}

		.gt-color-meta { display: inline-flex; align-items: center; gap: 0.5rem; }

		.gt-hex {
			font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
			font-variant-numeric: tabular-nums;
			font-size: 0.78rem;
			color: var(--gt-muted);
			text-transform: uppercase;
		}

		.gt-color {
			width: 1.85rem;
			height: 1.85rem;
			padding: 0;
			border: 2px solid var(--gt-border);
			border-radius: 50%;
			background: transparent;
			cursor: pointer;
		}

		.gt-color::-webkit-color-swatch-wrapper { padding: 0; }
		.gt-color::-webkit-color-swatch { border: 0; border-radius: 50%; }

		.gt-switch-row {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 0.75rem;
			padding: 0.62rem 0.75rem;
			border: 1px solid var(--gt-border-soft);
			border-radius: var(--gt-radius-inner);
			background: var(--gt-field);
		}

		.gt-switch-copy {
			display: flex;
			flex-direction: column;
			gap: 0.12rem;
			font-size: 0.88rem;
			font-weight: 600;
		}

		.gt-switch-copy small {
			font-size: 0.73rem;
			font-weight: 400;
			color: var(--gt-muted);
		}

		.gt-switch {
			position: relative;
			flex: 0 0 2.9rem;
			width: 2.9rem;
			height: 1.6rem;
			padding: 0;
			border: 1px solid var(--gt-border);
			border-radius: var(--gt-radius-pill);
			background: var(--gt-surface);
			transition: background-color 0.2s var(--gt-ease), border-color 0.2s var(--gt-ease);
		}

		.gt-switch::after {
			content: "";
			position: absolute;
			top: 2px;
			left: 2px;
			width: calc(1.6rem - 6px);
			height: calc(1.6rem - 6px);
			border-radius: 50%;
			background: var(--gt-ink);
			box-shadow: 0 2px 6px rgba(0, 0, 0, 0.28);
			transition: transform 0.22s var(--gt-ease), background-color 0.22s var(--gt-ease);
		}

		.gt-switch[aria-checked="true"] {
			background: var(--glass-primary);
			border-color: var(--glass-primary);
		}

		.gt-switch[aria-checked="true"]::after {
			transform: translateX(1.3rem);
			background: var(--gt-on-primary);
		}

		.gt-reset {
			width: 100%;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 0.45rem;
			padding: 0.52rem 0.8rem;
			border: 1px solid var(--gt-border);
			border-radius: var(--gt-radius-control);
			background: var(--gt-surface);
			color: var(--gt-ink);
			font-size: 0.86rem;
			font-weight: 600;
			transition: border-color 0.18s var(--gt-ease), background-color 0.18s var(--gt-ease);
		}

		.gt-reset svg { width: 0.95rem; height: 0.95rem; }
		.gt-reset:hover { border-color: var(--glass-primary); background: var(--gt-surface-strong); }

		/* ---------------------------------------------------------------------
		   Transisi Halaman & Circular Reveal Saat Ganti Tema
		--------------------------------------------------------------------- */
		@view-transition { navigation: auto; }
		::view-transition-old(root) { animation: 220ms ease-out both gt-page-out; }
		::view-transition-new(root) { animation: 260ms var(--gt-ease) both gt-page-in; }
		@keyframes gt-page-out { to { opacity: 0; } }
		@keyframes gt-page-in { from { opacity: 0; } }

		html.gt-theme-transition,
		html.gt-theme-transition * { transition: none !important; }

		html.gt-theme-transition::view-transition-old(root),
		html.gt-theme-transition::view-transition-new(root) {
			animation: none;
			mix-blend-mode: normal;
		}

		html.gt-theme-transition::view-transition-old(root) { z-index: 1; }
		html.gt-theme-transition::view-transition-new(root) {
			z-index: 2;
			animation: gt-circle-reveal 0.44s var(--gt-ease) both;
		}

		@keyframes gt-circle-reveal {
			from { clip-path: circle(0px at var(--gt-reveal-x, calc(100% - 2.5rem)) var(--gt-reveal-y, calc(100% - 2.5rem))); }
			to { clip-path: circle(var(--gt-reveal-r, 150vmax) at var(--gt-reveal-x, calc(100% - 2.5rem)) var(--gt-reveal-y, calc(100% - 2.5rem))); }
		}

		/* ---------------------------------------------------------------------
		   Kontrol Reduce Motion (Manual User + Cadangan Sistem)
		--------------------------------------------------------------------- */
		html[data-reduced-motion="true"] { scroll-behavior: auto; }

		html[data-reduced-motion="true"] *,
		html[data-reduced-motion="true"] *::before,
		html[data-reduced-motion="true"] *::after {
			animation: none !important;
			transition: none !important;
		}

		html[data-reduced-motion="true"] .vox-login-bg::before,
		html[data-reduced-motion="true"] .vox-orb,
		html[data-reduced-motion="true"] .vox-bg-beam {
			will-change: auto;
		}

		html[data-reduced-motion="true"] .vox-bg-beam,
		html[data-reduced-motion="true"] .vox-card-beam,
		html[data-reduced-motion="true"] #voxParticleCanvas {
			display: none !important;
		}

		html[data-reduced-motion="true"] .vox-login-card {
			transform: none !important;
		}

		html[data-reduced-motion="true"] .vox-login-card::after {
			opacity: 0 !important;
		}

		html[data-reduced-motion="true"] :is(.btn-glass-primary, .gt-toggle, .gt-swatch, .vox-highlights li, .vox-hi-icon):is(:hover, :active, :focus),
		html[data-reduced-motion="true"] .gt-toggle[aria-expanded="true"] {
			transform: none !important;
		}

		html[data-reduced-motion="true"]::view-transition-group(*),
		html[data-reduced-motion="true"]::view-transition-old(*),
		html[data-reduced-motion="true"]::view-transition-new(*) {
			animation: none !important;
		}

		@media (prefers-reduced-motion: reduce) {
			html:not([data-reduced-motion]) { scroll-behavior: auto; }
			html:not([data-reduced-motion]) *,
			html:not([data-reduced-motion]) *::before,
			html:not([data-reduced-motion]) *::after {
				animation: none !important;
				transition: none !important;
			}
			html:not([data-reduced-motion]) .vox-bg-beam,
			html:not([data-reduced-motion]) .vox-card-beam,
			html:not([data-reduced-motion]) #voxParticleCanvas {
				display: none !important;
			}
			html:not([data-reduced-motion])::view-transition-group(*),
			html:not([data-reduced-motion])::view-transition-old(*),
			html:not([data-reduced-motion])::view-transition-new(*) {
				animation: none !important;
			}
		}

		@media print {
			html, body { background: #fff !important; color: #000 !important; }
			.vox-login-bg, .gt-toggle, .gt-panel { display: none !important; }
		}
	</style>

	<script>
		/* VoxLapor Glass Theme: muat di <head> tanpa defer agar tidak berkedip (FOUC) */
		(() => {
			if (window.GlassTheme) {
				window.GlassTheme.sync?.();
				return;
			}

			const root = document.documentElement;
			const KEY_MODE = 'voxLapor.theme';
			const KEY_COLOR = 'voxLapor.bgSecondary';
			const KEY_MOTION = 'voxLapor.reducedMotion';
			const DEFAULT_COLOR = '#172a61';
			const PRESETS_DIM = [
				{ name: 'Midnight Cobalt Gelap', color: '#172a61' },
				{ name: 'Deep Crimson Gelap', color: '#5d1727' },
				{ name: 'Deep Emerald Gelap', color: '#0c3b35' },
				{ name: 'Velvet Plum Gelap', color: '#391c57' },
				{ name: 'Obsidian Slate Gelap', color: '#2d313b' },
			];
			const PRESETS_BRIGHT = [
				{ name: 'Midnight Cobalt Terang', color: '#2f5cd6' },
				{ name: 'Deep Crimson Terang', color: '#b8324f' },
				{ name: 'Deep Emerald Terang', color: '#178778' },
				{ name: 'Velvet Plum Terang', color: '#7d3fb8' },
				{ name: 'Obsidian Slate Terang', color: '#647087' },
			];
			const BRIGHT_SET = new Set(PRESETS_BRIGHT.map((p) => p.color.toLowerCase()));

			const ICONS = {
				palette: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="13.5" cy="6.5" r="1" fill="currentColor"/><circle cx="17.5" cy="10.5" r="1" fill="currentColor"/><circle cx="8.5" cy="7.5" r="1" fill="currentColor"/><circle cx="6.5" cy="12.5" r="1" fill="currentColor"/><path d="M12 2a10 10 0 1 0 0 20c1.4 0 2.5-1.1 2.5-2.5 0-.6-.2-1.2-.6-1.6-.4-.4-.6-1-.6-1.6 0-1.4 1.1-2.5 2.5-2.5h1.7A4.5 4.5 0 0 0 22 9.3C22 5.2 17.5 2 12 2Z"/></svg>',
				sun: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>',
				moon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>',
				check: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5L20 7"/></svg>',
				close: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>',
				reset: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>',
			};

			const systemMode = window.matchMedia('(prefers-color-scheme: light)');
			const systemMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

			const read = (key) => { try { return localStorage.getItem(key); } catch (e) { return null; } };
			const write = (key, value) => {
				try { value === null ? localStorage.removeItem(key) : localStorage.setItem(key, value); } catch (e) {}
			};

			function normalizeHex(input) {
				if (typeof input !== 'string') return null;
				const trimmed = input.trim().toLowerCase();
				if (/^#[0-9a-f]{6}$/.test(trimmed)) return trimmed;
				if (/^#[0-9a-f]{3}$/.test(trimmed)) {
					return `#${trimmed[1]}${trimmed[1]}${trimmed[2]}${trimmed[2]}${trimmed[3]}${trimmed[3]}`;
				}
				return null;
			}

			function hexToRgb(hex) {
				return {
					r: parseInt(hex.slice(1, 3), 16),
					g: parseInt(hex.slice(3, 5), 16),
					b: parseInt(hex.slice(5, 7), 16),
				};
			}

			function rgbToHsl(r, g, b) {
				r /= 255; g /= 255; b /= 255;
				const max = Math.max(r, g, b);
				const min = Math.min(r, g, b);
				let h = 0; let s = 0;
				const l = (max + min) / 2;
				if (max !== min) {
					const d = max - min;
					s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
					if (max === r) h = (g - b) / d + (g < b ? 6 : 0);
					else if (max === g) h = (b - r) / d + 2;
					else h = (r - g) / d + 4;
					h /= 6;
				}
				return { h: Math.round(h * 360), s: Math.round(s * 100), l: Math.round(l * 100) };
			}

			function getHarmonizedFallback(hex, mode) {
				const { r, g, b } = hexToRgb(hex);
				const { h, s } = rgbToHsl(r, g, b);
				const orangeHueDist = Math.min(Math.abs(h - 34), 360 - Math.abs(h - 34));
				const clashFactor = orangeHueDist < 30 ? 0.38 + (orangeHueDist / 30) * 0.62 : 1;
				const safeS = Math.round(s * clashFactor);
				if (mode === 'light') {
					return {
						tint: `hsl(${h}, ${Math.min(safeS, 36)}%, 83%)`,
						tintSoft: `hsl(${h}, ${Math.min(safeS, 28)}%, 90%)`,
						base: `hsl(${h}, ${Math.min(safeS, 24)}%, 96%)`,
					};
				}
				return {
					tint: `hsl(${h}, ${Math.min(safeS, 45)}%, 28%)`,
					tintSoft: `hsl(${h}, ${Math.min(safeS, 38)}%, 36%)`,
					base: `hsl(${h}, ${Math.min(safeS, 30)}%, 8%)`,
				};
			}

			const state = { mode: 'dark', color: DEFAULT_COLOR, reducedMotion: false, motionManual: false };
			let revealToken = 0;

			function getRevealOrigin(origin) {
				if (origin && typeof origin.clientX === 'number' && typeof origin.clientY === 'number') {
					return { x: origin.clientX, y: origin.clientY };
				}
				const el = origin instanceof Element ? origin : document.querySelector('.gt-toggle');
				if (el) {
					const rect = el.getBoundingClientRect();
					if (rect.width > 0 && rect.height > 0) {
						return { x: rect.left + rect.width / 2, y: rect.top + rect.height / 2 };
					}
				}
				return { x: window.innerWidth / 2, y: window.innerHeight / 2 };
			}

			function emitState() {
				window.dispatchEvent(new CustomEvent('vox:theme-sync', { detail: { ...state } }));
			}

			function load() {
				const savedMode = read(KEY_MODE);
				state.mode = savedMode === 'light' || savedMode === 'dark'
					? savedMode
					: (systemMode.matches ? 'light' : 'dark');

				const savedMotion = read(KEY_MOTION);
				if (savedMotion === 'true' || savedMotion === 'false') {
					state.motionManual = true;
					state.reducedMotion = savedMotion === 'true';
				} else {
					state.motionManual = false;
					state.reducedMotion = systemMotion.matches;
				}
				state.color = normalizeHex(read(KEY_COLOR)) || DEFAULT_COLOR;
			}

			function render() {
				root.dataset.theme = root.dataset.bsTheme = state.mode;
				root.dataset.reducedMotion = String(state.reducedMotion);
				root.style.setProperty('--bg-secondary', state.color);
				root.style.setProperty('--glass-secondary', state.color);
				root.dataset.tone = BRIGHT_SET.has(state.color) ? 'bright' : 'dim';

				const fb = getHarmonizedFallback(state.color, state.mode);
				root.style.setProperty('--gt-tint-fb', fb.tint);
				root.style.setProperty('--gt-tint-soft-fb', fb.tintSoft);
				root.style.setProperty('--gt-base-fb', fb.base);

				const metaTheme = document.querySelector('meta[name="theme-color"]');
				if (metaTheme) metaTheme.setAttribute('content', state.mode === 'light' ? '#f4f7fb' : '#0a1019');

				const segmented = document.querySelector('.gt-segmented');
				if (segmented) segmented.dataset.active = state.mode;

				document.querySelectorAll('[data-gt-mode]').forEach((btn) => {
					btn.setAttribute('aria-pressed', String(btn.dataset.gtMode === state.mode));
				});
				document.querySelectorAll('[data-gt-color]').forEach((btn) => {
					btn.setAttribute('aria-pressed', String(btn.dataset.gtColor === state.color));
				});

				const colorInput = document.getElementById('gtColorInput');
				if (colorInput && colorInput.value !== state.color) colorInput.value = state.color;

				const hexLabel = document.getElementById('gtHexLabel');
				if (hexLabel) hexLabel.textContent = state.color;

				const motionSwitch = document.querySelector('.gt-switch');
				if (motionSwitch) motionSwitch.setAttribute('aria-checked', String(state.reducedMotion));

				const motionStatus = document.getElementById('gtMotionStatus');
				if (motionStatus) {
					motionStatus.textContent = `${state.reducedMotion ? 'Aktif' : 'Nonaktif'} • ${state.motionManual ? 'Diatur manual' : 'Mengikuti sistem'}`;
				}

				emitState();
			}

			function setMode(mode, origin) {
				if (mode !== 'light' && mode !== 'dark') return;
				const unchanged = state.mode === mode;
				state.mode = mode;
				write(KEY_MODE, mode);
				if (!unchanged && typeof document.startViewTransition === 'function' && !state.reducedMotion) {
					try {
						const { x, y } = getRevealOrigin(origin);
						const endRadius = Math.hypot(Math.max(x, window.innerWidth - x), Math.max(y, window.innerHeight - y));
						root.style.setProperty('--gt-reveal-x', `${x}px`);
						root.style.setProperty('--gt-reveal-y', `${y}px`);
						root.style.setProperty('--gt-reveal-r', `${endRadius}px`);
						root.classList.add('gt-theme-transition');

						const token = ++revealToken;
						const vt = document.startViewTransition(() => render());
						vt.finished.catch(() => {}).finally(() => {
							if (token === revealToken) {
								root.classList.remove('gt-theme-transition');
								root.style.removeProperty('--gt-reveal-x');
								root.style.removeProperty('--gt-reveal-y');
								root.style.removeProperty('--gt-reveal-r');
							}
						});
						return;
					} catch (e) {
						root.classList.remove('gt-theme-transition');
					}
				}
				render();
			}

			function setColor(color) {
				const valid = normalizeHex(color);
				if (!valid) return;
				state.color = valid;
				write(KEY_COLOR, valid);
				render();
			}

			function setReducedMotion(value) {
				state.motionManual = true;
				state.reducedMotion = Boolean(value);
				write(KEY_MOTION, String(state.reducedMotion));
				render();
			}

			function reset(origin) {
				const prevMode = state.mode;
				[KEY_MODE, KEY_COLOR, KEY_MOTION].forEach((key) => write(key, null));
				load();
				if (prevMode !== state.mode && typeof document.startViewTransition === 'function' && !state.reducedMotion) {
					setMode(state.mode, origin);
					return;
				}
				render();
			}

			let globalBound = false;

			function buildPanel() {
				if (document.getElementById('gtPanel')) { render(); return; }
				const makeSwatches = (list) => list.map(({ name, color }) => `
					<button type="button" class="gt-swatch" data-gt-color="${color}" style="--c:${color}" title="${name} (${color})" aria-label="${name}">
						${ICONS.check}
					</button>
				`).join('');
				const swatchesDim = makeSwatches(PRESETS_DIM);
				const swatchesBright = makeSwatches(PRESETS_BRIGHT);

				document.body.insertAdjacentHTML('beforeend', `
					<button type="button" class="gt-toggle" aria-label="Pengaturan tampilan" aria-expanded="false" aria-controls="gtPanel">
						${ICONS.palette}
					</button>
					<div class="gt-panel" id="gtPanel" role="dialog" aria-label="Pengaturan tampilan" aria-modal="false" hidden>
						<div class="gt-head">
							<h2 class="gt-title">${ICONS.palette}Tampilan</h2>
							<button type="button" class="gt-close" data-gt-close aria-label="Tutup panel">${ICONS.close}</button>
						</div>
						<div class="gt-section">
							<span class="gt-label">Mode Tema</span>
							<div class="gt-segmented" role="group" aria-label="Pilih mode tema" data-active="${state.mode}">
								<span class="gt-segmented-thumb" aria-hidden="true"></span>
								<button type="button" class="gt-btn" data-gt-mode="light" aria-pressed="false">${ICONS.sun}Terang</button>
								<button type="button" class="gt-btn" data-gt-mode="dark" aria-pressed="false">${ICONS.moon}Gelap</button>
							</div>
						</div>
						<div class="gt-section">
							<span class="gt-label">Warna tema latar</span>
							<div class="gt-tone-label">Gelap / Redup</div>
							<div class="gt-swatches" role="group" aria-label="Preset warna gelap">${swatchesDim}</div>
							<div class="gt-tone-label">Terang / Cerah</div>
							<div class="gt-swatches" role="group" aria-label="Preset warna terang">${swatchesBright}</div>
							<label class="gt-color-row" for="gtColorInput">
								<span>Warna bebas</span>
								<span class="gt-color-meta">
									<span class="gt-hex" id="gtHexLabel">${DEFAULT_COLOR}</span>
									<input type="color" id="gtColorInput" class="gt-color" value="${DEFAULT_COLOR}">
								</span>
							</label>
						</div>
						<div class="gt-section">
							<div class="gt-switch-row">
								<span class="gt-switch-copy" id="gtMotionLabel">
									Kurangi Gerak
									<small id="gtMotionStatus">Mengikuti sistem</small>
								</span>
								<button type="button" class="gt-switch" role="switch" aria-checked="false" aria-labelledby="gtMotionLabel" data-gt-motion></button>
							</div>
						</div>
						<button type="button" class="gt-reset" data-gt-reset>${ICONS.reset}Reset ke Bawaan</button>
					</div>
				`);

				const setOpen = (value) => {
					const toggleBtn = document.querySelector('.gt-toggle');
					const panelEl = document.getElementById('gtPanel');
					if (!toggleBtn || !panelEl) return;
					panelEl.hidden = !value;
					toggleBtn.setAttribute('aria-expanded', String(value));
				};

				const panel = document.getElementById('gtPanel');
				const toggle = document.querySelector('.gt-toggle');
				const colorInput = document.getElementById('gtColorInput');

				toggle.addEventListener('click', () => setOpen(panel.hidden));
				panel.addEventListener('click', (event) => {
					const button = event.target.closest('button');
					if (!button) return;
					if (button.dataset.gtMode) setMode(button.dataset.gtMode, button);
					if (button.dataset.gtColor) setColor(button.dataset.gtColor);
					if ('gtMotion' in button.dataset) setReducedMotion(!state.reducedMotion);
					if ('gtReset' in button.dataset) reset(button);
					if ('gtClose' in button.dataset) { setOpen(false); toggle.focus(); }
				});
				colorInput.addEventListener('input', (event) => setColor(event.target.value));

				if (!globalBound) {
					globalBound = true;
					document.addEventListener('keydown', (event) => {
						const panelEl = document.getElementById('gtPanel');
						const toggleBtn = document.querySelector('.gt-toggle');
						if (event.key === 'Escape' && panelEl && !panelEl.hidden) {
							panelEl.hidden = true;
							toggleBtn?.setAttribute('aria-expanded', 'false');
							toggleBtn?.focus();
						}
					});
					document.addEventListener('pointerdown', (event) => {
						const panelEl = document.getElementById('gtPanel');
						const toggleBtn = document.querySelector('.gt-toggle');
						if (panelEl && toggleBtn && !panelEl.hidden && !panelEl.contains(event.target) && !toggleBtn.contains(event.target)) {
							panelEl.hidden = true;
							toggleBtn.setAttribute('aria-expanded', 'false');
						}
					});
				}
				render();
			}

			function sync() {
				load();
				render();
				if (document.body && !document.getElementById('gtPanel')) buildPanel();
			}

			load();
			render();
			if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', buildPanel, { once: true });
			else buildPanel();

			window.addEventListener('storage', (event) => {
				if (!event.key || [KEY_MODE, KEY_COLOR, KEY_MOTION].includes(event.key)) { load(); render(); }
			});
			window.addEventListener('pageshow', () => sync());
			systemMode.addEventListener('change', () => { if (read(KEY_MODE) === null) { load(); render(); } });
			systemMotion.addEventListener('change', () => { if (read(KEY_MOTION) === null) { load(); render(); } });

			window.GlassTheme = { setMode, setColor, setReducedMotion, reset, sync, getState: () => ({ ...state }) };
		})();
	</script>
</head>
<body>

	<!-- Lapisan latar ambien beranimasi: Aurora Orbs + Beam + Grid + Partikel Bokeh -->
	<div class="vox-login-bg" aria-hidden="true">
		<span class="vox-orb vox-orb-1"></span>
		<span class="vox-orb vox-orb-2"></span>
		<span class="vox-orb vox-orb-3"></span>
		<span class="vox-bg-beam"></span>
		<canvas id="voxParticleCanvas"></canvas>
	</div>

	<div class="vox-login-wrapper">
		<div class="vox-auth-shell">
			<section class="vox-login-card card <?= $hasAuthError ? 'has-auth-error' : '' ?>" id="voxRegisterCard" aria-labelledby="register-heading">
				<span class="vox-card-beam" aria-hidden="true"></span>

				<!-- Panel Kiri: Identitas VoxLapor (pengganti navbar agar tetap bersih) -->
				<aside class="vox-brand-panel">
					<a href="<?= base_url('/') ?>" class="vox-brand-head vox-stagger-x" style="--d: 0.14s;">
						<span class="vox-logo-stage">
							<img src="<?= base_url('assets/VoxLogo.svg') ?>" alt="Logo VoxLapor">
						</span>
						<span class="vox-brand-copy">
							<small>Politeknik Negeri Bandung</small>
							<strong>VoxLapor</strong>
						</span>
					</a>

					<div>
						<span class="vox-live-badge vox-stagger-x" style="--d: 0.20s;">
							<span class="vox-live-dot" aria-hidden="true"></span>
							<span>Registrasi Akun Baru</span>
						</span>

						<div class="vox-pitch vox-stagger-x" style="--d: 0.26s;">
							<h2>Mulai lapor lebih cepat dan terpantau dari satu tempat.</h2>
							<p>Buat akun VoxLapor untuk mengirim aspirasi atau kendala fasilitas kampus serta mengikuti progres tindak lanjutnya.</p>
						</div>

						<ul class="vox-highlights">
							<li class="vox-stagger-x" style="--d: 0.32s;">
								<span class="vox-hi-icon" aria-hidden="true">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8Z"/></svg>
								</span>
								<span>Pendaftaran cepat dalam hitungan menit</span>
							</li>
							<li class="vox-stagger-x" style="--d: 0.39s;">
								<span class="vox-hi-icon" aria-hidden="true">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
								</span>
								<span>Lacak riwayat &amp; status laporan real-time</span>
							</li>
							<li class="vox-stagger-x" style="--d: 0.46s;">
								<span class="vox-hi-icon" aria-hidden="true">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg>
								</span>
								<span>Data akun &amp; email tersimpan aman</span>
							</li>
						</ul>
					</div>

					<a href="<?= base_url('/') ?>" class="vox-back-link vox-stagger-x" style="--d: 0.52s;">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/><path d="M9 12h10"/></svg>
						<span>Kembali ke Beranda</span>
					</a>
				</aside>

				<!-- Panel Kanan: Formulir Registrasi -->
				<div class="vox-form-panel">
					<div class="vox-form-header">
						<span class="vox-form-eyebrow vox-stagger" style="--d: 0.16s;">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg>
							Akun Baru
						</span>
						<h1 class="vox-card-title vox-stagger" id="register-heading" style="--d: 0.22s;"><?= lang('Auth.register') ?></h1>
						<p class="vox-card-subtitle vox-stagger" style="--d: 0.27s;">Lengkapi data di bawah ini untuk membuat akun VoxLapor Anda.</p>
					</div>

					<?= view('Myth\Auth\Views\_message_block') ?>

					<form action="<?= url_to('register') ?>" method="post" id="voxRegisterForm" novalidate>
						<?= csrf_field() ?>

						<div class="form-group vox-stagger" style="--d: 0.32s;">
							<label for="email"><?= lang('Auth.email') ?></label>
							<div class="vox-input-group <?= $hasEmailErr ? 'is-invalid' : '' ?>">
								<span class="vox-input-icon" aria-hidden="true">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
								</span>
								<input
									type="email"
									id="email"
									name="email"
									autocomplete="email"
									aria-describedby="emailHelp"
									class="form-control <?= $hasEmailErr ? 'is-invalid' : '' ?>"
									placeholder="<?= esc(lang('Auth.email')) ?>"
									value="<?= esc(old('email')) ?>"
									required
									autofocus
								>
							</div>
							<small id="emailHelp" class="form-text vox-helper-text"><?= lang('Auth.weNeverShare') ?></small>
							<?php if ($hasEmailErr): ?>
								<div class="invalid-feedback d-block"><?= session('errors.email') ?></div>
							<?php endif; ?>
						</div>

						<div class="form-row">
							<div class="form-group col-md-6 vox-stagger" style="--d: 0.38s;">
								<label for="username">Username</label>
								<div class="vox-input-group <?= $hasUserErr ? 'is-invalid' : '' ?>">
									<span class="vox-input-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-3.5 3.6-6 8-6s8 2.5 8 6"/></svg>
									</span>
									<input
										type="text"
										id="username"
										name="username"
										autocomplete="username"
										class="form-control <?= $hasUserErr ? 'is-invalid' : '' ?>"
										placeholder="Username"
										value="<?= esc(old('username')) ?>"
										required
									>
								</div>
								<?php if ($hasUserErr): ?>
									<div class="invalid-feedback d-block"><?= session('errors.username') ?></div>
								<?php endif; ?>
							</div>

							<div class="form-group col-md-6 vox-stagger" style="--d: 0.43s;">
								<label for="nama">Nama</label>
								<div class="vox-input-group <?= $hasNamaErr ? 'is-invalid' : '' ?>">
									<span class="vox-input-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M15 9h3M15 13h3M7 16c.6-1.2 1.8-2 3-2s2.4.8 3 2"/></svg>
									</span>
									<input
										type="text"
										id="nama"
										name="nama"
										autocomplete="name"
										class="form-control <?= $hasNamaErr ? 'is-invalid' : '' ?>"
										placeholder="Nama"
										value="<?= esc(old('nama')) ?>"
										required
									>
								</div>
								<?php if ($hasNamaErr): ?>
									<div class="invalid-feedback d-block"><?= session('errors.nama') ?></div>
								<?php endif; ?>
							</div>
						</div>

						<div class="form-row">
							<div class="form-group col-md-6 vox-stagger" style="--d: 0.48s;">
								<label for="password">Password</label>
								<div class="vox-input-group <?= $hasPwdErr ? 'is-invalid' : '' ?>">
									<span class="vox-input-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
									</span>
									<input
										type="password"
										id="password"
										name="password"
										autocomplete="new-password"
										class="form-control <?= $hasPwdErr ? 'is-invalid' : '' ?>"
										placeholder="<?= esc(lang('Auth.password')) ?>"
										required
									>
									<button
										type="button"
										class="vox-pwd-toggle"
										data-toggle-pwd="password"
										aria-label="Tampilkan kata sandi"
										aria-pressed="false"
									>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
									</button>
								</div>
								<div class="vox-strength" id="pwdStrength" data-level="0">
									<div class="vox-strength-bars" aria-hidden="true">
										<span></span><span></span><span></span><span></span>
									</div>
									<span class="vox-strength-label" id="pwdStrengthLabel"></span>
								</div>
								<?php if ($hasPwdErr): ?>
									<div class="invalid-feedback d-block"><?= session('errors.password') ?></div>
								<?php endif; ?>
							</div>

							<div class="form-group col-md-6 vox-stagger" style="--d: 0.53s;">
								<label for="pass_confirm">Confirm Password</label>
								<div class="vox-input-group <?= $hasConfirmErr ? 'is-invalid' : '' ?>">
									<span class="vox-input-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg>
									</span>
									<input
										type="password"
										id="pass_confirm"
										name="pass_confirm"
										autocomplete="new-password"
										class="form-control <?= $hasConfirmErr ? 'is-invalid' : '' ?>"
										placeholder="<?= esc(lang('Auth.repeatPassword')) ?>"
										required
									>
									<button
										type="button"
										class="vox-pwd-toggle"
										data-toggle-pwd="pass_confirm"
										aria-label="Tampilkan konfirmasi kata sandi"
										aria-pressed="false"
									>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
									</button>
								</div>
								<span class="vox-match-hint" id="pwdMatchHint" role="status"></span>
								<?php if ($hasConfirmErr): ?>
									<div class="invalid-feedback d-block"><?= session('errors.pass_confirm') ?></div>
								<?php endif; ?>
							</div>
						</div>

						<div class="vox-stagger" style="--d: 0.58s;">
							<button type="submit" class="btn btn-glass-primary" id="registerSubmitBtn">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg>
								<span>Daftar</span>
							</button>
						</div>

						<div class="vox-stagger" style="--d: 0.63s;">
							<div class="vox-divider">Sudah terdaftar?</div>
							<p class="vox-login-footer">
								<?= lang('Auth.alreadyRegistered') ?>
								<a href="<?= url_to('login') ?>"><?= lang('Auth.signIn') ?></a>
							</p>
						</div>
					</form>
				</div>
			</section>
		</div>
	</div>

	<script>
		(() => {
			const EYE_OPEN = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>';
			const EYE_OFF  = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.7 5.1A10.6 10.6 0 0 1 12 5c6.5 0 10 7 10 7a18.2 18.2 0 0 1-3.2 4.2M6.6 6.6A18.2 18.2 0 0 0 2 12s3.5 7 10 7a10.4 10.4 0 0 0 5.4-1.5"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/><path d="m2 2 20 20"/></svg>';
			const ICON_OK   = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5L20 7"/></svg>';
			const ICON_ERR  = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m15 9-6 6M9 9l6 6"/></svg>';
			const ICON_CAPS = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4 4 12h4v4h8v-4h4L12 4Z"/><path d="M8 20h8"/></svg>';

			const isReduced = () => document.documentElement.dataset.reducedMotion === 'true';
			const isFinePointer = window.matchMedia('(pointer: fine)').matches;

			/* 1. Toggle tampil/sembunyi kata sandi + animasi pop ikon */
			document.querySelectorAll('[data-toggle-pwd]').forEach((btn) => {
				btn.addEventListener('click', () => {
					const input = document.getElementById(btn.dataset.togglePwd);
					if (!input) return;
					const show = input.type === 'password';
					input.type = show ? 'text' : 'password';
					btn.setAttribute('aria-pressed', String(show));
					btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
					btn.innerHTML = show ? EYE_OFF : EYE_OPEN;
					btn.classList.remove('is-popped');
					void btn.offsetWidth;
					btn.classList.add('is-popped');
				});
			});

			/* 2. Indikator kekuatan sandi + kecocokan konfirmasi + Caps Lock */
			const pwd = document.getElementById('password');
			const confirmPwd = document.getElementById('pass_confirm');
			const strengthBox = document.getElementById('pwdStrength');
			const strengthLabel = document.getElementById('pwdStrengthLabel');
			const matchHint = document.getElementById('pwdMatchHint');
			let lastLevel = 0;

			function evaluateStrength(value) {
				if (!value) return { level: 0, text: '' };
				let score = 0;
				if (value.length >= 8) score++;
				if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score++;
				if (/\d/.test(value)) score++;
				if (/[^A-Za-z0-9]/.test(value) || value.length >= 12) score++;
				const level = Math.max(1, Math.min(4, score));
				const labels = { 1: 'Lemah', 2: 'Cukup', 3: 'Kuat', 4: 'Sangat kuat' };
				return { level, text: labels[level] };
			}

			function setMatchHint(state, icon, text) {
				if (!matchHint) return;
				if (!state) {
					matchHint.innerHTML = '';
					matchHint.removeAttribute('data-state');
					return;
				}
				matchHint.innerHTML = `${icon}<span>${text}</span>`;
				matchHint.dataset.state = state;
			}

			function updateMatch() {
				if (!confirmPwd) return;
				confirmPwd.setCustomValidity('');
				if (!confirmPwd.value) {
					setMatchHint(null);
					return;
				}
				const same = Boolean(pwd && pwd.value === confirmPwd.value);
				if (same) {
					setMatchHint('ok', ICON_OK, 'Kata sandi cocok');
				} else {
					setMatchHint('err', ICON_ERR, 'Kata sandi belum cocok');
					confirmPwd.setCustomValidity('Konfirmasi kata sandi tidak cocok.');
				}
			}

			if (pwd && strengthBox && strengthLabel) {
				pwd.addEventListener('input', () => {
					const { level, text } = evaluateStrength(pwd.value);
					if (level !== lastLevel) {
						strengthBox.dataset.level = '0';
						void strengthBox.offsetWidth;
						strengthBox.dataset.level = String(level);
						lastLevel = level;
					}
					strengthLabel.textContent = text;
					updateMatch();
				});
			}

			const checkCaps = (event) => {
				if (!confirmPwd || confirmPwd.value) return;
				if (typeof event.getModifierState === 'function') {
					if (event.getModifierState('CapsLock')) {
						setMatchHint('caps', ICON_CAPS, 'Caps Lock sedang aktif');
					} else if (matchHint?.dataset.state === 'caps') {
						setMatchHint(null);
					}
				}
			};

			if (pwd) {
				pwd.addEventListener('keydown', checkCaps);
				pwd.addEventListener('keyup', checkCaps);
				pwd.addEventListener('blur', () => {
					if (!confirmPwd?.value && matchHint?.dataset.state === 'caps') setMatchHint(null);
				});
			}

			if (confirmPwd) {
				confirmPwd.addEventListener('input', updateMatch);
				confirmPwd.addEventListener('keydown', checkCaps);
				confirmPwd.addEventListener('keyup', checkCaps);
				confirmPwd.addEventListener('blur', () => {
					if (!confirmPwd.value && matchHint?.dataset.state === 'caps') setMatchHint(null);
				});
			}

			/* 3. Efek ripple pada tombol utama */
			document.addEventListener('pointerdown', (event) => {
				if (isReduced()) return;
				const btn = event.target.closest('.btn-glass-primary');
				if (!btn || btn.disabled) return;
				const rect = btn.getBoundingClientRect();
				const size = Math.max(rect.width, rect.height) * 1.45;
				const ripple = document.createElement('span');
				ripple.className = 'vox-ripple';
				ripple.style.width = ripple.style.height = `${size}px`;
				ripple.style.left = `${event.clientX - rect.left - size / 2}px`;
				ripple.style.top = `${event.clientY - rect.top - size / 2}px`;
				btn.appendChild(ripple);
				ripple.addEventListener('animationend', () => ripple.remove(), { once: true });
			});

			/* 4. Tilt 3D halus + spotlight kaca mengikuti kursor */
			const card = document.getElementById('voxRegisterCard');
			if (card && isFinePointer) {
				let rafTilt = 0;
				let cardEntered = false;
				card.addEventListener('animationend', (event) => {
					if (event.animationName === 'gt-card-enter') cardEntered = true;
				});
				setTimeout(() => { cardEntered = true; }, 850);

				card.addEventListener('pointermove', (event) => {
					if (!cardEntered || isReduced()) return;
					const rect = card.getBoundingClientRect();
					const px = (event.clientX - rect.left) / rect.width;
					const py = (event.clientY - rect.top) / rect.height;
					const rx = ((0.5 - py) * 4.8).toFixed(2);
					const ry = ((px - 0.5) * 4.8).toFixed(2);
					cancelAnimationFrame(rafTilt);
					rafTilt = requestAnimationFrame(() => {
						card.classList.add('is-tilting');
						card.style.setProperty('--mx', `${(px * 100).toFixed(1)}%`);
						card.style.setProperty('--my', `${(py * 100).toFixed(1)}%`);
						card.style.setProperty('--rx', `${rx}deg`);
						card.style.setProperty('--ry', `${ry}deg`);
						card.style.setProperty('--spot-o', '1');
					});
				});

				card.addEventListener('pointerleave', () => {
					cancelAnimationFrame(rafTilt);
					card.classList.remove('is-tilting');
					card.style.setProperty('--rx', '0deg');
					card.style.setProperty('--ry', '0deg');
					card.style.setProperty('--spot-o', '0');
				});
			}

			/* 5. Status loading submit + shake feedback saat tidak valid */
			const form = document.getElementById('voxRegisterForm');
			const submitBtn = document.getElementById('registerSubmitBtn');
			const defaultBtnHTML = submitBtn ? submitBtn.innerHTML : '';

			if (form && submitBtn) {
				form.addEventListener('submit', (event) => {
					updateMatch();
					if (!form.checkValidity()) {
						event.preventDefault();
						if (card && !isReduced()) {
							card.classList.remove('is-shaking');
							void card.offsetWidth;
							card.classList.add('is-shaking');
							card.addEventListener('animationend', () => card.classList.remove('is-shaking'), { once: true });
						}
						form.reportValidity();
						return;
					}
					submitBtn.disabled = true;
					submitBtn.innerHTML = '<span class="vox-btn-spinner" aria-hidden="true"></span><span>Mendaftarkan...</span>';
				});

				window.addEventListener('pageshow', () => {
					submitBtn.disabled = false;
					submitBtn.innerHTML = defaultBtnHTML;
				});
			}

			/* 6. Kanvas partikel bokeh interaktif (jeda otomatis saat hidden / reduced motion) */
			const canvas = document.getElementById('voxParticleCanvas');
			if (canvas && canvas.getContext) {
				const ctx = canvas.getContext('2d');
				let width = 0;
				let height = 0;
				let dpr = 1;
				let particles = [];
				let rafId = 0;
				let pointer = { x: -9999, y: -9999, active: false };

				const hexToRgb = (hex) => {
					const clean = (hex || '#1e3a5f').replace('#', '');
					const full = clean.length === 3 ? clean.split('').map((c) => c + c).join('') : clean;
					const n = parseInt(full, 16);
					return Number.isFinite(n) ? `${(n >> 16) & 255}, ${(n >> 8) & 255}, ${n & 255}` : '30, 58, 95';
				};

				const createParticles = () => {
					const count = width < 640 ? 18 : 34;
					particles = Array.from({ length: count }, (_, idx) => {
						const isAccent = idx % 3 === 0;
						return {
							x: Math.random() * width,
							y: Math.random() * height,
							r: isAccent ? 1.8 + Math.random() * 2.4 : 1.2 + Math.random() * 2.0,
							vx: (Math.random() - 0.5) * 0.34,
							vy: -(0.16 + Math.random() * 0.36),
							a: 0.22 + Math.random() * 0.42,
							accent: isAccent,
							phase: Math.random() * Math.PI * 2,
						};
					});
				};

				const resize = () => {
					dpr = Math.min(window.devicePixelRatio || 1, 2);
					width = window.innerWidth;
					height = window.innerHeight;
					canvas.width = Math.floor(width * dpr);
					canvas.height = Math.floor(height * dpr);
					ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
					createParticles();
				};

				const stop = () => {
					if (rafId) {
						cancelAnimationFrame(rafId);
						rafId = 0;
					}
					ctx.clearRect(0, 0, width, height);
				};

				const tick = (time) => {
					if (document.hidden || isReduced()) {
						stop();
						return;
					}

					ctx.clearRect(0, 0, width, height);
					const isLight = document.documentElement.dataset.theme === 'light';
					const secondaryRgb = hexToRgb(window.GlassTheme?.getState?.().color);
					const linkDist = width < 640 ? 95 : 132;
					const t = time * 0.001;

					for (let i = 0; i < particles.length; i++) {
						const p = particles[i];
						p.x += p.vx + Math.sin(t + p.phase) * 0.14;
						p.y += p.vy;

						if (pointer.active && isFinePointer) {
							const dx = pointer.x - p.x;
							const dy = pointer.y - p.y;
							const dist = Math.hypot(dx, dy);
							if (dist > 1 && dist < 150) {
								const pull = (1 - dist / 150) * 0.018;
								p.x += dx * pull;
								p.y += dy * pull;
							}
						}

						if (p.y < -12) { p.y = height + 12; p.x = Math.random() * width; }
						if (p.x < -12) p.x = width + 12;
						if (p.x > width + 12) p.x = -12;

						const alpha = p.a * (isLight ? 0.58 : 0.85) * (0.78 + 0.22 * Math.sin(t * 1.4 + p.phase));
						const rgb = p.accent ? '252, 148, 6' : (isLight ? secondaryRgb : '226, 232, 240');

						ctx.beginPath();
						ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
						ctx.fillStyle = `rgba(${rgb}, ${alpha.toFixed(3)})`;
						ctx.fill();

						for (let j = i + 1; j < particles.length; j++) {
							const q = particles[j];
							const dx = p.x - q.x;
							const dy = p.y - q.y;
							const dist = Math.hypot(dx, dy);
							if (dist < linkDist) {
								const lineAlpha = (1 - dist / linkDist) * (isLight ? 0.11 : 0.14);
								const lineRgb = (p.accent || q.accent) ? '252, 148, 6' : (isLight ? secondaryRgb : '203, 213, 225');
								ctx.beginPath();
								ctx.moveTo(p.x, p.y);
								ctx.lineTo(q.x, q.y);
								ctx.strokeStyle = `rgba(${lineRgb}, ${lineAlpha.toFixed(3)})`;
								ctx.lineWidth = 0.9;
								ctx.stroke();
							}
						}
					}

					rafId = requestAnimationFrame(tick);
				};

				const start = () => {
					if (!rafId && !document.hidden && !isReduced()) {
						rafId = requestAnimationFrame(tick);
					}
				};

				resize();
				start();

				window.addEventListener('resize', () => { resize(); if (!isReduced() && !document.hidden) start(); }, { passive: true });
				window.addEventListener('pointermove', (event) => {
					pointer.x = event.clientX;
					pointer.y = event.clientY;
					pointer.active = true;
				}, { passive: true });
				window.addEventListener('pointerleave', () => { pointer.active = false; });
				document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));
				window.addEventListener('vox:theme-sync', () => (isReduced() ? stop() : start()));
			}
		})();
	</script>
	<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>