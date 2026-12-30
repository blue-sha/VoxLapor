<?php

namespace App\Controllers\KepalaUnit;

use App\Controllers\BaseController;
use App\Models\PengesahanLaporanModel;
use App\Models\LaporanModel;
use App\Models\TanggapanLaporanModel;
use App\Models\FotoDokumentasi;
use CodeIgniter\Exceptions\PageNotFoundException;

class KepalaUnitController extends BaseController
{
    protected PengesahanLaporanModel $pengesahanLaporan;
    protected LaporanModel $laporan;
    protected TanggapanLaporanModel $tanggapanLaporan;
    protected FotoDokumentasi $foto;
    protected array $data = [];

    public function __construct()
    {
        $this->laporan           = new LaporanModel();
        $this->tanggapanLaporan  = new TanggapanLaporanModel();
        $this->pengesahanLaporan = new PengesahanLaporanModel();
        $this->foto              = new FotoDokumentasi();

        $reports = $this->laporan->getLaporanByAny();

        $this->data = [
            'menunggu pengesahan' => [],
            'tindak lanjut'       => [],
            'selesai'             => [],
        ];

        foreach ($reports as $report) {
            $laporanId = (int) ($report['id'] ?? 0);
            if ($laporanId <= 0) {
                continue;
            }

            $status = (string) ($report['status'] ?? 'lainnya');

            $tanggapan      = $this->tanggapanLaporan->getByLaporanId($laporanId);
            $pengesahanRows = $this->pengesahanLaporan->getByLaporanId($laporanId);

            $pengesahanTigaRow = array_slice(is_array($pengesahanRows) ? $pengesahanRows : [], 0, 3);
            while (count($pengesahanTigaRow) < 3) {
                $pengesahanTigaRow[] = null;
            }

            // Perbaikan typo: cek $this->data, bukan variabel lokal $data
            if (! isset($this->data[$status])) {
                $this->data[$status] = [];
            }

            $this->data[$status][] = [
                'laporan'    => $report,
                'tanggapan'  => $tanggapan,
                'pengesahan' => $pengesahanTigaRow,
            ];
        }
    }

    public function index()
    {
        $menungguPengesahan = $this->laporan->getLaporanByAny(['status' => 'menunggu pengesahan']);
        $hariIni            = $this->laporan->getLaporanByAny(['date' => date('Y-m-d'), 'status' => 'menunggu pengesahan']);
        $kemarin            = $this->laporan->getLaporanByAny(['date' => date('Y-m-d', strtotime('-1 day')), 'status' => 'menunggu pengesahan']);

        $direvisi = $this->getRevisiItems();

        $payload = [
            'semua'    => array_map(fn($r) => $this->normalizeRow($r, null, false), $menungguPengesahan),
            'hariIni'  => array_map(fn($r) => $this->normalizeRow($r, null, false), $hariIni),
            'kemarin'  => array_map(fn($r) => $this->normalizeRow($r, null, false), $kemarin),
            'selesai'  => array_map(
                fn($item) => $this->normalizeRow($item['laporan'], $item['tanggapan'] ?? null, false),
                $this->data['selesai'] ?? []
            ),
            'direvisi' => array_map(
                fn($item) => $this->normalizeRow($item['laporan'], $item['tanggapan'] ?? null, true),
                $direvisi
            ),
        ];

        $initialRows = $this->mergeUniqueById($payload['semua'], $payload['direvisi']);

        return view('KepalaUnit/dashboard', [
            'laporan'     => $payload,
            'initialRows' => $initialRows,
        ]);
    }

