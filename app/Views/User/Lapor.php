<?php
$laporan  = $laporan ?? null;
$isEdit   = $laporan !== null;
$sisaFoto = max(0, 5 - count($laporanFoto ?? []));

// input lama (setelah validasi gagal) diutamakan, lalu data database
$isi = static fn(string $field, ?string $kolom = null): string => (string) old($field, $laporan[$kolom ?? $field] ?? '', false);
$isi = static fn(string $field, ?string $kolom = null): string => (string) old($field, $laporan[$kolom ?? $field] ?? '', false);

$unit = explode('|', (string) ($laporan['unit_program'] ?? ''), 2);
$prodiLama   = (string) old('unitProgram', trim($unit[1] ?? $unit[0]), false);
$jurusanLama = (string) old('jurusanUnit', isset($unit[1]) ? trim($unit[0]) : '', false);
$gedungAwal  = $isi('gedung', 'gedung');
$lantaiAwal  = $isi('lantai', 'lantai');
$ruanganAwal = $isi('ruanganLab', 'ruangan');
$lokasiList  = $lokasiOptions ?? [];


$renderMasterSelect = static function (string $name, string $id, string $placeholder, array $rows, string $otherInputName, string $otherPlaceholder, string $selected = '', string $otherValue = ''): void {
    $labels = array_map(static fn($r) => trim((string) ($r['label'] ?? '')), $rows);
    // nilai yang tidak ada di daftar dianggap isian "Lainnya"
    if ($selected !== '' && $selected !== 'lainnya' && ! in_array($selected, $labels, true)) {
        $otherValue = $selected;
        $selected   = 'lainnya';
    }
    $hasLainnya = false;
    foreach ($rows as $r) {
        if (strcasecmp(trim((string) ($r['label'] ?? '')), 'Lainnya') === 0) {
            $hasLainnya = true;
            break;
        }
    }
?>
    <select name="<?= esc($name) ?>" id="<?= esc($id) ?>" class="selectDenganLainnya form-select">
        <option value="" <?= $selected === '' ? 'selected' : '' ?> disabled><?= esc($placeholder) ?></option>
        <?php foreach ($rows as $row): ?>
            <?php
            $label = trim((string) ($row['label'] ?? ''));
            if ($label === '') {
                continue;
            }
            $isLainnya = strcasecmp($label, 'Lainnya') === 0;
            $val = $isLainnya ? 'lainnya' : $label;
            ?>
            <option value="<?= esc($val) ?>" <?= $selected === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
        <?php endforeach; ?>
        <?php if (! $hasLainnya): ?>
            <option value="lainnya" <?= $selected === 'lainnya' ? 'selected' : '' ?>>Lainnya</option>
        <?php endif; ?>
    </select>
    <div class="lainnyaContainer" hidden>
        <input type="text" class="lainnya form-control" name="<?= esc($otherInputName) ?>" value="<?= esc($otherValue) ?>" aria-label="<?= esc($otherPlaceholder) ?>" placeholder="<?= esc($otherPlaceholder) ?>">
        <button type="button" class="btn btn-link btn-sm px-0 text-decoration-none" data-choose-from-list>Pilih dari daftar</button>
    </div>
<?php
};
?>

