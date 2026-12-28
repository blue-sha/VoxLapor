<?= $this->extend('layout/main') ?>
<?= $this->section('styles') ?>
<style>
    .stat-glass-item {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-left-width: 4px;
        border-radius: 1.15rem;
        padding: 1.15rem 1.35rem;
        height: 100%;
        transition: transform 0.2s ease, background-color 0.2s ease;
    }

    .stat-glass-item:hover {
        background: rgba(255, 255, 255, 0.09);
        transform: translateY(-2px);
    }

    /* Variasi warna garis samping kiri sesuai gambar */
    .stat-accent-blue {
        border-left-color: #2563eb;
    }

    .stat-accent-gray {
        border-left-color: #9ca3af;
    }

    .stat-accent-indigo {
        border-left-color: #6366f1;
    }

    .stat-accent-orange {
        border-left-color: #FC9406;
    }

    .stat-accent-red {
        border-left-color: #ef4444;
    }

    .stat-accent-green {
        border-left-color: #22c55e;
    }

    .admin-tile {
        position: relative;
        display: flex;
        align-items: center;
        gap: 1rem;
        height: 100%;
        padding: 1.25rem;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, .3);
        border-radius: 1.25rem;
        color: #fff;
        text-decoration: none;
        background: linear-gradient(145deg, rgba(255, 255, 255, .14), rgba(255, 255, 255, .04));
        -webkit-backdrop-filter: blur(12px) saturate(180%);
        backdrop-filter: blur(12px) saturate(180%);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .35), 0 10px 28px rgba(0, 0, 0, .22);
        transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease
    }

    .admin-tile::after {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        transform: translateX(-100%);
        background: linear-gradient(115deg, transparent 35%, rgba(255, 255, 255, .22) 50%, transparent 65%);
        transition: transform .7s ease
    }

    .admin-tile:hover,
    .admin-tile:focus-visible {
        color: #fff;
        border-color: #FC9406;
        transform: translateY(-3px);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .4), 0 14px 32px rgba(252, 148, 6, .25)
    }

    .admin-tile:focus-visible {
        outline: 2px solid #FC9406;
        outline-offset: 3px
    }

    .admin-tile:hover::after,
    .admin-tile:focus-visible::after {
        transform: translateX(100%)
    }

    .admin-tile-icon {
        display: grid;
        place-items: center;
        flex: 0 0 3.25rem;
        height: 3.25rem;
        border-radius: 1rem;
        font-size: 1.5rem;
        color: #FC9406;
        background: rgba(252, 148, 6, .16);
        border: 1px solid rgba(252, 148, 6, .45)
    }

    .admin-tile-arrow {
        margin-left: auto;
        color: #FC9406;
        transition: transform .25s ease
    }

    .admin-tile:hover .admin-tile-arrow {
        transform: translateX(4px)
    }

    @media (prefers-reduced-motion:reduce) {

        .admin-tile,
        .admin-tile::after,
        .admin-tile-arrow {
            transition: none
        }
    }

    @media print {
        .admin-menu {
            display: none
        }
    }
</style>

<?= $this->endsection() ?>
<?= $this->section('content') ?>
<?php

/**
 * @var string $username
 * @var array $laporan
 * @var \CodeIgniter\Pager\Pager|null $pager
 */
?>

