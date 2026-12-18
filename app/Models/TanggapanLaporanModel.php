<?php

namespace App\Models;

use CodeIgniter\Model;
use InvalidArgumentException;

class TanggapanLaporanModel extends Model
{
    protected $table            = 'tanggapan_laporan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'laporan_id',
        'petugas_id',
        'tanggal_pemeriksaan',
        'hasil_pemeriksaan',
        'tindakan_dilakukan',
        'status_penanganan',
        'target_penyelesaian',
        'tanda_tangan'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    private const ALLOWED_DIRECTIONS = ['ASC', 'DESC'];

    public function getByLaporanId(int $laporan_id): array
    {
        if ($laporan_id <= 0) {
            throw new InvalidArgumentException('ID laporan harus berupa bilangan asli dan bulat.');
        }

        $row = $this->select(['tanggapan_laporan.*', 'petugas.full_name'])
            ->where('laporan_id', $laporan_id)
            ->join('users AS petugas', 'petugas.id = tanggapan_laporan.petugas_id', 'left')
            ->first();

        if (is_array($row)) {
            return $row;
        }

        if (is_object($row)) {
            return (array) $row;
        }

        return [];
    }


    public function simpanTanggapan(int $laporan_id, array $data = []): void
    {
        if ($laporan_id <= 0) {
            throw new InvalidArgumentException("ID laporan harus berupa bilangan asli dan bulat.");
        }

        if (empty($data['laporan_id'])) {
            throw new InvalidArgumentException("ID laporan wajib diisi.");
        }
    }
}
