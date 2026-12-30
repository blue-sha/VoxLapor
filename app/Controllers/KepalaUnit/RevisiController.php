<?php

namespace App\Controllers\KepalaUnit;

use App\Controllers\BaseController;
use App\Models\LaporanModel;
use App\Models\TanggapanLaporanModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class RevisiController extends BaseController
{
    public function revisi(int $laporan_id)
    {
        $db             = \Config\Database::connect();
        $modelTanggapan = new TanggapanLaporanModel();
        $laporanModel   = new LaporanModel();
        $revisi         = trim((string) $this->request->getPost('revisi'));

        if ($revisi === '') {
            return redirect()->back()->withInput()->with('error', 'Catatan revisi wajib diisi.');
        }

        $tanggapan = $modelTanggapan->getByLaporanId($laporan_id);
        if (! $tanggapan) {
            return redirect()->back()->with('error', 'Data tanggapan tidak ditemukan.');
        }

        $tanggapanId = is_array($tanggapan) ? (int) $tanggapan['id'] : (int) $tanggapan->id;

        $data = [
            'catatan_revisi'         => $revisi,
            'status_revisi'          => 'menunggu',
            'jawaban_revisi'         => null,
            'tanggal_jawaban_revisi' => null,
        ];

        $db->transStart();

        try {
            $laporanModel->updateStatusLaporan($laporan_id, 'tindak lanjut');
            $modelTanggapan->update($tanggapanId, $data);
            $db->transComplete();

            if ($db->transStatus() === false) {
                return redirect()->back()->withInput()->with('error', 'Gagal menyimpan catatan revisi.');
            }
        } catch (DatabaseException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Catatan revisi berhasil disimpan.');
    }
}
