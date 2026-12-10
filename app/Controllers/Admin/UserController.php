<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class UserController extends BaseController
{
    public function index()
    {
        $data = [
            'users' => new UserModel()->get(),
        ];
        return view('Admin/users', $data);
    }
    public function new()
    {

    }
    public function create()
    {

    }
    public function show($user_id)
    {

    }
    public function edit($user_id)
    {

    }
    public function update($user_id)
    {

    }
    public function delete($user_id)
    {
        
    }
}
