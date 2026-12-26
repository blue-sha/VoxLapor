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

$buildTtdSrc = static function (array $row, string $subDir) use ($toBase64): ?string {
    $filename = trim((string) ($row['tanda_tangan'] ?? ''));
    if ($filename === '') {
        return null;
    }

    return $toBase64('uploads/tanda_tangan/' . trim($subDir, '/') . '/' . ltrim($filename, '/'));
};

$valOrDots = static function (mixed $value, string $fallback = '...'): string {
    $text = trim((string) ($value ?? ''));

    return $text !== '' ? esc($text) : $fallback;
};

$pengesahanMap = [
    'pelapor'     => [],
    'petugas'     => [],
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

$pelapor    = $pengesahanMap['pelapor'];
$petugas    = $pengesahanMap['petugas'];
$kepalaUnit = $pengesahanMap['kepala_unit'];

$laporan    = $laporan ?? [];
$tanggapan  = $tanggapan ?? [];

$fotoBuktiSrc = $toBase64($laporan['foto'] ?? null);
$logoSrc      = $toBase64('assets/Polban w name.webp');
$ttdPelapor   = $buildTtdSrc($pelapor, 'pelapor');
$ttdPetugas   = $buildTtdSrc($petugas, 'petugas');
$ttdKepala    = $buildTtdSrc($kepalaUnit, 'kepala_unit');

$opsiJabatan = [
    'dosen'              => 'Dosen',
    'tenagaKependidikan' => 'Tenaga Kependidikan',
    'mahasiswa'          => 'Mahasiswa',
];

$jabatan          = trim((string) ($laporan['jabatan'] ?? ''));
$jabatanOpsi      = ['dosen', 'tenagaKependidikan', 'mahasiswa'];
$jabatanIsLainnya = ($jabatan !== '' && ! in_array($jabatan, $jabatanOpsi, true));

$objek = $laporan['objek'] ?? '';
$objekOpsi = [
    'Ac',
    'Komputer',
    'Proyektor',
    'Jaringan Internet',
    'Meja / Kursi',
    'Listrik',
    'Lampu Penerangan',
    'Pintu/Jendela',
    'Lantai/Keramik',
    'Toilet',
    'Kebersihan Ruangan',
];
$objekIsLainnya = ($objek !== '' && ! in_array($objek, $objekOpsi, true));

$dampak = $laporan['dampak'] ?? '';
$dampakOpsi = [
    'Mengganggu Kegiatan Perkuliahan',
    'Mengganggu Kegiatan Praktikum',
    'Mengganggu Pelayanan Administrasi',
    'Mengganggu Kenyamanan Pengguna Ruangan',
    'Berpotensi Menimbulkan Kecelakaan/Cedera',
    'Berpotensi Merusak Peralatan Lainnya',
];
$dampakIsLainnya = ($dampak !== '' && ! in_array($dampak, $dampakOpsi, true));

$prioritas        = $laporan['prioritas'] ?? '';
$statusPenanganan = $tanggapan['status_penanganan'] ?? '';

$fotoExists = ! empty($laporan['foto']);
$jumlahFoto = $fotoExists ? 1 : 0;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Formulir Laporan <?= $valOrDots($laporan['nomor_laporan'] ?? null, '-') ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap');

        @page {
            size: A4 portrait;
            margin: 6mm 6mm 12mm 6mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Inter, sans-serif;
            line-height: 1.15;
        }

        .polban-logo {
            width: 6.5rem;
        }

        .logo-data {
            vertical-align: top;
        }

        .page-break {
            page-break-before: always;
        }

        .header-bottom-line {
            height: 1px;
            background-color: black;
            margin-top: 4px;
            border: 0;
        }

        .header-text-top {
            font-size: 1.4rem;
            font-family: 'Times New Roman', Times, serif;
        }

        .header-text {
            text-align: center;
        }

        .header-text-instansi {
            font-size: large;
            font-weight: 700;
        }

        .header-text-info {
            font-size: 0.9rem;
        }

        #document-title,
        #title {
            text-align: center;
        }

        table {
            width: 100%;
        }

        table tr td {
            font-size: 0.9rem;
        }

        table tr th {
            text-align: left;
        }

        .page-content table {
            width: 85%;
            margin: 0 auto;
            border-collapse: collapse;
            border-spacing: 0 2px;
        }

        .page-content th {
            padding-top: 4px;
            padding-bottom: 4px;
        }

        table,
        th,
        td {
            border: 1px solid black;
            border-collapse: collapse;
        }

        .page-content>table:has(th) {
            margin-top: 14px;
        }

        #jabatan {
            vertical-align: top;
        }

        .page-content input[type="checkbox"] {
            margin: 0 6px 6px 0;
            width: 12px;
            height: 12px;
        }

        .identitas-pelapor,
        .informasi-lokasi,
        .jenis-keluhan,
        .uraian-keluhan,
        .tindak-lanjut-petugas,
        .pengesahan {
            margin-top: 14px;
        }

        .dampak-yang-ditimbulkan {
            margin-top: 0;
        }

        #pengesahan-table {
            border-collapse: collapse;
            table-layout: fixed;
            text-align: center;
            width: 85%;
        }

        #pengesahan-table th {
            background-color: lightgray;
            text-align: center;
            font-size: 0.9rem;
            padding: 0;
            vertical-align: top;
        }

        .ttd-cell img {
            max-width: 10rem;
            max-height: 3rem;
        }
    </style>
