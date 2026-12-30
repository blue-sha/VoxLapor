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

        $foto = ! empty($user['foto_profil'])
            ? base_url('uploads/foto_profil/' . $user['foto_profil'])
            : 'default-profil.png';

        return view('User/profil', [
            'full_name'  => $user['full_name'],
            'email' => $user['email'],
            'foto'  => $foto,
            'jabatan' => $user['jabatan'] ?? '-'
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
        $file->move(FCPATH . 'uploads/foto_profil', $namaBaru);

        // hapus foto lama
        if (! empty($user['foto_profil']) && is_file(FCPATH . 'uploads/foto_profil/' . $user['foto_profil'])) {
            unlink(FCPATH . 'uploads/foto_profil/' . $user['foto_profil']);
        }

        $model->update(user_id(), ['foto_profil' => $namaBaru]);

        return redirect()->to('avatar/profil')->with('pesan','Pergantian telah sukses diganti');
    }
}