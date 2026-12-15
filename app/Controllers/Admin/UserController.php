<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use InvalidArgumentException;
use Myth\Auth\Password;
use RuntimeException;

class UserController extends BaseController
{
    protected UserModel $userModel;
    protected array $usersWithRole = [];
    public function __construct() {
        $this->userModel = new UserModel();
        $this->usersWithRole = $this->userModel->getUsersWithRole();
    }
    public function index()
    {
        $total = count($this->usersWithRole);
        $rekapUser = [];

        foreach($this->usersWithRole as $user) {
            $role = $user['role'] ?? 'tidak diketahui';

            if (! isset($rekapUser[$role])) {
                $rekapUser[$role] = 0;
            }

            $rekapUser[$role]++;
        }

        $data = [
            'users' => $this->usersWithRole,
            'totalUser' => $total,
            'totalAdmin' => $rekapUser['admin'],
            'totalPetugas' => $rekapUser['petugas'],
            'totalPengguna' => $rekapUser['user'],
        ];
        return view('Admin/users', $data);
    }
    public function create()
    {
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $email = $this->request->getPost('email');
        $username = $this->request->getPost('username');
        $namaLengkap = $this->request->getPost('namaLengkap');
        $pass = Password::hash($this->request->getPost('password'));
        $role = $this->request->getPost('role');

        $idRole = 0;

        if($role === 'user'){
            $idRole = 1;
        } else if ($role === 'petugas') {
            $idRole = 2;
        } else {
            $idRole = 3;
        }

        $db->transStart();

        $this->userModel->insert([
            'username' => $username,
            'email' => $email,
            'full_name' => $namaLengkap,
            'password_hash' => $pass,
            'active' => '1' ?? 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $userId = $this->userModel->getInsertID();

        $db->table('auth_groups_users')->insert([
            'group_id' => $idRole,
            'user_id' => $userId,
        ]);

        $db->transComplete();

        if($db->transStatus() === false){
            return redirect()->back()->withInput()->with('error', 'Gagal membuat user dan menetapkan group.');
        }

        return redirect()->to('admin/users')->with('success', 'User berhasil dibuat dan didaftarkan ke group.');
    }

    public function update(int $user_id)
    {
        $userLama = $this->userModel->getUsersWithRole(['user_id' => $user_id]);
        
        if (! $userLama){
            throw PageNotFoundException::forPageNotFound("Data user dengan ID {$user_id} tidak ditemukan.");
        }
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $idRole = 0;

        $data = [
            'namaLengkap' => $this->request->getPost('namaLengkapEdit'),
            'username'  => $this->request->getPost('usernameEdit'),
            'email'     => $this->request->getPost('emailEdit'),
            'role'      => $this->request->getPost('roleEdit'),
        ];

        if($data['role'] === 'user'){
            $idRole = 1;
        } else if ($data['role'] === 'petugas') {
            $idRole = 2;
        } else {
            $idRole = 3;
        }

        $db->transStart();

        $this->userModel->update($user_id, [
            'username' => $data['username'],
            'full_name'=> $data['namaLengkap'],
            'email'    => $data['email'],
            'updated_at' => $now,
        ]);

        $db->table('auth_groups_users')->where('user_id', $user_id)->update(['group_id' => $idRole]);

        $db->transComplete();

        if($db->transStatus() === false){
            return redirect()->back()->withInput()->with('error', 'Gagal memperbaharui data pengguna beserta role miliknya.');
        }


        return redirect()->to('admin/users')->with('success', 'Pengguna berhasil diperbaharui datanya.');
    }
    public function delete(int $user_id)
    {
        $user = $this->userModel->getUsersWithRole(['user_id' => $user_id]);
        $adminCount = count($this->userModel->getUsersWithRole(['role' => 'admin']));
        if (! $user){
            throw PageNotFoundException::forPageNotFound("Data user dengan ID {$user_id} tidak ditemukan.");
        }
        if ($user_id == user_id()){
            throw new InvalidArgumentException("Anda tidak dapat menghapus akun anda sendiri.");
        }
        if($adminCount <= 1 && $user['role'] === 'admin'){
            throw new InvalidArgumentException("Akun admin wajib ada satu tanpa terkecuali.");
        }

        $db = \Config\Database::connect();

        $db->transStart();

        $this->userModel->delete($user_id);
        $db->table('auth_groups_users')->where('user_id', $user_id)->delete();
        $db->transComplete();

        if($db->transStatus() === false){
            return redirect()->back()->withInput()->with('error', 'Gagal menghapus pengguna.');
        }

        return redirect()->to('admin/users')->with('success', 'Berhasil menghapus pengguna.');
    }
}
