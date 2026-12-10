<?php

/**
 * @var String $nama
 * /**
 * @var array $laporan
 * @var \CodeIgniter\Pager\Pager $pager
 */
helper('auth'); ?>

<?= $this->extend('layout/main') ?>
<?= $this->section('styles') ?>
<style>
    .user-dashboard {
        background-color: #f0f4f8;
    }

    .user-dashboard .btn-primary {
        --bs-btn-bg: #1304E3;
        --bs-btn-border-color: #1304E3;
        --bs-btn-hover-bg: #1003bd;
        --bs-btn-hover-border-color: #1003bd;
        --bs-btn-active-bg: #0e03a8;
        --bs-btn-active-border-color: #0e03a8;
        --bs-btn-focus-shadow-rgb: 19, 4, 227;
    }

    .user-dashboard-shell {
        max-width: 1140px;
    }

    .dashboard-overview {
        border-radius: 1rem;
        border: 1px solid;
    }

    .dashboard-filter-button {
        min-width: 92px;
    }

    .dashboard-history-table {
        --bs-table-bg: #1E293B;
        --bs-table-color: #fff;
        --bs-table-border-color: #334155;
        --bs-table-hover-bg: #334155;
        --bs-table-hover-color: #fff;
        white-space: nowrap;
    }

    .dashboard-history-table .text-secondary {
        color: #cbd5e1 !important;
    }
</style>
<?= $this->endsection() ?>
<?= $this->section('content') ?>
<nav class="navbar navbar-expand-lg bg-light sticky-top shadow p-3 bg-body-tertiary rounded">
    <div class="container-fluid ">
        <div class="d-flex align-items-center gap-2">
            <a href="<?= site_url('/') ?>">
                <img src="<?= base_url('/assets/VoxLogo.svg') ?>" width="50" height="50" alt="Logo Politeknik Negeri Bandung">
            </a>
            <a class="nav-link d-flex flex-column" href="<?= site_url('/') ?>">
                <p class="mb-0 nama-kampus">Politeknik Negri Bandung</p>
                <h6 class="mb-0 nama-aplikasi">VoxLaporan</h6>
            </a>
        </div>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto fs-4 gap-md-5">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('beranda') ?>">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/') ?>">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('user/lapor') ?>">Lapor</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('ekspor/ekspor') ?>">Ekspor</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('avatar/profil') ?>">Profil</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto gap-3">
                <?php if (service('authentication')->check()): ?>
                    <li class="nav-item border rounded-3">
                        <a href="<?= url_to('logout') ?>" class="btn btn-primary">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item border rounded-3">
                        <a href="<?= url_to('login') ?>" class="btn btn-secondary">Masuk</a>
                    </li>
                    <li class="nav-item border rounded-3">
                        <a href="<?= site_url('register') ?>" class="btn btn-primary text-decoration-none">Daftar</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="sambutan-hero d-flex align-items-center" id="content-1">
    <div class="container text-light">
        <div class="row flex-column align-items-center justify-content-center text-center">
            <div class="col pb-5">
                <img src="<?= base_url('/assets/Polban.png') ?>" id="Polban" alt="Logo Politeknik Negeri Bandung">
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

