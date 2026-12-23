<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export</title>
</head>

<body>
    <h1>Export Laporan</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th colspan="5">Daftar Laporan</th>
        </tr>
        <tr>
            <th>Nomor Laporan</th>
            <th>Pelapor</th>
            <th>Objek</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($laporanExportable as $exportable): ?>
            <tr>
                <td><?= $exportable['nomor_laporan']; ?></td>
                <td><?= $exportable['nama_pelapor']; ?></td>
                <td><?= $exportable['objek']; ?></td>
                <td><?= $exportable['status']; ?></td>
                <td><button type="button"><a href="<?= base_url('ekspor/' . $exportable['id']); ?>">Ekspor</a></button></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>