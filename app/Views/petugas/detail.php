<?php

/**
 * @var array       $laporan
 * @var array|null  $tanggapan
 * @var string      $status_penanganan
 * @var bool        $isEdit
 * @var string      $namaPetugas
 * @var string      $nama_petugas
 * @var array|null  $fotoKeluhan
 * @var array|null  $fotoBalasan
 */

$tanggapan         = is_array($tanggapan ?? null) ? $tanggapan : [];
$adaTanggapan      = $tanggapan !== [];
$statusLaporan     = strtolower(trim((string) ($laporan['status'] ?? '')));
$statusPenanganan  = (string) ($status_penanganan ?? ($tanggapan['status_penanganan'] ?? ''));
$bisaTindakLanjut  = ! in_array($statusLaporan, ['menunggu', 'ditolak'], true);

$statusRevisiDb    = $tanggapan['status_revisi'] ?? null; // null | 'menunggu' | 'diproses' | 'selesai'
$adaRevisi         = in_array($statusRevisiDb, ['menunggu', 'diproses', 'selesai'], true);
$revisiMenunggu    = $statusRevisiDb === 'menunggu';
$revisiDiproses    = $statusRevisiDb === 'diproses';
$revisiSelesai     = $statusRevisiDb === 'selesai';

$bisaRevisi         = $statusLaporan === 'tindak lanjut' && $adaRevisi;
$bisaTeruskanRevisi = $revisiSelesai && in_array($statusLaporan, ['tindak lanjut', 'diproses'], true);
$sudahDirevisi      = $revisiSelesai && $statusLaporan === 'menunggu pengesahan';
$isEditRev          = $revisiDiproses || $revisiSelesai;

$modeEditAwal      = (bool) ($isEdit ?? false);
$isEdit            = $modeEditAwal || $adaTanggapan;
$namaPetugasTampil = $namaPetugas ?? ($nama_petugas ?? 'Petugas');

$statusVal        = old('statusPenanganan', $tanggapan['status_penanganan'] ?? '');
$statusRev        = old('statusRevisi', $revisiMenunggu ? 'diproses' : ($statusRevisiDb ?? 'diproses'));
$jawabanRev       = old('jawabanRevisi', $tanggapan['jawaban_revisi'] ?? '');
$hasilVal         = old('hasilPemeriksaan', $tanggapan['hasil_pemeriksaan'] ?? '');
$tindakanVal      = old('tindakan', $tanggapan['tindakan_dilakukan'] ?? '');
$tglPeriksa       = old('tanggalPemeriksaan', $tanggapan['tanggal_pemeriksaan'] ?? '');
$targetVal        = old('target', $tanggapan['target_penyelesaian'] ?? '');
$ttdLama          = $tanggapan['tanda_tangan'] ?? '';
$validationErrors = session('errors') ?? [];
$laporanId        = (int) ($laporan['id'] ?? ($tanggapan['laporan_id'] ?? 0));

$modeEditAwal = $modeEditAwal || ! empty($validationErrors) || (bool) session()->getFlashdata('error');
if (! in_array($statusLaporan, ['diproses', 'tindak lanjut'], true)) {
    $modeEditAwal = false;
}

$statusBadgeMap = [
    'menunggu'            => 'status-warn',
    'diproses'            => 'status-purple',
    'tindak lanjut'       => 'status-orange',
    'menunggu pengesahan' => 'status-info',
    'menunggu_pengesahan' => 'status-info',
    'selesai'             => 'status-success',
    'ditolak'             => 'status-danger',
];
$statusClass   = $statusBadgeMap[$statusLaporan] ?? 'status-info';
$prioritasRaw  = strtolower(trim(str_replace('_', ' ', (string) ($laporan['prioritas'] ?? ''))));
$prioritasText = $prioritasRaw === '' ? '-' : ucwords($prioritasRaw);

$daftarFoto = array_column($fotoKeluhan ?? [], 'file_path');
if (empty($daftarFoto) && ! empty($laporan['foto'])) {
    $daftarFoto = [$laporan['foto']];
}

