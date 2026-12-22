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

    public function detail($id)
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
            'tanggapan'         => $tanggapan,
            'status_penanganan' => $statusPenanganan,
            'namaPetugas' => $namaPetugas
        ]);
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
    public function menunggu_pengesahan($id)
    {
        $model   = new LaporanModel();
        $laporan = $model->find($id);

        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($laporan['status'] === 'diproses') {
            $model->update($id, ['status' => 'menunggu pengesahan']);
        }

        return redirect()->back();
    }


    public function tanggap($id)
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

    public function lihat($id)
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
    public function tanggapan($id)
    {
        helper('auth');

        $laporanModel   = new LaporanModel();
        $tanggapanModel = new TanggapanLaporanModel();

        $laporan = $laporanModel->find($id);
        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        $tanggapanLama = $tanggapanModel->where('laporan_id', $id)->first();
        $isEdit        = ! empty($tanggapanLama);

        $rules = [
            'tanggalPemeriksaan' => 'required|valid_date',
            'hasilPemeriksaan'   => 'required|max_length[500]',
            'tindakan'           => 'required|max_length[500]',
            'statusPenanganan'   => 'required|in_list[selesai,dalam proses,menunggu pengadaan/penggantian,diteruskan ke unit terkait]',
            'target'             => 'permit_empty|valid_date',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        // pengubah tanda tangan menjadi png (wajib saat buat baru, opsional saat edit jika tidak digambar ulang)
        $namaTtd = $tanggapanLama['ttd'] ?? null;
        $data    = (string) $this->request->getPost('ttdData');

        if ($data !== '') {
            if (! str_starts_with($data, 'data:image/png;base64,')) {
                return redirect()->back()->withInput();
            }
            $biner = base64_decode(substr($data, strpos($data, ',') + 1), true);
            if ($biner === false || strlen($biner) > 1048576 || ! @getimagesizefromstring($biner)) {
                return redirect()->back()->withInput();
            }

            $dir = FCPATH . 'uploads/tandatangan/petugas';
            if (! is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            $namaTtdBaru = bin2hex(random_bytes(8)) . '.png';
            file_put_contents($dir . '/' . $namaTtdBaru, $biner);

            if (! empty($tanggapanLama['ttd']) && is_file($dir . '/' . $tanggapanLama['ttd'])) {
                @unlink($dir . '/' . $tanggapanLama['ttd']);
            }

            $namaTtd = $namaTtdBaru;
        } elseif (! $isEdit) {
            return redirect()->back()->withInput();
        }

        // pilihan form
        $peta = [
            'selesai'                        => ['selesai',                        'diproses'],
            'dalam proses'                   => ['dalam proses',                   'diproses'],
            'menunggu pengadaan/penggantian' => ['menunggu pengadaan/penggantian', 'tindak lanjut'],
            'diteruskan ke unit terkait'     => ['diteruskan ke unit terkait',     'tindak lanjut'],
        ];
        [$enum, $statusLaporan] = $peta[$this->request->getPost('statusPenanganan')];

        $payload = [
            'laporan_id'          => $id,
            'petugas_id'          => user_id(),
            'tanggal_pemeriksaan' => $this->request->getPost('tanggalPemeriksaan'),
            'hasil_pemeriksaan'   => trim((string) $this->request->getPost('hasilPemeriksaan')),
            'tindakan_dilakukan'  => trim((string) $this->request->getPost('tindakan')),
            'status_penanganan'   => $enum,
            'target_penyelesaian' => $this->request->getPost('target') ?: null,
            'ttd'                 => $namaTtd,
        ];

        $db = \Config\Database::connect();
        $db->transStart();

        if ($isEdit) {
            $tanggapanModel->update($tanggapanLama['id'], $payload);
        } else {
            $tanggapanModel->insert($payload);
        }

        $laporanModel->update($id, ['status' => $statusLaporan]);

        $db->transComplete();

        return redirect()->to('/petugas/detail/' . $laporan['id']);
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
