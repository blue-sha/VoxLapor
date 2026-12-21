<?php

namespace App\Controllers\User;
use App\Controllers\BaseController;
use App\Models\LaporanModel;

use function PHPUnit\Framework\returnValueMap;

class UserController extends BaseController
{
    public function index()
    {
        helper('auth');

        $data = [
            'username' => user()->full_name ?: user()->username,
            'laporan' => (new LaporanModel())->getLaporanByAny(['user_id' => user_id()]),
            ];
    
        return view('User/Dashboard', $data);
    }

 public function riwayat()
    {
        $userId = user()->id; 
        
        $laporanModel = new LaporanModel();

        $data = [
            'laporan' => $laporanModel->where('user_id', $userId)
                                     ->orderBy('id', 'DESC')
                                     ->paginate(10, 'laporan'),
            'pager'   => $laporanModel->pager,
        ];

        return view('User/riwayat', $data);
    }
    public function profil()
    {
        return view('User/profil');
    }
    public function tanggapan()
    {
        return view('user/tanggapan');
    }
    public function lapor()
    {
        return view('User/Lapor');
    }
}