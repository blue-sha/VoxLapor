<?php
/**
 * @var array      $laporan
 * @var array|null $tanggapan
 */
?>
<link rel="stylesheet" href="<?= base_url('css/style.css') ?>">

<a href="<?= base_url('user/riwayat') ?>"><button type="button">Kembali</button></a>
<h2>Detail Laporan</h2>

<p><b>Nama pelapor:</b> <?= esc($laporan['nama_pelapor']) ?></p>
<p><b>Email/No. HP:</b> <?= esc($laporan['kontak']) ?></p>
<p><b>No. laporan:</b> <?= esc($laporan['nomor_laporan']) ?></p>
<p><b>Tanggal:</b> <?= esc($laporan['created_at']) ?></p>
<p><b>Lokasi:</b> <?= esc($laporan['gedung']) ?>, lantai <?= esc($laporan['lantai']) ?>, <?= esc($laporan['ruangan']) ?></p>
<p><b>Objek:</b> <?= esc($laporan['objek']) ?></p>
<p><b>Dampak:</b> <?= esc($laporan['dampak']) ?></p>
<p><b>Prioritas:</b> <?= esc($laporan['prioritas']) ?></p>
<p><b>Keluhan:</b><br><?= nl2br(esc($laporan['keluhan'])) ?></p>

<?php if (! empty($laporan['foto'])): ?>
    <p><b>Foto:</b></p>
    <img src="<?= base_url('uploads/laporan/' . $laporan['foto']) ?>" width="300">
<?php endif ?>

<p><b>Tanda tangan pelapor:</b></p>
<?php if (! empty($laporan['tanda_tangan'])): ?>
    <img src="<?= base_url('uploads/tandatangan/user/' . $laporan['tanda_tangan']) ?>" alt="Tanda Tangan" width="250">
<?php else: ?>
    <span>Belum ada TTD</span>
<?php endif ?>

<hr>
<p><b>Status:</b> <?= esc(ucwords(str_replace('_', ' ', $laporan['status']))) ?></p>

<?php if ($laporan['status'] === 'ditolak'): ?>

    <p style="color:red">
        <b>Alasan ditolak:</b><br>
        <?= nl2br(esc($laporan['alasan_ditolak'] ?? '-')) ?>
    </p>

<?php elseif ($tanggapan): ?>

    <h3>Balasan Petugas</h3>
    <p><b>Tanggal pemeriksaan:</b> <?= esc($tanggapan['tanggal_pemeriksaan']) ?></p>
    <p><b>Hasil pemeriksaan:</b><br><?= nl2br(esc($tanggapan['hasil_pemeriksaan'])) ?></p>
    <p><b>Tindakan yang dilakukan:</b><br><?= nl2br(esc($tanggapan['tindakan_dilakukan'])) ?></p>
    <p><b>Status penanganan:</b> <?= esc(ucwords(str_replace('_', ' ', $tanggapan['status_penanganan']))) ?></p>

    <?php if (! empty($tanggapan['target_penyelesaian'])): ?>
        <p><b>Target penyelesaian:</b> <?= esc($tanggapan['target_penyelesaian']) ?></p>
    <?php endif ?>

    <?php if (! empty($tanggapan['ttd'])): ?>
        <p><b>Tanda tangan petugas:</b></p>
        <img src="<?= base_url('uploads/tandatangan/petugas/' . $tanggapan['ttd']) ?>" height="80">
    <?php endif ?>

<?php else: ?>

    <p>Belum ada tanggapan dari petugas.</p>

<?php endif ?>