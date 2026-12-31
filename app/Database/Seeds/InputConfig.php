<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InputConfig extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $polban = [
            'Teknik Sipil' => [
                'D-3' => [
                    'Konstruksi Gedung',
                    'Konstruksi Sipil',
                ],
                'D-4' => [
                    'Teknik Perancangan Jalan dan Jembatan',
                    'Teknik Perawatan dan Perbaikan Gedung',
                ],
                'S-2' => [
                    'Rekayasa Infrastruktur',
                ],
            ],
            'Teknik Mesin' => [
                'D-3' => [
                    'Teknik Mesin',
                    'Aeronautika',
                ],
                'D-4' => [
                    'Proses Manufaktur',
                    'Teknik Perancangan dan Konstruksi Mesin',
                ],
            ],
            'Teknik Refrigerasi dan Tata Udara' => [
                'D-3' => [
                    'Teknik Pendingin dan Tata Udara',
                ],
                'D-4' => [
                    'Teknik Pendingin dan Tata Udara',
                ],
            ],
            'Teknik Konversi Energi' => [
                'D-3' => [
                    'Teknik Konversi Energi',
                ],
                'D-4' => [
                    'Teknik Konservasi Energi',
                    'Teknologi Pembangkit Tenaga Listrik',
                ],
            ],
            'Teknik Elektro' => [
                'D-3' => [
                    'Teknik Elektronika',
                    'Teknik Listrik',
                    'Teknik Telekomunikasi',
                ],
                'D-4' => [
                    'Teknik Elektronika',
                    'Teknik Otomasi Industri',
                    'Teknik Telekomunikasi',
                ],
            ],
            'Teknik Kimia' => [
                'D-3' => [
                    'Teknik Kimia',
                    'Analis Kimia',
                ],
                'D-4' => [
                    'Teknik Kimia Produksi Bersih',
                ],
            ],
            'Teknik Komputer dan Informatika' => [
                'D-3' => [
                    'Teknik Informatika',
                ],
                'D-4' => [
                    'Teknik Informatika',
                ],
            ],
            'Akuntansi' => [
                'D-3' => [
                    'Akuntansi',
                    'Keuangan dan Perbankan',
                ],
                'D-4' => [
                    'Akuntansi',
                    'Akuntansi Manajemen Pemerintahan',
                    'Keuangan Syariah',
                ],
                'S-2' => [
                    'Keuangan & Perbankan Syariah',
                ],
            ],
            'Administrasi Niaga' => [
                'D-3' => [
                    'Administrasi Bisnis',
                    'Manajemen Pemasaran',
                    'Usaha Perjalanan Wisata',
                ],
                'D-4' => [
                    'Administrasi Bisnis',
                    'Manajemen Pemasaran',
                    'Manajemen Aset',
                    'Destinasi Pariwisata',
                ],
                'S-2' => [
                    'Pemasaran, Inovasi, dan Teknologi',
                ],
            ],
            'Bahasa Inggris' => [
                'D-3' => [
                    'Bahasa Inggris',
                ],
                'D-4' => [
                    'Bahasa Inggris untuk Komunikasi Bisnis dan Profesional',
                ],
            ],
        ];

        $objekByTipeLokasi = [
            'Gedung' => [
                'AC',
                'Komputer',
                'Proyektor',
                'Lampu Penerangan',
                'Pintu/Jendela',
                'Lantai/Keramik',
                'Meja/Kursi',
                'Lift/Tangga',
            ],
            'Fasilitas Umum' => [
                'Aspal/Trotoar',
                'Rambu/Marka',
                'Pagar/Gerbang',
                'Kanopi/Selasar',
                'Penerangan Jalan',
                'Drainase',
            ],
            'Area Terbuka & Olahraga' => [
                'Pohon/Lansekap',
                'Bangku Taman',
                'Lapangan/Ring/Gawang',
                'Area Parkir Terbuka',
                'Tempat Sampah',
            ],
            'Sanitasi & Air' => [
                'Toilet/Kloset',
                'Wastafel/Keran',
                'Saluran Air/Septik',
                'Dispenser/Water Cooler',
                'Pompa/Tandon Air',
            ],
            'Utilitas & Energi' => [
                'Panel/Stop Kontak',
                'Genset/UPS',
                'Jaringan Internet/Wi-Fi',
                'APAR/Hydran',
                'CCTV/Access Control',
            ],
        ];

        $categories = [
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

        $builder = $this->db->table('data_master');

        $categoriesToReset = array_merge(
            array_keys($categories),
            ['jurusan', 'program studi']
        );
        $builder->whereIn('kategori', $categoriesToReset)->delete();

        // 1. Insert kategori flat (jabatan, jenis, dampak)
        $flatRows = [];
        foreach ($categories as $kategori => $labels) {
            foreach ($labels as $index => $label) {
                $flatRows[] = [
                    'kategori'   => $kategori,
                    'parent_id'  => null,
                    'label'      => trim($label),
                    'urutan'     => $index + 1,
                    'is_aktif'   => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        if ($flatRows !== []) {
            $builder->insertBatch($flatRows);
        }

        // 2. Insert jurusan (parent_id = null)
        $jurusanIds    = [];
        $urutanJurusan = 1;
        foreach (array_keys($polban) as $namaJurusan) {
            $labelJurusan = trim($namaJurusan);
            $builder->insert([
                'kategori'   => 'jurusan',
                'parent_id'  => null,
                'label'      => $labelJurusan,
                'urutan'     => $urutanJurusan++,
                'is_aktif'   => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $jurusanIds[$labelJurusan] = (int) $this->db->insertID();
        }

        // 3. Insert program studi dengan prefix jenjang (D-3 / D-4 / S-2)
        $prodiRows = [];
        foreach ($polban as $namaJurusan => $jenjangList) {
            $parentId = $jurusanIds[trim($namaJurusan)] ?? null;
            if ($parentId === null) {
                continue;
            }

            $uniqueLabels = [];
            $urutanProdi  = 1;

            foreach ($jenjangList as $jenjang => $prodiArr) {
                if (! is_array($prodiArr)) {
                    continue;
                }

                $prefix = trim((string) $jenjang);
                foreach ($prodiArr as $prodi) {
                    $cleanProdi = trim((string) $prodi);
                    if ($cleanProdi === '') {
                        continue;
                    }

                    $label = $prefix !== '' ? "{$prefix} {$cleanProdi}" : $cleanProdi;
                    if (isset($uniqueLabels[$label])) {
                        continue;
                    }
                    $uniqueLabels[$label] = true;

                    $prodiRows[] = [
                        'kategori'   => 'program studi',
                        'parent_id'  => $parentId,
                        'label'      => $label,
                        'urutan'     => $urutanProdi++,
                        'is_aktif'   => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
        }

        if ($prodiRows !== []) {
            $builder->insertBatch($prodiRows);
        }

        // Insert tipe_lokasi (parent_id = null)
        $tipeIds = [];
        $urutanTipe = 1;
        foreach (array_keys($objekByTipeLokasi) as $tipe) {
            $builder->insert([
                'kategori'   => 'tipe_lokasi',
                'parent_id'  => null,
                'label'      => $tipe,
                'urutan'     => $urutanTipe++,
                'is_aktif'   => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $tipeIds[$tipe] = (int) $this->db->insertID();
        }

        // Insert jenis (parent_id = id tipe_lokasi)
        $jenisRows = [];
        foreach ($objekByTipeLokasi as $tipe => $items) {
            $parentId = $tipeIds[$tipe] ?? null;
            if (! $parentId) {
                continue;
            }
            foreach ($items as $idx => $label) {
                $jenisRows[] = [
                    'kategori'   => 'jenis',
                    'parent_id'  => $parentId,
                    'label'      => $label,
                    'urutan'     => $idx + 1,
                    'is_aktif'   => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        if ($jenisRows !== []) {
            $builder->insertBatch($jenisRows);
        }
    }
}
