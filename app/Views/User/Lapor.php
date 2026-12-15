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

    .signature-canvas {
        display: block;
        width: 100%;
        height: 220px;
        background-color: #fff;
        touch-action: none;
    }

    
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="sambutan-hero d-flex align-items-center" id="content-1">
    <div class="container text-light">
        <div class="row flex-column align-items-center justify-content-center text-center">
            <header class="text-center mb-2 fs-5">
                <div class="col mt-2 mb-5">
                    <img src="<?= base_url('/assets/Polban.png') ?>" id="Polban" alt="Logo Politeknik Negeri Bandung">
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

    <form id="formLapor" action="<?= base_url('user/lapor/simpan') ?>" method="post" enctype="multipart/form-data">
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
                    <div class="col-6">
                                <label for="unitProgram" class="form-label">Unit Program Studi</label>
                                <select name="unitProgram" id="unitProgram" class="selectDenganLainnya form-select">
                                    <option value="Teknik Sipil">Teknik Sipil</option>
                                    <option value="Teknik Mesin">Teknik Mesin</option>
                                    <option value="Teknik Refrigerasi dan Tata Udara">Teknik Refrigerasi dan Tata Udara</option>
                                    <option value="Teknik Konversi Energi">Teknik Konversi Energi</option>
                                    <option value="Teknik Elektro">Teknik elektro</option>
                                    <option value="Teknik Kimia">Teknik Kimia</option>
                                    <option value="Lampu Penerangan">Teknik Komputer dan Informatika</option>
                                    <option value="akuntansi">Akuntansi</option>
                                    <option value="Administrasi Niaga">Administrasi Niaga</option>
                                    <option value="Bahasa Inggris">Bahasa Inggrisx  </option>
                                    <option value="Kebersihan Ruangan">Kebersihan Ruangan</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                                <div class="lainnyaContainer" hidden>
                                    <input type="text" name="UnitProgramLainnya" id="UnitProgramLainnya" class="lainnya form-control" aria-label="Jenis keluhan lainnya" placeholder="Masukkan jenis keluhan lainnya">
                                    <button type="button" class="btn btn-link btn-sm px-0 text-decoration-none" data-choose-from-list>Pilih dari daftar</button>
                                </div>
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
                        <div class="lainnyaContainer" hidden>
                            <input type="text" class="lainnya form-control" name="jabatanLainnya" aria-label="Jabatan pelapor lainnya" placeholder="Masukkan jabatan lainnya">
                            <button type="button" class="btn btn-link btn-sm px-0 text-decoration-none" data-choose-from-list>Pilih dari daftar</button>
                        </div>
                    </fieldset>
                    <div class="col-md-6">
                        <label for="telEmail" class="form-label">No. HP/Email</label>
                        <input type="text" class="form-control" name="telEmail" id="telEmail" required placeholder="Masukkan nomor HP atau email">
                    </div>
                    <div class="col-md-6">
                        <label for="tanggalLaporan" class="form-label">Tanggal Laporan</label>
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
                                    <option value="Ac">AC</option>
                                    <option value="Komputer">Komputer</option>
                                    <option value="Proyektor">Proyektor</option>
                                    <option value="Jaringan Internet">Jaringan Internet</option>
                                    <option value="Meja / Kursi">Meja/Kursi</option>
                                    <option value="Listrik">Listrik</option>
                                    <option value="Lampu Penerangan">Lampu Penerangan</option>
                                    <option value="Pintu/Jendela">Pintu/Jendela</option>
                                    <option value="Lantai/Keramik">Lantai/Keramik</option>
                                    <option value="Toilet">Toilet</option>
                                    <option value="Kebersihan Ruangan">Kebersihan Ruangan</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                                <div class="lainnyaContainer" hidden>
                                    <input type="text" name="objekFasilLainnya" id="objekFasilLainnya" class="lainnya form-control" aria-label="Jenis keluhan lainnya" placeholder="Masukkan jenis keluhan lainnya">
                                    <button type="button" class="btn btn-link btn-sm px-0 text-decoration-none" data-choose-from-list>Pilih dari daftar</button>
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
                        <div class="lainnyaContainer" hidden>
                            <input type="text" class="lainnya form-control" name="DampaknyaLainnya" aria-label="Dampak lainnya" placeholder="Masukkan dampak lainnya">
                            <button type="button" class="btn btn-link btn-sm px-0 text-decoration-none" data-choose-from-list>Pilih dari daftar</button>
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



        <div class="row mb-4">
            <div class="col-12 col-md-6">
                <section class="card lapor-section shadow-sm" aria-labelledby="signature-title">
                    <div class="lapor-section-heading text-white px-3 py-3">
                        <h2 id="signature-title" class="h6 fw-bold mb-0">
                            <i class="bi bi-pen-fill me-2" aria-hidden="true"></i>Tanda Tangan Pelapor
                        </h2>
                    </div>
                    <div class="card-body p-3 p-md-4">
                        <canvas id="ttd" class="signature-canvas border rounded" width="600" height="220" aria-label="Area tanda tangan"></canvas>
                        <input type="hidden" name="ttdData" id="ttdData">
                        <button type="button" id="clearSignature" class="btn btn-outline-secondary btn-sm mt-2">
                            <i class="bi bi-eraser me-1" aria-hidden="true"></i>Hapus tanda tangan
                        </button>
                    </div>
                </section>
            </div>
        </div>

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
</div>
<script>
    document.querySelectorAll('.selectDenganLainnya').forEach(function(select) {
        const container = select.parentElement.querySelector('.lainnyaContainer');
        const input = container ? container.querySelector('.lainnya') : null;

        if (!container || !input) return;

        function toggleInputLainnya() {
            const isLainnya = select.value === 'lainnya';
            select.hidden = isLainnya;
            container.hidden = !isLainnya;
            input.required = isLainnya;

            if (!isLainnya) {
                input.value = '';
            }
        }

        toggleInputLainnya();
        select.addEventListener('change', toggleInputLainnya);

        const chooseFromListButton = container.querySelector('[data-choose-from-list]');
        chooseFromListButton.addEventListener('click', function() {
            input.value = '';
            select.value = '';
            toggleInputLainnya();
            select.focus();
        });
    });
    const canvas = document.getElementById("ttd");
    const ctx = canvas.getContext("2d");
    const formLapor = document.getElementById("formLapor");
    const ttdDataInput = document.getElementById("ttdData");
    const clearSignatureButton = document.getElementById("clearSignature");
    let lagiGambar = false;

    ctx.strokeStyle = "black";
    ctx.lineWidth = 3;
    ctx.lineCap = "round";
    ctx.lineJoin = "round";

    function posisiCanvas(event) {
        const bounds = canvas.getBoundingClientRect();
        return {
            x: (event.clientX - bounds.left) * (canvas.width / bounds.width),
            y: (event.clientY - bounds.top) * (canvas.height / bounds.height)
        };
    }

    canvas.addEventListener("pointerdown", function(event) {
        lagiGambar = true;
        canvas.setPointerCapture(event.pointerId);
        const posisi = posisiCanvas(event);
        ctx.beginPath();
        ctx.moveTo(posisi.x, posisi.y);
    });

    canvas.addEventListener("pointermove", function(event) {
        if (!lagiGambar) return;
        const posisi = posisiCanvas(event);
        ctx.lineTo(posisi.x, posisi.y);
        ctx.stroke();
    });

    canvas.addEventListener("pointerup", function() {
        lagiGambar = false;
    });

    canvas.addEventListener("pointercancel", function() {
        lagiGambar = false;
    });

    clearSignatureButton.addEventListener("click", function() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ttdDataInput.value = "";
    });

    formLapor.addEventListener("submit", function() {
        ttdDataInput.value = canvas.toDataURL("image/png");
    });
</script>
<?= $this->endSection() ?>