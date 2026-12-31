<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\DataMasterModel;
use App\Models\FotoDokumentasi;
use App\Models\LaporanModel;
use App\Models\PengesahanLaporanModel;
use App\Models\TanggapanLaporanModel;
use App\Models\AuditLogModel;
use App\Models\LokasiSarprasModel;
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

        $rules = $this->aturanLaporan() + ['ttdData' => 'required'];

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
                'jabatan' => $jabatan,
                'tanggal'      => $tanggalLaporan,
                'tanda_tangan' => $namaTtd,
            ]);

            if (! $pengesahanOk) {
                throw new RuntimeException('Gagal menginisialisasi pengesahan laporan.');
            }

            $logged = $this->auditLog->catat(
                'report_created',
                'laporan',
                (int) $laporanId,
                $nomorLaporan,
                null,
                [
                    'status'       => 'menunggu',
                    'lokasi_id'    => null,
                    'unit_program' => $unitProgramFormatted,
                ],
                'Laporan baru dibuat'
            );

            if (! $logged) {
                throw new RuntimeException('Gagal mencatat audit log pembuatan laporan.');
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

    public function edit($id)
    {
        $laporan = $this->laporan->find((int) $id);
        if (! $laporan || (int) $laporan['user_id'] !== (int) user_id()) {
            throw PageNotFoundException::forPageNotFound();
        }
        if ($laporan['status'] !== 'menunggu') {
            return redirect()->to('user/detail')
                ->with('error', 'Laporan yang sudah diproses tidak bisa diedit.');
        }

        return view('User/Lapor', $this->dataFormLapor() + [
            'laporan'     => $laporan,
            'laporanFoto' => $this->fotoDokumentasi->getFotoById((int) $id, null, 'keluhan'),
        ]);
    }

    public function update($id)
    {
        $id      = (int) $id;
        $userId  = (int) user_id();
        $laporan = $this->laporan->find($id);

        if (! $laporan || (int) $laporan['user_id'] !== $userId) {
            throw PageNotFoundException::forPageNotFound();
        }
        if ($laporan['status'] !== 'menunggu') {
            return redirect()->to('user/detail')
                ->with('error', 'Laporan yang sudah diproses tidak bisa diedit.');
        }

        $kembali = 'user/lapor/edit/' . $id;

        if (! $this->validate($this->aturanLaporan())) {
            return redirect()->to($kembali)
                ->withInput()
                ->with('error', 'Periksa kembali isian formulir Anda.')
                ->with('errors', $this->validator->getErrors());
        }

        $validFiles = array_values(array_filter(
            $this->request->getFileMultiple('foto') ?? [],
            static fn($f) => $f && $f->isValid() && ! $f->hasMoved()
        ));

        $fotoLama  = $this->fotoDokumentasi->getFotoById($id, null, 'keluhan');
        $hapusIds  = array_map('intval', (array) $this->request->getPost('hapusFoto'));
        // hanya foto milik laporan ini yang boleh dihapus
        $fotoHapus = array_filter($fotoLama, static fn($f) => in_array((int) $f['id'], $hapusIds, true));

        if (count($fotoLama) - count($fotoHapus) + count($validFiles) > 5) {
            return redirect()->to($kembali)
                ->withInput()
                ->with('error', 'Total foto maksimal 5.');
        }

        $jurusan = trim((string) $this->request->getPost('jurusanUnit'));
        $prodi   = $this->resolveLainnya('unitProgram', 'UnitProgramLainnya');
        if ($jurusan !== '' && strpos($prodi, '|') === false) {
            $prodi = $jurusan . ' | ' . $prodi;
        }

        // tanda tangan hanya diganti kalau pelapor menggambar yang baru
        $namaTtd = null;
        $ttdData = (string) $this->request->getPost('ttdData');
        if ($ttdData !== '') {
            $namaTtd = $this->simpanTandaTangan($ttdData);
            if ($namaTtd === false) {
                return redirect()->to($kembali)
                    ->withInput()
                    ->with('error', 'Tanda tangan tidak valid atau gagal disimpan.');
            }
        }

        $db = $this->laporan->db;
        $db->transBegin();

        try {
            $jabatanBaru = $this->resolveLainnya('jabatan', 'jabatanLainnya');
            $objekBaru   = $this->resolveLainnya('objekFasil', 'objekFasilLainnya');
            $dampakBaru  = $this->resolveLainnya('dampak', 'DampaknyaLainnya');
            $ttdBaru     = $namaTtd ?? $laporan['tanda_tangan'];

            $afterData = [
                'nama_pelapor'      => $this->request->getPost('namaPelapor'),
                'no_identitas'      => $this->request->getPost('noIdentitas'),
                'jabatan'           => $jabatanBaru,
                'unit_program'      => $prodi,
                'kontak'            => $this->request->getPost('telEmail'),
                'gedung'            => $this->request->getPost('gedung'),
                'lantai'            => $this->request->getPost('lantai'),
                'ruangan'           => $this->request->getPost('ruanganLab'),
                'objek'             => $objekBaru,
                'keluhan'           => $this->request->getPost('keluhan'),
                'tanggal_ditemukan' => $this->request->getPost('tanggaldi') ?: $laporan['tanggal_ditemukan'],
                'dampak'            => $dampakBaru,
                'prioritas'         => $this->request->getPost('prioritas'),
                'tanda_tangan'      => $ttdBaru,
            ];

            $beforeFields = [];
            $afterFields  = [];
            foreach ($afterData as $field => $newVal) {
                $oldVal = $laporan[$field] ?? null;
                if ((string) $oldVal !== (string) $newVal) {
                    $beforeFields[$field] = $oldVal;
                    $afterFields[$field]  = $newVal;
                }
            }

            $ok = $this->laporan->update($id, $afterData);
            if (! $ok) {
                throw new RuntimeException('Gagal memperbarui data laporan.');
            }

            if ($namaTtd !== null) {
                // samakan tanda tangan di data pengesahan milik pelapor
                $okTtd = $this->pengesahan
                    ->where('laporan_id', $id)
                    ->where('tanda_tangan', $laporan['tanda_tangan'])
                    ->set(['tanda_tangan' => $namaTtd])
                    ->update();

                if (! $okTtd) {
                    throw new RuntimeException('Gagal memperbarui tanda tangan pengesahan.');
                }
            }

            foreach ($fotoHapus as $foto) {
                if (! $this->fotoDokumentasi->delete($foto['id'])) {
                    throw new RuntimeException('Gagal menghapus foto.');
                }
            }

            if ($validFiles !== []) {
                $uploadedIds = $this->fotoDokumentasi->upload(
                    files: $validFiles,
                    laporanId: $id,
                    kategori: 'keluhan',
                    tanggapanId: null,
                    uploadedBy: $userId,
                    keterangan: 'Lampiran tambahan laporan ' . $laporan['nomor_laporan']
                );

                if ($uploadedIds === []) {
                    throw new RuntimeException('Lampiran foto tidak valid atau gagal diunggah.');
                }
            }

            $logged = $this->auditLog->catat(
                'report_updated',
                'laporan',
                $id,
                (string) ($laporan['nomor_laporan'] ?? ''),
                $beforeFields,
                $afterFields,
                'Perubahan data laporan sebelum diproses'
            );

            if (! $logged) {
                throw new RuntimeException('Gagal mencatat audit log pembaruan laporan.');
            }

            if ($db->transStatus() === false) {
                throw new RuntimeException('Status transaksi database gagal.');
            }

            $db->transCommit();

            // file baru dibuang setelah database berhasil disimpan
            foreach ($fotoHapus as $foto) {
                $this->hapusFileAman($foto['file_path']);
            }

            if ($namaTtd !== null) {
                $this->hapusFileAman(FCPATH . 'uploads/tanda_tangan/pelapor/' . $laporan['tanda_tangan']);
            }

            return redirect()->to('user/detail')
                ->with('pesan', 'Laporan berhasil diperbarui.');
        } catch (Throwable $e) {
            $db->transRollback();
            if ($namaTtd !== null) {
                $this->hapusFileAman(FCPATH . 'uploads/tanda_tangan/pelapor/' . $namaTtd);
            }
            log_message('error', 'Gagal update laporan: {msg}', ['msg' => $e->getMessage()]);

            return redirect()->to($kembali)
                ->withInput()
                ->with('error', 'Gagal memperbarui laporan. Silakan coba lagi.');
        }
    }

    public function hapus()
    {
        $id      = (int) $this->request->getPost('id');
        $laporan = $this->laporan->find($id);

        if (! $laporan || (int) $laporan['user_id'] !== (int) user_id()) {
            throw PageNotFoundException::forPageNotFound();
        }
        if (! in_array($laporan['status'], ['menunggu', 'ditolak'], true)) {
            return redirect()->to('user/detail')
                ->with('error', 'Laporan yang sudah diproses tidak bisa dihapus.');
        }
        
        $fotos = $this->fotoDokumentasi->getFotoById($id, null, 'keluhan');
        $statusLama    = (string) ($laporan['status'] ?? '');
        $judul         = (string) ($laporan['objek'] ?? $laporan['keluhan'] ?? '');
        $lampiranCount = count($fotos);
        $nomorLaporan  = (string) ($laporan['nomor_laporan'] ?? '');

        $db = $this->laporan->db;
        $db->transBegin();

        try {
            foreach ($fotos as $foto) {
                if (! $this->fotoDokumentasi->delete($foto['id'])) {
                    throw new RuntimeException('Gagal menghapus foto.');
                }
            }

            // data turunan dihapus dulu, baru laporannya
            if (! $this->pengesahan->where('laporan_id', $id)->delete()) {
                throw new RuntimeException('Gagal menghapus pengesahan.');
            }

            if (! $this->laporan->delete($id) || $db->transStatus() === false) {
                throw new RuntimeException('Gagal menghapus laporan.');
            }

            $logged = $this->auditLog->catat(
                'report_deleted',
                'laporan',
                $id,
                $nomorLaporan,
                [
                    'status'         => $statusLama,
                    'judul'          => $judul,
                    'lampiran_count' => $lampiranCount,
                ],
                null,
                'Laporan dihapus oleh pelapor'
            );

            if (! $logged) {
                throw new RuntimeException('Gagal mencatat audit log penghapusan laporan.');
            }

            if ($db->transStatus() === false) {
                throw new RuntimeException('Gagal menghapus laporan.');
            }

            $db->transCommit();
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal hapus laporan: {msg}', ['msg' => $e->getMessage()]);

            return redirect()->to('user/detail')
                ->with('error', 'Gagal menghapus laporan. Silakan coba lagi.');
        }

        foreach ($fotos as $foto) {
            $this->hapusFileAman($foto['file_path']);
        }
        $this->hapusFileAman(FCPATH . 'uploads/tanda_tangan/pelapor/' . $laporan['tanda_tangan']);
        session()->remove('detail_laporan_id');

        return redirect()->to('user/dashboard');
    }

    public function detail(?int $id = null)
    {
        $id = (int) ($id ?: session()->get('spoof_detail_laporan_id') ?: 0);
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
            'status'    => $laporan['status'],
            'bisaEdit'  => $laporan['status'] === 'menunggu',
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

    private function aturanLaporan(): array
    {
        return [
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
        ];
    }

    private function dataFormLapor(): array
    {
        $masterModel = new DataMasterModel();
        $lokasiModel = new LokasiSarprasModel();

        $jurusanRows = $masterModel->getInputOptions('jurusan', true);
        $prodiRows   = $masterModel->getInputOptions('program studi', true);

        $prodiByParent = [];
        foreach ($prodiRows as $row) {
            $parentId = (int) ($row['parent_id'] ?? 0);
            if ($parentId > 0) {
                $prodiByParent[$parentId][] = $row['label'];
            }
        }

        $unitProgramTree = [];
        foreach ($jurusanRows as $jurusan) {
            $jurusanId = (int) $jurusan['id'];
            $unitProgramTree[$jurusan['label']] = $prodiByParent[$jurusanId] ?? [];
        }

        return [
            'unitProgramTree' => $unitProgramTree,
            'jabatanOptions'  => $masterModel->getInputOptions('jabatan', true),
            'jenisOptions'    => $masterModel->getInputOptions('jenis', true),
            'dampakOptions'   => $masterModel->getInputOptions('dampak', true),
            'lokasiOptions'   => $lokasiModel->getDropdownOptions(),
        ];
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
