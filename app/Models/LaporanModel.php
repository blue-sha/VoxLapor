<?php

namespace App\Models;

use CodeIgniter\Model;

class LaporanModel extends Model
{
    protected $table            = 'laporan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nomor_laporan',
        'nama_pelapor',
        'no_identitas',
        'jabatan',
        'unit_program',
        'kontak',
        'gedung',
        'lantai',
        'ruangan',
        'objek',
        'keluhan',
        'tanggal_ditemukan',
        'dampak',
        'prioritas',
        'foto',
        'tanda_tangan',
        'status',
        'petugas_id',
        'user_id',
        'tanggapan',
        'alasan_ditolak'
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
    protected $allowCallbacks = false;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function generateNomorLaporan()
    {
        $prefix = "LAP";
        $tahunBulan = date('Ym');
        $kepalaNomor = $prefix . "-" . $tahunBulan;

        $terakhir = $this->select('nomor_laporan')
            ->like('nomor_laporan', $kepalaNomor, 'after')
            ->orderBy('nomor_laporan', 'DESC')
            ->first();

        $nomorBerikutnya = 1;

        if ($terakhir) {
            $digitTerakhir = (int) substr($terakhir['nomor_laporan'], -4);
            $nomorBerikutnya = $digitTerakhir + 1;
        }

        if ($nomorBerikutnya > 9999) {
            throw new \RuntimeException(('Kuota nomor laporan bulan ini sudah mencapai batas maksimal (9999)'));
        }

        $urutan = str_pad((string) $nomorBerikutnya, 4, 0, STR_PAD_LEFT);

        return $kepalaNomor . "-" . $urutan;
    }

    public function getLaporanWithUsers($lap_id = false)
    {
        $laporan = $this->select('laporan.*, 
        pel.username AS pelapor_username,
        pel.email AS pelapor_email,
        pet.username AS petugas_username,
        pet.email AS petugas_email,
        pet.full_name AS petugas_full_name');

        $laporan->join('users as pel', 'pel.id = laporan.user_id', 'left');

        $laporan->join('users as pet', 'pet.id = laporan.petugas_id', 'left');

        if ($lap_id === false) {
            return $this->findAll();
        }

        return $this->where("laporan.id", $lap_id)->first();
    }

    public function getLaporanByUser(int $user_id)
    {
        $laporan = $this->select('laporan.*')
            ->orderBy('nomor_laporan', 'DESC')
            ->where('laporan.user_id', $user_id)
            ->findAll(5);

        return $laporan;
    }

    public function updateStatusLaporan(int $lap_id, string $statusBaru, ?int $pet_id = null): bool
    {
        $allowedTransition = [
            'menunggu' => ['diproses', 'ditolak'],
            'diproses' => ['selesai', 'tindak lanjut'],
            'tindak lanjut' => ['selesai', 'ditolak'],
            'selesai' => [],
            'ditolak' => [],
        ];

        $laporan = $this->find($lap_id);
        if (! $laporan) {
            return false;
        }

        $statusSekarang = $laporan['status'];

        if ($statusSekarang === $statusBaru) {
            return true;
        }

        $tujuanDiizinkan = $allowedTransition[$statusSekarang] ?? [];

        if (! in_array($statusBaru, $tujuanDiizinkan, true)) {
            return false;
        }

        $dataUpdate = ['status' => $statusBaru];
        if ($pet_id !== null) {
            $dataUpdate['petugas_id'] = $pet_id;
        }

        return (bool) $this->update($lap_id, $dataUpdate);

        // $statusValid = ['menunggu', 'diproses', 'selesai', 'tindak lanjut', 'ditolak'];

        // if(!in_array($statusBaru, $statusValid, true)){
        //     return "Status baru tidak valid, mohon beri status yang valid dan terdaftar";
        // }
        // $this->update($lap_id, [
        //     'status'    => $statusBaru,
        //     'petugas_id' => $pet_id,
        // ]);
    }

    // public function getStatistikBulanan($status = false){

    // }
}
