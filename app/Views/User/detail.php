<?= $this->extend('layout/main') ?>
<?= $this->section('styles') ?>
<style>
    body {
        position: relative;
        isolation: isolate;
        background-image:
            linear-gradient(rgba(50, 49, 49, 0.84)),
            url("<?= base_url('assets/bg-gedung.jpg') ?>");
        min-height: 105vh;
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
        background-attachment: fixed, fixed;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php /** @var array $laporan */ ?>

<div class="container py-4">
    <header class="container pt-5 pb-3">
        <div class="d-flex align-items-center gap-3 gap-md-4 text-white">
            <!-- Kotak Ikon Dokumen Kaca (Memakai .glass-icon-box yang sudah ada) -->
            <div class="glass-icon-box">
                <i class="bi bi-file-earmark-text-fill" style="transform: none;" aria-hidden="true"></i>
            </div>

            <!-- Judul & Deskripsi -->
            <div>
                <h1 class="fw-bold mb-1 display-5">Detail <span style="color: #FC9406;">Laporan</span></h1>
                <p class="fw-semibold mb-0 opacity-90" style="max-width: 560px;">
                    Berikut rincian laporan yang Anda kirim dan perkembangan penanganannya.
                </p>
            </div>
        </div>
    </header>

    <section class="glass-card-light py-3 px-4 mb-3">
        <div class="row d-flex justify-content-between">
            <div class="col glass-card py-2 px-3 m-3">
                <div class="">Nomor Pengaduan</div>
                <div class="fw-semibold" style="color: #FC9406"><?= esc($laporan['nomor_laporan'] ?? '-') ?></div>
            </div>
            <div class="col glass-card py-2 px-3 m-3">
                <div class="">Waktu Pengaduan</div>
                <div class="fw-semibold"><?= esc($laporan['created_at'] ?? '-') ?></div>
            </div>
            <div class="col glass-card py-2 px-3 m-3">
                <div class="">Jenis Keluhan</div>
                <div class="fw-semibold"><?= esc($laporan['objek'] ?? '-') ?></div>
            </div>
            <div class="col glass-card py-2 px-3 m-3">
                <div>Tanggapan Petugas</div>
                <div class="fw-semibold"></div>
            </div>
        </div>
    </section>

    <section class="glass-card-light p-4 p-md-5 mb-4">
        <!-- Header dengan Lencana Nomor 1 -->
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="step-badge">1</span>
            <h2 class="step-title mb-0">Identitas pelapor</h2>
        </div>

        <!-- Grid 2 Kolom Kotak Data Transparan -->
        <div class="row g-3">
            <!-- Nama Pelapor -->
            <div class="col-md-6">
                <div class="border border-light border-opacity-25 bg-dark bg-opacity-10 rounded-3 px-3 py-2">
                    <div class="small text-white-50 mb-1">Nama Pelapor</div>
                    <div class="fw-semibold text-white"><?= esc($laporan['nama_pelapor'] ?? '-') ?></div>
                </div>
            </div>

            <!-- Jurusan -->
            <div class="col-md-6">
                <div class="border border-light border-opacity-25 bg-dark bg-opacity-10 rounded-3 px-3 py-2">
                    <div class="small text-white-50 mb-1">Jurusan</div>
                    <div class="fw-semibold text-white"><?= esc($laporan['jurusan'] ?? '-') ?></div>
                </div>
            </div>

            <!-- UNIT / Program Studi -->
            <div class="col-md-6">
                <div class="border border-light border-opacity-25 bg-dark bg-opacity-10 rounded-3 px-3 py-2">
                    <div class="small text-white-50 mb-1">UNIT / Program Studi</div>
                    <div class="fw-semibold text-white"><?= esc($laporan['unit_program'] ?? '-') ?></div>
                </div>
            </div>

            <!-- NIP / NIDN -->
            <div class="col-md-6">
                <div class="border border-light border-opacity-25 bg-dark bg-opacity-10 rounded-3 px-3 py-2">
                    <div class="small text-white-50 mb-1">NIP / NIDN</div>
                    <div class="fw-semibold text-white"><?= esc($laporan['no_identitas'] ?? '-') ?></div>
                </div>
            </div>

            <!-- Jabatan -->
            <div class="col-md-6">
                <div class="border border-light border-opacity-25 bg-dark bg-opacity-10 rounded-3 px-3 py-2">
                    <div class="small text-white-50 mb-1">Jabatan</div>
                    <div class="fw-semibold text-white"><?= esc($laporan['jabatan'] ?? '-') ?></div>
                </div>
            </div>

            <!-- NO. HP / Email -->
            <div class="col-md-6">
                <div class="border border-light border-opacity-25 bg-dark bg-opacity-10 rounded-3 px-3 py-2">
                    <div class="small text-white-50 mb-1">NO. HP / Email</div>
                    <div class="fw-semibold text-white"><?= esc($laporan['kontak'] ?? '-') ?></div>
                </div>
            </div>
        </div>
    </section>


    <section class="glass-card-light p-4 p-md-5 mb-4">
        <!-- Header dengan Lencana Nomor 2 -->
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="step-badge">2</span>
            <h2 class="step-title mb-0">Lokasi, jenis keluhan dan uraian</h2>
        </div>

        <!-- Grid 2 Kolom Kotak Data Transparan -->
        <div class="row g-3">
            <!-- Gedung -->
            <div class="col-md-6">
                <div class="border border-light border-opacity-25 bg-dark bg-opacity-10 rounded-3 px-3 py-2">
                    <div class="small text-white-50 mb-1">Gedung</div>
                    <div class="fw-semibold text-white"><?= esc($laporan['gedung'] ?? '-') ?></div>
                </div>
            </div>

            <!-- Lantai -->
            <div class="col-md-6">
                <div class="border border-light border-opacity-25 bg-dark bg-opacity-10 rounded-3 px-3 py-2">
                    <div class="small text-white-50 mb-1">Lantai</div>
                    <div class="fw-semibold text-white"><?= esc($laporan['lantai'] ?? '-') ?></div>
                </div>
            </div>

            <!-- Ruangan -->
            <div class="col-md-6">
                <div class="border border-light border-opacity-25 bg-dark bg-opacity-10 rounded-3 px-3 py-2">
                    <div class="small text-white-50 mb-1">Ruangan</div>
                    <div class="fw-semibold text-white"><?= esc($laporan['ruangan'] ?? '-') ?></div>
                </div>
            </div>

            <!-- Jenis Keluhan / Tanggal Ditemukan -->
            <div class="col-md-6">
                <div class="border border-light border-opacity-25 bg-dark bg-opacity-10 rounded-3 px-3 py-2">
                    <div class="small text-white-50 mb-1">Jenis Keluhan</div>
                    <div class="fw-semibold text-white"><?= esc($laporan['objek'] ?? ($laporan['tanggal_ditemukan'] ?? '-')) ?></div>
                </div>
            </div>

            <!-- Uraian Keluhan (Lebar Penuh col-12) -->
            <div class="col-12">
                <div class="border border-light border-opacity-25 bg-dark bg-opacity-10 rounded-3 px-3 py-3" style="min-height: 110px;">
                    <div class="small text-white-50 mb-1">Uraian Keluhan</div>
                    <div class="fw-semibold text-white"><?= nl2br(esc($laporan['keluhan'] ?? '-')) ?></div>
                </div>
            </div>
        </div>
    </section>

    <?php
    // Mengolah data foto agar mendukung 1 foto (string), banyak foto (JSON/koma), maupun array
    $rawFoto = $laporan['foto'] ?? [];
    $daftarFoto = [];

    if (is_array($rawFoto)) {
        $daftarFoto = array_filter($rawFoto);
    } elseif (is_string($rawFoto) && trim($rawFoto) !== '') {
        $decoded = json_decode($rawFoto, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $daftarFoto = array_filter($decoded);
        } else {
            $daftarFoto = array_filter(array_map('trim', explode(',', $rawFoto)));
        }
    }

    $jumlahFoto = count($daftarFoto);
    $prioritasText = ucwords(str_replace('_', ' ', (string) ($laporan['prioritas'] ?? '-')));
    ?>

    <section class="glass-card-light p-4 p-md-5 mb-4" aria-labelledby="dampak-title">
        <!-- Header dengan Lencana Nomor 3 -->
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="step-badge">3</span>
            <h2 id="dampak-title" class="step-title mb-0">Dampak dan Dokumentasi</h2>
        </div>

        <!-- Baris 1: Dampak & Tingkat Prioritas (Kapsul Mengikuti Panjang Teks) -->
        <div class="row g-3 mb-4">
            <div class="col-md-5">
                <div class="fw-semibold text-white mb-2">Dampak yang ditimbulkan</div>
                <div class="d-inline-block border border-light border-opacity-25 bg-dark bg-opacity-25 rounded-pill px-4 py-2 text-white">
                    <?= esc($laporan['dampak'] ?? '-') ?>
                </div>
            </div>

            <div class="col-md-5">
                <div class="fw-semibold text-white mb-2">Tingkat prioritas</div>
                <div class="d-inline-block border border-light border-opacity-25 bg-dark bg-opacity-25 rounded-pill px-4 py-2 text-white">
                    <?= esc($prioritasText) ?>
                </div>
            </div>
        </div>

        <!-- Baris 2: Lampiran Foto Dinamis Sesuai Jumlah -->
        <div>
            <div class="fw-semibold text-white mb-3">Lampiran foto (<?= $jumlahFoto ?>)</div>

            <?php if ($jumlahFoto > 0): ?>
                <div class="d-flex flex-wrap gap-3">
                    <?php foreach ($daftarFoto as $index => $fileFoto): ?>
                        <a href="<?= esc(base_url('uploads/laporan/' . $fileFoto), 'attr') ?>"
                            target="_blank"
                            class="d-block border border-light border-opacity-25 bg-dark bg-opacity-25 rounded-4 overflow-hidden text-decoration-none"
                            style="width: 145px; height: 145px;"
                            title="Klik untuk memperbesar foto <?= $index + 1 ?>">
                            <img
                                src="<?= esc(base_url('uploads/laporan/' . $fileFoto), 'attr') ?>"
                                class="w-100 h-100 object-fit-cover"
                                alt="Foto dokumentasi laporan <?= $index + 1 ?>">
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="d-inline-flex align-items-center gap-2 border border-light border-opacity-25 bg-dark bg-opacity-10 rounded-4 px-4 py-3 text-white-50 small">
                    <i class="bi bi-image fs-5" aria-hidden="true"></i>
                    <span>Tidak ada dokumentasi foto yang dilampirkan.</span>
                </div>
            <?php endif; ?>
        </div>
    </section>


    <?php
    // Format tanggal laporan menjadi DD-MM-YYYY
    $rawTanggal = $laporan['created_at'] ?? ($laporan['tanggal_laporan'] ?? null);
    $tanggalTtd = !empty($rawTanggal) ? date('d-m-Y', strtotime((string) $rawTanggal)) : '-';
    ?>

    <section class="glass-card-light p-4 p-md-5 mb-4" aria-labelledby="signature-title">
        <!-- Header dengan Lencana Nomor 4 -->
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="step-badge">4</span>
            <h2 id="signature-title" class="step-title mb-0">Tanda tangan</h2>
        </div>

        <!-- Kotak Kaca Penampil Gambar Tanda Tangan -->
        <div class="border border-light border-opacity-25 bg-dark bg-opacity-10 rounded-4 p-3 d-flex align-items-center justify-content-center mb-3" style="min-height: 190px;">
            <?php if (!empty($laporan['tanda_tangan'])): ?>
                <img
                    src="<?= esc(base_url('uploads/tanda_tangan/user/' . $laporan['tanda_tangan']), 'attr') ?>"
                    alt="Tanda tangan <?= esc($laporan['nama_pelapor'] ?? 'pelapor', 'attr') ?>"
                    class="img-fluid"
                    style="max-height: 165px; filter: invert(1) brightness(2);">
            <?php else: ?>
                <span class="text-white-50 small">Data tanda tangan belum tersedia.</span>
            <?php endif; ?>
        </div>

        <!-- Keterangan Penandatangan & Tanggal -->
        <p class="text-white mb-0">
            Ditandatangani oleh <span class="fw-semibold"><?= esc($laporan['nama_pelapor'] ?? '-') ?></span> pada <?= esc($tanggalTtd) ?>
        </p>
    </section>

</div>


<section class="container mb-5">
    <div class="d-flex flex-column flex-md-row gap-3">
        <!-- Tombol Kembali (Kaca Transparan) -->
        <a href="<?= site_url('user/dashboard') ?>"
           class="btn btn-glass-secondary d-flex justify-content-center align-items-center rounded-4 py-3 px-4 fw-semibold fs-5">
            <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Kembali
        </a>

        <!-- Tombol Lihat Tindak Lanjut Petugas (Aksen Oranye Glass / Utama) -->
        <a href="<?= site_url('user/tindak-lanjut/' . (int) ($laporan['id'] ?? 0)) ?>"
           class="btn btn-glass-primary flex-grow-1 d-flex justify-content-center align-items-center rounded-4 py-3 px-4 fw-bold fs-5">
            <i class="bi bi-clipboard-check me-2" aria-hidden="true"></i>Lihat Tindak Lanjut Petugas
        </a>
    </div>
</section>


<?= $this->endSection() ?>