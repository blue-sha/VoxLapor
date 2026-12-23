<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    body {
        position: relative;
        isolation: isolate;
        background-image:
            linear-gradient(rgba(50, 49, 49, 0.84)),
            url("<?= base_url('assets/bg-gedung.jpg') ?>");
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 105vh;
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
        background-attachment: fixed, fixed;
    }

    /* Wadah Utama Dark Glassmorphism */
    .glass-form-card {
        background: rgba(255, 255, 255, 0.0.1);
        backdrop-filter: blur(3px);
        -webkit-backdrop-filter: blur(4px);
        border: 3px solid rgba(255, 255, 255, 0.29);
        border-radius: 1.5rem;
        padding: 2rem;
        box-shadow: 0 12px 32px rgba(255, 128, 0, 0.1);
    }

    /* Lencana Nomor Bulat Oranye */
    .step-badge {
        width: 36px;
        height: 36px;
        background-color: #f59e0b;
        color: #ffffff;
        font-weight: 700;
        font-size: 1.1rem;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .step-title {
        color: #fbbf24;
        font-weight: 700;
        font-size: 1.35rem;
    }

    /* Input Group Kapsul Transparan */
    .glass-input-group {
        background: rgba(0, 0, 0, 0.25);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 50rem;
        /* Bentuk kapsul (pill) */
        padding: 0.2rem 1rem;
        display: flex;
        align-items: center;
        transition: all 0.2s ease;
    }

    .glass-input-group:focus-within {
        border-color: #fbbf24;
        background: rgba(0, 0, 0, 0.4);
        box-shadow: 0 0 0 0.2rem rgba(251, 191, 36, 0.2);
    }

    .glass-input-group i {
        color: rgba(255, 255, 255, 0.75);
        font-size: 1.1rem;
        margin-right: 0.6rem;
    }

    /* Menghilangkan background bawaan Bootstrap pada input & select */
    .glass-input-group .form-control,
    .glass-input-group .form-select {
        background-color: transparent !important;
        border: none !important;
        color: #ffffff !important;
        box-shadow: none !important;
        padding-left: 0;
    }

    .glass-input-group .form-control::placeholder {
        color: rgba(255, 255, 255, 0.65);
    }

    /* Warna opsi dropdown agar tetap terbaca saat dibuka */
    .glass-input-group .form-select option {
        background-color: #1f2937;
        color: #ffffff;
    }

    /* Mengubah ikon panah dropdown & kalender menjadi putih */
    .glass-input-group .form-select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://w3.org' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
    }

    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
        opacity: 0.8;
        cursor: pointer;
    }

    /* Menghilangkan kotak biru muda bawaan Chrome/Edge saat autofill */
    .glass-input-group .form-control:-webkit-autofill,
    .glass-input-group .form-control:-webkit-autofill:hover,
    .glass-input-group .form-control:-webkit-autofill:focus,
    .glass-input-group .form-control:-webkit-autofill:active {
        -webkit-text-fill-color: #ffffff !important;
        -webkit-box-shadow: 0 0 0 1000px transparent inset !important;
        box-shadow: 0 0 0 1000px transparent inset !important;
        transition: background-color 9999s ease-in-out 0s;
    }

    /* Menjaga input readonly atau disabled tetap transparan (tidak abu-abu/putih) */
    .glass-input-group .form-control[readonly],
    .glass-input-group .form-control:disabled {
        background-color: transparent !important;
        color: #ffffff !important;
        opacity: 0.9;
    }

    .glass-textarea-group {
        background: rgba(0, 0, 0, 0.25);
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 1.25rem;
        /* Sudut melengkung lembut untuk kotak besar */
        padding: 0.75rem 1rem;
        display: flex;
        align-items: flex-start;
        transition: all 0.2s ease;
    }

    .glass-textarea-group:focus-within {
        border-color: #fbbf24;
        background: rgba(0, 0, 0, 0.4);
        box-shadow: 0 0 0 0.2rem rgba(251, 191, 36, 0.2);
    }

    .glass-textarea-group i {
        color: rgba(255, 255, 255, 0.75);
        font-size: 1.1rem;
        margin-right: 0.65rem;
        margin-top: 0.2rem;
    }

    .glass-textarea-group .form-control {
        background-color: transparent !important;
        border: none !important;
        color: #ffffff !important;
        box-shadow: none !important;
        padding: 0;
        resize: vertical;
    }

    .glass-textarea-group .form-control::placeholder {
        color: rgba(255, 255, 255, 0.65);
    }

    /* Styling Radio Button Tingkat Prioritas */
    .glass-radio .form-check-input {
        background-color: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.45);
        cursor: pointer;
    }

    .glass-radio .form-check-input:checked {
        background-color: #f59e0b;
        border-color: #f59e0b;
        box-shadow: 0 0 8px rgba(245, 158, 11, 0.6);
    }

    .glass-radio .form-check-label {
        color: #ffffff;
        cursor: pointer;
    }

    /* Kotak Upload Foto (Dashed Glass Dropzone) */
    .glass-upload-box {
        background: rgba(0, 0, 0, 0.25);
        border: 2px dashed rgba(255, 255, 255, 0.35);
        border-radius: 1.25rem;
        transition: all 0.2s ease;
    }

    .glass-upload-box:hover {
        border-color: #fbbf24;
        background: rgba(0, 0, 0, 0.35);
    }

    /* Input File Transparan */
    .glass-file-input {
        background: rgba(255, 255, 255, 0.1) !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
        border-radius: 50rem;
    }

    .glass-file-input::file-selector-button {
        background-color: #f59e0b;
        color: #ffffff;
        border: none;
        padding: 0.45rem 1.1rem;
        margin-right: 0.85rem;
        border-radius: 50rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .glass-file-input::file-selector-button:hover {
        background-color: #d97706;
    }

    .glass-signature-wrapper {
        background: rgba(255, 255, 255, 0.1);
        /* Tetap terang agar goresan tinta hitam jelas & hasil export PNG bersih */
        border: 2px dashed rgba(255, 255, 255, 0.45);
        border-radius: 1.25rem;
        padding: 0.5rem;
        overflow: hidden;
    }

    .glass-signature-wrapper canvas {
        width: 100%;
        height: auto;
        display: block;
        cursor: crosshair;
        border-radius: 0.85rem;
    }

    /* Tombol Hapus Tanda Tangan Gaya Kaca */
    .btn-glass-clear {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        border-radius: 50rem;
        padding: 0.4rem 1.1rem;
        transition: all 0.2s ease;
    }

    .btn-glass-clear:hover {
        background: rgba(239, 68, 68, 0.85);
        border-color: rgba(239, 68, 68, 0.9);
        color: #ffffff;
    }

    .glass-icon-box {
        width: 100px;
        height: 100px;
        min-width: 72px;
        background: rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1.5px solid rgba(255, 255, 255, 0.35);
        border-radius: 1.15rem;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    }

    .glass-icon-box i {
        font-size: 4.50rem;
        color: #ffffff;
        transform: rotate(-15deg);
        /* Sedikit miring dinamis seperti ikon megafon di gambar */
    }

    /* Supaya dropdown yang terbuka tidak terpotong oleh kartu kaca di bawahnya */
    .glass-form-card {
        position: relative;
        z-index: 1;
    }

    .glass-form-card:focus-within {
        z-index: 20;
    }

    /* Menu Dropdown Kaca Buram */
    .glass-dropdown-menu {
        background: rgba(22, 24, 30, 0.82) !important;
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        border-radius: 1.25rem !important;
        padding: 0.5rem !important;
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.55);
        max-height: 250px;
        overflow-y: auto;
        width: 100%;
        z-index: 1050;
    }

    /* Scrollbar tipis agar rapi */
    .glass-dropdown-menu::-webkit-scrollbar {
        width: 6px;
    }

    .glass-dropdown-menu::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.25);
        border-radius: 10px;
    }

    /* Item Pilihan di Dalam Dropdown */
    .glass-dropdown-menu .dropdown-item {
        color: #f3f4f6;
        border-radius: 0.85rem;
        padding: 0.55rem 1rem;
        font-size: 0.95rem;
        margin-bottom: 2px;
        transition: all 0.15s ease;
    }

    .glass-dropdown-menu .dropdown-item.active {
        background-color: #FC9406 !important;
        color: #ffffff !important;
        font-weight: 600;
    }


    .glass-dropdown-menu .dropdown-item:hover,
    .glass-dropdown-menu .dropdown-item:focus {
        background: rgba(252, 148, 6, 0.22);
        color: #fbbf24;
    }

    .glass-dropdown-menu .dropdown-item.active {
        background: #FC9406;
        color: #ffffff;
        font-weight: 600;
    }

    /* 1. Tombol Utama (Aksen Oranye Glowing) */
    .btn-glass-primary {
        background: linear-gradient(135deg, #FC9406 0%, #f59e0b 100%);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        font-weight: 600;
        border-radius: 50rem;
        padding: 0.7rem 2rem;
        box-shadow: 0 6px 20px rgba(252, 148, 6, 0.35);
        transition: all 0.25s ease;
    }

    .btn-glass-primary:hover,
    .btn-glass-primary:focus {
        background: linear-gradient(135deg, #e08200 0%, #d97706 100%);
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(252, 148, 6, 0.55);
    }

    .btn-glass-primary:active {
        transform: translateY(0);
    }

    /* 2. Tombol Sekunder (Kaca Transparan / Kembali) */
    .btn-glass-secondary {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #ffffff;
        font-weight: 500;
        border-radius: 50rem;
        padding: 0.7rem 1.75rem;
        transition: all 0.25s ease;
    }

    .btn-glass-secondary:hover,
    .btn-glass-secondary:focus {
        background: rgba(255, 255, 255, 0.22);
        border-color: rgba(255, 255, 255, 0.6);
        color: #ffffff;
        transform: translateY(-2px);
    }

    /* 3. Tombol Reset / Bahaya (Kaca Merah Lembut) */
    .btn-glass-danger {
        background: rgba(239, 68, 68, 0.15);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(239, 68, 68, 0.4);
        color: #fca5a5;
        font-weight: 500;
        border-radius: 50rem;
        padding: 0.7rem 1.75rem;
        transition: all 0.25s ease;
    }

    .btn-glass-danger:hover {
        background: rgba(239, 68, 68, 0.85);
        border-color: #ef4444;
        color: #ffffff;
        transform: translateY(-2px);
    }

    .header {
        padding-top: 10rem !important;
    }
</style>

<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if (session()->getFlashdata('pesan')): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <?= esc(session()->getFlashdata('pesan')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif ?>

<header class="container header pb-2">
    <div class="d-flex align-items-center gap-3 gap-md-4 text-white">
        <!-- Kotak Ikon Megafon Kaca -->
        <div class="glass-icon-box">
            <i class="bi bi-megaphone" aria-hidden="true"></i>
        </div>

        <!-- Judul & Deskripsi Rata Kiri -->
        <div>
            <h1 class="fw-bold mb-1 display-5">Laporan <span style="color: #FC9406;">Aduan</span></h1>
            <p class="fw-semibold mb-0 opacity-90" style="max-width: 650px;">
                Sampaikan kritik, saran, dan keluhan Anda untuk membantu kami meningkatkan kualitas layanan kampus.
            </p>
        </div>
    </div>
</header>

<form id="formLapor" action="<?= base_url('user/lapor/simpan') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <!-- head / title tiap card -->
    <section class="container py-5">
        <div class="glass-form-card">
            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="step-badge">1</span>
                <h2 class="step-title mb-0">Identitas Pelapor</h2>
            </div>


            <!-- identitas pelapor -->
            <div class="row g-3 g-md-4">
                <!-- nama pelapor -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-white">Nama Pelapor</label>
                    <div class="glass-input-group">
                        <i class="bi bi-person fill"></i>
                        <input type="text" class="form-control" name="namaPelapor" id="namaPelapor" required placeholder="Masukkan nama Anda">
                    </div>
                </div>

                <div class="col-6">
                    <label for="unitProgram" class="form-label fw-semibold text-white">Unit Program Studi</label>
                    <div class="glass-input-group">
                        <i class="bi bi-mortarboard"></i>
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
                            <option value="Bahasa Inggris">Bahasa Inggrisx </option>
                            <option value="Kebersihan Ruangan">Kebersihan Ruangan</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                        <div class="lainnyaContainer" hidden>
                            <input type="text" name="UnitProgramLainnya" id="UnitProgramLainnya" class="lainnya form-control" aria-label="Jenis keluhan lainnya" placeholder="Masukkan jenis keluhan lainnya">
                            <button type="button" class="btn btn-link btn-sm px-0 text-decoration-none" data-choose-from-list>Pilih dari daftar</button>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="noIdentitas" class="form-label fw-semibold text-white">NIP/NIDN</label>
                    <div class="glass-input-group">
                        <i class="bi bi-person-vcard"></i>
                        <input type="number" class="form-control" name="noIdentitas" id="noIdentitas" required placeholder="Masukkan NIP/NIDN">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="jabatan" class="form-label fw-semibold text-white">Jabatan Pelapor</label>
                    <div class="glass-input-group">
                        <i class="bi bi-briefcase"></i>
                        <select name="jabatan" id="jabatan" class="selectDenganLainnya form-select">
                            <option value="" selected disabled>Jabatan</option>
                            <option value="dosen">Dosen</option>
                            <option value="tenagaKependidikan">Tenaga Kependidikan</option>
                            <option value="mahasiswa">Mahasiswa</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="lainnyaContainer" hidden>
                        <input type="text" class="lainnya form-control" name="jabatanLainnya" aria-label="Jabatan pelapor lainnya" placeholder="Masukkan jabatan lainnya">
                        <button type="button" class="btn btn-link btn-sm px-0 text-decoration-none" data-choose-from-list>Pilih dari daftar</button>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="telEmail" class="form-label fw-semibold text-white">No. HP/Email</label>
                    <div class="glass-input-group">
                        <i class="bi bi-envelope-fill"></i>
                        <input type="text" class="form-control" name="telEmail" id="telEmail" required placeholder="Masukkan nomor HP atau email">
                    </div>
                </div>
            </div>
    </section>

    <!-- informasi -->
    <section class="container py-5">
        <div class="glass-form-card">

            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="step-badge">2</span>
                <h2 class="step-title mb-0">Informasi Lokasi</h2>
            </div>

            <div class="row g-4">
                <!-- Kolom Kiri -->
                <div class="col-md-6">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="gedung" class="form-label fw-semibold text-white">Gedung</label>
                            <div class="glass-input-group">
                                <i class="bi bi-building"></i>
                                <input type="text" name="gedung" id="gedung" required class="form-control" placeholder="Masukkan nama gedung">
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <label for="lantai" class="form-label fw-semibold text-white">Lantai</label>
                            <div class="glass-input-group">
                                <i class="bi bi-layers"></i>
                                <input type="text" name="lantai" id="lantai" required class="form-control" placeholder="Masukkan lantai">
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="ruanganLab" class="form-label fw-semibold text-white">Ruangan/Laboratorium</label>
                            <div class="glass-input-group">
                                <i class="bi bi-door-open"></i>
                                <input type="text" name="ruanganLab" id="ruanganLab" required class="form-control" placeholder="Masukkan nama ruangan">
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="objekFasil" class="form-label fw-semibold text-white">Jenis Keluhan</label>
                            <div class="glass-input-group">
                                <i class="bi bi-tools"></i>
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
                            </div>

                            <!-- Input Lainnya (Tetap mempertahankan ID & atribut JS bawaan) -->
                            <div class="lainnyaContainer mt-2" hidden>
                                <div class="glass-input-group">
                                    <i class="bi bi-pencil-square"></i>
                                    <input type="text" name="objekFasilLainnya" id="objekFasilLainnya" class="lainnya form-control" aria-label="Jenis keluhan lainnya" placeholder="Masukkan jenis keluhan lainnya">
                                </div>
                                <button type="button" class="btn btn-link btn-sm px-2 text-warning text-decoration-none mt-1" data-choose-from-list>
                                    <i class="bi bi-arrow-left-short"></i>Pilih dari daftar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div class="col-md-6 d-flex flex-column justify-content-between">
                    <div class="mb-3">
                        <label for="keluhan" class="form-label fw-semibold text-white">Uraian Keluhan</label>
                        <div class="glass-textarea-group">
                            <i class="bi bi-chat-left-text"></i>
                            <textarea class="form-control" id="keluhan" name="keluhan" rows="4" maxlength="2000" placeholder="Jelaskan kondisi atau permasalahan yang ditemukan..." required></textarea>
                        </div>
                    </div>

                    <div>
                        <label for="tanggaldi" class="form-label fw-semibold text-white">Tanggal Ditemukan</label>
                        <div class="glass-input-group">
                            <i class="bi bi-calendar-event"></i>
                            <input type="date" name="tanggaldi" id="tanggaldi" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- dampak -->
    <section class="container py-5" aria-labelledby="dampak-title">
        <div class="glass-form-card">

            <!-- Header dengan Lencana Nomor 3 -->
            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="step-badge">3</span>
                <h2 id="dampak-title" class="step-title mb-0">Dampak yang Ditimbulkan &amp; Dokumentasi</h2>
            </div>

            <div class="row g-4">
                <!-- Kolom Kiri: Dampak & Prioritas -->
                <div class="col-md-6">
                    <label for="dampak" class="form-label fw-semibold text-white">Dampak Yang Ditimbulkan</label>
                    <div class="glass-input-group">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <select name="dampak" id="dampak" class="selectDenganLainnya form-select">
                            <option value="Mengganggu Kegiatan Perkuliahan">Mengganggu Kegiatan Perkuliahan</option>
                            <option value="Mengganggu Kegiatan Praktikum">Mengganggu Kegiatan Praktikum</option>
                            <option value="Mengganggu Pelayanan Administrasi">Mengganggu Pelayanan Administrasi</option>
                            <option value="Mengganggu Kenyamanan Pengguna Ruangan">Mengganggu Kenyamanan Pengguna Ruangan</option>
                            <option value="Berpotensi Menimbulkan Kecelakaan/Cedera">Berpotensi Menimbulkan Kecelakaan/Cedera</option>
                            <option value="Berpotensi Merusak Peralatan Lainnya">Berpotensi Merusak Peralatan Lainnya</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>

                    <!-- Input Dampak Lainnya -->
                    <div class="lainnyaContainer mt-2" hidden>
                        <div class="glass-input-group">
                            <i class="bi bi-pencil-square"></i>
                            <input type="text" class="lainnya form-control" name="DampaknyaLainnya" aria-label="Dampak lainnya" placeholder="Masukkan dampak lainnya">
                        </div>
                        <button type="button" class="btn btn-link btn-sm px-2 text-warning text-decoration-none mt-1" data-choose-from-list>
                            <i class="bi bi-arrow-left-short"></i>Pilih dari daftar
                        </button>
                    </div>

                    <!-- Tingkat Prioritas -->
                    <fieldset class="mt-4">
                        <legend class="fs-6 fw-semibold text-white mb-3">Tingkat Prioritas</legend>
                        <div class="d-flex flex-wrap gap-3 glass-radio">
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

                <!-- Kolom Kanan: Lampiran Foto -->
                <div class="col-md-6">
                    <label for="foto" class="form-label fw-semibold text-white">Lampiran Foto (Opsional)</label>
                    <div class="glass-upload-box p-4 p-md-5 text-center">
                        <i class="bi bi-cloud-arrow-up fs-1 text-warning" aria-hidden="true"></i>
                        <p class="small text-white-50 mt-2 mb-3">Pilih foto pendukung laporan (jika ada)</p>
                        <input type="file" name="foto" id="foto" accept="image/*" class="form-control glass-file-input">
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- tanda tangan -->
    <section class="container py-4">
        <div class="row mb-4">
            <div class="col-12  ">
                <div class="glass-form-card" aria-labelledby="signature-title">

                    <!-- Header dengan Lencana Nomor 4 -->
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <span class="step-badge">4</span>
                        <h2 id="signature-title" class="step-title mb-0">Tanda Tangan Pelapor</h2>
                    </div>

                    <!-- Area Kanvas Tanda Tangan -->
                    <div class="glass-signature-wrapper mb-3">
                        <canvas id="ttd" class="signature-canvas" width="600" height="220" aria-label="Area tanda tangan"></canvas>
                    </div>

                    <input type="hidden" name="ttdData" id="ttdData">

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-white-50">
                            <i class="bi bi-info-circle me-1"></i>Goreskan tanda tangan di kotak putih
                        </span>
                        <button type="button" id="clearSignature" class="btn btn-sm btn-glass-clear">
                            <i class="bi bi-eraser me-1" aria-hidden="true"></i>Hapus tanda tangan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container pb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <!-- Tombol Kembali (Kiri) -->
            <a href="<?= site_url('/') ?>" class="btn btn-glass-secondary">
                <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Kembali
            </a>

            <!-- Grup Tombol Reset & Kirim (Kanan) -->
            <div class="d-flex flex-wrap gap-2 gap-md-3 ms-auto">
                <button type="reset" class="btn btn-glass-danger">
                    <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>Reset Form
                </button>
                <button type="submit" class="btn btn-glass-primary">
                    <i class="bi bi-send-fill me-2" aria-hidden="true"></i>Kirim Laporan
                </button>
            </div>
        </div>
    </div>
    </section>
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

        ctx.strokeStyle = "white";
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

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.glass-input-group .form-select').forEach(function(selectEl) {
                if (selectEl.dataset.glassInit) return;
                selectEl.dataset.glassInit = 'true';

                // Sembunyikan select asli
                selectEl.classList.add('d-none');

                const wrapper = document.createElement('div');
                wrapper.className = 'position-relative w-100';

                const toggleBtn = document.createElement('button');
                toggleBtn.type = 'button';
                toggleBtn.className = 'btn w-100 text-start text-white border-0 p-0 d-flex justify-content-between align-items-center shadow-none';
                toggleBtn.style.cursor = 'pointer';

                const labelSpan = document.createElement('span');
                labelSpan.className = 'text-truncate';

                const arrowIcon = document.createElement('i');
                arrowIcon.className = 'bi bi-chevron-down ms-2 me-0 small text-white-50';
                arrowIcon.style.transition = 'transform 0.2s ease';

                toggleBtn.append(labelSpan, arrowIcon);

                const menu = document.createElement('ul');
                menu.className = 'list-unstyled glass-dropdown-menu position-absolute start-0 mt-2 d-none';
                menu.style.top = '100%';

                function renderOptions() {
                    menu.innerHTML = '';
                    const selectedOpt = selectEl.options[selectEl.selectedIndex];
                    labelSpan.textContent = selectedOpt ? selectedOpt.text : 'Pilih opsi';
                    labelSpan.classList.toggle('text-white-50', Boolean(selectedOpt && selectedOpt.disabled));

                    Array.from(selectEl.options).forEach(function(opt) {
                        if (opt.disabled) return;
                        const li = document.createElement('li');
                        const item = document.createElement('button');
                        item.type = 'button';
                        item.className = 'dropdown-item w-100 text-start border-0 bg-transparent' + (opt.selected ? ' active' : '');
                        item.textContent = opt.text;

                        item.addEventListener('click', function(e) {
                            e.stopPropagation();
                            selectEl.value = opt.value;
                            labelSpan.textContent = opt.text;
                            labelSpan.classList.remove('text-white-50');

                            menu.querySelectorAll('.dropdown-item').forEach(el => el.classList.remove('active'));
                            item.classList.add('active');

                            // Tutup menu setelah dipilih
                            menu.classList.add('d-none');
                            arrowIcon.style.transform = 'rotate(0deg)';

                            // Picu event 'change' untuk fitur "Lainnya" & dropdown berantai
                            selectEl.dispatchEvent(new Event('change', {
                                bubbles: true
                            }));
                        });

                        li.appendChild(item);
                        menu.appendChild(li);
                    });
                }

                renderOptions();

                // Buka / tutup menu langsung saat tombol dipencet
                toggleBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const isHidden = menu.classList.contains('d-none');

                    // Tutup dropdown lain yang sedang terbuka
                    document.querySelectorAll('.glass-dropdown-menu').forEach(m => m.classList.add('d-none'));

                    if (isHidden) {
                        menu.classList.remove('d-none');
                        arrowIcon.style.transform = 'rotate(180deg)';
                    } else {
                        arrowIcon.style.transform = 'rotate(0deg)';
                    }
                });

                // Tutup menu kalau klik di luar area dropdown
                document.addEventListener('click', function(e) {
                    if (!wrapper.contains(e.target)) {
                        menu.classList.add('d-none');
                        arrowIcon.style.transform = 'rotate(0deg)';
                    }
                });

                // Pantau otomatis kalau isi <option> berubah dinamis
                const observer = new MutationObserver(renderOptions);
                observer.observe(selectEl, {
                    childList: true,
                    subtree: true
                });

                // Sinkronkan kalau tombol "Pilih dari daftar" diklik
                selectEl.addEventListener('change', function() {
                    const currentOpt = selectEl.options[selectEl.selectedIndex];
                    if (currentOpt) {
                        labelSpan.textContent = currentOpt.text;
                        labelSpan.classList.toggle('text-white-50', currentOpt.disabled);
                        menu.querySelectorAll('.dropdown-item').forEach(el => {
                            el.classList.toggle('active', el.textContent === currentOpt.text);
                        });
                    }
                });

                wrapper.append(toggleBtn, menu);
                selectEl.parentNode.appendChild(wrapper);
            });
        });
    </script>
    <?= $this->endSection() ?>