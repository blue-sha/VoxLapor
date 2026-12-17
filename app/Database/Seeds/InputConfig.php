<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InputConfig extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $categories = [
            'program studi' => [
                'Teknik Sipil',
                'Teknik Mesin',
                'Teknik Refrigerasi dan Tata Udara',
                'Teknik Konversi Energi',
                'Teknik Elektro',
                'Teknik Kimia',
                'Teknik Komputer dan Informatika',
                'Akuntansi',
                'Administrasi Niaga',
                'Bahasa Inggris',
                'Kebersihan Ruangan',
                'Lainnya',
            ],
            'jabatan' => [
                'Dosen',
                'Tenaga Kependidikan',
                'Mahasiswa',
                'Lainnya',
            ],
            'jenis' => [
                'AC',
                'Komputer',
                'Proyektor',
                'Jaringan Internet',
                'Meja/Kursi',
                'Listrik',
                'Lampu Penerangan',
                'Pintu/Jendela',
                'Lantai/Keramik',
                'Toilet',
                'Kebersihan Ruangan',
                'Lainnya',
            ],
            'dampak' => [
                'Mengganggu Kegiatan Perkuliahan',
                'Mengganggu Kegiatan Praktikum',
                'Mengganggu Pelayanan Administrasi',
                'Mengganggu Kenyamanan Pengguna Ruangan',
                'Berpotensi Menimbulkan Kecelakaan/Cedera',
                'Berpotensi Merusak Peralatan Lainnya',
                'Lainnya',
            ],
        ];

        $data = [];

        foreach ($categories as $kategori => $labels) {
            foreach ($labels as $index => $label) {
                $data[] = [
                    'kategori'   => $kategori,
                    'label'      => trim($label),
                    'urutan'     => $index + 1,
                    'is_aktif'   => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        // Opsional: hapus data lama untuk kategori ini sebelum insert ulang
        $this->db->table('data_master')
            ->whereIn('kategori', array_keys($categories))
            ->delete();

        $this->db->table('data_master')->insertBatch($data);
    }
}
