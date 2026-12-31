<?= $this->extend('layout/main') ?>
<?= $this->section('styles') ?>
<style>
    .dt-box {
        height: 100%;
        padding: .5rem 1rem;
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
    }
    /* Tanda tangan dibalik hanya pada mode gelap */
    :root:not([data-theme="light"]) .dt-ttd {
        filter: invert(1) brightness(2);
    }

    /* Popup Konfirmasi Hapus Laporan */
    .dt-hapus-dialog {
        max-width: 440px;
        width: min(92vw, 440px);
        text-align: center;
    }
    .dt-hapus-icon {
        width: 56px;
        height: 56px;
        margin: 0 auto 1rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        background: var(--gt-danger-bg);
        color: var(--gt-danger-text);
        border: 1px solid var(--gt-danger-border);
    }
    .dt-hapus-summary {
        text-align: left;
        padding: .75rem .95rem;
        border-radius: var(--gt-radius-input);
        background: var(--gt-field);
        border: 1px solid var(--gt-field-border);
        margin-bottom: 1rem;
    }
    .dt-hapus-dialog .spinner-border {
        width: .95rem;
        height: .95rem;
        border-width: .15em;
    }

    /* Popup Tindak Lanjut Petugas */
    .dt-tanggapan-dialog {
        width: min(94vw, 600px);
        max-height: 88vh;
        overflow-y: auto;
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
        transition: transform .16s ease, border-color .16s ease;
    }
    .dt-tanggapan-foto:hover {
        transform: scale(1.03);
        border-color: var(--glass-primary);
    }
    .dt-empty-state {
        padding: 1.5rem 1rem;
        border-radius: var(--gt-radius-input);
        border: 1px dashed var(--gt-border);
        background: var(--gt-field);
        text-align: center;
        color: var(--gt-muted);
    }
</style>

<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php /** @var array $laporan */ ?>
<?php
$statusTampil = (string) ($status ?? ($laporan['status'] ?? '-'));
$statusClass = ['menunggu' => 'status-warn', 'ditolak' => 'status-danger', 'selesai' => 'status-success'][$statusTampil] ?? 'status-info';
$prioritasText = ucwords(str_replace('_', ' ', (string) ($laporan['prioritas'] ?? '-')));
$daftarFoto = $laporanFoto ?? [];
$rawTanggal = $laporan['created_at'] ?? ($laporan['tanggal_laporan'] ?? null);
$tanggalTtd = ! empty($rawTanggal) ? date('d-m-Y', strtotime((string) $rawTanggal)) : '-';
?>

