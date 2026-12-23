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

        $model = new LaporanModel();
        return view('user/dashboard', [
            'total' => $model->countAllResults(),
            'baru'  => $model->where('status', 'menunggu')->countAllResults(),
            'laporan' => $model->orderBy('created_at', 'DESC')->paginate(6),
            'pager'   => $model->pager,
        ]);
    }

 public function riwayat()
    {
        $userId = user()->id; 
        
        $laporanModel = new LaporanModel();

        $data = [
            'laporan' => $laporanModel->where('user_id', $userId)
                                     ->orderBy('id', 'DESC')
                                     ->paginate(5, 'laporan'),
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
}