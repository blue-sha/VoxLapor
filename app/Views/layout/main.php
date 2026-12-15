<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'VoxLapor') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        html {
            scroll-behavior: smooth;
            scrollbar-width: none;
        }

        html::-webkit-scrollbar {
            display: none;
        }

        body {
            min-height: 100vh;
            -ms-overflow-style: none;
            background-color: #F0F4F8;
        }

        .navbar .nav-link {
            color: blue;
            width: auto;
        }

        .navbar .nama-aplikasi {
            color: #FB9600;
        }

        .navbar .offcanvas-body .navbar-links {
            gap: 0.25rem;
        }

        @media (min-width: 992px) {
            .navbar .container-fluid {
                position: relative;
            }

            .navbar .offcanvas-lg {
                flex-grow: 1;
            }

            .navbar .offcanvas-body {
                display: flex;
                align-items: center;
                justify-content: flex-end;
                padding: 0;
            }

            .navbar .navbar-links {
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
                width: max-content;
                flex-direction: row;
                gap: clamp(0.5rem, 1.5vw, 1.25rem) !important;
            }

            .navbar .navbar-actions {
                flex-direction: row;
                margin-left: auto;
            }
        }

        @media (max-width: 991.98px) {
            .navbar .offcanvas-lg {
                --bs-offcanvas-width: min(88vw, 24rem);
            }

            .navbar .mobile-menu-drawer {
                height: 100vh;
                height: 100dvh;
                max-height: 100vh;
                max-height: 100dvh;
            }

            .mobile-menu-drawer__header {
                display: flex;
                flex: 0 0 auto;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                width: 100%;
                min-height: 5.5rem;
                padding: 1rem 1.25rem;
                border: 0;
                background: linear-gradient(110deg, #1304e3, #315be8);
                box-sizing: border-box;
            }

            .mobile-menu-drawer__identity {
                flex: 1 1 auto;
                min-width: 0;
            }

            .mobile-menu-drawer__header .btn-close {
                flex: 0 0 auto;
                margin: 0;
            }

            .navbar .mobile-menu-drawer .offcanvas-body {
                display: flex;
                flex-direction: column;
                flex: 1 1 auto;
                width: 100%;
                min-height: 0;
                padding: 0;
                overflow-y: auto;
                background: #fff;
            }

            .mobile-menu-sheet__card {
                width: 100%;
                overflow: hidden;
            }

            .mobile-menu-sheet__card .list-group-item {
                border-color: #e9ecef;
                transition: background-color 0.2s ease;
            }

            .mobile-menu-sheet__card .list-group-item:hover {
                background-color: #f0f5ff;
            }

            .mobile-menu-sheet__icon {
                display: inline-grid;
                width: 2.25rem;
                height: 2.25rem;
                flex: 0 0 2.25rem;
                place-items: center;
                border-radius: 0.65rem;
                background: #e7efff;
                font-size: 1.1rem;
            }

            .mobile-menu-sheet__icon.text-danger {
                background: #f8d7da;
            }

            .navbar .offcanvas-body {
                display: flex;
                flex-direction: column;
                padding: 0.75rem 1.25rem 1.25rem;
            }

            .navbar .navbar-links {
                flex-direction: column;
                gap: 0.25rem !important;
            }

            .navbar .container-fluid {
                flex-wrap: nowrap;
                gap: 0.3rem;
            }

            .navbar .container-fluid > .d-flex {
                flex: 0 0 auto;
                min-width: 0;
                gap: 0.25rem !important;
            }

            .navbar .container-fluid > .d-flex img {
                width: clamp(36px, 10vw, 48px);
                height: auto;
            }

            .navbar .container-fluid > .d-flex .nav-link {
                max-width: 6rem;
                overflow: hidden;
                padding-inline: 0;
            }

            .navbar .container-fluid > .btn {
                flex: 0 0 auto;
                padding: 0.35rem 0.6rem;
                line-height: 1;
            }

            .navbar .navbar-links .bottom-nav-primary {
                display: none;
            }

            .navbar .navbar-links .nav-link {
                padding: 0.7rem 0.75rem;
                font-size: 1.05rem;
            }

            .navbar .navbar-actions {
                flex-direction: column;
                align-items: stretch;
                gap: 0.75rem !important;
                margin-top: 1rem;
                padding-top: 1rem;
                border-top: 1px solid #dee2e6;
            }

            .navbar .navbar-actions .nav-item,
            .navbar .navbar-actions .btn {
                width: 100%;
            }

            .navbar .navbar-actions .btn {
                padding: 0.65rem 1rem;
            }

            .navbar .nama-kampus {
                font-size: 0.6rem;
            }

            .navbar .nama-aplikasi {
                font-size: 0.85rem;
            }

        }

        @media (max-width: 380px) {
            .navbar .container-fluid > .d-flex .nav-link {
                max-width: 4.5rem;
            }
        }

        /* dashboar css */
        .sambutan-hero {
            background-image:
                linear-gradient(rgba(50, 49, 49, 0.84)),
                url("<?= base_url('assets/bg-gedung.jpg') ?>");
            background-position: center, center;
            background-size: cover, cover;
            background-repeat: no-repeat, no-repeat;
            background-attachment: fixed, fixed;
            display: flex;
            min-height: 95vh;
        }

        #content-2 {
            position: relative;
            margin-top: -2rem;
        }

        #content-2 .content-deskripsi {
            text-align: justify;
        }

        .content-illustration {
            width: 75%;
            height: 45rem;
            object-fit: contain;
            border-radius: 1rem;
        }

        #Polban {
        width: 35vh;
        height: 45vh;
        padding-bottom: 5rem !important;
    }

    @media (max-width: 991.98px) {
        .sambutan-hero #Polban {
            width: clamp(8rem, 26vw, 14rem);
            height: auto;
            max-height: 30vh;
            padding-bottom: 0 !important;
            object-fit: contain;
        }

        #content-2 .row {
            padding: 1.5rem !important;
        }

        #content-2 h1 {
            font-size: clamp(1.5rem, 4vw, 2rem);
        }

        #content-2 .content-deskripsi {
            font-size: 0.95rem;
            line-height: 1.55;
        }

        #content-2 .content-illustration {
            display: block;
            width: min(100%, 32rem);
            height: auto;
            max-height: 55vh;
            margin-inline: auto;
        }
    }

    @media (max-width: 575.98px) {
        #content-2 .row {
            --bs-gutter-y: 2rem;
            padding: 1.75rem 1.25rem !important;
        }

        #content-2 h1 {
            margin-bottom: 1.25rem;
            font-size: clamp(1.15rem, 5vw, 1.45rem);
            line-height: 1.35;
        }

        #content-2 .content-deskripsi {
            font-size: 0.82rem;
            line-height: 1.65;
        }

        #content-2 .content-deskripsi + .content-deskripsi {
            margin-top: 1rem;
        }
    }

    @media (max-width: 767.98px) {
        .sambutan-hero {
            min-height: 95vh;
            min-height: 95svh;
            padding-block: clamp(2rem, 6vh, 4rem);
        }

        .sambutan-hero #Polban {
            width: clamp(8rem, 38vw, 11rem);
            max-height: 30vh;
            max-height: 30svh;
        }

        .sambutan-hero h1 {
            font-size: clamp(1.65rem, 7vw, 2.25rem);
        }

        .sambutan-hero h4 {
            font-size: clamp(1rem, 4.5vw, 1.3rem);
        }

        .sambutan-hero .lead {
            max-width: 38rem;
            margin-inline: auto;
            font-size: clamp(0.95rem, 3.8vw, 1.1rem);
        }
    }

    @media (max-width: 380px) {
        .sambutan-hero {
            padding-inline: 0.5rem;
        }
    }

    @media (max-height: 500px) and (orientation: landscape) {
        .sambutan-hero {
            min-height: 100vh;
            min-height: 100svh;
            padding-block: 1.5rem;
        }

        .sambutan-hero #Polban {
            width: clamp(6rem, 20vw, 9rem);
            max-height: 22vh;
            max-height: 22svh;
        }
    }
    
    </style>
    <?= $this->renderSection('styles') ?>
</head>

<body>
    <?php if (empty($hideNavbar)): ?>
        <?php
        helper('auth');
        $navbarView = 'layout/navbar/Public';

        if (logged_in()) {
            if (in_groups('admin')) {
                $navbarView = 'layout/navbar/Admin';
            } elseif (in_groups('petugas')) {
                $navbarView = 'layout/navbar/Petugas';
            } elseif (in_groups('user')) {
                $navbarView = 'layout/navbar/User';
            }
        }
        ?>
        <?= $this->include($navbarView) ?>
    <?php endif ?>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <?php if (empty($hideFooter)): ?>
        <?= $this->include('layout/footer') ?>
    <?php endif ?>
</body>

</html>