<?php

namespace App\Controllers\KepalaUnit;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PengesahanLaporanModel;
use App\Models\LaporanModel;
use App\Models\TanggapanLaporanModel;

class KepalaUnitController extends BaseController
{
    protected PengesahanLaporanModel $pengesahanLaporan;
    protected LaporanModel $laporan;
    protected TanggapanLaporanModel $tanggapanLaporan;
    protected $data;

    public function __construct()
    {
        $this->laporan = new LaporanModel();
        $this->tanggapanLaporan = new TanggapanLaporanModel();
        $this->pengesahanLaporan = new PengesahanLaporanModel();

        $reports = $this->laporan->getLaporanByAny();

        $this->data = [
            'menunggu pengesahan' => [],
            'tindak lanjut'       => [],
            'selesai'             => [],
        ];

        foreach ($reports as $report) {
            $laporanId = (int) ($report['id'] ?? 0);
            if ($laporanId <= 0) {
                continue;
            }

            $status = $report['status'] ?? 'lainnya';

            $tanggapan = $this->tanggapanLaporan->getByLaporanId($laporanId);
            $pengesahanRows = $this->pengesahanLaporan->getByLaporanId($laporanId);
            $pengesahanTigaRow = array_slice($pengesahanRows, 0, 3);
            while (count($pengesahanTigaRow) < 3) {
                $pengesahanTigaRow[] = null;
            }

            if (!isset($data[$status])) {
                $data[$status] = [];
            }

            $this->data[$status][] = [
                'laporan'    => $report,
                'tanggapan'  => $tanggapan,
                'pengesahan' => $pengesahanTigaRow,
            ];
        }
    }
    public function index()
    {
        $menungguPengesahan = $this->laporan->getLaporanByAny(['status' => 'menunggu pengesahan']);
        $hariIni = $this->laporan->getLaporanByAny(['date' => date('Y-m-d'), 'status' => 'menunggu pengesahan']);
        $kemarin = $this->laporan->getLaporanByAny(['date' => date('Y-m-d', strtotime('-1 day')), 'status' => 'menunggu pengesahan']);

        $data['laporan'] = [
            'semua' => $menungguPengesahan,
            'hariIni' => $hariIni,
            'kemarin' => $kemarin,
        ];

        return view('KepalaUnit/dashboard', $data);
    }

    public function riwayat()
    {
        return view('KepalaUnit/riwayat', ['data' => $this->data['selesai']]);
    }

    public function detail(int $laporan_id)
    {
        $laporan = $this->laporan->getLaporanByAny(['laporan_id' => $laporan_id]);
        $tanggapan = $this->tanggapanLaporan->getByLaporanId($laporan_id);
        $pengesahan = $this->pengesahanLaporan->getByLaporanId($laporan_id);

        $data = [
            'laporan' => $laporan,
            'tanggapan' => $tanggapan,
            'pengesahan' => $pengesahan
        ];

        return view('KepalaUnit/detail', $data);
    }

    public function pengesahan()
    {
        return view('KepalaUnit/pengesahan', ['data' => $this->data['menunggu pengesahan']]);
    }
}
