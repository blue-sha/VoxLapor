<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use InvalidArgumentException;
use Myth\Auth\Password;

class UserController extends BaseController
{
    protected UserModel $userModel;
    protected array $usersWithRole = [];

    public function __construct()
    {
        $this->userModel     = new UserModel();
        $this->usersWithRole = $this->userModel->getUsersWithRole();
    }

    public function index()
    {
        $total     = count($this->usersWithRole);
        $rekapUser = [];

        foreach ($this->usersWithRole as $user) {
            $role = $user['role'] ?? 'tidak diketahui';
            $rekapUser[$role] = ($rekapUser[$role] ?? 0) + 1;
        }

        return view('Admin/users', [
            'users'           => $this->usersWithRole,
            'totalUser'       => $total,
            'totalAdmin'      => $rekapUser['admin'] ?? 0,
            'totalKepalaUnit' => $rekapUser['kepalaunit'] ?? 0,
            'totalPetugas'    => $rekapUser['petugas'] ?? 0,
            'totalPengguna'   => $rekapUser['user'] ?? 0,
        ]);
    }

    public function generatePassword(): ResponseInterface
    {
        return $this->response->setJSON([
            'password' => $this->userModel->generatePassword(),
        ]);
    }

    public function track(int $user_id): ResponseInterface
    {
        try {
            $info = $this->userModel->trackUser($user_id);
            return $this->response->setJSON([
                'ok'   => true,
                'data' => $info,
            ]);
        } catch (InvalidArgumentException $e) {
            return $this->response->setStatusCode(404)->setJSON([
                'ok'      => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function create()
    {
        $db  = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $email       = trim((string) $this->request->getPost('email'));
        $username    = trim((string) $this->request->getPost('username'));
        $namaLengkap = trim((string) $this->request->getPost('namaLengkap'));
        $rawPassword = (string) $this->request->getPost('password');
        $role        = (int) $this->request->getPost('role');
        $jabatan     = trim((string) $this->request->getPost('jabatan'));

        $rules = [
            'username' => ['rules' => 'required|alpha_numeric_space|min_length[3]|max_length[30]'],
            'email'    => ['rules' => 'required|valid_email'],
            'password' => ['rules' => 'required|min_length[6]'],
            'role'     => ['rules' => 'required|in_list[1,2,3,4]'],
        ];

        if ($role === 3) {
            $rules['jabatan'] = ['rules' => 'required|max_length[100]'];
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $deletedConflict = $this->userModel
            ->onlyDeleted()
            ->groupStart()
                ->where('username', $username)
                ->orWhere('email', $email)
            ->groupEnd()
            ->first();

        $activeConflict = $this->userModel
            ->groupStart()
                ->where('username', $username)
                ->orWhere('email', $email)
            ->groupEnd()
            ->first();

        $customErrors = [];

        if ($deletedConflict !== null) {
            $pesan = 'Username / Email telah digunakan oleh akun yang telah dihapus';
            if ($deletedConflict['username'] === $username) {
                $customErrors['username'] = $pesan;
            }
            if ($deletedConflict['email'] === $email) {
                $customErrors['email'] = $pesan;
            }
        }

        if ($activeConflict !== null) {
            $pesan = 'Username / Email telah digunakan oleh pengguna lain';
            if ($activeConflict['username'] === $username) {
                $customErrors['username'] = $pesan;
            }
            if ($activeConflict['email'] === $email) {
                $customErrors['email'] = $pesan;
            }
        }

        if (! empty($customErrors)) {
            return redirect()->back()->withInput()->with('errors', $customErrors);
        }

        $db->transStart();

        $this->userModel->insert([
            'username'      => $username,
            'email'         => $email,
            'full_name'     => $namaLengkap,
            'password_hash' => Password::hash($rawPassword),
            'jabatan'       => $role === 3 ? $jabatan : null,
            'active'        => 1,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        $userId = $this->userModel->getInsertID();

        $db->table('auth_groups_users')->insert([
            'group_id' => $role,
            'user_id'  => $userId,
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal membuat user dan menetapkan group.');
        }

        return redirect()->to('admin/users')->with(
            'success',
            "User berhasil dibuat. Password awal: <b>" . esc($rawPassword) . "</b>"
        );
    }

    public function update(int $user_id)
    {
        $userLama = $this->userModel->getUsersWithRole(['user_id' => $user_id]);

        if (! $userLama) {
            throw PageNotFoundException::forPageNotFound("Data user dengan ID {$user_id} tidak ditemukan.");
        }

        $db  = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $isSelf       = ((int) $user_id === (int) user_id());
        $rolePost     = $this->request->getPost('roleEdit');
        $effectiveRole = $isSelf
            ? match ($userLama['role'] ?? '') {
                'user'       => 1,
                'petugas'    => 2,
                'kepalaunit' => 3,
                'admin'      => 4,
                default      => 0,
            }
            : (int) $rolePost;

        $jabatan = trim((string) $this->request->getPost('jabatanEdit'));

        if ($effectiveRole === 3 && $jabatan === '') {
            return redirect()->back()->withInput()->with('errors', [
                'jabatanEdit' => 'Jabatan wajib diisi untuk role Kepala Unit/Lab.',
            ]);
        }

        $namaLengkap = trim((string) $this->request->getPost('namaLengkapEdit'));
        $username    = trim((string) $this->request->getPost('usernameEdit'));
        $email       = trim((string) $this->request->getPost('emailEdit'));

        $db->transStart();

        $this->userModel->update($user_id, [
            'username'   => $username,
            'full_name'  => $namaLengkap,
            'email'      => $email,
            'jabatan'    => $effectiveRole === 3 ? $jabatan : null,
            'updated_at' => $now,
        ]);

        if (! $isSelf && $effectiveRole > 0) {
            $db->table('auth_groups_users')
                ->where('user_id', $user_id)
                ->update(['group_id' => $effectiveRole]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbaharui data pengguna beserta role miliknya.');
        }

        return redirect()->to('admin/users')->with('success', 'Pengguna berhasil diperbaharui datanya.');
    }

    public function delete(int $user_id)
    {
        $user = $this->userModel->getUsersWithRole(['user_id' => $user_id]);
        $adminCount = count($this->userModel->getUsersWithRole(['role' => 'admin']));
        if (! $user) {
            throw PageNotFoundException::forPageNotFound("Data user dengan ID {$user_id} tidak ditemukan.");
        }
        if ($user_id == user_id()) {
            throw new InvalidArgumentException("Anda tidak dapat menghapus akun anda sendiri.");
        }
        if ($adminCount <= 1 && $user['role'] === 'admin') {
            throw new InvalidArgumentException("Akun admin wajib ada satu tanpa terkecuali.");
        }

        $db = \Config\Database::connect();

        $db->transStart();

        $this->userModel->delete($user_id);
        $db->table('auth_groups_users')->where('user_id', $user_id)->delete();
        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal menghapus pengguna.');
        }

        return redirect()->to('admin/users')->with('success', 'Berhasil menghapus pengguna.');
    }

    public function activation(int $user_id)
    {
        $state = $this->request->getPost('state');

        if ($state === 'activation') {
            $this->userModel->update($user_id, ['active' => 1 ?? '1']);
            return redirect()->to('admin/users')->with('success', 'Berhasil mengaktifkan pengguna');
        } else {
            $this->userModel->update($user_id, ['active' => 0 ?? '0']);
            return redirect()->to('admin/users')->with('success', 'Berhasil menonaktifkan pengguna');
        }
    }

    public function deleted()
    {
        $data = [
            'deleted_user' => $this->userModel->getUsersWithRole(['only_deleted' => true]),
        ];

        return view('Admin/deletedUser', $data);
    }
}
