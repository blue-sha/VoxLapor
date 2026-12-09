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
                linear-gradient(rgba(62, 62, 62, 0.7), rgba(54, 54, 55, 0.7)),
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
        <?= $this->include('layout/header') ?>
    <?php endif ?>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <?php if (empty($hideFooter)): ?>
        <?= $this->include('layout/footer') ?>
    <?php endif ?>
</body>

</html>