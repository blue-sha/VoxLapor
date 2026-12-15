<?php
/**
 * @var array      $laporan
 * @var array|null $tanggapan
 */
?>
<a href="<?= base_url('user/detail/' .  $laporan['id']) ?>"><button type="button">Kembali</button></a>
<h2>Tanggapan Laporan <?= esc($laporan['nomor_laporan'] ?? '') ?></h2>

<p><b><?= esc($laporan['objek']) ?></b> - <?= esc($laporan['gedung']) ?> / <?= esc($laporan['ruangan']) ?></p>
<p><b>Status:</b> <?= esc(ucwords(str_replace('_', ' ', $laporan['status']))) ?></p>
<hr>

<?php if ($laporan['status'] === 'ditolak'): ?>

    <p style="color:red">
        <b>Alasan ditolak:</b><br>
        <?= nl2br(esc($laporan['alasan_ditolak'] ?? '-')) ?>
    </p>

<?php elseif ($tanggapan): ?>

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