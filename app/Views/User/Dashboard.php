<?= $this->extend('layout/main') ?>
<?php

/**
 * @var String $nama
 * /**
 * @var array $laporan
 * @var \CodeIgniter\Pager\Pager|null $pager
 */

$jmlMasuk       = $total ?? 0;
helper('auth'); ?>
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

    .glass-count-box {
        background: rgba(255, 255, 255, 0.05);
        border: 1.5px solid rgba(252, 148, 6, 0.65);
        border-radius: 0.75rem;
        padding: 0.65rem 1.35rem;
        display: inline-flex;
        align-items: baseline;
        gap: 0.6rem;
    }

    .glass-count-number {
        color: #FC9406;
        font-size: 2.75rem;
        font-weight: 800;
        line-height: 1;
    }

    .img-crop-top {
        width: 100%;
        max-width: 380px;
        max-height: 260px;
        /* Atur tinggi potongan (sesuaikan angka ini untuk pas 50% tinggi SVG) */
        overflow: hidden;
        display: inline-block;
        border-radius: 0.75rem 0.75rem 0 0;
        /* Sudut atas melengkung rapi */
    }

    .img-crop-top img {
        width: 100%;
        height: auto;
        display: block;
        object-fit: cover;
        object-position: top center;
        /* Memastikan bagian atas gambar yang dipertahankan */
    }
</style>
<?= $this->endsection() ?>
<?= $this->section('content') ?>
<?php $totalLaporan = count($laporan); ?>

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

