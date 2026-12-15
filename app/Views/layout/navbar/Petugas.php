<nav class="navbar navbar-expand-lg bg-light sticky-top shadow p-3 bg-body-tertiary rounded">
    <div class="container-fluid">
        <div class="d-flex align-items-center gap-2">
            <a href="<?= site_url('/') ?>">
                <img src="<?= base_url('/assets/VoxLogo.svg') ?>" width="50" height="38" alt="Logo Politeknik Negeri Bandung">
            </a>
            <a class="nav-link d-flex flex-column" href="<?= site_url('/') ?>">
                <p class="mb-0 nama-kampus">Politeknik Negri Bandung</p>
                <h6 class="mb-0 nama-aplikasi">VoxLaporan</h6>
            </a>
        </div>
        <button class="btn btn-outline-primary d-lg-none ms-auto" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarMenu" aria-controls="navbarMenu" aria-label="Buka menu">
            <i class="bi bi-list fs-3" aria-hidden="true"></i>
        </button>
        <div class="offcanvas offcanvas-end offcanvas-lg mobile-menu-drawer" tabindex="-1" id="navbarMenu" aria-label="Menu petugas">
            <div class="offcanvas-header mobile-menu-drawer__header d-lg-none">
                <h5 class="offcanvas-title" id="navbarMenuLabel">Menu</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
            </div>
            <div class="offcanvas-body">
            <div class="mobile-menu-sheet__card d-lg-none">
                <div class="list-group list-group-flush">
                    <a href="<?= site_url('Beranda') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 px-4 py-3"><span class="mobile-menu-sheet__icon text-primary"><i class="bi bi-house-door" aria-hidden="true"></i></span><span class="fw-medium">Beranda</span><i class="bi bi-chevron-right ms-auto small text-secondary" aria-hidden="true"></i></a>
                    <a href="<?= site_url('petugas/dashboard') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 px-4 py-3"><span class="mobile-menu-sheet__icon text-primary"><i class="bi bi-speedometer2" aria-hidden="true"></i></span><span class="fw-medium">Dashboard</span><i class="bi bi-chevron-right ms-auto small text-secondary" aria-hidden="true"></i></a>
                    <a href="<?= site_url('petugas/keluhan') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 px-4 py-3"><span class="mobile-menu-sheet__icon text-primary"><i class="bi bi-chat-square-text" aria-hidden="true"></i></span><span class="fw-medium">Keluhan</span><i class="bi bi-chevron-right ms-auto small text-secondary" aria-hidden="true"></i></a>
                    <a href="<?= site_url('ekspor/ekspor') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 px-4 py-3"><span class="mobile-menu-sheet__icon text-primary"><i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i></span><span class="fw-medium">Ekspor</span><i class="bi bi-chevron-right ms-auto small text-secondary" aria-hidden="true"></i></a>
                    <a href="<?= url_to('logout') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 px-4 py-3 text-danger"><span class="mobile-menu-sheet__icon text-danger"><i class="bi bi-box-arrow-right" aria-hidden="true"></i></span><span class="fw-medium">Logout</span><i class="bi bi-chevron-right ms-auto small text-danger" aria-hidden="true"></i></a>
                </div>
            </div>
            <ul class="navbar-nav navbar-links fs-4 gap-md-5 d-none d-lg-flex">
                <li class="nav-item bottom-nav-primary"><a class="nav-link" href="<?= site_url('Beranda') ?>">Beranda</a></li>
                <li class="nav-item bottom-nav-primary"><a class="nav-link" href="<?= site_url('petugas/dashboard') ?>">Dashboard</a></li>
                <li class="nav-item bottom-nav-primary"><a class="nav-link" href="<?= site_url('petugas/keluhan') ?>">Daftar Keluhan</a></li>
                <li class="nav-item bottom-nav-primary"><a class="nav-link" href="<?= site_url('ekspor/ekspor') ?>">Ekspor</a></li>
            </ul>
            <ul class="navbar-nav navbar-actions gap-3 d-none d-lg-flex">
                <li class="nav-item border rounded-3">
                    <a href="<?= url_to('logout') ?>" class="btn btn-primary">Logout</a>
                </li>
            </ul>
            </div>
        </div>
    </div>
</nav>