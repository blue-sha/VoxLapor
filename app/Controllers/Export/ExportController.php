<?php

// =====================================================
// SIMPAN DI: app/Controllers/Export/ExportController.php  (timpa file lama)
// Pastikan TIDAK ada file lain yang punya "class ExportController"
// di namespace App\Controllers (itu penyebab error "name is already in use").
// =====================================================

namespace App\Controllers\Export;

use App\Controllers\BaseController;
use App\Models\LaporanModel;
use App\Models\TanggapanLaporanModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Dompdf\Dompdf;
use Dompdf\Options;

class ExportController extends BaseController
{

    private const KOLOM_PEMILIK = ['id_user', 'user_id', 'pelapor_id', 'id_pelapor', 'id_pengguna'];

    public function detail($id)
    {
        helper('auth');
        $isPetugas = in_groups(['petugas', 'admin']);

        // 1) ambil laporan berdasarkan id (id = kolom primary key tabel laporan)
        $laporan = (new LaporanModel())->find((int) $id);

        if (! $laporan) {
            throw PageNotFoundException::forPageNotFound(
                $this->pesanDev('Laporan dengan id ' . (int) $id . ' tidak ditemukan.')
            );
        }

        // 2) user biasa hanya boleh export laporan miliknya sendiri
        if (! $isPetugas && ! $this->milikSendiri($laporan)) {
            throw PageNotFoundException::forPageNotFound(
                $this->pesanDev('Laporan ini bukan milik user yang sedang login, atau kolom pemilik tidak ditemukan (cek writable/logs).')
            );
        }

        // 3) hanya laporan selesai yang boleh diexport (huruf besar/kecil diabaikan)
        $status = strtolower(trim((string) ($laporan['status'] ?? '')));
        if ($status !== 'selesai') {
            throw PageNotFoundException::forPageNotFound(
                $this->pesanDev('Status laporan "' . $status . '", bukan "selesai".')
            );
        }

        $tanggapan = (new TanggapanLaporanModel())
            ->where('laporan_id', (int) $id)
            ->orderBy('id', 'DESC')
            ->first();

        // nama folder view harus SAMA PERSIS dengan folder aslinya
        $html = view($isPetugas ? 'petugas/detail' : 'User/detail', [
            'pdf'        => true,
            'laporan'    => $laporan,
            'tanggapan'  => $tanggapan,
            'foto'       => $this->gambar('uploads/laporan', $laporan['foto'] ?? null),
            'ttdPelapor' => $this->gambar(['uploads/tandatangan/user', 'uploads/tanda_tangan/user'], $laporan['tanda_tangan'] ?? null),
            'ttdPetugas' => $this->gambar(['uploads/tandatangan/petugas', 'uploads/tanda_tangan/petugas'], $tanggapan['ttd'] ?? null),
        ]);

        $nama = preg_replace('/[^A-Za-z0-9_-]/', '-', (string) ($laporan['nomor_laporan'] ?? $laporan['id']));

        return $this->kirimPdf($html, 'detail-' . $nama . '.pdf', 'portrait');
    }

    /**
     * Cek apakah laporan milik user yang login.
     * Kolom pemilik dicari otomatis dari kandidat di KOLOM_PEMILIK.
     */
    private function milikSendiri(array $laporan): bool
    {
        $uid = user_id();
        if ($uid === null) {
            return false;
        }

        foreach (self::KOLOM_PEMILIK as $kolom) {
            if (array_key_exists($kolom, $laporan)) {
                $pemilik = $laporan[$kolom];

                return $pemilik !== null && $pemilik !== '' && (string) $pemilik === (string) $uid;
            }
        }

        log_message('error', 'ExportController: kolom pemilik laporan tidak ditemukan. Kolom yang ada: '
            . implode(', ', array_keys($laporan)));

        return false;
    }

    /** Pesan detail hanya ditampilkan saat development, di production dibuat umum. */
    private function pesanDev(string $pesan): ?string
    {
        return ENVIRONMENT === 'production' ? null : $pesan;
    }


    private function gambar(string|array $folder, ?string $namaFile): ?string
    {
        if (empty($namaFile)) {
            return null;
        }

        foreach ((array) $folder as $f) {
            // basename() mencegah path traversal (../)
            $path = FCPATH . trim($f, '/\\') . DIRECTORY_SEPARATOR . basename($namaFile);

            if (! is_file($path)) {
                continue;
            }

            $mime = mime_content_type($path) ?: '';
            if (strpos($mime, 'image/') !== 0) {
                continue;
            }

            return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
        }

        return null;
    }

    private function kirimPdf(string $html, string $namaFile, string $orientasi = 'portrait')
    {
        $options = new Options();
        $options->setIsRemoteEnabled(false);
        $options->setDefaultFont('DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', $orientasi);
        $dompdf->render();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $namaFile . '"')
            ->setBody($dompdf->output());
    }
}