</head>

<body>
    <!-- ==================== LEMBAR 1 ==================== -->
    <div class="sheet">
        <!-- ========== HEADER ========== -->
        <div class="header">
            <table>
                <tr>
                    <td class="logo-data">
                        <?php if ($logoSrc): ?>
                            <img src="<?= htmlspecialchars($logoSrc, ENT_QUOTES, 'UTF-8'); ?>" alt="Logo instansi" class="polban-logo">
                        <?php endif; ?>
                    </td>
                    <td>
                        <table class="header-text">
                            <tr>
                                <td class="header-text-top">KEMENTERIAN PENDIDIKAN TINGGI, SAINS,<br> DAN TEKNOLOGI</td>
                            </tr>
                            <tr>
                                <td class="header-text-instansi">POLITEKNIK NEGERI BANDUNG</td>
                            </tr>
                            <tr>
                                <td class="header-text-info">
                                    Jalan Gegerkalong Hilir, Desa Ciwaruga, Kecamatan Parongpong,<br>
                                    Kabupaten Bandung Barat 40559, Kotak Pos 1234, Telepon: (022) 2013789,<br>
                                    Faksimile: (022) 2013889, Laman: www.polban.ac.id, Pos elektronik: polban@polban.ac.id
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
            <hr class="header-bottom-line">
        </div>

        <!-- ========== BODY (USER / LAPORAN) ========== -->
        <div class="page-content">
            <!-- 0. NOMOR LAPORAN -->
            <div class="laporan-head">
                <table id="document-title">
                    <tr>
                        <th id="title">FORMULIR PENGADUAN/KELUHAN SARANA DAN PRASARANA</th>
                    </tr>
                    <tr>
                        <td>Nomor : <?= $valOrDots($laporan['nomor_laporan'] ?? null); ?></td>
                    </tr>
                </table>
            </div>

            <!-- A. IDENTITAS PELAPOR -->
            <div class="identitas-pelapor">
                <table class="tabel-identitas">
                    <tr class="section-heading">
                        <th colspan="2">A. IDENTITAS PELAPOR</th>
                        <th></th>
                    </tr>
                    <tr class="data">
                        <td style="width: 30%;">Nama Pelapor</td>
                        <td style="width: 70%;">: <?= $valOrDots($laporan['nama_pelapor'] ?? null); ?></td>
                    </tr>
                    <tr class="data">
                        <td>NIP/NIDN</td>
                        <td>: <?= $valOrDots($laporan['no_identitas'] ?? null); ?></td>
                    </tr>
                    <tr class="data">
                        <td id="jabatan">Jabatan</td>
                        <td>:
                            <input type="checkbox" name="dosen" id="dosen" <?= $jabatan === 'dosen' ? 'checked' : 'disabled'; ?>>
                            <label for="dosen">Dosen</label><br>

                            &nbsp;&nbsp;<input type="checkbox" name="tenagaKependidikan" id="tenagaKependidikan" <?= $jabatan === 'tenagaKependidikan' ? 'checked' : 'disabled'; ?>>
                            <label for="tenagaKependidikan">Tenaga Kependidikan</label><br>

                            &nbsp;&nbsp;<input type="checkbox" name="mahasiswa" id="mahasiswa" <?= $jabatan === 'mahasiswa' ? 'checked' : 'disabled'; ?>>
                            <label for="mahasiswa">Mahasiswa</label><br>

                            &nbsp;&nbsp;<input type="checkbox" name="lainnya" id="lainnya" <?= $jabatanIsLainnya ? 'checked' : 'disabled'; ?>>
                            <label for="lainnya">Lainnya</label>
                            <?php if ($jabatanIsLainnya): ?>
                                <span>: <?= esc($jabatan); ?></span>
                            <?php else: ?>
                                <span>.........................</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr class="data">
                        <td>Unit Program Studi</td>
                        <td>: <?= $valOrDots($laporan['unit_program'] ?? null); ?></td>
                    </tr>
                    <tr class="data">
                        <td>No. HP/Email</td>
                        <td>: <?= $valOrDots($laporan['kontak'] ?? null); ?></td>
                    </tr>
                    <tr class="data">
                        <td>Tanggal Laporan</td>
                        <td>: <?= $valOrDots($laporan['tanggal_laporan'] ?? null); ?></td>
                    </tr>
                </table>
            </div>

            <!-- B. INFORMASI LOKASI -->
            <div class="informasi-lokasi">
                <table>
                    <tr class="section-heading">
                        <th colspan="2">B. INFORMASI LOKASI</th>
                        <th>&nbsp;&nbsp;&nbsp;</th>
                    </tr>
                    <tr class="data">
                        <td>Gedung : <?= $valOrDots($laporan['gedung'] ?? null); ?></td>
                        <td>Lantai : <?= $valOrDots($laporan['lantai'] ?? null); ?></td>
                    </tr>
                    <tr class="data">
                        <td colspan="2">Ruangan/Laboratorium : <?= $valOrDots($laporan['ruangan'] ?? null); ?></td>
                    </tr>
                </table>
            </div>

            <!-- C. JENIS KELUHAN -->
            <div class="jenis-keluhan">
                <table>
                    <tr class="section-heading">
                        <th colspan="2">C. JENIS KELUHAN</th>
                        <th>&nbsp;&nbsp;&nbsp;</th>
                    </tr>
                    <tr>
                        <td colspan="2">Objek/Fasilitas yang Dikeluhkan:</td>
                    </tr>
                    <tr class="data">
                        <td>
                            <input type="checkbox" name="Ac" id="Ac" <?= $objek === 'Ac' ? 'checked' : 'disabled'; ?>>
                            <label for="Ac">AC</label><br>
                            <input type="checkbox" name="Komputer" id="Komputer" <?= $objek === 'Komputer' ? 'checked' : 'disabled'; ?>>
                            <label for="Komputer">Komputer</label><br>
                            <input type="checkbox" name="Proyektor" id="Proyektor" <?= $objek === 'Proyektor' ? 'checked' : 'disabled'; ?>>
                            <label for="Proyektor">Proyektor</label><br>
                            <input type="checkbox" name="Jaringan Internet" id="Jaringan Internet" <?= $objek === 'Jaringan Internet' ? 'checked' : 'disabled'; ?>>
                            <label for="Jaringan Internet">Jaringan Internet</label><br>
                            <input type="checkbox" name="Meja / Kursi" id="Meja / Kursi" <?= $objek === 'Meja / Kursi' ? 'checked' : 'disabled'; ?>>
                            <label for="Meja / Kursi">Meja / Kursi</label><br>
                            <input type="checkbox" name="Listrik" id="Listrik" <?= $objek === 'Listrik' ? 'checked' : 'disabled'; ?>>
                            <label for="Listrik">Listrik</label><br>
                            <input type="checkbox" name="objekLainnya" id="objekLainnya" <?= $objekIsLainnya ? 'checked' : 'disabled'; ?>>
                            <label for="objekLainnya">Lainnya, sebutkan: </label>
                            <?php if ($objekIsLainnya): ?>
                                <span>: <?= esc($objek); ?></span>
                            <?php else: ?>
                                <span>.........................</span>
                            <?php endif; ?>
                        </td>
                        <td style="vertical-align: top;">
                            <input type="checkbox" name="Lampu Penerangan" id="Lampu Penerangan" <?= $objek === 'Lampu Penerangan' ? 'checked' : 'disabled'; ?>>
                            <label for="Lampu Penerangan">Lampu Penerangan</label><br>
                            <input type="checkbox" name="Pintu/Jendela" id="Pintu/Jendela" <?= $objek === 'Pintu/Jendela' ? 'checked' : 'disabled'; ?>>
                            <label for="Pintu/Jendela">Pintu/Jendela</label><br>
                            <input type="checkbox" name="Lantai/Keramik" id="Lantai/Keramik" <?= $objek === 'Lantai/Keramik' ? 'checked' : 'disabled'; ?>>
                            <label for="Lantai/Keramik">Lantai/Keramik</label><br>
                            <input type="checkbox" name="Toilet" id="Toilet" <?= $objek === 'Toilet' ? 'checked' : 'disabled'; ?>>
                            <label for="Toilet">Toilet</label><br>
                            <input type="checkbox" name="Kebersihan Ruangan" id="Kebersihan Ruangan" <?= $objek === 'Kebersihan Ruangan' ? 'checked' : 'disabled'; ?>>
                            <label for="Kebersihan Ruangan">Kebersihan Ruangan</label><br>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- D. URAIAN KELUHAN -->
            <div class="uraian-keluhan">
                <table>
                    <tr>
                        <th>D. URAIAN KELUHAN</th>
                    </tr>
                    <tr>
                        <td>Jelaskan kondisi atau permasalahan yang ditemukan:</td>
                    </tr>
                    <tr class="data">
                        <td><?= $valOrDots($laporan['keluhan'] ?? null); ?></td>
                    </tr>
                    <tr class="data">
                        <td>Tanggal mulai ditemukan: <?= $valOrDots($laporan['tanggal_ditemukan'] ?? null); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- ==================== LEMBAR 2 ==================== -->
    <div class="sheet page-break">
        <!-- ========== HEADER ========== -->
        <div class="header">
            <table>
                <tr>
                    <td class="logo-data">
                        <?php if ($logoSrc): ?>
                            <img src="<?= htmlspecialchars($logoSrc, ENT_QUOTES, 'UTF-8'); ?>" alt="Logo instansi" class="polban-logo">
                        <?php endif; ?>
                    </td>
                    <td>
                        <table class="header-text">
                            <tr>
                                <td class="header-text-top">KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</td>
                            </tr>
                            <tr>
                                <td class="header-text-instansi">POLITEKNIK NEGERI BANDUNG</td>
                            </tr>
                            <tr>
                                <td class="header-text-info">
                                    Jalan Gegerkalong Hilir, Desa Ciwaruga, Kecamatan Parongpong,<br>
                                    Kabupaten Bandung Barat 40559, Kotak Pos 1234, Telepon: (022) 2013789,<br>
                                    Faksimile: (022) 2013889, Laman: www.polban.ac.id, Pos elektronik: polban@polban.ac.id
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
            <hr class="header-bottom-line">
        </div>

        <div class="page-content">
            <!-- E. DAMPAK YANG DITIMBULKAN -->
            <div class="dampak-yang-ditimbulkan">
                <table>
                    <tr>
                        <th colspan="2">E. DAMPAK YANG DITIMBULKAN</th>
                    </tr>
                    <tr class="data">
                        <td style="width: 100%;">
                            <table style="width: 100%; padding: 0;">
                                <tr style="width: 100%;">
                                    <td style="width: 45%; vertical-align: top;">
                                        <input type="checkbox" name="Mengganggu Kegiatan Perkuliahan" id="Mengganggu Kegiatan Perkuliahan" <?= $dampak === 'Mengganggu Kegiatan Perkuliahan' ? 'checked' : 'disabled'; ?>>
                                        <label for="Mengganggu Kegiatan Perkuliahan">Mengganggu Kegiatan Perkuliahan</label><br>
                                        <input type="checkbox" name="Mengganggu Kegiatan Praktikum" id="Mengganggu Kegiatan Praktikum" <?= $dampak === 'Mengganggu Kegiatan Praktikum' ? 'checked' : 'disabled'; ?>>
                                        <label for="Mengganggu Kegiatan Praktikum">Mengganggu Kegiatan Praktikum</label><br>
                                        <input type="checkbox" name="Mengganggu Pelayanan Administrasi" id="Mengganggu Pelayanan Administrasi" <?= $dampak === 'Mengganggu Pelayanan Administrasi' ? 'checked' : 'disabled'; ?>>
                                        <label for="Mengganggu Pelayanan Administrasi">Mengganggu Pelayanan Administrasi</label><br>
                                    </td>
                                    <td style="vertical-align: top;">
                                        <input type="checkbox" name="Mengganggu Kenyamanan Pengguna Ruangan" id="Mengganggu Kenyamanan Pengguna Ruangan" <?= $dampak === 'Mengganggu Kenyamanan Pengguna Ruangan' ? 'checked' : 'disabled'; ?>>
                                        <label for="Mengganggu Kenyamanan Pengguna Ruangan">Mengganggu Kenyamanan Pengguna Ruangan</label><br>
                                        <input type="checkbox" name="Berpotensi Menimbulkan Kecelakaan/Cedera" id="Berpotensi Menimbulkan Kecelakaan/Cedera" <?= $dampak === 'Berpotensi Menimbulkan Kecelakaan/Cedera' ? 'checked' : 'disabled'; ?>>
                                        <label for="Berpotensi Menimbulkan Kecelakaan/Cedera">Berpotensi Menimbulkan Kecelakaan/Cedera</label><br>
                                        <input type="checkbox" name="Berpotensi Merusak Peralatan Lainnya" id="Berpotensi Merusak Peralatan Lainnya" <?= $dampak === 'Berpotensi Merusak Peralatan Lainnya' ? 'checked' : 'disabled'; ?>>
                                        <label for="Berpotensi Merusak Peralatan Lainnya">Berpotensi Merusak Peralatan Lainnya</label><br>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <input type="checkbox" name="dampakLainnya" id="dampakLainnya" <?= $dampakIsLainnya ? 'checked' : 'disabled'; ?>>
                                        <label for="dampakLainnya">Lainnya: </label>
                                        <?php if ($dampakIsLainnya): ?>
                                            <span>: <?= esc($dampak); ?></span>
                                        <?php else: ?>
                                            <span>.........................</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
                <table style="padding: 12px 0px">
                    <tr>
                        <td>Tingkat Prioritas:</td>
                        <td>
                            <input type="checkbox" name="rendah" id="rendah" <?= $prioritas === 'rendah' ? 'checked' : 'disabled'; ?>>
                            <label for="rendah">Rendah</label>
                        </td>
                        <td>
                            <input type="checkbox" name="sedang" id="sedang" <?= $prioritas === 'sedang' ? 'checked' : 'disabled'; ?>>
                            <label for="sedang">Sedang</label>
                        </td>
                        <td>
                            <input type="checkbox" name="tinggi" id="tinggi" <?= $prioritas === 'tinggi' ? 'checked' : 'disabled'; ?>>
                            <label for="tinggi">Tinggi</label>
                        </td>
                        <td>
                            <input type="checkbox" name="sangat mendesak" id="sangat mendesak" <?= $prioritas === 'sangat mendesak' ? 'checked' : 'disabled'; ?>>
                            <label for="sangat mendesak">Sangat Mendesak</label>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- F. DOKUMENTASI -->
            <table>
                <tr>
                    <th>F. DOKUMENTASI</th>
                </tr>
                <tr>
                    <td>Lampiran foto: </td>
                    <td>
                        <input type="checkbox" name="ada" id="ada" <?= $fotoExists ? 'checked' : 'disabled'; ?>>
                        <label for="ada">Ada</label>
                    </td>
                    <td>
                        <input type="checkbox" name="tidakAda" id="tidakAda" <?= ! $fotoExists ? 'checked' : 'disabled'; ?>>
                        <label for="tidakAda">Tidak Ada</label>
                    </td>
                </tr>
                <tr>
                    <td>Jumlah foto: <?= $jumlahFoto; ?> lembar/file</td>
                </tr>
            </table>

            <!-- ========== BODY (PETUGAS / TANGGAPAN) ========== -->
            <!-- G. TINDAK LANJUT PETUGAS -->
            <div class="tindak-lanjut-petugas">
                <table>
                    <tr>
                        <th>G. TINDAK LANJUT PETUGAS</th>
                    </tr>
                    <tr>
                        <td>Tanggal Pemeriksaan : <?= $valOrDots($tanggapan['tanggal_pemeriksaan'] ?? null); ?></td>
                    </tr>
                    <tr>
                        <td>
                            Hasil Pemeriksaan:<br>
                        </td>
                    </tr>
                    <tr>
                        <td><?= $valOrDots($tanggapan['hasil_pemeriksaan'] ?? null); ?></td>
                    </tr>
                    <tr>
                        <td>
                            Tindakan Yang Dilakukan:<br>
                        </td>
                    </tr>
                    <tr>
                        <td><?= $valOrDots($tanggapan['tindakan_dilakukan'] ?? null); ?></td>
                    </tr>
                    <tr>
                        <td>
                            Status Penanganan:<br>
                            <table style="width: 100%;">
                                <tr>
                                    <td style="width: 50%;">
                                        <input type="checkbox" name="selesai" id="selesai" <?= $statusPenanganan === 'selesai' ? 'checked' : 'disabled'; ?>>
                                        <label for="selesai">Selesai</label><br>
                                        <input type="checkbox" name="dalam proses" id="dalam proses" <?= $statusPenanganan === 'dalam proses' ? 'checked' : 'disabled'; ?>>
                                        <label for="dalam proses">Dalam Proses</label>
                                    </td>
                                    <td>
                                        <input type="checkbox" name="menunggu pengadaan/penggantian" id="menunggu pengadaan/penggantian" <?= $statusPenanganan === 'menunggu pengadaan/penggantian' ? 'checked' : 'disabled'; ?>>
                                        <label for="menunggu pengadaan/penggantian">Menunggu Pengadaan/Penggantian</label><br>
                                        <input type="checkbox" name="diteruskan ke unit terkait" id="diteruskan ke unit terkait" <?= $statusPenanganan === 'diteruskan ke unit terkait' ? 'checked' : 'disabled'; ?>>
                                        <label for="diteruskan ke unit terkait">Diteruskan ke Unit Terkait</label>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">Target Penyelesaian: <?= $valOrDots($tanggapan['target_penyelesaian'] ?? null); ?></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- H. PENGESAHAN -->
            <div class="pengesahan">
                <table border="1" id="pengesahan-table">
                    <tr>
                        <th style="width: 25%;"></th>
                        <th style="width: 30%;">Nama</th>
                        <th style="width: 20%;">Tanggal</th>
                        <th>Tanda Tangan</th>
                    </tr>
                    <!-- 1. Pelapor -->
                    <tr>
                        <td style="text-align: left; padding: 4px;">Pelapor / Pengguna Ruangan</td>
                        <td><?= $valOrDots($pelapor['nama'] ?? null); ?></td>
                        <td style="text-align: center;"><?= $valOrDots($pelapor['tanggal'] ?? null); ?></td>
                        <td class="ttd-cell">
                            <?php if ($ttdPelapor): ?>
                                <img src="<?= htmlspecialchars($ttdPelapor, ENT_QUOTES, 'UTF-8'); ?>" alt="TTD Pelapor">
                            <?php endif; ?>
                        </td>
                    </tr>

                    <!-- 2. Petugas -->
                    <tr>
                        <td style="text-align: left; padding: 4px;">Petugas Penerima Laporan</td>
                        <td><?= $valOrDots($petugas['nama'] ?? null); ?></td>
                        <td style="text-align: center;"><?= $valOrDots($petugas['tanggal'] ?? null); ?></td>
                        <td class="ttd-cell">
                            <?php if ($ttdPetugas): ?>
                                <img src="<?= htmlspecialchars($ttdPetugas, ENT_QUOTES, 'UTF-8'); ?>" alt="TTD Petugas">
                            <?php endif; ?>
                        </td>
                    </tr>

                    <!-- 3. Kepala Unit -->
                    <tr>
                        <td style="text-align: left; padding: 4px;">Ketua Laboratorium / Kepala Unit</td>
                        <td>
                            <?= $valOrDots($kepalaUnit['nama'] ?? null); ?>
                            <?php if (! empty($kepalaUnit['unit_jabatan'])): ?>
                                <span class="unit-sub"><?= esc($kepalaUnit['unit_jabatan']); ?></span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: center;"><?= $valOrDots($kepalaUnit['tanggal'] ?? null); ?></td>
                        <td class="ttd-cell">
                            <?php if ($ttdKepala): ?>
                                <img src="<?= htmlspecialchars($ttdKepala, ENT_QUOTES, 'UTF-8'); ?>" alt="TTD Kepala Unit">
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</body>

</html>