<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
.input {
  border: none;
  outline: none;
  border-radius: 15px;
  padding: 1em;
  background-color: #ccc;
  box-shadow: inset 2px 5px 10px rgba(0,0,0,0.3);
  transition: 300ms ease-in-out;
}

.input:focus {
  background-color: white;
  transform: scale(1.05);
  box-shadow: 13px 13px 100px #969696,
             -13px -13px 100px #ffffff;
}

</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>



<div class="sambutan-hero d-flex align-items-center" id="content-1">
    <div class="container text-light">
        <div class="row flex-column align-items-center justify-content-center text-center">
            <div class="col">
                <img src="<?= base_url('/assets/Polban.png') ?>" id="Polban"alt="Logo Politeknik Negeri Bandung">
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

<!-- content  2 -->
 <section>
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
            <img
                class="content-illustration"
                src="<?= base_url('assets/formulir-1.svg') ?>"
                alt="Formulir Laporan hal 1">
            <a href="<?= base_url('user/lapor') ?>" class="btn my-3 d-block mx-auto d-lg-none" style="background-color: #1304E3; border-color: #1304E3; color: white;">Buat Pengaduan</a>
        </div>
    </div>
</div>
 </section>
<?= $this->endSection() ?>