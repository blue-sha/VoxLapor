<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DataMasterModel;
use App\Models\LokasiSarprasModel;
use CodeIgniter\HTTP\ResponseInterface;

class SettingController extends BaseController
{
    protected DataMasterModel $dataMaster;
    protected LokasiSarprasModel $lokasiModel;

    public function __construct()
    {
        $this->dataMaster  = new DataMasterModel();
        $this->lokasiModel = new LokasiSarprasModel();
    }

    public function index()
    {
        $groupedOptions    = [];
        $jurusanList       = $this->dataMaster->getInputOptions('jurusan', false);
        $tipeLokasiList    = $this->dataMaster->getInputOptions('tipe_lokasi', false);
        $prodiByJurusan    = [];
        $jenisByTipeLokasi = [];

        foreach (array_keys(DataMasterModel::CATEGORIES) as $kategori) {
            $isStrict = $this->dataMaster->isStrictCategory($kategori);

            if ($kategori === 'program studi') {
                foreach ($jurusanList as $jurusan) {
                    $jurusanId = (int) $jurusan['id'];
                    $prodiByJurusan[$jurusanId] = $this->dataMaster->getInputOptions('program studi', false, $jurusanId);
                }
                $groupedOptions['program studi'] = [];
                continue;
            }

            if ($kategori === 'jenis') {
                foreach ($tipeLokasiList as $tipe) {
                    $tipeId = (int) $tipe['id'];
                    $this->dataMaster->ensureLainnyaExists('jenis', $tipeId);
                    $jenisByTipeLokasi[$tipeId] = $this->dataMaster->getInputOptions('jenis', false, $tipeId);
                }
                $groupedOptions['jenis'] = [];
                continue;
            }

            if (! $isStrict) {
                $this->dataMaster->ensureLainnyaExists($kategori);
            }
            $groupedOptions[$kategori] = $this->dataMaster->getInputOptions($kategori, false);
        }

        $defaultJurusanId    = ! empty($jurusanList) ? (int) $jurusanList[0]['id'] : null;
        $defaultTipeLokasiId = ! empty($tipeLokasiList) ? (int) $tipeLokasiList[0]['id'] : null;

        // Data untuk section Lokasi Sarpras (satu halaman dengan settings)
        $lokasiList = $this->lokasiModel->getAllOrdered();
        $tipeRows   = $this->dataMaster->getInputOptions('tipe_lokasi', true);

        $tipeLokasiOptions = array_map(
            static fn(array $r): string => (string) $r['label'],
            $tipeRows
        );
        if ($tipeLokasiOptions === []) {
            $tipeLokasiOptions = [
                'Gedung',
                'Fasilitas Umum',
                'Area Terbuka & Olahraga',
                'Sanitasi & Air',
                'Utilitas & Energi',
            ];
        }

        return view('Admin/settings', [
            'categories'          => DataMasterModel::CATEGORIES,
            'groupedOptions'      => $groupedOptions,
            'jurusanList'         => $jurusanList,
            'prodiByJurusan'      => $prodiByJurusan,
            'tipeLokasiList'      => $tipeLokasiList,
            'jenisByTipeLokasi'   => $jenisByTipeLokasi,
            'defaultJurusanId'    => $defaultJurusanId,
            'defaultTipeLokasiId' => $defaultTipeLokasiId,
            'activeCategory'      => 'program studi',
            'lokasiList'          => $lokasiList,
            'tipeLokasiOptions'   => $tipeLokasiOptions,
        ]);
    }

    public function save(): ResponseInterface
    {
        $kategori     = trim((string) $this->request->getPost('kategori'));
        $itemsJson    = (string) $this->request->getPost('items_json');
        $deletedJson  = (string) $this->request->getPost('deleted_ids_json');
        $tipeSyncJson = (string) $this->request->getPost('tipe_sync_json');
        $parentIdRaw  = $this->request->getPost('parent_id');
        $parentId     = ($parentIdRaw !== null && $parentIdRaw !== '') ? (int) $parentIdRaw : null;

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

        if ($kategori === 'jenis' && ($parentId === null || $parentId <= 0)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Pilih tipe lokasi terlebih dahulu.',
            ]);
        }

        $items      = json_decode($itemsJson, true);
        $deletedIds = json_decode($deletedJson, true);
        $tipeSync   = json_decode($tipeSyncJson, true);

        if (! is_array($items)) {
            $items = [];
        }
        if (! is_array($deletedIds)) {
            $deletedIds = [];
        }
        if (! is_array($tipeSync)) {
            $tipeSync = [];
        }

        try {
            $this->dataMaster->saveCategoryConfig($kategori, $useLainnya, $items, $deletedIds, $parentId);

            // Sinkronisasi rename tipe_lokasi ke tabel lokasi_sarpras
            if ($kategori === 'tipe_lokasi' && $tipeSync !== []) {
                foreach ($tipeSync as $pair) {
                    $oldLabel = trim((string) ($pair['old_label'] ?? ''));
                    $newLabel = trim((string) ($pair['new_label'] ?? ''));
                    if ($oldLabel !== '' && $newLabel !== '' && strcasecmp($oldLabel, $newLabel) !== 0) {
                        $this->dataMaster->syncTipeLokasiAcrossTables($oldLabel, $newLabel);
                    }
                }
            }

            $hasParent = in_array($kategori, ['program studi', 'jenis'], true);
            $updatedOptions = $hasParent
                ? $this->dataMaster->getInputOptions($kategori, false, $parentId)
                : $this->dataMaster->getInputOptions($kategori, false);

            return $this->response->setJSON([
                'status'    => 'success',
                'message'   => 'Konfigurasi berhasil disimpan.',
                'parent_id' => $parentId,
                'data'      => $updatedOptions,
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Gagal menyimpan konfigurasi: ' . $e->getMessage(),
            ]);
        }
    }
}
