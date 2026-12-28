<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\FotoDokumentasi;
use App\Models\LaporanModel;
use App\Models\PengesahanLaporanModel;
use App\Models\TanggapanLaporanModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;
use RuntimeException;
use Throwable;

class LaporanController extends BaseController
{
    protected LaporanModel $laporan;
    protected FotoDokumentasi $fotoDokumentasi;
    protected TanggapanLaporanModel $tanggapan;
    protected PengesahanLaporanModel $pengesahan;

    public function __construct()
    {
        $this->laporan         = new LaporanModel();
        $this->fotoDokumentasi = new FotoDokumentasi();
        $this->tanggapan       = new TanggapanLaporanModel();
        $this->pengesahan      = new PengesahanLaporanModel();
    }

    public function simpan()
    {
        $userId = (int) user_id();
        if ($userId <= 0) {
            return redirect()->to('login')->with('error', 'Sesi pengguna tidak valid.');
        }

        $rules = [
            'namaPelapor' => 'required|max_length[100]',
            'noIdentitas' => 'permit_empty|max_length[30]',
            'unitProgram' => 'required|max_length[100]',
            'jabatan'     => 'required|max_length[100]',
            'telEmail'    => 'required|max_length[100]',
            'gedung'      => 'required|max_length[100]',
            'lantai'      => 'required|max_length[20]',
            'ruanganLab'  => 'required|max_length[100]',
            'objekFasil'  => 'required|max_length[100]',
            'keluhan'     => 'required|max_length[500]',
            'tanggaldi'   => 'permit_empty|valid_date[Y-m-d]',
            'dampak'      => 'required|max_length[150]',
            'prioritas'   => 'required|in_list[rendah,sedang,tinggi,sangat mendesak]',
            'ttdData'     => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('user/lapor')
                ->withInput()
                ->with('error', 'Periksa kembali isian formulir Anda.')
                ->with('errors', $this->validator->getErrors());
        }

        $namaPelapor = (string) $this->request->getPost('namaPelapor');
        $jurusanUnit = trim((string) $this->request->getPost('jurusanUnit'));
        $unitProgram = $this->resolveLainnya('unitProgram', 'UnitProgramLainnya');
        $jabatan     = $this->resolveLainnya('jabatan', 'jabatanLainnya');
        $objek       = $this->resolveLainnya('objekFasil', 'objekFasilLainnya');
        $dampak      = $this->resolveLainnya('dampak', 'DampaknyaLainnya');

        $unitProgramFormatted = ($jurusanUnit !== '' && stripos($unitProgram, '|') === false)
            ? $jurusanUnit . ' | ' . $unitProgram
            : $unitProgram;

        $tanggalLaporan   = date('Y-m-d');
        $tanggalDitemukan = (string) ($this->request->getPost('tanggaldi') ?: $tanggalLaporan);

        $namaTtd = $this->simpanTandaTangan((string) $this->request->getPost('ttdData'));
        if ($namaTtd === false) {
            return redirect()->to('user/lapor')
                ->withInput()
                ->with('error', 'Tanda tangan tidak valid atau gagal disimpan.');
        }

        $files = $this->request->getFileMultiple('foto') ?? [];
        $validFiles = array_values(array_filter(
            $files,
            static fn($f) => $f && $f->isValid() && ! $f->hasMoved()
        ));

        $db = $this->laporan->db;
        $db->transBegin();

        try {
            $nomorLaporan = $this->laporan->generateNomorLaporan();

            $laporanId = $this->laporan->insert([
                'nomor_laporan'     => $nomorLaporan,
                'nama_pelapor'      => $namaPelapor,
                'no_identitas'      => $this->request->getPost('noIdentitas'),
                'jabatan'           => $jabatan,
                'unit_program'      => $unitProgramFormatted,
                'kontak'            => $this->request->getPost('telEmail'),
                'tanggal_laporan'   => $tanggalLaporan,
                'gedung'            => $this->request->getPost('gedung'),
                'lantai'            => $this->request->getPost('lantai'),
                'ruangan'           => $this->request->getPost('ruanganLab'),
                'objek'             => $objek,
                'keluhan'           => $this->request->getPost('keluhan'),
                'tanggal_ditemukan' => $tanggalDitemukan,
                'dampak'            => $dampak,
                'prioritas'         => $this->request->getPost('prioritas'),
                'status'            => 'menunggu',
                'tanda_tangan'      => $namaTtd,
                'user_id'           => $userId,
            ], true);

            if ($laporanId === false) {
                throw new RuntimeException('Gagal menyimpan data laporan.');
            }

            if ($validFiles !== []) {
                $uploadedIds = $this->fotoDokumentasi->upload(
                    files: $validFiles,
                    laporanId: (int) $laporanId,
                    kategori: 'keluhan',
                    tanggapanId: null,
                    uploadedBy: $userId,
                    keterangan: 'Lampiran awal laporan ' . $nomorLaporan
                );

                if ($uploadedIds === []) {
                    throw new RuntimeException('Lampiran foto tidak valid atau gagal diunggah.');
                }
            }

            $pengesahanOk = $this->pengesahan->initPengesahanLaporan((int) $laporanId, [
                'user_id'      => $userId,
                'nama'         => $namaPelapor,
                'tanggal'      => $tanggalLaporan,
                'tanda_tangan' => $namaTtd,
            ]);

            if (! $pengesahanOk) {
                throw new RuntimeException('Gagal menginisialisasi pengesahan laporan.');
            }

            if ($db->transStatus() === false) {
                throw new RuntimeException('Status transaksi database gagal.');
            }

            $db->transCommit();

            return redirect()->to('user/lapor')
                ->with('pesan', 'Laporan berhasil terkirim dengan nomor ' . $nomorLaporan . '.');
        } catch (DatabaseException | Throwable $e) {
            $db->transRollback();
            $this->hapusFileAman(FCPATH . 'uploads/tanda_tangan/pelapor/' . $namaTtd);

            log_message('error', 'Gagal simpan laporan: {msg}', ['msg' => $e->getMessage()]);

            return redirect()->to('user/lapor')
                ->withInput()
                ->with('error', 'Gagal menyimpan laporan. Silakan coba lagi.');
        }
    }