<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    .lapor-page {
        max-width: 1080px;
    }

    .lapor-section {
        border: 0;
        border-radius: 1rem;
        overflow: visible;
    }

    .lapor-section-heading {
        background: #1304e3;
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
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

    /* ===== Kamera ===== */
    .kamera-dialog {
        border: 0;
        border-radius: 1rem;
        padding: 1rem;
        width: min(92vw, 560px);
    }

    .kamera-dialog::backdrop {
        background: rgba(0, 0, 0, .6);
    }

    .kamera-dialog video {
        display: block;
        width: 100%;
        max-height: 60vh;
        background: #000;
        border-radius: .75rem;
        object-fit: contain;
    }

    .foto-thumb {
        width: 110px;
        height: 90px;
        object-fit: cover;
    }

    /* ===== Dropdown Bertingkat Unit Program Studi ===== */
    .prodi-select {
        position: relative;
        width: 100%;
        color: #2b3270;
    }

    .prodi-trigger {
        width: 100%;
        text-align: left;
        padding: .375rem .75rem;
        background: #fff;
        color: #212529;
        border: 1px solid #dee2e6;
        border-radius: .375rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }

    .prodi-trigger:focus-visible,
    .prodi-select.open .prodi-trigger {
        border-color: #1304e3;
        box-shadow: 0 0 0 .2rem rgba(19, 4, 227, .15);
        outline: none;
    }

    .prodi-menu,
    .prodi-sub {
        list-style: none;
        margin: 0;
        padding: 6px 0;
        background: #f4f4f4;
        border: 1px solid #ddd;
        border-radius: .375rem;
    }

    .prodi-menu,
    .prodi-sub {
        display: none;
        position: absolute;
        z-index: 1050;
    }

    .prodi-menu {
        top: calc(100% + 4px);
        left: 0;
        width: 100%;
        max-height: 300px;
        overflow-y: auto;
    }

    .prodi-sub {
        left: 100%;
        top: -1px;
        width: 320px;
        max-width: 90vw;
    }

    .prodi-select.open>.prodi-menu,
    .prodi-item.active>.prodi-sub {
        display: block;
    }

    .prodi-item {
        position: relative;
    }

    .prodi-item>button,
    .prodi-sub button {
        font: inherit;
        color: inherit;
        background: none;
        border: 0;
        width: 100%;
        text-align: left;
        padding: 8px 14px;
        cursor: pointer;
    }

    .prodi-item.active>button,
    .prodi-sub button:hover {
        background: #fafafa;
        color: #12163d;
    }

    .prodi-item>button::after {
        content: "›";
        float: right;
    }

    .prodi-sub button::after {
        content: none;
    }

    @media (max-width: 700px) {
        .prodi-sub {
            position: static;
            width: auto;
            border: 0;
            padding-left: 14px;
        }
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
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger shadow-sm" role="alert">
            <?= esc(session()->getFlashdata('error')) ?>
            <?php foreach (session()->getFlashdata('errors') ?? [] as $galat): ?>
                <div class="small"><?= esc($galat) ?></div>
            <?php endforeach ?>
        </div>
    <?php endif ?>

    <form id="formLapor" action="<?= base_url($isEdit ? 'user/lapor/update/' . $laporan['id'] : 'user/lapor/simpan') ?>" method="post" enctype="multipart/form-data">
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
                        <input type="text" class="form-control" name="namaPelapor" id="namaPelapor" value="<?= esc($isi('namaPelapor', 'nama_pelapor')) ?>" required placeholder="Masukkan nama Anda">
                    </div>
                    <div class="col-md-6">
                        <label for="unitProgramTrigger" class="form-label">Unit Program Studi</label>
                        <div class="prodi-select" id="unitProgramSelect">
                            <button type="button" id="unitProgramTrigger" class="prodi-trigger" aria-expanded="false">
                                <span id="unitProgramLabel"><?= esc($prodiLama ?: 'Pilih program studi') ?></span>
                                <span aria-hidden="true">▾</span>
                            </button>
                            <ul class="prodi-menu" id="unitProgramMenu"></ul>
                            <input type="hidden" name="unitProgram" id="unitProgram" value="<?= esc($prodiLama) ?>" required>
                            <input type="hidden" name="jurusanUnit" id="jurusanUnit" value="<?= esc($jurusanLama) ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="noIdentitas" class="form-label">NIP/NIDN</label>
                        <input type="number" class="form-control" name="noIdentitas" id="noIdentitas" value="<?= esc($isi('noIdentitas', 'no_identitas')) ?>" required placeholder="Masukkan NIP/NIDN">
                    </div>
                    <fieldset class="col-md-6">
                        <label for="jabatan" class="form-label">Jabatan Pelapor</label>
                        <?php $renderMasterSelect('jabatan', 'jabatan', 'Jabatan', $jabatanOptions ?? [], 'jabatanLainnya', 'Masukkan jabatan lainnya', $isi('jabatan', 'jabatan'), (string) old('jabatanLainnya', '', false)); ?>
                    </fieldset>
                    <div class="col-md-6">
                        <label for="telEmail" class="form-label">No. HP/Email</label>
                        <input type="text" class="form-control" name="telEmail" id="telEmail" value="<?= esc($isi('telEmail', 'kontak')) ?>" required placeholder="Masukkan nomor HP atau email">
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
                                <select name="gedung" id="gedung" class="form-select" required>
                                    <option value="" <?= $gedungAwal === '' ? 'selected' : '' ?> disabled>Pilih gedung / lokasi</option>
                                    <?php foreach ($lokasiList as $lok): ?>
                                        <?php
                                        $namaLok  = trim((string) ($lok['nama_lokasi'] ?? ''));
                                        $jmlLtRaw = trim((string) ($lok['jumlah_lantai'] ?? ''));
                                        if ($namaLok === '') {
                                            continue;
                                        }
                                        ?>
                                        <option
                                            value="<?= esc($namaLok, 'attr') ?>"
                                            data-lantai="<?= esc($jmlLtRaw, 'attr') ?>"
                                            <?= $gedungAwal === $namaLok ? 'selected' : '' ?>>
                                            <?= esc($namaLok) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label for="lantai" class="form-label">Lantai</label>
                                <select
                                    name="lantai"
                                    id="lantai"
                                    class="form-select"
                                    data-initial="<?= esc($lantaiAwal, 'attr') ?>"
                                    required
                                    <?= $gedungAwal === '' ? 'disabled' : '' ?>>
                                    <option value="" selected disabled>Pilih gedung terlebih dahulu</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="ruanganLab" class="form-label">Ruangan/Laboratorium</label>
                                <input
                                    type="text"
                                    name="ruanganLab"
                                    id="ruanganLab"
                                    value="<?= esc($ruanganAwal, 'attr') ?>"
                                    required
                                    class="form-control"
                                    placeholder="Masukkan nama ruangan"
                                    <?= $gedungAwal === '' ? 'disabled' : '' ?>>
                            </div>
                            <div class="col-12">
                                <label for="objekFasil" class="form-label">Jenis Keluhan</label>
                                <?php $renderMasterSelect('objekFasil', 'objekFasil', 'Pilih jenis keluhan', $jenisOptions ?? [], 'objekFasilLainnya', 'Masukkan jenis keluhan lainnya', $isi('objekFasil', 'objek'), (string) old('objekFasilLainnya', '', false)); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="keluhan" class="form-label">Uraian Keluhan</label>
                        <textarea class="form-control mb-3" id="keluhan" name="keluhan" rows="6" maxlength="500" placeholder="Jelaskan kondisi atau permasalahan yang ditemukan..." required><?= esc($isi('keluhan')) ?></textarea>
                        <label for="tanggaldi" class="form-label">Tanggal Ditemukan</label>
                        <input type="date" name="tanggaldi" id="tanggaldi" value="<?= esc($isi('tanggaldi', 'tanggal_ditemukan')) ?>" class="form-control">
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
                        <?php $renderMasterSelect('dampak', 'dampak', 'Pilih dampak keluhan', $dampakOptions ?? [], 'DampaknyaLainnya', 'Masukkan dampak lainnya', $isi('dampak', 'dampak'), (string) old('DampaknyaLainnya', '', false)); ?>

                        <fieldset class="mt-4">
                            <legend class="fs-6 fw-semibold">Tingkat Prioritas</legend>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" id="prioritasRendah" name="prioritas" value="rendah" <?= $isi('prioritas') === 'rendah' ? 'checked' : '' ?> required>
                                    <label class="form-check-label" for="prioritasRendah">Rendah</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" id="prioritasSedang" name="prioritas" value="sedang" <?= $isi('prioritas') === 'sedang' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="prioritasSedang">Sedang</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" id="prioritasTinggi" name="prioritas" value="tinggi" <?= $isi('prioritas') === 'tinggi' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="prioritasTinggi">Tinggi</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" id="prioritasSangatMendesak" name="prioritas" value="sangat mendesak" <?= $isi('prioritas') === 'sangat mendesak' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="prioritasSangatMendesak">Sangat Mendesak</label>
                                </div>
                            </div>
                        </fieldset>
                    </div>

                    <!-- ===== Lampiran foto: kamera atau file (maks 5) ===== -->
                    <div class="col-md-6">
                        <label class="form-label">Lampiran Foto (Opsional, maksimal 5)</label>
                        <?php if ($isEdit && ! empty($laporanFoto)): ?>
                            <p class="small text-secondary mb-2">Centang foto yang mau dihapus, lalu tekan Simpan Perubahan.</p>
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <?php foreach ($laporanFoto as $foto): ?>
                                    <label class="text-center">
                                        <img src="<?= base_url($foto['file_path']) ?>" class="foto-thumb rounded border d-block" alt="Foto lama">
                                        <input type="checkbox" class="hapus-foto" name="hapusFoto[]" value="<?= esc($foto['id']) ?>"> Hapus
                                    </label>
                                <?php endforeach ?>
                            </div>
                        <?php endif ?>
                        <div class="border border-2 border-dashed rounded-4 p-4 text-center bg-light">
                            <i class="bi bi-camera fs-1 text-primary" aria-hidden="true"></i>
                            <p class="small text-secondary mt-2 mb-3">Ambil foto langsung dengan kamera atau pilih dari file</p>

                            <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                                <button type="button" id="btnKamera" class="btn btn-primary btn-sm">
                                    <i class="bi bi-camera-fill me-1" aria-hidden="true"></i>Ambil dengan Kamera
                                </button>
                                <button type="button" id="btnPilihFile" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-image me-1" aria-hidden="true"></i>Pilih dari File
                                </button>
                            </div>

                            <!-- yang dikirim ke server -->
                            <input type="file" name="foto[]" id="foto" multiple class="d-none">
                            <!-- hanya untuk memilih -->
                            <input type="file" id="fotoPilih" accept="image/*" multiple class="d-none">
                            <input type="file" id="fotoKamera" accept="image/*" capture="environment" class="d-none">

                            <div id="fotoDaftar" class="d-flex flex-wrap justify-content-center gap-2 mt-3"></div>
                            <div id="fotoError" class="text-danger small mt-2" role="alert" hidden></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php if ($isEdit && ! empty($laporan['tanda_tangan'])): ?>
            <div class="mb-4">
                <p class="form-label fw-semibold">Tanda Tangan Saat Ini</p>
                <img src="<?= base_url('uploads/tanda_tangan/pelapor/' . $laporan['tanda_tangan']) ?>" class="border rounded bg-white img-fluid" style="max-width: 320px" alt="Tanda tangan pelapor">
            </div>
        <?php endif ?>

        <div class="row mb-4">
            <div class="col-12 col-md-6">
                <section class="card lapor-section shadow-sm" aria-labelledby="signature-title">
                    <div class="lapor-section-heading text-white px-3 py-3">
                        <h2 id="signature-title" class="h6 fw-bold mb-0">
                            <i class="bi bi-pen-fill me-2" aria-hidden="true"></i><?= $isEdit ? 'Tanda Tangan Baru (kosongkan jika tidak diganti)' : 'Tanda Tangan Pelapor' ?>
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
                <?= $isEdit ? 'Simpan Perubahan' : 'Kirim Laporan' ?><i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
            </button>
        </div>
    </form>
</div>

<!-- ===== Jendela kamera (live) ===== -->
<dialog id="dialogKamera" class="kamera-dialog">
    <video id="kameraVideo" autoplay playsinline muted></video>
    <canvas id="kameraCanvas" hidden></canvas>
    <div class="d-flex justify-content-between gap-2 mt-3">
        <button type="button" id="btnBatalKamera" class="btn btn-outline-secondary">Batal</button>
        <button type="button" id="btnGantiKamera" class="btn btn-outline-primary" hidden>
            <i class="bi bi-arrow-repeat me-1" aria-hidden="true"></i>Ganti Kamera
        </button>
        <button type="button" id="btnJepret" class="btn btn-primary">
            <i class="bi bi-camera-fill me-1" aria-hidden="true"></i>Ambil Foto
        </button>
    </div>
</dialog>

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
    let adaTtd = false;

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
        adaTtd = true;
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
        adaTtd = false;
    });

    formLapor.addEventListener("submit", function(event) {
        if (<?= $isEdit ? 'false' : 'true' ?> && !adaTtd) {
            event.preventDefault();
            alert("Tanda tangan wajib diisi.");
            return;
        }
        ttdDataInput.value = adaTtd ? canvas.toDataURL("image/png") : "";
    });
