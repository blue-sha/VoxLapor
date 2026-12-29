<?php

namespace App\Controllers;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Models\LaporanModel;
use App\Models\UserModel;

class PublicController extends BaseController
{
    public function index()
    {
        helper('auth');

        if (! logged_in()) {
            return view('Home');
        }
        if (in_groups('admin')) {
            return redirect()->to('admin/dashboard');
        }
        if (in_groups('kepalaunit')) {
            return redirect()->to('kepalaunit/dashboard');
        }
        if (in_groups('petugas')) {
            return redirect()->to('petugas/dashboard');
        }
        if (in_groups('user')) {
            return redirect()->to('user/dashboard');
        }
    }

    public function beranda()
    {
        return view('Home');
    }

    public function detail(int $id)
    {
        helper('auth');
        if (! logged_in()) {
            return view('Home');
        }
        if (in_groups('admin')) {
            return redirect()->to('admin/detail/' . $id);
        }
        if (in_groups('kepalaunit')) {
            return redirect()->to('kepalaunit/detail/' . $id);
        }
        if (in_groups('petugas')) {
            return redirect()->to('petugas/detail/' . $id);
        }
        if (in_groups('user')) {
            return redirect()->to('user/hide' . $id);
        }
    }

    public function hide(): RedirectResponse
    {
        $ref = (string) ($this->request->getPost('ref') ?? '');
        if ($ref === '') {
            return redirect()->back()->with('error', 'Referensi data tidak valid.');
        }

        try {
            $encrypter = \Config\Services::encrypter();
            $decoded   = base64_decode($ref, true);
            if ($decoded === false) {
                throw new \RuntimeException('Token rusak.');
            }
            $id = (int) $encrypter->decrypt($decoded);
        } catch (\Throwable) {
            return redirect()->back()->with('error', 'Token tidak valid atau kedaluwarsa.');
        }

        if ($id <= 0) {
            throw PageNotFoundException::forPageNotFound('Data tidak ditemukan.');
        }

        $userId = (int) (user_id() ?? 0);
        if ($userId <= 0) {
            return redirect()->to(url_to('login'));
        }

        $userModel   = new UserModel();
        $currentUser = $userModel->getUsersWithRole(['user_id' => $userId]);
        $role        = (string) ($currentUser['role'] ?? 'user');

        $laporanModel = new LaporanModel();
        $laporan      = $laporanModel->find($id);
        if (! is_array($laporan)) {
            throw PageNotFoundException::forPageNotFound('Laporan tidak ditemukan.');
        }

        // Cek hak akses lintas role di satu tempat
        $allowed = match ($role) {
            'admin', 'kepalaunit' => true,
            'petugas'             => (int) ($laporan['petugas_id'] ?? 0) === $userId,
            'user'                => (int) ($laporan['user_id'] ?? 0) === $userId,
            default               => false,
        };

        if (! $allowed) {
            return redirect()->back()->with('error', 'Anda tidak berhak menyembunyikan data ini.');
        }

        // Eksekusi hide (sesuaikan kolom/soft delete di modelmu)
        $laporanModel->update($id, ['is_hidden' => 1]);

        return redirect()->back()->with('success', 'Data berhasil disembunyikan.');
    }
}
