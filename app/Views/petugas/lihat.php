<?php
/**
 * @var array $tanggapan
 * @var array $laporan
 */
$status = $tanggapan['status_penanganan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balasan Petugas - VoxLapor</title>
</head>

<body>
    <?= view('layout/RoleSidebar', ['roleSidebar' => 'petugas']) ?>
    <h3>Balasan Petugas</h3>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Tanggal pemeriksaan</th>
            <th>Hasil pemeriksaan</th>
            <th>Tindakan yang dilakukan</th>
            <th>Status penanganan</th>
            <?php if (! empty($tanggapan['target_penyelesaian'])): ?>
                <th>Target penyelesaian</th>
            <?php endif ?>
            <?php if (! empty($tanggapan['ttd'])): ?>
                <th>Tanda tangan petugas</th>
            <?php endif ?>
        </tr>
        <tr>
            <td><?= esc($tanggapan['tanggal_pemeriksaan']) ?></td>
            <td><?= nl2br(esc($tanggapan['hasil_pemeriksaan'])) ?></td>
            <td><?= nl2br(esc($tanggapan['tindakan_dilakukan'])) ?></td>
            <td><?= esc(ucwords(str_replace('_', ' ', $tanggapan['status_penanganan']))) ?></td>
            <?php if (! empty($tanggapan['target_penyelesaian'])): ?>
                <td><?= esc($tanggapan['target_penyelesaian']) ?></td>
            <?php endif ?>
            <?php if (! empty($tanggapan['ttd'])): ?>
                <td>
                    <img src="<?= base_url('uploads/tandatangan/petugas/' . esc($tanggapan['ttd'], 'attr')) ?>" height="80" alt="Tanda tangan petugas">
                </td>
            <?php endif ?>
        </tr>
    </table>

    <br>
    <a href="<?= base_url('petugas/detail/' . $laporan['id']) ?>">Kembali ke Detail</a> | 
            <?php if ($status === 'selesai'): ?>
                   
                <?php else: ?>
                 <a href="<?= base_url('petugas/tanggap/' . $tanggapan['id']) ?>">Edit</a>
            <?php endif ?>

</body>

            </html>