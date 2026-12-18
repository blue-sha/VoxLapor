<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\LaporanModel;
use App\Models\TanggapanLaporanModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class LaporanController extends BaseController
{
    public function index()
    {
        return view('User/Lapor');
    }

    public function simpan()
    {
        $laporanModel = new LaporanModel();
        $userId       = user_id();
        $noLapor      = $laporanModel->generateNomorLaporan();

        $jabatan = $this->request->getPost('jabatan');
        if ($jabatan === 'lainnya') {
            $jabatan = $this->request->getPost('jabatanLainnya');
        }

        $objek = $this->request->getPost('objekFasil');
        if ($objek === 'lainnya') {
            $objek = $this->request->getPost('objekFasilLainnya');
        }

        $dampak = $this->request->getPost('dampak');
        if ($dampak === 'lainnya') {
            $dampak = $this->request->getPost('DampaknyaLainnya');
        }

        // Upload foto (opsional)
        $namaFoto = null;
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && ! $foto->hasMoved()) {
            $namaFoto = $foto->getRandomName();
            $foto->move(FCPATH . 'uploads/laporan', $namaFoto);
        }

        // Simpan tanda tangan (opsional / jika ada)
        $namaTtd = null;
        $ttdBase64 = (string) $this->request->getPost('ttdData');
        if ($ttdBase64 !== '' && preg_match('/^data:image\/png;base64,/', $ttdBase64)) {
            $commaPos  = strpos($ttdBase64, ',');
            $rawBase64 = $commaPos !== false ? substr($ttdBase64, $commaPos + 1) : '';
            $rawBase64 = str_replace(' ', '+', $rawBase64);
            $decoded   = base64_decode($rawBase64, true);

            if ($decoded !== false && strlen($decoded) > 0 && strncmp($decoded, "\x89PNG\r\n\x1a\n", 8) === 0) {
                $ttdDir        = 'uploads/tanda_tangan/user/';
                $ttdUploadPath = FCPATH . $ttdDir;

                if (! is_dir($ttdUploadPath) && ! mkdir($ttdUploadPath, 0775, true) && ! is_dir($ttdUploadPath)) {
                    return redirect()->to('user/lapor')->withInput()->with('error', 'Gagal membuat folder tanda tangan.');
                }

                $namaTtd = 'ttd_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.png';
                if (file_put_contents($ttdUploadPath . $namaTtd, $decoded) === false) {
                    return redirect()->to('user/lapor')->withInput()->with('error', 'Gagal menyimpan tanda tangan.');
                }
                // Dihapus: return redirect() sebelumnya ada di sini sehingga insert() tidak pernah jalan
            }
        }

        $inserted = $laporanModel->insert([
            'nama_pelapor'      => $this->request->getPost('namaPelapor'),
            'no_identitas'      => $this->request->getPost('noIdentitas'),
            'nomor_laporan'     => $noLapor,
            'jabatan'           => $jabatan,
            'unit_program'      => $this->request->getPost('unitProgram'),
            'kontak'            => $this->request->getPost('telEmail'),
            'tanggal_laporan'   => $this->request->getPost('tanggalLaporan'),
            'gedung'            => $this->request->getPost('gedung'),
            'lantai'            => $this->request->getPost('lantai'),
            'ruangan'           => $this->request->getPost('ruanganLab'),
            'objek'             => $objek,
            'keluhan'           => $this->request->getPost('keluhan'),
            'tanggal_ditemukan' => $this->request->getPost('tanggaldi'),
            'dampak'            => $dampak,
            'prioritas'         => $this->request->getPost('prioritas'),
            'foto'              => $namaFoto,
            'tanda_tangan'      => $namaTtd,
            'user_id'           => $userId,
        ]);

        if (! $inserted) {
            return redirect()->to('user/lapor')
                ->withInput()
                ->with('error', 'Gagal menyimpan laporan.')
                ->with('errors', $laporanModel->errors());
        }

        return redirect()->to('user/lapor')->with('pesan', 'laporan berhasil terkirim');
    }


    public function detail($id = null)
    {
        $id = (int) session()->get('detail_laporan_id');
        if ($id === 0) {
            return redirect()->to('user/dashboard');
        }

        $laporan = (new LaporanModel())->find($id);
        if (! $laporan || (int) $laporan['user_id'] !== (int) user_id()) {
            throw PageNotFoundException::forPageNotFound();
        }

        $laporanModel = new LaporanModel();
        $laporan = $laporanModel->find($id);

        $tanggapan = (new TanggapanLaporanModel())
            ->where('laporan_id', $id)
            ->first();

        $data = [
            'title'   => 'Detail Laporan',
            'laporan' => $laporan,
            'tanggapan' => $tanggapan,
        ];

        return view('User/detail', $data);
    }
    public function hide()
    {
        $id = (int) $this->request->getPost('id');

        $laporan = (new LaporanModel())->find($id);
        if (! $laporan || (int) $laporan['user_id'] !== (int) user_id()) {
            throw PageNotFoundException::forPageNotFound();
        }

        session()->set('detail_laporan_id', $id);
        return redirect()->to('user/detail');
    }
}
