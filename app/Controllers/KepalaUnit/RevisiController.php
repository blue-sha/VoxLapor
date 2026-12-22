<?php

namespace App\Controllers\KepalaUnit;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\TanggapanLaporanModel;


class RevisiController extends BaseController
{
    public function revisi(int $laporan_id)
    {
        $model = new \App\Models\TanggapanLaporanModel();
        $revisi = $this->request->getPost('revisi');

        $tanggapan = $model->getByLaporanId($laporan_id);
        if (! $tanggapan) {
            return redirect()->back()->with('error', 'Data tanggapan tidak ditemukan.');
        }

        // Aman untuk array maupun object
        $tanggapanId = is_array($tanggapan) ? $tanggapan['id'] : $tanggapan->id;

        $data = [
            'catatan_revisi' => $revisi,
        ];

        if (! $model->update($tanggapanId, $data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->back()->with('success', 'Catatan revisi berhasil disimpan.');
    }
}
