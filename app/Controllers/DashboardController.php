<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    public function index()
    {
        helper('auth');
        
        if (in_groups('admin')) {
            return redirect()->to('/admin/dashboard');
        }

        if (in_groups('kepalaunit')) {
            return redirect()->to('/kepalaunit/dashboard');
        }

        if (in_groups('petugas')) {
            return redirect()->to('/petugas/dashboard');
        }

        if (in_groups('user')) {
            return redirect()->to('/user/dashboard');
        }

        return redirect()->to('/logout')->with('error', 'Akun tidak memiliki hak akses yang valid.');
    }
}