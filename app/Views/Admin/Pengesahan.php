<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengesahan Laporan</title>
</head>
<body>
    <nav>
        <a href="<?= base_url('beranda'); ?>">Beranda</a>
        <a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a>
        <a href="<?= base_url('admin/users'); ?>">Pengguna</a>
        <a href="<?= base_url('admin/settings'); ?>">Konfigurasi</a>
        <a href="<?= url_to('logout') ?>">Logout</a>
    </nav>
    <table border=1 cellpadding=2>
        <tr>
            <th colspan=4>Daftar Kepala Unit</th>
        </tr>
        <tr>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Tanda Tangan</th>
            <th>Aksi</th>
        </tr>
        <button>+ Tambah Kepala Unit</button>
        <?php foreach ($kepalaUnit as $row): ?>
            <tr>
                <td><?= esc($row['nama']); ?></td>
                <td><?= esc($row['jabatan']); ?></td>
                <?php if (! empty(esc($row['tanda_tangan']))): ?>
                    <td><button>Lihat tanda tangan</button></td>
                <?php else: ?>
                    <td>Tidak ada</td>
                <?php endif; ?>
                <td>
                    <button>Edit</button>
                    <button>Hapus</button>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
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
</body>
</html>