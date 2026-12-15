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
        $userId = user_id();
        $noLapor = $laporanModel->generateNomorLaporan();
        $jabatan = $this->request->getPost('jabatan');
        if ($jabatan === 'lainnya') $jabatan = $this->request->getPost('jabatanLainnya');

        $objek = $this->request->getPost('objekFasil');
        if ($objek === 'lainnya') $objek = $this->request->getPost('objekFasilLainnya');

        $dampak = $this->request->getPost('dampak');
        if ($dampak === 'lainnya') $dampak = $this->request->getPost('DampaknyaLainnya');

        // Upload foto (opsional)
        $namaFoto = null;
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && ! $foto->hasMoved()) {
            $namaFoto = $foto->getRandomName();
            $foto->move(FCPATH . 'uploads/laporan', $namaFoto);
        }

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

                if (!is_dir($ttdUploadPath) && !mkdir($ttdUploadPath, 0775, true) && !is_dir($ttdUploadPath)) {
                    return redirect()->to('user/lapor')->withInput()->with('error', 'Gagal membuat folder tanda tangan.');
                }

                $namaTtd = 'ttd_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.png';
                if (file_put_contents($ttdUploadPath . $namaTtd, $decoded) === false) {
                    return redirect()->to('user/lapor')->withInput()->with('error', 'Gagal menyimpan tanda tangan.');
                }
            }
        }

        ($laporanModel)->insert([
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

        return redirect()->to('user/lapor')->with('pesan', 'Laporan berhasil dikirim.');
    }

    public function detail($id = null)
    {
        if (!$id) {
            throw PageNotFoundException::forPageNotFound('ID laporan tidak ditemukan.');
        }

        $laporanModel = new LaporanModel();
        $laporan = $laporanModel->find($id);

        if (!$laporan) {
            throw PageNotFoundException::forPageNotFound('Data laporan tidak ditemukan.');
        }

        $data = [
            'title'   => 'Detail Laporan',
            'laporan' => $laporan,
        ];

        return view('User/detail', $data);
    }
public function tanggapan($id)
{
    helper('auth');

    $laporan = (new LaporanModel())
        ->where('id', $id)
        ->where('user_id', user_id())      // hapus baris ini kalau tidak memakai filter user
        ->first();

    if (! $laporan) {
        throw PageNotFoundException::forPageNotFound();
    }

    $tanggapan = (new TanggapanLaporanModel())
        ->where('laporan_id', $laporan['id'])
        ->orderBy('id', 'DESC')
        ->first();

    return view('User/tanggapan', [
        'laporan'   => $laporan,
        'tanggapan' => $tanggapan,
    ]);
}
}