<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\LaporanModel;
use App\Models\PengesahanLaporanModel;
use App\Models\TanggapanLaporanModel;

class PengesahanController extends BaseController
{
    protected LaporanModel $laporanModel;
    protected PengesahanLaporanModel $pengesahanLaporanModel;
    protected TanggapanLaporanModel $tanggapanLaporanModel;

    public function __construct()
    {
        $this->laporanModel = new LaporanModel();
        $this->pengesahanLaporanModel = new PengesahanlaporanModel();
        $this->tanggapanLaporanModel = new TanggapanLaporanModel();
    }
    public function index()
    {
        
    }
    public function sahkan($laporan_id){

    }
    public function tambahKepalaUnit() {

    }
    public function updateKepalaUnit() {

    }
}
