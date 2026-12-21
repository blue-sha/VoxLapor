<?php

namespace App\Controllers\Petugas;

use CodeIgniter\Exceptions\PageNotFoundException;
use App\Controllers\BaseController;
use App\Models\LaporanModel;
use App\Models\TanggapanLaporanModel;
use App\Models\PengesahanLaporanModel;
use RuntimeException;
use InvalidArgumentException;
use DomainException;
use Throwable;

class PetugasController extends BaseController
{
    public function dashboard()
    {
        $allowed = ['menunggu', 'diproses', 'tindak lanjut', 'ditolak', 'selesai', 'semua'];
        $status  = $this->request->getGet('status') ?? 'semua';
        if (! in_array($status, $allowed, true)) {
            $status = 'semua';
        }

        // Statistik (model baru tiap hitung supaya tidak saling terpengaruh)
        $hitung = fn(?string $s = null) => $s === null
            ? (new LaporanModel())->countAllResults()
            : (new LaporanModel())->where('status', $s)->countAllResults();

        // Daftar laporan + filter (harus sebelum paginate)
        $model = new LaporanModel();
        if ($status !== 'semua') {
            $model->where('status', $status);
        }
        $laporan = $model->orderBy('created_at', 'DESC')->paginate(5);

        return view('petugas/dashboard', [
            'total'               => $hitung(),
            'baru'                => $hitung('menunggu'),
            'diproses'            => $hitung('diproses'),
            'tindak_lanjut'       => $hitung('tindak lanjut'),
            'ditolak'             => $hitung('ditolak'),
            'selesai'             => $hitung('selesai'),
            'menunggu_pengesahan' => $hitung('menunggu pengesahan'),
            'laporan'             => $laporan,
            'pager'               => $model->pager,
            'status'              => $status,
        ]);
    }

    /*  public function keluhan()
    {
        $status = $this->request->getGet('status') ?? 'menunggu';
        $model  = new LaporanModel();

        if ($status === 'menunggu') {
            $model->where('status !=', 'selesai');
        } elseif ($status !== 'semua') {
            $model->where('status', $status);
        }

        return view('petugas/keluhan', [
            'laporan' => $model->orderBy('created_at', 'DESC')->paginate(10),
            'pager'   => $model->pager,
            'status'  => $status,
        ]);
    }*/

    public function detail(int $id)
    {
        $laporan = (new LaporanModel())->find($id);

        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }
        $tanggapan = (new TanggapanLaporanModel())
            ->where('laporan_id', $id)
            ->first();

        $statusPenanganan = (string) ($tanggapan['status_penanganan'] ?? '');
        $currentUser = function_exists('user') ? user() : null;
        $namaPetugas = $currentUser->nama_lengkap
            ?? $currentUser->nama
            ?? $currentUser->username
            ?? $currentUser->email
            ?? 'Petugas';

