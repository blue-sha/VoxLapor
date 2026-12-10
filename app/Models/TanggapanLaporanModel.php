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
    protected $allowedFields    = ['laporan_id', 'petugas_id', 'tanggal_pemeriksaan', 'hasil_pemeriksaan', 
    'tindakan_dilakukan', 'status_penanganan', 'target_penyelesaian','ttd'];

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

    public function getByLaporanId(int $laporan_id, string $order = "DESC"): array {
        if ($laporan_id <= 0) {
            throw new InvalidArgumentException("ID laporan harus berupa bilangan asli dan bulat.");
        }

        $direction = strtoupper(trim($order));
        if (! in_array($direction, self::ALLOWED_DIRECTIONS, true)) {
            throw new InvalidArgumentException("Arah urutan '{$order}' tidak valid. Gunakan 'ASC' atau 'DESC'.");
        }

        return $this->where('laporan_id', $laporan_id)->orderBy('created_at', $direction)->findAll();
    }

    public function simpanTanggapan(int $laporan_id, array $data = []): void
    {
        if ($laporan_id <= 0) {
            throw new InvalidArgumentException("ID laporan harus berupa bilangan asli dan bulat.");
        }

        if(empty($data['laporan_id'])){
            throw new InvalidArgumentException("ID laporan wajib diisi.");
        }
    }
}
