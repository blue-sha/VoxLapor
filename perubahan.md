Perubahan pada hari kamis 10 desember 2026

1. Views/User/Dashboard.php : melakukan beberapa pengembangan pada tampilan dashboard terutama untuk Filter riwayat, dan Daftar riwayat Pengaduan. 
2. Views/User/detail.php : membuat tampilan untuk menu detail di user.
3. Views/User/Lapor.php : melakukan perubahan untuk sturktur tataletak pada beberapa kotak agar menyerupai desain.
4. Views/Petugas/Dashboard.php : melakukan perbaikan di area sambuatan-hero.
5. views/layout/navbar/ : menambahkan beberapa file baru yang berfungsi untuk memisahkan navbar sesuai dengan role.
6. app/Controllers/Petugas/PetugasController.php : menambahkan public function baru yang berfungsi untuk petugas/Dashboard.php mengambil data laporan pada bulan tertentu, sehingga statistik dapat berfungsi

public function dashboard()
    {
        $now = new \DateTimeImmutable('first day of this month');
        $bulanAktif = filter_var($this->request->getGet('bulan'), FILTER_VALIDATE_INT);
        $tahunAktif = filter_var($this->request->getGet('tahun'), FILTER_VALIDATE_INT);
        $tahunSekarang = (int) $now->format('Y');

        if ($bulanAktif === false || $bulanAktif < 1 || $bulanAktif > 12) {
            $bulanAktif = (int) $now->format('n');
        }

        if ($tahunAktif === false || $tahunAktif < 2000 || $tahunAktif > $tahunSekarang + 1) {
            $tahunAktif = $tahunSekarang;
        }

        $bulanTerpilih = new \DateTimeImmutable(sprintf('%04d-%02d-01', $tahunAktif, $bulanAktif));
        $awalBulan = $bulanTerpilih->format('Y-m-d 00:00:00');
        $awalBulanBerikutnya = $bulanTerpilih->modify('+1 month')->format('Y-m-d 00:00:00');
        $daftarBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $jumlahBulanan = (new LaporanModel())
            ->where('created_at >=', $awalBulan)
            ->where('created_at <', $awalBulanBerikutnya)
            ->countAllResults();

        $warnaKategori = ['#1304E3', '#FD8301', '#3F8968', '#B62624', '#542EBA'];
        $kategoriRows = db_connect()->table('laporan')
            ->select('objek, COUNT(*) AS jumlah', false)
            ->where('created_at >=', $awalBulan)
            ->where('created_at <', $awalBulanBerikutnya)
            ->groupBy('objek')
            ->orderBy('jumlah', 'DESC')
            ->get()
            ->getResultArray();
        $kategoriLaporan = [];

        foreach ($kategoriRows as $index => $row) {
            $jumlahKategori = (int) $row['jumlah'];
            $kategoriLaporan[] = [
                'label' => $row['objek'] ?: 'Lainnya',
                'count' => $jumlahKategori,
                'percentage' => $jumlahBulanan > 0
                    ? (int) round($jumlahKategori / $jumlahBulanan * 100)
                    : 0,
                'color' => $warnaKategori[$index % count($warnaKategori)],
            ];
        }

        $bulanSebelumnya = $bulanTerpilih->modify('-1 month');
        $bulanBerikutnya = $bulanTerpilih->modify('+1 month');

        return view('petugas/dashboard', [
            'total' => (new LaporanModel())->countAllResults(),
            'baru' => (new LaporanModel())->where('status', 'baru')->countAllResults(),
            'bulanAktif' => $bulanAktif,
            'tahunAktif' => $tahunAktif,
            'jumlahBulanan' => $jumlahBulanan,
            'namaBulanAktif' => $daftarBulan[$bulanAktif],
            'daftarBulan' => $daftarBulan,
            'kategoriLaporan' => $kategoriLaporan,
            'urlBulanSebelumnya' => site_url('petugas/dashboard') . '?' . http_build_query([
                'bulan' => (int) $bulanSebelumnya->format('n'),
                'tahun' => (int) $bulanSebelumnya->format('Y'),
            ]),
            'urlBulanBerikutnya' => site_url('petugas/dashboard') . '?' . http_build_query([
                'bulan' => (int) $bulanBerikutnya->format('n'),
                'tahun' => (int) $bulanBerikutnya->format('Y'),
            ]),
        ]);
    }

7. Views/Home.php & views/User : melakukan perubahan serta resposif untuk tampilan handphone
8. Views/Layout/Navbar : Memperbarui tampilan untuk handphone dan menambah responsifitas pada navbar untuk semua role