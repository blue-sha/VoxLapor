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
    'ttd_20261215_023147_29795e9c.png',
    'ttd_20261218_042521_ac9f888d.png',
    'ttd_20261221_021400_3e5b5a37.png',
    'ttd_20261221_022325_0f464ed7.png',
    'ttd_20261221_030937_addb92b6.png',
    'ttd_20261221_033303_5906b315.png',
];

$ttdPetugas = [
    '3db89a6fbbc466fe.png',
    '6cc2c52b8191273b.png',
    '11c572f51b8d9f3d.png',
    '079f0865464acf8c.png',
    '660c463d894448ef.png',
    '7032f23fafa8cbe9.png',
];

$ttdKepalaUnit = [
    'ttd_20261210_142648_89080db6.png',
    'ttd_20261210_142812_7a5e38d2.png',
    'ttd_20261210_142930_99956de1.png',
    'ttd_20261210_153607_5d10cb81.png',
];

$laporanData = [
    // 1. menunggu -> 1 row pengesahan (pelapor)
    [
        'nomor_laporan'     => 'LAP-202611-0001',
        'nama_pelapor'      => 'Budi Santoso',
        'no_identitas'      => '199001012020011001',
        'jabatan'           => 'Dosen',
        'unit_program'      => 'Rekayasa Perangkat Lunak',
        'kontak'            => 'budisantoso@gmail.com',
        'tanggal_laporan'   => '2026-11-26',
        'gedung'            => 'Gedung A',
        'lantai'            => '2',
        'ruangan'           => 'Lab Komputer 2',
        'objek'             => 'Proyektor',
        'keluhan'           => 'Proyektor di lab tidak menampilkan gambar saat kabel HDMI disambungkan.',
        'tanggal_ditemukan' => '2026-11-25',
        'dampak'            => 'Mengganggu kegiatan praktikum kelas',
        'prioritas'         => 'tinggi',
        'foto'              => null,
        'tanda_tangan'      => $ttdPelapor[0],
        'status'            => 'menunggu',
        'alasan_ditolak'    => null,
        'petugas_id'        => null,
        'user_id'           => 1,
        'created_at'        => $now,
        'updated_at'        => $now,
    ],
    // 2. tindak lanjut -> 2 row pengesahan (pelapor & petugas)
    [
        'nomor_laporan'     => 'LAP-202611-0002',
        'nama_pelapor'      => 'Arif Utomo',
        'no_identitas'      => '199001012020011001',
        'jabatan'           => 'Dosen',
        'unit_program'      => 'Rekayasa Perangkat Lunak',
        'kontak'            => '081234567890',
        'tanggal_laporan'   => '2026-11-24',
        'gedung'            => 'Gedung B',
        'lantai'            => '1',
        'ruangan'           => 'Ruang Rapat 101',
        'objek'             => 'AC',
        'keluhan'           => 'AC ruangan menyala tetapi udara tidak dingin dan meneteskan air.',
        'tanggal_ditemukan' => '2026-11-23',
        'dampak'            => 'Ruangan terasa panas saat digunakan',
        'prioritas'         => 'sedang',
        'foto'              => 'sample_ac.jpg',
        'tanda_tangan'      => $ttdPelapor[1],
        'status'            => 'tindak lanjut',
        'alasan_ditolak'    => null,
        'petugas_id'        => $petugasId,
        'user_id'           => 1,
        'created_at'        => $now,
        'updated_at'        => $now,
    ],
    // 3. selesai -> 3 row pengesahan
    [
        'nomor_laporan'     => 'LAP-202611-0003',
        'nama_pelapor'      => 'Tati Sutisna',
        'no_identitas'      => '199001012020011001',
        'jabatan'           => 'Dosen',
        'unit_program'      => 'Rekayasa Perangkat Lunak',
        'kontak'            => '081234567890',
        'tanggal_laporan'   => '2026-11-20',
        'gedung'            => 'Gedung A',
        'lantai'            => '3',
        'ruangan'           => 'Lab Jaringan',
        'objek'             => 'Stop Kontak / Listrik',
        'keluhan'           => 'Stop kontak di meja praktikum nomor 4 longgar dan tidak mengalirkan arus.',
        'tanggal_ditemukan' => '2026-11-18',
        'dampak'            => 'PC praktikum di meja tersebut tidak bisa dinyalakan',
        'prioritas'         => 'tinggi',
        'foto'              => 'sample_stopkontak.jpg',
        'tanda_tangan'      => $ttdPelapor[2],
        'status'            => 'selesai',
        'alasan_ditolak'    => null,
        'petugas_id'        => $petugasId,
        'user_id'           => 1,
        'created_at'        => $now,
        'updated_at'        => $now,
    ],
    // 4. tindak lanjut -> 2 row pengesahan
    [
        'nomor_laporan'     => 'LAP-202611-0004',
        'nama_pelapor'      => 'Fahri Denis',
        'no_identitas'      => '199001012020011001',
        'jabatan'           => 'Mahasiswa',
        'unit_program'      => 'Teknik Sipil',
        'kontak'            => '081234567890',
        'tanggal_laporan'   => '2026-11-20',
        'gedung'            => 'Gedung P2T',
        'lantai'            => '2',
        'ruangan'           => 'Lab Komputer',
        'objek'             => 'Komputer',
        'keluhan'           => 'Performa komputer tidak mumpuni untuk kegiatan praktikum.',
        'tanggal_ditemukan' => '2026-11-18',
        'dampak'            => 'Mengganggu kegiatan praktikum',
        'prioritas'         => 'sedang',
        'foto'              => 'sample_keramik_pecah.jpg',
        'tanda_tangan'      => $ttdPelapor[3],
        'status'            => 'tindak lanjut',
        'alasan_ditolak'    => null,
        'petugas_id'        => $petugasId,
        'user_id'           => 1,
        'created_at'        => $now,
        'updated_at'        => $now,
    ],
    // 5. tindak lanjut -> 2 row pengesahan
    [
        'nomor_laporan'     => 'LAP-202611-0005',
        'nama_pelapor'      => 'Rina Kusuma',
        'no_identitas'      => '199205122021022002',
        'jabatan'           => 'Dosen',
        'unit_program'      => 'Rekayasa Perangkat Lunak',
        'kontak'            => 'rina.kusuma@kampus.ac.id',
        'tanggal_laporan'   => '2026-11-27',
        'gedung'            => 'Gedung A',
        'lantai'            => '1',
        'ruangan'           => 'Ruang Dosen RPL',
        'objek'             => 'Printer Jaringan',
        'keluhan'           => 'Unit fuser printer rusak sehingga hasil cetak bergaris hitam pekat.',
        'tanggal_ditemukan' => '2026-11-27',
        'dampak'            => 'Pencetakan berkas administrasi perkuliahan tertunda',
        'prioritas'         => 'sedang',
        'foto'              => 'sample_printer.jpg',
        'tanda_tangan'      => $ttdPelapor[4],
        'status'            => 'tindak lanjut',
        'alasan_ditolak'    => null,
        'petugas_id'        => $petugasId,
        'user_id'           => 1,
        'created_at'        => $now,
        'updated_at'        => $now,
    ],
    // 6. tindak lanjut -> 2 row pengesahan
    [
        'nomor_laporan'     => 'LAP-202611-0006',
        'nama_pelapor'      => 'Dimas Pratama',
        'no_identitas'      => '2304010015',
        'jabatan'           => 'Mahasiswa',
        'unit_program'      => 'Teknik Sipil',
        'kontak'            => '081398765432',
        'tanggal_laporan'   => '2026-11-28',
        'gedung'            => 'Gedung P2T',
        'lantai'            => '1',
        'ruangan'           => 'Lab Mekanika Tanah',
        'objek'             => 'UPS Server / Lab',
        'keluhan'           => 'Baterai UPS drop dan tidak mampu menahan beban saat pemadaman singkat.',
        'tanggal_ditemukan' => '2026-11-28',
        'dampak'            => 'Data pengujian alat berisiko hilang saat listrik mati',
        'prioritas'         => 'tinggi',
        'foto'              => 'sample_ac.jpg',
        'tanda_tangan'      => $ttdPelapor[5],
        'status'            => 'tindak lanjut',
        'alasan_ditolak'    => null,
        'petugas_id'        => $petugasId,
        'user_id'           => 1,
        'created_at'        => $now,
        'updated_at'        => $now,
    ],
    // 7. menunggu -> 1 row pengesahan (pelapor)
    [
        'nomor_laporan'     => 'LAP-202611-0007',
        'nama_pelapor'      => 'Siti Rahmawati',
        'no_identitas'      => '198811032019032001',
        'jabatan'           => 'Dosen',
        'unit_program'      => 'Teknik Sipil',
        'kontak'            => 'siti.rahma@kampus.ac.id',
        'tanggal_laporan'   => '2026-11-29',
        'gedung'            => 'Gedung B',
        'lantai'            => '2',
        'ruangan'           => 'Ruang Kuliah B204',
        'objek'             => 'Lampu Penerangan',
        'keluhan'           => 'Tiga titik lampu LED di sisi tengah ruangan mati total.',
        'tanggal_ditemukan' => '2026-11-29',
        'dampak'            => 'Pencahayaan kurang saat kuliah sore hari',
        'prioritas'         => 'rendah',
        'foto'              => 'sample_lampu.jpg',
        'tanda_tangan'      => $ttdPelapor[0],
        'status'            => 'menunggu',
        'alasan_ditolak'    => null,
        'petugas_id'        => null,
        'user_id'           => 1,
        'created_at'        => $now,
        'updated_at'        => $now,
    ],
    // 8. diproses (tanpa tanggapan) -> 1 row pengesahan (pelapor)
    [
        'nomor_laporan'     => 'LAP-202611-0008',
        'nama_pelapor'      => 'Hendra Wijaya',
        'no_identitas'      => '2204010088',
        'jabatan'           => 'Mahasiswa',
        'unit_program'      => 'Rekayasa Perangkat Lunak',
        'kontak'            => '085611223344',
        'tanggal_laporan'   => '2026-11-30',
        'gedung'            => 'Gedung A',
        'lantai'            => '3',
        'ruangan'           => 'Lab Jaringan',
        'objek'             => 'Kabel LAN / Switch',
        'keluhan'           => 'Port RJ45 di meja nomor 9 tidak mendapatkan koneksi jaringan lokal.',
        'tanggal_ditemukan' => '2026-11-30',
        'dampak'            => 'Praktikum jaringan pada workstation nomor 9 terhambat',
        'prioritas'         => 'sedang',
        'foto'              => 'sample_stopkontak.jpg',
        'tanda_tangan'      => $ttdPelapor[1],
        'status'            => 'diproses',
        'alasan_ditolak'    => null,
        'petugas_id'        => $petugasId,
        'user_id'           => 1,
        'created_at'        => $now,
        'updated_at'        => $now,
    ],
    // 9. menunggu pengesahan -> 2 row pengesahan
    [
        'nomor_laporan'     => 'LAP-202611-0009',
        'nama_pelapor'      => 'Nadia Putri',
        'no_identitas'      => '199502142022012004',
        'jabatan'           => 'Dosen',
        'unit_program'      => 'Rekayasa Perangkat Lunak',
        'kontak'            => 'nadia.putri@kampus.ac.id',
        'tanggal_laporan'   => '2026-11-21',
        'gedung'            => 'Gedung A',
        'lantai'            => '2',
        'ruangan'           => 'Lab Komputer 1',
        'objek'             => 'Papan Tulis / Whiteboard',
        'keluhan'           => 'Permukaan whiteboard bernoda permanen dan sulit dihapus bersih.',
        'tanggal_ditemukan' => '2026-11-20',
        'dampak'            => 'Tulisan materi kuliah terlihat buram bagi mahasiswa di belakang',
        'prioritas'         => 'rendah',
        'foto'              => 'sample_keramik_pecah.jpg',
        'tanda_tangan'      => $ttdPelapor[2],
        'status'            => 'menunggu pengesahan',
        'alasan_ditolak'    => null,
        'petugas_id'        => $petugasId,
        'user_id'           => 1,
        'created_at'        => $now,
        'updated_at'        => $now,
    ],
    // 10. menunggu pengesahan -> 2 row pengesahan
    [
        'nomor_laporan'     => 'LAP-202611-0010',
        'nama_pelapor'      => 'Fajar Nugroho',
        'no_identitas'      => '2104010042',
        'jabatan'           => 'Mahasiswa',
        'unit_program'      => 'Teknik Sipil',
        'kontak'            => '081977889900',
        'tanggal_laporan'   => '2026-11-22',
        'gedung'            => 'Gedung P2T',
        'lantai'            => '2',
        'ruangan'           => 'Ruang Gambar Teknik',
        'objek'             => 'Meja Gambar',
        'keluhan'           => 'Pengunci kemiringan papan meja gambar nomor 6 dol dan tidak mengunci.',
        'tanggal_ditemukan' => '2026-11-21',
        'dampak'            => 'Posisi meja sering bergeser saat digunakan menggambar',
        'prioritas'         => 'sedang',
        'foto'              => 'sample_mejagambar.jpg',
        'tanda_tangan'      => $ttdPelapor[3],
        'status'            => 'menunggu pengesahan',
        'alasan_ditolak'    => null,
        'petugas_id'        => $petugasId,
        'user_id'           => 1,
        'created_at'        => $now,
        'updated_at'        => $now,
    ],
    // 11. selesai -> 3 row pengesahan
    [
        'nomor_laporan'     => 'LAP-202611-0011',
        'nama_pelapor'      => 'Dewi Lestari',
        'no_identitas'      => '198709202018012001',
        'jabatan'           => 'Dosen',
        'unit_program'      => 'Rekayasa Perangkat Lunak',
        'kontak'            => 'dewi.lestari@kampus.ac.id',
        'tanggal_laporan'   => '2026-11-15',
        'gedung'            => 'Gedung B',
        'lantai'            => '1',
        'ruangan'           => 'Ruang Rapat 102',
        'objek'             => 'Microphone / Audio',
        'keluhan'           => 'Mikrofon meja rapat menimbulkan feedback dengung saat dinyalakan.',
        'tanggal_ditemukan' => '2026-11-15',
        'dampak'            => 'Suara peserta rapat kurang jelas terdengar',
        'prioritas'         => 'sedang',
        'foto'              => 'sample_ac.jpg',
        'tanda_tangan'      => $ttdPelapor[4],
        'status'            => 'selesai',
        'alasan_ditolak'    => null,
        'petugas_id'        => $petugasId,
        'user_id'           => 1,
        'created_at'        => $now,
        'updated_at'        => $now,
    ],
    // 12. selesai -> 3 row pengesahan
    [
        'nomor_laporan'     => 'LAP-202611-0012',
        'nama_pelapor'      => 'Rizky Ramadhan',
        'no_identitas'      => '2204010019',
        'jabatan'           => 'Mahasiswa',
        'unit_program'      => 'Teknik Sipil',
        'kontak'            => '082133445566',
        'tanggal_laporan'   => '2026-11-16',
        'gedung'            => 'Gedung P2T',
        'lantai'            => '1',
        'ruangan'           => 'Lab Uji Bahan',
        'objek'             => 'Dispenser Air',
        'keluhan'           => 'Keran air panas dispenser bocor dan tombol pemanas tidak menyala.',
        'tanggal_ditemukan' => '2026-11-16',
        'dampak'            => 'Air menetes ke lantai dan air panas tidak tersedia',
        'prioritas'         => 'rendah',
        'foto'              => 'sample_dispenser.jpg',
        'tanda_tangan'      => $ttdPelapor[5],
        'status'            => 'selesai',
        'alasan_ditolak'    => null,
        'petugas_id'        => $petugasId,
        'user_id'           => 1,
        'created_at'        => $now,
        'updated_at'        => $now,
    ],
    // 13. ditolak
    [
        'nomor_laporan'     => 'LAP-202611-0013',
        'nama_pelapor'      => 'Bagus Saputra',
        'no_identitas'      => '2304010077',
        'jabatan'           => 'Mahasiswa',
        'unit_program'      => 'Rekayasa Perangkat Lunak',
        'kontak'            => '081299887766',
        'tanggal_laporan'   => '2026-12-01',
        'gedung'            => 'Gedung A',
        'lantai'            => '2',
        'ruangan'           => 'Lab Komputer 2',
        'objek'             => 'Proyektor',
        'keluhan'           => 'Proyektor di Lab Komputer 2 tidak tampil saat dihubungkan ke laptop.',
        'tanggal_ditemukan' => '2026-12-01',
        'dampak'            => 'Presentasi tugas akhir terhambat',
        'prioritas'         => 'tinggi',
        'foto'              => 'sample_keramik_pecah.jpg',
        'tanda_tangan'      => $ttdPelapor[0],
        'status'            => 'ditolak',
        'alasan_ditolak'    => 'Laporan duplikat dengan nomor LAP-202611-0001 yang sudah tercatat sebelumnya.',
        'petugas_id'        => $petugasId,
        'user_id'           => 1,
        'created_at'        => $now,
        'updated_at'        => $now,
    ],
    // 14. ditolak
    [
        'nomor_laporan'     => 'LAP-202611-0014',
        'nama_pelapor'      => 'Maya Anggraini',
        'no_identitas'      => '2104010095',
        'jabatan'           => 'Mahasiswa',
        'unit_program'      => 'Teknik Sipil',
        'kontak'            => '085712349876',
        'tanggal_laporan'   => '2026-12-02',
        'gedung'            => 'Gedung P2T',
        'lantai'            => '3',
        'ruangan'           => 'Studio Gambar',
        'objek'             => 'Sofa / Kursi Tamu',
        'keluhan'           => 'Pengajuan penggantian kursi belajar dengan sofa santai di area sudut ruangan.',
        'tanggal_ditemukan' => '2026-12-02',
        'dampak'            => 'Area istirahat antar kelas kurang nyaman',
        'prioritas'         => 'rendah',
        'foto'              => 'sample_stopkontak.jpg',
        'tanda_tangan'      => $ttdPelapor[1],
        'status'            => 'ditolak',
        'alasan_ditolak'    => 'Tidak termasuk kategori kerusakan fasilitas; pengadaan furnitur tambahan diajukan melalui bagian sarana prasarana.',
        'petugas_id'        => $petugasId,
        'user_id'           => 1,
        'created_at'        => $now,
        'updated_at'        => $now,
    ],
];

