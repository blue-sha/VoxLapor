<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balas Laporan</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body>

    <form id="formLapor" action="<?= base_url('petugas/tanggapan/' . $laporan['id']) ?>" method="post" enctype="multipart/form-data">

        <fieldset>
            <legend>Tindak Lanjut Petugas</legend>

            <label for="tanggalPemeriksaan">Tanggal Pemeriksaan :</label>
            <input type="date" name="tanggalPemeriksaan" id="tanggalPemeriksaan" value="<?= old('tanggalPemeriksaan') ?>" required>
            <br>

            <label for="hasilPemeriksaan">Hasil Pemeriksaan :</label>
            <br>
            <textarea name="hasilPemeriksaan" id="hasilPemeriksaan" rows="10" cols="150" maxlength="500"
                placeholder="Hasil Pemeriksaan Petugas..." required><?= old('hasilPemeriksaan') ?></textarea>
            <br>

            <label for="tindakan">Tindakan Yang Dilakukan :</label>
            <br>
            <textarea name="tindakan" id="tindakan" rows="10" cols="150" maxlength="500"
                placeholder="Tindakan Yang Dilakukan Oleh Petugas" required><?= old('tindakan') ?></textarea>
            <br><br>

            <span>Status Penanganan :</span>
            <label class="opsi"><input type="radio" name="statusPenanganan" value="selesai" required> Selesai</label>
            <label class="opsi"><input type="radio" name="statusPenanganan" value="diproses"> Dalam Proses</label>
            <label class="opsi"><input type="radio" name="statusPenanganan" value="menunggu_pengadaan"> Menunggu Pengadaan/Penggantian</label>
            <label class="opsi"><input type="radio" name="statusPenanganan" value="diteruskan"> Diteruskan Ke Unit Terkait</label>
            <br><br>

            <label for="target">Target Penyelesaian:</label>
            <input type="date" name="target" id="target" value="<?= old('target') ?>">
        </fieldset>

        <fieldset>
            <legend>Tanda Tangan</legend>
            <table border="1" cellspacing="0" cellpadding="5">
                <tr>
                    <th>Tanda Tangan Petugas</th>
                </tr>
                <tr>
                    <td>
                        <canvas id="ttd" width="300" height="120" style="border:1px solid #999; touch-action:none;"></canvas>
                        <input type="hidden" name="ttdData" id="ttdData">
                        <br>
                        <button type="button" onclick="hapus()">Hapus</button>
                    </td>
                </tr>
            </table>
        </fieldset>

        <button type="submit">Submit Balasan</button>
    </form>

    <script>
        const canvas = document.getElementById("ttd");
        const ctx = canvas.getContext("2d");
        const formLapor = document.getElementById("formLapor");
        const ttdDataInput = document.getElementById("ttdData");
        let lagiGambar = false;
        let adaTtd = false;

        function posisi(e) {
            const r = canvas.getBoundingClientRect();
            return {
                x: e.clientX - r.left,
                y: e.clientY - r.top
            };
        }

        // pointer events: jalan untuk mouse, touch, dan stylus
        canvas.addEventListener("pointerdown", function(e) {
            lagiGambar = true;
            const p = posisi(e);
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            canvas.setPointerCapture(e.pointerId);
        });

        canvas.addEventListener("pointermove", function(e) {
            if (!lagiGambar) return;
            const p = posisi(e);
            ctx.lineTo(p.x, p.y);
            ctx.stroke();
            adaTtd = true;
        });

        canvas.addEventListener("pointerup", function() {
            lagiGambar = false;
        });

        function hapus() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ttdDataInput.value = "";
            adaTtd = false;
        }

        formLapor.addEventListener("submit", function(e) {
            if (!adaTtd) {
                e.preventDefault();
                alert("Tanda tangan wajib diisi.");
                return;
            }
            ttdDataInput.value = canvas.toDataURL("image/png");
        });
    </script>
</body>

</html>