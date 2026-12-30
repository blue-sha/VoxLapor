<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Kepala Unit</title>
</head>
<nav>
    <a href="<?= base_url('beranda'); ?>">Beranda</a> |
    <a href="<?= base_url('kepalaunit/pengesahan'); ?>">Pengesahan</a> |
    <a href="<?= base_url('kepalaunit/riwayat'); ?>">Riwayat</a> |
    <a href="<?= base_url('kepalaunit/pengaturan'); ?>">Pengaturan</a> |
        <a href="<?= base_url('avatar/profil'); ?>">Profil</a> |
    <a href="<?= url_to('logout') ?>">Logout</a> |
</nav>

<h1>Dashboard Kepala Unit</h1>
<p>Selamat datang <?= esc(user()->username); ?></p>
<button type="button" data-filter="semua">Semua</button>
<button type="button" data-filter="hariIni">Hari Ini</button>
<button type="button" data-filter="kemarin">Kemarin</button><br>

<div class="total">
    <span><?= count($laporan['semua']); ?> <span>Laporan</span></span>
    <p>Jumlah laporan yang belum disahkan</p>
</div>
<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>Nomor Laporan</th>
            <th>Pelapor</th>
            <th>Objek</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody id="laporan-body">
        <?php foreach ($laporan['semua'] as $one): ?>
            <tr>
                <td><?= esc($one['nomor_laporan']); ?></td>
                <td><?= esc($one['nama_pelapor']); ?></td>
                <td><?= esc($one['objek']); ?></td>
                <td><?= esc($one['status']); ?></td>
                <td>
                    <button type="button"><a href="<?= base_url('kepalaunit/detail/' . $one['id']); ?>">Sahkan</a></button>
                    <button type="button"><a href="<?= base_url('kepalaunit/detail/' . $one['id']); ?>">Detail</a></button>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script>
    const dataLaporan = <?= json_encode($laporan, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    const tbody = document.getElementById('laporan-body');

    function renderRows(rows) {
        if (!rows || rows.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5">Tidak ada laporan.</td></tr>';
            return;
        }

        tbody.innerHTML = rows.map((one) => `
        <tr>
            <td>${escapeHtml(one.nomor_laporan)}</td>
            <td>${escapeHtml(one.nama_pelapor)}</td>
            <td>${escapeHtml(one.objek)}</td>
            <td>${escapeHtml(one.status)}</td>
            <td>
                <button type="button"><a href="<?= base_url('kepalaunit/pengesahan'); ?>">Sahkan</a></button>
                <button type="button">Detail</button>
            </td>
        </tr>
    `).join('');
    }

    function escapeHtml(val) {
        return String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    document.querySelectorAll('button[data-filter]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const key = btn.dataset.filter;
            renderRows(dataLaporan[key] || []);
        });
    });
</script>

</body>

</html>