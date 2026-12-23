<?php

namespace App\Controllers\Petugas;

use CodeIgniter\Exceptions\PageNotFoundException;
use App\Controllers\BaseController;
use App\Models\LaporanModel;
use App\Models\LaporanFotoModel;
use App\Models\TanggapanLaporanModel;
use App\Models\PengesahanLaporanModel;
use RuntimeException;
use InvalidArgumentException;
use Throwable;
use DomainException;

class PetugasController extends BaseController
{
    /**
     * Helper internal untuk mengambil nama petugas yang sedang login.
     */
    private function getNamaPetugas(): string
    {
        helper('auth');

        $currentUser = function_exists('user') ? user() : null;

        return $currentUser->nama_lengkap
            ?? $currentUser->nama
            ?? $currentUser->username
            ?? $currentUser->email
            ?? 'Petugas';
    }

    public function dashboard()
    {
        $allowed = [
            'menunggu',
            'disetujui',
            'diproses',
            'tindak lanjut',
            'menunggu pengesahan',
            'ditolak',
            'selesai',
            'semua',
        ];

        $status = $this->request->getGet('status') ?? 'semua';
        if (! in_array($status, $allowed, true)) {
            $status = 'semua';
        }

        // Statistik dalam 1 query agregat
        $statModel = new LaporanModel();
        $rows = $statModel
            ->select('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->findAll();

        $counts = [];
        $total  = 0;
        foreach ($rows as $row) {
            $jumlah = (int) $row['jumlah'];
            $counts[$row['status']] = $jumlah;
            $total += $jumlah;
        }

        // Daftar laporan + filter (harus sebelum paginate)
        $model = new LaporanModel();
        if ($status !== 'semua') {
            $model->where('status', $status);
        }
        $laporan = $model->orderBy('created_at', 'DESC')->paginate(5);

        return view('petugas/dashboard', [
            'total'               => $total,
            'baru'                => $counts['menunggu'] ?? 0,
            'disetujui'           => $counts['disetujui'] ?? 0,
            'diproses'            => $counts['diproses'] ?? 0,
            'tindak_lanjut'       => $counts['tindak lanjut'] ?? 0,
            'ditolak'             => $counts['ditolak'] ?? 0,
            'selesai'             => $counts['selesai'] ?? 0,
            'menunggu_pengesahan' => $counts['menunggu pengesahan'] ?? 0,
            'laporan'             => $laporan,
            'pager'               => $model->pager,
            'status'              => $status,
        ]);
    }

    public function detail($id)
    {
        $laporan = (new LaporanModel())->find($id);
        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        $tanggapan = (new TanggapanLaporanModel())
            ->where('laporan_id', $id)
            ->first();

        return view('petugas/detail', [
            'laporan'           => $laporan,
            'tanggapan'         => $tanggapan ?? [],
            'status_penanganan' => (string) ($tanggapan['status_penanganan'] ?? ''),
            'namaPetugas'       => $this->getNamaPetugas(),
            'fotoKeluhan'       => (new LaporanFotoModel())
                ->where(['laporan_id' => $id, 'jenis' => 'keluhan'])
                ->findAll(),
            'fotoBalasan'       => (new LaporanFotoModel())
                ->where(['laporan_id' => $id, 'jenis' => 'balasan'])
                ->findAll(),
        ]);
    }

    public function proses($id)
    {
        $model   = new LaporanModel();
        $laporan = $model->find($id);
        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'status'    => 'required|in_list[menunggu,disetujui,diproses,tindak lanjut,menunggu pengesahan,ditolak,selesai]',
            'tanggapan' => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'status'    => $this->request->getPost('status'),
            'tanggapan' => trim((string) $this->request->getPost('tanggapan')),
        ]);

