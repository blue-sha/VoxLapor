<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LaporanModel;
use App\Models\TanggapanLaporanModel;
use App\Models\PengesahanLaporanModel;
use App\Models\FotoDokumentasi;

class AdminController extends BaseController
{
    protected LaporanModel $laporanModel;
    protected TanggapanLaporanModel $tanggapanLaporanModel;
    protected PengesahanLaporanModel $pengesahanLaporanModel;
    protected FotoDokumentasi $fotoDokumentasiModel;
    public function __construct()
    {
        $this->laporanModel = new LaporanModel();
        $this->tanggapanLaporanModel = new TanggapanLaporanModel();
        $this->pengesahanLaporanModel = new PengesahanLaporanModel();
        $this->fotoDokumentasiModel = new FotoDokumentasi();
    }

    public function index()
    {
        $laporan = $this->laporanModel->getLaporanByAny();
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
            'laporan' => $laporan,
            'total' => $total ?? 0,
            'totalDiproses' => $rekapStatus['diproses'] ?? 0,
            'totalMenunggu' => $rekapStatus['menunggu'] ?? 0,
            'totalSelesai' => $rekapStatus['selesai'] ?? 0,
            'totalTindakLanjut' => $rekapStatus['tindak lanjut'] ?? 0,
            'totalMenungguPengesahan' => $rekapStatus['menunggu pengesahan'] ?? 0,
            'totalDitolak' => $rekapStatus['ditolak'] ?? 0
        ]);
    }

    public function detail(int $laporan_id)
    {
        $laporan    = $this->laporanModel->getLaporanByAny(['laporan_id' => $laporan_id]);
        $tanggapan  = $this->tanggapanLaporanModel->getByLaporanId($laporan_id);
        $pengesahan = $this->pengesahanLaporanModel->getByLaporanId($laporan_id);

        $laporanFoto = $this->fotoDokumentasiModel->getFotoById($laporan_id, null, 'keluhan');

        $tanggapanId   = (is_array($tanggapan) && ! empty($tanggapan['id'])) ? (int) $tanggapan['id'] : null;
        $tanggapanFoto = $tanggapanId !== null
            ? $this->fotoDokumentasiModel->getFotoById(null, $tanggapanId, 'perbaikan')
            : [];

        $data = [
            'laporan' => $laporan,
            'tanggapan' => $tanggapan,
            'pengesahan' => $pengesahan,
            'laporanFoto' => $laporanFoto,
            'tanggapanFoto' => $tanggapanFoto,
        ];
        return view('admin/detailadmin', $data);
    }
}