$rawTanggal = $laporan['created_at'] ?? ($laporan['tanggal_pengaduan'] ?? ($laporan['tanggal_ditemukan'] ?? null));
$tanggalTtd = ! empty($rawTanggal) ? date('d-m-Y', strtotime((string) $rawTanggal)) : '-';
$nomorTampil = $laporan['nomor_pengaduan'] ?? ($laporan['nomor_laporan'] ?? '-');
$waktuTampil = $laporan['created_at'] ?? ($laporan['tanggal_pengaduan'] ?? ($laporan['tanggal_ditemukan'] ?? '-'));
$identitasTampil = $laporan['no_identitas'] ?? ($laporan['identitas_id'] ?? '-');
?>
<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    .dt-box {
        height: 100%;
        padding: .55rem 1rem;
        border: 1px solid var(--gt-field-border);
        border-radius: var(--gt-radius-input);
        background: var(--gt-field);
        overflow-wrap: anywhere;
    }
    .dt-avatar {
        width: 76px;
        height: 76px;
        flex-shrink: 0;
        border: 1px solid var(--gt-border);
        border-radius: 50%;
        background: var(--gt-field);
        overflow: hidden;
    }
    .dt-foto {
        width: 145px;
        height: 145px;
        border: 1px solid var(--gt-border);
        border-radius: var(--gt-radius-input);
        background: var(--gt-field);
        overflow: hidden;
        transition: transform .16s ease, border-color .16s ease;
    }
    .dt-foto:hover {
        transform: scale(1.03);
        border-color: var(--glass-primary);
    }
    /* Tanda tangan dibalik hanya pada mode gelap */
    :root:not([data-theme="light"]) .dt-ttd {
        filter: invert(1) brightness(2);
    }

    /* Dialog Glass Petugas */
    .dt-tanggapan-dialog {
        width: min(94vw, 960px);
        max-width: 960px;
        max-height: 90vh;
        overflow-y: auto;
    }
    .dt-revisi-dialog {
        width: min(94vw, 720px);
        max-width: 720px;
        max-height: 88vh;
        overflow-y: auto;
    }
    @media (min-width: 1400px) {
        .dt-tanggapan-dialog {
            width: min(92vw, 1080px);
            max-width: 1080px;
        }
        .dt-revisi-dialog {
            width: min(92vw, 820px);
            max-width: 820px;
        }
    }
    .dt-close-x {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid var(--gt-border);
        background: var(--gt-field);
        color: var(--gt-ink);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: border-color .16s ease, color .16s ease;
    }
    .dt-close-x:hover {
        border-color: var(--glass-primary);
        color: var(--gt-accent-text);
    }
    .dt-tanggapan-foto {
        width: 96px;
        height: 96px;
        display: block;
        border-radius: var(--gt-radius-input);
        border: 1px solid var(--gt-border);
        background: var(--gt-field);
        overflow: hidden;
        position: relative;
        transition: transform .16s ease, border-color .16s ease;
    }
    .dt-tanggapan-foto:hover {
        transform: scale(1.03);
        border-color: var(--glass-primary);
    }
    .dt-foto-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
        gap: .65rem;
        margin-top: .5rem;
    }
    .dt-foto-grid img {
        display: block;
        width: 100%;
        height: 105px;
        object-fit: cover;
        border: 1px solid var(--gt-border);
        border-radius: var(--gt-radius-input);
    }

    /* Radio pill status penanganan & revisi */
    .dt-pill-group {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
    }
    .dt-pill-option {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .4rem .8rem;
        border-radius: 999px;
        border: 1px solid var(--gt-border);
        background: var(--gt-field);
        color: var(--gt-ink);
        font-size: .82rem;
        font-weight: 600;
        cursor: pointer;
        transition: border-color .15s ease, background-color .15s ease;
    }
    .dt-pill-option:hover {
        border-color: var(--glass-primary);
    }
    .dt-pill-option input:checked + span {
        color: var(--gt-accent-text);
        font-weight: 700;
    }

    /* Canvas Tanda Tangan */
    .dt-ttd-pad {
        width: 100%;
        height: 130px;
        background: #ffffff;
        border: 1.5px dashed var(--gt-border);
        border-radius: var(--gt-radius-input);
        touch-action: none;
        display: block;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <!-- Header (Seragam dengan Detail User) -->
    <header class="pt-4 pb-3 mb-2">
        <div class="d-flex align-items-center gap-3 gap-md-4">
            <div class="glass-icon-box">
                <i class="bi bi-file-earmark-text-fill" style="transform: none;" aria-hidden="true"></i>
            </div>
            <div>
                <h1 class="fw-bold mb-1 display-5">Detail <span class="gt-accent">Laporan</span></h1>
                <p class="fw-semibold mb-0 opacity-90" style="max-width: 580px;">
                    Tinjau rincian laporan, lakukan verifikasi, tindak lanjut, atau tanggapi revisi dari Kepala Unit.
                </p>
            </div>
        </div>
    </header>

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('pesan')): ?>
        <div class="alert alert-success alert-dismissible fade show glass-alert mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i><?= esc(session()->getFlashdata('pesan')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show glass-alert mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i><?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif ?>

    <!-- Ringkasan 4 Kartu Atas -->
    <section class="glass-card-light p-3 mb-3">
        <div class="row g-3">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="glass-card h-100 py-2 px-3">
                    <div class="small gt-muted">Nomor Pengaduan</div>
                    <div class="fw-semibold gt-accent"><?= esc($nomorTampil) ?></div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="glass-card h-100 py-2 px-3">
                    <div class="small gt-muted">Waktu Pengaduan</div>
                    <div class="fw-semibold"><?= esc($waktuTampil) ?></div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="glass-card h-100 py-2 px-3">
                    <div class="small gt-muted">Jenis Keluhan</div>
                    <div class="fw-semibold"><?= esc($laporan['objek'] ?? '-') ?></div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="glass-card h-100 py-2 px-3">
                    <div class="small gt-muted mb-1">Status Laporan</div>
                    <span class="status-badge <?= $statusClass ?>"><?= esc(ucwords(str_replace('_', ' ', $statusLaporan ?: '-'))) ?></span>
                </div>
            </div>
        </div>
    </section>

    <!-- Step 1: Identitas Pelapor -->
    <section class="glass-card-light p-4 p-md-5 mb-4" aria-labelledby="pelapor-title">
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="step-badge">1</span>
            <h2 id="pelapor-title" class="step-title mb-0">Identitas pelapor</h2>
        </div>

        <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom" style="border-color: var(--gt-border) !important;">
            <div class="dt-avatar d-flex align-items-center justify-content-center">
                <?php if (! empty($laporan['foto_pelapor'])): ?>
                    <img
                        src="<?= esc(base_url('uploads/pelapor/' . $laporan['foto_pelapor']), 'attr') ?>"
                        alt="Foto <?= esc($laporan['nama_pelapor'] ?? 'pelapor', 'attr') ?>"
                        class="w-100 h-100 object-fit-cover">
                <?php else: ?>
                    <i class="bi bi-person-fill fs-1" aria-hidden="true"></i>
                <?php endif; ?>
            </div>
            <div class="flex-grow-1" style="min-width: 0;">
                <h3 class="h5 fw-bold mb-2 text-break"><?= esc($laporan['nama_pelapor'] ?? '-') ?></h3>
                <span class="status-badge status-orange"><?= esc($laporan['jabatan'] ?? '-') ?></span>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="dt-box d-flex align-items-center gap-3">
                    <i class="bi bi-person-vcard fs-5 gt-accent" aria-hidden="true"></i>
                    <div style="min-width: 0;">
                        <div class="small gt-muted">NIP / NIDN / Identitas</div>
                        <div class="fw-semibold"><?= esc($identitasTampil) ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="dt-box d-flex align-items-center gap-3">
                    <i class="bi bi-envelope fs-5 gt-accent" aria-hidden="true"></i>
                    <div style="min-width: 0;">
                        <div class="small gt-muted">NO. HP / Email</div>
                        <div class="fw-semibold"><?= esc($laporan['kontak'] ?? '-') ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="dt-box d-flex align-items-center gap-3">
                    <i class="bi bi-mortarboard fs-5 gt-accent" aria-hidden="true"></i>
                    <div style="min-width: 0;">
                        <div class="small gt-muted">Jurusan</div>
                        <div class="fw-semibold"><?= esc($laporan['jurusan'] ?? '-') ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="dt-box d-flex align-items-center gap-3">
                    <i class="bi bi-building fs-5 gt-accent" aria-hidden="true"></i>
                    <div style="min-width: 0;">
                        <div class="small gt-muted">UNIT / Program Studi</div>
                        <div class="fw-semibold"><?= esc($laporan['unit_program'] ?? '-') ?></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Step 2: Lokasi, Jenis Keluhan & Uraian -->
    <section class="glass-card-light p-4 p-md-5 mb-4">
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="step-badge">2</span>
            <h2 class="step-title mb-0">Lokasi, jenis keluhan dan uraian</h2>
        </div>

        <div class="row g-3">
            <?php foreach ([
                'Gedung'            => 'gedung',
                'Lantai'            => 'lantai',
                'Ruangan'           => 'ruangan',
                'Jenis Keluhan'     => 'objek',
                'Tanggal Ditemukan' => 'tanggal_ditemukan',
            ] as $label => $kolom): ?>
                <div class="col-md-6">
                    <div class="dt-box">
                        <div class="small gt-muted mb-1"><?= esc($label) ?></div>
                        <div class="fw-semibold"><?= esc($laporan[$kolom] ?? '-') ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="col-12">
                <div class="dt-box py-3" style="min-height: 110px;">
                    <div class="small gt-muted mb-1">Uraian Keluhan</div>
                    <div class="fw-semibold"><?= nl2br(esc($laporan['keluhan'] ?? '-')) ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Step 3: Dampak & Dokumentasi -->
    <section class="glass-card-light p-4 p-md-5 mb-4" aria-labelledby="dampak-title">
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="step-badge">3</span>
            <h2 id="dampak-title" class="step-title mb-0">Dampak dan Dokumentasi</h2>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-7">
                <div class="fw-semibold mb-2">Dampak yang ditimbulkan</div>
                <div class="dt-box h-auto"><?= nl2br(esc($laporan['dampak'] ?? '-')) ?></div>
            </div>
            <div class="col-md-5">
                <div class="fw-semibold mb-2">Tingkat prioritas</div>
                <span class="priority-pill priority-<?= esc($prioritasRaw, 'attr') ?>"><?= esc($prioritasText) ?></span>
            </div>
        </div>

        <div class="fw-semibold mb-3">Lampiran foto (<?= count($daftarFoto) ?>)</div>
        <?php if (count($daftarFoto) > 0): ?>
            <div class="d-flex flex-wrap gap-3">
                <?php foreach ($daftarFoto as $namaFoto): ?>
                    <?php $urlFoto = esc(base_url($namaFoto), 'attr'); ?>
                    <a href="<?= $urlFoto ?>" target="_blank" rel="noopener" class="dt-foto d-block">
                        <img src="<?= $urlFoto ?>" class="w-100 h-100 object-fit-cover" alt="Foto dokumentasi laporan">
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="dt-box gt-muted small py-3">
                <i class="bi bi-image me-2" aria-hidden="true"></i>Tidak ada dokumentasi foto yang dilampirkan.
            </div>
        <?php endif; ?>
    </section>

    <!-- Step 4: Tanda Tangan Pelapor -->
    <section class="glass-card-light p-4 p-md-5 mb-4" aria-labelledby="signature-title">
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="step-badge">4</span>
            <h2 id="signature-title" class="step-title mb-0">Tanda tangan pelapor</h2>
        </div>

        <div class="dt-box d-flex align-items-center justify-content-center p-3 mb-3" style="min-height: 190px;">
            <?php if (! empty($laporan['tanda_tangan'])): ?>
                <img
                    src="<?= esc(base_url('uploads/tanda_tangan/pelapor/' . $laporan['tanda_tangan']), 'attr') ?>"
                    alt="Tanda tangan <?= esc($laporan['nama_pelapor'] ?? 'pelapor', 'attr') ?>"
                    class="img-fluid dt-ttd"
                    style="max-height: 165px;">
            <?php else: ?>
                <span class="gt-muted small">Data tanda tangan belum tersedia.</span>
            <?php endif; ?>
        </div>

        <p class="mb-0">
            Ditandatangani oleh <span class="fw-semibold"><?= esc($laporan['nama_pelapor'] ?? '-') ?></span> pada <?= esc($tanggalTtd) ?>
        </p>
    </section>

    <!-- Baris Tombol Aksi Petugas -->
    <section class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-3 mb-5">
        <a href="<?= site_url('petugas/dashboard') ?>" class="btn btn-glass-secondary">
            <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Kembali
        </a>

        <?php if ($adaRevisi): ?>
            <button type="button" class="btn btn-glass-danger" onclick="document.getElementById('popup-revisi').showModal()">
                <i class="bi bi-exclamation-circle me-2" aria-hidden="true"></i>Lihat Revisi
            </button>
            <button type="button" class="btn btn-glass-primary flex-md-grow-1" onclick="document.getElementById('popup-tanggapan').showModal(); sesuaikanResolusiCanvas();">
                <i class="bi bi-clipboard-check me-2" aria-hidden="true"></i>Lihat Tanggapan
            </button>

        <?php elseif ($statusLaporan === 'menunggu'): ?>
            <div class="d-flex flex-wrap gap-2 ms-md-auto">
                <button type="button" class="btn btn-glass-danger" onclick="document.getElementById('popup-tolak').showModal()">
                    <i class="bi bi-x-circle me-2" aria-hidden="true"></i>Reject
                </button>
                <form action="<?= base_url('petugas/setujui/' . $laporanId) ?>" method="post" class="m-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-glass-primary">
                        <i class="bi bi-check-circle me-2" aria-hidden="true"></i>Approve
                    </button>
                </form>
            </div>

        <?php elseif ($statusLaporan === 'ditolak'): ?>
            <button type="button" class="btn btn-glass-danger flex-md-grow-1" onclick="document.getElementById('popup-alasan').showModal()">
                <i class="bi bi-info-circle me-2" aria-hidden="true"></i>Lihat Alasan Penolakan
            </button>

        <?php elseif (in_array($statusLaporan, ['diproses', 'selesai', 'menunggu pengesahan'], true)): ?>
            <button type="button" class="btn btn-glass-primary flex-md-grow-1" onclick="document.getElementById('popup-tanggapan').showModal(); sesuaikanResolusiCanvas();">
                <i class="bi bi-clipboard-check me-2" aria-hidden="true"></i><?= $adaTanggapan ? 'Lihat Tanggapan' : 'Balas Laporan' ?>
            </button>

        <?php elseif ($statusLaporan === 'tindak lanjut'): ?>
            <button type="button" class="btn btn-glass-primary flex-md-grow-1" onclick="document.getElementById('popup-tanggapan').showModal(); sesuaikanResolusiCanvas();">
                <i class="bi bi-clipboard-check me-2" aria-hidden="true"></i><?= $adaTanggapan ? 'Lihat Tindakan Lanjut' : 'Balas Laporan' ?>
            </button>
        <?php endif ?>
    </section>
