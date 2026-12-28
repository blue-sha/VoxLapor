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
        $jurusanList    = $this->dataMaster->getInputOptions('jurusan', false);
        $prodiByJurusan = [];

        foreach (array_keys(DataMasterModel::CATEGORIES) as $kategori) {
            $isStrict = $this->dataMaster->isStrictCategory($kategori);

            if ($kategori === 'program studi') {
                foreach ($jurusanList as $jurusan) {
                    $jurusanId = (int) $jurusan['id'];
                    if (! $isStrict) {
                        $this->dataMaster->ensureLainnyaExists('program studi', $jurusanId);
                    }
                    $prodiByJurusan[$jurusanId] = $this->dataMaster->getInputOptions('program studi', false, $jurusanId);
                }
                $groupedOptions['program studi'] = [];
                continue;
            }

            if (! $isStrict) {
                $this->dataMaster->ensureLainnyaExists($kategori);
            }
            $groupedOptions[$kategori] = $this->dataMaster->getInputOptions($kategori, false);
        }

        $defaultJurusanId = ! empty($jurusanList) ? (int) $jurusanList[0]['id'] : null;

        return view('Admin/settings', [
            'categories'       => DataMasterModel::CATEGORIES,
            'groupedOptions'   => $groupedOptions,
            'jurusanList'      => $jurusanList,
            'prodiByJurusan'   => $prodiByJurusan,
            'defaultJurusanId' => $defaultJurusanId,
            'activeCategory'   => 'program studi',
        ]);
    }

    public function save(): ResponseInterface
    {
        $kategori    = trim((string) $this->request->getPost('kategori'));
        $useLainnya  = (string) $this->request->getPost('use_lainnya') === '1';
        $itemsJson   = (string) $this->request->getPost('items_json');
        $deletedJson = (string) $this->request->getPost('deleted_ids_json');
        $parentIdRaw = $this->request->getPost('parent_id');
        $parentId    = ($parentIdRaw !== null && $parentIdRaw !== '') ? (int) $parentIdRaw : null;
        $isStrict   = $this->dataMaster->isStrictCategory($kategori);
        $useLainnya = $isStrict ? false : ((string) $this->request->getPost('use_lainnya') === '1');

        if (! array_key_exists($kategori, DataMasterModel::CATEGORIES)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Kategori tidak valid.',
            ]);
        }

        if ($kategori === 'program studi' && ($parentId === null || $parentId <= 0)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Pilih jurusan terlebih dahulu.',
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
            $this->dataMaster->saveCategoryConfig($kategori, $useLainnya, $items, $deletedIds, $parentId);

            $updatedOptions = ($kategori === 'program studi')
                ? $this->dataMaster->getInputOptions('program studi', false, $parentId)
                : $this->dataMaster->getInputOptions($kategori, false);

            return $this->response->setJSON([
                'status'    => 'success',
                'message'   => 'Konfigurasi berhasil disimpan.',
                'parent_id' => $parentId,
                'data'      => $updatedOptions,
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Gagal menyimpan konfigurasi: ' . $e->getMessage(),
            ]);
        }
    }
}
