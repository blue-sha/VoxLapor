<?= $this->extend('layout/main') ?>
<?= $this->section('styles') ?>
<style>
    .detail-card {
        border: 1px solid #d5d9e2;
        border-radius: .75rem;
        overflow: hidden;
    }

    .detail-card-heading {
        background-color: #1304E3;
        color: #fff;
        padding: .55rem .85rem;
    }

    .detail-summary-item {
        min-width: 0;
        padding: .65rem .85rem;
    }

    .detail-summary-item+.detail-summary-item {
        border-left: 1px solid #dee2e6;
    }

    .detail-location-value {
        background-color: #eef1ff;
        color: #1636a8;
        overflow-wrap: anywhere;
    }

    .detail-avatar {
        width: 76px;
        height: 76px;
        background-color: #07114A;
    }

    .detail-documentation-image {
        width: 100%;
        min-width: 180px;
        max-width: 480px;
        min-height: 140px;
        max-height: 320px;
        object-fit: contain;
        background-color: #f8f9fa;
    }

    @media (max-width: 575.98px) {
        .detail-summary-item+.detail-summary-item {
            border-left: 0;
            border-top: 1px solid #dee2e6;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php /** @var array $laporan */ ?>

<div class="container py-4">
    <section class="detail-card bg-white shadow-sm mb-3" aria-labelledby="detail-title">
        <div class="detail-card-heading">
            <h1 id="detail-title" class="h5 fw-bold mb-1">Informasi Detail</h1>
            <p class="small mb-0">Rincian informasi laporan pengaduan.</p>
        </div>
        <div class="row g-0">
            <div class="col-12 col-sm-4 detail-summary-item">
                <div class="fw-bold text-primary"><?= esc($laporan['nomor_laporan'] ?? '-') ?></div>
                <div class="small text-secondary">Nomor Pengaduan</div>
            </div>
            <div class="col-12 col-sm-4 detail-summary-item">
                <div class="fw-bold text-primary"><?= esc($laporan['created_at'] ?? '-') ?></div>
                <div class="small text-secondary">Waktu Pengaduan</div>
            </div>
            <div class="col-12 col-sm-4 detail-summary-item">
                <div class="fw-bold text-primary"><?= esc($laporan['objek'] ?? '-') ?></div>
                <div class="small text-secondary">Jenis Keluhan</div>
            </div>
        </div>
    </section>

    <section class="detail-card bg-white shadow-sm mb-3" aria-labelledby="pelapor-title">
        <div class="detail-card-heading d-flex align-items-center gap-2">
            <i class="bi bi-person-fill" aria-hidden="true"></i>
            <h2 id="pelapor-title" class="h6 fw-bold mb-0">Identitas Pelapor</h2>
        </div>
        <div class="d-flex flex-column flex-sm-row align-items-center align-items-sm-start gap-3 p-3">
            <div class="detail-avatar rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0">
                <?php if (! empty($laporan['foto_pelapor'])): ?>
                    <img
                        src="<?= esc(base_url('uploads/pelapor/' . $laporan['foto_pelapor']), 'attr') ?>"
                        alt="Foto <?= esc($laporan['nama_pelapor'] ?? 'pelapor', 'attr') ?>"
                        class="w-100 h-100 rounded-circle object-fit-cover">
                <?php else: ?>
                    <i class="bi bi-person-fill display-5" aria-hidden="true"></i>
                <?php endif; ?>
            </div>
            <div class="text-center text-sm-start">
                <h3 class="h6 fw-bold text-primary mb-2"><?= esc($laporan['nama_pelapor'] ?? '-') ?></h3>
                <div class="small text-body-secondary mb-1">
                    <i class="bi bi-envelope me-1" aria-hidden="true"></i><?= esc($laporan['kontak'] ?? '-') ?>
                </div>
                <div class="small text-body-secondary mb-1">
                    <i class="bi bi-building me-1" aria-hidden="true"></i><?= esc($laporan['unit_program'] ?? '-') ?>
                </div>
                <div class="small text-body-secondary mb-2">
                    <i class="bi bi-person-vcard me-1" aria-hidden="true"></i>NIP/NIDN: <?= esc($laporan['no_identitas'] ?? '-') ?>
                </div>
                <span class="badge rounded-pill text-bg-primary"><?= esc($laporan['jabatan'] ?? '-') ?></span>
            </div>
        </div>
    </section>

    <div class="row g-3 mb-3">
        <div class="col-12 col-md-7">
            <section class="detail-card bg-white shadow-sm h-100" aria-labelledby="keluhan-title">
                <div class="detail-card-heading d-flex align-items-center gap-2">
                    <i class="bi bi-chat-dots-fill" aria-hidden="true"></i>
                    <h2 id="keluhan-title" class="h6 fw-bold mb-0">Uraian Keluhan</h2>
                </div>
                <div class="p-3">
                    <p class="mb-0"><?= nl2br(esc($laporan['keluhan'] ?? '-')) ?></p>
                </div>
            </section>
        </div>

        <div class="col-12 col-md-5">
            <section class="detail-card bg-white shadow-sm h-100" aria-labelledby="lokasi-title">
                <div class="detail-card-heading d-flex align-items-center gap-2">
                    <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                    <h2 id="lokasi-title" class="h6 fw-bold mb-0">Informasi Lokasi</h2>
                </div>
                <div class="d-grid gap-2 p-3">
                    <div class="detail-location-value rounded px-3 py-2 small">
                        <i class="bi bi-buildings-fill me-2" aria-hidden="true"></i>
                        <strong>Gedung:</strong> <?= esc($laporan['gedung'] ?? '-') ?>
                    </div>
                    <div class="detail-location-value rounded px-3 py-2 small">
                        <i class="bi bi-layers-fill me-2" aria-hidden="true"></i>
                        <strong>Lantai:</strong> <?= esc($laporan['lantai'] ?? '-') ?>
                    </div>
                    <div class="detail-location-value rounded px-3 py-2 small">
                        <i class="bi bi-door-open-fill me-2" aria-hidden="true"></i>
                        <strong>Ruangan:</strong> <?= esc($laporan['ruangan'] ?? '-') ?>
                    </div>
                    <div class="detail-location-value rounded px-3 py-2 small">
                        <i class="bi bi-calendar-event me-2" aria-hidden="true"></i>
                        <strong>Tanggal ditemukan:</strong> <?= esc($laporan['tanggal_ditemukan'] ?? '-') ?>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-md-7">
            <section class="detail-card bg-white shadow-sm h-100" aria-labelledby="dampak-title">
                <div class="detail-card-heading d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                    <h2 id="dampak-title" class="h6 fw-bold mb-0">Dampak yang Ditimbulkan</h2>
                </div>
                <div class="p-3">
                    <p class="mb-2"><?= nl2br(esc($laporan['dampak'] ?? '-')) ?></p>
                    <div class="small text-secondary mb-1">Tingkat prioritas</div>
                    <span class="badge rounded-pill text-bg-primary"><?= esc($laporan['prioritas'] ?? '-') ?></span>
                </div>
            </section>
        </div>

        <div class="col-12 col-md-5">
            <section class="detail-card bg-white shadow-sm h-100" aria-labelledby="signature-title">
                <div class="detail-card-heading d-flex align-items-center gap-2">
                    <i class="bi bi-pen-fill" aria-hidden="true"></i>
                    <h2 id="signature-title" class="h6 fw-bold mb-0">Tanda Tangan Pelapor</h2>
                </div>
                <?php if (! empty(esc($laporan['tanda_tangan']))): ?>
                    <img src="<?= esc(base_url('uploads/tanda_tangan/pelapor/' . $laporan['tanda_tangan'])); ?>" alt="">
                <?php else: ?>
                    <div class="p-3 d-flex align-items-center justify-content-center text-center text-secondary small" style="min-height: 100px;">
                        Data tanda tangan belum tersedia.
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>

    <section class="detail-card bg-white shadow-sm mb-4" aria-labelledby="dokumentasi-title">
        <div class="detail-card-heading d-flex align-items-center gap-2">
            <i class="bi bi-camera-fill" aria-hidden="true"></i>
            <h2 id="dokumentasi-title" class="h6 fw-bold mb-0">Dokumentasi</h2>
        </div>
        <div class="p-3">
            <div class="d-flex justify-content-center">
                <?php foreach ($laporanFoto as $foto): ?>
                    <img
                        src="<?= esc(base_url($foto['file_path']), 'attr') ?>"
                        class="img-fluid rounded detail-documentation-image"
                        alt="Foto dokumentasi laporan" style="max-width: 5rem;">
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <section class="container mb-4">
        <?php if ($laporan['status'] === 'ditolak'): ?>
            <button type="button" onclick="document.getElementById('popup-alasan').showModal()">Lihat Alasan Penolakan</button>

            <dialog id="popup-alasan">
                <h3>Alasan Penolakan</h3>
                <p style="color:red"><?= nl2br(esc($laporan['alasan_ditolak'] ?? '-')) ?></p>
                <button type="button" onclick="document.getElementById('popup-alasan').close()">Tutup</button>
            </dialog>
        <?php elseif ($status === "menunggu"): ?>
            <span class="badge bg-secondary"><?= esc(ucfirst($status)) ?></span>
            <?php if ($bisaEdit): ?>
                <a href="<?= base_url('user/lapor/edit/' . $laporan['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
                <?php endif ?>
            <?php endif ?>
        <?php else: ?>
            <button type="button" class="btn btn-followup"
                onclick="document.getElementById('popup-tanggapan').showModal()">Lihat Tindak Lanjut Petugas</button>
        <?php endif ?>
             <?php if ($status === "menunggu" || $status === "ditolak"): ?>
                    <form action="<?= base_url('user/lapor/hapus') ?>" method="post" class="d-inline"
                        onsubmit="return confirm('Yakin hapus laporan ini? Tidak bisa dibatalkan.')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= esc($laporan['id']) ?>">
                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus Laporan</button>
                    </form>
                    <?php endif?>
    </section>
</div>
<dialog id="popup-tanggapan">
    <h3>Tindak Lanjut Petugas</h3>

    <?php if ($tanggapan): ?>
        <p><b>Tanggal pemeriksaan:</b> <?= esc($tanggapan['tanggal_pemeriksaan']) ?></p>
        <p><b>Hasil pemeriksaan:</b><br><?= nl2br(esc($tanggapan['hasil_pemeriksaan'])) ?></p>
        <p><b>Tindakan yang dilakukan:</b><br><?= nl2br(esc($tanggapan['tindakan_dilakukan'])) ?></p>
        <p><b>Status penanganan:</b> <?= esc(ucwords(str_replace('_', ' ', $tanggapan['status_penanganan']))) ?></p>

        <?php if (! empty($tanggapan['target_penyelesaian'])): ?>
            <p><b>Target penyelesaian:</b> <?= esc($tanggapan['target_penyelesaian']) ?></p>
        <?php endif ?>

        <?php if (! empty($tanggapan['ttd'])): ?>
            <p><b>Tanda tangan petugas:</b></p>
            <img src="<?= base_url('uploads/tandatangan/petugas/' . esc($tanggapan['ttd'], 'attr')) ?>" height="80" alt="Tanda tangan petugas">
        <?php endif ?>
        <?php foreach ($tanggapanFoto as $foto): ?>
            <img src="<?= esc(base_url($foto['file_path'])); ?>" alt="Dokumentasi Petugas" style="max-width: 5rem;">
        <?php endforeach; ?>
    <?php else: ?>
        <p>Blm ada balasan dari Petugas</p>
    <?php endif ?>


    <br>
    <button type="button" onclick="document.getElementById('popup-tanggapan').close()">Tutup</button>
</dialog>

<?= $this->endSection() ?>