</div>

<!-- Dialog: Form Tolak Laporan (saat status menunggu) -->
<?php if ($statusLaporan === 'menunggu'): ?>
<dialog id="popup-tolak" class="glass-dialog dt-revisi-dialog" aria-labelledby="tolak-dialog-title">
    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
        <h3 id="tolak-dialog-title" class="h5 fw-bold mb-0" style="color: var(--gt-danger-text);">
            <i class="bi bi-x-circle me-2" aria-hidden="true"></i>Tolak Laporan
        </h3>
        <button type="button" class="dt-close-x" onclick="document.getElementById('popup-tolak').close()" aria-label="Tutup dialog">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    </div>
    <form action="<?= base_url('petugas/tolak/' . $laporanId) ?>" method="post">
        <?= csrf_field() ?>
        <label for="alasanTolak" class="form-label fw-semibold small gt-muted">Alasan penolakan:</label>
        <div class="glass-textarea-group mb-3">
            <i class="bi bi-chat-left-text" aria-hidden="true"></i>
            <textarea name="alasan" id="alasanTolak" rows="4" class="form-control" placeholder="Tuliskan alasan penolakan laporan..." required></textarea>
        </div>
        <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-glass-secondary" onclick="document.getElementById('popup-tolak').close()">Batal</button>
            <button type="submit" class="btn btn-glass-danger">Tolak Laporan</button>
        </div>
    </form>