        return view('petugas/detail', [
            'tanggapan'   => $tanggapan ?? [],
            'laporan'           => $laporan,
            'status_penanganan' => $statusPenanganan,
            'namaPetugas' => $namaPetugas
        ]);
    }

    public function proses(int $id)
    {
        (new LaporanModel())->update($id, [
            'status'    => $this->request->getPost('status'),
            'tanggapan' => $this->request->getPost('tanggapan'),
        ]);
        return redirect()->to('/petugas/keluhan')->with('pesan', 'Laporan diperbarui.');
    }

    public function setujui(int $id)
    {
        $model   = new LaporanModel();
        $laporan = $model->find($id);

        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($laporan['status'] === 'menunggu') {
            $model->update($id, ['status' => 'diproses']);
        }

        return redirect()->back();
    }

    // DIUBAH: alasan penolakan wajib dan disimpan ke kolom alasan_ditolak
    public function tolak(int $id)
    {
        $model   = new LaporanModel();
        $laporan = $model->find($id);
        $alasan  = trim((string) $this->request->getPost('alasan'));
        $petugasId = user_id();
        $now = date('Y-m-d');

        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }
        if ($laporan['status'] === 'menunggu' && $alasan !== '') {
            $model->update($id, [
                'status'         => 'ditolak',
                'alasan_ditolak' => $alasan,
                'petugas_id' => $petugasId,
                'updated_at' => $now,
            ]);
        }

        return redirect()->back();
    }

    // menampilkan form balasan
    public function tanggap(int $id)
    {
        helper('auth');

        $laporan = (new LaporanModel())->find($id);
        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        $tanggapan = (new TanggapanLaporanModel())
            ->where('laporan_id', $id)
            ->first();

        $currentUser = function_exists('user') ? user() : null;
        $namaPetugas = $currentUser->nama_lengkap
            ?? $currentUser->nama
            ?? $currentUser->username
            ?? $currentUser->email
            ?? 'Petugas';
        return view('petugas/detail', [
            'laporan'     => $laporan,
            'tanggapan'   => $tanggapan ?? [],
            'namaPetugas' => $namaPetugas,

        ]);
    }

    public function lihat(int $id)
    {
        $laporan = (new LaporanModel())->find($id);
        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        $tanggapan = (new TanggapanLaporanModel())
            ->where('laporan_id', $id)
            ->first();

        if (! $tanggapan) {
            return redirect()->to('petugas/tanggap/' . $id);
        }

        return view('petugas/lihat', [
            'laporan'   => $laporan,
            'tanggapan' => $tanggapan,
        ]);
    }

    // menyimpan atau memperbarui isi form balasan ke tabel tanggapan_laporan
    public function tanggapan(int $id)
    {
        helper('auth');

        if ($id <= 0) {
            throw PageNotFoundException::forPageNotFound();
        }

        $laporanModel    = new LaporanModel();
        $tanggapanModel  = new TanggapanLaporanModel();
        $pengesahanModel = new PengesahanLaporanModel();

        $laporan = $laporanModel->find($id);
        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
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

        $tanggalPemeriksaan = (string) $this->request->getPost('tanggalPemeriksaan');
        $namaPetugas        = trim((string) ($petugas->full_name ?? $petugas->username ?? 'Petugas'));
        $jabatanPetugas     = trim((string) ($this->request->getPost('jabatanPetugas') ?? 'Petugas Penerima Laporan'));

        $payloadTanggapan = [
            'laporan_id'          => $id,
            'petugas_id'          => $petugasId,
            'tanggal_pemeriksaan' => $tanggalPemeriksaan,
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

            if (! $isEdit) {
                $pengesahanModel->updatePihakPengesahan($id, 'petugas', [
                    'nama'         => $namaPetugas,
                    'jabatan'      => $jabatanPetugas,
                    'tanggal'      => $tanggalPemeriksaan,
                    'tanda_tangan' => $namaTtdFinal,
                    'user_id'      => $petugasId,
                ]);
            }

            if ($laporanModel->update($id, ['status' => $statusLaporan]) === false) {
                throw new RuntimeException('Gagal memperbarui status laporan.');
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new RuntimeException('Transaksi penyimpanan tanggapan gagal.');
            }

            // Hapus file TTD lama hanya setelah transaksi benar-benar commit
            if ($namaTtdBaru !== null && ! empty($ttdLama)) {
                $pathLama = FCPATH . 'uploads/tanda_tangan/petugas/' . basename((string) $ttdLama);
                if (is_file($pathLama)) {
                    @unlink($pathLama);
                }
            }

            return redirect()
                ->to('/petugas/detail/' . $laporan['id'])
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
            'selesai'                        => ['selesai',                        'menunggu pengesahan'],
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
        $model = new LaporanModel();

        $laporan = $model->orderBy('created_at', 'DESC')->paginate(10);

        return view('Users/riwayat', [
            'laporan' => $laporan,
            'pager'   => $model->pager,
        ]);
    }
}
