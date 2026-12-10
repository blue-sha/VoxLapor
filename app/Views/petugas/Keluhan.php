<?php
/**
 * @var array  $laporan
 * @var string $status
 * @var \CodeIgniter\Pager\Pager $pager
 */
?>
<nav>
    <a href="<?= base_url('petugas/dashboard') ?>">Dashboard</a> |
    <a href="<?= base_url('petugas/keluhan') ?>">Keluhan</a>
</nav>

<h2>Daftar Keluhan</h2>

<?php if (session()->getFlashdata('pesan')): ?>
    <p style="color:green"><?= esc(session()->getFlashdata('pesan')) ?></p>
<?php endif ?>

<p>
    <a href="?status=menunggu">Baru</a> |
    <a href="?status=diproses">Diproses</a> |
    <a href="?status=selesai">Selesai</a> |
    <a href="?status=semua">Semua</a>
</p>

<table border="1" cellpadding="6">
     <tr>
            <th colspan="5">Daftar Keseluruhan Pengaduan</th>
        </tr>
        <?php if (empty($laporan)): ?>
            <tr>
                <td colspan="5">Belum ada riwayat laporan.</td>
            </tr>
        <?php endif ?>

        <?php foreach ($laporan as $l): ?>
            <tr>
                <td><?= esc($l['nama_pelapor']) ?></td>
                <td>
                    <b><?= esc($l['objek']) ?></b> |
                    <?= esc($l['nomor_laporan']) ?>
                    | <?= esc($l['prioritas']) ?> |
                    <?= esc($l['jabatan']) ?>
                </td>
                <td>
                    <?= esc($l['gedung']) ?> - <?= esc($l['lantai']) ?> - <?= esc($l['ruangan']) ?> |
                    <?= esc($l['keluhan']) ?>
                </td>
                <td><?= esc($l['status']) ?></td>
                <td><a href="<?= base_url('petugas/detail/' . $l['id']) ?>">Detail</a>
    

    <?php if ($l['status'] === 'menunggu'): ?>
        <form action="<?= base_url('petugas/setujui/' . $l['id']) ?>" method="post" style="display:inline">
            <?= csrf_field() ?>
            <button type="submit">Approve</button>
        </form>

       <button type="submit" onclick="bukaTolak(<?= (int) $l['id'] ?>)">Reject</button>
            <?= csrf_field() ?>
        </form>
    <?php endif ?>
    </td>
    </tr>
    <?php endforeach ?>
</table>
<dialog id="popup-tolak">
    <form method="post" id="form-tolak">
        <?= csrf_field() ?>
        <h3>Tolak Laporan</h3>
        <label for="alasan">Alasan penolakan:</label><br>
        <textarea name="alasan" id="alasan" rows="4" cols="40" required></textarea><br><br>
        <button type="submit">Tolak</button>
        <button type="button" onclick="document.getElementById('popup-tolak').close()">Batal</button>
    </form>
</dialog>

<script>
function bukaTolak(id) {
    document.getElementById('form-tolak').action = '<?= base_url('petugas/tolak') ?>/' + id;
    document.getElementById('alasan').value = '';
    document.getElementById('popup-tolak').showModal();
}
</script>
 <div>
        <?= $pager->links() ?>
    </div>
