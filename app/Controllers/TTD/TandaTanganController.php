<?php

namespace App\Controllers\TTD;

use CodeIgniter\Controller;

class TandaTanganController extends Controller
{
    public function simpan()
    {
        $base64Image = $this->request->getPost('image');

        if (!$base64Image || !preg_match('/^data:image\/png;base64,/', $base64Image)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Format gambar tidak valid atau harus PNG.'
            ]);
        }

        $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
        $base64Image = str_replace(' ', '+', $base64Image);
        $decodedImage = base64_decode($base64Image);

        if ($decodedImage === false) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Gagal decode data gambar.'
            ]);
        }

        $uploadPath = FCPATH . 'uploads/canvas/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

        $fileName = 'canvas_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.png';
        $filePath = $uploadPath . $fileName;

        if (file_put_contents($filePath, $decodedImage) === false) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Gagal menyimpan file ke server.'
            ]);
        }

        return $this->response->setJSON([
            'status'   => 'success',
            'filename' => $fileName,
            'url'      => base_url('uploads/canvas/' . $fileName)
        ]);
    }
    
}