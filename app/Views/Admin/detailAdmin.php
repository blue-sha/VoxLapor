<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan Admin</title>
</head>

<body>
    <a href="<?= base_url('admin/dashboard'); ?>">Kembali</a>
    <h1>Detail Laporan</h1>
    <p><b>Nomor Laporan:</b> <?= esc($laporan['nomor_laporan']); ?></p>
    <p><b>Tanggal Keluhan:</b> <?= esc($laporan['created_at']); ?></p>
    <p><b>Jenis Keluhan:</b> <?= esc($laporan['objek']); ?></p>
    <p><b>Pelapor:</b> <?= esc($laporan['nama_pelapor']) ?> (<?= esc($laporan['jabatan']) ?>)</p>
    <p><b>Kontak:</b> <?= esc($laporan['kontak']) ?></p>
    <p><b>Unit/Prodi:</b> <?= esc($laporan['unit_program']) ?></p>
    <p><b>NIP/NIDN:</b> <?= esc($laporan['no_identitas']); ?></p>
    <p><b>Jabatan:</b> <?= esc($laporan['jabatan']); ?></p>
    <p><b>Uraian Keluhan:</b> <?= esc($laporan['keluhan']); ?></p>
    <p><b>Lokasi:</b> <?= esc($laporan['gedung']) ?>, lantai <?= esc($laporan['lantai']) ?>, <?= esc($laporan['ruangan']) ?></p>
    <p><b>Tanggal ditemukan:</b> <?= esc($laporan['tanggal_ditemukan']) ?></p>
    <p><b>Dampak:</b> <?= esc($laporan['dampak']) ?></p>
    <p><b>Prioritas:</b> <?= esc($laporan['prioritas']) ?></p>
    <p><b>Keluhan:</b><br><?= nl2br(esc($laporan['keluhan'])) ?></p>

    <?php if ($laporan['foto']): ?>
        <img src="<?= base_url('uploads/laporan/' . $laporan['foto']) ?>" width="300">
    <?php endif ?>
    <?php if ($laporan['tanda_tangan']): ?>
        <img src="<?= base_url('uploads/tanda_tangan/pelapor/' . $laporan['tanda_tangan']) ?>" width="300">
    <?php endif ?>

    <?php if (! empty($tanggapanLaporan)): ?>
        <h1>Tanggapan Petugas</h1>
        <p><b>Status Penanganan:</b> <?= esc($tanggapanLaporan['status_penanganan']); ?></p>
        <p><b>Hasil Pemeriksaan:</b> <?= esc($tanggapanLaporan['hasil_pemeriksaan']); ?></p>
        <p><b>Tindakan Yang Dilakukan:</b> <?= esc($tanggapanLaporan['tindakan_dilakukan']); ?></p>
        <p><b>Tanggal Pemeriksaan:</b> <?= esc($tanggapanLaporan['tanggal_pemeriksaan']); ?></p>
        <?php if ($tanggapanLaporan['tanda_tangan']): ?>
            <img src="<?= base_url('uploads/tanda_tangan/petugas/' . $tanggapanLaporan['tanda_tangan']) ?>" width="300">
        <?php endif ?>
        <p><b>Target Penyelesaian:</b> <?= esc($tanggapanLaporan['target_penyelesaian']); ?></p>
        <p><b>Petugas:</b> <?= esc($tanggapanLaporan['full_name']); ?></p>
    <?php else: ?>
        <h1>Tanggapan Petugas</h1>
        <p><b>Belum ada tanggapan</b></p>
    <?php endif; ?>
</body>

</html>