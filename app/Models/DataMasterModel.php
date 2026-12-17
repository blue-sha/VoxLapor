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
    protected $allowedFields    = ['kategori', 'label', 'urutan', 'is_aktif', 'created_at', 'updated_at'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public const CATEGORIES = [
        'program studi' => 'Unit Program Studi',
        'jabatan'       => 'Jabatan',
        'gedung'        => 'Gedung',
        'lantai'        => 'Lantai',
        'ruangan/lab'   => 'Ruangan / Lab',
        'jenis'         => 'Jenis Keluhan',
        'dampak'        => 'Dampak',
    ];

    public function getInputOptions(string $kategori, bool $onlyActive = false): array
    {
        if (! array_key_exists($kategori, self::CATEGORIES)) {
            throw new InvalidArgumentException("Kategori '{$kategori}' tidak valid.");
        }

        $builder = $this->select(['id', 'kategori', 'label', 'urutan', 'is_aktif'])
            ->where('kategori', $kategori);

        if ($onlyActive) {
            $builder->where('is_aktif', 1);
        }

        return $builder
            ->orderBy('urutan', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    public function ensureLainnyaExists(string $kategori): array
    {
        $existing = $this->where('kategori', $kategori)
            ->where('label', 'Lainnya')
            ->first();

        if ($existing) {
            return $existing;
        }

        $maxUrutan = (int) ($this->selectMax('urutan')->where('kategori', $kategori)->first()['urutan'] ?? 0);

        $id = $this->insert([
            'kategori' => $kategori,
            'label'    => 'Lainnya',
            'urutan'   => $maxUrutan + 1,
            'is_aktif' => 1,
        ], true);

        return $this->find($id);
    }

    public function saveCategoryConfig(string $kategori, bool $useLainnya, array $items, array $deletedIds = []): void
    {
        if (! array_key_exists($kategori, self::CATEGORIES)) {
            throw new InvalidArgumentException("Kategori '{$kategori}' tidak valid.");
        }

        $db = $this->db;
        $db->transStart();

        // Pastikan record "Lainnya" ada di kategori ini
        $lainnyaRow = $this->ensureLainnyaExists($kategori);
        $lainnyaId  = (int) $lainnyaRow['id'];

        // Hapus item yang dihapus (kecuali "Lainnya")
        $cleanDeletedIds = array_values(array_unique(array_filter(
            array_map('intval', $deletedIds),
            static fn (int $id): bool => $id > 0 && $id !== $lainnyaId
        )));

        if ($cleanDeletedIds !== []) {
            $this->where('kategori', $kategori)
                ->whereIn('id', $cleanDeletedIds)
                ->delete();
        }

        $urutanCounter = 1;
        $lainnyaProcessed = false;

        foreach ($items as $item) {
            $id    = isset($item['id']) && $item['id'] !== '' ? (int) $item['id'] : null;
            $label = trim((string) ($item['label'] ?? ''));

            if ($label === '') {
                continue;
            }

            // Jika ini item "Lainnya"
            if ($id === $lainnyaId || strcasecmp($label, 'Lainnya') === 0) {
                $this->update($lainnyaId, [
                    'label'    => 'Lainnya',
                    'urutan'   => $urutanCounter++,
                    'is_aktif' => $useLainnya ? 1 : 0,
                ]);
                $lainnyaProcessed = true;
                continue;
            }

            if ($id !== null && $id > 0) {
                $existing = $this->where('kategori', $kategori)->where('id', $id)->first();
                if ($existing) {
                    $this->update($id, [
                        'label'    => $label,
                        'urutan'   => $urutanCounter++,
                        'is_aktif' => 1,
                    ]);
                }
            } else {
                $this->insert([
                    'kategori' => $kategori,
                    'label'    => $label,
                    'urutan'   => $urutanCounter++,
                    'is_aktif' => 1,
                ]);
            }
        }

        // Jika "Lainnya" tidak ada di array $items (misal terhapus di payload), pastikan tetap ada & terupdate
        if (! $lainnyaProcessed) {
            $this->update($lainnyaId, [
                'label'    => 'Lainnya',
                'urutan'   => $urutanCounter++,
                'is_aktif' => $useLainnya ? 1 : 0,
            ]);
        }

        $db->transComplete();
    }
}