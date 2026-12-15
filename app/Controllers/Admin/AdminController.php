<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LaporanModel;
use App\Models\TanggapanLaporanModel;
use App\Models\PengesahanLaporanModel;

class AdminController extends BaseController
{
    protected LaporanModel $laporanModel;
    protected TanggapanLaporanModel $tanggapanLaporanModel;
    protected PengesahanLaporanModel $pengesahanLaporanModel;
    public function __construct()
    {
        $this->laporanModel = new LaporanModel();
        $this->tanggapanLaporanModel = new TanggapanLaporanModel();
        $this->pengesahanLaporanModel = new PengesahanLaporanModel();
    }

    public function index()
    {
        $laporan = $this->laporanModel->getLaporanByAny();
        $dashboardLaporan = $this->laporanModel->getLaporanByAny(['status' => 'menunggu pengesahan'], 5);
        $total = count($laporan);
        $rekapStatus = [];

        foreach ($laporan as $row) {
            $status = $row['status'] ?? 'tidak_diketahui';

            if (! isset($rekapStatus[$status])) {
                $rekapStatus[$status] = 0;
            }

            $rekapStatus[$status]++;
        }
        return view('admin/dashboard', [
            'username' => user()->username,
            'laporan' => $dashboardLaporan,
            'total' => $total ?? 0,
            'totalDiproses' => $rekapStatus['diproses'] ?? 0,
            'totalMenunggu' => $rekapStatus['menunggu'] ?? 0,
            'totalSelesai' => $rekapStatus['selesai'] ?? 0,
            'totalTindakLanjut' => $rekapStatus['tindak lanjut'] ?? 0,
            'totalMenungguPengesahan' => $rekapStatus['menunggu pengesahan'],
            'totalDitolak' => $rekapStatus['ditolak'] ?? 0
        ]);
    }

    public function detail(int $laporan_id)
    {
        $data = [
            'laporan' => $this->laporanModel->getLaporanByAny(['laporan_id' => $laporan_id]),
            'tanggapanLaporan' => $this->tanggapanLaporanModel->getByLaporanId($laporan_id),
        ];
        return view('admin/detailadmin', $data);
    }
}
