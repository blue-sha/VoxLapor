<?php

/**
 * @var String $nama
 * /**
 * @var array $laporan
 * @var \CodeIgniter\Pager\Pager $pager
 */
helper('auth');
$encrypter = \Config\Services::encrypter();
foreach ($laporan as &$row) {
    $id = (int) ($row['id'] ?? 0);
    $row['ref_token'] = $id > 0 ? bin2hex($encrypter->encrypt((string) $id)) : '';
}
unset($row);
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('styles') ?>
<style>
    .user-dashboard {
        background-color: #F4F7FB;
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
        --dashboard-illustration-max-width: 28rem;
        background-color: #FFFFFF;
        border: 1px solid #E3EAF3;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }

    .dashboard-overview .img-lapor {
        display: block;
        width: 100%;
        max-width: var(--dashboard-illustration-max-width);
        height: auto;
        margin-inline: auto;
    }

    .dashboard-filter-button {
        min-width: 92px;
    }


    .dashboard-filter-button {
        min-width: clamp(30px, 17vw, 92px);
        padding-inline: 0.5rem;
        font-size: clamp(0.72rem, 2.7vw, 0.875rem);
    }

    .dashboard-history-table {
        font-size: clamp(0.72rem, 2.7vw, 0.875rem);
    }

    .dashboard-history-table tbody {
        display: block;
        padding: 0.5rem;
    }

    .dashboard-history-table tbody tr[data-report-row] {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 0.65rem 0.75rem;
        margin-bottom: 0.75rem;
        padding: 1rem;
        border: 1px solid #334155;
        border-radius: 0.875rem;
        background-color: #1e293b;
        color: #fff;
    }

    .dashboard-history-table tbody tr[data-report-row] td {
        display: block;
        width: auto !important;
        min-width: 0;
        padding: 0;
        border: 0;
        background: transparent;
        color: inherit;
        box-shadow: none;
        overflow-wrap: anywhere;
    }

    .dashboard-history-table tbody tr[data-report-row] td:nth-child(1) {
        grid-column: 1;
        grid-row: 3;
        align-self: center;
        color: #6590c4;
        font-size: 0.75rem;
    }

    .dashboard-history-table tbody tr[data-report-row] td:nth-child(2) {
        grid-column: 1;
        grid-row: 1;
    }

    .dashboard-history-table .dashboard-history-number {
        color: #cbd5e1;
        font-size: 0.75rem;
    }

    .dashboard-history-table .dashboard-history-object {
        display: block;
        margin-top: 0.15rem;
        font-size: 1rem !important;
        line-height: 1.35;
    }

    .dashboard-history-table .dashboard-history-priority {
        display: inline-block;
        margin-top: 0.5rem;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        background-color: #334155;
        font-size: 0.75rem;
    }

    .dashboard-history-table .dashboard-history-job,
    .dashboard-history-table .dashboard-history-reporter,
    .dashboard-history-table .dashboard-history-description {
        display: none;
    }

    .dashboard-history-table tbody tr[data-report-row] td:nth-child(3) {
        grid-column: 1 / -1;
        grid-row: 2;
        color: #e2e8f0;
        font-size: 0.875rem;
    }

    .dashboard-history-table tbody tr[data-report-row] td:nth-child(4) {
        grid-column: 2;
        grid-row: 1;
        justify-self: end;
    }

    .dashboard-history-table tbody tr[data-report-row] td:nth-child(4) .badge {
        font-size: 0.7rem;
        white-space: nowrap;
    }

    .dashboard-history-table tbody tr[data-report-row] td:nth-child(5) {
        grid-column: 2;
        grid-row: 3;
        justify-self: end;
    }

    .dashboard-history-table tbody tr[data-report-row] td:nth-child(5) .btn {
        padding: 0.3rem 0.7rem !important;
        font-size: 0.75rem;
        white-space: nowrap;
    }

    .dashboard-history-table tbody tr[data-report-empty] {
        display: block;
    }

    .dashboard-history-table tbody tr[data-report-empty] td {
        display: block;
        width: auto;
    }
</style>
<?= $this->endsection() ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="glass-panel" style="padding:14px 20px; color:#fca5a5; border-color:rgba(248,113,113,0.45);">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif ?>

<div class="sambutan-hero d-flex align-items-center" id="content-1">
    <div class="container text-light">
        <div class="row flex-column align-items-center justify-content-center text-center">
            <div class="col">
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
                        class="img-lapor"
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

            <div class="d-flex flex-nowrap justify-content-center justify-content-md-start gap-2 p-3">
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
                                'rendah' => '',
                                'sedang' => '',
                                'tinggi' => '',
                                'sangat mendesak' => '',
                            ];
                            $statusClass = $statusClasses[$status] ?? 'text-bg-light';
                            $prioritasClass = $prioritasClasses[$prioritas] ?? '';
                            $prioritasLabel = $prioritas === '' ? '-' : ucwords($prioritas);
                            ?>
                            <tr data-report-row data-status="<?= esc($status, 'attr') ?>">
                                <td class="dashboard-history-reporter">
                                    <div><?= esc($l['nama_pelapor']) ?></div>
                                </td>
                                <td class="small">
                                    <span class="fw-bold fs-5 dashboard-history-object"><?= esc($l['objek'] ?? '-') ?></span>
                                    <div class="dashboard-history-priority <?= esc($prioritasClass, 'attr') ?>">Prioritas: <?= esc($prioritasLabel) ?></div>
                                    <div class="dashboard-history-number"><?= esc($l['nomor_laporan'] ?? '-') ?></div>
                                </td>

                                <td>
                                    <div class="fw-semibold"><?= esc($l['gedung'] ?? '-') ?>, Lantai <?= esc($l['lantai'] ?? '-') ?>, <?= esc($l['ruangan'] ?? '-') ?></div>
                                </td>
                                <td><span class="badge <?= esc($statusClass, 'attr') ?>"><?= esc(ucfirst($status)) ?></span></td>
                                <td class="text-center">
                                    <form id="formBukaDetail" action="<?= base_url('keluhan/detail') ?>" method="post" style="margin:0;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="ref" id="detRefInput" value="<?= esc($l['ref_token'] ?? '', 'attr') ?>">
                                        <button type="submit">
                                            Detail
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr data-report-empty class="<?= $totalLaporan > 0 ? 'd-none' : '' ?>">
                            <td colspan="5" class="text-center text-secondary py-4">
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
                filterButtons.forEach(function(fb) {
                    const active = fb === button;
                    fb.classList.toggle('btn-primary', active);
                    fb.classList.toggle('btn-outline-primary', !active);
                    fb.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
            });
        });
    });
</script>
<?= $this->endsection() ?>