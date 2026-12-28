<?php

namespace App\Controllers\KepalaUnit;

use App\Controllers\BaseController;
use App\Models\PengesahanLaporanModel;
use App\Models\LaporanModel;
use App\Models\TanggapanLaporanModel;
use App\Models\FotoDokumentasi;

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

    public function detail(int $laporan_id)
    {
        $laporan    = $this->laporan->getLaporanByAny(['laporan_id' => $laporan_id]);
        $tanggapan  = $this->tanggapanLaporan->getByLaporanId($laporan_id);
        $pengesahan = $this->pengesahanLaporan->getByLaporanId($laporan_id);

        $laporanFoto = $this->foto->getFotoById($laporan_id, null, 'keluhan');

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
        $direvisi = $this->getRevisiItems();

        $data = [
            'selesai'            => $this->data['selesai'] ?? [],
            'menungguPengesahan' => $this->data['menunggu pengesahan'] ?? [],
            'direvisi'           => $direvisi,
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

    private function hasCatatanRevisi($tanggapan): bool
    {
        if (! is_array($tanggapan) || $tanggapan === []) {
            return false;
        }

        if (array_key_exists('catatan_revisi', $tanggapan)) {
            return trim((string) ($tanggapan['catatan_revisi'] ?? '')) !== '';
        }

        return false;
    }

    private function normalizeRow(array $report, $tanggapan, bool $isRevisi): array
    {
        $tanggapanArr = is_array($tanggapan) ? $tanggapan : [];

        return [
            'id'                     => (int) ($report['id'] ?? 0),
            'nomor_laporan'          => $report['nomor_laporan'] ?? '',
            'nama_pelapor'           => $report['nama_pelapor'] ?? '',
            'objek'                  => $report['objek'] ?? '',
            'status_label'           =>  $report['status'] ?? '',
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
