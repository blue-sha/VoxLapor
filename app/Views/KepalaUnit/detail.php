<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan</title>
</head>
<body>
    <h1>Detail Laporan <?= $laporan['nama_pelapor']; ?></h1>

    <div>
        <h2>Detail Laporan</h2>
        <p><b>Nomor Laporan</b> <?= $laporan['nomor_laporan']; ?></p>
        <p><b>Waktu Pengaduan</b> <?= $laporan['tanggal_laporan']; ?></p>
        <p><b>Objek Aduan</b> <?= $laporan['objek']; ?></p>
    </div>

    <div>
        <h2>Identitas Pelapor</h2>
        <p><b><?= $laporan['nama_pelapor']; ?></b></p>
        <p><?= $laporan['kontak']; ?></p>   
        <p><?= $laporan['no_identitas']; ?></p>
        <p><?= $laporan['jabatan']; ?></p>
    </div>

    <div>
        <h2>Informasi Lokasi</h2>
        <p><b>Gedung</b> <?= $laporan['gedung']; ?></p>
        <p><b>Lantai</b> <?= $laporan['lantai']; ?></p>
        <p><b>Ruangan</b> <?= $laporan['ruangan']; ?></p>
        <p><b>Tanggal Ditemukan</b> <?= $laporan['tanggal_ditemukan']; ?></p>
    </div>

    <div>
        <h2>Uraian Keluhan</h2>
        <p>
            <?= $laporan['keluhan']; ?>
        </p>
    </div>

    <div>
        <h2>Dampak Yang Ditimbulkan</h2>
        <p><b><?= $laporan['dampak']; ?></b></p>
        <p>Tingkat Prioritas <b><?= $laporan['prioritas']; ?></b></p>
    </div>

    <div>
        <h2>Dokumentasi</h2>
        <?php if (! empty($laporan['foto'])): ?>
            <img src="<?= esc(base_url('uploads/laporan/' . $laporan['foto'])); ?>" alt="Foto dokumentasi">
        <?php else: ?>
            <p>Tidak ada foto dokumentasi</p>
        <?php endif; ?>
    </div>

    <div>
        <h2>Tanda Tangan Pelapor</h2>
        <?php if (! empty($laporan['tanda_tangan'])): ?>
            <img src="<?= esc(base_url('uploads/tanda_tangan/user/' . $laporan['tanda_tangan'])); ?>" alt="Tanda tangan pelapor">
        <?php else: ?>
            <p>Tidak ada tanda tangan</p>
        <?php endif; ?>
    </div>

    <div>
        <?php if ($laporan['status'] === 'menunggu pengesahan'): ?>
            <button 
            type="button"
            data-type="modal-sahkan">Sahkan</button>
            <button type="button">Revisi</button>
        <?php elseif ($laporan['status'] === 'tindak lanjut' || $tanggapan['status_penanganan'] === 'dalam proses'): ?>
            <button>Lihat Tanggapan Petugas</button>
        <?php else: ?>
            <button type="button" disabled>Belum ada tanggapan</button>
        <?php endif; ?>
    </div>
    
    <dialog id="appModal">
        <div class="modal-box">
            <header class="modal-header">
                <h2 id="modalTitle">Modal</h2>
                <button type="button" id="closeModalBtn" aria-label="Tutup">✕</button>
            </header>

            <form id="modalForm">
                <?= csrf_field() ?>
                <div id="modalBody"></div>
                <div class="modal-actions" id="formActions">
                    <button type="button" id="cancelBtn">Batal</button>
                    <button type="reset" id="resetBtn">Reset</button>
                    <button type="submit" id="submitBtn">Simpan</button>
                </div>
            </form>

            <div id="modalInfoContainer">
                <div id="modalInfoBody"></div>
                <div class="modal-actions">
                    <button type="button" id="closeInfoBtn">Kembali</button>
                </div>
            </div>

            <form id="modalHapusContainer">
                <?= csrf_field() ?>
                <div id="modalHapusBody"></div>
                <div class="modal-actions">
                    <button type="submit" id="submitBtn">Hapus</button>
                </div>
            </form>
        </div>
    </dialog>
    <script>
    </script>
</body>
</html>