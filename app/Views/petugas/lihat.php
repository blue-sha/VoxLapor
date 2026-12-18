<?php

/**
 * @var array $tanggapan
 * @var array $laporan
 * @var string|null $namaPetugas
 */

$status = strtolower((string) ($tanggapan['status_penanganan'] ?? ''));
$petugasNama = $tanggapan['nama_petugas'] ?? ($namaPetugas ?? '-');
$laporanId = (int) ($laporan['id'] ?? ($tanggapan['laporan_id'] ?? 0));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balasan Petugas - VoxLapor</title>
    <style>
        :root {
            --primary: #1428b8;
            --primary-dark: #0b1978;
            --bg-soft: #eef2ff;
            --border: #d0d7e6;
            --text: #1e293b;
            --muted: #64748b;
        }

        * {
            box-sizing: border-box;
            font-family: system-ui, -apple-system, sans-serif;
        }

        body {
            margin: 0;
            padding: 24px 16px;
            background: #f8fafc;
            color: var(--text);
        }

        .container {
            max-width: 960px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 20px;
        }

        h3 {
            margin: 0 0 16px;
            color: var(--primary-dark);
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        th,
        td {
            border: 1px solid var(--border);
            padding: 10px 12px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: var(--primary);
            color: #fff;
            font-weight: 600;
            white-space: nowrap;
        }

        tr:nth-child(even) td {
            background: var(--bg-soft);
        }

        .actions {
            margin-top: 18px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }

        .btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
        }

        .btn-back {
            background: var(--bg-soft);
            color: var(--primary-dark);
            border: 1px solid var(--border);
        }

        .btn-edit {
            background: var(--primary);
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="container">
        <h3>Balasan Petugas</h3>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal pemeriksaan</th>
                        <th>Hasil pemeriksaan</th>
                        <th>Tindakan yang dilakukan</th>
                        <th>Status penanganan</th>
                        <th>Petugas</th>
                        <?php if (! empty($tanggapan['target_penyelesaian'])): ?>
                            <th>Target penyelesaian</th>
                        <?php endif ?>
                        <?php if (! empty($tanggapan['ttd'])): ?>
                            <th>Tanda tangan petugas</th>
                        <?php endif ?>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= esc($tanggapan['tanggal_pemeriksaan'] ?? '-') ?></td>
                        <td><?= nl2br(esc($tanggapan['hasil_pemeriksaan'] ?? '-')) ?></td>
                        <td><?= nl2br(esc($tanggapan['tindakan_dilakukan'] ?? '-')) ?></td>
                        <td><?= esc($status !== '' ? ucwords(str_replace('_', ' ', $status)) : '-') ?></td>
                        <td><?= esc($petugasNama) ?></td>
                        <?php if (! empty($tanggapan['target_penyelesaian'])): ?>
                            <td><?= esc($tanggapan['target_penyelesaian']) ?></td>
                        <?php endif ?>
                        <?php if (! empty($tanggapan['ttd'])): ?>
                            <td>
                                <img src="<?= esc(base_url('uploads/tandatangan/petugas/' . $tanggapan['ttd']), 'attr') ?>" height="80" alt="Tanda tangan petugas" style="object-fit:contain;">
                            </td>
                        <?php endif ?>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="actions">
            <a href="<?= esc(base_url('petugas/detail/' . $laporanId), 'attr') ?>" class="btn btn-back">Kembali ke Detail</a>
            <?php if ($status !== 'selesai'): ?>
                <a href="<?= esc(base_url('petugas/tanggap/' . $laporanId), 'attr') ?>" class="btn btn-edit">Edit</a>
            <?php endif ?>
        </div>
    </div>
</body>

</html>