</script>
<script>
    (function() {
        const gedungSelect = document.getElementById('gedung');
        const lantaiSelect = document.getElementById('lantai');
        const ruanganInput = document.getElementById('ruanganLab');

        if (!gedungSelect || !lantaiSelect || !ruanganInput) return;

        function populateLantai(selectedOpt, preferredValue = '') {
            if (!selectedOpt || !selectedOpt.value) {
                lantaiSelect.innerHTML = '<option value="" selected disabled>Pilih gedung terlebih dahulu</option>';
                lantaiSelect.disabled = true;
                ruanganInput.disabled = true;
                return;
            }

            const rawLantai = String(selectedOpt.dataset.lantai || '').trim();
            const matchAngka = rawLantai.match(/\d+/);
            const jumlah = matchAngka ? parseInt(matchAngka[0], 10) : 0;

            lantaiSelect.innerHTML = '';

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'Pilih lantai';
            placeholder.disabled = true;
            lantaiSelect.appendChild(placeholder);

            if (jumlah > 0) {
                for (let i = 1; i <= jumlah; i++) {
                    const opt = document.createElement('option');
                    opt.value = String(i);
                    opt.textContent = 'Lantai ' + i;
                    lantaiSelect.appendChild(opt);
                }
            } else {
                const labelFallback = rawLantai !== '' ? rawLantai : 'Tidak tercatat';
                const opt = document.createElement('option');
                opt.value = labelFallback;
                opt.textContent = labelFallback;
                lantaiSelect.appendChild(opt);
            }

            lantaiSelect.disabled = false;
            ruanganInput.disabled = false;

            if (preferredValue !== '') {
                const exists = Array.from(lantaiSelect.options).some((o) => o.value === preferredValue);
                if (exists) {
                    lantaiSelect.value = preferredValue;
                    return;
                }
            }

            placeholder.selected = true;
        }

        gedungSelect.addEventListener('change', function() {
            const selectedOpt = gedungSelect.options[gedungSelect.selectedIndex];
            populateLantai(selectedOpt, '');
        });

        // Inisialisasi saat halaman dimuat (berguna untuk mode edit / old() setelah validasi gagal)
        const initialOpt = gedungSelect.value ? gedungSelect.options[gedungSelect.selectedIndex] : null;
        const initialLantai = lantaiSelect.dataset.initial || '';
        populateLantai(initialOpt, initialLantai);
    })();
