<?php

namespace App\Models;

use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Model;
use DomainException;
use InvalidArgumentException;
use RuntimeException;

class PengesahanLaporanModel extends Model
{
    protected $table            = 'pengesahan_laporan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['laporan_id', 'pihak_role', 'pihak_label', 'nama', 'jabatan', 'tanggal', 'tanda_tangan', 'user_id'];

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

    private const URUTAN_ROLE = ['pelapor', 'petugas', 'kepala_unit'];

    public function initPengesahanLaporan(int $laporan_id, array $dataPelapor = []): bool
    {
        if ($laporan_id <= 0) {
            throw new InvalidArgumentException('ID laporan harus berupa bilangan asli dan bulat.');
        }

        $existing = $this->where('laporan_id', $laporan_id)->countAllResults();
        if ($existing > 0){
            return true;
        }

        $pelaporUserId = isset($dataPelapor['user_id']) && (int) $dataPelapor['user_id'] > 0 ? (int) $dataPelapor['user_id'] : null;

        $rows = [
            [
                'laporan_id' => $laporan_id,
                'pihak_role' => 'pelapor',
                'pihak_label' => 'Pelapor/Pengguna Ruangan',
                'nama' => $dataPelapor['nama'] ?? null,
                'jabatan' => null,
                'tanggal' => $dataPelapor['tanggal'] ?? date('Y-m-d'),
                'tanda_tangan' => $dataPelapor['tanda_tangan'] ?? null,
                'user_id' => $pelaporuserId,
            ],
            [
                'laporan_id' => $laporan_id,
                'pihak_role' => 'petugas',
                'pihak_label' => 'Petugas Penerima Laporan',
                'nama' => null,
                'jabatan' => null, 
                'tanggal'      => null,
                'tanda_tangan' => null,
                'user_id'      => null,
            ],
            [
                'laporan_id'   => $laporan_id,
                'pihak_role'   => 'kepala_unit',
                'pihak_label'  => 'Ketua Laboratorium/Kepala Unit',
                'nama'         => null,
                'jabatan' => null,
                'tanggal'      => null,
                'tanda_tangan' => null,
                'user_id'      => null,
            ],
        ];

        $db = $this->db;
        $db->transStart();

        try {
            $inserted = $this->insertBatch($rows);
            $db->transComplete();

            if ($inserted === false || $db->transStart() === false) {
                throw new RuntimeException('Gagal menginisialisasi data pengesahan laporan.');
            }

            return true;
        } catch (DatabaseException $e) {
            $db->transRollback();
            throw new RuntimeException('Terjadi kesalahan database saat menginisialisasi pengesahan.', 0, $e);
        }
    }
    public function getByLaporanId(int $laporan_id): array{
        if ($laporan_id <= 0) {
            throw new InvalidArgumentException('ID laporan harus berupa bilangan asli dan bulat.');
        }

        return $this->select([
            'pengesahan_laporan.id',
            'pengesahan_laporan.laporan_id',
            'pengesahan_laporan.pihak_role',
            'pengesahan_laporan.pihak_label',
            'pengesahan_laporan.nama',
            'pengesahan_laporan.tanggal',
            'pengesahan_laporan.tanda_tangan',
            'pengesahan_laporan.user_id',
            'pengesahan_laporan.created_at',
        ])
        ->where('pengesahan_laporan.laporan_id', $laporan_id)
        ->orderBy('pengesahan_laporan.created_at', 'DESC')
        ->findAll();
    }
    public function updatePihakPengesahan(int $laporan_id, string $pihak_role, array $data): bool
    {
        if ($laporan_id <= 0) {
            throw new InvalidArgumentException('ID laporan harus berupa bilangan asli dan bulat.');
        }

        if (! in_array($pihak_role, self::URUTAN_ROLE, true)) {
            throw new InvalidArgumentException("Role pihak pengesahan '{$pihak_role}' tidak valid.");
        }

        if ($pihak_role === 'pelapor') {
            throw new DomainException('Data pengesahan laporan diinisialisasi saat pembuatan laporan');
        }

        $nama       = trim((string) ($data['nama'] ?? ''));
        $jabatan    = trim((string) ($data['jabatan'] ?? ''));
        $tanggal    = trim((string) ($data['tanggal'] ?? date('Y-m-d')));
        $tandaTangan = $data['tanda_tangan'] ?? null;
        $userId     = isset($data['user_id']) ? (int) $data['user_id'] : 0;

        if ($nama === '') {
            throw new InvalidArgumentException('Nama pihak wajib diisi.');
        }

        if ($pihak_role === 'kepala_unit' && $jabatan === '') {
            throw new InvalidArgumentException('Jabatan wajib diisi untuk ketua laboratorium/kepala unit.');
        }
        if ($userId <= 0) {
            throw new InvalidArgumentException('ID user pengesah harus valid.');
        }

        $rows = $this->where('laporan_id', $laporan_id)->findAll();
        if (empty($rows)){
            throw new DomainException("Data pengesahan untuk laporan #{$laporan_id} belum diinisialisasi");
        }

        $byRole = [];
        foreach ($rows as $row) {
            $byRole[$row{'pihak_role'}] = $row;
        }

        if (isset($byRole['pihak_role'])) {
            throw new DomainException("Slot pengesahan untuk role '{$pihak_role} tidak ditemukan.'");
        }

        $indexTarget = array_search($pihak_role, self::URUTAN_ROLE, true);
        for ($i = 0; $i < $indexTarget; $i++) {
            $prevRole = self::URUTAN_ROLE[$i];
            $prevRow = $byRole[$prevRole] ?? null;

            if(! $this->isSudahDisahkan($prevRow)) {
                throw new DomainException(
                    "Pengesahan '{$pihak_role}' belum dapat dilakukan sebelum '{$prevRole}' selesai mengesahkan."
                );
            }
        }

        $payload = [
            'nama'         => $nama,
            'jabatan'      => $jabatan,
            'tanggal'      => $tanggal,
            'tanda_tangan' => $tandaTangan,
            'user_id'      => $userId,
        ];

        try {
            $updated = $this->where('laporan_id', $laporan_id)
                ->where('pihak_role', $pihak_role)
                ->set($payload)
                ->update();
            
                if ($updated === false) {
                    throw new RuntimeException("Gagal memperbarui data pengesahan untuk role '{$pihak_role}'.");
                }

                return true;
        } catch (DatabaseException $e) {
            throw new RuntimeException("Kesalahan database saat memperbarui pengesahan.", 0, $e);
        }
    }

    private function isSudahDisahkan(?array $row): bool
    {
        if ($row === null) {
            return false;
        }

        return ! empty($row['nama']);
    }
}
