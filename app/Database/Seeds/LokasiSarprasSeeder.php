<?php

namespace App\Database\Seeds;

use App\Models\LokasiSarprasModel;
use CodeIgniter\Database\Seeder;

class LokasiSarprasSeeder extends Seeder
{
    public function run()
    {
        $model = new LokasiSarprasModel();
        $now   = date('Y-m-d H:i:s');

        // Ambil daftar tipe_lokasi aktif dari data_master (jika ada)
        $masterRows = $this->db->table('data_master')
            ->select('label')
            ->where('kategori', 'tipe_lokasi')
            ->where('is_aktif', 1)
            ->orderBy('urutan', 'ASC')
            ->get()
            ->getResultArray();

        $masterTipeMap = [];
        foreach ($masterRows as $r) {
            $lbl = trim((string) ($r['label'] ?? ''));
            if ($lbl !== '') {
                $masterTipeMap[mb_strtolower($lbl)] = $lbl;
            }
        }

        $fallbackTipe = [
            'Gedung',
            'Fasilitas Umum',
            'Area Terbuka & Olahraga',
            'Sanitasi & Air',
            'Utilitas & Energi',
        ];
        if ($masterTipeMap === []) {
            foreach ($fallbackTipe as $lbl) {
                $masterTipeMap[mb_strtolower($lbl)] = $lbl;
            }
        }

        $aliasToMaster = [
            'gedung'              => 'Gedung',
            'laboratorium'        => 'Gedung',
            'fasilitas umum'      => 'Fasilitas Umum',
            'fasilitas ibadah'    => 'Fasilitas Umum',
            'fasilitas pendukung' => 'Fasilitas Umum',
            'area parkir'         => 'Fasilitas Umum',
            'hunian'              => 'Fasilitas Umum',
            'sarana olahraga'     => 'Area Terbuka & Olahraga',
            'taman'               => 'Area Terbuka & Olahraga',
            'sanitasi & air'      => 'Sanitasi & Air',
            'utilitas & energi'   => 'Utilitas & Energi',
        ];

        $defaultMasterLabel = $masterTipeMap['gedung'] ?? reset($masterTipeMap);

        $resolveTipeLokasi = static function (string $rawTipe) use ($masterTipeMap, $aliasToMaster, $defaultMasterLabel): string {
            $key = mb_strtolower(trim($rawTipe));
            if ($key !== '' && isset($masterTipeMap[$key])) {
                return $masterTipeMap[$key];
            }
            $mapped = $aliasToMaster[$key] ?? null;
            if ($mapped !== null) {
                $mappedKey = mb_strtolower($mapped);
                if (isset($masterTipeMap[$mappedKey])) {
                    return $masterTipeMap[$mappedKey];
                }
                return $mapped;
            }
            return $defaultMasterLabel;
        };

        // Koordinat disinkronkan dari ekspor lokasi_sarpras.json (45 lokasi).
        $items = [
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung P2T',
                'fungsi_lokasi'   => 'Pelayanan mahasiswa, bisnis & UPT TIK',
                'jumlah_lantai'   => '3',
                'ruangan_singkat' => 'Koperasi (Ruang Fotocopy, Admin, Gudang), Inkubator Bisnis, Book Store, Travelab, UPT Komputer, Studio Gambar, Conference Room',
                'latitude'        => -6.8715001,
                'longitude'       => 107.5739252,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Direktorat',
                'fungsi_lokasi'   => 'Pusat administrasi & pimpinan kampus',
                'jumlah_lantai'   => '3',
                'ruangan_singkat' => 'Humas/Redaksi, Resepsionis, Layanan Administrasi Utama, Ruang Kerja & Tamu Direktur, Ruang Rapim, Auditorium',
                'latitude'        => -6.8727447,
                'longitude'       => 107.5739735,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Pendopo Tonny Sucipto',
                'fungsi_lokasi'   => 'Ruang serbaguna & kegiatan institusi',
                'jumlah_lantai'   => '1',
                'ruangan_singkat' => 'Hall Pendopo, Ruang Persiapan, Toilet & Lavatory, Area Basement/Penunjang',
                'latitude'        => -6.8721966,
                'longitude'       => 107.5737375,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung B (Jurusan Administrasi Niaga)',
                'fungsi_lokasi'   => 'Perkuliahan & administrasi Jurusan Administrasi Niaga',
                'jumlah_lantai'   => '3',
                'ruangan_singkat' => 'Ruang Kuliah/Kelas, Ruang Jurusan & Administrasi, Ruang Dosen, Lab/Ruang Praktik, Ruang Rapat',
                'latitude'        => -6.8734484,
                'longitude'       => 107.5738769,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung BB (LABBIS)',
                'fungsi_lokasi'   => 'Unit bisnis, ritel & pelatihan kompetensi',
                'jumlah_lantai'   => 'Tidak tercatat',
                'ruangan_singkat' => 'Minimarket LABBIS, Café LABBIS, LABBIS Buku, Ruang Pelatihan Kompetensi',
                'latitude'        => -6.8732623,
                'longitude'       => 107.5741504,
            ],
            [
                'tipe_lokasi'     => 'Fasilitas Ibadah',
                'nama_lokasi'     => 'Masjid Luqmanul Hakim',
                'fungsi_lokasi'   => 'Ibadah & kegiatan keagamaan kampus',
                'jumlah_lantai'   => '2',
                'ruangan_singkat' => 'Ruang Ibadah Utama (Putra & Putri), Pojok Baca & Dzikir, Tempat Wudu, Selasar, Sekretariat DKM',
                'latitude'        => -6.8729153,
                'longitude'       => 107.5745206,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Student Center',
                'fungsi_lokasi'   => 'Aktivitas organisasi & UKM mahasiswa',
                'jumlah_lantai'   => '2',
                'ruangan_singkat' => 'Ruang Organisasi/UKM (Lantai 1 & 2), Area Penunjang & Sanitasi',
                'latitude'        => -6.8735924,
                'longitude'       => 107.5733887,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung Teknik Aeronautika',
                'fungsi_lokasi'   => 'Praktikum & workshop Teknik Aeronautika',
                'jumlah_lantai'   => '1',
                'ruangan_singkat' => 'Hanggar Pesawat, Lab Aerodinamika, Workshop Komposit, Ruang Kuliah, Studio Gambar/CAD, Tool Crib',
                'latitude'        => -6.8732451,
                'longitude'       => 107.5729005,
            ],
            [
                'tipe_lokasi'     => 'Fasilitas Umum',
                'nama_lokasi'     => 'Pujasera',
                'fungsi_lokasi'   => 'Pusat kuliner & area makan civitas',
                'jumlah_lantai'   => 'Tidak tercatat',
                'ruangan_singkat' => 'Kios/Tenant Kuliner, Dining Hall, Titik Kasir/Pembayaran, Area Cuci Tangan',
                'latitude'        => -6.8736341,
                'longitude'       => 107.5725895,
            ],
            [
                'tipe_lokasi'     => 'Fasilitas Pendukung',
                'nama_lokasi'     => 'Tempat Pembuangan Sampah (TPS)',
                'fungsi_lokasi'   => 'Penerimaan, pemilahan & penampungan sampah',
                'jumlah_lantai'   => 'Tidak tercatat',
                'ruangan_singkat' => 'Area Penerimaan, Sortasi/Pemilahan, Zona Penampungan Sementara, Akses Kendaraan',
                'latitude'        => -6.8735865,
                'longitude'       => 107.5722730,
            ],
            [
                'tipe_lokasi'     => 'Sarana Olahraga',
                'nama_lokasi'     => 'Lapangan Indoor Futsal',
                'fungsi_lokasi'   => 'Sarana olahraga futsal kampus',
                'jumlah_lantai'   => 'Tidak tercatat',
                'ruangan_singkat' => 'Lapangan Futsal Indoor, Area Pendukung',
                'latitude'        => -6.8737414,
                'longitude'       => 107.5737535,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung Teknik Kimia',
                'fungsi_lokasi'   => 'Perkuliahan & laboratorium Teknik Kimia',
                'jumlah_lantai'   => '2',
                'ruangan_singkat' => 'Ruang Kuliah & Rapat, Lab OTK, Lab Satuan Proses, Lab Pilot Plant, Lab Kimia Fisika, Lab Bioproses, Lab Teknologi Pangan',
                'latitude'        => -6.8701788,
                'longitude'       => 107.5736248,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung Teknik Sipil',
                'fungsi_lokasi'   => 'Perkuliahan, administrasi & lab Teknik Sipil',
                'jumlah_lantai'   => '3',
                'ruangan_singkat' => '16 Ruang Kuliah, Ruang Staf & Administrasi, Lab Mekanika Tanah, Uji Bahan, Simulasi Teknik, Hidrolika, Surveying, Komputasi, Beton, Kayu, Baja, Plumbing',
                'latitude'        => -6.8726319,
                'longitude'       => 107.5721819,
            ],
            [
                'tipe_lokasi'     => 'Area Parkir',
                'nama_lokasi'     => 'Parkiran (Umum)',
                'fungsi_lokasi'   => 'Kantong parkir kendaraan umum di area kampus',
                'jumlah_lantai'   => 'Tidak tercatat',
                'ruangan_singkat' => 'Kantong Parkir Administrasi, Kantong Parkir Jurusan/Lab, Akses Keamanan',
                'latitude'        => -6.8717613,
                'longitude'       => 107.5732761,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung Teknik Tata Udara',
                'fungsi_lokasi'   => 'Laboratorium refrigerasi & tata udara',
                'jumlah_lantai'   => '2',
                'ruangan_singkat' => 'Lab Refrigerasi Dasar & Terapan, Lab Tata Udara, Lab RHVAC, ACTC Sistem CO2, Lab RPL',
                'latitude'        => -6.8727932,
                'longitude'       => 107.5714791,
            ],
            [
                'tipe_lokasi'     => 'Laboratorium',
                'nama_lokasi'     => 'Lab Perancangan Mesin',
                'fungsi_lokasi'   => 'Perancangan CAD/CAE & prototyping mesin',
                'jumlah_lantai'   => '1',
                'ruangan_singkat' => 'Ruang Utama Lab CAD/CAE, Prototyping, Ruang Instruktur/Laboran, Display & Penyimpanan Alat',
                'latitude'        => -6.8721319,
                'longitude'       => 107.5716399,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung Lab Energi Terbarukan',
                'fungsi_lokasi'   => 'Perlu verifikasi ulang (duplikat teks Lab Perancangan Mesin)',
                'jumlah_lantai'   => '2',
                'ruangan_singkat' => 'Perlu verifikasi ulang (duplikat dari Lab Perancangan Mesin)',
                'latitude'        => -6.8718028,
                'longitude'       => 107.5719887,
            ],
            [
                'tipe_lokasi'     => 'Hunian',
                'nama_lokasi'     => 'Asrama Mahasiswa',
                'fungsi_lokasi'   => 'Hunian & pembinaan mahasiswa',
                'jumlah_lantai'   => '3',
                'ruangan_singkat' => 'Blok/Unit Hunian Kamar, Kamar Mandi Bersama, Ruang Komunal/Belajar, Kantor Pengelola/Pos Jaga, Parkir',
                'latitude'        => -6.8722771,
                'longitude'       => 107.5708462,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung C',
                'fungsi_lokasi'   => 'Ruang kelas teori & penunjang akademik',
                'jumlah_lantai'   => '2',
                'ruangan_singkat' => 'Ruang Kelas/Teori, Ruang Penunjang Akademik, Sirkulasi',
                'latitude'        => -6.8714051,
                'longitude'       => 107.5717957,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung Lab Elektronika',
                'fungsi_lokasi'   => 'Praktikum elektronika, mikroprosesor & kontrol',
                'jumlah_lantai'   => '1',
                'ruangan_singkat' => 'Lab Elektronika Analog & Digital, Lab Mikroprosesor, Produksi Elektronika, Pemrograman Komputer, Kontrol & Instrumentasi',
                'latitude'        => -6.8721167,
                'longitude'       => 107.5723051,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung Lab Teknik Konversi Energi',
                'fungsi_lokasi'   => 'Praktikum konversi energi & kimia terapan',
                'jumlah_lantai'   => '1',
                'ruangan_singkat' => 'Zona Atas, Bay Lab Praktik, Lab Kimia Terapan & Analisis, Panel & Instrumentasi',
                'latitude'        => -6.8717744,
                'longitude'       => 107.5724822,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung Konversi Energi dan Teknik Mesin',
                'fungsi_lokasi'   => 'Kompleks Jurusan Konversi Energi & Teknik Mesin',
                'jumlah_lantai'   => '3',
                'ruangan_singkat' => 'Kompleks Teknik Konversi Energi, Kompleks Teknik Mesin, Sirkulasi & Utilitas',
                'latitude'        => -6.8713389,
                'longitude'       => 107.5724446,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung Merah',
                'fungsi_lokasi'   => 'Layanan administrasi, keuangan & kemahasiswaan',
                'jumlah_lantai'   => '1',
                'ruangan_singkat' => 'Bangunan Layanan Administrasi, Keuangan, Akuntansi & Kemahasiswaan',
                'latitude'        => -6.8722214,
                'longitude'       => 107.5729221,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung H',
                'fungsi_lokasi'   => 'Perpustakaan pusat, ruang diskusi & aula',
                'jumlah_lantai'   => '5',
                'ruangan_singkat' => 'Perpustakaan Pusat (Lt.1), Kuliah/Diskusi (Lt.4), Aula Gedung H (Lt.5)',
                'latitude'        => -6.8715313,
                'longitude'       => 107.5730508,
            ],
            [
                'tipe_lokasi'     => 'Fasilitas Umum',
                'nama_lokasi'     => 'KWP',
                'fungsi_lokasi'   => 'Minimarket kampus',
                'jumlah_lantai'   => '1',
                'ruangan_singkat' => 'Minimarket',
                'latitude'        => -6.8713813,
                'longitude'       => 107.5737606,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung A',
                'fungsi_lokasi'   => 'Ruang kelas & kuliah',
                'jumlah_lantai'   => '3',
                'ruangan_singkat' => 'Ruang Kelas/Kuliah Lt.1-3 (termasuk arsip kode A 101)',
                'latitude'        => -6.8711704,
                'longitude'       => 107.5730884,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung E (Jurusan Akuntansi)',
                'fungsi_lokasi'   => 'Perkuliahan & lab Jurusan Akuntansi',
                'jumlah_lantai'   => '3',
                'ruangan_singkat' => 'Ruang Kelas, Lab Praktik Akuntansi, Ruang Administrasi & Pimpinan, Ruang Dosen',
                'latitude'        => -6.8709088,
                'longitude'       => 107.5737802,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung F',
                'fungsi_lokasi'   => 'Ruang kuliah teori & ujian',
                'jumlah_lantai'   => '3',
                'ruangan_singkat' => 'Ruang Kelas/Teori, Ruang Ujian/Tes, Ruang Transit/Persiapan Pengajar, Toilet',
                'latitude'        => -6.8705678,
                'longitude'       => 107.5733888,
            ],
            [
                'tipe_lokasi'     => 'Area Parkir',
                'nama_lokasi'     => 'Parkiran Mahasiswa',
                'fungsi_lokasi'   => 'Parkir kendaraan roda dua & roda empat mahasiswa',
                'jumlah_lantai'   => '5',
                'ruangan_singkat' => 'Lantai/Dek Parkir Terbuka (Roda 2), Area Basement (Roda 4), Ruang Teknis',
                'latitude'        => -6.8705842,
                'longitude'       => 107.5740754,
            ],
            [
                'tipe_lokasi'     => 'Sarana Olahraga',
                'nama_lokasi'     => 'Lapangan Sarana Olahraga',
                'fungsi_lokasi'   => 'Belum ada rincian',
                'jumlah_lantai'   => 'Tidak tercatat',
                'ruangan_singkat' => 'Belum ada rincian',
                'latitude'        => -6.8709158,
                'longitude'       => 107.5718546,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung Jurusan Teknik Komputer dan Informatika',
                'fungsi_lokasi'   => 'Administrasi, kuliah & lab JTK',
                'jumlah_lantai'   => '2',
                'ruangan_singkat' => 'Ruang Administrasi & Pimpinan, Ruang Dosen & Rapat, Ruang Kuliah (area D), Lab Komputasi',
                'latitude'        => -6.8704238,
                'longitude'       => 107.5719190,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung Jurusan Bahasa Inggris',
                'fungsi_lokasi'   => 'Perkuliahan & lab bahasa Jurusan Bahasa Inggris',
                'jumlah_lantai'   => '1',
                'ruangan_singkat' => 'Ruang Kelas/Teori, Lab Bahasa/Multimedia, Ruang Administrasi, Ruang Dosen',
                'latitude'        => -6.8704883,
                'longitude'       => 107.5726163,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung Putih Jurusan Teknik Kimia',
                'fungsi_lokasi'   => 'Rapat & pendukung Jurusan Teknik Kimia',
                'jumlah_lantai'   => '3',
                'ruangan_singkat' => 'Ruang Rapat (Lt.1); fasilitas lain belum terpetakan',
                'latitude'        => -6.8701959,
                'longitude'       => 107.5731849,
            ],
            [
                'tipe_lokasi'     => 'Laboratorium',
                'nama_lokasi'     => 'Lab Kayu Teknik Sipil',
                'fungsi_lokasi'   => 'Fabrikasi kayu & perancah Teknik Sipil',
                'jumlah_lantai'   => '1',
                'ruangan_singkat' => 'Area Kerja/Fabrikasi Kayu, Penyimpanan Material & Alat, Ruang Instruktur/Teknisi, Utilitas',
                'latitude'        => -6.8697431,
                'longitude'       => 107.5732493,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung Laboratorium Teknik Sipil',
                'fungsi_lokasi'   => '10 laboratorium & bengkel praktik Teknik Sipil',
                'jumlah_lantai'   => '1',
                'ruangan_singkat' => 'Mekanika Tanah, Uji Bahan, Simulasi Teknik, Hidrolika, Surveying, Komputasi, Beton, Kayu, Baja, Plumbing',
                'latitude'        => -6.8695680,
                'longitude'       => 107.5736837,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung Lab Perawatan dan Permesinan',
                'fungsi_lokasi'   => 'Bengkel CNC, fabrikasi, perawatan & mekatronik',
                'jumlah_lantai'   => '1',
                'ruangan_singkat' => 'CNC, Fabrikasi & Pengelasan, Pneumatik/Hidrolik & Mekatronik, Metalurgi, Fluida-Thermal & Otomotif',
                'latitude'        => -6.8694294,
                'longitude'       => 107.5724285,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung Teknik Telekomunikasi',
                'fungsi_lokasi'   => 'Praktikum & kuliah Teknik Telekomunikasi',
                'jumlah_lantai'   => '1',
                'ruangan_singkat' => 'Lab Telekomunikasi, Ruang Kelas/Teori, Ruang Administrasi, Ruang Dosen & Sidang',
                'latitude'        => -6.8697794,
                'longitude'       => 107.5719994,
            ],
            [
                'tipe_lokasi'     => 'Laboratorium',
                'nama_lokasi'     => 'Lab Teknik Listrik',
                'fungsi_lokasi'   => '6 laboratorium ketenagalistrikan',
                'jumlah_lantai'   => '1',
                'ruangan_singkat' => 'Mesin Listrik, Pengukuran Sistem Tenaga, Otomasi, Instalasi Listrik, Perawatan, Distribusi',
                'latitude'        => -6.8701050,
                'longitude'       => 107.5720047,
            ],
            [
                'tipe_lokasi'     => 'Gedung',
                'nama_lokasi'     => 'Gedung UPT PLC',
                'fungsi_lokasi'   => 'Workshop teknis & koordinasi UPT PLC',
                'jumlah_lantai'   => '4',
                'ruangan_singkat' => 'Workshop Teknis, Ruang Administrasi, Ruang Instruktur/Teknisi, Gudang Alat, Utilitas',
                'latitude'        => -6.8699177,
                'longitude'       => 107.5726055,
            ],
            [
                'tipe_lokasi'     => 'Sarana Olahraga',
                'nama_lokasi'     => 'Woodball',
                'fungsi_lokasi'   => 'Data lantai & fasilitas kosong',
                'jumlah_lantai'   => 'Tidak tercatat',
                'ruangan_singkat' => 'Belum tercatat',
                'latitude'        => -6.8698652,
                'longitude'       => 107.5740914,
            ],
            [
                'tipe_lokasi'     => 'Taman',
                'nama_lokasi'     => 'Taman Eco',
                'fungsi_lokasi'   => 'Data lantai & fasilitas kosong',
                'jumlah_lantai'   => 'Tidak tercatat',
                'ruangan_singkat' => 'Belum tercatat',
                'latitude'        => -6.8713189,
                'longitude'       => 107.5731337,
            ],
            [
                'tipe_lokasi'     => 'Taman',
                'nama_lokasi'     => 'Taman Ikasi',
                'fungsi_lokasi'   => 'Data lantai & fasilitas kosong',
                'jumlah_lantai'   => 'Tidak tercatat',
                'ruangan_singkat' => 'Belum tercatat',
                'latitude'        => -6.8727776,
                'longitude'       => 107.5729381,
            ],
            [
                'tipe_lokasi'     => 'Taman',
                'nama_lokasi'     => 'Taman Pujasera',
                'fungsi_lokasi'   => 'Data lantai & fasilitas kosong',
                'jumlah_lantai'   => 'Tidak tercatat',
                'ruangan_singkat' => 'Belum tercatat',
                'latitude'        => -6.8735705,
                'longitude'       => 107.5730776,
            ],
            [
                'tipe_lokasi'     => 'Taman',
                'nama_lokasi'     => 'Taman Administrasi Niaga',
                'fungsi_lokasi'   => 'Data lantai & fasilitas kosong',
                'jumlah_lantai'   => 'Tidak tercatat',
                'ruangan_singkat' => 'Belum tercatat',
                'latitude'        => -6.8731401,
                'longitude'       => 107.5738447,
            ],
            [
                'tipe_lokasi'     => 'Fasilitas Umum',
                'nama_lokasi'     => 'BNI',
                'fungsi_lokasi'   => 'Data lantai & fasilitas kosong',
                'jumlah_lantai'   => 'Tidak tercatat',
                'ruangan_singkat' => 'Belum tercatat',
                'latitude'        => -6.8724153,
                'longitude'       => 107.5746598,
            ],
        ];

