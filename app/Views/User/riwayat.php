<?php
/**
 * @var array $laporan
 * @var \CodeIgniter\Pager\Pager $pager
 */
(!empty($row['ttd']));
helper('auth'); ?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Semua Riwayat Laporan</title>
    </head>
    <body>
        
        <div>
        <a href="<?= base_url('user/dashboard') ?>">Kembali ke Dashboard</a> |
        <a href="<?= base_url('user/lapor') ?>">Lapor</a> |
        <a href="<?= base_url('export') ?>">Export</a> |
        <a href="<?= base_url('profil') ?>">Profil</a> |
        <a href="<?= url_to('logout') ?>">Logout</a>
    </div>

    <h2>Semua Riwayat Laporan <?= esc(user()->username) ?></h2>
    <hr>

    <table border="1" cellpadding="6" cellspacing="4">
        <tr>
            <th colspan="5">Daftar Keseluruhan Pengaduan</th>
        </tr>
        <?php if (empty($laporan)): ?>
            <tr>
                <td colspan="5">Belum ada riwayat laporan.</td>
            </tr>
        <?php endif ?>

        <?php foreach ($laporan as $l): ?>
            <tr>
                <td><?= esc($l['nama_pelapor']) ?></td>
                <td>
                    <b><?= esc($l['objek']) ?></b> |
                    <?= esc($l['nomor_laporan']) ?>
                    | <?= esc($l['prioritas']) ?> |
                    <?= esc($l['jabatan']) ?>
                </td>
                <td>
                    <?= esc($l['gedung']) ?> - <?= esc($l['lantai']) ?> - <?= esc($l['ruangan']) ?> |
                    <?= esc($l['keluhan']) ?>
                </td>
                <td><?= esc($l['status']) ?></td>
                <td><a href="<?= base_url('user/detail/' . $l['id']) ?>">Detail</a></td>
            </tr>
            <?php endforeach ?>
    </table>

    <br>
    <div>
        <!-- Menampilkan tombol navigasi halaman/pagination -->
        <?= $pager->links('laporan', 'default_full') ?>
    </div>
    
</body>
</html>