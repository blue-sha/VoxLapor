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
        return view('User/Lapor', [
            'laporan' => [],
            'isEdit'  => false,
        ]);
    }

    public function edit($id)
    {
        $laporanId = (int) $id;
        $laporan   = (new LaporanModel())->find($laporanId);

        if (! $laporan || (int) ($laporan['user_id'] ?? 0) !== (int) user_id()) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (($laporan['status'] ?? '') !== 'menunggu') {
            return redirect()
                ->to('user/detail');
        }

        session()->set('detail_laporan_id', $laporanId);

        return view('User/Lapor', [
            'laporan' => $laporan,
            'isEdit'  => true,
        ]);
    }

    public function simpan($id = null)
    {
        $laporanModel = new LaporanModel();
        $userId       = (int) user_id();
        $editId       = $id !== null ? (int) $id : 0;
        $isEdit       = $editId > 0;
        $laporanLama  = null;

        if ($isEdit) {
            $laporanLama = $laporanModel->find($editId);
            if (! $laporanLama || (int) ($laporanLama['user_id'] ?? 0) !== $userId) {
                throw PageNotFoundException::forPageNotFound();
            }

            if (($laporanLama['status'] ?? '') !== 'menunggu') {
                return redirect()
                    ->to('user/detail')
                    ->with('error', 'Laporan sudah diproses dan tidak dapat diedit.');
            }
        }

        $jabatan = (string) $this->request->getPost('jabatan');
        if ($jabatan === 'lainnya') {
            $jabatan = (string) $this->request->getPost('jabatanLainnya');
        }

        $objek = (string) $this->request->getPost('objekFasil');
        if ($objek === 'lainnya') {
            $objek = (string) $this->request->getPost('objekFasilLainnya');
        }

        $dampak = (string) $this->request->getPost('dampak');
        if ($dampak === 'lainnya') {
            $dampak = (string) $this->request->getPost('DampaknyaLainnya');
        }

        // Upload foto (opsional)
        $namaFoto = $isEdit ? ($laporanLama['foto'] ?? null) : null;
        $foto     = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && ! $foto->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/laporan/';
            if (! is_dir($uploadDir) && ! mkdir($uploadDir, 0775, true) && ! is_dir($uploadDir)) {
                return redirect()->back()->withInput()->with('error', 'Gagal membuat folder dokumentasi.');
            }

            $namaFoto = $foto->getRandomName();
            $foto->move($uploadDir, $namaFoto);

            if ($isEdit && ! empty($laporanLama['foto'])) {
                $oldFoto = $uploadDir . basename((string) $laporanLama['foto']);
                if (is_file($oldFoto)) {
                    @unlink($oldFoto);
                }
            }
        }

        // Tanda tangan (opsional saat edit bila tidak digambar ulang)
        $namaTtd   = $isEdit ? ($laporanLama['tanda_tangan'] ?? null) : null;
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
                    return redirect()->back()->withInput()->with('error', 'Gagal membuat folder tanda tangan.');
                }

                $newTtdName = 'ttd_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.png';
                if (file_put_contents($ttdUploadPath . $newTtdName, $decoded) === false) {
                    return redirect()->back()->withInput()->with('error', 'Gagal menyimpan tanda tangan.');
                }

                if ($isEdit && ! empty($laporanLama['tanda_tangan'])) {
                    $oldTtd = $ttdUploadPath . basename((string) $laporanLama['tanda_tangan']);
                    if (is_file($oldTtd)) {
                        @unlink($oldTtd);
                    }
                }

                $namaTtd = $newTtdName;
            }
        }

        $data = [
            'nama_pelapor'      => $this->request->getPost('namaPelapor'),
            'no_identitas'      => $this->request->getPost('noIdentitas'),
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
        ];

        if ($isEdit) {
            $laporanModel->update($editId, $data);
            session()->set('detail_laporan_id', $editId);

            return redirect()
                ->to('user/detail')
                ->with('pesan', 'Laporan berhasil diperbarui');
        }

        $data['nomor_laporan'] = $laporanModel->generateNomorLaporan();
        $data['status']        = 'menunggu';
        $laporanModel->insert($data);

        return redirect()
            ->to('user/dashboard')
            ->with('pesan', 'laporan berhasil terkirim');
    }

    public function detail($id = null)
    {
        $laporanId = $id !== null ? (int) $id : (int) session()->get('detail_laporan_id');
        if ($laporanId === 0) {
            return redirect()->to('user/dashboard');
        }

        $laporan = (new LaporanModel())->find($laporanId);
        if (! $laporan || (int) ($laporan['user_id'] ?? 0) !== (int) user_id()) {
            throw PageNotFoundException::forPageNotFound();
        }

        $tanggapan = (new TanggapanLaporanModel())
            ->where('laporan_id', $laporanId)
            ->first();

        return view('User/detail', [
            'title'     => 'Detail Laporan',
            'laporan'   => $laporan,
            'tanggapan' => $tanggapan,
        ]);
    }

    public function hide()
    {
        $id = (int) $this->request->getPost('id');

        $laporan = (new LaporanModel())->find($id);
        if (! $laporan || (int) ($laporan['user_id'] ?? 0) !== (int) user_id()) {
            throw PageNotFoundException::forPageNotFound();
        }

        session()->set('detail_laporan_id', $id);

        return redirect()->to('user/detail');
    }
}