        $this->db->transStart();

        // Pastikan label hasil pemetaan ada di data_master agar konsisten lintas tabel
        $usedLabels = [];
        foreach ($items as &$item) {
            $item['tipe_lokasi'] = $resolveTipeLokasi((string) $item['tipe_lokasi']);
            $usedLabels[mb_strtolower($item['tipe_lokasi'])] = $item['tipe_lokasi'];
        }
        unset($item);

        $existingMaster = $this->db->table('data_master')
            ->select('label')
            ->where('kategori', 'tipe_lokasi')
            ->get()
            ->getResultArray();
        $existingKeys = [];
        foreach ($existingMaster as $er) {
            $existingKeys[mb_strtolower(trim((string) $er['label']))] = true;
        }

        $maxRow = $this->db->table('data_master')
            ->selectMax('urutan')
            ->where('kategori', 'tipe_lokasi')
            ->get()
            ->getRowArray();
        $nextUrutan = (int) ($maxRow['urutan'] ?? 0) + 1;

        foreach ($usedLabels as $key => $label) {
            if (! isset($existingKeys[$key])) {
                $this->db->table('data_master')->insert([
                    'kategori'   => 'tipe_lokasi',
                    'parent_id'  => null,
                    'label'      => $label,
                    'urutan'     => $nextUrutan++,
                    'is_aktif'   => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        foreach ($items as $item) {
            $model->upsertByNama($item);
        }

        $this->db->transComplete();
    }
}