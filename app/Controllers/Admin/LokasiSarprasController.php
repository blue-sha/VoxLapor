<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LokasiSarprasModel;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\DataMasterModel;

class LokasiSarprasController extends BaseController
{
    protected LokasiSarprasModel $lokasiModel;

    public function __construct()
    {
        $this->lokasiModel = new LokasiSarprasModel();
    }

    public function index()
    {
        $lokasiList = $this->lokasiModel->getAllOrdered();
        $tipeRows   = (new DataMasterModel())->getInputOptions('tipe_lokasi', true);

        $tipeLokasiOptions = array_map(
            static fn(array $r): string => (string) $r['label'],
            $tipeRows
        );
        if ($tipeLokasiOptions === []) {
            $tipeLokasiOptions = [
                'Gedung',
                'Fasilitas Umum',
                'Area Terbuka & Olahraga',
                'Sanitasi & Air',
                'Utilitas & Energi',
            ];
        }

        return view('Admin/lokasi_sarpras', [
            'lokasiList'        => $lokasiList,
            'tipeLokasiOptions' => $tipeLokasiOptions,
        ]);
    }

    public function create(): ResponseInterface
    {
        $namaLokasi     = trim((string)$this->request->getPost('nama_lokasi'));
        $tipeLokasi     = trim((string)$this->request->getPost('tipe_lokasi'));
        $fungsiLokasi   = trim((string)$this->request->getPost('fungsi_lokasi'));
        $jumlahLantai   = trim((string)$this->request->getPost('jumlah_lantai'));
        $ruanganSingkat = trim((string)$this->request->getPost('ruangan_singkat'));
        $latRaw         = trim((string)$this->request->getPost('latitude'));
        $lngRaw         = trim((string)$this->request->getPost('longitude'));

        if ($namaLokasi === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'message' => 'Nama lokasi wajib diisi.',
            ]);
        }

        if ($this->lokasiModel->findByNama($namaLokasi) !== null) {
            return $this->response->setStatusCode(409)->setJSON([
                'status'  => 'error',
                'message' => 'Lokasi dengan nama tersebut sudah ada.',
            ]);
        }

        $coordError = $this->validateCoordinates($latRaw, $lngRaw, false);
        if ($coordError !== null) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'message' => $coordError,
            ]);
        }

        $id = $this->lokasiModel->insert([
            'nama_lokasi'     => $namaLokasi,
            'tipe_lokasi'     => $tipeLokasi !== '' ? $tipeLokasi : 'Gedung',
            'fungsi_lokasi'   => $fungsiLokasi !== '' ? $fungsiLokasi : 'Belum tercatat',
            'jumlah_lantai'   => $jumlahLantai !== '' ? $jumlahLantai : 'Tidak tercatat',
            'ruangan_singkat' => $ruanganSingkat !== '' ? $ruanganSingkat : 'Belum tercatat',
            'latitude'        => $latRaw !== '' ? round((float) $latRaw, 7) : null,
            'longitude'       => $lngRaw !== '' ? round((float) $lngRaw, 7) : null,
        ], true);

        $created = $this->lokasiModel->find((int)$id);

        return $this->response->setStatusCode(201)->setJSON([
            'status'     => 'success',
            'message'    => 'Lokasi baru berhasil ditambahkan.',
            'saved_at'   => date('H:i:s') . ' WIB',
            'csrf_name'  => csrf_token(),
            'csrf_hash'  => csrf_hash(),
            'lokasi'     => $created,
            'lokasiList' => $this->lokasiModel->getAllOrdered(),
        ]);
    }

    public function save(): ResponseInterface
    {
        $id = (int)$this->request->getPost('lokasi_id');
        if ($id <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Lokasi tidak valid.',
            ]);
        }

        $existing = $this->lokasiModel->find($id);
        if (! is_array($existing)) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Data lokasi tidak ditemukan.',
            ]);
        }

        $namaLokasi     = trim((string)$this->request->getPost('nama_lokasi'));
        $tipeLokasi     = trim((string)$this->request->getPost('tipe_lokasi'));
        $fungsiLokasi   = trim((string)$this->request->getPost('fungsi_lokasi'));
        $jumlahLantai   = trim((string)$this->request->getPost('jumlah_lantai'));
        $ruanganSingkat = trim((string)$this->request->getPost('ruangan_singkat'));
        $latRaw         = trim((string)$this->request->getPost('latitude'));
        $lngRaw         = trim((string)$this->request->getPost('longitude'));

        $coordError = $this->validateCoordinates($latRaw, $lngRaw, false);
        if ($coordError !== null) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'message' => $coordError,
            ]);
        }

        $payload = [
            'nama_lokasi'     => $namaLokasi !== '' ? $namaLokasi : (string)$existing['nama_lokasi'],
            'tipe_lokasi'     => $tipeLokasi !== '' ? $tipeLokasi : (string)$existing['tipe_lokasi'],
            'fungsi_lokasi'   => $fungsiLokasi !== '' ? $fungsiLokasi : 'Belum tercatat',
            'jumlah_lantai'   => $jumlahLantai !== '' ? $jumlahLantai : 'Tidak tercatat',
            'ruangan_singkat' => $ruanganSingkat !== '' ? $ruanganSingkat : 'Belum tercatat',
            'latitude'        => $latRaw !== '' ? round((float) $latRaw, 7) : null,
            'longitude'       => $lngRaw !== '' ? round((float) $lngRaw, 7) : null,
        ];

        $this->lokasiModel->update($id, $payload);
        $updated = $this->lokasiModel->find($id);

        return $this->response->setJSON([
            'status'     => 'success',
            'message'    => 'Data lokasi & koordinat berhasil disimpan.',
            'saved_at'   => date('H:i:s') . ' WIB',
            'csrf_name'  => csrf_token(),
            'csrf_hash'  => csrf_hash(),
            'lokasi'     => $updated,
            'lokasiList' => $this->lokasiModel->getAllOrdered(),
        ]);
    }

    public function saveKoordinat(): ResponseInterface
    {
        $id = (int)$this->request->getPost('lokasi_id');
        if ($id <= 0 || ! $this->lokasiModel->find($id)) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Lokasi tidak ditemukan.',
            ]);
        }

        $latRaw = trim((string)$this->request->getPost('latitude'));
        $lngRaw = trim((string)$this->request->getPost('longitude'));

        $coordError = $this->validateCoordinates($latRaw, $lngRaw, true);
        if ($coordError !== null) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'message' => $coordError,
            ]);
        }

        $lat = round((float)$latRaw, 7);
        $lng = round((float)$lngRaw, 7);

        $this->lokasiModel->updateKoordinat($id, $lat, $lng);
        $updated = $this->lokasiModel->find($id);

        return $this->response->setJSON([
            'status'     => 'success',
            'message'    => 'Koordinat tersimpan ke database.',
            'saved_at'   => date('H:i:s') . ' WIB',
            'csrf_name'  => csrf_token(),
            'csrf_hash'  => csrf_hash(),
            'lokasi'     => $updated,
            'lokasiList' => $this->lokasiModel->getAllOrdered(),
        ]);
    }

    public function delete(): ResponseInterface
    {
        $id = (int)$this->request->getPost('lokasi_id');
        if ($id <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Lokasi tidak valid.',
            ]);
        }

        $existing = $this->lokasiModel->find($id);
        if (! is_array($existing)) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Data lokasi tidak ditemukan.',
            ]);
        }

        $this->lokasiModel->delete($id);
        $remaining = $this->lokasiModel->getAllOrdered();

        return $this->response->setJSON([
            'status'     => 'success',
            'message'    => 'Lokasi "' . $existing['nama_lokasi'] . '" berhasil dihapus.',
            'saved_at'   => date('H:i:s') . ' WIB',
            'csrf_name'  => csrf_token(),
            'csrf_hash'  => csrf_hash(),
            'deleted_id' => $id,
            'lokasi'     => $remaining[0] ?? null,
            'lokasiList' => $remaining,
        ]);
    }

    private function validateCoordinates(string $latRaw, string $lngRaw, bool $required): ?string
    {
        if ($required && ($latRaw === '' || $lngRaw === '')) {
            return 'Latitude dan longitude wajib diisi.';
        }
        if ($latRaw !== '' && (! is_numeric($latRaw) || (float) $latRaw < -90 || (float) $latRaw > 90)) {
            return 'Latitude harus berupa angka antara -90 sampai 90.';
        }
        if ($lngRaw !== '' && (! is_numeric($lngRaw) || (float) $lngRaw < -180 || (float) $lngRaw > 180)) {
            return 'Longitude harus berupa angka antara -180 sampai 180.';
        }
        return null;
    }
}
