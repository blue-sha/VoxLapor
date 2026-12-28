<?php

namespace App\Models;

use CodeIgniter\Model;

class LaporanFotoModel extends Model
{
    protected $table         = 'laporan_foto';
    protected $allowedFields = ['laporan_id', 'jenis', 'nama_file'];

    public function upload(array $files, int $laporanId, string $jenis): void
    {
        $folder = $jenis === 'keluhan' ? 'laporan' : 'balasan';

        foreach ($files as $file) {
            if (! $file->isValid() || $file->hasMoved()
                || ! in_array($file->getMimeType(), ['image/jpeg', 'image/png'], true)
                || $file->getSizeByUnit('mb') > 2) {
                continue; // file tidak valid dilewati
            }

            $nama = $file->getRandomName();
            $file->move(FCPATH . 'uploads/' . $folder, $nama);
            $this->insert(['laporan_id' => $laporanId, 'jenis' => $jenis, 'nama_file' => $nama]);
        }
    }
}