    public function detail($id = null)
    {
        $id = (int) session()->get('detail_laporan_id');
        if ($id === 0) {
            return redirect()->to('user/dashboard');
        }

        $tanggapan = $this->tanggapan->getByLaporanId($id);
        $laporanFoto = $this->fotoDokumentasi->getFotoById($id, null, 'keluhan');
        $tanggapanId   = (is_array($tanggapan) && ! empty($tanggapan['id'])) ? (int) $tanggapan['id'] : null;
        $tanggapanFoto = $tanggapanId !== null
            ? $this->fotoDokumentasi->getFotoById(null, $tanggapanId, 'perbaikan')
            : [];

        $laporan = $this->laporan->getLaporanByAny(['laporan_id' => $id]);
        if (! $laporan || (int) $laporan['user_id'] !== (int) user_id()) {
            throw PageNotFoundException::forPageNotFound();
        }

        $tanggapan = $this->tanggapan->where('laporan_id', $id)->first();

        return view('User/detail', [
            'title'     => 'Detail Laporan',
            'laporan'   => $laporan,
            'tanggapan' => $tanggapan,
            'laporanFoto' => $laporanFoto,
            'tanggapanFoto' => $tanggapanFoto,
        ]);
    }

    public function hide()
    {
        $id = (int) $this->request->getPost('id');

        $laporan = $this->laporan->find($id);
        if (! $laporan || (int) $laporan['user_id'] !== (int) user_id()) {
            throw PageNotFoundException::forPageNotFound();
        }

        session()->set('detail_laporan_id', $id);
        return redirect()->to('user/detail');
    }

    private function resolveLainnya(string $selectField, string $otherField): string
    {
        $value = trim((string) $this->request->getPost($selectField));
        if ($value === 'lainnya') {
            $value = trim((string) $this->request->getPost($otherField));
        }

        return $value;
    }

    private function simpanTandaTangan(string $ttdBase64): string|false
    {
        if ($ttdBase64 === '' || ! preg_match('/^data:image\/png;base64,/', $ttdBase64)) {
            return false;
        }

        $commaPos  = strpos($ttdBase64, ',');
        $rawBase64 = $commaPos !== false ? substr($ttdBase64, $commaPos + 1) : '';
        $decoded   = base64_decode(str_replace(' ', '+', $rawBase64), true);

        if ($decoded === false || $decoded === '' || strncmp($decoded, "\x89PNG\r\n\x1a\n", 8) !== 0) {
            return false;
        }

        $dir = FCPATH . 'uploads/tanda_tangan/pelapor/';
        if (! is_dir($dir) && ! mkdir($dir, 0775, true) && ! is_dir($dir)) {
            return false;
        }

        $namaFile = 'ttd_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.png';
        if (file_put_contents($dir . $namaFile, $decoded) === false) {
            return false;
        }

        return $namaFile;
    }

    private function hapusFileAman(string $fullPath): void
    {
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