<section class="container" style="width: fit-content;">
    <div style="margin-top:10rem;">
        <div class="glass-card shadow-lg p-4 p-md-5 mb-5">
            <!-- Judul Rata Kiri dengan Aksen Oranye -->
            <h1 class="fw-bold text-white mb-4">
                Layanan Pengaduan/Keluhan <span style="color: #FC9406;">Sarana Prasarana</span>
            </h1>

            <div class="row align-items-center g-4">
                <!-- Kolom Kiri: Total Laporan -->
                <div class="col-md-6">
                    <p class="fw-bold fs-4 text-white mb-3">Total Laporan Saya</p>

                    <div class="glass-count-box">
                        <span class="glass-count-number"><?= (int) $jmlMasuk ?></span>
                        <span class="fs-5 fw-bold text-white">Laporan</span>
                    </div>
                </div>

                <!-- Kolom Kanan: Ilustrasi Formulir -->
                <div class="col-md-6 text-center text-md-end">
                    <div class="img-crop-top">
                        <img
                            src="<?= base_url('assets/formulir-1.svg') ?>"
                            class="img-lapor"
                            alt="Ilustrasi formulir pengaduan">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="py-4 py-lg-5" aria-labelledby="riwayat-title">
        <div class="glass-card p-4 p-md-5">

            <!-- Bagian Filter Riwayat -->
            <div class="mb-4">
                <h2 id="riwayat-title" class="h4 fw-bold text-white mb-3">
                    Filter <span style="color: #FC9406;">Riwayat</span>
                </h2>

                <div class="d-flex flex-wrap gap-2 gap-md-3">
                    <button type="button" class="btn btn-glass-primary py-2 px-4 dashboard-filter-button" data-report-filter="semua" aria-pressed="true">Semua</button>
                    <button type="button" class="btn btn-glass-secondary py-2 px-4 dashboard-filter-button" data-report-filter="selesai" aria-pressed="false">Selesai</button>
                    <button type="button" class="btn btn-glass-secondary py-2 px-4 dashboard-filter-button" data-report-filter="diproses" aria-pressed="false">Diproses</button>
                    <button type="button" class="btn btn-glass-secondary py-2 px-4 dashboard-filter-button" data-report-filter="lainnya" aria-pressed="false">Lainnya</button>
                </div>
            </div>

            <!-- Header Daftar Riwayat & Tombol Export/Print -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 pt-2">
                <h2 class="h4 fw-bold text-white mb-0">
                    Daftar Riwayat <span style="color: #FC9406;">Pengaduan</span>
                </h2>
                <button type="button" class="btn btn-glass-secondary btn-sm px-3 py-2" onclick="window.print()">
                    <i class="bi bi-printer me-1" aria-hidden="true"></i>Export/Print
                </button>
            </div>

            <!-- Grid Kartu Laporan (2 Kolom) -->
            <div id="user-wadah-tabel" data-ajax-pagination>
                <div class="row row-cols-1 row-cols-md-2 g-4">
                    <?php foreach ($laporan as $l): ?>
                        <?php
                        $status = strtolower(trim((string) ($l['status'] ?? 'menunggu')));
                        $prioritas = strtolower(trim(str_replace('_', ' ', (string) ($l['prioritas'] ?? ''))));

                        $statusClasses = [
                            'menunggu'      => 'border-light border-opacity-50 text-light',
                            'diproses'      => 'border-warning text-warning',
                            'tindak lanjut' => 'border-info text-info',
                            'selesai'       => 'border-success text-success',
                            'ditolak'       => 'border-danger text-danger',
                        ];

                        $prioritasClasses = [
                            'rendah'          => 'border-light border-opacity-25 text-white-50',
                            'sedang'          => 'border-warning text-warning',
                            'tinggi'          => 'border-danger text-danger',
                            'sangat mendesak' => 'border-danger text-danger',
                        ];

                        $statusClass    = $statusClasses[$status] ?? 'border-light border-opacity-50 text-light';
                        $prioritasClass = $prioritasClasses[$prioritas] ?? 'border-light border-opacity-25 text-white-50';
                        $prioritasLabel = $prioritas === '' ? '-' : ucwords($prioritas);
                        ?>

                        <div class="col" data-report-row data-status="<?= esc($status, 'attr') ?>">
                            <div class="glass-card bg-dark bg-opacity-25 p-4 h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <!-- Baris Atas: Nomor Laporan & Badge Status -->
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                        <span class="small text-white-50 fw-medium"><?= esc($l['nomor_laporan'] ?? '-') ?></span>
                                        <span class="badge bg-dark bg-opacity-25 border px-3 py-2 rounded-3 fw-semibold <?= esc($statusClass, 'attr') ?>">
                                            <?= esc(ucfirst($status)) ?>
                                        </span>
                                    </div>

                                    <!-- Nama Objek & Lokasi -->
                                    <h3 class="h5 fw-bold text-white mb-2"><?= esc($l['objek'] ?? '-') ?></h3>
                                    <p class="fw-semibold text-white mb-1">
                                        <?= esc($l['gedung'] ?? '-') ?>-Lantai <?= esc($l['lantai'] ?? '-') ?>-<?= esc($l['ruangan'] ?? '-') ?>
                                    </p>

                                    <!-- Uraian Keluhan Singkat -->
                                    <?php if (!empty($l['keluhan'])): ?>
                                        <p class="small text-white-50 mb-4" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                            <?= esc($l['keluhan']) ?>
                                        </p>
                                    <?php else: ?>
                                        <div class="mb-4"></div>
                                    <?php endif; ?>
                                </div>

                                <!-- Baris Bawah: Tingkat Prioritas & Tombol Detail -->
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2">
                                    <span class="badge bg-dark bg-opacity-25 border rounded-pill px-3 py-2 fw-normal <?= esc($prioritasClass, 'attr') ?>">
                                        Tingkat Prioritas : <?= esc($prioritasLabel) ?>
                                    </span>

                                    <a href="<?= site_url('user/detail/' . (int) ($l['id'] ?? 0)) ?>" class="btn btn-glass-secondary btn-sm px-3 py-1">
                                        <i class="bi bi-eye me-1" aria-hidden="true"></i>Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pesan Jika Data Kosong / Tidak Sesuai Filter -->
                <div data-report-empty class="text-center text-white-50 py-5 <?= $totalLaporan > 0 ? 'd-none' : '' ?>">
                    <?= $totalLaporan > 0 ? 'Tidak ada laporan yang sesuai dengan filter ini.' : 'Anda belum memiliki laporan.' ?>
                </div>

                <!-- Pagination (Langsung Pakai .glass-card) -->
                <div class="text-center mt-5">
                    <div class="pagination-wrap glass-card d-inline-flex rounded-pill p-2">
                        <?= $pager->links() ?>
                    </div>
                </div>
            </div>

        </div>
    </section>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Logika Filter Riwayat (Daur ulang .btn-glass-primary & .btn-glass-secondary)
        const filterButtons = document.querySelectorAll('[data-report-filter]');

        filterButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                const reportRows = document.querySelectorAll('[data-report-row]');
                const emptyRow = document.querySelector('[data-report-empty]');
                const filter = button.dataset.reportFilter;
                let visibleRows = 0;

                reportRows.forEach(function(row) {
                    const status = row.dataset.status;
                    const matches = filter === 'semua' ||
                        status === filter ||
                        (filter === 'lainnya' && status !== 'selesai' && status !== 'diproses');

                    row.classList.toggle('d-none', !matches);
                    if (matches) visibleRows++;
                });

                if (emptyRow) {
                    emptyRow.classList.toggle('d-none', visibleRows > 0);
                }

                filterButtons.forEach(function(filterButton) {
                    const active = filterButton === button;
                    filterButton.classList.toggle('btn-glass-primary', active);
                    filterButton.classList.toggle('btn-glass-secondary', !active);
                    filterButton.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
            });
        });

        // 2. Styling Pagination CI4 (Daur ulang .btn-glass-primary & .btn-glass-secondary)
        function styleGlassPagination() {
            document.querySelectorAll('.pagination-wrap ul.pagination').forEach(function(ul) {
                ul.classList.add('mb-0', 'gap-2');
                ul.querySelectorAll('li').forEach(function(li) {
                    const link = li.querySelector('a, span');
                    if (!link) return;
                    const isActive = li.classList.contains('active') || li.getAttribute('aria-current') === 'page';
                    link.className = isActive ?
                        'btn btn-sm btn-glass-primary px-3 py-1' :
                        'btn btn-sm btn-glass-secondary px-3 py-1';
                });
            });
        }

        styleGlassPagination();

        // Pantau perubahan jika memakai AJAX pagination
        const wadahTabel = document.getElementById('user-wadah-tabel');
        if (wadahTabel) {
            new MutationObserver(styleGlassPagination).observe(wadahTabel, {
                childList: true,
                subtree: true
            });
        }
    });
</script>
<?= $this->endsection() ?>