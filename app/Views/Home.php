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
<div class="container-fluid" style=" padding: 7.3rem;">
    <div class="glass-card d-inline-flex align-items-center gap-3 rounded-pill px-4 py-3">
        <span class="step-badge flex-shrink-0" style="width: 24px; height: 24px;"></span>
        <span class="fw-medium text-white">Layanan Aspirasi &amp; Pengaduan Sarana Prasarana</span>
    </div>

    <div class="text-white">
        <h1 class="fw-bold" style="font-size: 7.60rem;">Vox<span style="color: #FC9406;">Lapor</span></h1>
        <h4 class="fw-bold w-50" style="font-size: 2.5rem">Pengaduan Anda, Perubahan
            <span style="color: #FC9406;">Untuk Kita.</span>
        </h4>
    </div>
    <p class="glass-card w-50 px-3 py-2 text-start">VoxLapor adalah layanan pengaduan resmi bagi seluruh sivitas akademika Politeknik Negeri Bandung untuk menyampaikan keluhan terkait sarana dan prasarana kampus. Mulai dari ruang kelas, laboratorium, jaringan internet, toilet, hingga fasilitas umum lainnya, setiap laporan Anda akan kami catat dan tindak lanjuti agar lingkungan belajar semakin nyaman dan layak.</p>
    
    <div class="btn btn-glass-primary mt-3">
        <a href="<?= base_url('user/lapor') ?>" class="btn text-light"><i class="bi bi-megaphone" aria-hidden="true"></i>   Laporkan Sekarang</a>
    </div>
</div>
<?= $this->endSection() ?>