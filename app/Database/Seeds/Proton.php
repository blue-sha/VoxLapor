<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LokasiSarprasSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'tipe_lokasi'   => 'Gedung',
            'nama_lokasi'   => 'Gedung P2T',
            'fungsi_lokasi' => 'Koperasi dan unit layanan bisnis (lantai 1), UPT Komputer dan UPT Studio Gambar (lantai 2), '
                             . 'Conference Room untuk seminar dan pertemuan (lantai 3)',
            'jumlah_lantai' => '3',
            'ruangan_singkat' =>
                'Lt 1: Koperasi (Ruang Fotocopy, Ruang Admin, Gudang); '
              . 'Unit Layanan & Bisnis (Inkubator Bisnis Polban, Polban Book Store, Biro Perjalanan Wisata Travelab) | '
              . 'Lt 2: UPT Komputer, UPT Studio Gambar | '
              . 'Lt 3: Conference Room',
            'latitude'      => null,
        ];

        // aman dijalankan berulang: kalau sudah ada diperbarui, kalau belum dibuat
        $ada = $this->db->table('lokasi_sarpras')
                        ->where('nama_lokasi', 'Gedung P2T')
                        ->get()->getRowArray();

        if ($ada) {
            $this->db->table('lokasi_sarpras')->where('id', $ada['id'])->update($data);
        } else {
            $this->db->table('lokasi_sarpras')->insert($data);
        }
    }
}