<div class="container">
    <section class="glass-card p-4 p-md-5 mb-4">
        <!-- Judul dengan Aksen Oranye -->
        <h2 class="h4 fw-bold text-white mb-4">
            Laporan <span style="color: #FC9406;">masuk</span>
        </h2>

        <!-- Grid Kartu Statistik (5 Kolom di Layar Besar, Responsif di Layar Kecil) -->
        <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-5 g-3">

            <!-- 1. Laporan Masuk -->
            <div class="col">
                <div class="stat-glass-item stat-accent-blue">
                    <div class="display-6 fw-bold text-white lh-1 mb-2"><?= (int) ($total ?? 0) ?></div>
                    <div class="small text-white-50 fw-medium">Laporan masuk</div>
                </div>
            </div>

            <!-- 2. Menunggu -->
            <div class="col">
                <div class="stat-glass-item stat-accent-gray">
                    <div class="display-6 fw-bold text-white lh-1 mb-2"><?= (int) ($totalMenunggu ?? 0) ?></div>
                    <div class="small text-white-50 fw-medium">Menunggu</div>
                </div>
            </div>

            <!-- 3. Proses -->
            <div class="col">
                <div class="stat-glass-item stat-accent-indigo">
                    <div class="display-6 fw-bold text-white lh-1 mb-2"><?= (int) ($totalDiproses ?? 0) ?></div>
                    <div class="small text-white-50 fw-medium">Proses</div>
                </div>
            </div>

            <!-- 4. Tindak Lanjut -->
            <div class="col">
                <div class="stat-glass-item stat-accent-orange">
                    <div class="display-6 fw-bold text-white lh-1 mb-2"><?= (int) ($totalTindakLanjut ?? 0) ?></div>
                    <div class="small text-white-50 fw-medium">Tindak lanjut</div>
                </div>
            </div>

            <!-- 5. Ditolak -->
            <div class="col">
                <div class="stat-glass-item stat-accent-red">
                    <div class="display-6 fw-bold text-white lh-1 mb-2"><?= (int) ($totalDitolak ?? 0) ?></div>
                    <div class="small text-white-50 fw-medium">Ditolak</div>
                </div>
            </div>

            <!-- 6. Menunggu Pengesahan -->
            <div class="col">
                <div class="stat-glass-item stat-accent-blue">
                    <div class="display-6 fw-bold text-white lh-1 mb-2"><?= (int) ($totalMenungguPengesahan ?? 0) ?></div>
                    <div class="small text-white-50 fw-medium">Menunggu Pengesahan</div>
                </div>
            </div>

            <!-- 7. Selesai -->
            <div class="col">
                <div class="stat-glass-item stat-accent-green">
                    <div class="display-6 fw-bold text-white lh-1 mb-2"><?= (int) ($totalSelesai ?? 0) ?></div>
                    <div class="small text-white-50 fw-medium">Selesai</div>
                </div>
            </div>

        </div>
    </section>

    <nav class="admin-menu row g-3 mb-4" aria-label="Menu administrasi">
        <div class="col-md-6">
            <a class="admin-tile" href="<?= url_to('admin/users') ?>">
                <span class="admin-tile-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                <span>
                    <strong class="d-block">User Management</strong>
                    <small class="text-white-50">Kelola akun dan peran pengguna</small>
                </span>
                <i class="bi bi-chevron-right admin-tile-arrow" aria-hidden="true"></i>
            </a>
        </div>
        <div class="col-md-6">
            <a class="admin-tile" href="<?= url_to('admin/settings') ?>">
                <span class="admin-tile-icon"><i class="bi bi-gear" aria-hidden="true"></i></span>
                <span>
                    <strong class="d-block">System Configuration</strong>
                    <small class="text-white-50">Atur pengaturan sistem</small>
                </span>
                <i class="bi bi-chevron-right admin-tile-arrow" aria-hidden="true"></i>
            </a>
        </div>
    </nav>

    <!-- DAFTAR LAPORAN -->
    <?php
    // Mengambil daftar kategori unik dari data $laporan untuk mengisi dropdown Kategori secara otomatis
    $daftarKategori = [];
    foreach ($laporan as $item) {
        $kat = trim((string) ($item['objek'] ?? ''));
        if ($kat !== '' && !in_array($kat, $daftarKategori, true)) {
            $daftarKategori[] = $kat;
        }
    }
    ?>

    <!-- 1. KARTU FILTER DATA (Sesuai Gambar 1) -->
    <section class="glass-card mb-4 overflow-hidden" aria-labelledby="filter-admin-title">
        <!-- Header dengan Garis Pembatas Oranye -->
        <div class="px-4 pt-4 pb-3" style="border-bottom: 1.5px solid #FC9406;">
            <h2 id="filter-admin-title" class="h4 fw-bold text-white mb-0">
                Filter <span style="color: #FC9406;">Data</span>
            </h2>
        </div>

        <!-- 4 Kolom Input Filter -->
        <div class="p-4">
            <div class="row g-3">
                <!-- Cari Data -->
                <div class="col-md-3">
                    <label for="adminSearchInput" class="form-label small text-white-50 mb-2">Cari data</label>
                    <div class="glass-input-group">
                        <input type="text" id="adminSearchInput" class="form-control" placeholder="Cari nama gedung, atau nomor">
                    </div>
                </div>

                <!-- Rentang Tanggal -->
                <div class="col-md-3">
                    <label for="adminDateFilter" class="form-label small text-white-50 mb-2">Rentang Tanggal</label>
                    <div class="glass-input-group">
                        <input type="date" id="adminDateFilter" class="form-control">
                    </div>
                </div>

                <!-- Kategori -->
                <div class="col-md-3">
                    <label for="adminCategoryFilter" class="form-label small text-white-50 mb-2">Kategori</label>
                    <div class="glass-input-group">
                        <select id="adminCategoryFilter" class="form-select">
                            <option value="semua" selected>Semua</option>
                            <?php foreach ($daftarKategori as $kat): ?>
                                <option value="<?= esc(strtolower($kat), 'attr') ?>"><?= esc($kat) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Status -->
                <div class="col-md-3">
                    <label for="adminStatusFilter" class="form-label small text-white-50 mb-2">Status</label>
                    <div class="glass-input-group">
                        <select id="adminStatusFilter" class="form-select">
                            <option value="semua" selected>Semua</option>
                            <option value="menunggu">Menunggu</option>
                            <option value="diproses">Diproses</option>
                            <option value="tindak lanjut">Tindak Lanjut</option>
                            <option value="menunggu pengesahan">Menunggu Pengesahan</option>
                            <option value="selesai">Selesai</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. KARTU DAFTAR LAPORAN ADMIN (Sesuai Gambar 2) -->
    <section class="glass-card p-4 p-md-5 mb-5" aria-labelledby="daftar-admin-title">
        <!-- Header Daftar Laporan & Tombol Export/print -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h2 id="daftar-admin-title" class="h4 fw-bold text-white mb-0">
                Daftar <span style="color: #FC9406;">Laporan</span>
            </h2>
            <button type="button" class="btn btn-glass-secondary btn-sm px-4 py-2" onclick="window.print()">
                Export/print
            </button>
        </div>

        <!-- Daftar Kartu Laporan (1 Kolom Penuh per Baris) -->
        <div id="admin-wadah-tabel" data-ajax-pagination>
            <div class="d-flex flex-column gap-3">
                <?php foreach ($laporan as $l): ?>
                    <?php
                    $idLaporan = (int) ($l['id'] ?? 0);
                    $status = strtolower(trim((string) ($l['status'] ?? 'menunggu')));
                    $prioritas = strtolower(trim(str_replace('_', ' ', (string) ($l['prioritas'] ?? ''))));
                    $kategori = strtolower(trim((string) ($l['objek'] ?? '')));
                    $rawTanggal = $l['created_at'] ?? ($l['tanggal_laporan'] ?? '');
                    $tanggalFilter = !empty($rawTanggal) ? date('Y-m-d', strtotime((string) $rawTanggal)) : '';

                    $statusClasses = [
                        'menunggu'            => 'border-light border-opacity-50 text-light',
                        'diproses'            => 'border-warning text-warning',
                        'tindak lanjut'       => 'border-info text-info',
                        'menunggu pengesahan' => 'border-primary text-info',
                        'selesai'             => 'border-success text-success',
                        'ditolak'             => 'border-danger text-danger',
                    ];

                    $prioritasClasses = [
                        'rendah'          => 'border-success border-opacity-50 text-white-50',
                        'sedang'          => 'border-warning text-warning',
                        'tinggi'          => 'border-danger text-danger',
                        'sangat mendesak' => 'border-danger text-danger',
                    ];

                    $statusClass    = $statusClasses[$status] ?? 'border-light border-opacity-50 text-light';
                    $prioritasClass = $prioritasClasses[$prioritas] ?? 'border-light border-opacity-25 text-white-50';
                    $prioritasLabel = $prioritas === '' ? '-' : ucwords($prioritas);
                    $searchKeywords = strtolower(trim(($l['nomor_laporan'] ?? '') . ' ' . ($l['gedung'] ?? '') . ' ' . ($l['ruangan'] ?? '') . ' ' . ($l['objek'] ?? '')));
                    ?>

                    <div class="glass-card bg-dark bg-opacity-25 p-4"
                        data-report-row
                        data-status="<?= esc($status, 'attr') ?>"
                        data-category="<?= esc($kategori, 'attr') ?>"
                        data-date="<?= esc($tanggalFilter, 'attr') ?>"
                        data-search="<?= esc($searchKeywords, 'attr') ?>">

                        <div class="row g-3 justify-content-between">
                            <!-- Kolom Kiri: Info Laporan & Prioritas -->
                            <div class="col-md-8 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="small text-white-50 fw-medium mb-2"><?= esc($l['nomor_laporan'] ?? '-') ?></div>
                                    <h3 class="h5 fw-bold text-white mb-2"><?= esc($l['objek'] ?? '-') ?></h3>
                                    <p class="fw-semibold text-white mb-1">
                                        <?= esc($l['gedung'] ?? '-') ?>-Lantai <?= esc($l['lantai'] ?? '-') ?>-<?= esc($l['ruangan'] ?? '-') ?>
                                    </p>

                                    <?php if (!empty($l['keluhan'])): ?>
                                        <p class="small text-white-50 mb-4" style="max-width: 540px;">
                                            <?= esc($l['keluhan']) ?>
                                        </p>
                                    <?php else: ?>
                                        <div class="mb-4"></div>
                                    <?php endif; ?>
                                </div>

                                <div>
                                    <span class="badge bg-dark bg-opacity-25 border rounded-pill px-4 py-2 fw-normal <?= esc($prioritasClass, 'attr') ?>">
                                        Tingkat Prioritas : <?= esc($prioritasLabel) ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Kolom Kanan: Status, Approve/Reject, & Tombol Detail -->
                            <div class="col-md-4 d-flex flex-column justify-content-between align-items-md-end gap-3">
                                <!-- Badge Status -->
                                <div class="w-100" style="max-width: 175px;">
                                    <span class="badge w-100 bg-dark bg-opacity-25 border py-2 rounded-3 fw-semibold <?= esc($statusClass, 'attr') ?>">
                                        <?= esc(ucfirst($status)) ?>
                                    </span>
                                </div>

                                <!-- Tombol Approve & Reject -->
                                <div class="d-flex flex-column gap-2 w-100" style="max-width: 175px;">
                                    <form action="<?= site_url('admin/approve/' . $idLaporan) ?>" method="post" class="m-0">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-glass-secondary btn-sm w-100 py-2 fw-semibold">
                                            Approve
                                        </button>
                                    </form>

                                    <form action="<?= site_url('admin/reject/' . $idLaporan) ?>" method="post" class="m-0">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-glass-secondary btn-sm w-100 py-2 fw-semibold">
                                            Reject
                                        </button>
                                    </form>
                                </div> <!-- Tombol Detail (Berbingkai Oranye seperti Gambar) -->
                                <div class="w-100" style="max-width: 175px;">
                                    <a href="<?= site_url('admin/detail/' . $idLaporan) ?>"
                                        class="btn btn-glass-secondary btn-sm w-100 py-2 fw-semibold"
                                        style="border-color: #FC9406;">
                                        <i class="bi bi-eye me-1" aria-hidden="true"></i>Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pesan Jika Data Kosong / Tidak Sesuai Filter -->
            <div data-report-empty class="text-center text-white-50 py-5 <?= count($laporan) > 0 ? 'd-none' : '' ?>">
                <?= count($laporan) > 0 ? 'Tidak ada laporan yang sesuai dengan filter ini.' : 'Belum ada laporan yang masuk.' ?>
            </div>

            <!-- Pagination Rata Kanan (Sesuai Gambar 2) -->
            <?php if (isset($pager) && $pager !== null): ?>
                <div class="d-flex justify-content-end mt-4">
                    <div class="pagination-wrap glass-card d-inline-flex rounded-pill p-2">
                        <?= $pager->links() ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('adminSearchInput');
        const dateFilter = document.getElementById('adminDateFilter');
        const categoryFilter = document.getElementById('adminCategoryFilter');
        const statusFilter = document.getElementById('adminStatusFilter');

        // 1. Fungsi Filter Gabungan (Cari Data, Tanggal, Kategori, Status)
        function applyAdminFilters() {
            const query = (searchInput?.value || '').toLowerCase().trim();
            const dateVal = dateFilter?.value || '';
            const catVal = (categoryFilter?.value || 'semua').toLowerCase();
            const statVal = (statusFilter?.value || 'semua').toLowerCase();

            const reportRows = document.querySelectorAll('[data-report-row]');
            const emptyRow = document.querySelector('[data-report-empty]');
            let visibleRows = 0;

            reportRows.forEach(function(row) {
                const rowSearch = row.dataset.search || '';
                const rowDate = row.dataset.date || '';
                const rowCat = row.dataset.category || '';
                const rowStat = row.dataset.status || '';

                const matchSearch = query === '' || rowSearch.includes(query);
                const matchDate = dateVal === '' || rowDate === dateVal;
                const matchCat = catVal === 'semua' || rowCat === catVal;
                const matchStat = statVal === 'semua' || rowStat === statVal;

                const isVisible = matchSearch && matchDate && matchCat && matchStat;
                row.classList.toggle('d-none', !isVisible);
                if (isVisible) visibleRows++;
            });

            if (emptyRow) {
                emptyRow.classList.toggle('d-none', visibleRows > 0);
            }
        }

        // Jalankan filter saat mengetik atau memilih opsi
        [searchInput, dateFilter, categoryFilter, statusFilter].forEach(function(el) {
            if (!el) return;
            el.addEventListener('input', applyAdminFilters);
            el.addEventListener('change', applyAdminFilters);
        });

        // 2. Styling Otomatis Pagination CI4 (Daur ulang .btn-glass-primary & .btn-glass-secondary)
        function styleGlassPagination() {
            document.querySelectorAll('.pagination-wrap ul').forEach(function(ul) {
                ul.classList.add('d-flex', 'align-items-center', 'list-unstyled', 'mb-0', 'gap-2');
                ul.querySelectorAll('li').forEach(function(li) {
                    const link = li.querySelector('a, span');
                    if (!link) return;
                    const isActive = li.classList.contains('active') || li.getAttribute('aria-current') === 'page';
                    link.className = isActive ?
                        'btn btn-sm btn-glass-primary rounded-3 px-3 py-1' :
                        'btn btn-sm btn-glass-secondary rounded-3 px-3 py-1';
                });
            });
        }

        styleGlassPagination();

        // 3. Pantau perubahan DOM jika pagination dimuat ulang lewat AJAX
        const wadahTabel = document.getElementById('admin-wadah-tabel');
        if (wadahTabel) {
            new MutationObserver(function() {
                styleGlassPagination();
                applyAdminFilters();
            }).observe(wadahTabel, {
                childList: true,
                subtree: true
            });
        }
    });
</script>

<?= $this->endsection() ?>