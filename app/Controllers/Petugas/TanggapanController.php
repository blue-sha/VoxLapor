<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\FotoDokumentasi;
use App\Models\LaporanModel;
use App\Models\TanggapanLaporanModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class TanggapanController extends BaseController
{
    protected LaporanModel $laporanModel;
    protected TanggapanLaporanModel $tanggapanModel;
    protected FotoDokumentasi $fotoModel;

    public function __construct()
    {
        $this->laporanModel   = new LaporanModel();
        $this->tanggapanModel = new TanggapanLaporanModel();
        $this->fotoModel      = new FotoDokumentasi();
    }

    public function tanggap(int $id)
    {
        return redirect()->to('/petugas/detail/' . (int) $id);
    }

    public function lihat(int $id)
    {
        return redirect()->to('/petugas/detail/' . (int) $id);
    }

    // Menyimpan atau memperbarui isi form balasan ke tabel tanggapan_laporan
    public function simpan(int $id)
    {
        helper('auth');

        $laporanId = (int) $id;
        $laporan   = $laporanId > 0 ? $this->laporanModel->find($laporanId) : null;
        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (! in_array($laporan['status'], ['diproses', 'tindak lanjut'], true)) {
            return redirect()->to('/petugas/detail/' . $laporanId)->with('error', 'Tanggapan sudah tidak bisa diubah.');
        }

        $petugasId = (int) user_id();
        if ($petugasId <= 0 || ! user()) {
            return redirect()->to('/login')->with('error', 'Sesi petugas tidak valid.');
        }

        $rules = [
            'tanggalPemeriksaan' => 'required|valid_date',
            'hasilPemeriksaan'   => 'required|max_length[500]',
            'tindakan'           => 'required|max_length[500]',
            'statusPenanganan'   => 'required|in_list[selesai,dalam proses,menunggu pengadaan/penggantian,diteruskan ke unit terkait]',
            'target'             => 'permit_empty|valid_date',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fotoBaru = array_filter(
            $this->request->getFileMultiple('foto') ?? [],
            static fn($file) => $file->getError() !== UPLOAD_ERR_NO_FILE
        );

        $tanggapanLama = $this->tanggapanModel->getByLaporanId($laporanId);
        $isEdit        = $tanggapanLama !== [];
        $ttdLama       = $tanggapanLama['tanda_tangan'] ?? null;
        $ttdRaw        = (string) $this->request->getPost('ttdData');

        $statusRevisi = $tanggapanLama['status_revisi'] ?? null;
        if ($statusRevisi === 'menunggu') {
            return redirect()->to('/petugas/detail/' . $laporanId)
                ->with('error', 'Selesaikan jawaban revisi terlebih dahulu sebelum mengubah tanggapan.');
        }

        if ($ttdRaw === '' && ! $isEdit) {
            return redirect()->back()->withInput()->with('error', 'Tanda tangan petugas wajib diisi.');
        }

        $namaTtdBaru = null;

        try {
            if ($ttdRaw !== '') {
                $namaTtdBaru = $this->tanggapanModel->simpanTtdBase64($ttdRaw);
            }

            [$enumStatus, $statusLaporan] = TanggapanLaporanModel::mapStatusPenanganan(
                (string) $this->request->getPost('statusPenanganan')
            );

            $db = $this->tanggapanModel->db;
            $db->transStart();

            $this->tanggapanModel->simpanTanggapan($laporanId, [
                'laporan_id'          => $laporanId,
                'petugas_id'          => $petugasId,
                'tanggal_pemeriksaan' => (string) $this->request->getPost('tanggalPemeriksaan'),
                'hasil_pemeriksaan'   => trim((string) $this->request->getPost('hasilPemeriksaan')),
                'tindakan_dilakukan'  => trim((string) $this->request->getPost('tindakan')),
                'status_penanganan'   => $enumStatus,
                'target_penyelesaian' => $this->request->getPost('target') ?: null,
                'tanda_tangan'        => $namaTtdBaru ?? $ttdLama,
            ]);

            if (! $this->laporanModel->updateStatusLaporan($laporanId, $statusLaporan, $petugasId)) {
                throw new RuntimeException('Gagal memperbarui status laporan.');
            }

            $db->transComplete();
            if ($db->transStatus() === false) {
                throw new RuntimeException('Transaksi penyimpanan tanggapan gagal.');
            }

            $tanggapanId = (int) ($this->tanggapanModel->getByLaporanId($laporanId)['id'] ?? 0);

            try {
                $this->fotoModel->sinkronkanPerbaikan(
                    $laporanId,
                    $tanggapanId > 0 ? $tanggapanId : null,
                    $petugasId,
                    $fotoBaru,
                    (array) $this->request->getPost('hapusFoto'),
                    trim((string) $this->request->getPost('keteranganFoto')) ?: null
                );
            } catch (Throwable $e) {
                log_message('error', 'Gagal sinkronisasi foto #{id}: {msg}', ['id' => $laporanId, 'msg' => $e->getMessage()]);
                session()->setFlashdata('error', 'Tanggapan tersimpan, tetapi ada foto yang gagal diproses.');
            }

            if ($namaTtdBaru !== null && ! empty($ttdLama)) {
                $this->tanggapanModel->hapusFileTtd((string) $ttdLama);
            }

            return redirect()->to('/petugas/detail/' . $laporanId)
                ->with('pesan', $isEdit ? 'Tanggapan berhasil diperbarui.' : 'Tanggapan berhasil disimpan.');
        } catch (DomainException | InvalidArgumentException $e) {
            if (isset($db) && $db->transStatus() === false) {
                $db->transRollback();
            }
            $this->tanggapanModel->hapusFileTtd($namaTtdBaru);

            return redirect()->back()->withInput()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            if (isset($db) && $db->transStatus() === false) {
                $db->transRollback();
            }
            $this->tanggapanModel->hapusFileTtd($namaTtdBaru);
            log_message('error', 'Gagal simpan tanggapan laporan #{id}: {msg}', ['id' => $laporanId, 'msg' => $e->getMessage()]);

            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan tanggapan.');
        }
    }

    public function revisi(int $laporan_id)
    {
        if ($laporan_id <= 0) {
            throw new InvalidArgumentException('ID laporan tidak boleh dibawah atau sama dengan nol.');
        }

        $tanggapan = $this->tanggapanModel->getByLaporanId($laporan_id);
        if (! is_array($tanggapan) || $tanggapan === []) {
            return redirect()->to('petugas/detail/' . $laporan_id)
                ->with('error', 'Data tanggapan tidak ditemukan.');
        }

        $statusSaatIni = $tanggapan['status_revisi'] ?? null;
        if (! in_array($statusSaatIni, ['menunggu', 'diproses'], true)) {
            return redirect()->to('petugas/detail/' . $laporan_id)
                ->with('error', 'Revisi tidak dalam status yang dapat diproses.');
        }

        $jawabanRev = trim((string) $this->request->getPost('jawabanRevisi'));
        if ($jawabanRev === '') {
            return redirect()->back()->withInput()
                ->with('error', 'Jawaban revisi wajib diisi.');
        }

        $aksi = (string) ($this->request->getPost('aksiRevisi') ?? $this->request->getPost('statusRevisi') ?? 'diproses');
        $statusRev = in_array($aksi, ['diproses', 'selesai'], true) ? $aksi : 'diproses';

        $data = [
            'jawaban_revisi'         => $jawabanRev,
            'tanggal_jawaban_revisi' => date('Y-m-d H:i:s'),
            'status_revisi'          => $statusRev,
        ];

        $this->tanggapanModel->where('laporan_id', $laporan_id)->set($data)->update();

        $pesan = $statusRev === 'selesai'
            ? 'Revisi ditandai selesai dan siap diajukan ulang.'
            : 'Jawaban revisi disimpan (status: diproses).';

        return redirect()->to('petugas/detail/' . $laporan_id)->with('pesan', $pesan);
    }
}
