<?php

namespace App\Controllers\Petugas;

use CodeIgniter\Exceptions\PageNotFoundException;
use App\Controllers\BaseController;
use App\Models\LaporanModel;
use App\Models\TanggapanLaporanModel;

class PetugasController extends BaseController
{
    public function dashboard()
    {
        $model = new LaporanModel();
        return view('petugas/dashboard', [
            'total' => $model->countAllResults(),
            'baru'  => $model->where('status', 'menunggu')->countAllResults(),
        ]);
    }

    public function keluhan()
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
    }

    public function detail($id)
    {
        $laporan = (new LaporanModel())->find($id);
        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }
        return view('petugas/detail', ['laporan' => $laporan]);
    }

    public function proses($id)
    {
        (new LaporanModel())->update($id, [
            'status'    => $this->request->getPost('status'),
            'tanggapan' => $this->request->getPost('tanggapan'),
        ]);
        return redirect()->to('/petugas/keluhan')->with('pesan', 'Laporan diperbarui.');
    }

    public function setujui($id)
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
    public function tolak($id)
    {
        $model   = new LaporanModel();
        $laporan = $model->find($id);
        $alasan  = trim((string) $this->request->getPost('alasan'));

        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($laporan['status'] === 'menunggu' && $alasan !== '') {
            $model->update($id, [
                'status'         => 'ditolak',
                'alasan_ditolak' => $alasan,
            ]);
        }

        return redirect()->back();
    }

    // BARU: menampilkan form balasan (view petugas/balasan)
    public function tanggap($id)
    {
        $laporan = (new LaporanModel())->find($id);
        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }
        return view('petugas/balasan', ['laporan' => $laporan]);
    }

    // BARU: menyimpan isi form balasan ke tabel tanggapan_laporan
    public function tanggapan($id)
    {
        helper('auth');

        $laporanModel = new LaporanModel();
        $laporan      = $laporanModel->find($id);
        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'tanggalPemeriksaan' => 'required|valid_date',
            'hasilPemeriksaan'   => 'required|max_length[500]',
            'tindakan'           => 'required|max_length[500]',
            'statusPenanganan'   => 'required|in_list[selesai,diproses,menunggu_pengadaan,diteruskan]',
            'target'             => 'permit_empty|valid_date',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        // tanda tangan: base64 dari canvas diubah jadi file PNG, diperiksa ulang di server
        $data = (string) $this->request->getPost('ttdData');
        if (! str_starts_with($data, 'data:image/png;base64,')) {
            return redirect()->back()->withInput();
        }
        $biner = base64_decode(substr($data, strpos($data, ',') + 1), true);
        if ($biner === false || strlen($biner) > 1048576 || ! @getimagesizefromstring($biner)) {
            return redirect()->back()->withInput();
        }

        $dir = FCPATH . 'uploads/tanda_tangan/petugas';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $namaTtd = bin2hex(random_bytes(8)) . '.png';
        file_put_contents($dir . '/' . $namaTtd, $biner);

        // pilihan form => [nilai enum di tanggapan_laporan, status di tabel laporan]
        // nilai enum harus sama persis dengan kolom status_penanganan (lihat catatan di bawah)
        $peta = [
            'selesai'            => ['selesai',            'selesai'],
            'diproses'           => ['diproses',           'diproses'],
            'menunggu_pengadaan' => ['menunggu_pengadaan', 'tindak_lanjut'],
            'diteruskan'         => ['diteruskan',         'tindak_lanjut'],
        ];
        [$enum, $statusLaporan] = $peta[$this->request->getPost('statusPenanganan')];

        $db = \Config\Database::connect();
        $db->transStart();

        (new TanggapanLaporanModel())->insert([
            'laporan_id'          => $id,
            'petugas_id'          => user_id(),
            'tanggal_pemeriksaan' => $this->request->getPost('tanggalPemeriksaan'),
            'hasil_pemeriksaan'   => trim((string) $this->request->getPost('hasilPemeriksaan')),
            'tindakan_dilakukan'  => trim((string) $this->request->getPost('tindakan')),
            'status_penanganan'   => $enum,
            'target_penyelesaian' => $this->request->getPost('target') ?: null,
            'ttd'                 => $namaTtd,
        ]);

        $laporanModel->update($id, ['status' => $statusLaporan]);

        $db->transComplete();

        return redirect()->to('/petugas/keluhan');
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