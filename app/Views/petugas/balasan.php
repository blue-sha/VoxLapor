<?php

/**
 * @var array  $laporan
 * @var array  $tanggapan
 * @var bool   $isEdit
 * @var string $namaPetugas
 * @var string $nama_petugas
 */

$isEdit            = $isEdit ?? false;
$tanggapan         = $tanggapan ?? [];
$namaPetugasTampil = $namaPetugas ?? ($nama_petugas ?? 'Petugas');
$statusVal         = old('statusPenanganan', $tanggapan['status_penanganan'] ?? '');
$hasilVal          = old('hasilPemeriksaan', $tanggapan['hasil_pemeriksaan'] ?? '');
$tindakanVal       = old('tindakan', $tanggapan['tindakan_dilakukan'] ?? '');
$tglPeriksa        = old('tanggalPemeriksaan', $tanggapan['tanggal_pemeriksaan'] ?? '');
$targetVal         = old('target', $tanggapan['target_penyelesaian'] ?? '');
$ttdLama           = $tanggapan['ttd'] ?? '';
$validationErrors  = session('errors') ?? [];
$laporanId         = (int) ($laporan['id'] ?? ($tanggapan['laporan_id'] ?? 0));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEdit ? 'Edit Balasan Laporan' : 'Balas Laporan' ?> - VoxLapor</title>
    <style>
        :root {
            --accent: #f59e0b;
            --accent-deep: #d97706;
            --glass: rgba(24, 29, 54, 0.62);
            --glass-strong: rgba(16, 20, 40, 0.84);
            --glass-input: rgba(15, 19, 36, 0.65);
            --border: rgba(255, 255, 255, 0.20);
            --text: #f8fafc;
            --muted: #cbd5e1;
            --danger-bg: rgba(185, 28, 28, 0.25);
            --danger-text: #fecaca;
            --bg-mountain: url('<?= esc(base_url('assets/img/bg-mountain.jpg'), 'attr') ?>');
        }

        *, *::before, *::after {
            box-sizing: border-box;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 28px 16px;
            color: var(--text);
            background:
                linear-gradient(180deg, rgba(13, 17, 36, 0.74) 0%, rgba(28, 25, 48, 0.64) 55%, rgba(15, 18, 34, 0.88) 100%),
                var(--bg-mountain) center / cover fixed no-repeat,
                linear-gradient(135deg, #1b2244 0%, #3b2d4a 55%, #161b33 100%);
        }

        .modal-card {
            max-width: 780px;
            margin: 0 auto;
            background: var(--glass);
            backdrop-filter: blur(16px);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 22px 50px rgba(10, 14, 30, 0.55);
        }

        .modal-header {
            background: var(--glass-strong);
            border-bottom: 1px solid var(--border);
            color: #fff;
            padding: 15px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--accent);
        }

        .close-link {
            color: #fff;
            text-decoration: none;
            font-size: 1.45rem;
            line-height: 1;
            padding: 2px 8px;
            border-radius: 8px;
            border: 1px solid transparent;
        }

        .close-link:hover {
            border-color: var(--border);
            background: rgba(255, 255, 255, 0.08);
        }

        .modal-body {
            padding: 22px;
        }

        .alert-error {
            background: var(--danger-bg);
            color: var(--danger-text);
            border: 1px solid rgba(239, 68, 68, 0.5);
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 18px;
            font-size: 0.88rem;
        }

        .status-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .status-icon {
            width: 44px;
            height: 44px;
            border-radius: 50% 50% 50% 4px;
            background: rgba(245, 158, 11, 0.2);
            border: 1px solid rgba(245, 158, 11, 0.55);
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .status-box {
            flex: 1;
            background: var(--glass-input);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 14px;
            padding: 12px 14px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .status-label {
            font-size: 0.85rem;
            color: #fbbf24;
            font-weight: 700;
        }

        .status-options {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .status-pill {
            background: rgba(24, 29, 54, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 0.82rem;
            color: var(--text);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .status-pill input {
            accent-color: var(--accent);
        }

        .status-pill input:checked + span {
            font-weight: 700;
            color: #fbbf24;
        }

        .section-box {
            background: var(--glass-input);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 14px;
            padding: 12px;
            margin-bottom: 18px;
        }

        .section-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--accent);
            color: #111827;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 0.84rem;
            font-weight: 700;
        }

        .section-box textarea {
            width: 100%;
            min-height: 112px;
            margin-top: 8px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 0.92rem;
            background: rgba(24, 29, 54, 0.72);
            color: #fff;
            resize: vertical;
        }

        .section-box textarea::placeholder {
            color: var(--muted);
        }

        .two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 18px;
        }

        .ttd-area {
            background: rgba(24, 29, 54, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 10px;
            padding: 10px;
            margin-top: 8px;
            text-align: center;
        }

        .ttd-area canvas {
            width: 100%;
            max-width: 100%;
            height: 110px;
            background: #fff;
            border: 1px dashed rgba(245, 158, 11, 0.7);
            border-radius: 8px;
            touch-action: none;
        }

        .ttd-preview {
            margin-bottom: 8px;
        }

        .ttd-preview img {
            max-height: 60px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: #fff;
            padding: 2px;
        }

        .btn-clear {
            margin-top: 8px;
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #fde68a;
            border-radius: 8px;
            padding: 5px 14px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-clear:hover {
            background: rgba(245, 158, 11, 0.18);
        }

        .date-box {
            background: var(--glass-input);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 14px;
            padding: 12px;
        }

        .date-box input[type="date"] {
            width: 100%;
            margin-top: 8px;
            padding: 8px 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            background: rgba(24, 29, 54, 0.72);
            font-weight: 600;
            color: #fff;
            color-scheme: dark;
        }

        .footer-bar {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--glass-input);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 18px;
        }

        .footer-cell {
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-cell > div {
            flex: 1;
        }

        .footer-cell + .footer-cell {
            border-left: 1px solid rgba(255, 255, 255, 0.16);
        }

        .footer-cell label {
            display: block;
            font-size: 0.75rem;
            color: var(--muted);
        }

        .footer-cell input[type="date"] {
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 6px;
            padding: 5px 8px;
            background: rgba(24, 29, 54, 0.72);
            font-weight: 700;
            color: #fff;
            margin-top: 3px;
            color-scheme: dark;
        }

        .petugas-name {
            font-weight: 700;
            color: #fbbf24;
            font-size: 0.92rem;
            margin-top: 3px;
        }

        .submit-wrap {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-submit {
            background: var(--accent);
            color: #111827;
            border: none;
            border-radius: 10px;
            padding: 11px 24px;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: var(--accent-deep);
        }

        @media (max-width: 640px) {
            .two-col, .footer-bar {
                grid-template-columns: 1fr;
            }
            .footer-cell + .footer-cell {
                border-left: none;
                border-top: 1px solid rgba(255, 255, 255, 0.16);
            }
        }
    </style>
</head>
<body>
    <div class="modal-card">
        <div class="modal-header">
            <h2><?= $isEdit ? 'Edit Hasil Tindak Lanjut' : 'Hasil Tindak Lanjut' ?></h2>
            <a href="<?= esc(base_url('petugas/detail/' . $laporanId), 'attr') ?>" class="close-link" title="Kembali">&times;</a>
        </div>

        <form id="formLapor" class="modal-body" action="<?= esc(base_url('petugas/tanggapan/' . $laporanId), 'attr') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif ?>

            <?php if (! empty($validationErrors)): ?>
                <div class="alert-error">
                    <ul style="margin:0; padding-left:18px;">
                        <?php foreach ($validationErrors as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif ?>

            <!-- Status Penanganan -->
            <div class="status-bar">
                <div class="status-icon">&#10003;</div>
                <div class="status-box">
                    <span class="status-label">Status Penanganan</span>
                    <div class="status-options">
                        <label class="status-pill">
                            <input type="radio" name="statusPenanganan" value="selesai" <?= $statusVal === 'selesai' ? 'checked' : '' ?> required>
                            <span>Selesai</span>
                        </label>
                        <label class="status-pill">
                            <input type="radio" name="statusPenanganan" value="dalam proses" <?= $statusVal === 'dalam proses' ? 'checked' : '' ?>>
                            <span>Dalam Proses</span>
                        </label>
                        <label class="status-pill">
                            <input type="radio" name="statusPenanganan" value="menunggu pengadaan" <?= $statusVal === 'menunggu pengadaan' ? 'checked' : '' ?>>
                            <span>Menunggu Pengadaan</span>
                        </label>
                        <label class="status-pill">
                            <input type="radio" name="statusPenanganan" value="diteruskan" <?= $statusVal === 'diteruskan' ? 'checked' : '' ?>>
                            <span>Diteruskan</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Hasil Pemeriksaan -->
            <div class="section-box">
                <label for="hasilPemeriksaan" class="section-tab">&#128196; Hasil Pemeriksaan</label>
                <textarea name="hasilPemeriksaan" id="hasilPemeriksaan" maxlength="500"
                    placeholder="Hasil Pemeriksaan Petugas..." required><?= esc($hasilVal) ?></textarea>
            </div>

            <!-- Tindakan Yang Dilakukan -->
            <div class="section-box">
                <label for="tindakan" class="section-tab">&#9881; Tindakan Yang Dilakukan</label>
                <textarea name="tindakan" id="tindakan" maxlength="500"
                    placeholder="Tindakan Yang Dilakukan Oleh Petugas" required><?= esc($tindakanVal) ?></textarea>
            </div>

            <!-- Tanda Tangan & Tanggal Pemeriksaan -->
            <div class="two-col">
                <div class="section-box" style="margin-bottom:0;">
                    <div class="section-tab">&#9998; Tanda Tangan Petugas</div>
                    <div class="ttd-area">
                        <?php if ($isEdit && ! empty($ttdLama)) : ?>
                            <div class="ttd-preview">
                                <div style="font-size:0.75rem; color:var(--muted); margin-bottom:4px;">Tanda tangan saat ini:</div>
                                <img src="<?= esc(base_url('uploads/tandatangan/petugas/' . $ttdLama), 'attr') ?>" alt="Tanda tangan saat ini">
                            </div>
                        <?php endif ?>
                        <canvas id="ttd" width="300" height="110"></canvas>
                        <input type="hidden" name="ttdData" id="ttdData">
                        <div>
                            <button type="button" class="btn-clear" onclick="hapus()">Hapus</button>
                        </div>
                    </div>
                </div>

                <div class="date-box">
                    <label for="tanggalPemeriksaan" class="section-tab">&#128197; Tanggal pemeriksaan</label>
                    <input type="date" name="tanggalPemeriksaan" id="tanggalPemeriksaan" value="<?= esc($tglPeriksa, 'attr') ?>" required>
                </div>
            </div>

            <br>

            <!-- Target Penyelesaian & Nama Petugas -->
            <div class="footer-bar">
                <div class="footer-cell">
                    <span style="font-size:1.3rem; color:var(--accent);">&#128197;</span>
                    <div>
                        <label for="target">Target Penyelesaian</label>
                        <input type="date" name="target" id="target" value="<?= esc($targetVal, 'attr') ?>">
                    </div>
                </div>
                <div class="footer-cell">
                    <span style="font-size:1.3rem; color:var(--accent);">&#128100;</span>
                    <div>
                        <label>Petugas</label>
                        <div class="petugas-name"><?= esc($namaPetugasTampil) ?></div>
                    </div>
                </div>
            </div>

            <div class="submit-wrap">
                <button type="submit" class="btn-submit">
                    <?= $isEdit ? 'Update Balasan' : 'Submit Balasan' ?>
                </button>
            </div>
        </form>
    </div>

    <script>
        const isEditMode = <?= $isEdit ? 'true' : 'false' ?>;
        const canvas = document.getElementById("ttd");
        const ctx = canvas.getContext("2d");
        const formLapor = document.getElementById("formLapor");
        const ttdDataInput = document.getElementById("ttdData");
        let lagiGambar = false;
        let adaTtd = false;

        function sesuaikanResolusiCanvas() {
            const rect = canvas.getBoundingClientRect();
            if (rect.width > 0 && rect.height > 0) {
                canvas.width = Math.round(rect.width);
                canvas.height = Math.round(rect.height);
                ctx.lineWidth = 2;
                ctx.lineCap = "round";
                ctx.strokeStyle = "#0f172a";
                adaTtd = false;
            }
        }
        sesuaikanResolusiCanvas();
        window.addEventListener("resize", sesuaikanResolusiCanvas);

        function posisi(e) {
            const r = canvas.getBoundingClientRect();
            return {
                x: e.clientX - r.left,
                y: e.clientY - r.top
            };
        }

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
            if (!isEditMode && !adaTtd) {
                e.preventDefault();
                alert("Tanda tangan wajib diisi.");
                return;
            }
            ttdDataInput.value = adaTtd ? canvas.toDataURL("image/png") : "";
        });
    </script>
</body>
</html>