<?php $totalLaporan = count($laporan); ?>
<section class="user-dashboard py-4 py-lg-5">
    <div class="container user-dashboard-shell">
        <div class="dashboard-overview bg-white shadow-sm p-3 p-md-4 mb-5">
            <h1 class=" fw-bold text-center m-5" style="color: #1304E3;">Layanan Pengaduan/Keluhan Sarana Prasarana</h1>
            <div class="row  align-items-center g-4 mt-5">
                <div class="col-md-6 d-flex flex-column align-items-center">
                    <div class="text-center text-md-start">
                        <p class="fw-semibold mb-2" style="color: #1304E3;">Total Laporan Saya</p>
                        <div class="d-inline-flex align-items-center gap-2 mb-3" style="color: #1304E3;">
                            <span class="fw-bold" style="font-size: 3rem;"><?= $totalLaporan ?></span>
                            <span class="large">Laporan</span>
                        </div>
                        <div>
                            <a href="<?= site_url('user/lapor') ?>" class="btn btn-primary btn-sm fw-semibold">
                                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Buat Pengaduan
                            </a>
                        </div>
                    </div>
                </div>
                <div class=" col-md-6">
                    <img
                        src="<?= base_url('assets/formulir-1.svg') ?>"
                        class=""
                        alt="Ilustrasi formulir pengaduan">
                </div>
            </div>
        </div>

        <section class="bg-white shadow-sm rounded-4 overflow-hidden" aria-labelledby="riwayat-title">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 text-white px-3 py-2" style="background-color: #1304E3;">
                <h2 id="riwayat-title" class="h6 fw-bold mb-0">Filter Riwayat</h2>
                <button type="button" class="btn btn-sm btn-outline-light" onclick="window.print()">
                    <i class="bi bi-printer me-1" aria-hidden="true"></i>Cetak / Export
                </button>
            </div>

            <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-2 p-3">
                <button type="button" class="btn btn-primary dashboard-filter-button" data-report-filter="semua" aria-pressed="true">Semua</button>
                <button type="button" class="btn btn-outline-primary dashboard-filter-button" data-report-filter="selesai" aria-pressed="false">Selesai</button>
                <button type="button" class="btn btn-outline-primary dashboard-filter-button" data-report-filter="diproses" aria-pressed="false">Diproses</button>
                <button type="button" class="btn btn-outline-primary dashboard-filter-button" data-report-filter="lainnya" aria-pressed="false">Lainnya</button>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 text-white px-3 py-2" style="background-color: #1304E3;">
                <h2 class="h6 fw-bold mb-0">Daftar Riwayat Pengaduan</h2>
                <span class="small"><?= $totalLaporan ?> laporan</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle dashboard-history-table mb-0">
                    <tbody>
                        <?php foreach ($laporan as $l): ?>
                            <?php
                            $status = strtolower(trim((string) ($l['status'] ?? 'menunggu')));
                            $prioritas = strtolower(trim(str_replace('_', ' ', (string) ($l['prioritas'] ?? ''))));
                            $statusClasses = [
                                'menunggu' => 'text-bg-light',
                                'diproses' => 'text-bg-light',
                                'tindak lanjut' => 'text-bg-light',
                                'selesai' => 'text-bg-light',
                                'ditolak' => 'text-bg-light',
                            ];
                            $prioritasClasses = [
                                'rendah' => 'text-bg-light',
                                'sedang' => 'text-bg-light',
                                'tinggi' => 'text-bg-light',
                                'sangat mendesak' => 'text-bg-light',
                            ];
                            $statusClass = $statusClasses[$status] ?? 'text-bg-light';
                            $prioritasClass = $prioritasClasses[$prioritas] ?? 'text-bg-light';
                            $prioritasLabel = $prioritas === '' ? '-' : ucwords($prioritas);
                            ?>
                            <tr data-report-row data-status="<?= esc($status, 'attr') ?>">
                                <td class="text-nowrap small"><?= esc($l['nomor_laporan'] ?? '-') ?></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($l['objek'] ?? '-') ?></div>
                                </td>
                                <td><span class="badge rounded-pill <?= esc($prioritasClass, 'attr') ?>"><?= esc($prioritasLabel) ?></span></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($l['gedung'] ?? '-') ?>, Lantai <?= esc($l['lantai'] ?? '-') ?>, <?= esc($l['ruangan'] ?? '-') ?></div>
                                    <span class="small text-secondary"><?= esc($l['keluhan'] ?? '-') ?></span>
                                </td>
                                <td><span class="badge <?= esc($statusClass, 'attr') ?>"><?= esc(ucfirst($status)) ?></span></td>
                                <td class="text-center">
                                    <a href="<?= site_url('user/detail/' . (int) ($l['id'] ?? 0)) ?>" class="btn badge bg-transparent border border-light text-white px-3 py-2 rounded-pill">
                                        <i class="bi bi-eye me-1" aria-hidden="true"></i>Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr data-report-empty class="<?= $totalLaporan > 0 ? 'd-none' : '' ?>">
                            <td colspan="6" class="text-center text-secondary py-4">
                                <?= $totalLaporan > 0 ? 'Tidak ada laporan yang sesuai dengan filter ini.' : 'Anda belum memiliki laporan.' ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('[data-report-filter]');
        const reportRows = document.querySelectorAll('[data-report-row]');
        const emptyRow = document.querySelector('[data-report-empty]');

        filterButtons.forEach(function(button) {
            button.addEventListener('click', function() {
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

                emptyRow.classList.toggle('d-none', visibleRows > 0);
                filterButtons.forEach(function(filterButton) {
                    const active = filterButton === button;
                    filterButton.classList.toggle('btn-primary', active);
                    filterButton.classList.toggle('btn-outline-primary', !active);
                    filterButton.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
            });
        });
    });
</script>

<?= $this->endsection() ?>