$tanggapanData = [
    [
        'laporan_id'          => 2,
        'petugas_id'          => $petugasId,
        'tanggal_pemeriksaan' => '2026-11-25',
        'hasil_pemeriksaan'   => 'Tekanan freon menurun dan saluran pembuangan kondensat tersumbat debu.',
        'tindakan_dilakukan'  => 'Melakukan pembersihan saluran drainase dan menjadwalkan pengisian ulang freon.',
        'status_penanganan'   => 'menunggu pengadaan/penggantian',
        'target_penyelesaian' => '2026-12-08, 08 Desember 2026 (Menunggu jadwal teknisi & material freon)',
        'tanda_tangan'        => $ttdPetugas[0],
    ],
    [
        'laporan_id'          => 3,
        'petugas_id'          => $petugasId,
        'tanggal_pemeriksaan' => '2026-12-01',
        'hasil_pemeriksaan'   => 'Pemeriksaan telah dilakukan, dan memang stop kontak di meja praktikum nomor 4 longgar dan tidak mengalirkan arus, kami akan menggantinya dengan yang lebih layak pakai.',
        'tindakan_dilakukan'  => 'Mengganti stop kontak di meja praktikum nomor 4 dengan yang baru.',
        'status_penanganan'   => 'selesai',
        'target_penyelesaian' => '2026-12-02, 02 Desember 2026 (Selesai Diganti)',
        'tanda_tangan'        => $ttdPetugas[1],
    ],
    [
        'laporan_id'          => 4,
        'petugas_id'          => $petugasId,
        'tanggal_pemeriksaan' => '2026-12-03',
        'hasil_pemeriksaan'   => 'Pemeriksaan telah dilakukan, performa komputer di ruangan tersebut kurang untuk menjalankan berbagai tugas krusial bagi praktikum, seperti desain grafis, rendering 3D, dan kompilasi shader.',
        'tindakan_dilakukan'  => 'Kami akan merombak isi komputer di ruangan tersebut dan memasang komponen yang mumpuni untuk kegiatan praktikum, secara spesifik, kami akan meningkatkan kapasitas RAM, mengganti CPU ke generasi terbaru, dan mengganti GPU ke yang lebih mumpuni.',
        'status_penanganan'   => 'menunggu pengadaan/penggantian',
        'target_penyelesaian' => '2026-12-10, 10 Desember 2026 (Menunggu ketersediaan barang)',
        'tanda_tangan'        => $ttdPetugas[2],
    ],
    [
        'laporan_id'          => 5,
        'petugas_id'          => $petugasId,
        'tanggal_pemeriksaan' => '2026-11-28',
        'hasil_pemeriksaan'   => 'Fuser unit printer mengalami keausan pada heating roller sehingga hasil cetak meninggalkan garis hitam.',
        'tindakan_dilakukan'  => 'Mengajukan pengadaan unit fuser pengganti sesuai tipe printer.',
        'status_penanganan'   => 'menunggu pengadaan/penggantian',
        'target_penyelesaian' => '2026-12-12, 12 Desember 2026 (Menunggu pengiriman suku cadang)',
        'tanda_tangan'        => $ttdPetugas[3],
    ],
    [
        'laporan_id'          => 6,
        'petugas_id'          => $petugasId,
        'tanggal_pemeriksaan' => '2026-11-29',
        'hasil_pemeriksaan'   => 'Sel baterai kering (VRLA) pada UPS sudah melemah dan tidak lagi menyimpan daya optimal.',
        'tindakan_dilakukan'  => 'Meneruskan penanganan penggantian paket baterai UPS kapasitas sesuai beban lab ke unit teknis terkait.',
        'status_penanganan'   => 'diteruskan ke unit terkait',
        'target_penyelesaian' => '2026-12-14, 14 Desember 2026 (Diteruskan ke unit terkait)',
        'tanda_tangan'        => $ttdPetugas[4],
    ],
    [
        'laporan_id'          => 9,
        'petugas_id'          => $petugasId,
        'tanggal_pemeriksaan' => '2026-11-23',
        'hasil_pemeriksaan'   => 'Lapisan papan hanya tertutup residu tinta spidol non-alkohol dan dapat dibersihkan tanpa ganti unit.',
        'tindakan_dilakukan'  => 'Membersihkan permukaan whiteboard dengan cairan pembersih khusus dan memoles ulang.',
        'status_penanganan'   => 'selesai',
        'target_penyelesaian' => '2026-11-23, 23 November 2026 (Selesai Dibersihkan)',
        'tanda_tangan'        => $ttdPetugas[5],
    ],
    [
        'laporan_id'          => 10,
        'petugas_id'          => $petugasId,
        'tanggal_pemeriksaan' => '2026-11-24',
        'hasil_pemeriksaan'   => 'Baut pengunci kemiringan aus dan tuas pengatur tidak mencengkeram poros dengan kuat.',
        'tindakan_dilakukan'  => 'Mengganti baut serta tuas pengunci dan melumasi engsel meja gambar.',
        'status_penanganan'   => 'selesai',
        'target_penyelesaian' => '2026-11-24, 24 November 2026 (Selesai Diperbaiki)',
        'tanda_tangan'        => $ttdPetugas[0],
    ],
    [
        'laporan_id'          => 11,
        'petugas_id'          => $petugasId,
        'tanggal_pemeriksaan' => '2026-11-17',
        'hasil_pemeriksaan'   => 'Pengaturan gain mixer terlalu tinggi dan posisi speaker terlalu dekat dengan arah mikrofon.',
        'tindakan_dilakukan'  => 'Mengkalibrasi ulang gain channel audio, mengatur EQ, serta menyesuaikan posisi speaker.',
        'status_penanganan'   => 'selesai',
        'target_penyelesaian' => '2026-11-17, 17 November 2026 (Selesai Dikalibrasi)',
        'tanda_tangan'        => $ttdPetugas[1],
    ],
    [
        'laporan_id'          => 12,
        'petugas_id'          => $petugasId,
        'tanggal_pemeriksaan' => '2026-11-18',
        'hasil_pemeriksaan'   => 'Seal keran air panas getas dan saklar pemanas terlepas pada soket internal.',
        'tindakan_dilakukan'  => 'Mengganti seal keran air panas, menyambung kembali soket saklar pemanas, dan menguji fungsi.',
        'status_penanganan'   => 'selesai',
        'target_penyelesaian' => '2026-11-18, 18 November 2026 (Selesai Diperbaiki)',
        'tanda_tangan'        => $ttdPetugas[2],
    ],
];

