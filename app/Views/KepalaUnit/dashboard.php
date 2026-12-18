<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Kepala Unit</title>
</head>
    <nav>
        <a href="<?= base_url('beranda'); ?>">Beranda</a>
        <a href="<?= base_url('kepalaunit/pengesahan'); ?>">Pengesahan</a>
        <a href="<?= base_url('kepalaunit/riwayat'); ?>">Riwayat</a>
        <a href="<?= base_url('kepalaunit/pengaturan'); ?>">Pengaturan</a>
    </nav>

    <table border="1" cellpadding=5>
        <tr>
            <th>Nomor Laporan</th>
            <th>Pelapor</th>
            <th>Objek</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php foreach($laporan['menungguPengesahan'] as $one): ?>
            <tr>
                <td><?= $one['nomor_laporan']; ?></td>
                <td><?= $one['nama_pelapor']; ?></td>
                <td><?= $one['objek']; ?></td>
                <td><?= $one['status']; ?></td>
                <td>
                    <button type="button">Sahkan</button>
                    <button type="button">Detail</button>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>