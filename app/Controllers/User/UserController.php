<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\DataMasterModel;
use App\Models\LaporanModel;
use App\Models\LokasiSarprasModel;

class UserController extends BaseController
{
    public function index()
    {
        helper('auth');

        $data = [
            'username' => user()->full_name ?: user()->username,
            'laporan'  => (new LaporanModel())->getLaporanByAny(['user_id' => user_id()]),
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
        $masterModel = new DataMasterModel();
        $lokasiModel = new LokasiSarprasModel(); // <-- Tambahkan ini

        $jurusanRows = $masterModel->getInputOptions('jurusan', true);
        $prodiRows   = $masterModel->getInputOptions('program studi', true);
        $tipeLokasiRows   = $masterModel->getInputOptions('tipe_lokasi', false);
        $jenisByTipeLokasi = [];

        foreach ($tipeLokasiRows as $tipe) {
            $tipeId    = (int) ($tipe['id'] ?? 0);
            $tipeLabel = trim((string) ($tipe['label'] ?? ''));
            if ($tipeId <= 0 || $tipeLabel === '') {
                continue;
            }
            $masterModel->ensureLainnyaExists('jenis', $tipeId);
            $jenisByTipeLokasi[$tipeLabel] = $masterModel->getInputOptions('jenis', false, $tipeId);
        }

        $prodiByParent = [];
        foreach ($prodiRows as $row) {
            $parentId = (int) ($row['parent_id'] ?? 0);
            if ($parentId > 0) {
                $prodiByParent[$parentId][] = $row['label'];
            }
        }

        $unitProgramTree = [];
        foreach ($jurusanRows as $jurusan) {
            $jurusanId = (int) $jurusan['id'];
            $unitProgramTree[$jurusan['label']] = $prodiByParent[$jurusanId] ?? [];
        }

        return view('User/Lapor', [
            'unitProgramTree' => $unitProgramTree,
            'jabatanOptions'  => $masterModel->getInputOptions('jabatan', true),
            'jenisOptions'    => $masterModel->getInputOptions('jenis', true),
            'dampakOptions'   => $masterModel->getInputOptions('dampak', true),
            'lokasiOptions'   => $lokasiModel->getDropdownOptions(), // <-- Tambahkan ini
            'jenisByTipeLokasi' => $jenisByTipeLokasi,
        ]);
    }
}
