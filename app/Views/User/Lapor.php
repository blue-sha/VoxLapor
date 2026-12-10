<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    .lapor-page {
        max-width: 1080px;
    }

    .lapor-section {
        border: 0;
        border-radius: 1rem;
        overflow: hidden;
    }

    .lapor-section-heading {
        background: #1304e3;
    }

    .border-dashed {
        border-style: dashed !important;
    }

    .lapor-page .form-control:focus,
    .lapor-page .form-select:focus {
        border-color: #1304e3;
        box-shadow: 0 0 0 .2rem rgba(19, 4, 227, .15);
    }

    .lapor-page .btn-primary {
        --bs-btn-bg: #1304e3;
        --bs-btn-border-color: #1304e3;
        --bs-btn-hover-bg: #1003bd;
        --bs-btn-hover-border-color: #1003bd;
        --bs-btn-active-bg: #0e03a8;
        --bs-btn-active-border-color: #0e03a8;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="sambutan-hero d-flex align-items-center" id="content-1">
    <div class="container text-light">
        <div class="row flex-column align-items-center justify-content-center text-center">
            <header class="text-center mb-2 fs-5">
                <div class="col mt-2 mb-5">
                <img src="<?= base_url('/assets/Polban.png') ?>" id="Polban"alt="Logo Politeknik Negeri Bandung">
            </div>
                <h1 class="h2 fw-bold mb-2">Pengaduan/Keluhan Sarana Prasarana</h1>
                <p class="text-light mb-0">Lengkapi formulir berikut untuk menyampaikan laporan Anda.</p>
            </header>
            
        </div>
    </div>
</div>
    <div class="container lapor-page py-4 py-md-5">
        <?php if (session()->getFlashdata('pesan')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <?= esc(session()->getFlashdata('pesan')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif ?>

        <form action="<?= base_url('user/lapor/simpan') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <section class="card lapor-section shadow-sm mb-4" aria-labelledby="identitas-title">
                <div class="lapor-section-heading text-white px-3 py-3">
                    <h2 id="identitas-title" class="h6 fw-bold mb-0">
                        <i class="bi bi-person-vcard me-2" aria-hidden="true"></i>Identitas Pelapor
                    </h2>
                </div>
                <div class="card-body p-3 p-md-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="namaPelapor" class="form-label">Nama Pelapor</label>
                            <input type="text" class="form-control" name="namaPelapor" id="namaPelapor" required placeholder="Masukkan nama Anda">
                        </div>
                        <div class="col-md-6">
                            <label for="unitProgram" class="form-label">Unit/Program Studi</label>
                            <input type="text" class="form-control" name="unitProgram" id="unitProgram" required placeholder="Masukkan unit atau program studi">
                        </div>
                        <div class="col-md-6">
                            <label for="noIdentitas" class="form-label">NIP/NIDN</label>
                            <input type="number" class="form-control" name="noIdentitas" id="noIdentitas" required placeholder="Masukkan NIP/NIDN">
                        </div>
                        <fieldset class="col-md-6">
                            <label for="jabatan" class="form-label">Jabatan Pelapor</label>
                            <select name="jabatan" id="jabatan" class="selectDenganLainnya form-select">
                                <option value="" selected disabled>Jabatan</option>
                                <option value="dosen">Dosen</option>
                                <option value="tenagaKependidikan">Tenaga Kependidikan</option>
                                <option value="mahasiswa">Mahasiswa</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                            <div class="lainnyaContainer mt-2" hidden>
                                <input type="text" class="lainnya form-control" name="jabatanLainnya" placeholder="Masukkan jabatan lainnya">
                            </div>
                        </fieldset>
                        <div class="col-md-6">
                            <label for="telEmail" class="form-label">No. HP/Email</label>
                            <input type="text" class="form-control" name="telEmail" id="telEmail" required placeholder="Masukkan nomor HP atau email">
                        </div>
                        <div class="col-md-6">
                            <label for="tanggalLapor" class="form-label">Tanggal Laporan</label>
                            <input type="date" class="form-control" name="tanggalLaporan" id="tanggalLaporan" required>
                        </div>
                    </div>
                </div>
            </section>

            <section class="card lapor-section shadow-sm mb-4" aria-labelledby="keluhan-title">
                <div class="lapor-section-heading text-white px-3 py-3">
                    <h2 id="keluhan-title" class="h6 fw-bold mb-0">
                        <i class="bi bi-geo-alt-fill me-2" aria-hidden="true"></i>Informasi Lokasi, Jenis Keluhan dan Uraian Keluhan
                    </h2>
                </div>
                <div class="card-body p-3 p-md-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="gedung" class="form-label">Gedung</label>
                                    <input type="text" name="gedung" id="gedung" required class="form-control" placeholder="Masukkan nama gedung">
                                </div>
                                <div class="col-sm-6">
                                    <label for="lantai" class="form-label">Lantai</label>
                                    <input type="text" name="lantai" id="lantai" required class="form-control" placeholder="Masukkan lantai">
                                </div>
                                <div class="col-12">
                                    <label for="ruanganLab" class="form-label">Ruangan/Laboratorium</label>
                                    <input type="text" name="ruanganLab" id="ruanganLab" required class="form-control" placeholder="Masukkan nama ruangan">
                                </div>
                                <div class="col-12">
                                    <label for="objekFasil" class="form-label">Jenis Keluhan</label>
                                    <select name="objekFasil" id="objekFasil" class="selectDenganLainnya form-select">
                                        <option value="ac">AC</option>
                                        <option value="komputer">Komputer</option>
                                        <option value="proyektor">Proyektor</option>
                                        <option value="jaringanInternet">Jaringan Internet</option>
                                        <option value="mejaKursi">Meja/Kursi</option>
                                        <option value="listrik">Listrik</option>
                                        <option value="lampuPenerangan">Lampu Penerangan</option>
                                        <option value="pintuJendela">Pintu/Jendela</option>
                                        <option value="lantaiKeramik">Lantai/Keramik</option>
                                        <option value="toilet">Toilet</option>
                                        <option value="kebersihanRuangan">Kebersihan Ruangan</option>
                                        <option value="lainnya">Lainnya</option>
                                    </select>
                                    <div class="lainnyaContainer mt-2" hidden>
                                        <input type="text" name="objekFasilLainnya" id="objekFasilLainnya" class="lainnya form-control" placeholder="Masukkan jenis keluhan lainnya">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="keluhan" class="form-label">Uraian Keluhan</label>
                            <textarea class="form-control mb-3" id="keluhan" name="keluhan" rows="6" maxlength="500" placeholder="Jelaskan kondisi atau permasalahan yang ditemukan..." required></textarea>
                            <label for="tanggaldi" class="form-label">Tanggal Ditemukan</label>
                            <input type="date" name="tanggaldi" id="tanggaldi" class="form-control">
                        </div>
                    </div>
                </div>
            </section>

            <section class="card lapor-section shadow-sm mb-4" aria-labelledby="dampak-title">
                <div class="lapor-section-heading text-white px-3 py-3">
                    <h2 id="dampak-title" class="h6 fw-bold mb-0">
                        <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>Dampak yang Ditimbulkan &amp; Dokumentasi
                    </h2>
                </div>
                <div class="card-body p-3 p-md-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="dampak" class="form-label">Dampak dari Keluhan</label>
                            <select name="dampak" id="dampak" class="selectDenganLainnya form-select">
                                <option value="Mengganggu Kegiatan Perkuliahan">Mengganggu Kegiatan Perkuliahan</option>
                                <option value="Mengganggu Kegiatan Praktikum">Mengganggu Kegiatan Praktikum</option>
                                <option value="Mengganggu Pelayanan Administrasi">Mengganggu Pelayanan Administrasi</option>
                                <option value="Mengganggu Kenyamanan Pengguna Ruangan">Mengganggu Kenyamanan Pengguna Ruangan</option>
                                <option value="Berpotensi Menimbulkan Kecelakaan/Cedera">Berpotensi Menimbulkan Kecelakaan/Cedera</option>
                                <option value="Berpotensi Merusak Peralatan Lainnya">Berpotensi Merusak Peralatan Lainnya</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                            <div class="lainnyaContainer mt-2" hidden>
                                <input type="text" class="lainnya form-control" name="DampaknyaLainnya" placeholder="Masukkan dampak lainnya">
                            </div>

                            <fieldset class="mt-4">
                                <legend class="fs-6 fw-semibold">Tingkat Prioritas</legend>
                                <div class="d-flex flex-wrap gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" id="prioritasRendah" name="prioritas" value="rendah" required>
                                        <label class="form-check-label" for="prioritasRendah">Rendah</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" id="prioritasSedang" name="prioritas" value="sedang">
                                        <label class="form-check-label" for="prioritasSedang">Sedang</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" id="prioritasTinggi" name="prioritas" value="tinggi">
                                        <label class="form-check-label" for="prioritasTinggi">Tinggi</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" id="prioritasSangatMendesak" name="prioritas" value="sangat mendesak">
                                        <label class="form-check-label" for="prioritasSangatMendesak">Sangat Mendesak</label>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                        <div class="col-md-6">
                            <label for="foto" class="form-label">Lampiran Foto (Opsional)</label>
                            <div class="border border-2 border-dashed rounded-4 p-4 p-md-5 text-center bg-light">
                                <i class="bi bi-cloud-arrow-up fs-1 text-primary" aria-hidden="true"></i>
                                <p class="small text-secondary mt-2 mb-3">Pilih foto pendukung laporan (jika ada)</p>
                                <input type="file" name="foto" id="foto" accept="image/*" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 pb-4">
                <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary px-4">
                    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali
                </a>
                <button type="submit" class="btn btn-primary px-4">
                    Kirim Laporan<i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
                </button>
            </div>
        </form>
    </div>
    <script>
        const selectInput = document.querySelectorAll('.selectDenganLainnya');
        const inputLainnya = document.querySelectorAll('.lainnya');
        const wadahLainnya = document.querySelectorAll('.lainnyaContainer');

        function ToggleLainnya(index) {
            const select = selectInput[index];
            const wadah = wadahLainnya[index];
            const input = inputLainnya[index];

            if (!select || !wadah) return;

            const isLainnya = select.value === 'lainnya';

            wadah.style.display = isLainnya ? 'block' : 'none';

            if (input) {
                input.required = isLainnya;
                if (!isLainnya) {
                    input.value = '';
                } else {
                    input.focus();
                }
            }
        }

        selectInput.forEach((select, index) => {
            ToggleLainnya(index);
            select.addEventListener('change', () => ToggleLainnya(index));
        });
    </script>
<?= $this->endSection() ?>
