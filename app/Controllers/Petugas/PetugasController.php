<?php

namespace App\Controllers\Petugas;

use CodeIgniter\Exceptions\PageNotFoundException;
use App\Controllers\BaseController;
use App\Models\LaporanModel;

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
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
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

    public function tolak($id)
    {
        $model   = new LaporanModel();
        $laporan = $model->find($id);

        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($laporan['status'] === 'menunggu') {
            $model->update($id, ['status' => 'ditolak']);
        }

        return redirect()->back();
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
