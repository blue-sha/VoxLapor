<?php

namespace App\Controllers\User;
use App\Controllers\BaseController;
use App\Models\LaporanModel;

class UserController extends BaseController
{
    public function index()
    {
        helper('auth');

        $data = [
            'username' => user()->full_name ?: user()->username,
            'laporan' => (new LaporanModel())->getLaporanByUser(user_id()),
            'hideNavbar' => true,
        ];

        return view('User/Dashboard', $data);
    }
}