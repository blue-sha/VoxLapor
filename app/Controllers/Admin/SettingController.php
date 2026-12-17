<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DataMasterModel;
use CodeIgniter\HTTP\ResponseInterface;

class SettingController extends BaseController
{
    protected DataMasterModel $dataMaster;

    public function __construct()
    {
        $this->dataMaster = new DataMasterModel();
    }

    public function index()
    {
        $groupedOptions = [];

        foreach (array_keys(DataMasterModel::CATEGORIES) as $kategori) {
            $this->dataMaster->ensureLainnyaExists($kategori);
            $groupedOptions[$kategori] = $this->dataMaster->getInputOptions($kategori, false);
        }

        return view('Admin/settings', [
            'categories'     => DataMasterModel::CATEGORIES,
            'groupedOptions' => $groupedOptions,
            'activeCategory' => 'program studi',
        ]);
    }

    public function save(): ResponseInterface
    {
        $kategori   = trim((string) $this->request->getPost('kategori'));
        $useLainnya = (string) $this->request->getPost('use_lainnya') === '1';
        $itemsJson  = (string) $this->request->getPost('items_json');
        $deletedJson = (string) $this->request->getPost('deleted_ids_json');

        if (! array_key_exists($kategori, DataMasterModel::CATEGORIES)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Kategori tidak valid.',
            ]);
        }

        $items = json_decode($itemsJson, true);
        if (! is_array($items)) {
            $items = [];
        }

        $deletedIds = json_decode($deletedJson, true);
        if (! is_array($deletedIds)) {
            $deletedIds = [];
        }

        try {
            $this->dataMaster->saveCategoryConfig($kategori, $useLainnya, $items, $deletedIds);
            $updatedOptions = $this->dataMaster->getInputOptions($kategori, false);

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Konfigurasi berhasil disimpan.',
                'data'    => $updatedOptions,
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Gagal menyimpan konfigurasi: ' . $e->getMessage(),
            ]);
        }
    }
}