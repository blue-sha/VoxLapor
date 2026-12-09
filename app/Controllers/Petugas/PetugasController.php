<?php
namespace App\Controllers\Petugas;
use App\Controllers\BaseController;

use App\Models\LaporanModel;

class PetugasController extends BaseController
{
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

    public function keluhan()
    {
        $status = $this->request->getGet('status') ?? 'aktif';
        $model  = new LaporanModel();

        if ($status === 'aktif') {
            $model->where('status !=', 'selesai');
        } elseif ($status !== 'semua') {
            $model->where('status', $status);
        }

        return view('petugas/keluhan', [
            'laporan' => $model->orderBy('created_at', 'DESC')->paginate(10),
            'pager'   => $model->pager,
            'status'  => $status,
        ]);
    }

    public function detail($id)
    {
        $laporan = (new LaporanModel())->find($id);
        if (! $laporan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return view('petugas/detail', ['laporan' => $laporan]);
    }

    public function proses($id)
    {
        (new LaporanModel())->update($id, [
            'status'    => $this->request->getPost('status'),
            'tanggapan' => $this->request->getPost('tanggapan'),
        ]);
        return redirect()->to('/petugas/keluhan')->with('pesan', 'Laporan diperbarui.');
    }

}