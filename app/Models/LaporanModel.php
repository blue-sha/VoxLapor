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

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    protected $allowCallbacks = false;

    public function generateNomorLaporan(): string
    {
        $prefix       = 'LAP';
        $tahunBulan   = date('Ym');
        $kepalaNomor  = $prefix . '-' . $tahunBulan;

        $terakhir = $this->select('nomor_laporan')
            ->like('nomor_laporan', $kepalaNomor, 'after')
            ->orderBy('nomor_laporan', 'DESC')
            ->first();

        $nomorBerikutnya = 1;

        if ($terakhir) {
            $digitTerakhir   = (int) substr($terakhir['nomor_laporan'], -4);
            $nomorBerikutnya = $digitTerakhir + 1;
        }

        if ($nomorBerikutnya > 9999) {
            throw new \RuntimeException('Kuota nomor laporan bulan ini sudah mencapai batas maksimal (9999)');
        }

        $urutan = str_pad((string) $nomorBerikutnya, 4, '0', STR_PAD_LEFT);

        return $kepalaNomor . '-' . $urutan;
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
            'laporan.status',
            'laporan.tanda_tangan',
            'laporan.alasan_ditolak',
            'laporan.petugas_id',
            'laporan.user_id',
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
            $laporanId = (int) $filters['laporan_id'];
            if ($laporanId <= 0) {
                throw new InvalidArgumentException('ID laporan harus berupa bilangan bulat positif.');
            }

            $single = $builder->where('laporan.id', $laporanId)->first();
            if (! is_array($single) || $single === []) {
                return [];
            }

            $single['foto_dokumentasi'] = $this->getFotoDokumentasi($laporanId);
            return $single;
        }

        if (! empty($filters['user_id'])) {
            $builder->where('laporan.user_id', (int) $filters['user_id']);
        }

        if (! empty($filters['status'])) {
            $statuses = is_array($filters['status'])
                ? $filters['status']
                : array_map('trim', explode(',', (string) $filters['status']));

            $statuses = array_values(array_filter(
                $statuses,
                static fn($s) => is_scalar($s) && (string) $s !== ''
            ));

            if ($statuses !== []) {
                if (count($statuses) === 1) {
                    $builder->where('laporan.status', (string) $statuses[0]);
                } else {
                    $builder->whereIn('laporan.status', $statuses);
                }
            }
        }

        if (! empty($filters['date'])) {
            $dateColumn     = $filters['date_column'] ?? 'laporan.created_at';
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

            $builder->where("{$column} >=", date('Y-m-d 00:00:00', $timestamp))
                ->where("{$column} <=", date('Y-m-d 23:59:59', $timestamp));
        }

        $builder->orderBy('laporan.created_at', 'DESC');

        $rows = $builder->findAll($limit);
        return $this->attachFotoDokumentasi($rows);
    }

    public function getFotoDokumentasi(int $laporanId, ?string $kategori = null): array
    {
        $fotoModel = new FotoDokumentasi();
        $builder   = $fotoModel->where('laporan_id', $laporanId);

        if ($kategori !== null) {
            $builder->where('kategori', $kategori);
        }

        return $builder->orderBy('id', 'ASC')->findAll();
    }

    public function attachFotoDokumentasi(array $rows): array
    {
        if ($rows === []) {
            return [];
        }

        $ids = array_values(array_unique(array_filter(array_map(
            static fn($r) => isset($r['id']) ? (int) $r['id'] : 0,
            $rows
        ))));

        if ($ids === []) {
            return $rows;
        }

        $fotoRows = (new FotoDokumentasi())
            ->whereIn('laporan_id', $ids)
            ->orderBy('id', 'ASC')
            ->findAll();

        $grouped = [];
        foreach ($fotoRows as $foto) {
            $grouped[(int) $foto['laporan_id']][] = $foto;
        }

        foreach ($rows as &$row) {
            $row['foto_dokumentasi'] = $grouped[(int) $row['id']] ?? [];
        }
        unset($row);

        return $rows;
    }

    public function updateStatusLaporan(int $lap_id, string $statusBaru, ?int $pet_id = null): bool
    {
        $allowedTransition = [
            'menunggu'             => ['diproses', 'ditolak'],
            'diproses'             => ['tindak lanjut', 'menunggu pengesahan'],
            'menunggu pengesahan'  => ['selesai', 'tindak lanjut'],
            'tindak lanjut'        => ['menunggu pengesahan', 'ditolak', 'diproses'],
            'selesai'              => [],
            'ditolak'              => [],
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
    }
    /**
     * Hitung jumlah laporan per gedung (case-insensitive, seluruh data di DB).
     * Mengembalikan array map: ['gedung p2t' => 3, ...]
     *
     * @return array<string, int>
     */
    public function getJumlahLaporanPerGedung(): array
    {
        $rows = $this->select('LOWER(TRIM(gedung)) AS gedung_key, COUNT(*) AS jumlah')
            ->where('gedung IS NOT NULL')
            ->where("TRIM(gedung) !=", '')
            ->groupBy('LOWER(TRIM(gedung))')
            ->findAll();

        $counts = [];
        foreach ($rows as $row) {
            $key = (string) ($row['gedung_key'] ?? '');
            if ($key !== '') {
                $counts[$key] = (int) ($row['jumlah'] ?? 0);
            }
        }

        return $counts;
    }
}
