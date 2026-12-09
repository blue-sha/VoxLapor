<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Ekspor Dokumen - VoxLapor</title>

	<!-- Bootstrap 4, Font Awesome & Custom CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
	<link rel="stylesheet" href="<?= base_url('css/export.css') ?>">
</head>
<body>

	<!-- NAVBAR -->
	<nav class="navbar navbar-expand-md vox-navbar">
		<div class="container-fluid px-4 px-md-5">
			<a href="<?= base_url('/') ?>" class="vox-brand">
				<img src="<?= base_url('assets/logo-voxlapor.png') ?>" alt="Logo VoxLapor">
				<span class="vox-brand-text">
					<span class="vox-brand-instansi">Politeknik Negeri Bandung</span>
					<span class="vox-brand-title">VoxLapor</span>
				</span>
			</a>

			<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#voxNav">
				<span class="fas fa-bars text-primary"></span>
			</button>

			<div class="collapse navbar-collapse" id="voxNav">
				<ul class="navbar-nav mx-auto vox-nav-links">
					<li class="nav-item">
						<a class="nav-link" href="<?= base_url('/') ?>">Home</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="<?= base_url('user/lapor') ?>">Lapor</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="<?= base_url('user/riwayat') ?>">Riwayat</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="<?= base_url('user/profil') ?>">Profil</a>
					</li>
				</ul>

				<a href="<?= url_to('logout') ?>" class="btn btn-logout">Logout</a>
			</div>
		</div>
	</nav>

	<!-- HERO BANNER -->
	<header class="vox-hero" style="background-image: linear-gradient(rgba(22, 27, 152, 0.72), rgba(22, 27, 152, 0.78)), url('<?= base_url('assets/bg-gedung.jpg') ?>'); background-size: cover; background-position: center;">
		<div class="container">
			<h1>Selamat Datang di<br>VoxLapor</h1>
			<div class="hero-subtitle">Suara anda, Perubahan untuk Kita</div>
			<p class="hero-desc">
				Sampaikan laporan dan pengaduan terkait fasilitas serta sarana prasarana kampus dengan mudah dan cepat.
			</p>
		</div>
	</header>

	<!-- KONTEN UTAMA -->
	<main class="vox-main-section">
		<div class="container">

			<!-- CARD EKSPOR DOKUMEN -->
			<div class="export-card">
				<h2 class="export-card-title">Ekspor Dokumen</h2>

				<div class="row align-items-center">
					<!-- Kolom Kiri: Preview Dokumen Formulir -->
					<div class="col-md-7 mb-4 mb-md-0">
						<div class="doc-preview-stack">
							<div class="doc-sheet-back"></div>
							<div class="doc-sheet-front" id="docPreview">
								<div class="kop-surat">
									<img src="<?= base_url('assets/logo-polban.png') ?>" alt="Polban" onerror="this.style.display='none'">
									<div class="kop-surat-text">
										<div class="kementerian">KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</div>
										<div class="polban">POLITEKNIK NEGERI BANDUNG</div>
										<div class="alamat">
											Jalan Gegerkalong Hilir, Desa Ciwaruga, Kecamatan Parongpong,<br>
											Kabupaten Bandung Barat 40559, Kotak Pos 1234, Telepon: (022) 2013789<br>
											Faksimile: (022) 2013889 Laman: www.polban.ac.id Pos Elektronik: polban@polban.ac.id
										</div>
									</div>
								</div>

								<div class="form-doc-title">
									FORMULIR PENGADUAN/KELUHAN SARANA DAN PRASARANA<br>
									<span style="font-weight: 400;">Nomor : <span id="prevNomor">........................................................</span></span>
								</div>

								<div class="doc-section-heading">A. IDENTITAS PELAPOR</div>
								<div class="doc-field-row">
									<span class="doc-field-label">Nama Pelapor</span>
									<span>: &nbsp;</span>
									<span class="doc-field-dots" id="prevPelapor"></span>
								</div>
								<div class="doc-field-row">
									<span class="doc-field-label">NIP/NISN</span>
									<span>: &nbsp;</span>
									<span class="doc-field-dots"></span>
								</div>
								<div class="doc-field-row align-items-start">
									<span class="doc-field-label">Jabatan</span>
									<span>: &nbsp;</span>
									<div style="flex:1;">
										<div>&#9744; Dosen</div>
										<div>&#9744; Tenaga Kependidikan</div>
										<div>&#9744; Mahasiswa</div>
										<div>&#9744; Lainnya ...........................</div>
									</div>
								</div>
								<div class="doc-field-row">
									<span class="doc-field-label">Unit/Program Studi</span>
									<span>: &nbsp;</span>
									<span class="doc-field-dots"></span>
								</div>
								<div class="doc-field-row">
									<span class="doc-field-label">No. HP/Email</span>
									<span>: &nbsp;</span>
									<span class="doc-field-dots"></span>
								</div>
								<div class="doc-field-row">
									<span class="doc-field-label">Tanggal Laporan</span>
									<span>: &nbsp;</span>
									<span class="doc-field-dots"></span>
								</div>

								<div class="doc-section-heading">B. INFORMASI LOKASI</div>
								<div class="doc-field-row">
									<span class="doc-field-label">Gedung</span>
									<span>: &nbsp;</span>
									<span class="doc-field-dots" id="prevLokasi"></span>
									<span style="margin-left:10px;">Lantai : ............</span>
								</div>
								<div class="doc-field-row">
									<span class="doc-field-label">Ruangan/Laboratorium</span>
									<span>: &nbsp;</span>
									<span class="doc-field-dots"></span>
								</div>

								<div class="doc-section-heading">C. JENIS KELUHAN</div>
								<div>Objek/Fasilitas yang Dikeluhkan :</div>
								<div class="doc-checkbox-grid">
									<div>&#9744; AC</div>
									<div>&#9744; Lampu/Penerangan</div>
									<div>&#9744; Komputer</div>
									<div>&#9744; Pintu/Jendela</div>
									<div>&#9744; Proyektor</div>
									<div>&#9744; Lantai/Keramik</div>
									<div>&#9744; Jaringan Internet</div>
									<div>&#9744; Toilet</div>
									<div>&#9744; Meja/Kursi</div>
									<div>&#9744; Kebersihan Ruangan</div>
									<div>&#9744; Listrik</div>
									<div>&#9744; Lainnya, sebutkan ....................</div>
								</div>

								<div class="doc-section-heading">D. URAIAN KELUHAN</div>
								<div style="margin-bottom: 6px;">Jelaskan detail atau permasalahan yang ditemukan :</div>
								<div class="doc-field-dots mb-2"></div>
								<div class="doc-field-dots mb-2"></div>
								<div class="doc-field-dots"></div>
							</div>
						</div>
					</div>

					<!-- Kolom Kanan: Tombol Export & Pilih File -->
					<div class="col-md-5">
						<form action="<?= base_url('export/download') ?>" method="get" class="export-controls">
							<input type="hidden" name="nomor" id="selectedNomor" value="LAP-202611-0001">

							<button type="submit" class="btn-export-primary">
								<i class="far fa-file-alt"></i> Export
							</button>

							<select name="format" class="select-file-type" aria-label="Pilih Format File">
								<option value="" selected disabled>Pilih File</option>
								<option value="pdf">PDF (.pdf)</option>
								<option value="docx">Word (.docx)</option>
								<option value="xlsx">Excel (.xlsx)</option>
							</select>
						</form>
					</div>
				</div>
			</div>

			<!-- TABEL DAFTAR LAPORAN SELESAI -->
			<div class="report-table-card">
				<div class="report-table-header">Daftar Laporan selesai</div>
				<div class="table-responsive">
					<table class="table report-table">
						<thead>
							<tr>
								<th>Nomor Pengaduan</th>
								<th>Pelapor</th>
								<th>Lokasi</th>
								<th>Objek</th>
								<th>Status</th>
								<th></th>
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($laporanSelesai) && is_array($laporanSelesai)) : ?>
								<?php foreach ($laporanSelesai as $row) : ?>
									<tr>
										<td><?= esc($row['nomor_pengaduan']) ?></td>
										<td><?= esc($row['pelapor']) ?></td>
										<td><?= esc($row['lokasi']) ?></td>
										<td><?= esc($row['objek']) ?></td>
										<td><?= esc($row['status']) ?></td>
										<td>
											<a href="<?= base_url('export/download?nomor=' . urlencode($row['nomor_pengaduan'])) ?>" class="btn-row-export">
												Export
											</a>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php else : ?>
								<tr>
									<td>LAP-202611-0001</td>
									<td>Ahmad Sumbul</td>
									<td>P2T / UPA TIK</td>
									<td>Komputer</td>
									<td>Selesai</td>
									<td>
										<a href="<?= base_url('export/download?nomor=LAP-202611-0001') ?>" class="btn-row-export">Export</a>
									</td>
								</tr>
								<tr>
									<td>LAP-202611-0002</td>
									<td>Rika Rinka</td>
									<td>P2T / UPA TIK</td>
									<td>Toilet</td>
									<td>Selesai</td>
									<td>
										<a href="<?= base_url('export/download?nomor=LAP-202611-0002') ?>" class="btn-row-export">Export</a>
									</td>
								</tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
				<div class="report-table-bottom-bar"></div>
			</div>

		</div>
	</main>

	<!-- FOOTER -->
	<footer class="vox-footer">
		<div class="container">
			<div class="row">
				<!-- Kolom 1: Tautan -->
				<div class="col-md-3 mb-4 mb-md-0">
					<h6>Tautan</h6>
					<ul>
						<li><a href="#">&rsaquo; Seleksi Mahasiswa Baru (SMB)</a></li>
						<li><a href="#">&rsaquo; Kemahasiswaan</a></li>
						<li><a href="#">&rsaquo; Publikasi Ilmiah</a></li>
						<li><a href="#">&rsaquo; E-Learning</a></li>
						<li><a href="#">&rsaquo; P4O</a></li>
						<li><a href="#">&rsaquo; KBKPP</a></li>
						<li><a href="#">&rsaquo; Pusat Pengembangan Karir (PPK)</a></li>
					</ul>
				</div>

				<!-- Kolom 2: Dukungan -->
				<div class="col-md-3 mb-4 mb-md-0">
					<h6>Dukungan</h6>
					<div class="footer-sub">Legalitas/Ijazah</div>
					<ul>
						<li><a href="#">&rsaquo; Cek Transkrip Digital</a></li>
						<li><a href="#">&rsaquo; Layanan Akademik</a></li>
						<li><a href="#">&rsaquo; English Version</a></li>
						<li><a href="#">&rsaquo; Direktori</a></li>
						<li><a href="#">&rsaquo; Unduh Official Logo</a></li>
						<li><a href="#">&rsaquo; Peta Situs</a></li>
					</ul>
				</div>

				<!-- Kolom 3: Hubungi Kami -->
				<div class="col-md-3 mb-4 mb-md-0">
					<h6>Hubungi Kami</h6>
					<p class="mb-2" style="color:#e0e7ff; line-height:1.45;">
						Jl. Kampus Polban No.1, Ciwaruga, Kec. Parongpong,<br>
						Kabupaten Bandung Barat, Jawa Barat - Indonesia<br>
						Kode Pos 40559 | Kotak Pos Bandung 1234
					</p>
					<p class="mb-1" style="color:#e0e7ff;">
						<strong>Telepon</strong> : 022 - 2013789 / 022 - 2015271 / 022 - 2013898 (Hunting)
					</p>
					<p class="mb-1" style="color:#e0e7ff;">
						<strong>Fax</strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: 022 - 2013889
					</p>
					<p class="mb-0" style="color:#e0e7ff;">
						<strong>Email</strong> &nbsp;&nbsp;: polban@polban.ac.id / humas@polban.ac.id
					</p>
				</div>

				<!-- Kolom 4: Google Maps -->
				<div class="col-md-3">
					<div class="footer-map-box">
						<iframe
							src="https://www.google.com/maps?q=Politeknik+Negeri+Bandung&output=embed"
							width="100%"
							height="100%"
							style="border:0;"
							allowfullscreen=""
							loading="lazy">
						</iframe>
					</div>
				</div>
			</div>
		</div>
	</footer>

	<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>