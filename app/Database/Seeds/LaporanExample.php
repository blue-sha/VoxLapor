<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LaporanExample extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        $petugas = $db->table('users')
            ->where('email', 'petugas.demo@kampus.ac.id')
            ->get()
            ->getRow();

        $petugasId = $petugas ? $petugas->id : null;
        $now = date('Y-m-d H:i:s');


        $ttdPelapor = [
            'ttd_20261221_030937_addb92b6.png',
            'ttd_20261221_033303_5906b315.png',
            'ttd_20261222_005702_ccc1080b.png',
            'ttd_20261222_090343_4d3a3436.png',
            'ttd_20261222_090521_741e4cad.png',
            null, // simulasi tanda tangan manual fisik
        ];

        $ttdPetugas = [
            '11c572f51b8d9f3d.png',
            '660c463d894448ef.png',
            'da1d713eec034dc3.png',
            'e79e86be2cba8f32.png',
            'f594bb14d43c37bb.png',
            'ff65267a46f30e72.png',
            null, // simulasi tanda tangan manual fisik
        ];

        $ttdKepalaUnit = [
            'ttd_20261210_142812_7a5e38d2.png',
            'ttd_20261210_142930_99956de1.png',
            'ttd_20261210_153607_5d10cb81.png',
            'ttd_ku_20261222_013814_3190021a1fd9.png',
            'ttd_ku_20261222_085636_289dd6d8d0d8.png',
            null, // simulasi tanda tangan manual fisik
        ];

        $laporanData = [
            // --- BULAN 10 (reset ke 0001) ---
            [
                'nomor_laporan'     => 'LAP-202610-0001',
                'nama_pelapor'      => 'Yusuf Hakim',
                'no_identitas'      => '198605102015041001',
                'jabatan'           => 'tenagaKependidikan',
                'unit_program'      => 'Tata Usaha Fakultas',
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
                'user_id'           => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202610-0002',
                'nama_pelapor'      => 'Nadia Putri',
                'no_identitas'      => '199502142022012004',
                'jabatan'           => 'dosen',
                'unit_program'      => 'Rekayasa Perangkat Lunak',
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
                'petugas_id'        => 2,
                'user_id'           => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],

            // --- BULAN 11 (reset ke 0001) ---
            [
                'nomor_laporan'     => 'LAP-202611-0001',
                'nama_pelapor'      => 'Budi Santoso',
                'no_identitas'      => '199001012020011001',
                'jabatan'           => 'dosen',
                'unit_program'      => 'Rekayasa Perangkat Lunak',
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
                'user_id'           => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0002',
                'nama_pelapor'      => 'Arif Utomo',
                'no_identitas'      => '198903112018021002',
                'jabatan'           => 'dosen',
                'unit_program'      => 'Rekayasa Perangkat Lunak',
                'kontak'            => '081234567890',
                'tanggal_laporan'   => '2026-11-24',
                'gedung'            => 'Gedung B',
                'lantai'            => '1',
                'ruangan'           => 'Ruang Rapat 101',
                'objek'             => 'Ac',
                'keluhan'           => 'AC ruangan menyala tetapi udara tidak dingin dan meneteskan air.',
                'tanggal_ditemukan' => '2026-11-23',
                'dampak'            => 'Mengganggu Kenyamanan Pengguna Ruangan',
                'prioritas'         => 'sedang',
                'tanda_tangan'      => $ttdPelapor[3],
                'status'            => 'tindak lanjut',
                'alasan_ditolak'    => null,
                'petugas_id'        => 2,
                'user_id'           => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0003',
                'nama_pelapor'      => 'Tati Sutisna',
                'no_identitas'      => '198507192014032001',
                'jabatan'           => 'tenagaKependidikan',
                'unit_program'      => 'Laboratorium Terpadu',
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
                'petugas_id'        => 2,
                'user_id'           => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0004',
                'nama_pelapor'      => 'Fahri Denis',
                'no_identitas'      => '2304010011',
                'jabatan'           => 'mahasiswa',
                'unit_program'      => 'Teknik Sipil',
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
                'petugas_id'        => 2,
                'user_id'           => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0005',
                'nama_pelapor'      => 'Rina Kusuma',
                'no_identitas'      => '199205122021022002',
                'jabatan'           => 'dosen',
                'unit_program'      => 'Rekayasa Perangkat Lunak',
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
                'petugas_id'        => 2,
                'user_id'           => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0006',
                'nama_pelapor'      => 'Dimas Pratama',
                'no_identitas'      => '2304010015',
                'jabatan'           => 'mahasiswa',
                'unit_program'      => 'Teknik Sipil',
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
                'petugas_id'        => 2,
                'user_id'           => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0007',
                'nama_pelapor'      => 'Siti Rahmawati',
                'no_identitas'      => '198811032019032001',
                'jabatan'           => 'dosen',
                'unit_program'      => 'Teknik Sipil',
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
                'user_id'           => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0008',
                'nama_pelapor'      => 'Hendra Wijaya',
                'no_identitas'      => '2204010088',
                'jabatan'           => 'mahasiswa',
                'unit_program'      => 'Rekayasa Perangkat Lunak',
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
                'petugas_id'        => 2,
                'user_id'           => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0009',
                'nama_pelapor'      => 'Fajar Nugroho',
                'no_identitas'      => '2104010042',
                'jabatan'           => 'mahasiswa',
                'unit_program'      => 'Teknik Sipil',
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
                'petugas_id'        => 2,
                'user_id'           => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202611-0010',
                'nama_pelapor'      => 'Dewi Lestari',
                'no_identitas'      => '198709202018012001',
                'jabatan'           => 'dosen',
                'unit_program'      => 'Rekayasa Perangkat Lunak',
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
                'petugas_id'        => 2,
                'user_id'           => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],

            // --- BULAN 12 (reset ke 0001) ---
            [
                'nomor_laporan'     => 'LAP-202612-0001',
                'nama_pelapor'      => 'Bagus Saputra',
                'no_identitas'      => '2304010077',
                'jabatan'           => 'mahasiswa',
                'unit_program'      => 'Rekayasa Perangkat Lunak',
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
                'petugas_id'        => 2,
                'user_id'           => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202612-0002',
                'nama_pelapor'      => 'Maya Anggraini',
                'no_identitas'      => '2104010095',
                'jabatan'           => 'mahasiswa',
                'unit_program'      => 'Teknik Sipil',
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
                'petugas_id'        => 2,
                'user_id'           => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202612-0003',
                'nama_pelapor'      => 'Asep Kurniawan',
                'no_identitas'      => '199104222020011005',
                'jabatan'           => 'Koordinator Lab', // contoh jabatan bebas -> masuk kategori lainnya
                'unit_program'      => 'Fakultas Teknik',
                'kontak'            => 'asep.k@kampus.ac.id',
                'tanggal_laporan'   => '2026-12-05',
                'gedung'            => 'Gedung A',
                'lantai'            => '1',
                'ruangan'           => 'Ruang Server',
                'objek'             => 'Ac',
                'keluhan'           => 'Unit AC utama ruang server mengeluarkan bunyi kasar dan suhu naik.',
                'tanggal_ditemukan' => '2026-12-05',
                'dampak'            => 'Berpotensi Merusak Peralatan Lainnya',
                'prioritas'         => 'tinggi',
                'tanda_tangan'      => $ttdPelapor[2],
                'status'            => 'selesai',
                'alasan_ditolak'    => null,
                'petugas_id'        => 2,
                'user_id'           => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'nomor_laporan'     => 'LAP-202612-0004',
                'nama_pelapor'      => 'Rizky Ramadhan',
                'no_identitas'      => '2204010019',
                'jabatan'           => 'mahasiswa',
                'unit_program'      => 'Teknik Sipil',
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
                'petugas_id'        => 2,
                'user_id'           => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
        ];

        // Array khusus foto (index selaras dengan $laporanData, tanpa nama folder)
        $laporanFoto = [
            'sample-messy-cafe.jpg',
            'sample-broken_window.png',
            null,
            'sample_ac.jpg',
            'sample_stopkontak.jpg',
            'sample_broken_computer.png',
            null,
            'sample_broken_floor.jpg',
            null,
            null,
            'sample_chair_table.png',
            'sample_dirty_toilet.png',
            null,
            'sample_stopkontak.jpg',
            'sample_ac.jpg',
            null,
        ];

        $tanggapanData = [
            [
                'laporan_id'          => 2,
                'petugas_id'          => 2,
                'tanggal_pemeriksaan' => '2026-10-22',
                'hasil_pemeriksaan'   => 'Engsel jendela berkarat dan kaca retak di bagian sudut.',
                'tindakan_dilakukan'  => 'Mengganti kaca jendela dan melumasi engsel.',
                'status_penanganan'   => 'selesai',
                'target_penyelesaian' => '2026-10-22, 22 Oktober 2026 (Selesai Diperbaiki)',
                'tanda_tangan'        => $ttdPetugas[0],
            ],
            [
                'laporan_id'          => 4,
                'petugas_id'          => 2,
                'tanggal_pemeriksaan' => '2026-11-25',
                'hasil_pemeriksaan'   => 'Tekanan freon menurun dan saluran pembuangan kondensat tersumbat debu.',
                'tindakan_dilakukan'  => 'Melakukan pembersihan saluran drainase dan menjadwalkan pengisian ulang freon.',
                'status_penanganan'   => 'menunggu pengadaan/penggantian',
                'target_penyelesaian' => '2026-12-08, 08 Desember 2026 (Menunggu jadwal teknisi & material freon)',
                'tanda_tangan'        => $ttdPetugas[1],
            ],
            [
                'laporan_id'          => 5,
                'petugas_id'          => 2,
                'tanggal_pemeriksaan' => '2026-11-21',
                'hasil_pemeriksaan'   => 'Stop kontak meja praktikum nomor 4 longgar dan tidak mengalirkan arus.',
                'tindakan_dilakukan'  => 'Mengganti stop kontak di meja praktikum nomor 4 dengan yang baru.',
                'status_penanganan'   => 'selesai',
                'target_penyelesaian' => '2026-11-21, 21 November 2026 (Selesai Diganti)',
                'tanda_tangan'        => $ttdPetugas[2],
            ],
            [
                'laporan_id'          => 6,
                'petugas_id'          => 2,
                'tanggal_pemeriksaan' => '2026-11-25',
                'hasil_pemeriksaan'   => 'Performa komputer kurang untuk rendering 3D dan kompilasi shader.',
                'tindakan_dilakukan'  => 'Mengajukan upgrade RAM, CPU, dan GPU untuk unit praktikum.',
                'status_penanganan'   => 'menunggu pengadaan/penggantian',
                'target_penyelesaian' => '2026-12-10, 10 Desember 2026 (Menunggu ketersediaan barang)',
                'tanda_tangan'        => $ttdPetugas[3],
            ],
            [
                'laporan_id'          => 7,
                'petugas_id'          => 2,
                'tanggal_pemeriksaan' => '2026-11-28',
                'hasil_pemeriksaan'   => 'Fuser unit printer mengalami keausan pada heating roller.',
                'tindakan_dilakukan'  => 'Mengajukan pengadaan unit fuser pengganti.',
                'status_penanganan'   => 'menunggu pengadaan/penggantian',
                'target_penyelesaian' => '2026-12-12, 12 Desember 2026 (Menunggu pengiriman suku cadang)',
                'tanda_tangan'        => $ttdPetugas[4],
            ],
            [
                'laporan_id'          => 8,
                'petugas_id'          => 2,
                'tanggal_pemeriksaan' => '2026-11-29',
                'hasil_pemeriksaan'   => 'Keramik terangkat akibat pemuaian dan perekat melemah.',
                'tindakan_dilakukan'  => 'Meneruskan perbaikan ke unit teknis terkait.',
                'status_penanganan'   => 'diteruskan ke unit terkait',
                'target_penyelesaian' => '2026-12-14, 14 Desember 2026 (Diteruskan ke unit terkait)',
                'tanda_tangan'        => null,
            ],
            [
                'laporan_id'          => 11,
                'petugas_id'          => 2,
                'tanggal_pemeriksaan' => '2026-11-24',
                'hasil_pemeriksaan'   => 'Baut pengunci kemiringan aus.',
                'tindakan_dilakukan'  => 'Mengganti baut serta tuas pengunci dan melumasi engsel.',
                'status_penanganan'   => 'selesai',
                'target_penyelesaian' => '2026-11-24, 24 November 2026 (Selesai Diperbaiki)',
                'tanda_tangan'        => $ttdPetugas[5],
            ],
            [
                'laporan_id'          => 12,
                'petugas_id'          => 2,
                'tanggal_pemeriksaan' => '2026-11-17',
                'hasil_pemeriksaan'   => 'Saluran pembuangan tersumbat kotoran.',
                'tindakan_dilakukan'  => 'Pembersihan saluran dan sanitasi area toilet.',
                'status_penanganan'   => 'selesai',
                'target_penyelesaian' => '2026-11-17, 17 November 2026 (Selesai Dibersihkan)',
                'tanda_tangan'        => $ttdPetugas[0],
            ],
            [
                'laporan_id'          => 15,
                'petugas_id'          => 2,
                'tanggal_pemeriksaan' => '2026-12-06',
                'hasil_pemeriksaan'   => 'Kipas blower AC ruang server bermasalah.',
                'tindakan_dilakukan'  => 'Penggantian bearing blower dan pengecekan suhu.',
                'status_penanganan'   => 'selesai',
                'target_penyelesaian' => '2026-12-06, 06 Desember 2026 (Selesai Diperbaiki)',
                'tanda_tangan'        => $ttdPetugas[1],
            ],
            [
                'laporan_id'          => 16,
                'petugas_id'          => 2,
                'tanggal_pemeriksaan' => '2026-12-09',
                'hasil_pemeriksaan'   => 'Seal keran air panas getas.',
                'tindakan_dilakukan'  => 'Mengganti seal keran dan menguji fungsi pemanas.',
                'status_penanganan'   => 'selesai',
                'target_penyelesaian' => '2026-12-09, 09 Desember 2026 (Selesai Diperbaiki)',
                'tanda_tangan'        => $ttdPetugas[2],
            ],
        ];

        $pengesahanData = [
            // Laporan 1 (menunggu)
            ['laporan_id' => 1, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Yusuf Hakim', 'jabatan' => 'tenagaKependidikan', 'tanggal' => '2026-10-12', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[0]],
            ['laporan_id' => 1, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],
            ['laporan_id' => 1, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

            // Laporan 2 (selesai)
            ['laporan_id' => 2, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Nadia Putri', 'jabatan' => 'dosen', 'tanggal' => '2026-10-21', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[1]],
            ['laporan_id' => 2, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-10-22', 'user_id' => 2, 'tanda_tangan' => $ttdPetugas[0]],
            ['laporan_id' => 2, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => 'Andi Setiabudi M.T.', 'jabatan' => 'dosen', 'tanggal' => '2026-10-23', 'user_id' => 3, 'tanda_tangan' => $ttdKepalaUnit[0]],

            // Laporan 3 (menunggu)
            ['laporan_id' => 3, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Budi Santoso', 'jabatan' => 'dosen', 'tanggal' => '2026-11-26', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[2]],
            ['laporan_id' => 3, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],
            ['laporan_id' => 3, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

            // Laporan 4 (tindak lanjut)
            ['laporan_id' => 4, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Arif Utomo', 'jabatan' => 'dosen', 'tanggal' => '2026-11-24', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[3]],
            ['laporan_id' => 4, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-11-25', 'user_id' => 2, 'tanda_tangan' => $ttdPetugas[1]],
            ['laporan_id' => 4, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

            // Laporan 5 (selesai)
            ['laporan_id' => 5, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Tati Sutisna', 'jabatan' => 'tenagaKependidikan', 'tanggal' => '2026-11-20', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[4]],
            ['laporan_id' => 5, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-11-21', 'user_id' => 2, 'tanda_tangan' => $ttdPetugas[2]],
            ['laporan_id' => 5, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => 'Andi Setiabudi M.T.', 'jabatan' => 'dosen', 'tanggal' => '2026-11-22', 'user_id' => 3, 'tanda_tangan' => $ttdKepalaUnit[1]],

            // Laporan 6 (tindak lanjut)
            ['laporan_id' => 6, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Fahri Denis', 'jabatan' => 'mahasiswa', 'tanggal' => '2026-11-20', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[5]],
            ['laporan_id' => 6, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-11-25', 'user_id' => 2, 'tanda_tangan' => $ttdPetugas[3]],
            ['laporan_id' => 6, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

            // Laporan 7 (tindak lanjut)
            ['laporan_id' => 7, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Rina Kusuma', 'jabatan' => 'dosen', 'tanggal' => '2026-11-27', 'user_id' => 1, 'tanda_tangan' => null],
            ['laporan_id' => 7, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-11-28', 'user_id' => 2, 'tanda_tangan' => $ttdPetugas[4]],
            ['laporan_id' => 7, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

            // Laporan 8 (tindak lanjut)
            ['laporan_id' => 8, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Dimas Pratama', 'jabatan' => 'mahasiswa', 'tanggal' => '2026-11-28', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[0]],
            ['laporan_id' => 8, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-11-29', 'user_id' => 2, 'tanda_tangan' => null],
            ['laporan_id' => 8, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

            // Laporan 9 (menunggu)
            ['laporan_id' => 9, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Siti Rahmawati', 'jabatan' => 'dosen', 'tanggal' => '2026-11-29', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[1]],
            ['laporan_id' => 9, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],
            ['laporan_id' => 9, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

            // Laporan 10 (diproses)
            ['laporan_id' => 10, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Hendra Wijaya', 'jabatan' => 'mahasiswa', 'tanggal' => '2026-11-30', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[2]],
            ['laporan_id' => 10, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],
            ['laporan_id' => 10, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

            // Laporan 11 (menunggu pengesahan)
            ['laporan_id' => 11, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Fajar Nugroho', 'jabatan' => 'mahasiswa', 'tanggal' => '2026-11-22', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[3]],
            ['laporan_id' => 11, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-11-24', 'user_id' => 2, 'tanda_tangan' => $ttdPetugas[5]],
            ['laporan_id' => 11, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

            // Laporan 12 (selesai)
            ['laporan_id' => 12, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Dewi Lestari', 'jabatan' => 'dosen', 'tanggal' => '2026-11-15', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[4]],
            ['laporan_id' => 12, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-11-17', 'user_id' => 2, 'tanda_tangan' => $ttdPetugas[0]],
            ['laporan_id' => 12, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => 'Ir. Hendra Kusuma, M.T.', 'jabatan' => 'dosen', 'tanggal' => '2026-11-18', 'user_id' => 3, 'tanda_tangan' => $ttdKepalaUnit[2]],

            // Laporan 13 (ditolak)
            ['laporan_id' => 13, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Bagus Saputra', 'jabatan' => 'mahasiswa', 'tanggal' => '2026-12-01', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[0]],
            ['laporan_id' => 13, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],
            ['laporan_id' => 13, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

            // Laporan 14 (ditolak)
            ['laporan_id' => 14, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Maya Anggraini', 'jabatan' => 'mahasiswa', 'tanggal' => '2026-12-02', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[1]],
            ['laporan_id' => 14, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],
            ['laporan_id' => 14, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

            // Laporan 15 (selesai)
            ['laporan_id' => 15, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Asep Kurniawan', 'jabatan' => 'Koordinator Lab', 'tanggal' => '2026-12-05', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[2]],
            ['laporan_id' => 15, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-12-06', 'user_id' => 2, 'tanda_tangan' => $ttdPetugas[1]],
            ['laporan_id' => 15, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => 'Ir. Hendra Kusuma, M.T.', 'jabatan' => 'dosen', 'tanggal' => '2026-12-07', 'user_id' => 3, 'tanda_tangan' => $ttdKepalaUnit[3]],

            // Laporan 16 (menunggu pengesahan)
            ['laporan_id' => 16, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Rizky Ramadhan', 'jabatan' => 'mahasiswa', 'tanggal' => '2026-12-08', 'user_id' => 1, 'tanda_tangan' => null],
            ['laporan_id' => 16, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-12-09', 'user_id' => 2, 'tanda_tangan' => $ttdPetugas[2]],
            ['laporan_id' => 16, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],
        ];

        $laporanIdByNomor = [];

        foreach ($laporanData as $index => $row) {
            $nomor = $row['nomor_laporan'];

            // Masukkan foto langsung ke field 'foto' di tabel laporan (index 0-based)
            $row['foto'] = $laporanFoto[$index] ?? null;

            $exists = $db->table('laporan')
                ->select('id')
                ->where('nomor_laporan', $nomor)
                ->get()
                ->getRow();

            if ($exists) {
                $laporanId = (int) $exists->id;
            } else {
                $db->table('laporan')->insert($row);
                $laporanId = (int) $db->insertID();
            }

            $laporanIdByNomor[$nomor] = $laporanId;
        }

        // Mapping urutan lama (1..16) -> nomor_laporan agar tanggapan & pengesahan tidak salah ID
        $nomorByLegacyId = [];
        foreach ($laporanData as $index => $row) {
            $nomorByLegacyId[$index + 1] = $row['nomor_laporan'];
        }

        foreach ($tanggapanData as $row) {
            $legacyLaporanId = $row['laporan_id'];
            $nomorLaporan    = $nomorByLegacyId[$legacyLaporanId] ?? null;
            $laporanId       = $laporanIdByNomor[$nomorLaporan] ?? null;

            if (! $laporanId) {
                continue;
            }

            $row['laporan_id'] = $laporanId;

            $exists = $db->table('tanggapan_laporan')
                ->where('laporan_id', $laporanId)
                ->where('tanggal_pemeriksaan', $row['tanggal_pemeriksaan'])
                ->get()
                ->getRow();

            if (! $exists) {
                $db->table('tanggapan_laporan')->insert($row);
            }
        }

        foreach ($pengesahanData as $row) {
            $legacyLaporanId = $row['laporan_id'];
            $nomorLaporan    = $nomorByLegacyId[$legacyLaporanId] ?? null;
            $laporanId       = $laporanIdByNomor[$nomorLaporan] ?? null;

            if (! $laporanId) {
                continue;
            }

            $row['laporan_id'] = $laporanId;

            $exists = $db->table('pengesahan_laporan')
                ->where('laporan_id', $laporanId)
                ->where('pihak_role', $row['pihak_role'])
                ->get()
                ->getRow();

            if (! $exists) {
                $db->table('pengesahan_laporan')->insert($row);
            }
        }
    }
}
