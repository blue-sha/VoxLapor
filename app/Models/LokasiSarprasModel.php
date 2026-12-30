<?php

namespace App\Models;

use CodeIgniter\Model;

class LokasiSarprasModel extends Model
{
    protected $table            = 'lokasi_sarpras';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'tipe_lokasi',
        'nama_lokasi',
        'fungsi_lokasi',
        'jumlah_lantai',
        'ruangan_singkat',
        'latitude',
        'longitude',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'tipe_lokasi'     => 'required|max_length[255]',
        'nama_lokasi'     => 'required|max_length[255]',
        'fungsi_lokasi'   => 'required|max_length[255]',
        'jumlah_lantai'   => 'required|max_length[255]',
        'ruangan_singkat' => 'permit_empty|string',
        'latitude'        => 'permit_empty|decimal',
        'longitude'       => 'permit_empty|decimal',
    ];

    /**
     * Ambil seluruh lokasi terurut untuk kebutuhan peta / dashboard / dropdown.
     */
    public function getAllOrdered(?string $tipeLokasi = null): array
    {
        $builder = $this->builder();

        if ($tipeLokasi !== null && trim($tipeLokasi) !== '') {
            $builder->where('tipe_lokasi', trim($tipeLokasi));
        }

        return $builder
            ->orderBy('nama_lokasi', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Cari satu lokasi berdasarkan nama (case-insensitive).
     */
    public function findByNama(string $namaLokasi): ?array
    {
        $nama = trim($namaLokasi);
        if ($nama === '') {
            return null;
        }

        $row = $this->where('LOWER(nama_lokasi)', mb_strtolower($nama))->first();

        return is_array($row) ? $row : null;
    }

    /**
     * Format data lokasi agar siap dipakai peta Leaflet & panel detail di Dashboard.php.
     */
    public function getForDashboardMap(): array
    {
        $rows   = $this->getAllOrdered();
        $result = [];

        foreach ($rows as $row) {
            $key = $this->makeSlugKey((string) $row['nama_lokasi']) . '_' . (int) $row['id'];

            $result[$key] = [
                'id'              => (int) $row['id'],
                'key'             => $key,
                'tipe_lokasi'     => (string) $row['tipe_lokasi'],
                'nama'            => (string) $row['nama_lokasi'],
                'fungsi'          => (string) $row['fungsi_lokasi'],
                'jumlah_lantai'   => (string) $row['jumlah_lantai'],
                'ruangan_singkat' => (string) ($row['ruangan_singkat'] ?? ''),
                'lat'             => $row['latitude'] !== null ? (float) $row['latitude'] : null,
                'lng'             => $row['longitude'] !== null ? (float) $row['longitude'] : null,
            ];
        }

        return $result;
    }

    /**
     * Daftar opsi lokasi untuk select option di Lapor.php.
     */
    public function getDropdownOptions(): array
    {
        return $this->select(['id', 'nama_lokasi', 'tipe_lokasi', 'jumlah_lantai', 'latitude', 'longitude'])
            ->orderBy('nama_lokasi', 'ASC')
            ->findAll();
    }

    /**
     * Update koordinat latitude & longitude dari halaman pengaturan admin.
     */
    public function updateKoordinat(int $id, ?float $latitude, ?float $longitude): bool
    {
        return (bool) $this->update($id, [
            'latitude'  => $latitude,
            'longitude' => $longitude,
        ]);
    }

    /**
     * Upsert berdasarkan nama_lokasi agar seeder idempotent saat dijalankan ulang.
     */
    public function upsertByNama(array $data): int
    {
        $payload = [
            'tipe_lokasi'     => trim((string) ($data['tipe_lokasi'] ?? 'Gedung')),
            'nama_lokasi'     => trim((string) ($data['nama_lokasi'] ?? '')),
            'fungsi_lokasi'   => trim((string) ($data['fungsi_lokasi'] ?? 'Belum tercatat')),
            'jumlah_lantai'   => trim((string) ($data['jumlah_lantai'] ?? 'Tidak tercatat')),
            'ruangan_singkat' => trim(preg_replace('/\s+/', ' ', (string) ($data['ruangan_singkat'] ?? 'Belum tercatat')) ?? 'Belum tercatat'),
            'latitude'        => $data['latitude'] ?? null,
            'longitude'       => $data['longitude'] ?? null,
        ];

        $existing = $this->findByNama($payload['nama_lokasi']);
        if ($existing !== null) {
            $this->update((int) $existing['id'], $payload);
            return (int) $existing['id'];
        }

        return (int) $this->insert($payload, true);
    }

    private function makeSlugKey(string $text): string
    {
        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $text) ?? $text, '-'));
        return $slug !== '' ? $slug : 'lokasi';
    }
}
