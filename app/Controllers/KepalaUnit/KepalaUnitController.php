<?php

namespace App\Controllers\KepalaUnit;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class KepalaUnitController extends BaseController
{
    public function index()
    {
        return view('KepalaUnit/dashboard');
    }
}
