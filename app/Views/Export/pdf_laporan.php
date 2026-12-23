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

$opsiJabatan = [
    'dosen' => 'Dosen',
    'tenagaKependidikan' => 'Tenaga Kependidikan',
    'mahasiswa' => 'Mahasiswa',
];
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
    </style>
</head>

<body>

    <!-- ========== HEADER ========== -->
    <div class="header">
        <table>
            <tr>
                <td id="logo-data">
                    <?php $logoSrc = $toBase64('assets/Polban w name.webp'); ?>
                    <?php if ($logoSrc): ?>
                        <img src="<?= htmlspecialchars($logoSrc, ENT_QUOTES, 'UTF-8'); ?>" alt="Logo instansi" id="polban-logo">
                    <?php endif; ?>
                </td>
                <td>
                    <table>
                        <tr>
                            <td id="header-text-top">KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</td>
                        </tr>
                        <tr>
                            <td id="header-text-instansi">POLITEKNIK NEGERI BANDUNG</td>
                        </tr>
                        <tr>
                            <td>Jalan Gegerkalong Hilir, Desa Ciwaruga, Kecamatan Parongpong, Kabupaten Bandung Barat 40559, Kotak Pos 1234, Telepon: (022) 2013789, Faksimile: (022) 2013889, Laman: www.polban.ac.id, Pos elektronik: polban@polban.ac.id</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <hr id="header-bottom-line">
    </div>

    
    <!-- ========== BODY (USER / LAPORAN) ========== -->
    
    <!-- 0. NOMOR LAPORAN -->
    <div class="laporan-head">
        <table>
            <tr>
                <td>FORMULIR PENGADUAN/KELUHAN SARANA DAN PRASARANA</td>
            </tr>
            <tr>
                <td>Nomor : <?= $laporan['nomor_laporan']; ?></td>
            </tr>
        </table>
    </div>

    <!-- A. IDENTITAS PELAPOR -->
    <div class="identitas-pelapor">
        <table>
            <tr class="section-heading" colspan="1">
                <th>A. IDENTITAS PELAPOR</th>
            </tr>
            <tr class="data">
                <td>Nama Pelapor</td>
                <td>: <?= $laporan['nama_pelapor']; ?></td>
            </tr>
            <tr class="data">
                <td>NIP/NIDN</td>
                <td>: <?= $laporan['no_identitas']; ?></td>
            </tr>
            <tr class="data">
                <td>Jabatan</td>
                <td>:
                    <?php
                    $jabatan = trim((string) ($laporan['jabatan'] ?? ''));
                    $opsiUtama = ['dosen', 'tenagaKependidikan', 'mahasiswa'];

                    $isLainnya = ($jabatan !== '' && !in_array($jabatan, $opsiUtama, true));
                    ?>

                    <input type="checkbox" name="dosen" id="dosen" <?= $jabatan === 'dosen' ? 'checked' : ''; ?>>
                    <label for="dosen">Dosen</label><br>

                    <input type="checkbox" name="tenagaKependidikan" id="tenagaKependidikan" <?= $jabatan === 'tenagaKependidikan' ? 'checked' : ''; ?>>
                    <label for="tenagaKependidikan">Tenaga Kependidikan</label><br>

                    <input type="checkbox" name="mahasiswa" id="mahasiswa" <?= $jabatan === 'mahasiswa' ? 'checked' : ''; ?>>
                    <label for="mahasiswa">Mahasiswa</label><br>

                    <input type="checkbox" name="lainnya" id="lainnya" <?= $isLainnya ? 'checked' : ''; ?>>
                    <label for="lainnya">Lainnya</label>
                    <?php if ($isLainnya): ?>
                        <span>: <?= htmlspecialchars($jabatan, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php else: ?>
                        <span>.........................</span>
                    <?php endif; ?>
                </td>
            </tr>
            <tr class="data">
                <td>Unit Program Studi</td>
                <td>: <?= $laporan['unit_program']; ?></td>
            </tr>
            <tr class="data">
                <td>No. HP/Email</td>
                <td>: <?= $laporan['kontak']; ?></td>
            </tr>
            <tr class="data">
                <td>Tanggal Laporan</td>
                <td>: <?= $laporan['tanggal_laporan']; ?></td>
            </tr>
        </table>
    </div>

    <!-- B. INFORMASI LOKASI -->
     <div class="informasi-lokasi">
        <table>
            <tr class="section-heading">
                <th colspan="1">B. INFORMASI LOKASI</th>
            </tr>
            <tr class="data">
                <td>Gedung : <?= $laporan['gedung']; ?></td>
                <td>Lantai : <?= $laporan['lantai']; ?></td>
            </tr>
            <tr class="data" colspan="2">
                <td colspan="2">Ruangan/Laboratorium : <?= $laporan['ruangan']; ?></td>
            </tr>
        </table>
     </div>
</body>

</html>