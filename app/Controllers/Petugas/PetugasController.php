<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\FotoDokumentasi;
use App\Models\LaporanModel;
use App\Models\PengesahanLaporanModel;
use App\Models\TanggapanLaporanModel;
use App\Models\LokasiSarprasModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class PetugasController extends BaseController
{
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

        $model        = new LaporanModel();
        $lokasiModel  = new LokasiSarprasModel();
        $lokasiMap    = $lokasiModel->getForDashboardMap();
        $jumlahGedung = $statModel->getJumlahLaporanPerGedung();
        foreach ($lokasiMap as &$loc) {
            $namaKey = mb_strtolower(trim((string) ($loc['nama'] ?? '')));
            $loc['jumlah_laporan'] = (int) ($jumlahGedung[$namaKey] ?? 0);
        }
        unset($loc);

        if ($status !== 'semua') {
            $model->where('status', $status);
        }
        $laporan = $model->orderBy('created_at', 'DESC')->paginate(5);

        return view('petugas/dashboard', [
            'total'               => $total,
            'baru'                => $counts['menunggu'] ?? 0,
            'diproses'            => $counts['diproses'] ?? 0,
            'tindak_lanjut'       => $counts['tindak lanjut'] ?? 0,
            'ditolak'             => $counts['ditolak'] ?? 0,
            'selesai'             => $counts['selesai'] ?? 0,
            'menunggu_pengesahan' => $counts['menunggu pengesahan'] ?? 0,
            'laporan'             => $laporan,
            'pager'               => $model->pager,
            'status'              => $status,
            'lokasiMap' => $lokasiMap,
        ]);
    }

    public function detail(?int $id = null)
    {
        $laporanId = (int) ($id ?: session()->get('spoof_detail_laporan_id') ?: 0);
        if ($laporanId <= 0) {
            throw PageNotFoundException::forPageNotFound();
        }

        $laporan = (new LaporanModel())->find($laporanId);
        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        $tanggapan   = (new TanggapanLaporanModel())->getByLaporanId($laporanId);
        $fotoModel   = new FotoDokumentasi();
        $tanggapanId = isset($tanggapan['id']) ? (int) $tanggapan['id'] : null;

        return view('petugas/detail', [
            'laporan'           => $laporan,
            'tanggapan'         => $tanggapan,
            'status_penanganan' => (string) ($tanggapan['status_penanganan'] ?? ''),
            'namaPetugas'       => $this->getNamaPetugas(),
            'fotoKeluhan'       => $fotoModel->getFotoById($laporanId, null, 'keluhan'),
            'fotoBalasan'       => $fotoModel->getFotoById($laporanId, $tanggapanId, 'perbaikan'),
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
            'status'    => 'required|in_list[menunggu,diproses,tindak lanjut,menunggu pengesahan,ditolak,selesai]',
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
        $laporanId = (int) $id;
        $model     = new LaporanModel();
        $laporan   = $model->find($laporanId);

        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($laporan['status'] === 'menunggu' && $model->updateStatusLaporan($laporanId, 'diproses')) {
            return redirect()->back()->with('pesan', 'Laporan disetujui dan mulai diproses.');
        }

        return redirect()->back()->with('error', 'Laporan tidak dapat disetujui karena status bukan menunggu.');
    }

    public function tolak($id)
    {
        $laporanId = (int) $id;
        $model     = new LaporanModel();
        $laporan   = $model->find($laporanId);
        $alasan    = trim((string) $this->request->getPost('alasan'));

        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($alasan === '') {
            return redirect()->back()->with('error', 'Alasan penolakan wajib diisi.');
        }

        if ($laporan['status'] === 'menunggu' && $model->updateStatusLaporan($laporanId, 'ditolak')) {
            $model->update($laporanId, ['alasan_ditolak' => $alasan]);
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

        if (($laporan['status'] ?? null) !== 'diproses' && ($laporan['status'] ?? null) !== 'tindak lanjut') {
            return redirect()->back()->with('error', 'Hanya laporan berstatus diproses yang dapat diajukan untuk pengesahan.');
        }

        $tanggapan = $tanggapanModel->getByLaporanId($laporanId);

        $statusRevisi = $tanggapan['status_revisi'] ?? null;
        if ($statusRevisi !== null && $statusRevisi !== 'selesai') {
            return redirect()->back()
                ->with('error', 'Revisi harus berstatus selesai sebelum laporan diajukan ulang untuk pengesahan.');
        }

        if ($tanggapan === []) {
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
            if (! $laporanModel->updateStatusLaporan($laporanId, 'menunggu pengesahan', $petugasId)) {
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