</script>
<script>
    /* ===== Lampiran foto: kamera + file, bisa lebih dari satu ===== */
    (function() {
        const inputFoto = document.getElementById('foto');
        const inputPilih = document.getElementById('fotoPilih');
        const inputKamera = document.getElementById('fotoKamera');
        const btnKamera = document.getElementById('btnKamera');
        const btnPilihFile = document.getElementById('btnPilihFile');
        const daftarEl = document.getElementById('fotoDaftar');
        const errorBox = document.getElementById('fotoError');

        const dialog = document.getElementById('dialogKamera');
        const video = document.getElementById('kameraVideo');
        const canvasFoto = document.getElementById('kameraCanvas');
        const btnJepret = document.getElementById('btnJepret');
        const btnBatal = document.getElementById('btnBatalKamera');
        const btnGanti = document.getElementById('btnGantiKamera');

        let MAKS_FOTO = <?= (int) $sisaFoto ?>;
        // tiap foto lama yang dicentang menambah satu slot
        document.querySelectorAll('.hapus-foto').forEach(function(cek) {
            cek.addEventListener('change', function() {
                MAKS_FOTO += cek.checked ? 1 : -1;
            });
        });
        const MAKS_MB = 2;
        const MAKS_SISI = 1600;
        const KOMPRES_ATAS = 1.5 * 1024 * 1024;

        const bisaKamera = !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia && window.isSecureContext);

        let daftar = [];
        let stream = null;
        let facing = 'environment';

        function tampilError(pesan) {
            errorBox.textContent = pesan || '';
            errorBox.hidden = !pesan;
        }

        // Samakan isi input foto[] dengan daftar, lalu gambar ulang pratinjau
        function perbarui() {
            const dt = new DataTransfer();
            daftar.forEach(function(item) {
                dt.items.add(item.file);
            });
            inputFoto.files = dt.files;

            daftarEl.innerHTML = '';
            daftar.forEach(function(item, i) {
                const kotak = document.createElement('div');
                const img = document.createElement('img');
                img.src = item.url;
                img.alt = 'Foto ' + (i + 1);
                img.className = 'foto-thumb rounded border d-block';

                const hapus = document.createElement('button');
                hapus.type = 'button';
                hapus.className = 'btn btn-outline-danger btn-sm mt-1';
                hapus.textContent = 'Hapus';
                hapus.addEventListener('click', function() {
                    URL.revokeObjectURL(item.url);
                    daftar.splice(i, 1);
                    tampilError('');
                    perbarui();
                });

                kotak.append(img, hapus);
                daftarEl.appendChild(kotak);
            });
        }

        function kompres(file) {
            return new Promise(function(resolve) {
                const url = URL.createObjectURL(file);
                const img = new Image();
                img.onload = function() {
                    const skala = Math.min(1, MAKS_SISI / Math.max(img.naturalWidth, img.naturalHeight));
                    canvasFoto.width = Math.round(img.naturalWidth * skala);
                    canvasFoto.height = Math.round(img.naturalHeight * skala);
                    canvasFoto.getContext('2d').drawImage(img, 0, 0, canvasFoto.width, canvasFoto.height);
                    URL.revokeObjectURL(url);
                    canvasFoto.toBlob(function(blob) {
                        resolve(blob ? new File([blob], 'foto-' + Date.now() + '.jpg', {
                            type: 'image/jpeg'
                        }) : file);
                    }, 'image/jpeg', 0.85);
                };
                img.onerror = function() {
                    URL.revokeObjectURL(url);
                    resolve(file);
                };
                img.src = url;
            });
        }

        // Diproses satu per satu karena memakai canvas yang sama
        async function tambahFoto(files) {
            tampilError('');
            for (let file of files) {
                if (daftar.length >= MAKS_FOTO) {
                    tampilError('Maksimal ' + MAKS_FOTO + ' foto.');
                    break;
                }
                const jpgAtauPng = file.type === 'image/jpeg' || file.type === 'image/png';
                if (!jpgAtauPng || file.size > KOMPRES_ATAS) {
                    file = await kompres(file);
                }
                if (!['image/jpeg', 'image/png'].includes(file.type) || file.size > MAKS_MB * 1024 * 1024) {
                    tampilError('Ada file yang bukan gambar atau terlalu besar.');
                    continue;
                }
                daftar.push({
                    file: file,
                    url: URL.createObjectURL(file)
                });
            }
            perbarui();
        }

        /* ----- kamera live ----- */
        function hentikanStream() {
            if (stream) {
                stream.getTracks().forEach(function(t) {
                    t.stop();
                });
                stream = null;
            }
            video.srcObject = null;
        }

        async function mulaiStream() {
            hentikanStream();
            stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: {
                        ideal: facing
                    },
                    width: {
                        ideal: 1920
                    },
                    height: {
                        ideal: 1080
                    }
                },
                audio: false
            });
            video.srcObject = stream;

            const perangkat = await navigator.mediaDevices.enumerateDevices();
            btnGanti.hidden = perangkat.filter(function(d) {
                return d.kind === 'videoinput';
            }).length < 2;
        }

        async function bukaKamera() {
            tampilError('');
            if (daftar.length >= MAKS_FOTO) {
                tampilError('Maksimal ' + MAKS_FOTO + ' foto.');
                return;
            }
            if (!bisaKamera) {
                inputKamera.click();
                return;
            }
            try {
                await mulaiStream();
                dialog.showModal();
            } catch (e) {
                hentikanStream();
                tampilError('Kamera tidak bisa diakses. Izinkan akses kamera di browser, atau pakai "Pilih dari File".');
            }
        }

        btnKamera.addEventListener('click', bukaKamera);
        btnBatal.addEventListener('click', function() {
            dialog.close();
        });
        dialog.addEventListener('close', hentikanStream);

        btnGanti.addEventListener('click', async function() {
            facing = facing === 'environment' ? 'user' : 'environment';
            try {
                await mulaiStream();
            } catch (e) {
                tampilError('Tidak bisa berpindah kamera.');
            }
        });

        btnJepret.addEventListener('click', function() {
            if (!video.videoWidth) return;

            const skala = Math.min(1, MAKS_SISI / Math.max(video.videoWidth, video.videoHeight));
            canvasFoto.width = Math.round(video.videoWidth * skala);
            canvasFoto.height = Math.round(video.videoHeight * skala);
            canvasFoto.getContext('2d').drawImage(video, 0, 0, canvasFoto.width, canvasFoto.height);

            canvasFoto.toBlob(function(blob) {
                if (!blob) {
                    tampilError('Gagal mengambil foto, coba lagi.');
                    return;
                }
                dialog.close();
                tambahFoto([new File([blob], 'kamera-' + Date.now() + '.jpg', {
                    type: 'image/jpeg'
                })]);
            }, 'image/jpeg', 0.85);
        });

        /* ----- pilih file / kamera bawaan HP ----- */
        btnPilihFile.addEventListener('click', function() {
            inputPilih.click();
        });
        [inputPilih, inputKamera].forEach(function(input) {
            input.addEventListener('change', async function() {
                const files = Array.from(input.files);
                input.value = '';
                await tambahFoto(files);
            });
        });
    })();
