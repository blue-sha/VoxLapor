<?php
$toBase64 = static function (?string $relativePath): ?string {
    if (empty($relativePath)) {
        return null;
    }

    $candidates = [
        WRITEPATH . ltrim($relativePath, '/'),
        FCPATH . ltrim($relativePath, '/'),
    ];

    foreach ($candidates as $fullPath) {
        if (is_file($fullPath) && is_readable($fullPath)) {
            $ext  = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
            $mime = match ($ext) {
                'jpg', 'jpeg' => 'image/jpeg',
                'webp'        => 'image/webp',
                default       => 'image/png',
            };

            return 'data:' . $mime . ';base64,' . base64_encode((string) file_get_contents($fullPath));
        }
    }

    return null;
};

$pengesahanMap = [
    'pelapor' => [],
    'petugas' => [],
    'kepala_unit' => [],
];

foreach (($pengesahan ?? []) as $key => $row) {
    if (! is_array($row)) {
        continue;
    }
    $role = $row['pihak_role'] ?? (is_string($key) ? $key : null);
    if (isset($pengesahanMap[$role])) {
        $pengesahanMap[$role] = $row;
    }
}

$pelapor = $pengesahanMap['pelapor'];
$petugas = $pengesahanMap['petugas'];
$kepalaUnit = $pengesahanMap['kepala_unit'];

$tanggapanUt = $tanggapan ?? ($tanggapan[0] ?? []);

