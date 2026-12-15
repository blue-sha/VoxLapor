1. Penambaha Route (Group Avatar dan TTD  )/ penambahan route di petugas yaitu penambahan setuju dan tolak dan juga dan lagi penambahan riwayat dan profil
2. penambahan controller export(ExportController),profil(ProfilController) dn TTD(TandaTanganController)
3. penambahan function setuju dan tolak
4. model ada penambahan angka 5 di find all dan jg di user model ada penambahan full_name,foto dan ttd di allowfield
5. penambahan di file keluhan (       <td>
    <a href="<?= base_url('petugas/detail/' . $l['id']) ?>">Detail</a>

    <?php if ($l['status'] === 'menunggu'): ?>
        <form action="<?= base_url('petugas/setujui/' . $l['id']) ?>" method="post" style="display:inline">
            <?= csrf_field() ?>
            <button type="submit">Approve</button>
        </form>

        <form action="<?= base_url('petugas/tolak/' . $l['id']) ?>" method="post" style="display:inline">
            <?= csrf_field() ?>
            <button type="submit">Reject</button>
        </form>
    <?php endif ?>
    </td>)
6. penambahan di dashboard user( <a href="riwayat"><button type="button">Selengkapnya</button></a>)
7. penambahan detail ( <?php if (!empty($row['ttd'])): ?>
    <img src="<?= base_url('uploads/canvas/' . esc($row['ttd'])) ?>"
         alt="Tanda Tangan">
<?php else: ?>
    <span class="text-muted">Belum ada TTD</span>
<?php endif; ?>)
8. Penambahan di lapor(            <fieldset>
<legend>Tanda Tangan</legend>
                <table border="1">
                    <tr>
                        <th>Tanda Tangan Pelapor</th>
                    </tr>
                    <tr>
                        <td><canvas id="ttd" width="300" height="120" style="border: none;"></canvas>
                        <button type="button" onclick="hapus()">hapus</button>
                        <button type="button" id="btnSavePng" class="btn btn-primary">Simpan</button></td>
</tr>
            </table>)
9. perubhan di profil(<img id="preview" src="<?= esc($foto) ?>" width="150" height="150"
     style="border-radius:50%; object-fit:cover;" alt="Foto profil">

<form action="<?= base_url('avatar/update') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <input type="file" name="foto" id="foto" accept="image/*" hidden>
    <label for="foto" class="tombol-ganti">Ganti</label>
    <p>
       <p><b>Name :</b> <?= esc($full_name) ?></p>
    </p>
    <p><b>Email:</b> <?= esc($email) ?></p>

    <button type="submit">Simpan</button>
</form>

<script>
document.getElementById('foto').addEventListener('change', function () {
    if (this.files[0]) {
        document.getElementById('preview').src = URL.createObjectURL(this.files[0]);
    }
});
</script>)
10. menambahkan file riwayat di folder user
11. penambahan menu home
11. PetugasController ada penambahan alasan
12. laporanConrtoller ada penambahan untuk post tanda tangan
13. Laporan model ada penambahan allow field ada penambahan (tanda_tangan,tanggapan,alasan)
14. file keluhan ada perubahan serta penambahan
15. dashboard(user) ada penambhan 1 baris detail
16. detail(user) ada perubahan serta penambahan
17. file lapor(user) ada perubahan serta penambahan 676767
18. petugasController
19. LaporanController,UserController
20. Models(LaporanModel,TanggapanLaporanModel)
21. folder views(Petugas)
22. views folder User(Dashboard,detail,Lapor) file baru tanggapan
23. public

14 desember 2026

24. petugas controler berubah ada penambahan
25. folder petugas sebagian besar berubah kecuali keluhan