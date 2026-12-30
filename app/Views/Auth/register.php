<?php /** @var \Config\Auth $config */ ?>
<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title><?= lang('Auth.register') ?></title>

	
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

	<style>
		html,
		body {
			overflow-x: hidden;
			margin: 0;
			padding: 0;
		}

		.vox-login-bg {
			position: fixed;
			top: 0;
			left: 0;
			width: 100vw;
			height: 100vh;
			background-image:
				linear-gradient(rgba(18, 14, 48, 0.45), rgba(18, 14, 48, 0.55)),
				url('<?= base_url('assets/bg-gedung.jpg') ?>');
			background-size: cover;
			background-position: center;
			background-repeat: no-repeat;
			z-index: 0;
			pointer-events: none;
		}

		.vox-navbar {
			position: relative;
			z-index: 2;
			background: rgba(18, 14, 48, 0.75);
			backdrop-filter: blur(4px);
			-webkit-backdrop-filter: blur(4px);
		}

		.vox-brand-group {
			display: inline-flex;
			align-items: center;
			gap: 10px;
			text-decoration: none;
			color: #ffffff;
		}

		.vox-brand-group:hover {
			text-decoration: none;
			color: #ffffff;
		}

		.vox-navbar-logo {
			max-height: 40px;
			width: auto;
			object-fit: contain;
			border-radius: 10px;
		}

		.vox-brand-text {
			display: flex;
			flex-direction: column;
			line-height: 1.15;
		}

		.vox-brand-instansi {
			font-size: 0.72rem;
			font-weight: 500;
			color: #e2e0ff;
		}

		.vox-brand-title {
			font-size: 1.15rem;
			font-weight: 800;
			color: #f59e0b;
		}

		.vox-nav-home-wrap {
			margin-left: 14%;
		}

		@media (max-width: 767.98px) {
			.vox-nav-home-wrap {
				margin-left: auto;
			}
		}

		.vox-login-wrapper {
			position: relative;
			z-index: 1;
			min-height: calc(100vh - 56px);
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 32px 15px;
		}

		.vox-login-card {
			background: rgba(34, 24, 118, 0.88);
			backdrop-filter: blur(4px);
			-webkit-backdrop-filter: blur(4px);
			border: none;
			border-radius: 10px;
			color: #ffffff;
			box-shadow: 0 18px 40px rgba(0, 0, 0, 0.35);
			overflow: hidden;
		}

		.vox-login-card .card-header {
			background: transparent;
			border-bottom: none;
			color: #ffffff;
			text-align: center;
			padding-top: 28px;
			padding-bottom: 8px;
			font-weight: 700;
		}

		.vox-login-card .card-body {
			padding: 18px 34px 32px;
		}

		.vox-login-card .form-control,
		.vox-login-card .btn,
		.vox-navbar .btn {
			border-radius: 10px;
		}

		.vox-login-card label,
		.vox-login-card .form-check-label {
			color: #f3f2ff;
		}

		.vox-login-card a:not(.btn) {
			color: #d8d4ff;
		}

		.vox-login-card a:not(.btn):hover {
			color: #ffffff;
		}
	</style>
</head>
<body>

	<nav class="navbar navbar-dark vox-navbar">
		<div class="container-fluid px-4 px-md-5 justify-content-start">
			<a href="<?= base_url('/') ?>" class="vox-brand-group">
				<img src="<?= base_url('assets/VoxLogo.svg') ?>" alt="VoxLapor" class="vox-navbar-logo">
				<span class="vox-brand-text">
					<span class="vox-brand-instansi">Politeknik Negeri Bandung</span>
					<span class="vox-brand-title">VoxLapor</span>
				</span>
			</a>

			<div class="vox-nav-home-wrap">
				<a href="<?= base_url('/') ?>" class="btn btn-outline-light btn-sm px-3">
					Home
				</a>
			</div>
		</div>
	</nav>

	<div class="vox-login-bg"></div>

	<div class="vox-login-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-sm-6 offset-sm-3">

					<div class="card vox-login-card">
						<h2 class="card-header"><?= lang('Auth.register') ?></h2>
						<div class="card-body">

							<?= view('Myth\Auth\Views\_message_block') ?>

							<form action="<?= url_to('register') ?>" method="post">
								<?= csrf_field() ?>

								<div class="form-group">
									<label for="email"><?= lang('Auth.email') ?></label>
									<input type="email" class="form-control <?php if (session('errors.email')) : ?>is-invalid<?php endif ?>"
										   name="email" aria-describedby="emailHelp" placeholder="<?= lang('Auth.email') ?>" value="<?= old('email') ?>">
									<small id="emailHelp" class="form-text text-muted"><?= lang('Auth.weNeverShare') ?></small>
								</div>

								<div class="form-group">
									<label for="username">Username</label>
									<input type="text" class="form-control <?php if (session('errors.username')) : ?>is-invalid<?php endif ?>" name="username" placeholder="Username" value="<?= old('username') ?>">
								</div>

								<div class="form-group">
									<label for="full_name">Nama Lengkap</label>
									<input type="text" class="form-control <?php if (session('errors.nama')) : ?>is-invalid<?php endif ?>" name="full_name" placeholder="Nama Lengkap" value="<?= old('full_name') ?>">
								</div>

								<div class="form-group">
									<label for="password">Password</label>
									<input type="password" name="password" class="form-control <?php if (session('errors.password')) : ?>is-invalid<?php endif ?>" placeholder="<?= lang('Auth.password') ?>" autocomplete="off">
								</div>

								<div class="form-group">
									<label for="pass_confirm">Confirm Password</label>
									<input type="password" name="pass_confirm" class="form-control <?php if (session('errors.pass_confirm')) : ?>is-invalid<?php endif ?>" placeholder="<?= lang('Auth.repeatPassword') ?>" autocomplete="off">
								</div>

								<br>

								<button type="submit" class="btn btn-primary btn-block">Daftar</button>
							</form>

							<hr>

							<p><?= lang('Auth.alreadyRegistered') ?> <a href="<?= url_to('login') ?>"><?= lang('Auth.signIn') ?></a></p>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>

	<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>