        return redirect()->to('/petugas/dashboard')->with('pesan', 'Laporan diperbarui.');
    }

    public function setujui($id)
    {
        $model   = new LaporanModel();
        $laporan = $model->find($id);

        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($laporan['status'] === 'menunggu') {
            $model->update($id, ['status' => 'disetujui']);
            return redirect()->back()->with('pesan', 'Laporan disetujui.');
        }

        return redirect()->back()->with('error', 'Laporan tidak dapat disetujui karena status bukan menunggu.');
    }

    public function tolak($id)
    {
        $model   = new LaporanModel();
        $laporan = $model->find($id);
        $alasan  = trim((string) $this->request->getPost('alasan'));

        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($alasan === '') {
            return redirect()->back()->with('error', 'Alasan penolakan wajib diisi.');
        }

        if ($laporan['status'] === 'menunggu') {
            $model->update($id, [
                'status'         => 'ditolak',
                'alasan_ditolak' => $alasan,
            ]);
            return redirect()->back()->with('pesan', 'Laporan telah ditolak.');
        }

        return redirect()->back()->with('error', 'Laporan tidak dapat ditolak karena status bukan menunggu.');
    }

    public function menunggu_pengesahan($id)
    {
        helper('auth');

        $laporanId = (int) $id;
        if ($laporanId <= 0) {
            throw PageNotFoundException::forPageNotFound();
        }

        $petugasId = (int) user_id();
        $petugas   = user();
        if ($petugasId <= 0 || ! $petugas) {
            return redirect()->to('/login')->with('error', 'Sesi petugas tidak valid.');
        }

        $laporanModel    = new LaporanModel();
        $tanggapanModel  = new TanggapanLaporanModel();
        $pengesahanModel = new PengesahanLaporanModel();

        $laporan = $laporanModel->find($laporanId);
        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (($laporan['status'] ?? null) !== 'diproses') {
            return redirect()->back()->with('error', 'Hanya laporan berstatus diproses yang dapat diajukan untuk pengesahan.');
        }

        $tanggapan = $tanggapanModel->where('laporan_id', $laporanId)->first();
        if (! $tanggapan) {
            return redirect()->back()->with('error', 'Isi tanggapan petugas terlebih dahulu sebelum mengajukan pengesahan.');
        }

        if (($tanggapan['status_penanganan'] ?? '') !== 'selesai') {
            return redirect()->back()->with('error', 'Penanganan harus berstatus selesai sebelum diajukan.');
        }

        $namaPetugas    = trim((string) ($petugas->full_name ?? $petugas->username ?? 'Petugas'));
        $jabatanPetugas = trim((string) ($this->request->getPost('jabatanPetugas') ?? 'Petugas Penerima Laporan'));
        $tanggalSah     = (string) ($tanggapan['tanggal_pemeriksaan'] ?? date('Y-m-d'));
        $ttdPetugas     = $tanggapan['tanda_tangan'] ?? null;

        if (empty($ttdPetugas)) {
            return redirect()->back()->with('error', 'Tanda tangan petugas pada tanggapan belum tersedia.');
        }

        $db = $laporanModel->db;
        $db->transStart();

        try {
            if ($laporanModel->update($laporanId, ['status' => 'menunggu pengesahan']) === false) {
                throw new RuntimeException('Gagal memperbarui status laporan menjadi menunggu pengesahan.');
            }

            $pengesahanModel->updatePihakPengesahan($laporanId, 'petugas', [
                'nama'         => $namaPetugas,
                'jabatan'      => $jabatanPetugas,
                'tanggal'      => $tanggalSah,
                'tanda_tangan' => $ttdPetugas,
                'user_id'      => $petugasId,
            ]);

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new RuntimeException('Transaksi pengajuan pengesahan gagal.');
            }

            return redirect()->back()->with('pesan', 'Laporan diajukan untuk pengesahan.');
        } catch (DomainException | InvalidArgumentException $e) {
            $db->transRollback();

            return redirect()->back()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal mengajukan pengesahan laporan #{id}: {msg}', [
                'id'  => $laporanId,
                'msg' => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengajukan pengesahan.');
        }
    }

    public function tanggap($id)
    {
        return redirect()->to('/petugas/detail/' . (int) $id);
    }

    public function lihat($id)
    {
        return redirect()->to('/petugas/detail/' . (int) $id);
    }

    // Menyimpan atau memperbarui isi form balasan ke tabel tanggapan_laporan
    public function tanggapan($id)
    {
        helper('auth');

        $id = (int) $id;
        if ($id <= 0) {
            throw PageNotFoundException::forPageNotFound();
        }

        $laporanModel   = new LaporanModel();
        $tanggapanModel = new TanggapanLaporanModel();

        $laporan = $laporanModel->find($id);
        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        // Kunci edit setelah diajukan untuk pengesahan
        if (! in_array($laporan['status'], ['disetujui', 'diproses', 'tindak lanjut'], true)) {
            return redirect()->to('/petugas/detail/' . $id)
                ->with('error', 'Tanggapan sudah tidak bisa diubah.');
        }

        $petugasId = (int) user_id();
        $petugas   = user();
        if ($petugasId <= 0 || ! $petugas) {
            return redirect()->to('/login')->with('error', 'Sesi petugas tidak valid.');
        }

        $rules = [
            'tanggalPemeriksaan' => 'required|valid_date',
            'hasilPemeriksaan'   => 'required|max_length[500]',
            'tindakan'           => 'required|max_length[500]',
            'statusPenanganan'   => 'required|in_list[selesai,dalam proses,menunggu pengadaan/penggantian,diteruskan ke unit terkait]',
            'target'             => 'permit_empty|valid_date',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Cek foto balasan (maks 5 total, JPG/PNG, 2 MB per foto)
        $fotoBaru = array_filter(
            $this->request->getFileMultiple('foto') ?? [],
            static fn ($file) => $file->getError() !== UPLOAD_ERR_NO_FILE
        );

        $fotoLama = (new LaporanFotoModel())
            ->where(['laporan_id' => $id, 'jenis' => 'balasan'])
            ->findAll();

        // Hanya foto milik laporan ini yang boleh dihapus
        $idHapus   = array_map('intval', (array) $this->request->getPost('hapusFoto'));
        $fotoHapus = array_filter(
            $fotoLama,
            static fn ($foto) => in_array((int) $foto['id'], $idHapus, true)
        );

        if (count($fotoLama) - count($fotoHapus) + count($fotoBaru) > 5) {
            return redirect()->back()->withInput()->with('error', 'Foto balasan maksimal 5.');
        }

        foreach ($fotoBaru as $file) {
            if (! $file->isValid()
                || ! in_array($file->getMimeType(), ['image/jpeg', 'image/png'], true)
                || $file->getSizeByUnit('mb') > 2) {
                return redirect()->back()->withInput()->with('error', 'Foto harus JPG/PNG dan maksimal 2 MB.');
            }
        }

        $tanggapanLama = $tanggapanModel->where('laporan_id', $id)->first();
        $isEdit        = $tanggapanLama !== null;
        $ttdLama       = $tanggapanLama['tanda_tangan'] ?? null;

        $ttdRaw = (string) $this->request->getPost('ttdData');
        if ($ttdRaw === '' && ! $isEdit) {
            return redirect()->back()->withInput()->with('error', 'Tanda tangan petugas wajib diisi.');
        }

        $namaTtdBaru = null;
        if ($ttdRaw !== '') {
            try {
                $namaTtdBaru = $this->simpanTtdPetugasBase64($ttdRaw);
            } catch (InvalidArgumentException | RuntimeException $e) {
                return redirect()->back()->withInput()->with('error', $e->getMessage());
            }
        }

        $namaTtdFinal = $namaTtdBaru ?? $ttdLama;
        [$enumStatus, $statusLaporan] = $this->mapStatusPenanganan((string) $this->request->getPost('statusPenanganan'));

        $payloadTanggapan = [
            'laporan_id'          => $id,
            'petugas_id'          => $petugasId,
            'tanggal_pemeriksaan' => (string) $this->request->getPost('tanggalPemeriksaan'),
            'hasil_pemeriksaan'   => trim((string) $this->request->getPost('hasilPemeriksaan')),
            'tindakan_dilakukan'  => trim((string) $this->request->getPost('tindakan')),
            'status_penanganan'   => $enumStatus,
            'target_penyelesaian' => $this->request->getPost('target') ?: null,
            'tanda_tangan'        => $namaTtdFinal,
        ];

        $db = $tanggapanModel->db;
        $db->transStart();

        try {
            $tanggapanModel->simpanTanggapan($id, $payloadTanggapan);

            if ($laporanModel->update($id, ['status' => $statusLaporan]) === false) {
                throw new RuntimeException('Gagal memperbarui status laporan.');
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new RuntimeException('Transaksi penyimpanan tanggapan gagal.');
            }

            // Hapus foto yang dicentang
            foreach ($fotoHapus as $foto) {
                (new LaporanFotoModel())->delete($foto['id']);
                $path = FCPATH . 'uploads/balasan/' . basename($foto['nama_file']);
                if (is_file($path)) {
                    @unlink($path);
                }
            }

            // Upload setelah data utama tersimpan
            try {
                (new LaporanFotoModel())->upload($fotoBaru, $id, 'balasan');
            } catch (Throwable $e) {
                log_message('error', 'Gagal upload foto balasan #{id}: {msg}', ['id' => $id, 'msg' => $e->getMessage()]);
                session()->setFlashdata('error', 'Tanggapan tersimpan, tetapi ada foto yang gagal diupload.');
            }

            if ($namaTtdBaru !== null && ! empty($ttdLama)) {
                $this->hapusFileTtdJikaAda((string) $ttdLama);
            }

            return redirect()
                ->to('/petugas/detail/' . $id)
                ->with('pesan', $isEdit ? 'Tanggapan berhasil diperbarui.' : 'Tanggapan berhasil disimpan.');
        } catch (DomainException | InvalidArgumentException $e) {
            $db->transRollback();
            $this->hapusFileTtdJikaAda($namaTtdBaru);

            return redirect()->back()->withInput()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            $db->transRollback();
            $this->hapusFileTtdJikaAda($namaTtdBaru);
            log_message('error', 'Gagal simpan tanggapan laporan #{id}: {msg}', [
                'id'  => $id,
                'msg' => $e->getMessage(),
            ]);

            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan tanggapan.');
        }
    }

    private function mapStatusPenanganan(string $input): array
    {
        $peta = [
            'selesai'                        => ['selesai',                        'diproses'],
            'dalam proses'                   => ['dalam proses',                   'diproses'],
            'menunggu pengadaan/penggantian' => ['menunggu pengadaan/penggantian', 'tindak lanjut'],
            'diteruskan ke unit terkait'     => ['diteruskan ke unit terkait',     'tindak lanjut'],
        ];

        if (! isset($peta[$input])) {
            throw new InvalidArgumentException('Status penanganan tidak valid.');
        }

        return $peta[$input];
    }

    private function simpanTtdPetugasBase64(string $dataUrl): string
    {
        if (! str_starts_with($dataUrl, 'data:image/png;base64,')) {
            throw new InvalidArgumentException('Format tanda tangan harus PNG base64.');
        }

        $commaPos = strpos($dataUrl, ',');
        $biner    = base64_decode($commaPos !== false ? substr($dataUrl, $commaPos + 1) : '', true);

        if ($biner === false || strlen($biner) > 1048576 || @getimagesizefromstring($biner) === false) {
            throw new InvalidArgumentException('File tanda tangan tidak valid atau melebihi 1 MB.');
        }

        $dir = FCPATH . 'uploads/tanda_tangan/petugas';
        if (! is_dir($dir) && ! mkdir($dir, 0775, true) && ! is_dir($dir)) {
            throw new RuntimeException('Gagal menyiapkan folder tanda tangan petugas.');
        }

        $namaFile = bin2hex(random_bytes(8)) . '.png';
        if (file_put_contents($dir . '/' . $namaFile, $biner) === false) {
            throw new RuntimeException('Gagal menyimpan file tanda tangan petugas.');
        }

        return $namaFile;
    }

    private function hapusFileTtdJikaAda(?string $namaFile): void
    {
        if ($namaFile === null || $namaFile === '') {
            return;
        }

        $path = FCPATH . 'uploads/tanda_tangan/petugas/' . basename($namaFile);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    public function index()
    {
        $model   = new LaporanModel();
        $laporan = $model->orderBy('created_at', 'DESC')->paginate(10);

        return view('Users/riwayat', [
            'laporan' => $laporan,
            'pager'   => $model->pager,
        ]);
    }
}