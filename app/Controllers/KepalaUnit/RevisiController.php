<?php

namespace App\Controllers\KepalaUnit;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\TanggapanLaporanModel;
use App\Models\LaporanModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class RevisiController extends BaseController
{
    public function revisi(int $laporan_id)
    {
        $db = \Config\Database::connect();
        $modelTanggapan = new TanggapanLaporanModel();
        $revisi = $this->request->getPost('revisi');
        $laporanModel = new LaporanModel();

        $tanggapan = $modelTanggapan->getByLaporanId($laporan_id);
        if (! $tanggapan) {
            return redirect()->back()->with('error', 'Data tanggapan tidak ditemukan.');
        }

        $tanggapanId = is_array($tanggapan) ? $tanggapan['id'] : $tanggapan->id;

        $data = [
            'catatan_revisi' => $revisi,
        ];

        $db->transStart();

        try {
            $laporanModel->updateStatusLaporan($laporan_id, 'tindak lanjut');
            $modelTanggapan->update($tanggapanId, $data);
            $db->transComplete();
        } catch (DatabaseException $e) {
            return redirect()->back()->withInput()->with('errors', $e);
        }

        return redirect()->back()->with('success', 'Catatan revisi berhasil disimpan.');
    }
}