    public function detail(?int $laporan_id = null)
    {
        $laporanId = (int) ($laporan_id ?: session()->get('spoof_detail_laporan_id') ?: 0);
        if ($laporanId <= 0) {
            throw PageNotFoundException::forPageNotFound();
        }
        $laporan    = $this->laporan->getLaporanByAny(['laporan_id' => $laporanId]);
        $tanggapan  = $this->tanggapanLaporan->getByLaporanId($laporanId);
        $pengesahan = $this->pengesahanLaporan->getByLaporanId($laporanId);

        $laporanFoto = $this->foto->getFotoById($laporanId, null, 'keluhan');

        $tanggapanId   = (is_array($tanggapan) && ! empty($tanggapan['id'])) ? (int) $tanggapan['id'] : null;
        $tanggapanFoto = $tanggapanId !== null
            ? $this->foto->getFotoById(null, $tanggapanId, 'perbaikan')
            : [];

        $data = [
            'laporan'       => $laporan,
            'tanggapan'     => $tanggapan,
            'pengesahan'    => $pengesahan,
            'laporanFoto'   => $laporanFoto,
            'tanggapanFoto' => $tanggapanFoto,
        ];

        return view('KepalaUnit/detail', $data);
    }

    public function pengesahan()
    {
        $encrypter = \Config\Services::encrypter();
        $attachRef = static function (array $items) use ($encrypter): array {
            foreach ($items as &$item) {
                $id = (int) ($item['laporan']['id'] ?? 0);
                $item['laporan']['ref_token'] = $id > 0
                    ? bin2hex($encrypter->encrypt((string) $id))
                    : '';
            }
            unset($item);
            return $items;
        };

        $direvisi = $this->getRevisiItems();

        $data = [
            'selesai'            => $attachRef($this->data['selesai'] ?? []),
            'menungguPengesahan' => $attachRef($this->data['menunggu pengesahan'] ?? []),
            'direvisi'           => $attachRef($direvisi),
        ];

        return view('KepalaUnit/pengesahan', $data);
    }

    private function getRevisiItems(): array
    {
        $direvisi = [];

        foreach ($this->data as $items) {
            if (! is_array($items)) {
                continue;
            }

            foreach ($items as $item) {
                $tanggapan = $item['tanggapan'] ?? null;
                if ($this->hasCatatanRevisi($tanggapan)) {
                    $direvisi[] = $item;
                }
            }
        }

        return $direvisi;
    }

    private function getStatusRevisi($tanggapan): ?string
    {
        if (! is_array($tanggapan) || $tanggapan === []) {
            return null;
        }

        $status = strtolower(trim((string) ($tanggapan['status_revisi'] ?? '')));

        return in_array($status, ['menunggu', 'diproses', 'selesai'], true) ? $status : null;
    }

    private function hasCatatanRevisi($tanggapan): bool
    {
        return $this->getStatusRevisi($tanggapan) !== null;
    }

    private function normalizeRow(array $report, $tanggapan, bool $isRevisi): array
    {
        $tanggapanArr = is_array($tanggapan) ? $tanggapan : [];
        $statusRevisi = $this->getStatusRevisi($tanggapanArr);
        $id = (int) ($report['id'] ?? 0);
        $encrypter = \Config\Services::encrypter();

        return [
            'id'                     => $id,
            'ref_token' => $id > 0 ? bin2hex($encrypter->encrypt((string) $id)) : '',
            'nomor_laporan'          => $report['nomor_laporan'] ?? '',
            'nama_pelapor'           => $report['nama_pelapor'] ?? '',
            'objek'                  => $report['objek'] ?? '',
            'status_label'           => $report['status'] ?? '',
            'is_revisi'              => $isRevisi || $statusRevisi !== null,
            'status_revisi'          => $statusRevisi,
            'is_menunggu_revisi'     => $statusRevisi === 'menunggu',
            'is_proses_revisi'       => $statusRevisi === 'diproses',
            'revisi_selesai'         => $statusRevisi === 'selesai',
            'has_jawaban_revisi'     => in_array($statusRevisi, ['diproses', 'selesai'], true),
            'catatan_revisi'         => $tanggapanArr['catatan_revisi'] ?? '',
            'jawaban_revisi'         => $tanggapanArr['jawaban_revisi'] ?? '',
            'tanggal_jawaban_revisi' => $tanggapanArr['tanggal_jawaban_revisi'] ?? '',
        ];
    }

    private function mergeUniqueById(array $primary, array $secondary): array
    {
        $map = [];
        foreach ($primary as $row) {
            $map[$row['id']] = $row;
        }
        foreach ($secondary as $row) {
            $id = $row['id'];
            if (! isset($map[$id])) {
                $map[$id] = $row;
            }
        }
        return array_values($map);
    }
}