</dialog>
<?php endif ?>

<!-- Dialog: Lihat Alasan Penolakan (saat status ditolak) -->
<?php if ($statusLaporan === 'ditolak'): ?>
<dialog id="popup-alasan" class="glass-dialog dt-revisi-dialog" aria-labelledby="alasan-dialog-title">
    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
        <h3 id="alasan-dialog-title" class="h5 fw-bold mb-0" style="color: var(--gt-danger-text);">
            <i class="bi bi-info-circle me-2" aria-hidden="true"></i>Alasan Penolakan
        </h3>
        <button type="button" class="dt-close-x" onclick="document.getElementById('popup-alasan').close()" aria-label="Tutup dialog">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    </div>
    <div class="alert alert-danger glass-alert mb-3">
        <?= nl2br(esc($laporan['alasan_ditolak'] ?? '-')) ?>
    </div>
    <div class="d-flex justify-content-end">
        <button type="button" class="btn btn-glass-secondary" onclick="document.getElementById('popup-alasan').close()">Tutup</button>
    </div>
</dialog>
<?php endif ?>

<!-- Dialog: Lihat Revisi Kepala Unit -->
<?php if ($adaRevisi): ?>
<dialog id="popup-revisi" class="glass-dialog dt-revisi-dialog" aria-labelledby="revisi-dialog-title">
    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
        <h3 id="revisi-dialog-title" class="h5 fw-bold mb-0" style="color: var(--gt-danger-text);">
            <i class="bi bi-exclamation-circle me-2" aria-hidden="true"></i><?= $isEditRev ? 'Detail Revisi' : 'Catatan Revisi dari Kepala Unit' ?>
        </h3>
        <button type="button" class="dt-close-x" onclick="document.getElementById('popup-revisi').close()" aria-label="Tutup dialog">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    </div>

    <div class="alert alert-danger glass-alert mb-3">
        <div class="small fw-bold mb-1">Catatan Kepala Unit</div>
        <?= nl2br(esc($tanggapan['catatan_revisi'] ?? '-')) ?>
    </div>

    <?php if ($revisiDiproses || $revisiSelesai): ?>
        <div class="dt-box mb-2">
            <div class="small gt-muted mb-1">Jawaban Petugas</div>
            <div class="fw-medium"><?= nl2br(esc($tanggapan['jawaban_revisi'] ?? '-')) ?></div>
        </div>
        <div class="dt-box mb-3">
            <div class="small gt-muted mb-1">Status Revisi</div>
            <span class="status-badge <?= $revisiSelesai ? 'status-success' : 'status-purple' ?>">
                <?= esc(ucfirst((string) ($tanggapan['status_revisi'] ?? '-'))) ?>
            </span>
        </div>
    <?php endif; ?>

    <div class="d-flex flex-wrap justify-content-end gap-2 pt-2 border-top" style="border-color: var(--gt-border) !important;">
        <?php if ($bisaTeruskanRevisi): ?>
            <form action="<?= site_url('petugas/ajukan/' . $laporanId) ?>" method="post" class="m-0" onsubmit="return confirm('Yakin ingin mengajukan pengesahan? Setelah diajukan, revisi tidak bisa diedit lagi.');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-glass-primary">Teruskan &amp; Ajukan</button>
            </form>
        <?php endif; ?>
        <?php if (! $sudahDirevisi && $bisaRevisi): ?>
            <button type="button" class="btn btn-glass-secondary" onclick="document.getElementById('popup-balas-revisi').showModal()">
                <?= $revisiMenunggu ? 'Balas Revisi' : 'Edit Revisi' ?>
            </button>
        <?php endif; ?>
        <button type="button" class="btn btn-glass-secondary" onclick="document.getElementById('popup-revisi').close()">Tutup</button>
    </div>
