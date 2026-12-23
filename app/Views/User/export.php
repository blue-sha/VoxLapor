<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>

<style>
	.export {
		background-color: #fff;
		position: relative;
		z-index: 1;
		margin-top: -2rem;
	}
</style>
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
	<?= $this->endsection() ?>

	<?= $this->section('content') ?>
	<div class="sambutan-hero d-flex align-items-center" id="content-1">
		<div class="container text-light">
			<div class="row flex-column align-items-center justify-content-center text-center">
				<div class="col">
					<img src="<?= base_url('/assets/Polban.png') ?>" id="Polban" alt="Logo Politeknik Negeri Bandung">
				</div>
				<div class="col">
					<h1 class="">Selamat datang di VoxLapor</h1>
				</div>
				<div class="mt-3">
					<h4 class="text-warning">Suara anda, Perubahan untuk kita</h4>
					<p class="lead">Sampaikan aspirasi, laporan, dan pengaduan terkait fasilitas serta sarana prasarana kampus dengan mudah dan cepat</p>
				</div>
			</div>
		</div>
	</div>
	<!-- KONTEN UTAMA -->
	<div class="container-fluid export rounded-top-5">
		<!-- CARD EKSPOR DOKUMEN -->
		<div class="export-card pt-5 pb-5">
			<h2 class="export-card-title p-5">Ekspor Dokumen</h2>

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
	</div>

	<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?= $this->endsection() ?>