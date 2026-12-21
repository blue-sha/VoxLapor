<?php

namespace App\Controllers\KepalaUnit;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PengesahanLaporanModel;
use App\Models\LaporanModel;

class PengesahanController extends BaseController
{
    public function pengesahan(int $laporan_id)
    {
        $model = new PengesahanLaporanModel();
        $laporan = new LaporanModel();
        $data = [
            'nama' => $this->request->getPost('nama'),
            'jabatan' => $this->request->getPost('jabatan'),
            'tanggal' => date('Y-m-d'),
            'tanda_tangan' => $this->request->getPost('ttdData') ?? null,
            'user_id' => user_id(),
        ];

        $laporan->update($laporan_id, ['status' => 'selesai']);
        $model->updatePihakPengesahan($laporan_id, 'kepala_unit', $data);

        return redirect()->to('kepalaunit/pengesahan');
    }
}
