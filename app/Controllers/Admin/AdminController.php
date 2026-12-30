<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\FotoDokumentasi;
use App\Models\LaporanModel;
use App\Models\PengesahanLaporanModel;
use App\Models\TanggapanLaporanModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class AdminController extends BaseController
{
    protected LaporanModel $laporanModel;
    protected TanggapanLaporanModel $tanggapanLaporanModel;
    protected PengesahanLaporanModel $pengesahanLaporanModel;
    protected FotoDokumentasi $fotoDokumentasiModel;
    protected array $groupedData = [];

    public function __construct()
    {
        $this->laporanModel           = new LaporanModel();
        $this->tanggapanLaporanModel  = new TanggapanLaporanModel();
        $this->pengesahanLaporanModel = new PengesahanLaporanModel();
        $this->fotoDokumentasiModel   = new FotoDokumentasi();
    }

    public function index()
    {
        $reports = $this->laporanModel->getLaporanByAny();
        $reports = is_array($reports) ? $reports : [];

        $this->groupedData = [
            'menunggu'            => [],
            'diproses'            => [],
            'tindak lanjut'       => [],
            'menunggu pengesahan' => [],
            'selesai'             => [],
            'ditolak'             => [],
        ];

        $rekapStatus = [];
        $tanggapanByLaporanId = [];

        foreach ($reports as $report) {
            $laporanId = (int) ($report['id'] ?? 0);
            if ($laporanId <= 0) {
                continue;
            }

            $status = (string) ($report['status'] ?? 'tidak_diketahui');
            $rekapStatus[$status] = ($rekapStatus[$status] ?? 0) + 1;

            $tanggapan      = $this->tanggapanLaporanModel->getByLaporanId($laporanId);
            $pengesahanRows = $this->pengesahanLaporanModel->getByLaporanId($laporanId);

            $tanggapanByLaporanId[$laporanId] = is_array($tanggapan) ? $tanggapan : [];

            $pengesahanTigaRow = array_slice(is_array($pengesahanRows) ? $pengesahanRows : [], 0, 3);
            while (count($pengesahanTigaRow) < 3) {
                $pengesahanTigaRow[] = null;
            }

            if (! isset($this->groupedData[$status])) {
                $this->groupedData[$status] = [];
            }

            $this->groupedData[$status][] = [
                'laporan'    => $report,
                'tanggapan'  => $tanggapan,
                'pengesahan' => $pengesahanTigaRow,
            ];
        }

        $menungguPengesahan = $this->laporanModel->getLaporanByAny(['status' => 'menunggu pengesahan']);
        $hariIni            = $this->laporanModel->getLaporanByAny(['date' => date('Y-m-d'), 'status' => 'menunggu pengesahan']);
        $kemarin            = $this->laporanModel->getLaporanByAny(['date' => date('Y-m-d', strtotime('-1 day')), 'status' => 'menunggu pengesahan']);
        $direvisiItems      = $this->getRevisiItems();

        $revisiIdSet = [];
        foreach ($direvisiItems as $item) {
            $lid = (int) ($item['laporan']['id'] ?? 0);
            if ($lid > 0) {
                $revisiIdSet[$lid] = true;
            }
        }

        $payload = [
            'semua_laporan' => array_map(
                fn($r) => $this->normalizeRow($r, $tanggapanByLaporanId[(int) ($r['id'] ?? 0)] ?? null, isset($revisiIdSet[(int) ($r['id'] ?? 0)])),
                $reports
            ),
            'semua'    => array_map(fn($r) => $this->normalizeRow($r, $tanggapanByLaporanId[(int) ($r['id'] ?? 0)] ?? null, isset($revisiIdSet[(int) ($r['id'] ?? 0)])), is_array($menungguPengesahan) ? $menungguPengesahan : []),
            'hariIni'  => array_map(fn($r) => $this->normalizeRow($r, $tanggapanByLaporanId[(int) ($r['id'] ?? 0)] ?? null, isset($revisiIdSet[(int) ($r['id'] ?? 0)])), is_array($hariIni) ? $hariIni : []),
            'kemarin'  => array_map(fn($r) => $this->normalizeRow($r, $tanggapanByLaporanId[(int) ($r['id'] ?? 0)] ?? null, isset($revisiIdSet[(int) ($r['id'] ?? 0)])), is_array($kemarin) ? $kemarin : []),
            'selesai'  => array_map(
                fn($item) => $this->normalizeRow($item['laporan'], $item['tanggapan'] ?? null, isset($revisiIdSet[(int) ($item['laporan']['id'] ?? 0)])),
                $this->groupedData['selesai'] ?? []
            ),
            'direvisi' => array_map(
                fn($item) => $this->normalizeRow($item['laporan'], $item['tanggapan'] ?? null, true),
                $direvisiItems
            ),
        ];

        $payload['gabungan'] = $this->mergeUniqueById($payload['semua'], $payload['direvisi']);

        $allowedFilters = ['semua_laporan', 'gabungan', 'semua', 'direvisi', 'hariIni', 'kemarin', 'selesai'];
        $activeFilter   = (string) ($this->request->getGet('filter') ?? 'semua_laporan');
        if (! in_array($activeFilter, $allowedFilters, true)) {
            $activeFilter = 'semua_laporan';
        }

        $initialRows = $payload[$activeFilter] ?? $payload['semua_laporan'];

        return view('admin/dashboard', [
            'username'                => user()->username,
            'laporan'                 => $payload,
            'laporanRaw'              => $reports,
            'initialRows'             => $initialRows,
            'activeFilter'            => $activeFilter,
            'total'                   => count($reports),
            'totalDiproses'           => $rekapStatus['diproses'] ?? 0,
            'totalMenunggu'           => $rekapStatus['menunggu'] ?? 0,
            'totalSelesai'            => $rekapStatus['selesai'] ?? 0,
            'totalTindakLanjut'       => $rekapStatus['tindak lanjut'] ?? 0,
            'totalMenungguPengesahan' => $rekapStatus['menunggu pengesahan'] ?? 0,
            'totalDitolak'            => $rekapStatus['ditolak'] ?? 0,
        ]);
    }

    public function detail(?int $laporan_id = null)
    {
        $laporanId = (int) ($laporan_id ?: session()->get('spoof_detail_laporan_id') ?: 0);
        if ($laporanId <= 0) {
            throw PageNotFoundException::forPageNotFound();
        }

        $laporan    = $this->laporanModel->getLaporanByAny(['laporan_id' => $laporanId]);
        $tanggapan  = $this->tanggapanLaporanModel->getByLaporanId($laporanId);
        $pengesahan = $this->pengesahanLaporanModel->getByLaporanId($laporanId);

        $laporanFoto = $this->fotoDokumentasiModel->getFotoById($laporanId, null, 'keluhan');

        $tanggapanId   = (is_array($tanggapan) && ! empty($tanggapan['id'])) ? (int) $tanggapan['id'] : null;
        $tanggapanFoto = $tanggapanId !== null
            ? $this->fotoDokumentasiModel->getFotoById(null, $tanggapanId, 'perbaikan')
            : [];

        return view('admin/detailadmin', [
            'laporan'       => $laporan,
            'tanggapan'     => $tanggapan,
            'pengesahan'    => $pengesahan,
            'laporanFoto'   => $laporanFoto,
            'tanggapanFoto' => $tanggapanFoto,
        ]);
    }

    private function getRevisiItems(): array
    {
        $direvisi = [];

        foreach ($this->groupedData as $items) {
            if (! is_array($items)) {
                continue;
            }

            foreach ($items as $item) {
                if ($this->hasCatatanRevisi($item['tanggapan'] ?? null)) {
                    $direvisi[] = $item;
                }
            }
        }

        return $direvisi;
    }

    private function hasCatatanRevisi($tanggapan): bool
    {
        if (! is_array($tanggapan) || $tanggapan === []) {
            return false;
        }

        return array_key_exists('catatan_revisi', $tanggapan)
            && trim((string) ($tanggapan['catatan_revisi'] ?? '')) !== '';
    }

    private function normalizeRow(array $report, $tanggapan, bool $isRevisi): array
    {
        $tanggapanArr = is_array($tanggapan) ? $tanggapan : [];
        $id           = (int) ($report['id'] ?? 0);
        $encrypter    = \Config\Services::encrypter();

        return [
            'id'                     => $id,
            'ref_token'              => $id > 0 ? bin2hex($encrypter->encrypt((string) $id)) : '',
            'nomor_laporan'          => $report['nomor_laporan'] ?? '',
            'nama_pelapor'           => $report['nama_pelapor'] ?? '',
            'objek'                  => $report['objek'] ?? '',
            'status_label'           => $report['status'] ?? '',
            'is_revisi'              => $isRevisi,
            'has_jawaban_revisi'     => $isRevisi && ! empty($tanggapanArr['jawaban_revisi']),
            'catatan_revisi'         => $tanggapanArr['catatan_revisi'] ?? '',
            'jawaban_revisi'         => $tanggapanArr['jawaban_revisi'] ?? '',
            'tanggal_jawaban_revisi' => $tanggapanArr['tanggal_jawaban_revisi'] ?? '',
        ];
    }

    private function mergeUniqueById(array $primary, array $secondary): array
    {
        $map = [];
        foreach (array_merge($primary, $secondary) as $row) {
            $id = (int) ($row['id'] ?? 0);
            if ($id > 0 && ! isset($map[$id])) {
                $map[$id] = $row;
            }
        }
        return array_values($map);
    }
}
