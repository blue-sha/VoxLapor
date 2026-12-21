<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengesahan</title>
</head>

<body>
    <nav>
        <a href="<?= base_url('beranda'); ?>">Beranda</a>
        <a href="<?= base_url('kepalaunit/dashboard'); ?>">Dashboard</a>
        <a href="<?= base_url('kepalaunit/pengesahan'); ?>">Pengesahan</a>
        <a href="<?= base_url('kepalaunit/pengaturan'); ?>">Pengaturan</a>
    </nav>

    <h1>Pengesahan Laporan</h1>
    <table border="1" cellpadding=5>
        <tr>
            <th colspan="5">Daftar Laporan yang telah Disahkan</th>
        </tr>
        <tr>
            <th>Nomor Laporan</th>
            <th>Pelapor</th>
            <th>Objek</th>
            <th>Tanggal Disahkan</th>
            <th></th>
        </tr>
        <?php foreach ($data as $one): ?>
            <tr>
                <td><?= $one['laporan']['nomor_laporan'] ?? '-'; ?></td>
                <td><?= $one['laporan']['nama_pelapor'] ?? '-'; ?></td>
                <td><?= $one['laporan']['objek'] ?? '-'; ?></td>
                <td><?= $one['pengesahan'][2]['tanggal'] ?? '-'; ?></td>
                <td><button type="button"><a href="<?= base_url('kepalaunit/detail/' . $one['laporan']['id']); ?>">Detail</a></button></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>