</script>
<script>
    (function() {
        const prodiData = <?= json_encode($unitProgramTree ?? [], JSON_UNESCAPED_UNICODE); ?>;
        const wrapper = document.getElementById('unitProgramSelect');
        const menu = document.getElementById('unitProgramMenu');
        const trigger = document.getElementById('unitProgramTrigger');
        const labelEl = document.getElementById('unitProgramLabel');
        const valueEl = document.getElementById('unitProgram');
        const jurusanEl = document.getElementById('jurusanUnit');

        if (!wrapper || !menu || !trigger || !labelEl || !valueEl) return;

        function setOpen(open) {
            wrapper.classList.toggle('open', open);
            trigger.setAttribute('aria-expanded', String(open));
            if (!open) {
                menu.querySelectorAll('.prodi-item').forEach((li) => li.classList.remove('active'));
            }
        }

        function activateItem(targetLi) {
            menu.querySelectorAll('.prodi-item').forEach((li) => li.classList.toggle('active', li === targetLi));
        }

        const entries = Object.entries(prodiData || {});
        if (entries.length === 0) {
            const li = document.createElement('li');
            li.className = 'px-3 py-2 text-muted small';
            li.textContent = 'Data jurusan / program studi belum tersedia.';
            menu.appendChild(li);
        } else {
            entries.forEach(([jurusan, prodiList]) => {
                const li = document.createElement('li');
                li.className = 'prodi-item';

                const parentBtn = document.createElement('button');
                parentBtn.type = 'button';
                parentBtn.textContent = jurusan;

                const subUl = document.createElement('ul');
                subUl.className = 'prodi-sub';

                (prodiList || []).forEach((prodi) => {
                    const subLi = document.createElement('li');
                    const subBtn = document.createElement('button');
                    subBtn.type = 'button';
                    subBtn.dataset.prodi = prodi;
                    subBtn.textContent = prodi;
                    subLi.appendChild(subBtn);
                    subUl.appendChild(subLi);
                });

                li.append(parentBtn, subUl);
                li.addEventListener('mouseenter', () => activateItem(li));
                parentBtn.addEventListener('focus', () => activateItem(li));
                parentBtn.addEventListener('click', () => activateItem(li));
                menu.appendChild(li);
            });
        }

        trigger.addEventListener('click', () => setOpen(!wrapper.classList.contains('open')));

        menu.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-prodi]');
            if (!btn) return;
            const prodi = btn.dataset.prodi;
            const parentItem = btn.closest('.prodi-item');
            const jurusan = parentItem?.querySelector(':scope > button')?.textContent?.trim() || '';

            labelEl.textContent = prodi;
            valueEl.value = prodi;
            if (jurusanEl) jurusanEl.value = jurusan;
            setOpen(false);
            trigger.focus();
        });

        document.addEventListener('click', (e) => {
            if (!wrapper.contains(e.target)) setOpen(false);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') setOpen(false);
        });
    })();
</script>

<?= $this->endSection() ?>