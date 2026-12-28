<?php

namespace App\Models;

use CodeIgniter\Model;
use InvalidArgumentException;

class FotoDokumentasi extends Model
{
    protected $table         = 'foto_dokumentasi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'laporan_id',
        'tanggapan_id',
        'kategori',
        'file_path',
        'keterangan',
        'uploaded_by',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';


    public function upload(
        array $files,
        int $laporanId,
        string $kategori = 'keluhan',
        ?int $tanggapanId = null,
        ?int $uploadedBy = null,
        ?string $keterangan = null
    ): array {
        $kategori = in_array($kategori, ['keluhan', 'perbaikan'], true) ? $kategori : 'keluhan';
        $folder   = $kategori === 'keluhan' ? 'laporan' : 'balasan';
        $targetDir = FCPATH . 'uploads/' . $folder;

        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $insertedIds = [];

        foreach ($files as $file) {
            if (
                ! $file->isValid()
                || $file->hasMoved()
                || ! in_array($file->getMimeType(), ['image/jpeg', 'image/png'], true)
                || $file->getSizeByUnit('mb') > 2
            ) {
                continue;
            }

            $namaFile     = $file->getRandomName();
            $relativePath = 'uploads/' . $folder . '/' . $namaFile;

            $file->move($targetDir, $namaFile);

            $id = $this->insert([
                'laporan_id'   => $laporanId,
                'tanggapan_id' => $tanggapanId,
                'kategori'     => $kategori,
                'file_path'    => $relativePath,
                'keterangan'   => $keterangan,
                'uploaded_by'  => $uploadedBy,
            ], true);

            if ($id !== false) {
                $insertedIds[] = (int) $id;
            }
        }

        return $insertedIds;
    }

    public function getFotoById(
        ?int $laporanId = null,
        ?int $tanggapanId = null,
        ?string $kategori = null
    ): array {
        if ($laporanId === null && $tanggapanId === null) {
            throw new \InvalidArgumentException(
                'Minimal salah satu dari laporanId atau tanggapanId harus diisi.'
            );
        }

        if ($laporanId !== null && $laporanId <= 0) {
            throw new \InvalidArgumentException('laporanId harus berupa bilangan bulat positif.');
        }

        if ($tanggapanId !== null && $tanggapanId <= 0) {
            throw new \InvalidArgumentException('tanggapanId harus berupa bilangan bulat positif.');
        }

        $builder = $this->select([
            'id',
            'laporan_id',
            'tanggapan_id',
            'kategori',
            'file_path',
            'keterangan',
            'uploaded_by',
            'created_at',
            'updated_at',
        ]);

        if ($laporanId !== null && $tanggapanId !== null) {
            // Ambil foto yang terikat ke laporan tersebut ATAU tanggapan tersebut
            $builder->groupStart()
                ->where('laporan_id', $laporanId)
                ->orWhere('tanggapan_id', $tanggapanId)
                ->groupEnd();
        } elseif ($laporanId !== null) {
            $builder->where('laporan_id', $laporanId);
        } else {
            $builder->where('tanggapan_id', $tanggapanId);
        }

        if ($kategori !== null && in_array($kategori, ['keluhan', 'perbaikan'], true)) {
            $builder->where('kategori', $kategori);
        }

        return $builder->orderBy('id', 'ASC')->findAll();
    }

    public function hapusFileAman(?string $filePath): void
    {
        if ($filePath === null || $filePath === '') {
            return;
        }

        $normalized = ltrim(str_replace('\\', '/', $filePath), '/');
        if (! str_starts_with($normalized, 'uploads/')) {
            return;
        }

        $baseUploads = realpath(FCPATH . 'uploads');
        $fullPath    = realpath(FCPATH . $normalized);

        if ($baseUploads !== false && $fullPath !== false && str_starts_with($fullPath, $baseUploads . DIRECTORY_SEPARATOR) && is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    public function sinkronkanPerbaikan(
        int $laporanId,
        ?int $tanggapanId,
        int $userId,
        array $fotoBaru,
        array $idHapus,
        ?string $keterangan = null
    ): array {
        $fotoLama  = $this->getFotoById($laporanId, null, 'perbaikan');
        $idHapus   = array_map('intval', $idHapus);
        $fotoHapus = array_filter(
            $fotoLama,
            static fn($foto) => in_array((int) $foto['id'], $idHapus, true)
        );

        if (count($fotoLama) - count($fotoHapus) + count($fotoBaru) > 5) {
            throw new InvalidArgumentException('Foto dokumentasi perbaikan maksimal 5.');
        }

        foreach ($fotoBaru as $file) {
            if (
                ! $file->isValid()
                || ! in_array($file->getMimeType(), ['image/jpeg', 'image/png'], true)
                || $file->getSizeByUnit('mb') > 2
            ) {
                throw new InvalidArgumentException('Foto harus JPG/PNG dan maksimal 2 MB.');
            }
        }

        foreach ($fotoHapus as $foto) {
            $this->delete($foto['id']);
            $this->hapusFileAman($foto['file_path'] ?? null);
        }

        return $this->upload($fotoBaru, $laporanId, 'perbaikan', $tanggapanId, $userId, $keterangan);
    }
}
