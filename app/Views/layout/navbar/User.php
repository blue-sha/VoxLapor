<nav class="navbar navbar-expand-lg bg-light sticky-top shadow p-3 bg-body-tertiary rounded">
    <div class="container-fluid ">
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
        <div class="offcanvas offcanvas-end offcanvas-lg mobile-menu-drawer" tabindex="-1" id="navbarMenu" aria-label="Menu akun">
            <div class="offcanvas-body">
            <div class="mobile-account-menu d-lg-none w-100 bg-white">
                <div class="mobile-menu-drawer__header d-flex align-items-center justify-content-between gap-3 text-white">
                    <div class="mobile-menu-drawer__identity">
                        <p class="small fw-medium text-uppercase text-white-50 mb-1">Masuk sebagai</p>
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-primary p-2" aria-hidden="true">
                                <i class="bi bi-person-fill"></i>
                            </span>
                            <span class="fw-semibold text-truncate"><?= esc(user()->full_name ?: user()->username) ?></span>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white flex-shrink-0" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
                </div>
                <div class="list-group list-group-flush py-2">
                    <a href="<?= site_url('beranda') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 px-4 py-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary p-2" aria-hidden="true">
                            <i class="bi bi-house-door"></i>
                        </span>
                        <span class="fw-medium">Beranda</span>
                        <i class="bi bi-chevron-right ms-auto small text-secondary" aria-hidden="true"></i>
                    </a>
                    <a href="<?= site_url('user/dashboard') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 px-4 py-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary p-2" aria-hidden="true">
                            <i class="bi bi-speedometer2"></i>
                        </span>
                        <span class="fw-medium">Dashboard</span>
                        <i class="bi bi-chevron-right ms-auto small text-secondary" aria-hidden="true"></i>
                    </a>
                    <a href="<?= site_url('user/lapor') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 px-4 py-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary p-2" aria-hidden="true">
                            <i class="bi bi-megaphone"></i>
                        </span>
                        <span class="fw-medium">Lapor</span>
                        <i class="bi bi-chevron-right ms-auto small text-secondary" aria-hidden="true"></i>
                    </a>
                    <a href="<?= site_url('ekspor/ekspor') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 px-4 py-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary p-2" aria-hidden="true">
                            <i class="bi bi-file-earmark-arrow-down"></i>
                        </span>
                        <span class="fw-medium">Ekspor</span>
                        <i class="bi bi-chevron-right ms-auto small text-secondary" aria-hidden="true"></i>
                    </a>
                    <a href="<?= site_url('avatar/profil') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 px-4 py-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary p-2" aria-hidden="true">
                            <i class="bi bi-person"></i>
                        </span>
                        <span class="fw-medium">Profil</span>
                        <i class="bi bi-chevron-right ms-auto small text-secondary" aria-hidden="true"></i>
                    </a>
                    <a href="<?= site_url('user/riwayat') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 px-4 py-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary p-2" aria-hidden="true">
                            <i class="bi bi-clock-history"></i>
                        </span>
                        <span class="fw-medium">Riwayat Pengaduan</span>
                        <i class="bi bi-chevron-right ms-auto small text-secondary" aria-hidden="true"></i>
                    </a>
                    <a href="<?= url_to('logout') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 px-4 py-3 text-danger">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-danger-subtle text-danger p-2" aria-hidden="true">
                            <i class="bi bi-box-arrow-right"></i>
                        </span>
                        <span class="fw-medium">Keluar</span>
                        <i class="bi bi-chevron-right ms-auto small text-danger" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <ul class="navbar-nav navbar-links fs-4 gap-md-5 d-none d-lg-flex">
                <li class="nav-item bottom-nav-primary">
                    <a class="nav-link" href="<?= base_url('beranda') ?>">Beranda</a>
                </li>
                <li class="nav-item bottom-nav-primary">
                    <a class="nav-link" href="<?= base_url('user/dashboard') ?>">Dashboard</a>
                </li>
                <li class="nav-item bottom-nav-primary">
                    <a class="nav-link" href="<?= base_url('user/lapor') ?>">Lapor</a>
                </li>
                <li class="nav-item bottom-nav-primary">
                    <a class="nav-link" href="<?= base_url('ekspor/ekspor') ?>">Ekspor</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('avatar/profil') ?>">Profil</a>
                </li>
            </ul>
            <ul class="navbar-nav navbar-actions gap-3 d-none d-lg-flex">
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
    </div>
</nav>