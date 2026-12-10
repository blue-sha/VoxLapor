<?php

/**
 * @var string $username
 */
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
</head>

<body>
    <nav>
        <a href="<?= base_url('beranda'); ?>">Beranda</a>
        <a href="<?= base_url('admin/pengesahan'); ?>">Pengesahan</a>
        <a href="<?= base_url('admin/users'); ?>">Pengguna</a>
        <a href="<?= base_url('admin/settings'); ?>">Konfigurasi</a>
        <a href="<?= url_to('logout') ?>">Logout</a>
    </nav>
    <h3>Dashboard Admin</h3>
    <p>Kelola laporan, user, dan konfigurasi sistem. Mengesahkan laporan dan print laporan.</p>
    <p>Selamat datang, <?= esc($username) ?></p>

    <!-- LAPORAN MASUK -->
    <div>
        <p>Laporan Masuk: <?= $total; ?></p>
        <p>Proses: <?= $totalDiproses; ?></p>
        <p>Tindak lanjut: <?= $totalTindakLanjut; ?></p>
        <p>Menunggu Pengesahan: <?= $totalMenungguPengesahan; ?></p>
        <p>Selesai: <?= $totalSelesai; ?></p>
        <p>Ditolak: <?= $totalDitolak; ?></p>
    </div>

    <!-- DAFTAR LAPORAN -->
    <div>
        <table border=1 cellpadding=2>
            <tr>
                <th colspan=5>Daftar Pengesahan Laporan</th>
            </tr>
            <tr>
                <th>Nomor Pengaduan</th>
                <th>Pelapor</th>
                <th>Objek</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($laporan as $satuLapor): ?>
                <tr>
                    <td><?= esc($satuLapor['nomor_laporan']); ?></td>
                    <td><?= esc($satuLapor['nama_pelapor']); ?></td>
                    <td><?= esc($satuLapor['objek']); ?></td>
                    <td><?= esc($satuLapor['status']); ?></td>
                    <td><a href="<?= base_url('admin/detail/' . $satuLapor['id']); ?>">Detail</a><?php if ($satuLapor['status'] === 'menunggu pengesahan'): ?>
                        <a href="<?= base_url('admin/sahkan/' . $satuLapor['id']); ?>">Sahkan</a>
                    <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <button><a href="<?= base_url('admin/pengesahan'); ?>">Selengkapnya</a></button>
    </div>

    <!-- USER MANAGEMENT -->
    <div>
        <a href="<?= url_to('admin/users'); ?>">User Management</a>
    </div>

    <!-- SYSTEM CONFIGURATION -->
    <div>
        <a href="<?= url_to('admin/settings'); ?>">System Configuration</a>
    </div>
</body>

</html>