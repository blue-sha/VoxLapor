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

    public function __construct()
    {
        $this->laporan = new LaporanModel();
        $this->tanggapanLaporan = new TanggapanLaporanModel();
        $this->pengesahanLaporan = new PengesahanLaporanModel();
    }
    public function index()
    {
        $menungguPengesahan = $this->laporan->getLaporanByAny(['status' => 'menunggu pengesahan']);
        $selesai = $this->laporan->getLaporanByAny(['status' => 'selesai']);
        $tindakLanjut = $this->laporan->getLaporanByAny(['status' => 'tindak lanjut']);


        $laporanWithStatus = [
            'selesai' => $selesai,
            'menungguPengesahan' => $menungguPengesahan,
            'tindakLanjut' => $tindakLanjut,
        ];

        return view('KepalaUnit/dashboard', ['laporan' => $laporanWithStatus]);
    }

    public function riwayat()
    {
        $reports = $this->laporan->getLaporanByAny();

        $data = [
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

            $data[$status][] = [
                'laporan'    => $report,
                'tanggapan'  => $tanggapan,
                'pengesahan' => $pengesahanTigaRow,
            ];
        }
        return view('KepalaUnit/riwayat', ['allData' => $data]);
    }
}