<div class="container py-4">
    <header class="container pt-5 pb-3">
        <div class="d-flex align-items-center gap-3 gap-md-4">
            <div class="glass-icon-box">
                <i class="bi bi-file-earmark-text-fill" style="transform: none;" aria-hidden="true"></i>
            </div>
            <div>
                <h1 class="fw-bold mb-1 display-5">Detail <span class="gt-accent">Laporan</span></h1>
                <p class="fw-semibold mb-0 opacity-90" style="max-width: 560px;">
                    Berikut rincian laporan yang Anda kirim dan perkembangan penanganannya.
                </p>
            </div>
        </div>
    </header>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger glass-alert"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif ?>

    <section class="glass-card-light p-3 mb-3">
        <div class="row g-3">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="glass-card h-100 py-2 px-3">
                    <div>Nomor Pengaduan</div>
                    <div class="fw-semibold gt-accent"><?= esc($laporan['nomor_laporan'] ?? '-') ?></div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="glass-card h-100 py-2 px-3">
                    <div>Waktu Pengaduan</div>
                    <div class="fw-semibold"><?= esc($laporan['created_at'] ?? '-') ?></div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="glass-card h-100 py-2 px-3">
                    <div>Jenis Keluhan</div>
                    <div class="fw-semibold"><?= esc($laporan['objek'] ?? '-') ?></div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="glass-card h-100 py-2 px-3">
                    <div class="mb-1">Tanggapan Petugas</div>
                    <span class="status-badge <?= $statusClass ?>"><?= esc(ucwords(str_replace('_', ' ', $statusTampil))) ?></span>
                </div>
            </div>
        </div>
    </section>

    <section class="glass-card-light p-4 p-md-5 mb-4" aria-labelledby="pelapor-title">
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="step-badge">1</span>
            <h2 id="pelapor-title" class="step-title mb-0">Identitas pelapor</h2>
        </div>

        <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom">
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
            <?php foreach ([
                ['NIP / NIDN', 'no_identitas', 'bi-person-vcard'],
                ['NO. HP / Email', 'kontak', 'bi-envelope'],
                ['Jurusan', 'jurusan', 'bi-mortarboard'],
                ['UNIT / Program Studi', 'unit_program', 'bi-building'],
            ] as [$label, $kolom, $ikon]): ?>
                <div class="col-md-6">
                    <div class="dt-box d-flex align-items-center gap-3">
                        <i class="bi <?= $ikon ?> fs-5 gt-accent" aria-hidden="true"></i>
                        <div style="min-width: 0;">
                            <div class="small gt-muted"><?= esc($label) ?></div>
                            <div class="fw-semibold"><?= esc($laporan[$kolom] ?? '-') ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="glass-card-light p-4 p-md-5 mb-4">
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="step-badge">2</span>
            <h2 class="step-title mb-0">Lokasi, jenis keluhan dan uraian</h2>
        </div>

        <div class="row g-3">
            <?php foreach ([
                'Gedung' => 'gedung',
                'Lantai' => 'lantai',
                'Ruangan' => 'ruangan',
                'Jenis Keluhan' => 'objek',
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
                <span class="priority-pill priority-<?= esc(strtolower((string) ($laporan['prioritas'] ?? '')), 'attr') ?>"><?= esc($prioritasText) ?></span>
            </div>
        </div>

        <div class="fw-semibold mb-3">Lampiran foto (<?= count($daftarFoto) ?>)</div>
        <?php if (count($daftarFoto) > 0): ?>
            <div class="d-flex flex-wrap gap-3">
                <?php foreach ($daftarFoto as $foto): ?>
                    <a href="<?= esc(base_url($foto['file_path']), 'attr') ?>" target="_blank" class="dt-foto d-block">
                        <img src="<?= esc(base_url($foto['file_path']), 'attr') ?>" class="w-100 h-100 object-fit-cover" alt="Foto dokumentasi laporan">
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="dt-box gt-muted small py-3">
                <i class="bi bi-image me-2" aria-hidden="true"></i>Tidak ada dokumentasi foto yang dilampirkan.
            </div>
        <?php endif; ?>
    </section>

    <section class="glass-card-light p-4 p-md-5 mb-4" aria-labelledby="signature-title">
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="step-badge">4</span>
            <h2 id="signature-title" class="step-title mb-0">Tanda tangan</h2>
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

    <section class="d-flex flex-column flex-md-row align-items-md-center gap-3 mb-5">
        <a href="<?= site_url('user/dashboard') ?>" class="btn btn-glass-secondary">
            <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Kembali
        </a>

        <?php if ($laporan['status'] === 'ditolak'): ?>
            <button type="button" class="btn btn-glass-primary flex-md-grow-1"
                onclick="document.getElementById('popup-alasan').showModal()">Lihat Alasan Penolakan</button>

            <dialog id="popup-alasan" class="glass-dialog">
                <h3 class="h5 fw-bold">Alasan Penolakan</h3>
                <div class="alert alert-danger glass-alert"><?= nl2br(esc($laporan['alasan_ditolak'] ?? '-')) ?></div>
                <button type="button" class="btn btn-glass-secondary" onclick="document.getElementById('popup-alasan').close()">Tutup</button>
            </dialog>
        <?php elseif ($status === "menunggu"): ?>
            <span class="status-badge status-warn"><?= esc(ucfirst($status)) ?></span>
            <?php if ($bisaEdit): ?>
                <a href="<?= base_url('user/lapor/edit/' . $laporan['id']) ?>" class="btn btn-glass-primary flex-md-grow-1">Edit</a>
            <?php endif ?>
        <?php else: ?>
            <button type="button" class="btn btn-glass-primary flex-md-grow-1"
                onclick="document.getElementById('popup-tanggapan').showModal()">
                <i class="bi bi-clipboard-check me-2" aria-hidden="true"></i>Lihat Tindak Lanjut Petugas
            </button>
        <?php endif ?>

        <?php if ($status === "menunggu" || $status === "ditolak"): ?>
            <button type="button" id="btnBukaHapus" class="btn btn-glass-danger">
                <i class="bi bi-trash me-2" aria-hidden="true"></i>Hapus Laporan
            </button>
        <?php endif ?>
    </section>
</div>

<dialog id="popup-tanggapan" class="glass-dialog dt-tanggapan-dialog" aria-labelledby="tanggapan-dialog-title">
    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
        <div>
            <h3 id="tanggapan-dialog-title" class="h5 fw-bold mb-1">
                <i class="bi bi-clipboard-check gt-accent me-2" aria-hidden="true"></i>Tindak Lanjut Petugas
            </h3>
            <?php if ($tanggapan): ?>
                <?php
                $stPenanganan = strtolower((string) ($tanggapan['status_penanganan'] ?? ''));
                $stPenClass   = ['selesai' => 'status-success', 'ditolak' => 'status-danger', 'menunggu' => 'status-warn'][$stPenanganan] ?? 'status-info';
                ?>
                <span class="status-badge <?= $stPenClass ?>">
                    <?= esc(ucwords(str_replace('_', ' ', (string) ($tanggapan['status_penanganan'] ?? '-')))) ?>
                </span>
            <?php endif ?>
        </div>
        <button type="button" class="dt-close-x" onclick="document.getElementById('popup-tanggapan').close()" aria-label="Tutup dialog">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    </div>

    <?php if ($tanggapan): ?>
        <?php
        $namaPetugas = trim((string) (
            $tanggapan['nama_petugas']
            ?? $tanggapan['petugas_nama']
            ?? $tanggapan['full_name']
            ?? $laporan['nama_petugas']
            ?? ''
        ));
        ?>
        <div class="dt-box d-flex align-items-center gap-3 mb-2 py-2 px-3">
            <i class="bi bi-person-badge fs-5 gt-accent" aria-hidden="true"></i>
            <div style="min-width: 0;">
                <div class="small gt-muted">Ditangani oleh</div>
                <div class="fw-semibold"><?= esc($namaPetugas !== '' ? $namaPetugas : '-') ?></div>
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

        <div class="dt-box mb-2 py-2 px-3">
            <div class="small gt-muted mb-1">Hasil Pemeriksaan</div>
            <div class="fw-medium"><?= nl2br(esc($tanggapan['hasil_pemeriksaan'] ?? '-')) ?></div>
        </div>

        <div class="dt-box mb-3 py-2 px-3">
            <div class="small gt-muted mb-1">Tindakan yang Dilakukan</div>
            <div class="fw-medium"><?= nl2br(esc($tanggapan['tindakan_dilakukan'] ?? '-')) ?></div>
        </div>

        <?php if (! empty($tanggapanFoto)): ?>
            <div class="mb-3">
                <div class="small fw-semibold mb-2">Dokumentasi Petugas (<?= count($tanggapanFoto) ?>)</div>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($tanggapanFoto as $foto): ?>
                        <a href="<?= esc(base_url($foto['file_path']), 'attr') ?>" target="_blank" rel="noopener" class="dt-tanggapan-foto" title="Buka foto ukuran penuh">
                            <img src="<?= esc(base_url($foto['file_path']), 'attr') ?>" alt="Dokumentasi Petugas" class="w-100 h-100 object-fit-cover">
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif ?>

        <?php if (! empty($tanggapan['ttd'])): ?>
            <div class="mb-3">
                <div class="small fw-semibold mb-2">Tanda Tangan Petugas</div>
                <div class="dt-box d-inline-flex align-items-center justify-content-center p-2">
                    <img src="<?= base_url('uploads/tandatangan/petugas/' . esc($tanggapan['ttd'], 'attr')) ?>" height="76" alt="Tanda tangan petugas" class="dt-ttd">
                </div>
            </div>
        <?php endif ?>
    <?php else: ?>
        <div class="dt-empty-state mb-3">
            <i class="bi bi-inbox fs-3 d-block mb-2" aria-hidden="true"></i>
            <div class="small fw-medium">Belum ada balasan dari petugas.</div>
        </div>
    <?php endif ?>

    <div class="d-flex justify-content-end pt-2 border-top" style="border-color: var(--gt-border) !important;">
        <button type="button" class="btn btn-glass-secondary" onclick="document.getElementById('popup-tanggapan').close()">Tutup</button>
    </div>
</dialog>


<?php if ($status === "menunggu" || $status === "ditolak"): ?>
<dialog id="popup-hapus" class="glass-dialog dt-hapus-dialog" aria-labelledby="hapus-dialog-title">
    <div class="dt-hapus-icon" aria-hidden="true">
        <i class="bi bi-exclamation-triangle-fill"></i>
    </div>
    <h3 id="hapus-dialog-title" class="h5 fw-bold mb-2">Hapus laporan ini?</h3>
    <p class="small gt-muted mb-3">
        Tindakan ini permanen dan laporan beserta lampiran fotonya tidak dapat dikembalikan.
    </p>

    <div class="dt-hapus-summary small">
        <div class="d-flex justify-content-between gap-2 mb-1">
            <span class="gt-muted">Nomor Pengaduan</span>
            <span class="fw-semibold gt-accent"><?= esc($laporan['nomor_laporan'] ?? '-') ?></span>
        </div>
        <div class="d-flex justify-content-between gap-2">
            <span class="gt-muted">Jenis Keluhan</span>
            <span class="fw-semibold text-end"><?= esc($laporan['objek'] ?? '-') ?></span>
        </div>
    </div>

    <form id="formHapusLaporan" action="<?= base_url('user/lapor/hapus') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= esc($laporan['id'], 'attr') ?>">
        <div class="d-flex justify-content-center gap-2">
            <button type="button" id="btnBatalHapus" class="btn btn-glass-secondary flex-fill">Batal</button>
            <button type="submit" id="btnKonfirmasiHapus" class="btn btn-glass-danger flex-fill">
                <i class="bi bi-trash me-1" aria-hidden="true"></i>Ya, Hapus
            </button>
        </div>
    </form>
</dialog>

<script>
(() => {
    const dialog = document.getElementById('popup-hapus');
    const btnBuka = document.getElementById('btnBukaHapus');
    const btnBatal = document.getElementById('btnBatalHapus');
    const btnKonfirmasi = document.getElementById('btnKonfirmasiHapus');
    const formHapus = document.getElementById('formHapusLaporan');
    if (!dialog || !btnBuka) return;

    btnBuka.addEventListener('click', () => {
        dialog.showModal();
        btnBatal?.focus();
    });

    btnBatal?.addEventListener('click', () => dialog.close());

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    formHapus?.addEventListener('submit', () => {
        if (btnKonfirmasi) {
            btnKonfirmasi.disabled = true;
            btnKonfirmasi.innerHTML = '<span class="spinner-border me-2" role="status" aria-hidden="true"></span>Menghapus...';
        }
        if (btnBatal) btnBatal.disabled = true;
    });
})();
</script>
<?php endif ?>


<script>
(() => {
    ['popup-tanggapan', 'popup-alasan'].forEach((id) => {
        const dlg = document.getElementById(id);
        dlg?.addEventListener('click', (event) => {
            if (event.target === dlg) {
                dlg.close();
            }
        });
    });
})();
</script>

<?= $this->endSection() ?>