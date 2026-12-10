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
        }

        .navbar .nama-kampus {
            font-size: .65rem;
        }

        .navbar .nama-aplikasi {
            color: #FB9600;
        }

        /* dashboar css */
        .sambutan-hero {
            background-image:
                linear-gradient(rgba(50, 49, 49, 0.84)),
                url("<?= base_url('assets/bg-gedung.jpg') ?>");
            background-position: center, center;
            background-size: cover, 100% 100%;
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