</dialog>
<?php endif; ?>

<!-- Dialog: Balas / Edit Revisi -->
<?php if ($bisaRevisi): ?>
<dialog id="popup-balas-revisi" class="glass-dialog dt-revisi-dialog" aria-labelledby="balas-revisi-title">
    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
        <h3 id="balas-revisi-title" class="h5 fw-bold mb-0">
            <i class="bi bi-reply gt-accent me-2" aria-hidden="true"></i><?= $isEditRev ? 'Edit Revisi' : 'Balas Revisi' ?>
        </h3>
        <button type="button" class="dt-close-x" onclick="document.getElementById('popup-balas-revisi').close()" aria-label="Tutup dialog">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    </div>

    <div class="dt-box mb-3">
        <div class="small gt-muted mb-1">Catatan Revisi Kepala Unit</div>
        <div class="fw-medium"><?= nl2br(esc($tanggapan['catatan_revisi'] ?? '-')) ?></div>
    </div>

    <form id="formRevisi" action="<?= esc(base_url('petugas/revisi/' . $laporanId), 'attr') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <div class="form-label fw-semibold small gt-muted mb-2">Status Revisi</div>
            <div class="dt-pill-group">
                <label class="dt-pill-option">
                    <input type="radio" name="statusRevisi" value="diproses" <?= $statusRev === 'diproses' ? 'checked' : '' ?> required>
                    <span>Diproses</span>
                </label>
                <label class="dt-pill-option">
                    <input type="radio" name="statusRevisi" value="selesai" <?= $statusRev === 'selesai' ? 'checked' : '' ?>>
                    <span>Selesai</span>
                </label>
            </div>
        </div>

        <div class="mb-3">
            <label for="jawabanRevisi" class="form-label fw-semibold small gt-muted">Jawaban Revisi</label>
            <div class="glass-textarea-group">
                <i class="bi bi-chat-left-text" aria-hidden="true"></i>
                <textarea name="jawabanRevisi" id="jawabanRevisi" rows="4" class="form-control" required><?= esc($jawabanRev) ?></textarea>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-glass-secondary" onclick="document.getElementById('popup-balas-revisi').close()">Batal</button>
            <button type="submit" class="btn btn-glass-primary">
                <?= $isEditRev ? 'Update Balasan' : 'Submit Balasan' ?>
            </button>
        </div>
    </form>
</dialog>
<?php endif; ?>

