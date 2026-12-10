<?php

namespace App\Controllers;

class PublicController extends BaseController
{
    public function index()
    {
        helper('auth');

        if(! logged_in()) {
            return view('Home');
        }
        if (in_groups('admin')) {
            return redirect()->to('admin/dashboard');
        }
        if (in_groups('petugas')) {
            return redirect()->to('petugas/dashboard');
        }
        if (in_groups('user')) {
            return redirect()->to('user/dashboard');
        }
    }

    public function beranda() {
        return view('Home');
    }

    public function login()
    {
        $data = [
            'config' => config('Auth'),
        ];
        return view('Auth/login', $data);
    }
    public function register()
    {
        $data = [
            'config' => config('Auth'),
        ];
        return view('Auth/register', $data);
    }
}
