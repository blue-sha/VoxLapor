<?php /** @var array $laporan */ ?>
<a href="<?= base_url('user/riwayat') ?>"><button type="button">Kembali</button></a>
<h2>Detail Laporan</h2>
  <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">

<p><b>Nama pelapor :</b> <?= esc($laporan['nama_pelapor']) ?></p>
<p><b>email/no_hp</b> <?= esc($laporan['kontak']) ?></p>
<p><b>no_laporan:</b> <?= esc($laporan['nomor_laporan']) ?></p>
<p><b>Tanggal:</b> <?= esc($laporan['created_at']) ?></p>
<p><b>Lokasi:</b> <?= esc($laporan['gedung']) ?>, lantai <?= esc($laporan['lantai']) ?>, <?= esc($laporan['ruangan']) ?></p>
<p><b>Objek:</b> <?= esc($laporan['objek']) ?></p>
<p><b>Dampak:</b> <?= esc($laporan['dampak']) ?></p>
<p><b>Prioritas:</b> <?= esc($laporan['prioritas']) ?></p>
<p><b>Keluhan:</b><br><?= nl2br(esc($laporan['keluhan'])) ?></p>

<?php if ($laporan['foto']): ?>
    <img src="<?= base_url('uploads/laporan/' . $laporan['foto']) ?>" width="300">
<?php endif ?>
<?php if (!empty($laporan['tanda_tangan'])): ?>
    <img src="<?= base_url('uploads/tandatangan/user/' . esc($laporan['tanda_tangan'])) ?>"
         alt="Tanda Tangan" width="250">
<?php else: ?>
    <span class="text-muted">Belum ada TTD</span>
<?php endif; ?>

<hr>
<p><b>Status:</b> <?= esc($laporan['status']) ?></p>
<?php if ($laporan['status'] === 'ditolak'): ?>
        <b>Alasan ditolak:</b><br>
        <?= nl2br(esc($laporan['alasan_ditolak'] ?? '-')) ?>
    </p>
<?php endif ?>
<div class="Balasan">
<a href="<?= base_url('user/tanggapan/' . $laporan['id']) ?>">Lihat Balasan Petugas</a>
</div>