<!-- Dialog: Tindak Lanjut & Form Tanggapan Petugas -->
<?php if ($bisaTindakLanjut): ?>
<dialog id="popup-tanggapan" class="glass-dialog dt-tanggapan-dialog" aria-labelledby="tanggapan-dialog-title">
    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
        <div>
            <h3 id="tanggapan-dialog-title" class="h5 fw-bold mb-1">
                <i class="bi bi-clipboard-check gt-accent me-2" aria-hidden="true"></i>Tindak Lanjut Petugas
            </h3>
            <?php if ($adaTanggapan): ?>
                <?php
                $stPenanganan = strtolower($statusPenanganan);
                $stPenClass   = ['selesai' => 'status-success', 'ditolak' => 'status-danger', 'menunggu' => 'status-warn'][$stPenanganan] ?? 'status-info';
                ?>
                <span class="status-badge <?= $stPenClass ?>">
                    <?= esc($statusPenanganan !== '' ? ucwords(str_replace('_', ' ', $statusPenanganan)) : '-') ?>
                </span>
            <?php endif ?>
        </div>
        <button type="button" class="dt-close-x" onclick="document.getElementById('popup-tanggapan').close()" aria-label="Tutup dialog">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    </div>

    <!-- Mode Lihat Tanggapan -->
    <?php if ($adaTanggapan): ?>
        <div id="view-tanggapan" <?= $modeEditAwal ? 'style="display:none"' : '' ?>>
            <?php if ($statusLaporan === 'menunggu pengesahan'): ?>
                <div class="alert alert-info glass-alert mb-3">
                    <i class="bi bi-hourglass-split me-2" aria-hidden="true"></i>Sedang Dalam Proses Pengesahan.
                </div>
            <?php endif; ?>

            <div class="dt-box d-flex align-items-center gap-3 mb-2 py-2 px-3">
                <i class="bi bi-person-badge fs-5 gt-accent" aria-hidden="true"></i>
                <div style="min-width: 0;">
                    <div class="small gt-muted">Ditangani oleh</div>
                    <div class="fw-semibold"><?= esc($namaPetugasTampil) ?></div>
                </div>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-12 <?= ! empty($tanggapan['target_penyelesaian']) ? 'col-sm-6' : '' ?>">
                    <div class="dt-box">
                        <div class="small gt-muted mb-1">Tanggal Pemeriksaan</div>
                        <div class="fw-semibold"><?= esc($tanggapan['tanggal_pemeriksaan'] ?? '-') ?></div>
                    </div>
                </div>
                <?php if (! empty($tanggapan['target_penyelesaian'])): ?>
                    <div class="col-12 col-sm-6">
                        <div class="dt-box">
                            <div class="small gt-muted mb-1">Target Penyelesaian</div>
                            <div class="fw-semibold"><?= esc($tanggapan['target_penyelesaian']) ?></div>
                        </div>
                    </div>
                <?php endif ?>
            </div>

            <div class="dt-box mb-2">
                <div class="small gt-muted mb-1">Hasil Pemeriksaan</div>
                <div class="fw-medium"><?= nl2br(esc($tanggapan['hasil_pemeriksaan'] ?? '-')) ?></div>
            </div>

            <div class="dt-box mb-3">
                <div class="small gt-muted mb-1">Tindakan yang Dilakukan</div>
                <div class="fw-medium"><?= nl2br(esc($tanggapan['tindakan_dilakukan'] ?? '-')) ?></div>
            </div>

            <?php if (! empty($fotoBalasan)): ?>
                <div class="mb-3">
                    <div class="small fw-semibold mb-2">Dokumentasi Petugas (<?= count($fotoBalasan) ?>)</div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($fotoBalasan as $f): ?>
                            <?php $urlFoto = esc(base_url($f['file_path']), 'attr'); ?>
                            <a href="<?= $urlFoto ?>" target="_blank" rel="noopener" class="dt-tanggapan-foto" title="Buka foto ukuran penuh">
                                <img src="<?= $urlFoto ?>" alt="Foto balasan" class="w-100 h-100 object-fit-cover">
                            </a>
                        <?php endforeach ?>
                    </div>
                </div>
            <?php endif ?>

            <?php if (! empty($tanggapan['tanda_tangan'])): ?>
                <div class="mb-3">
                    <div class="small fw-semibold mb-2">Tanda Tangan Petugas</div>
                    <div class="dt-box d-inline-flex align-items-center justify-content-center p-2">
                        <img src="<?= esc(base_url('uploads/tanda_tangan/petugas/' . $tanggapan['tanda_tangan']), 'attr') ?>" height="76" alt="Tanda tangan petugas" class="dt-ttd">
                    </div>
                </div>
            <?php endif ?>
        </div>
    <?php endif ?>

    <!-- Mode Form Tanggapan -->
    <div id="form-tanggapan" <?= ($adaTanggapan && ! $modeEditAwal) ? 'style="display:none"' : '' ?>>
        <form id="formTanggapan" action="<?= esc(base_url('petugas/tanggapan/' . $laporanId), 'attr') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <?php if (! empty($validationErrors)): ?>
                <div class="alert alert-danger glass-alert mb-3">
                    <ul class="mb-0 ps-3">
                        <?php foreach ($validationErrors as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif ?>

            <div class="mb-3">
                <div class="form-label fw-semibold small gt-muted mb-2">Status Penanganan</div>
                <div class="dt-pill-group">
                    <label class="dt-pill-option">
                        <input type="radio" name="statusPenanganan" value="selesai" <?= $statusVal === 'selesai' ? 'checked' : '' ?> required>
                        <span>Selesai</span>
                    </label>
                    <label class="dt-pill-option">
                        <input type="radio" name="statusPenanganan" value="dalam proses" <?= $statusVal === 'dalam proses' ? 'checked' : '' ?>>
                        <span>Dalam Proses</span>
                    </label>
                    <label class="dt-pill-option">
                        <input type="radio" name="statusPenanganan" value="menunggu pengadaan/penggantian" <?= $statusVal === 'menunggu pengadaan/penggantian' ? 'checked' : '' ?>>
                        <span>Menunggu Pengadaan</span>
                    </label>
                    <label class="dt-pill-option">
                        <input type="radio" name="statusPenanganan" value="diteruskan ke unit terkait" <?= $statusVal === 'diteruskan ke unit terkait' ? 'checked' : '' ?>>
                        <span>Diteruskan</span>
                    </label>
                </div>
            </div>

            <div class="mb-3">
                <label for="hasilPemeriksaan" class="form-label fw-semibold small gt-muted">Hasil Pemeriksaan</label>
                <div class="glass-textarea-group">
                    <i class="bi bi-file-earmark-check" aria-hidden="true"></i>
                    <textarea name="hasilPemeriksaan" id="hasilPemeriksaan" rows="3" maxlength="500" class="form-control" placeholder="Hasil pemeriksaan petugas..." required><?= esc($hasilVal) ?></textarea>
                </div>
            </div>

            <div class="mb-3">
                <label for="tindakan" class="form-label fw-semibold small gt-muted">Tindakan yang Dilakukan</label>
                <div class="glass-textarea-group">
                    <i class="bi bi-tools" aria-hidden="true"></i>
                    <textarea name="tindakan" id="tindakan" rows="3" maxlength="500" class="form-control" placeholder="Tindakan yang dilakukan oleh petugas..." required><?= esc($tindakanVal) ?></textarea>
                </div>
            </div>

            <div class="mb-3">
                <label for="fotoBalasan" class="form-label fw-semibold small gt-muted">Foto Balasan (maks 5, per foto 2 MB)</label>
                <?php if (! empty($fotoBalasan)): ?>
                    <div class="small gt-muted mb-1">Foto saat ini (centang untuk menghapus):</div>
                    <div class="dt-foto-grid mb-2">
                        <?php foreach ($fotoBalasan as $f): ?>
                            <label class="d-flex flex-column gap-1 small">
                                <img src="<?= esc(base_url($f['file_path']), 'attr') ?>" alt="Foto balasan">
                                <span><input type="checkbox" name="hapusFoto[]" value="<?= (int) $f['id'] ?>"> Hapus</span>
                            </label>
                        <?php endforeach ?>
                    </div>
                <?php endif ?>

                <input type="file" name="foto[]" id="fotoBalasan" class="form-control" accept="image/jpeg,image/png" multiple>
                <div class="mt-2 d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-glass-secondary btn-sm" id="btnKameraBalasan">
                        <i class="bi bi-camera me-1" aria-hidden="true"></i>Ambil dengan Kamera
                    </button>
                    <input type="file" id="kameraBawaan" accept="image/*" capture="environment" style="display:none">
                </div>

                <div id="areaKamera" style="display:none;" class="mt-2">
                    <video id="videoBalasan" autoplay playsinline muted class="w-100 rounded-3 bg-dark"></video>
                    <div class="d-flex gap-2 mt-2">
                        <button type="button" class="btn btn-glass-primary btn-sm" id="btnJepretBalasan">Ambil Foto</button>
                        <button type="button" class="btn btn-glass-secondary btn-sm" id="btnTutupKamera">Tutup Kamera</button>
                    </div>
                </div>
                <div id="previewBalasan" class="dt-foto-grid"></div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-12 col-md-7">
                    <div class="form-label fw-semibold small gt-muted mb-2">Tanda Tangan Petugas</div>
                    <?php if ($isEdit && ! empty($ttdLama)): ?>
                        <div class="dt-box p-2 mb-2 text-center">
                            <div class="small gt-muted mb-1">Tanda tangan saat ini:</div>
                            <img src="<?= esc(base_url('uploads/tanda_tangan/petugas/' . $ttdLama), 'attr') ?>" alt="Tanda tangan saat ini" class="dt-ttd" style="max-height: 60px;">
                        </div>
                    <?php endif ?>
                    <canvas id="ttd" class="dt-ttd-pad" width="320" height="130"></canvas>
                    <input type="hidden" name="ttdData" id="ttdData">
                    <button type="button" class="btn btn-glass-secondary btn-sm mt-2" onclick="hapus()">Hapus TTD</button>
                </div>

                <div class="col-12 col-md-5 d-flex flex-column gap-3">
                    <div>
                        <label for="tanggalPemeriksaan" class="form-label fw-semibold small gt-muted">Tanggal Pemeriksaan</label>
                        <div class="glass-input-group">
                            <i class="bi bi-calendar3" aria-hidden="true"></i>
                            <input type="date" name="tanggalPemeriksaan" id="tanggalPemeriksaan" class="form-control" value="<?= esc($tglPeriksa) ?>" required>
                        </div>
                    </div>
                    <div>
                        <label for="target" class="form-label fw-semibold small gt-muted">Target Penyelesaian</label>
                        <div class="glass-input-group">
                            <i class="bi bi-calendar-check" aria-hidden="true"></i>
                            <input type="date" name="target" id="target" class="form-control" value="<?= esc($targetVal) ?>">
                        </div>
                    </div>
                    <div class="dt-box py-2 px-3">
                        <div class="small gt-muted">Petugas</div>
                        <div class="fw-semibold"><?= esc($namaPetugasTampil) ?></div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-glass-primary">
                    <?= $isEdit ? 'Update Balasan' : 'Submit Balasan' ?>
                </button>
            </div>
        </form>
    </div>

    <!-- Footer Dialog -->
    <div class="d-flex flex-wrap justify-content-end gap-2 pt-3 mt-3 border-top" style="border-color: var(--gt-border) !important;">
        <?php if ($adaTanggapan && in_array($statusLaporan, ['diproses', 'tindak lanjut'], true)): ?>
            <button type="button" id="btn-edit-vox" class="btn btn-glass-primary btn-sm" onclick="bukaEdit()" <?= $modeEditAwal ? 'style="display:none"' : '' ?>>
                <i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit
            </button>
            <button type="button" id="btn-batal-vox" class="btn btn-glass-secondary btn-sm" onclick="batalEdit()" <?= $modeEditAwal ? '' : 'style="display:none"' ?>>Batal Edit</button>
        <?php endif ?>

        <?php if ($statusPenanganan === 'selesai' && $statusLaporan === 'diproses'): ?>
            <form action="<?= site_url('petugas/ajukan/' . $laporanId) ?>" method="post" class="m-0" onsubmit="return confirm('Yakin ingin mengajukan pengesahan? Setelah diajukan, tanggapan tidak bisa diedit lagi.');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-glass-primary btn-sm">
                    <i class="bi bi-send-check me-1" aria-hidden="true"></i>Ajukan Pengesahan
                </button>
            </form>
        <?php endif ?>

        <button type="button" class="btn btn-glass-secondary btn-sm" onclick="document.getElementById('popup-tanggapan').close()">Tutup</button>
    </div>
</dialog>
<?php endif ?>

<script>
(() => {
    const isEditMode = <?= $isEdit ? 'true' : 'false' ?>;
    const bukaDialog = <?= $modeEditAwal ? 'true' : 'false' ?>;
    const canvas = document.getElementById('ttd');
    const formTanggapan = document.getElementById('formTanggapan');
    const ttdDataInput = document.getElementById('ttdData');
    const ctx = canvas ? canvas.getContext('2d') : null;
    let lagiGambar = false;
    let adaTtd = false;

    window.sesuaikanResolusiCanvas = function() {
        if (!canvas || !ctx) return;
        const rect = canvas.getBoundingClientRect();
        if (rect.width > 0 && rect.height > 0) {
            canvas.width = Math.round(rect.width);
            canvas.height = Math.round(rect.height);
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
            ctx.strokeStyle = '#0f172a';
            adaTtd = false;
        }
    };
    window.addEventListener('resize', window.sesuaikanResolusiCanvas);

    function posisi(e) {
        const r = canvas.getBoundingClientRect();
        return { x: e.clientX - r.left, y: e.clientY - r.top };
    }

    window.hapus = function() {
        if (!canvas || !ctx) return;
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        if (ttdDataInput) ttdDataInput.value = '';
        adaTtd = false;
    };

    if (canvas && formTanggapan) {
        canvas.addEventListener('pointerdown', (e) => {
            lagiGambar = true;
            const p = posisi(e);
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            canvas.setPointerCapture(e.pointerId);
        });
        canvas.addEventListener('pointermove', (e) => {
            if (!lagiGambar) return;
            const p = posisi(e);
            ctx.lineTo(p.x, p.y);
            ctx.stroke();
            adaTtd = true;
        });
        canvas.addEventListener('pointerup', () => { lagiGambar = false; });

        formTanggapan.addEventListener('submit', (e) => {
            if (!isEditMode && !adaTtd) {
                e.preventDefault();
                alert('Tanda tangan wajib diisi.');
                return;
            }
            if (ttdDataInput) {
                ttdDataInput.value = adaTtd ? canvas.toDataURL('image/png') : '';
            }
        });
    }

    function tampil(id, show) {
        const el = document.getElementById(id);
        if (el) el.style.display = show ? '' : 'none';
    }

    window.bukaEdit = function() {
        tampil('view-tanggapan', false);
        tampil('form-tanggapan', true);
        tampil('btn-edit-vox', false);
        tampil('btn-batal-vox', true);
        window.sesuaikanResolusiCanvas();
    };

    window.batalEdit = function() {
        tampil('form-tanggapan', false);
        tampil('view-tanggapan', true);
        tampil('btn-batal-vox', false);
        tampil('btn-edit-vox', true);
    };

    // Foto balasan: dari file atau kamera, maksimal 5
    const inputBalasan = document.getElementById('fotoBalasan');
    if (inputBalasan) {
        const video = document.getElementById('videoBalasan');
        const areaKamera = document.getElementById('areaKamera');
        const kameraBawaan = document.getElementById('kameraBawaan');
        let daftarFotoBaru = [];
        let stream = null;

        function tambahFoto(files) {
            daftarFotoBaru = daftarFotoBaru.concat(files);
            if (daftarFotoBaru.length > 5) {
                alert('Maksimal 5 foto.');
                daftarFotoBaru = daftarFotoBaru.slice(0, 5);
            }
            const dt = new DataTransfer();
            const preview = document.getElementById('previewBalasan');
            preview.innerHTML = '';
            daftarFotoBaru.forEach((file) => {
                dt.items.add(file);
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = file.name;
                preview.appendChild(img);
            });
            inputBalasan.files = dt.files;
        }

        function tutupKamera() {
            if (stream) stream.getTracks().forEach((t) => t.stop());
            stream = null;
            if (areaKamera) areaKamera.style.display = 'none';
        }

        inputBalasan.addEventListener('change', () => tambahFoto(Array.from(inputBalasan.files)));
        kameraBawaan?.addEventListener('change', () => {
            tambahFoto(Array.from(kameraBawaan.files));
            kameraBawaan.value = '';
        });

        document.getElementById('btnKameraBalasan')?.addEventListener('click', async () => {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                kameraBawaan?.click();
                return;
            }
            if (stream) return;
            try {
                stream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: { ideal: 'environment' } }
                });
                video.srcObject = stream;
                areaKamera.style.display = '';
            } catch (err) {
                alert('Kamera tidak bisa diakses. Cek izin kamera di browser.');
            }
        });

        document.getElementById('btnJepretBalasan')?.addEventListener('click', () => {
            if (!video.videoWidth) return;
            const skala = Math.min(1, 1600 / Math.max(video.videoWidth, video.videoHeight));
            const kanvas = document.createElement('canvas');
            kanvas.width = Math.round(video.videoWidth * skala);
            kanvas.height = Math.round(video.videoHeight * skala);
            kanvas.getContext('2d').drawImage(video, 0, 0, kanvas.width, kanvas.height);
            kanvas.toBlob((blob) => {
                if (blob) {
                    tambahFoto([new File([blob], 'kamera-' + Date.now() + '.jpg', { type: 'image/jpeg' })]);
                }
            }, 'image/jpeg', 0.85);
        });

        document.getElementById('btnTutupKamera')?.addEventListener('click', tutupKamera);
        document.getElementById('popup-tanggapan')?.addEventListener('close', tutupKamera);
    }

    // Tutup dialog saat klik area backdrop luar
    ['popup-tanggapan', 'popup-alasan', 'popup-tolak', 'popup-revisi', 'popup-balas-revisi'].forEach((id) => {
        const dlg = document.getElementById(id);
        dlg?.addEventListener('click', (event) => {
            if (event.target === dlg) {
                dlg.close();
            }
        });
    });

    if (bukaDialog) {
        const dlg = document.getElementById('popup-tanggapan');
        if (dlg) {
            dlg.showModal();
            window.sesuaikanResolusiCanvas();
        }
    }
})();
</script>
<?= $this->endSection() ?>