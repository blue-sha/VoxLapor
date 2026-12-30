<?php
/**
 * @var string $full_name
 * @var string $email
 * @var string $foto
 */
?>
<a href="<?= base_url('/') ?>"><button type="button">Kembali</button></a>
<h2>Profil</h2>

<img id="preview" src="<?= esc($foto) ?>" width="150" height="150"
     style="border-radius:50%; object-fit:cover;" alt="Foto profil">

<form action="<?= base_url('avatar/update') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <input type="file" name="foto" id="foto" accept="image/*" hidden>
    <label for="foto" class="tombol-ganti">Ganti</label>
    <p>
       <p><b>Name :</b> <?= esc($full_name) ?></p>
    </p>
    <p><b>Email:</b> <?= esc($email) ?></p>
<p><b>Jabatan :</b> <?=  esc($jabatan) ?></p>
    <button type="submit">Simpan</button>
</form>

<script>
document.getElementById('foto').addEventListener('change', function () {
    if (this.files[0]) {
        document.getElementById('preview').src = URL.createObjectURL(this.files[0]);
    }
});
</script>