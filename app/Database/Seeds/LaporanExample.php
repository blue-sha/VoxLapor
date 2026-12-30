<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LaporanExample extends Seeder
{
    public function run()
    {
        $db  = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $petugas = $db->table('users')
            ->where('email', 'petugas.demo@kampus.ac.id')
            ->get()
            ->getRow();

        $petugasId = $petugas ? (int) $petugas->id : 2;
        $petugasNama = $petugas->full_name ?? 'Petugas Demo';

        $pelaporUser = $db->table('users')
            ->orderBy('id', 'ASC')
            ->get()
            ->getRow();
        $pelaporUserId = $pelaporUser ? (int) $pelaporUser->id : 1;

        $kepalaUnitUser = $db->table('users')
            ->select('users.id')
            ->join('auth_groups_users', 'auth_groups_users.user_id = users.id', 'inner')
            ->join('auth_groups', 'auth_groups.id = auth_groups_users.group_id', 'inner')
            ->where('auth_groups.name', 'kepalaunit')
            ->get()
            ->getRow();
        $kepalaUnitId = $kepalaUnitUser ? (int) $kepalaUnitUser->id : 3;

        $normalizeJabatan = static function (?string $jabatan): string {
            $clean = trim((string) $jabatan);
            return match (strtolower($clean)) {
                'dosen'                                  => 'Dosen',
                'mahasiswa'                              => 'Mahasiswa',
                'tenaga kependidikan', 'tenagakependidikan' => 'Tenaga Kependidikan',
                default                                  => $clean !== '' ? $clean : 'Lainnya',
            };
        };

        $lokasiRows = $db->table('lokasi_sarpras')
            ->select('nama_lokasi, jumlah_lantai')
            ->get()
            ->getResultArray();

        $lokasiMap = [];
        foreach ($lokasiRows as $row) {
            $nama = trim((string) ($row['nama_lokasi'] ?? ''));
            if ($nama === '') {
                continue;
            }
            preg_match('/\d+/', (string) ($row['jumlah_lantai'] ?? ''), $m);
            $lokasiMap[mb_strtolower($nama)] = [
                'nama'       => $nama,
                'max_lantai' => isset($m[0]) ? max(1, (int) $m[0]) : 1,
            ];
        }

        $fallbackNama = $lokasiMap['gedung p2t']['nama']
            ?? $lokasiMap['direktorat']['nama']
            ?? (reset($lokasiMap)['nama'] ?? 'Gedung P2T');

        $resolveLokasi = static function (string $preferredGedung, string $preferredLantai) use ($lokasiMap, $fallbackNama): array {
            $key = mb_strtolower(trim($preferredGedung));

            $aliasMap = [
                'gedung a' => ['direktorat', 'gedung p2t'],
                'gedung b' => ['pendopo tonny sucipto', 'gedung p2t'],
            ];

            $matched = $lokasiMap[$key] ?? null;
            if ($matched === null && isset($aliasMap[$key])) {
                foreach ($aliasMap[$key] as $aliasKey) {
                    if (isset($lokasiMap[$aliasKey])) {
                        $matched = $lokasiMap[$aliasKey];
                        break;
                    }
                }
            }

            $namaFinal = $matched['nama'] ?? $fallbackNama;
            $maxLantai = $matched['max_lantai'] ?? ($lokasiMap[mb_strtolower($namaFinal)]['max_lantai'] ?? 1);

            preg_match('/\d+/', $preferredLantai, $lm);
            $lantaiAngka = isset($lm[0]) ? max(1, (int) $lm[0]) : 1;
            $lantaiFinal = (string) min($lantaiAngka, $maxLantai);

            return [$namaFinal, $lantaiFinal];
        };

        $ttdPelapor = [
            'ttd_20261221_030937_addb92b6.png',
            'ttd_20261221_033303_5906b315.png',
            'ttd_20261222_005702_ccc1080b.png',
            'ttd_20261222_090343_4d3a3436.png',
            'ttd_20261222_090521_741e4cad.png',
            null,
        ];

        $ttdPetugas = [
            '11c572f51b8d9f3d.png',
            '660c463d894448ef.png',
            'da1d713eec034dc3.png',
            'e79e86be2cba8f32.png',
            'f594bb14d43c37bb.png',
            'ff65267a46f30e72.png',
            null,
        ];

        $ttdKepalaUnit = [
            'ttd_20261210_142812_7a5e38d2.png',
            'ttd_20261210_142930_99956de1.png',
            'ttd_20261210_153607_5d10cb81.png',
            'ttd_ku_20261222_013814_3190021a1fd9.png',
            'ttd_ku_20261222_085636_289dd6d8d0d8.png',
            null,
        ];

        $laporanData = [
            // --- BULAN 10 ---
            [
                'nomor_laporan'     => 'LAP-202610-0001',
                'nama_pelapor'      => 'Yusuf Hakim',
                'no_identitas'      => '198605102015041001',
                'jabatan'           => $normalizeJabatan('tenagaKependidikan'),
                'unit_program'      => 'Administrasi Niaga | D-3 Administrasi Bisnis',
                'kontak'            => 'yusuf.hakim@kampus.ac.id',
                'tanggal_laporan'   => '2026-10-12',
                'gedung'            => 'Gedung B',
                'lantai'            => '1',
                'ruangan'           => 'Kantin Fakultas',
                'objek'             => 'Kebersihan Ruangan',
                'keluhan'           => 'Area meja kantin berantakan dan sisa makanan belum dibersihkan.',
                'tanggal_ditemukan' => '2026-10-12',
                'dampak'            => 'Mengganggu Kenyamanan Pengguna Ruangan',
                'prioritas'         => 'rendah',
                'tanda_tangan'      => $ttdPelapor[0],
                'status'            => 'menunggu',
                'alasan_ditolak'    => null,
                'petugas_id'        => null,
                'user_id'           => $pelaporUserId,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202610-0002',
                'nama_pelapor'      => 'Nadia Putri',
                'no_identitas'      => '199502142022012004',
                'jabatan'           => $normalizeJabatan('dosen'),
                'unit_program'      => 'Teknik Komputer dan Informatika | D-4 Teknik Informatika',
                'kontak'            => 'nadia.putri@kampus.ac.id',
                'tanggal_laporan'   => '2026-10-21',
                'gedung'            => 'Gedung A',
                'lantai'            => '2',
                'ruangan'           => 'Lab Komputer 1',
                'objek'             => 'Pintu/Jendela',
                'keluhan'           => 'Kaca jendela samping retak dan engselnya macet.',
                'tanggal_ditemukan' => '2026-10-20',
                'dampak'            => 'Berpotensi Menimbulkan Kecelakaan/Cedera',
                'prioritas'         => 'tinggi',
                'tanda_tangan'      => $ttdPelapor[1],
                'status'            => 'selesai',
                'alasan_ditolak'    => null,
                'petugas_id'        => $petugasId,
                'user_id'           => $pelaporUserId,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],

            // --- BULAN 11 ---
            [
                'nomor_laporan'     => 'LAP-202611-0001',
                'nama_pelapor'      => 'Budi Santoso',
                'no_identitas'      => '199001012020011001',
                'jabatan'           => $normalizeJabatan('dosen'),
                'unit_program'      => 'Teknik Komputer dan Informatika | D-3 Teknik Informatika',
                'kontak'            => 'budisantoso@gmail.com',
                'tanggal_laporan'   => '2026-11-26',
                'gedung'            => 'Gedung A',
                'lantai'            => '2',
                'ruangan'           => 'Lab Komputer 2',
                'objek'             => 'Proyektor',
                'keluhan'           => 'Proyektor di lab tidak menampilkan gambar saat kabel HDMI disambungkan.',
                'tanggal_ditemukan' => '2026-11-25',
                'dampak'            => 'Mengganggu Kegiatan Perkuliahan',
                'prioritas'         => 'tinggi',
                'tanda_tangan'      => $ttdPelapor[2],
                'status'            => 'menunggu',
                'alasan_ditolak'    => null,
                'petugas_id'        => null,
                'user_id'           => $pelaporUserId,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0002',
                'nama_pelapor'      => 'Arif Utomo',
                'no_identitas'      => '198903112018021002',
                'jabatan'           => $normalizeJabatan('dosen'),
                'unit_program'      => 'Teknik Komputer dan Informatika | D-4 Teknik Informatika',
                'kontak'            => '081234567890',
                'tanggal_laporan'   => '2026-11-24',
                'gedung'            => 'Gedung B',
                'lantai'            => '1',
                'ruangan'           => 'Ruang Rapat 101',
                'objek'             => 'AC',
                'keluhan'           => 'AC ruangan menyala tetapi udara tidak dingin dan meneteskan air.',
                'tanggal_ditemukan' => '2026-11-23',
                'dampak'            => 'Mengganggu Kenyamanan Pengguna Ruangan',
                'prioritas'         => 'sedang',
                'tanda_tangan'      => $ttdPelapor[3],
                'status'            => 'tindak lanjut',
                'alasan_ditolak'    => null,
                'petugas_id'        => $petugasId,
                'user_id'           => $pelaporUserId,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0003',
                'nama_pelapor'      => 'Tati Sutisna',
                'no_identitas'      => '198507192014032001',
                'jabatan'           => $normalizeJabatan('tenagaKependidikan'),
                'unit_program'      => 'Teknik Elektro | D-3 Teknik Listrik',
                'kontak'            => '081234567890',
                'tanggal_laporan'   => '2026-11-20',
                'gedung'            => 'Gedung A',
                'lantai'            => '3',
                'ruangan'           => 'Lab Jaringan',
                'objek'             => 'Listrik',
                'keluhan'           => 'Stop kontak di meja praktikum nomor 4 longgar dan tidak mengalirkan arus.',
                'tanggal_ditemukan' => '2026-11-18',
                'dampak'            => 'Berpotensi Merusak Peralatan Lainnya',
                'prioritas'         => 'tinggi',
                'tanda_tangan'      => $ttdPelapor[4],
                'status'            => 'selesai',
                'alasan_ditolak'    => null,
                'petugas_id'        => $petugasId,
                'user_id'           => $pelaporUserId,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0004',
                'nama_pelapor'      => 'Fahri Denis',
                'no_identitas'      => '2304010011',
                'jabatan'           => $normalizeJabatan('mahasiswa'),
                'unit_program'      => 'Teknik Sipil | D-4 Teknik Perawatan dan Perbaikan Gedung',
                'kontak'            => '081234567890',
                'tanggal_laporan'   => '2026-11-20',
                'gedung'            => 'Gedung P2T',
                'lantai'            => '2',
                'ruangan'           => 'Lab Komputer',
                'objek'             => 'Komputer',
                'keluhan'           => 'Performa komputer tidak mumpuni untuk kegiatan praktikum.',
                'tanggal_ditemukan' => '2026-11-18',
                'dampak'            => 'Mengganggu Kegiatan Praktikum',
                'prioritas'         => 'sedang',
                'tanda_tangan'      => $ttdPelapor[5],
                'status'            => 'tindak lanjut',
                'alasan_ditolak'    => null,
                'petugas_id'        => $petugasId,
                'user_id'           => $pelaporUserId,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0005',
                'nama_pelapor'      => 'Rina Kusuma',
                'no_identitas'      => '199205122021022002',
                'jabatan'           => $normalizeJabatan('dosen'),
                'unit_program'      => 'Teknik Komputer dan Informatika | D-4 Teknik Informatika',
                'kontak'            => 'rina.kusuma@kampus.ac.id',
                'tanggal_laporan'   => '2026-11-27',
                'gedung'            => 'Gedung A',
                'lantai'            => '1',
                'ruangan'           => 'Ruang Dosen RPL',
                'objek'             => 'Printer Jaringan',
                'keluhan'           => 'Unit fuser printer rusak sehingga hasil cetak bergaris hitam pekat.',
                'tanggal_ditemukan' => '2026-11-27',
                'dampak'            => 'Mengganggu Pelayanan Administrasi',
                'prioritas'         => 'sedang',
                'tanda_tangan'      => null,
                'status'            => 'tindak lanjut',
                'alasan_ditolak'    => null,
                'petugas_id'        => $petugasId,
                'user_id'           => $pelaporUserId,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0006',
                'nama_pelapor'      => 'Dimas Pratama',
                'no_identitas'      => '2304010015',
                'jabatan'           => $normalizeJabatan('mahasiswa'),
                'unit_program'      => 'Teknik Sipil | D-3 Konstruksi Sipil',
                'kontak'            => '081398765432',
                'tanggal_laporan'   => '2026-11-28',
                'gedung'            => 'Gedung P2T',
                'lantai'            => '1',
                'ruangan'           => 'Lab Mekanika Tanah',
                'objek'             => 'Lantai/Keramik',
                'keluhan'           => 'Keramik lantai di jalur akses alat uji retak dan terangkat.',
                'tanggal_ditemukan' => '2026-11-28',
                'dampak'            => 'Berpotensi Menimbulkan Kecelakaan/Cedera',
                'prioritas'         => 'tinggi',
                'tanda_tangan'      => $ttdPelapor[0],
                'status'            => 'tindak lanjut',
                'alasan_ditolak'    => null,
                'petugas_id'        => $petugasId,
                'user_id'           => $pelaporUserId,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0007',
                'nama_pelapor'      => 'Siti Rahmawati',
                'no_identitas'      => '198811032019032001',
                'jabatan'           => $normalizeJabatan('dosen'),
                'unit_program'      => 'Teknik Sipil | D-4 Teknik Perancangan Jalan dan Jembatan',
                'kontak'            => 'siti.rahma@kampus.ac.id',
                'tanggal_laporan'   => '2026-11-29',
                'gedung'            => 'Gedung B',
                'lantai'            => '2',
                'ruangan'           => 'Ruang Kuliah B204',
                'objek'             => 'Lampu Penerangan',
                'keluhan'           => 'Tiga titik lampu LED di sisi tengah ruangan mati total.',
                'tanggal_ditemukan' => '2026-11-29',
                'dampak'            => 'Mengganggu Kegiatan Perkuliahan',
                'prioritas'         => 'rendah',
                'tanda_tangan'      => $ttdPelapor[1],
                'status'            => 'menunggu',
                'alasan_ditolak'    => null,
                'petugas_id'        => null,
                'user_id'           => $pelaporUserId,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0008',
                'nama_pelapor'      => 'Hendra Wijaya',
                'no_identitas'      => '2204010088',
                'jabatan'           => $normalizeJabatan('mahasiswa'),
                'unit_program'      => 'Teknik Komputer dan Informatika | D-3 Teknik Informatika',
                'kontak'            => '085611223344',
                'tanggal_laporan'   => '2026-11-30',
                'gedung'            => 'Gedung A',
                'lantai'            => '3',
                'ruangan'           => 'Lab Jaringan',
                'objek'             => 'Jaringan Internet',
                'keluhan'           => 'Port RJ45 di meja nomor 9 tidak mendapatkan koneksi jaringan lokal.',
                'tanggal_ditemukan' => '2026-11-30',
                'dampak'            => 'Mengganggu Kegiatan Praktikum',
                'prioritas'         => 'sedang',
                'tanda_tangan'      => $ttdPelapor[2],
                'status'            => 'diproses',
                'alasan_ditolak'    => null,
                'petugas_id'        => $petugasId,
                'user_id'           => $pelaporUserId,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0009',
                'nama_pelapor'      => 'Fajar Nugroho',
                'no_identitas'      => '2104010042',
                'jabatan'           => $normalizeJabatan('mahasiswa'),
                'unit_program'      => 'Teknik Sipil | D-3 Konstruksi Gedung',
                'kontak'            => '081977889900',
                'tanggal_laporan'   => '2026-11-22',
                'gedung'            => 'Gedung P2T',
                'lantai'            => '2',
                'ruangan'           => 'Ruang Gambar Teknik',
                'objek'             => 'Meja / Kursi',
                'keluhan'           => 'Pengunci kemiringan papan meja gambar nomor 6 dol dan tidak mengunci.',
                'tanggal_ditemukan' => '2026-11-21',
                'dampak'            => 'Mengganggu Kegiatan Praktikum',
                'prioritas'         => 'sedang',
                'tanda_tangan'      => $ttdPelapor[3],
                'status'            => 'menunggu pengesahan',
                'alasan_ditolak'    => null,
                'petugas_id'        => $petugasId,
                'user_id'           => $pelaporUserId,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0010',
                'nama_pelapor'      => 'Dewi Lestari',
                'no_identitas'      => '198709202018012001',
                'jabatan'           => $normalizeJabatan('dosen'),
                'unit_program'      => 'Teknik Komputer dan Informatika | D-4 Teknik Informatika',
                'kontak'            => 'dewi.lestari@kampus.ac.id',
                'tanggal_laporan'   => '2026-11-15',
                'gedung'            => 'Gedung B',
                'lantai'            => '1',
                'ruangan'           => 'Toilet Pria Lantai 1',
                'objek'             => 'Toilet',
                'keluhan'           => 'Saluran pembuangan wastafel tersumbat dan area lantai becek.',
                'tanggal_ditemukan' => '2026-11-15',
                'dampak'            => 'Mengganggu Kenyamanan Pengguna Ruangan',
                'prioritas'         => 'sedang',
                'tanda_tangan'      => $ttdPelapor[4],
                'status'            => 'selesai',
                'alasan_ditolak'    => null,
                'petugas_id'        => $petugasId,
                'user_id'           => $pelaporUserId,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],

            // --- BULAN 12 ---
            [
                'nomor_laporan'     => 'LAP-202612-0001',
                'nama_pelapor'      => 'Bagus Saputra',
                'no_identitas'      => '2304010077',
                'jabatan'           => $normalizeJabatan('mahasiswa'),
                'unit_program'      => 'Teknik Komputer dan Informatika | D-3 Teknik Informatika',
                'kontak'            => '081299887766',
                'tanggal_laporan'   => '2026-12-01',
                'gedung'            => 'Gedung A',
                'lantai'            => '2',
                'ruangan'           => 'Lab Komputer 2',
                'objek'             => 'Proyektor',
                'keluhan'           => 'Proyektor di Lab Komputer 2 tidak tampil saat dihubungkan ke laptop.',
                'tanggal_ditemukan' => '2026-12-01',
                'dampak'            => 'Mengganggu Kegiatan Perkuliahan',
                'prioritas'         => 'tinggi',
                'tanda_tangan'      => $ttdPelapor[0],
                'status'            => 'ditolak',
                'alasan_ditolak'    => 'Laporan duplikat dengan nomor LAP-202611-0001 yang sudah tercatat sebelumnya.',
                'petugas_id'        => $petugasId,
                'user_id'           => $pelaporUserId,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202612-0002',
                'nama_pelapor'      => 'Maya Anggraini',
                'no_identitas'      => '2104010095',
                'jabatan'           => $normalizeJabatan('mahasiswa'),
                'unit_program'      => 'Teknik Sipil | D-3 Konstruksi Gedung',
                'kontak'            => '085712349876',
                'tanggal_laporan'   => '2026-12-02',
                'gedung'            => 'Gedung P2T',
                'lantai'            => '3',
                'ruangan'           => 'Studio Gambar',
                'objek'             => 'Sofa / Kursi Tamu',
                'keluhan'           => 'Pengajuan penggantian kursi belajar dengan sofa santai di area sudut ruangan.',
                'tanggal_ditemukan' => '2026-12-02',
                'dampak'            => 'Mengganggu Kenyamanan Pengguna Ruangan',
                'prioritas'         => 'rendah',
                'tanda_tangan'      => $ttdPelapor[1],
                'status'            => 'ditolak',
                'alasan_ditolak'    => 'Tidak termasuk kategori kerusakan fasilitas; pengadaan furnitur tambahan diajukan melalui bagian sarana prasarana.',
                'petugas_id'        => $petugasId,
                'user_id'           => $pelaporUserId,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202612-0003',
                'nama_pelapor'      => 'Asep Kurniawan',
                'no_identitas'      => '199104222020011005',
                'jabatan'           => $normalizeJabatan('Koordinator Lab'),
                'unit_program'      => 'Teknik Refrigerasi dan Tata Udara | D-4 Teknik Pendingin dan Tata Udara',
                'kontak'            => 'asep.k@kampus.ac.id',
                'tanggal_laporan'   => '2026-12-05',
                'gedung'            => 'Gedung A',
                'lantai'            => '1',
                'ruangan'           => 'Ruang Server',
                'objek'             => 'AC',
                'keluhan'           => 'Unit AC utama ruang server mengeluarkan bunyi kasar dan suhu naik.',
                'tanggal_ditemukan' => '2026-12-05',
                'dampak'            => 'Berpotensi Merusak Peralatan Lainnya',
                'prioritas'         => 'tinggi',
                'tanda_tangan'      => $ttdPelapor[2],
                'status'            => 'selesai',
                'alasan_ditolak'    => null,
                'petugas_id'        => $petugasId,
                'user_id'           => $pelaporUserId,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202612-0004',
                'nama_pelapor'      => 'Rizky Ramadhan',
                'no_identitas'      => '2204010019',
                'jabatan'           => $normalizeJabatan('mahasiswa'),
                'unit_program'      => 'Teknik Sipil | D-3 Konstruksi Sipil',
                'kontak'            => '082133445566',
                'tanggal_laporan'   => '2026-12-08',
                'gedung'            => 'Gedung P2T',
                'lantai'            => '1',
                'ruangan'           => 'Lab Uji Bahan',
                'objek'             => 'Dispenser Air',
                'keluhan'           => 'Keran air panas dispenser bocor dan tombol pemanas tidak menyala.',
                'tanggal_ditemukan' => '2026-12-08',
                'dampak'            => 'Mengganggu Kenyamanan Pengguna Ruangan',
                'prioritas'         => 'rendah',
                'tanda_tangan'      => null,
                'status'            => 'menunggu pengesahan',
                'alasan_ditolak'    => null,
                'petugas_id'        => $petugasId,
                'user_id'           => $pelaporUserId,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
        ];

        // Sinkronkan gedung & lantai setiap row dengan lokasi_sarpras sebelum insert
        foreach ($laporanData as &$row) {
            [$row['gedung'], $row['lantai']] = $resolveLokasi(
                (string) ($row['gedung'] ?? ''),
                (string) ($row['lantai'] ?? '')
            );
        }
        unset($row);

        // Foto dokumentasi keluhan (index selaras dengan $laporanData)
        $fotoKeluhanByIndex = [
            0  => ['sample-messy-cafe.jpg'],
            1  => ['sample-broken_window.png'],
            3  => ['sample_ac.jpg'],
            4  => ['sample_stopkontak.jpg'],
            5  => ['sample_broken_computer.png'],
            7  => ['sample_broken_floor.jpg'],
            10 => ['sample_chair_table.png'],
            11 => ['sample_dirty_toilet.png'],
            13 => ['sample_stopkontak.jpg'],
            14 => ['sample_ac.jpg'],
        ];

        // Tanggapan per nomor laporan (termasuk 4 field revisi: menunggu, diproses, selesai)
        $tanggapanByNomor = [
            'LAP-202610-0002' => [
                'tanggal_pemeriksaan'    => '2026-10-22',
                'hasil_pemeriksaan'      => 'Engsel jendela berkarat dan kaca retak di bagian sudut.',
                'tindakan_dilakukan'     => 'Mengganti kaca jendela dan melumasi engsel.',
                'status_penanganan'      => 'selesai',
                'target_penyelesaian'    => '2026-10-22, 22 Oktober 2026 (Selesai Diperbaiki)',
                'tanda_tangan'           => $ttdPetugas[0],
                'catatan_revisi'         => null,
                'jawaban_revisi'         => null,
                'tanggal_jawaban_revisi' => null,
                'status_revisi'          => null,
                'foto_perbaikan'         => ['perbaikan_jendela_1.jpg'],
            ],
            'LAP-202611-0002' => [
                'tanggal_pemeriksaan'    => '2026-11-25',
                'hasil_pemeriksaan'      => 'Tekanan freon menurun dan saluran pembuangan kondensat tersumbat debu.',
                'tindakan_dilakukan'     => 'Melakukan pembersihan saluran drainase dan menjadwalkan pengisian ulang freon.',
                'status_penanganan'      => 'menunggu pengadaan/penggantian',
                'target_penyelesaian'    => '2026-12-08, 08 Desember 2026 (Menunggu jadwal teknisi & material freon)',
                'tanda_tangan'           => $ttdPetugas[1],
                'catatan_revisi'         => 'Lampirkan estimasi biaya dan foto unit indoor sebelum pengadaan.',
                'jawaban_revisi'         => null,
                'tanggal_jawaban_revisi' => null,
                'status_revisi'          => 'menunggu',
                'foto_perbaikan'         => ['perbaikan_ac_drain.jpg'],
            ],
            'LAP-202611-0003' => [
                'tanggal_pemeriksaan'    => '2026-11-21',
                'hasil_pemeriksaan'      => 'Stop kontak meja praktikum nomor 4 longgar dan tidak mengalirkan arus.',
                'tindakan_dilakukan'     => 'Mengganti stop kontak di meja praktikum nomor 4 dengan yang baru.',
                'status_penanganan'      => 'selesai',
                'target_penyelesaian'    => '2026-11-21, 21 November 2026 (Selesai Diganti)',
                'tanda_tangan'           => $ttdPetugas[2],
                'catatan_revisi'         => 'Cantumkan hasil uji tegangan setelah penggantian stop kontak.',
                'jawaban_revisi'         => 'Sudah diukur ulang menggunakan multimeter, tegangan stabil 220V.',
                'tanggal_jawaban_revisi' => '2026-11-22 09:30:00',
                'status_revisi'          => 'selesai',
                'foto_perbaikan'         => ['perbaikan_stopkontak_1.jpg', 'perbaikan_stopkontak_2.jpg'],
            ],
            'LAP-202611-0004' => [
                'tanggal_pemeriksaan'    => '2026-11-25',
                'hasil_pemeriksaan'      => 'Performa komputer kurang untuk rendering 3D dan kompilasi shader.',
                'tindakan_dilakukan'     => 'Mengajukan upgrade RAM, CPU, dan GPU untuk unit praktikum.',
                'status_penanganan'      => 'menunggu pengadaan/penggantian',
                'target_penyelesaian'    => '2026-12-10, 10 Desember 2026 (Menunggu ketersediaan barang)',
                'tanda_tangan'           => $ttdPetugas[3],
                'catatan_revisi'         => 'Rincikan spesifikasi minimal RAM dan GPU per unit.',
                'jawaban_revisi'         => 'Sedang menyusun rincian spesifikasi bersama teknisi lab.',
                'tanggal_jawaban_revisi' => '2026-11-26 14:15:00',
                'status_revisi'          => 'diproses',
                'foto_perbaikan'         => [],
            ],
            'LAP-202611-0005' => [
                'tanggal_pemeriksaan'    => '2026-11-28',
                'hasil_pemeriksaan'      => 'Fuser unit printer mengalami keausan pada heating roller.',
                'tindakan_dilakukan'     => 'Mengajukan pengadaan unit fuser pengganti.',
                'status_penanganan'      => 'menunggu pengadaan/penggantian',
                'target_penyelesaian'    => '2026-12-12, 12 Desember 2026 (Menunggu pengiriman suku cadang)',
                'tanda_tangan'           => $ttdPetugas[4],
                'catatan_revisi'         => null,
                'jawaban_revisi'         => null,
                'tanggal_jawaban_revisi' => null,
                'status_revisi'          => null,
                'foto_perbaikan'         => [],
            ],
            'LAP-202611-0006' => [
                'tanggal_pemeriksaan'    => '2026-11-29',
                'hasil_pemeriksaan'      => 'Keramik terangkat akibat pemuaian dan perekat melemah.',
                'tindakan_dilakukan'     => 'Meneruskan perbaikan ke unit teknis terkait.',
                'status_penanganan'      => 'diteruskan ke unit terkait',
                'target_penyelesaian'    => '2026-12-14, 14 Desember 2026 (Diteruskan ke unit terkait)',
                'tanda_tangan'           => null,
                'catatan_revisi'         => null,
                'jawaban_revisi'         => null,
                'tanggal_jawaban_revisi' => null,
                'status_revisi'          => null,
                'foto_perbaikan'         => ['perbaikan_lantai_1.jpg'],
            ],
            'LAP-202611-0009' => [
                'tanggal_pemeriksaan'    => '2026-11-24',
                'hasil_pemeriksaan'      => 'Baut pengunci kemiringan aus.',
                'tindakan_dilakukan'     => 'Mengganti baut serta tuas pengunci dan melumasi engsel.',
                'status_penanganan'      => 'selesai',
                'target_penyelesaian'    => '2026-11-24, 24 November 2026 (Selesai Diperbaiki)',
                'tanda_tangan'           => $ttdPetugas[5],
                'catatan_revisi'         => 'Pastikan sudut kemiringan terkunci kuat di posisi 0° dan 30°.',
                'jawaban_revisi'         => 'Sudah dicek dan seluruh posisi pengunci berfungsi normal.',
                'tanggal_jawaban_revisi' => '2026-11-25 10:00:00',
                'status_revisi'          => 'selesai',
                'foto_perbaikan'         => ['perbaikan_meja_1.jpg'],
            ],
            'LAP-202611-0010' => [
                'tanggal_pemeriksaan'    => '2026-11-17',
                'hasil_pemeriksaan'      => 'Saluran pembuangan tersumbat kotoran.',
                'tindakan_dilakukan'     => 'Pembersihan saluran dan sanitasi area toilet.',
                'status_penanganan'      => 'selesai',
                'target_penyelesaian'    => '2026-11-17, 17 November 2026 (Selesai Dibersihkan)',
                'tanda_tangan'           => $ttdPetugas[0],
                'catatan_revisi'         => null,
                'jawaban_revisi'         => null,
                'tanggal_jawaban_revisi' => null,
                'status_revisi'          => null,
                'foto_perbaikan'         => ['perbaikan_toilet_1.jpg'],
            ],
            'LAP-202612-0003' => [
                'tanggal_pemeriksaan'    => '2026-12-06',
                'hasil_pemeriksaan'      => 'Kipas blower AC ruang server bermasalah.',
                'tindakan_dilakukan'     => 'Penggantian bearing blower dan pengecekan suhu.',
                'status_penanganan'      => 'selesai',
                'target_penyelesaian'    => '2026-12-06, 06 Desember 2026 (Selesai Diperbaiki)',
                'tanda_tangan'           => $ttdPetugas[1],
                'catatan_revisi'         => null,
                'jawaban_revisi'         => null,
                'tanggal_jawaban_revisi' => null,
                'status_revisi'          => null,
                'foto_perbaikan'         => ['perbaikan_server_ac.jpg'],
            ],
            'LAP-202612-0004' => [
                'tanggal_pemeriksaan'    => '2026-12-09',
                'hasil_pemeriksaan'      => 'Seal keran air panas getas.',
                'tindakan_dilakukan'     => 'Mengganti seal keran dan menguji fungsi pemanas.',
                'status_penanganan'      => 'selesai',
                'target_penyelesaian'    => '2026-12-09, 09 Desember 2026 (Selesai Diperbaiki)',
                'tanda_tangan'           => $ttdPetugas[2],
                'catatan_revisi'         => null,
                'jawaban_revisi'         => null,
                'tanggal_jawaban_revisi' => null,
                'status_revisi'          => null,
                'foto_perbaikan'         => [],
            ],
        ];

        $laporanIdByNomor = [];

        foreach ($laporanData as $index => $row) {
            $nomor = $row['nomor_laporan'];

            $exists = $db->table('laporan')
                ->select('id')
                ->where('nomor_laporan', $nomor)
                ->get()
                ->getRow();

            if ($exists) {
                $laporanId = (int) $exists->id;
                $db->table('laporan')->where('id', $laporanId)->update([
                    'gedung'     => $row['gedung'],
                    'lantai'     => $row['lantai'],
                    'updated_at' => $now,
                ]);
            } else {
                $db->table('laporan')->insert($row);
                $laporanId = (int) $db->insertID();
            }

            $laporanIdByNomor[$nomor] = $laporanId;

            foreach ($fotoKeluhanByIndex[$index] ?? [] as $fileName) {
                $filePath = 'uploads/dokumentasi/' . $fileName;
                $fotoExists = $db->table('foto_dokumentasi')
                    ->where('laporan_id', $laporanId)
                    ->where('kategori', 'keluhan')
                    ->where('file_path', $filePath)
                    ->get()
                    ->getRow();

                if (! $fotoExists) {
                    $db->table('foto_dokumentasi')->insert([
                        'laporan_id'   => $laporanId,
                        'tanggapan_id' => null,
                        'kategori'     => 'keluhan',
                        'file_path'    => $filePath,
                        'created_at'   => $now,
                    ]);
                }
            }
        }

        foreach ($tanggapanByNomor as $nomorLaporan => $tRow) {
            $laporanId = $laporanIdByNomor[$nomorLaporan] ?? null;
            if (! $laporanId) {
                continue;
            }

            $fotoPerbaikan = $tRow['foto_perbaikan'] ?? [];
            unset($tRow['foto_perbaikan']);

            $existingTanggapan = $db->table('tanggapan_laporan')
                ->where('laporan_id', $laporanId)
                ->where('tanggal_pemeriksaan', $tRow['tanggal_pemeriksaan'])
                ->get()
                ->getRow();

            if ($existingTanggapan) {
                $tanggapanId = (int) $existingTanggapan->id;
                $db->table('tanggapan_laporan')
                    ->where('id', $tanggapanId)
                    ->update([
                        'catatan_revisi'         => $tRow['catatan_revisi'],
                        'jawaban_revisi'         => $tRow['jawaban_revisi'],
                        'tanggal_jawaban_revisi' => $tRow['tanggal_jawaban_revisi'],
                        'status_revisi'          => $tRow['status_revisi'],
                        'updated_at'             => $now,
                    ]);
            } else {
                $db->table('tanggapan_laporan')->insert(array_merge($tRow, [
                    'laporan_id' => $laporanId,
                    'petugas_id' => $petugasId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
                $tanggapanId = (int) $db->insertID();
            }

            foreach ($fotoPerbaikan as $fileName) {
                $filePath = 'uploads/dokumentasi/' . $fileName;
                $fotoExists = $db->table('foto_dokumentasi')
                    ->where('laporan_id', $laporanId)
                    ->where('tanggapan_id', $tanggapanId)
                    ->where('kategori', 'perbaikan')
                    ->where('file_path', $filePath)
                    ->get()
                    ->getRow();

                if (! $fotoExists) {
                    $db->table('foto_dokumentasi')->insert([
                        'laporan_id'   => $laporanId,
                        'tanggapan_id' => $tanggapanId,
                        'kategori'     => 'perbaikan',
                        'file_path'    => $filePath,
                        'created_at'   => $now,
                    ]);
                }
            }
        }

        $pengesahanConfig = [
            'LAP-202610-0001' => ['petugas_done' => false, 'ku_done' => false, 'ttd_p' => 0, 'ttd_pt' => null, 'ttd_ku' => null, 'ku_nama' => null],
            'LAP-202610-0002' => ['petugas_done' => true,  'ku_done' => true,  'ttd_p' => 1, 'ttd_pt' => 0,    'ttd_ku' => 0,    'ku_nama' => 'Andi Setiabudi M.T.'],
            'LAP-202611-0001' => ['petugas_done' => false, 'ku_done' => false, 'ttd_p' => 2, 'ttd_pt' => null, 'ttd_ku' => null, 'ku_nama' => null],
            'LAP-202611-0002' => ['petugas_done' => true,  'ku_done' => false, 'ttd_p' => 3, 'ttd_pt' => 1,    'ttd_ku' => null, 'ku_nama' => null],
            'LAP-202611-0003' => ['petugas_done' => true,  'ku_done' => true,  'ttd_p' => 4, 'ttd_pt' => 2,    'ttd_ku' => 1,    'ku_nama' => 'Andi Setiabudi M.T.'],
            'LAP-202611-0004' => ['petugas_done' => true,  'ku_done' => false, 'ttd_p' => 5, 'ttd_pt' => 3,    'ttd_ku' => null, 'ku_nama' => null],
            'LAP-202611-0005' => ['petugas_done' => true,  'ku_done' => false, 'ttd_p' => null, 'ttd_pt' => 4,    'ttd_ku' => null, 'ku_nama' => null],
            'LAP-202611-0006' => ['petugas_done' => true,  'ku_done' => false, 'ttd_p' => 0, 'ttd_pt' => null, 'ttd_ku' => null, 'ku_nama' => null],
            'LAP-202611-0007' => ['petugas_done' => false, 'ku_done' => false, 'ttd_p' => 1, 'ttd_pt' => null, 'ttd_ku' => null, 'ku_nama' => null],
            'LAP-202611-0008' => ['petugas_done' => false, 'ku_done' => false, 'ttd_p' => 2, 'ttd_pt' => null, 'ttd_ku' => null, 'ku_nama' => null],
            'LAP-202611-0009' => ['petugas_done' => true,  'ku_done' => false, 'ttd_p' => 3, 'ttd_pt' => 5,    'ttd_ku' => null, 'ku_nama' => null],
            'LAP-202611-0010' => ['petugas_done' => true,  'ku_done' => true,  'ttd_p' => 4, 'ttd_pt' => 0,    'ttd_ku' => 2,    'ku_nama' => 'Ir. Hendra Kusuma, M.T.'],
            'LAP-202612-0001' => ['petugas_done' => false, 'ku_done' => false, 'ttd_p' => 0, 'ttd_pt' => null, 'ttd_ku' => null, 'ku_nama' => null],
            'LAP-202612-0002' => ['petugas_done' => false, 'ku_done' => false, 'ttd_p' => 1, 'ttd_pt' => null, 'ttd_ku' => null, 'ku_nama' => null],
            'LAP-202612-0003' => ['petugas_done' => true,  'ku_done' => true,  'ttd_p' => 2, 'ttd_pt' => 1,    'ttd_ku' => 3,    'ku_nama' => 'Ir. Hendra Kusuma, M.T.'],
            'LAP-202612-0004' => ['petugas_done' => true,  'ku_done' => false, 'ttd_p' => null, 'ttd_pt' => 2,    'ttd_ku' => null, 'ku_nama' => null],
        ];

        foreach ($laporanData as $row) {
            $nomor     = $row['nomor_laporan'];
            $laporanId = $laporanIdByNomor[$nomor] ?? null;
            $cfg       = $pengesahanConfig[$nomor] ?? null;

            if (! $laporanId || ! $cfg) {
                continue;
            }

            $rowsToInsert = [
                [
                    'laporan_id'   => $laporanId,
                    'pihak_role'   => 'pelapor',
                    'pihak_label'  => 'Pelapor/Pengguna Ruangan',
                    'nama'         => $row['nama_pelapor'],
                    'jabatan'      => $row['jabatan'],
                    'tanggal'      => $row['tanggal_laporan'],
                    'user_id'      => $pelaporUserId,
                    'tanda_tangan' => $cfg['ttd_p'] !== null ? $ttdPelapor[$cfg['ttd_p']] : null,
                ],
                [
                    'laporan_id'   => $laporanId,
                    'pihak_role'   => 'petugas',
                    'pihak_label'  => 'Petugas Penerima Laporan',
                    'nama'         => $cfg['petugas_done'] ? $petugasNama : null,
                    'jabatan'      => null,
                    'tanggal'      => $cfg['petugas_done'] ? $row['tanggal_laporan'] : null,
                    'user_id'      => $cfg['petugas_done'] ? $petugasId : null,
                    'tanda_tangan' => $cfg['ttd_pt'] !== null ? $ttdPetugas[$cfg['ttd_pt']] : null,
                ],
                [
                    'laporan_id'   => $laporanId,
                    'pihak_role'   => 'kepala_unit',
                    'pihak_label'  => 'Ketua Laboratorium/Kepala Unit',
                    'nama'         => $cfg['ku_done'] ? $cfg['ku_nama'] : null,
                    'jabatan'      => $cfg['ku_done'] ? 'Dosen' : null,
                    'tanggal'      => $cfg['ku_done'] ? $row['tanggal_laporan'] : null,
                    'user_id'      => $cfg['ku_done'] ? $kepalaUnitId : null,
                    'tanda_tangan' => $cfg['ttd_ku'] !== null ? $ttdKepalaUnit[$cfg['ttd_ku']] : null,
                ],
            ];

            foreach ($rowsToInsert as $pRow) {
                $exists = $db->table('pengesahan_laporan')
                    ->where('laporan_id', $laporanId)
                    ->where('pihak_role', $pRow['pihak_role'])
                    ->get()
                    ->getRow();

                if (! $exists) {
                    $db->table('pengesahan_laporan')->insert($pRow);
                }
            }
        }
    }
}