$pengesahanData = [
    // Laporan 1 (menunggu -> row 1 saja)
    ['laporan_id' => 1, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Budi Santoso', 'jabatan' => 'Dosen', 'tanggal' => '2026-11-26', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[0]],
    ['laporan_id' => 1, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],
    ['laporan_id' => 1, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

    // Laporan 2 (tindak lanjut -> row 1 & 2)
    ['laporan_id' => 2, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Arif Utomo', 'jabatan' => 'Dosen', 'tanggal' => '2026-11-24', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[1]],
    ['laporan_id' => 2, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-11-25', 'user_id' => $petugasId, 'tanda_tangan' => $ttdPetugas[0]],
    ['laporan_id' => 2, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

    // Laporan 3 (selesai -> 3 row)
    ['laporan_id' => 3, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Tati Sutisna', 'jabatan' => 'Dosen', 'tanggal' => '2026-11-18', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[2]],
    ['laporan_id' => 3, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-12-01', 'user_id' => $petugasId, 'tanda_tangan' => $ttdPetugas[1]],
    ['laporan_id' => 3, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => 'Andi Setiabudi M.T.', 'jabatan' => 'Dosen Rekayasa Perangkat Lunak', 'tanggal' => '2026-12-02', 'user_id' => 3, 'tanda_tangan' => $ttdKepalaUnit[0]],

    // Laporan 4 (tindak lanjut -> row 1 & 2)
    ['laporan_id' => 4, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Fahri Denis', 'jabatan' => 'Mahasiswa', 'tanggal' => '2026-11-20', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[3]],
    ['laporan_id' => 4, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-12-03', 'user_id' => $petugasId, 'tanda_tangan' => $ttdPetugas[2]],
    ['laporan_id' => 4, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

    // Laporan 5 (tindak lanjut -> row 1 & 2)
    ['laporan_id' => 5, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Rina Kusuma', 'jabatan' => 'Dosen', 'tanggal' => '2026-11-27', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[4]],
    ['laporan_id' => 5, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-11-28', 'user_id' => $petugasId, 'tanda_tangan' => $ttdPetugas[3]],
    ['laporan_id' => 5, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

    // Laporan 6 (tindak lanjut -> row 1 & 2)
    ['laporan_id' => 6, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Dimas Pratama', 'jabatan' => 'Mahasiswa', 'tanggal' => '2026-11-28', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[5]],
    ['laporan_id' => 6, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-11-29', 'user_id' => $petugasId, 'tanda_tangan' => $ttdPetugas[4]],
    ['laporan_id' => 6, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

    // Laporan 7 (menunggu -> row 1 saja)
    ['laporan_id' => 7, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Siti Rahmawati', 'jabatan' => 'Dosen', 'tanggal' => '2026-11-29', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[0]],
    ['laporan_id' => 7, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],
    ['laporan_id' => 7, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

    // Laporan 8 (diproses, belum ada tanggapan -> row 1 saja)
    ['laporan_id' => 8, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Hendra Wijaya', 'jabatan' => 'Mahasiswa', 'tanggal' => '2026-11-30', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[1]],
    ['laporan_id' => 8, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],
    ['laporan_id' => 8, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

    // Laporan 9 (menunggu pengesahan -> row 1 & 2)
    ['laporan_id' => 9, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Nadia Putri', 'jabatan' => 'Dosen', 'tanggal' => '2026-11-21', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[2]],
    ['laporan_id' => 9, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-11-23', 'user_id' => $petugasId, 'tanda_tangan' => $ttdPetugas[5]],
    ['laporan_id' => 9, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

    // Laporan 10 (menunggu pengesahan -> row 1 & 2)
    ['laporan_id' => 10, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Fajar Nugroho', 'jabatan' => 'Mahasiswa', 'tanggal' => '2026-11-22', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[3]],
    ['laporan_id' => 10, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-11-24', 'user_id' => $petugasId, 'tanda_tangan' => $ttdPetugas[0]],
    ['laporan_id' => 10, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

    // Laporan 11 (selesai -> 3 row)
    ['laporan_id' => 11, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Dewi Lestari', 'jabatan' => 'Dosen', 'tanggal' => '2026-11-17', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[4]],
    ['laporan_id' => 11, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-11-17', 'user_id' => $petugasId, 'tanda_tangan' => $ttdPetugas[1]],
    ['laporan_id' => 11, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => 'Andi Setiabudi M.T.', 'jabatan' => 'Dosen Rekayasa Perangkat Lunak', 'tanggal' => '2026-11-18', 'user_id' => 3, 'tanda_tangan' => $ttdKepalaUnit[1]],

    // Laporan 12 (selesai -> 3 row)
    ['laporan_id' => 12, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Rizky Ramadhan', 'jabatan' => 'Mahasiswa', 'tanggal' => '2026-11-18', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[5]],
    ['laporan_id' => 12, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => $petugas->full_name, 'jabatan' => null, 'tanggal' => '2026-11-18', 'user_id' => $petugasId, 'tanda_tangan' => $ttdPetugas[2]],
    ['laporan_id' => 12, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => 'Ir. Hendra Kusuma, M.T.', 'jabatan' => 'Kepala Laboratorium Teknik Sipil', 'tanggal' => '2026-11-19', 'user_id' => 3, 'tanda_tangan' => $ttdKepalaUnit[2]],

    // Laporan 13 (ditolak -> row 1 terisi, row 2 & 3 kosong)
    ['laporan_id' => 13, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Bagus Saputra', 'jabatan' => 'Mahasiswa', 'tanggal' => '2026-12-01', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[0]],
    ['laporan_id' => 13, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],
    ['laporan_id' => 13, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],

    // Laporan 14 (ditolak -> row 1 terisi, row 2 & 3 kosong)
    ['laporan_id' => 14, 'pihak_role' => 'pelapor', 'pihak_label' => 'Pelapor/Pengguna Ruangan', 'nama' => 'Maya Anggraini', 'jabatan' => 'Mahasiswa', 'tanggal' => '2026-12-02', 'user_id' => 1, 'tanda_tangan' => $ttdPelapor[1]],
    ['laporan_id' => 14, 'pihak_role' => 'petugas', 'pihak_label' => 'Petugas Penerima Laporan', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],
    ['laporan_id' => 14, 'pihak_role' => 'kepala_unit', 'pihak_label' => 'Ketua Laboratorium/Kepala Unit', 'nama' => null, 'jabatan' => null, 'tanggal' => null, 'user_id' => null, 'tanda_tangan' => null],
];

        foreach ($laporanData as $row) {
            $exists = $db->table('laporan')
                ->where('nomor_laporan', $row['nomor_laporan'])
                ->get()
                ->getRow();

            if (! $exists) {
                $db->table('laporan')->insert($row);
            }
        }
        foreach ($tanggapanData as $row) {
            $db->table('tanggapan_laporan')->insert($row);
        }
        foreach ($pengesahanData as $row) {
            $db->table('pengesahan_laporan')->insert($row);
        }
    }
}
