<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\LaporanModel;
use App\Models\TanggapanLaporanModel;
use App\Models\PengesahanLaporanModel;
use CodeIgniter\Database\Database;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Debug\Toolbar\Collectors\Database as CollectorsDatabase;
use CodeIgniter\Exceptions\PageNotFoundException;
use RuntimeException;
use Throwable;

class LaporanController extends BaseController
{
    protected LaporanModel $laporan;
    protected TanggapanLaporanModel $tanggapan;
    protected PengesahanLaporanModel $pengesahan;

    public function __construct()
    {
        $this->laporan = new LaporanModel();
        $this->tanggapan = new TanggapanLaporanModel();
        $this->pengesahan = new PengesahanLaporanModel();
    }

    public function simpan()
    {
        $laporanModel    = $this->laporan;
        $pengesahanModel = $this->pengesahan;
        $db              = $laporanModel->db;

        $userId      = (int) user_id();
        $now         = date('Y-m-d');
        $noLapor     = $laporanModel->generateNomorLaporan();
        $namaPelapor = $this->request->getPost('namaPelapor');

        if ($userId <= 0) {
            return redirect()->to('login')->with('error', 'Sesi pengguna tidak valid.');
        }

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
                $ttdDir        = 'uploads/tanda_tangan/pelapor/';
                $ttdUploadPath = FCPATH . $ttdDir;

                if (! is_dir($ttdUploadPath) && ! mkdir($ttdUploadPath, 0775, true) && ! is_dir($ttdUploadPath)) {
                    return redirect()->to('user/lapor')->withInput()->with('error', 'Gagal membuat folder tanda tangan.');
                }

                $namaTtd = 'ttd_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.png';
                if (file_put_contents($ttdUploadPath . $namaTtd, $decoded) === false) {
                    return redirect()->to('user/lapor')->withInput()->with('error', 'Gagal menyimpan tanda tangan.');
                }
            }
        }

        $db->transStart();

        try {
            $laporanSaved = $laporanModel->insert([
                'nama_pelapor'      => $namaPelapor,
                'no_identitas'      => $this->request->getPost('noIdentitas'),
                'nomor_laporan'     => $noLapor,
                'jabatan'           => $jabatan,
                'unit_program'      => $this->request->getPost('unitProgram'),
                'kontak'            => $this->request->getPost('telEmail'),
                'tanggal_laporan'   => $now,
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

            if ($laporanSaved === false) {
                $db->transRollback();
                return redirect()->to('user/lapor')
                    ->withInput()
                    ->with('error', 'Gagal menyimpan laporan.')
                    ->with('errors', $laporanModel->errors());
            }

            $laporanId = (int) $laporanModel->getInsertID();
            if ($laporanId <= 0) {
                throw new RuntimeException('ID laporan hasil insert tidak valid.');
            }

            $pengesahanOk = $pengesahanModel->initPengesahanLaporan($laporanId, [
                'user_id'      => $userId,
                'nama'         => $namaPelapor,
                'tanggal'      => $now,
                'tanda_tangan' => $namaTtd,
            ]);

            if (! $pengesahanOk) {
                throw new RuntimeException('Gagal menginisialisasi pengesahan laporan.');
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return redirect()->to('user/lapor')
                    ->withInput()
                    ->with('error', 'Gagal menyimpan laporan (transaksi dibatalkan).')
                    ->with('errors', $laporanModel->errors());
            }

            log_message('debug', 'SIMPAN OK', [
                'db'         => $db->getDatabase(),
                'laporan_id' => $laporanId,
                'trans_ok'   => $db->transStatus(),
                'count_lap'  => $laporanModel->countAllResults(false),
            ]);
            return redirect()->to('user/lapor')->with('pesan', 'laporan berhasil terkirim');
        } catch (DatabaseException | Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal simpan laporan: {msg}', ['msg' => $e->getMessage()]);

            return redirect()->to('user/lapor')
                ->withInput()
                ->with('error', 'Gagal membuat laporan, terjadi kesalahan basis data.');
        }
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
