<?php

namespace App\Models;

use CodeIgniter\Model;
use InvalidArgumentException;
use RuntimeException;
use CodeIgniter\Database\Exceptions\DatabaseException;
use App\Models\LaporanModel;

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
        'tanda_tangan',
        'catatan_revisi',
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
            throw new InvalidArgumentException('ID laporan harus berupa bilangan asli dan bulat.');
        }

        $petugasId = isset($data['petugas_id']) ? (int) $data['petugas_id'] : 0;
        if ($petugasId <= 0) {
            throw new InvalidArgumentException('ID petugas wajib diisi dan valid.');
        }

        $tanggalPemeriksaan = trim((string) ($data['tanggal_pemeriksaan'] ?? ''));
        $hasilPemeriksaan   = trim((string) ($data['hasil_pemeriksaan'] ?? ''));
        $tindakanDilakukan  = trim((string) ($data['tindakan_dilakukan'] ?? ''));
        $statusPenanganan   = trim((string) ($data['status_penanganan'] ?? ''));
        $laporanModel = new LaporanModel();

        if ($tanggalPemeriksaan === '' || $hasilPemeriksaan === '' || $tindakanDilakukan === '' || $statusPenanganan === '') {
            throw new InvalidArgumentException('Data tanggapan wajib belum lengkap.');
        }

        $payload = [
            'laporan_id'          => $laporan_id,
            'petugas_id'          => $petugasId,
            'tanggal_pemeriksaan' => $tanggalPemeriksaan,
            'hasil_pemeriksaan'   => $hasilPemeriksaan,
            'tindakan_dilakukan'  => $tindakanDilakukan,
            'status_penanganan'   => $statusPenanganan,
            'target_penyelesaian' => $data['target_penyelesaian'] ?? null,
            'tanda_tangan'        => $data['tanda_tangan'] ?? null,
        ];

        $existing = $this->where('laporan_id', $laporan_id)->first();

        try {
            if ($existing !== null) {
                $ok = $this->update((int) $existing['id'], $payload);
                if ($ok === false) {
                    throw new RuntimeException('Gagal memperbarui data tanggapan laporan.');
                }
                return;
            }

            $inserted = $this->insert($payload, false);
            if ($inserted === false) {
                throw new RuntimeException('Gagal menyimpan data tanggapan laporan.');
            }
            $laporanModel->update($laporan_id, ['petugas_id' => $petugasId]);
        } catch (DatabaseException $e) {
            throw new RuntimeException('Kesalahan database saat menyimpan tanggapan laporan.', 0, $e);
        }
    }
}
