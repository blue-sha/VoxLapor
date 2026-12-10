<?php

namespace App\Controllers\Export;
use App\Controllers\BaseController;

class ExportController extends BaseController
{
    public function index()
    {

        return view('User/export');
    }
}