<?php

namespace App\Controllers\KepalaUnit;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PengesahanLaporanModel;
use App\Models\LaporanModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class PengesahanController extends BaseController
{
    public function pengesahan(int $laporan_id)
    {
        helper('auth');

        if ($laporan_id <= 0) {
            throw PageNotFoundException::forPageNotFound();
        }

        $pengesahanModel = new PengesahanLaporanModel();
        $laporanModel    = new LaporanModel();

        $laporan = $laporanModel->getLaporanByAny(['laporan_id' => $laporan_idjj]);
        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        $userId = (int) user_id();
        if ($userId <= 0) {
            return redirect()->to('/login')->with('error', 'Sesi pengguna tidak valid.');
        }

        $rules = [
            'nama'    => 'required|max_length[120]',
            'jabatan' => 'required|max_length[120]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Ambil TTD kepala_unit yang sudah ada (jika ada) untuk keperluan cleanup saat update
        $existingRows = $pengesahanModel->getByLaporanId($laporan_id);
        $ttdLama      = null;
        foreach ($existingRows as $row) {
            if (($row['pihak_role'] ?? null) === 'kepala_unit') {
                $ttdLama = $row['tanda_tangan'] ?? null;
                break;
            }
        }

        $ttdRaw      = trim((string) $this->request->getPost('ttdData'));
        $namaTtdBaru = null;

        if ($ttdRaw !== '') {
            try {
                $namaTtdBaru = $this->simpanTtdKepalaUnitBase64($ttdRaw);
            } catch (InvalidArgumentException | RuntimeException $e) {
                return redirect()->back()->withInput()->with('error', $e->getMessage());
            }
        }

        $namaTtdFinal = $namaTtdBaru ?? $ttdLama;

        $data = [
            'nama'         => trim((string) $this->request->getPost('nama')),
            'jabatan'      => trim((string) $this->request->getPost('jabatan')),
            'tanggal'      => date('Y-m-d'),
            'tanda_tangan' => $namaTtdFinal,
            'user_id'      => $userId,
        ];

        $db = $pengesahanModel->db;
        $db->transStart();

        try {
            if ($laporanModel->update($laporan_id, ['status' => 'selesai']) === false) {
                throw new RuntimeException('Gagal memperbarui status laporan.');
            }

            $pengesahanModel->updatePihakPengesahan($laporan_id, 'kepala_unit', $data);

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new RuntimeException('Transaksi pengesahan kepala unit gagal.');
            }

            // Hapus file TTD lama hanya setelah transaksi commit
            if ($namaTtdBaru !== null && ! empty($ttdLama)) {
                $pathLama = FCPATH . 'uploads/tanda_tangan/kepala_unit/' . basename((string) $ttdLama);
                if (is_file($pathLama)) {
                    @unlink($pathLama);
                }
            }

            return redirect()->to('kepalaunit/pengesahan')->with('pesan', 'Pengesahan kepala unit berhasil disimpan.');
        } catch (DomainException | InvalidArgumentException $e) {
            $db->transRollback();
            $this->hapusFileTtdKepalaUnit($namaTtdBaru);

            return redirect()->back()->withInput()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            $db->transRollback();
            $this->hapusFileTtdKepalaUnit($namaTtdBaru);
            log_message('error', 'Gagal pengesahan kepala_unit laporan #{id}: {msg}', [
                'id'  => $laporan_id,
                'msg' => $e->getMessage(),
            ]);

            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan pengesahan.');
        }
    }

    private function simpanTtdKepalaUnitBase64(string $dataUrl): string
    {
        if (! str_starts_with($dataUrl, 'data:image/png;base64,')) {
            throw new InvalidArgumentException('Format tanda tangan harus PNG base64.');
        }

        $commaPos = strpos($dataUrl, ',');
        $biner    = base64_decode($commaPos !== false ? substr($dataUrl, $commaPos + 1) : '', true);

        if ($biner === false || strlen($biner) > 1048576 || @getimagesizefromstring($biner) === false) {
            throw new InvalidArgumentException('File tanda tangan tidak valid atau melebihi 1 MB.');
        }

        $dir = FCPATH . 'uploads/tanda_tangan/kepala_unit';
        if (! is_dir($dir) && ! mkdir($dir, 0775, true) && ! is_dir($dir)) {
            throw new RuntimeException('Gagal menyiapkan folder tanda tangan kepala unit.');
        }

        $namaFile = 'ttd_ku_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.png';
        if (file_put_contents($dir . '/' . $namaFile, $biner) === false) {
            throw new RuntimeException('Gagal menyimpan file tanda tangan kepala unit.');
        }

        return $namaFile;
    }

    private function hapusFileTtdKepalaUnit(?string $namaFile): void
    {
        if ($namaFile === null || $namaFile === '') {
            return;
        }

        $path = FCPATH . 'uploads/tanda_tangan/kepala_unit/' . basename($namaFile);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
