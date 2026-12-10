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

        $laporanData = [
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
                    'status'            => 'menunggu',
                    'petugas_id'        => null,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ],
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
                    'status'            => 'diproses',
                    'petugas_id'        => $petugasId,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ],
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
                    'status'            => 'selesai',
                    'petugas_id'        => $petugasId,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ],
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
                    'foto'              => null,
                    'status'            => 'menunggu pengesahan',
                    'petugas_id'        => $petugasId,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ]
            ];

            $tanggapanData = [
                [
                    'laporan_id' => 4,
                    'petugas_id' => $petugasId,
                    'tanggal_pemeriksaan' => '2026-12-01',
                    'hasil_pemeriksaan' => 'Pemeriksaan telah dilakukan, dan memang stop kontak di meja praktikum nomor 4 longgar dan tidak mengalirkan arus, kami akan menggantinya dengan yang lebih layak pakai.',
                    'tindakan_dilakukan' => 'Mengganti stop kontak di meja praktikum nomor 4 dengan yang baru.',
                    'status_penanganan' => 'selesai',
                    'target_penyelesaian' => '2026-12-02, 02 Desember 2026 (Selesai Diganti)',

                ],
                [
                    'laporan_id' => 4,
                    'petugas_id' => $petugasId,
                    'tanggal_pemeriksaan' => '2026-12-03',
                    'hasil_pemeriksaan' => 'Pemeriksaan telah dilakukan, performa komputer di ruangan tersebut kurang untuk menjalankan berbagai tugas krusial bagi praktikum, seperti desain grafis, rendering 3D, dan kompilasi shader.',
                    'tindakan_dilakukan' => 'Kami akan merombak isi komputer di ruangan tersebut dan memasang komponen yang mumpuni untuk kegiatan praktikum, secara spesifik, kami akan meningkatkan kapasitas RAM, mengganti CPU ke generasi terbaru, dan mengganti GPU ke yang lebih mumpuni.',
                    'status_penanganan' => 'menunggu pengadaan/penggantian',
                    'target_penyelesaian' => '2026-12-10, 10 Desember 2026 (Menunggu ketersediaan barang)',
                ],
            ];

            $pengesahanData = [
                [
                    'laporan_id' => 3,
                    'pihak_role' => 'pelapor',
                    'pihak_label' => 'Pelapor/Pengguna Ruangan',
                    'nama' => 'Tati Sutisna',
                    'jabatan' => 'Dosen',
                    'tanggal' => '2026-11-18',
                    'tanda_tangan' => null,
                    'user_id' => 1,
                ],
                [
                    'laporan_id' => 3,
                    'pihak_role' => 'petugas',
                    'pihak_label' => 'Petugas Penerima Laporan',
                    'nama' => $petugas->full_name,
                    'jabatan' => null,
                    'tanggal'      => '2026-12-01',
                    'tanda_tangan' => null,
                    'user_id'      => $petugasId,
                ],
                [
                    'laporan_id'   => 3,
                    'pihak_role'   => 'kepala_unit',
                    'pihak_label'  => 'Ketua Laboratorium/Kepala Unit',
                    'nama'         => 'Andi Setiabudi M.T.',
                    'jabatan' => 'Dosen Rekayasa Perangkat Lunak',
                    'tanggal'      => '2026-12-02',
                    'tanda_tangan' => null,
                    'user_id'      => null,
                ],
            ];

        foreach($laporanData as $row){
            $exists = $db->table('laporan')
                ->where('nomor_laporan', $row['nomor_laporan'])
                ->get()
                ->getRow();

            if(! $exists){
                $db->table('laporan')->insert($row);
            }
        }
        foreach($tanggapanData as $row){
            $db->table('tanggapan_laporan')->insert($row);
        }
        foreach($pengesahanData as $row){
            $db->table('pengesahan_laporan')->insert($row);
        }
    }
}