$fotoBuktiSrc = $toBase64($laporan['foto'] ?? null);
$ttdPelapor   = $toBase64($pelapor['tanda_tangan'] ?? null);
$ttdPetugas   = $toBase64($petugas['tanda_tangan'] ?? null);
$ttdKepala    = $toBase64($kepalaUnit['tanda_tangan'] ?? null);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Formulir Laporan <?= esc($laporan['nomor_laporan'] ?? '-') ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 12mm 14mm 12mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 9.5pt;
            color: #111827;
            margin: 0;
            padding: 0;
            line-height: 1.35;
        }

        .page-break {
            page-break-before: always;
        }

        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2.5px solid #111827;
            margin-bottom: 10px;
            padding-bottom: 6px;
        }

        .kop-table td {
            vertical-align: middle;
            padding: 4px 6px;
        }

        .kop-title {
            font-size: 13pt;
            font-weight: 700;
            text-transform: uppercase;
            margin: 0;
        }

        .kop-subtitle {
            font-size: 8.5pt;
            color: #374151;
            margin: 2px 0 0 0;
        }

        .section-title {
            background-color: #e5e7eb;
            border: 1px solid #111827;
            border-bottom: none;
            font-weight: 700;
            font-size: 9pt;
            padding: 5px 8px;
            text-transform: uppercase;
            page-break-after: avoid;
        }

        .form-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .form-table th,
        .form-table td {
            border: 1px solid #111827;
            padding: 5px 7px;
            vertical-align: top;
            text-align: left;
        }

        .form-table tr {
            page-break-inside: avoid;
        }

        .label-cell {
            width: 26%;
            background-color: #f9fafb;
            font-weight: 600;
            color: #1f2937;
        }

        .value-box {
            min-height: 54px;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        .foto-box {
            text-align: center;
            padding: 8px;
            min-height: 150px;
        }

        .foto-box img {
            max-width: 100%;
            max-height: 220px;
            object-fit: contain;
        }

        .muted {
            color: #6b7280;
            font-style: italic;
            font-size: 8.5pt;
        }

        .badge-status {
            display: inline-block;
            padding: 2px 7px;
            border: 1px solid #111827;
            font-size: 8pt;
            font-weight: 700;
            text-transform: uppercase;
            background-color: #f3f4f6;
        }

        .sign-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        .sign-table th,
        .sign-table td {
            border: 1px solid #111827;
            padding: 6px 7px;
            vertical-align: middle;
        }

        .sign-table th {
            background-color: #f3f4f6;
            font-size: 8.5pt;
            text-align: center;
        }

        .sign-table tr {
            page-break-inside: avoid;
        }

        .ttd-cell {
            width: 24%;
            height: 68px;
            text-align: center;
        }

        .ttd-cell img {
            max-height: 56px;
            max-width: 120px;
            object-fit: contain;
        }

        .unit-sub {
            display: block;
            font-size: 8pt;
            color: #4b5563;
            margin-top: 2px;
        }

        .footer-note {
            margin-top: 8px;
            font-size: 7.8pt;
            color: #4b5563;
            text-align: right;
        }
    </style>
</head>

<body>

    <!-- ==================== LEMBAR 1: IDENTITAS & KELUHAN ==================== -->
    <div class="sheet">
        <table class="kop-table">
            <tr>
                <td style="width: 14%; text-align: center;">
                    <?php $logoSrc = $toBase64('assets/Polban w name.webp'); ?>
                    <?php if ($logoSrc): ?>
                        <img src="<?= $logoSrc ?>" alt="Logo" style="max-height: 52px;">
                    <?php endif; ?>
                </td>
                <td>
                    <p class="kop-title">Formulir Pengaduan Sarana &amp; Prasarana</p>
                    <p class="kop-subtitle">Dokumen Resmi Arsip Laporan Berstatus Selesai — Lembar 1 dari 2</p>
                </td>
                <td style="width: 24%; text-align: right; font-size: 8.5pt;">
                    <strong>No. Laporan:</strong><br>
                    <?= esc($laporan['nomor_laporan'] ?? '-') ?><br>
                    <span class="badge-status"><?= esc($laporan['status'] ?? '-') ?></span>
                </td>
            </tr>
        </table>

        <div class="section-title">A. Identitas Laporan &amp; Pelapor</div>
        <table class="form-table">
            <tr>
                <td class="label-cell">Tanggal Dibuat</td>
                <td style="width: 24%;"><?= esc($laporan['tanggal_laporan'] ?? ($laporan['created_at'] ?? '-')) ?></td>
                <td class="label-cell" style="width: 22%;">Pelapor</td>
                <td><?= esc($laporan['pelapor_nama'] ?? ($pelapor['nama'] ?? '-')) ?></td>
            </tr>
            <tr>
                <td class="label-cell">Lokasi / Unit</td>
                <td><?= esc($laporan['lokasi'] ?? '-') ?></td>
                <td class="label-cell">Petugas Penangan</td>
                <td><?= esc($laporan['petugas_nama'] ?? ($petugas['nama'] ?? '-')) ?></td>
            </tr>
        </table>

        <div class="section-title">B. Uraian Keluhan</div>
        <table class="form-table">
            <tr>
                <td class="value-box"><?= nl2br(esc($laporan['deskripsi'] ?? ($laporan['keluhan'] ?? '-'))) ?></td>
            </tr>
        </table>

        <?php if (! empty($laporan['alasan_ditolak'])): ?>
            <div class="section-title">C. Catatan Penolakan Sebelumnya</div>
            <table class="form-table">
                <tr>
                    <td class="value-box"><?= nl2br(esc($laporan['alasan_ditolak'])) ?></td>
                </tr>
            </table>
        <?php endif; ?>

        <div class="section-title"><?= empty($laporan['alasan_ditolak']) ? 'C' : 'D' ?>. Lampiran / Foto Bukti</div>
        <table class="form-table">
            <tr>
                <td class="foto-box">
                    <?php if ($fotoBuktiSrc): ?>
                        <img src="<?= $fotoBuktiSrc ?>" alt="Foto Bukti">
                    <?php else: ?>
                        <span class="muted">Tidak ada lampiran foto bukti.</span>
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <div class="footer-note">Dicetak oleh Admin pada <?= date('Y-m-d H:i') ?> WIB</div>
    </div>

    <!-- ==================== LEMBAR 2: TINDAK LANJUT & PENGESAHAN ==================== -->
    <div class="sheet page-break">
        <table class="kop-table">
            <tr>
                <td>
                    <p class="kop-title">Tindak Lanjut &amp; Pengesahan Laporan</p>
                    <p class="kop-subtitle">No. Laporan: <strong><?= esc($laporan['nomor_laporan'] ?? '-') ?></strong> — Lembar 2 dari 2</p>
                </td>
                <td style="width: 26%; text-align: right; font-size: 8.5pt;">
                    <span class="badge-status"><?= esc($laporan['status'] ?? '-') ?></span>
                </td>
            </tr>
        </table>

        <div class="section-title">E. Hasil Pemeriksaan &amp; Tindak Lanjut Petugas</div>
        <table class="form-table">
            <tr>
                <td class="label-cell">Tanggal Pemeriksaan</td>
                <td style="width: 24%;"><?= esc($tanggapanUt['tanggal_pemeriksaan'] ?? '-') ?></td>
                <td class="label-cell" style="width: 22%;">Target Penyelesaian</td>
                <td><?= esc($tanggapanUt['target_penyelesaian'] ?? '-') ?></td>
            </tr>
            <tr>
                <td class="label-cell">Status Penanganan</td>
                <td colspan="3"><?= esc($tanggapanUt['status_penanganan'] ?? '-') ?></td>
            </tr>
            <tr>
                <td class="label-cell">Hasil Pemeriksaan</td>
                <td colspan="3"><?= nl2br(esc($tanggapanUt['hasil_pemeriksaan'] ?? '-')) ?></td>
            </tr>
            <tr>
                <td class="label-cell">Tindakan Dilakukan</td>
                <td colspan="3"><?= nl2br(esc($tanggapanUt['tindakan_dilakukan'] ?? '-')) ?></td>
            </tr>
            <?php if (! empty($tanggapanUt['catatan_update'])): ?>
                <tr>
                    <td class="label-cell">Catatan Revisi/Update</td>
                    <td colspan="3"><?= nl2br(esc($tanggapanUt['catatan_update'])) ?></td>
                </tr>
            <?php endif; ?>
        </table>

        <div class="section-title">F. Pengesahan</div>
        <table class="sign-table">
            <thead>
                <tr>
                    <th style="width: 26%;">Pihak</th>
                    <th style="width: 32%;">Nama &amp; Unit/Jabatan</th>
                    <th style="width: 18%;">Tanggal</th>
                    <th class="ttd-cell">Tanda Tangan</th>
                </tr>
            </thead>
            <tbody>
                <!-- 1. Pelapor -->
                <tr>
                    <td><strong>Pelapor / Pengguna Ruangan</strong></td>
                    <td><?= esc($pelapor['nama'] ?? '-') ?></td>
                    <td style="text-align: center;"><?= esc($pelapor['tanggal'] ?? '-') ?></td>
                    <td class="ttd-cell">
                        <?php if ($ttdPelapor): ?>
                            <img src="<?= $ttdPelapor ?>" alt="TTD Pelapor">
                        <?php else: ?>
                            <span class="muted">Manual / Kosong</span>
                        <?php endif; ?>
                    </td>
                </tr>

                <!-- 2. Petugas -->
                <tr>
                    <td><strong>Petugas Penerima Laporan</strong></td>
                    <td><?= esc($petugas['nama'] ?? '-') ?></td>
                    <td style="text-align: center;"><?= esc($petugas['tanggal'] ?? '-') ?></td>
                    <td class="ttd-cell">
                        <?php if ($ttdPetugas): ?>
                            <img src="<?= $ttdPetugas ?>" alt="TTD Petugas">
                        <?php else: ?>
                            <span class="muted">Manual / Kosong</span>
                        <?php endif; ?>
                    </td>
                </tr>

                <!-- 3. Kepala Unit -->
                <tr>
                    <td><strong>Ketua Laboratorium / Kepala Unit</strong></td>
                    <td>
                        <?= esc($kepalaUnit['nama'] ?? '-') ?>
                        <?php if (! empty($kepalaUnit['unit_jabatan'])): ?>
                            <span class="unit-sub"><?= esc($kepalaUnit['unit_jabatan']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align: center;"><?= esc($kepalaUnit['tanggal'] ?? '-') ?></td>
                    <td class="ttd-cell">
                        <?php if ($ttdKepala): ?>
                            <img src="<?= $ttdKepala ?>" alt="TTD Kepala Unit">
                        <?php else: ?>
                            <span class="muted">Manual / Kosong</span>
                        <?php endif; ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="footer-note">Arsip digital yang sah sesuai catatan sistem.</div>
    </div>

</body>

</html>