<?php

namespace App\Models;

use CodeIgniter\Model;
use InvalidArgumentException;
use DateTimeInterface;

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
        'tanggal_laporan',
        'gedung',
        'lantai',
        'ruangan',
        'objek',
        'keluhan',
        'tanggal_ditemukan',
        'dampak',
        'prioritas',
        'foto',
        'status',
        'tanda_tangan',
        'alasan_ditolak',
        'petugas_id',
        'user_id',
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

    public function generateNomorLaporan(): string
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

    public function getLaporanByAny(array $filters = [], ?int $limit = null): array
    {
        $builder = $this->select([
            'laporan.id',
            'laporan.nomor_laporan',
            'laporan.nama_pelapor',
            'laporan.no_identitas',
            'laporan.jabatan',
            'laporan.unit_program',
            'laporan.kontak',
            'laporan.tanggal_laporan',
            'laporan.gedung',
            'laporan.lantai',
            'laporan.ruangan',
            'laporan.objek',
            'laporan.keluhan',
            'laporan.tanggal_ditemukan',
            'laporan.dampak',
            'laporan.prioritas',
            'laporan.foto',
            'laporan.status',
            'laporan.tanda_tangan',
            'laporan.created_at',
            'pelapor.username AS pelapor_username',
            'pelapor.email AS pelapor_email',
            'petugas.username AS petugas_username',
            'petugas.full_name AS petugas_nama_lengkap',
            'petugas.email AS petugas_email',
        ])
            ->join('users AS pelapor', 'pelapor.id = laporan.user_id', 'left')
            ->join('users AS petugas', 'petugas.id = laporan.petugas_id', 'left');

        if (! empty($filters['laporan_id'])) {
            $laporan_id = (int) $filters['laporan_id'];
            if ($laporan_id <= 0) {
                throw new InvalidArgumentException('ID laporan harus berupa bilangan bulat positif.');
            }

            $single = $builder->where('laporan.id', $laporan_id)->first();
            return is_array($single) ? $single : [];
        }

        if (! empty($filters['user_id'])) {
            $builder->where('laporan.user_id', (int) $filters['user_id']);
        }

        if (! empty($filters['status'])) {
            $builder->where('laporan.status', (string) $filters['status']);
        }

        if (! empty($filters['date'])) {
            $dateColumn = $filters['date_column'] ?? 'laporan.created_at';

            // Batasi kolom yang diizinkan agar aman dari SQL injection
            $allowedColumns = [
                'created_at'              => 'laporan.created_at',
                'laporan.created_at'      => 'laporan.created_at',
                'tanggal_laporan'         => 'laporan.tanggal_laporan',
                'laporan.tanggal_laporan' => 'laporan.tanggal_laporan',
            ];

            $column = $allowedColumns[$dateColumn] ?? 'laporan.created_at';

            $timestamp = $filters['date'] instanceof DateTimeInterface
                ? $filters['date']->getTimestamp()
                : strtotime((string) $filters['date']);

            if ($timestamp === false) {
                throw new InvalidArgumentException('Format filter date tidak valid.');
            }

            $startOfDay = date('Y-m-d 00:00:00', $timestamp);
            $endOfDay   = date('Y-m-d 23:59:59', $timestamp);

            $builder->where("{$column} >=", $startOfDay)
                ->where("{$column} <=", $endOfDay);
        }

        $builder->orderBy('laporan.created_at', 'DESC');

        return $builder->findAll($limit);
    }


    // public function getLaporanWithUsers(?int $lap_id = null): array{
    //     $laporan = $this->select('laporan.*, 
    //     pel.username AS pelapor_username,
    //     pel.email AS pelapor_email,
    //     pet.username AS petugas_username,
    //     pet.email AS petugas_email,
    //     pet.full_name AS petugas_full_name');

    //     $laporan->join('users as pel', 'pel.id = laporan.user_id', 'left');

    //     $laporan->join('users as pet', 'pet.id = laporan.petugas_id', 'left');

    //     if ($lap_id === false){
    //         return $this->findAll();
    //     }

    //     return $this->where("laporan.id", $lap_id)->first();
    // }

    // public function getLaporanByUser(int $user_id, ?string $status): array
    // {
    //     if ($user_id <= 0){
    //         throw new InvalidArgumentException('ID pengguna harus berupa bilangan asli dan bulat.');
    //     }

    //     $builder = $this->select([
    //         'laporan.nomor_laporan',
    //         'laporan.nama_pelapor',
    //         'laporan.no_identitas',
    //         'laporan.jabatan',
    //         'laporan.unit_program',
    //         'laporan.kontak',
    //         'laporan.gedung',
    //         'laporan.lantai',
    //         'laporan.ruangan',
    //         'laporan.objek',
    //         'laporan.keluhan',
    //         'laporan.tanggal_ditemukan',
    //         'laporan.dampak',
    //         'laporan.prioritas',
    //         'laporan.foto',
    //         'laporan.status',
    //         'laporan_created_at',
    //     ])
    //     ->



    //     // $laporan = $this->select('laporan.*')
    //     //     ->where('laporan.user_id', $user_id)
    //     //     ->findAll();

    //     // return $laporan;
    // }

    public function updateStatusLaporan(int $lap_id, string $statusBaru, ?int $pet_id = null): bool
    {
        $allowedTransition = [
            'menunggu' => ['diproses', 'ditolak'],
            'diproses' => ['tindak lanjut', 'menunggu pengesahan'],
            'menunggu pengesahan' => ['selesai'],
            'tindak lanjut' => ['menunggu pengesahan', 'ditolak'],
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
