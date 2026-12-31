<?php

namespace App\Models;

use CodeIgniter\Model;
use InvalidArgumentException;

class DataMasterModel extends Model
{
    protected $table            = 'data_master';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['kategori', 'parent_id', 'label', 'urutan', 'is_aktif', 'created_at', 'updated_at'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public const CATEGORIES = [
        'program studi' => 'Unit Program Studi',
        'jurusan'       => 'Jurusan',
        'jenis'         => 'Jenis Keluhan / Objek',
        'tipe_lokasi'   => 'Tipe Lokasi',
        'jabatan'       => 'Jabatan',
        'dampak'        => 'Dampak',
    ];

    public const STRICT_CATEGORIES = [
        'jurusan',
        'program studi',
        'tipe_lokasi',
    ];

    public function isStrictCategory(string $kategori): bool
    {
        return in_array($kategori, self::STRICT_CATEGORIES, true);
    }

    public function getInputOptions(string $kategori, bool $onlyActive = false, ?int $parentId = null): array
    {
        if (! array_key_exists($kategori, self::CATEGORIES)) {
            throw new InvalidArgumentException("Kategori '{$kategori}' tidak valid.");
        }

        $builder = $this->select(['id', 'kategori', 'parent_id', 'label', 'urutan', 'is_aktif'])
            ->where('kategori', $kategori);

        if ($parentId !== null) {
            $builder->where('parent_id', $parentId);
        }

        if ($onlyActive) {
            $builder->where('is_aktif', 1);
        }

        return $builder
            ->orderBy('urutan', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    public function ensureLainnyaExists(string $kategori, ?int $parentId = null): array
    {
        if ($this->isStrictCategory($kategori)) {
            throw new InvalidArgumentException("Kategori '{$kategori}' tidak boleh memiliki opsi Lainnya.");
        }
        $builder = $this->where('kategori', $kategori)
            ->where('label', 'Lainnya');

        if ($parentId !== null) {
            $builder->where('parent_id', $parentId);
        }

        $existing = $builder->first();
        if ($existing) {
            return $existing;
        }

        $maxBuilder = $this->selectMax('urutan')->where('kategori', $kategori);
        if ($parentId !== null) {
            $maxBuilder->where('parent_id', $parentId);
        }
        $maxUrutan = (int) ($maxBuilder->first()['urutan'] ?? 0);

        $id = $this->insert([
            'kategori'  => $kategori,
            'parent_id' => $parentId,
            'label'     => 'Lainnya',
            'urutan'    => $maxUrutan + 1,
            'is_aktif'  => 1,
        ], true);

        return $this->find($id);
    }

    public function saveCategoryConfig(
        string $kategori,
        bool $useLainnya,
        array $items,
        array $deletedIds = [],
        ?int $parentId = null
    ): void {
        if (! array_key_exists($kategori, self::CATEGORIES)) {
            throw new InvalidArgumentException("Kategori '{$kategori}' tidak valid.");
        }

        $hasParentCategory = in_array($kategori, ['program studi', 'jenis'], true);
        $effectiveParentId = $hasParentCategory ? $parentId : null;
        if ($hasParentCategory && ($effectiveParentId === null || $effectiveParentId <= 0)) {
            throw new InvalidArgumentException("Parent wajib dipilih untuk kategori '{$kategori}'.");
        }

        $db = $this->db;
        $db->transStart();

        $isStrict         = $this->isStrictCategory($kategori);
        $effectiveLainnya = $isStrict ? false : $useLainnya;

        $lainnyaId = null;
        if (! $isStrict) {
            $lainnyaRow = $this->ensureLainnyaExists($kategori, $effectiveParentId);
            $lainnyaId  = (int) $lainnyaRow['id'];
        }

        $cleanDeletedIds = array_values(array_unique(array_filter(
            array_map('intval', $deletedIds),
            static fn(int $id): bool => $id > 0 && ($lainnyaId === null || $id !== $lainnyaId)
        )));

        if ($cleanDeletedIds !== []) {
            $delBuilder = $this->where('kategori', $kategori)
                ->whereIn('id', $cleanDeletedIds);
            if ($effectiveParentId !== null) {
                $delBuilder->where('parent_id', $effectiveParentId);
            }
            $delBuilder->delete();
        }

        $urutanCounter    = 1;
        $lainnyaProcessed = false;

        foreach ($items as $item) {
            $id    = isset($item['id']) && $item['id'] !== '' ? (int) $item['id'] : null;
            $label = trim((string) ($item['label'] ?? ''));

            if ($label === '') {
                continue;
            }

            if (! $isStrict && ($id === $lainnyaId || strcasecmp($label, 'Lainnya') === 0)) {
                $this->update($lainnyaId, [
                    'parent_id' => $effectiveParentId,
                    'label'     => 'Lainnya',
                    'urutan'    => $urutanCounter++,
                    'is_aktif'  => $effectiveLainnya ? 1 : 0,
                ]);
                $lainnyaProcessed = true;
                continue;
            }

            if ($id !== null && $id > 0) {
                $findBuilder = $this->where('kategori', $kategori)->where('id', $id);
                if ($effectiveParentId !== null) {
                    $findBuilder->where('parent_id', $effectiveParentId);
                }
                if ($findBuilder->first()) {
                    $this->update($id, [
                        'parent_id' => $effectiveParentId,
                        'label'     => $label,
                        'urutan'    => $urutanCounter++,
                        'is_aktif'  => 1,
                    ]);
                }
            } else {
                $this->insert([
                    'kategori'  => $kategori,
                    'parent_id' => $effectiveParentId,
                    'label'     => $label,
                    'urutan'    => $urutanCounter++,
                    'is_aktif'  => 1,
                ]);
            }
        }

        if (! $isStrict && ! $lainnyaProcessed && $lainnyaId !== null) {
            $this->update($lainnyaId, [
                'parent_id' => $effectiveParentId,
                'label'     => 'Lainnya',
                'urutan'    => $urutanCounter++,
                'is_aktif'  => $effectiveLainnya ? 1 : 0,
            ]);
        }

        $db->transComplete();
    }

    public function syncTipeLokasiAcrossTables(string $oldLabel, string $newLabel): void
    {
        $oldClean = trim($oldLabel);
        $newClean = trim($newLabel);
        if ($newClean === '') {
            return;
        }

        $db = $this->db;
        $db->transStart();

        if ($oldClean !== '' && strcasecmp($oldClean, $newClean) !== 0) {
            $db->table('data_master')
                ->where('kategori', 'tipe_lokasi')
                ->where('LOWER(label)', mb_strtolower($oldClean))
                ->update(['label' => $newClean, 'updated_at' => date('Y-m-d H:i:s')]);

            $db->table('lokasi_sarpras')
                ->where('LOWER(tipe_lokasi)', mb_strtolower($oldClean))
                ->update(['tipe_lokasi' => $newClean, 'updated_at' => date('Y-m-d H:i:s')]);
        }

        $exists = $db->table('data_master')
            ->where('kategori', 'tipe_lokasi')
            ->where('LOWER(label)', mb_strtolower($newClean))
            ->get()
            ->getRowArray();

        if (! $exists) {
            $maxUrutan = (int) ($db->table('data_master')
                ->selectMax('urutan')
                ->where('kategori', 'tipe_lokasi')
                ->get()
                ->getRowArray()['urutan'] ?? 0);

            $db->table('data_master')->insert([
                'kategori'   => 'tipe_lokasi',
                'parent_id'  => null,
                'label'      => $newClean,
                'urutan'     => $maxUrutan + 1,
                'is_aktif'   => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }

        $db->transComplete();
    }
}
