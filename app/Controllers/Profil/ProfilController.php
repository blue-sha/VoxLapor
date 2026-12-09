<?php

namespace App\Controllers\Profil;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ProfilController extends BaseController
{
    public function index()
    {
        helper('auth');

        $user  = (new UserModel())->find(user_id());
        $email = strtolower(trim($user['email']));

        // foto upload dulu, kalau belum ada pakai Gravatar
        $foto = ! empty($user['foto'])
            ? base_url('uploads/profil/' . $user['foto'])
            : 'https://www.gravatar.com/avatar/' . md5($email) . '?s=200&d=identicon';

        return view('User/profil', [
            'full_name'  => $user['full_name'] ?: $user['username'],
            'email' => $user['email'],
            'foto'  => $foto,
        ]);
    }

   public function update()
    {
        helper('auth');

        $rules = [
            'foto' => 'uploaded[foto]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]|max_size[foto,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back();
        }

        $model = new UserModel();
        $user  = $model->find(user_id());
        $file  = $this->request->getFile('foto');

        $namaBaru = $file->getRandomName();
        $file->move(FCPATH . 'uploads/profil', $namaBaru);

        // hapus foto lama
        if (! empty($user['foto']) && is_file(FCPATH . 'uploads/profil/' . $user['foto'])) {
            unlink(FCPATH . 'uploads/profil/' . $user['foto']);
        }

        $model->update(user_id(), ['foto' => $namaBaru]);

        return redirect()->to('avatar/profil');
    }
}