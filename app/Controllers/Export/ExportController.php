<?php

namespace App\Controllers\Export;

use App\Controllers\BaseController;
use App\Models\FotoDokumentasi;
use App\Models\LaporanModel;
use App\Models\PengesahanLaporanModel;
use App\Models\TanggapanLaporanModel;
use App\Models\UserModel;
use Dompdf\Dompdf;
use Dompdf\Options;
use InvalidArgumentException;
use ZipArchive;

class ExportController extends BaseController
{
    protected LaporanModel $laporan;
    protected TanggapanLaporanModel $tanggapan;
    protected PengesahanLaporanModel $pengesahan;
    protected FotoDokumentasi $foto;
    protected UserModel $user;
    protected array $laporanExportable = [];
    protected string $userRole = 'guest';
    protected int $currentUserId = 0;

    public function __construct()
    {
        $this->laporan    = new LaporanModel();
        $this->tanggapan  = new TanggapanLaporanModel();
        $this->pengesahan = new PengesahanLaporanModel();
        $this->foto       = new FotoDokumentasi();
        $this->user       = new UserModel();

        $this->currentUserId = (int) (user_id() ?? 0);
        $currentUser = $this->currentUserId > 0
            ? $this->user->getUsersWithRole(['user_id' => $this->currentUserId])
            : [];
        $this->userRole = (string) ($currentUser['role'] ?? 'guest');

        $this->laporanExportable = match ($this->userRole) {
            'user'       => $this->laporan->getLaporanByAny(['user_id' => $this->currentUserId, 'status' => 'selesai']),
            'petugas',
            'admin'      => $this->laporan->getLaporanByAny(),
            'kepalaunit' => $this->laporan->getLaporanByAny(['status' => ['menunggu pengesahan', 'selesai']]),
            default      => $this->laporan->getLaporanByAny(['status' => 'selesai']),
        };
    }

    public function index()
    {
        $this->hydrateExportableList();

        $bulanTersedia = [];
        foreach ($this->laporanExportable as $row) {
            $nomor = (string) ($row['nomor_laporan'] ?? '');
            if (preg_match('/^LAP-(\d{6})-/', $nomor, $m)) {
                $bulanTersedia[$m[1]] = $m[1];
            }
        }
        arsort($bulanTersedia);

        $weeklyStart = date('Y-m-d', strtotime('-7 days'));
        $weeklyEnd   = date('Y-m-d');

        return view('export/export', [
            'laporanExportable' => $this->laporanExportable,
            'userRole'          => $this->userRole,
            'bulanTersedia'     => array_values($bulanTersedia),
            'defaultMonth'      => date('Ym'),
            'weeklyRange'       => "{$weeklyStart} s/d {$weeklyEnd}",
        ]);
    }

    public function exportSingle(?int $laporan_id = null, bool $forceDownload = false)
    {
        $laporan_id = (int) ($laporan_id ?: session()->get('spoof_export_laporan_id') ?: 0);
        $this->assertAllowed($laporan_id);

        $laporan   = $this->laporan->getLaporanByAny(['laporan_id' => $laporan_id]);
        $pdfBinary = $this->renderSinglePdfBinary($laporan_id);
        $filename  = 'Laporan_' . $this->sanitizeFilename((string) ($laporan['nomor_laporan'] ?? $laporan_id)) . '.pdf';

        $download = $forceDownload || (bool) $this->request->getGet('download');

        if ($download) {
            $db = \Config\Database::connect();
            $db->transStart();

            $targetId   = isset($laporan['id']) ? (int) $laporan['id'] : $laporan_id;
            $targetKode = isset($laporan['nomor_laporan']) ? (string) $laporan['nomor_laporan'] : null;
            $status = isset($laporan['status']) ? (string) $laporan['status'] : null;

            $logged = $this->auditLog->catat(
                'pdf_exported',
                'laporan',
                $targetId > 0 ? $targetId : null,
                $targetKode,
                null,
                null,
                "Ekspor PDF arsip selesai, status laporan yang diekspor: {$status}"
            );

            if (! $logged) {
                $db->transRollback();
                log_message('error', 'Gagal mencatat audit log exportSingle untuk laporan_id={id}', ['id' => $laporan_id]);
            } else {
                $db->transComplete();

                if ($db->transStatus() === false) {
                    log_message('error', 'Transaction audit log gagal commit untuk laporan_id={id}', ['id' => $laporan_id]);
                }
            }
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', ($download ? 'attachment' : 'inline') . '; filename="' . $filename . '"')
            ->setBody($pdfBinary);
    }


    public function exportWithDokumentasi(?int $laporan_id = null)
    {
        $laporan_id = (int) ($laporan_id ?: session()->get('spoof_export_laporan_id') ?: 0);
        $this->assertAllowed($laporan_id);

        $laporan = $this->laporan->getLaporanByAny(['laporan_id' => $laporan_id]);
        if ($laporan === []) {
            throw new InvalidArgumentException("Laporan #{$laporan_id} tidak ditemukan.");
        }

        $zipPath = $this->buildZipForLaporanIds([$laporan_id], 'single_' . $laporan_id);
        $nomor   = $this->sanitizeFilename((string) ($laporan['nomor_laporan'] ?? $laporan_id));

        $db = \Config\Database::connect();
        $db->transStart();

        $targetId   = isset($laporan['id']) ? (int) $laporan['id'] : $laporan_id;
        $targetKode = isset($laporan['nomor_laporan']) ? (string) $laporan['nomor_laporan'] : null;
        $status = isset($laporan['status']) ? (string) $laporan['status'] : null;

        $logged = $this->auditLog->catat(
            'zip_exported',
            'laporan',
            $targetId > 0 ? $targetId : null,
            $targetKode,
            null,
            null,
            "Ekspor ZIP laporan dan dokumentasi selesai, status laporan yang diekspor: {$status}"
        );

        if (! $logged) {
            $db->transRollback();
            log_message('error', 'Gagal mencatat audit log exportWithDokumentasi untuk laporan_id={id}', ['id' => $laporan_id]);
        } else {
            $db->transComplete();

            if ($db->transStatus() === false) {
                log_message('error', 'Transaction audit log ZIP gagal commit untuk laporan_id={id}', ['id' => $laporan_id]);
            }
        }

        return $this->sendZipAndCleanup($zipPath, "Laporan_{$nomor}_dan_Dokumentasi.zip");
    }


    public function exportWeekly()
    {
        if (! in_array($this->userRole, ['admin', 'petugas'], true)) {
            return redirect()->to(base_url('ekspor'))
                ->with('error', 'Hanya admin dan petugas yang berhak melakukan ekspor mingguan.');
        }

        $withDocs = $this->request->getGet('dokumentasi') === '1'
            || $this->request->getPost('dokumentasi') === '1';

        $startDate = date('Y-m-d 00:00:00', strtotime('-7 days'));
        $endDate   = date('Y-m-d 23:59:59');

        $rows = $this->filterAccessibleRows(function ($builder) use ($startDate, $endDate) {
            $builder->where('laporan.created_at >=', $startDate)
                ->where('laporan.created_at <=', $endDate);
        });

        $ids   = $this->extractIds($rows);
        $label = 'Mingguan_' . date('Ymd', strtotime('-7 days')) . '_' . date('Ymd');

        if (! $withDocs) {
            $pdf = $this->renderMergedPdfBinary($ids, "Rekap Laporan Mingguan ({$label})");

            $this->recordPeriodAuditLog(
                'pdf_weekly_exported',
                $label,
                'Ekspor PDF rekap mingguan selesai (' . count($ids) . ' laporan)'
            );

            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'attachment; filename="' . $label . '.pdf"')
                ->setBody($pdf);
        }

        $zipPath = $this->buildZipForLaporanIds($ids, 'weekly');

        $this->recordPeriodAuditLog(
            'zip_weekly_exported',
            $label,
            'Ekspor ZIP rekap mingguan dan dokumentasi selesai (' . count($ids) . ' laporan)'
        );

        return $this->sendZipAndCleanup($zipPath, $label . '_Dokumentasi.zip');
    }

    public function exportMonthly()
    {
        if (! in_array($this->userRole, ['admin', 'petugas'], true)) {
            return redirect()->to(base_url('ekspor'))
                ->with('error', 'Hanya admin dan petugas yang berhak melakukan ekspor bulanan.');
        }

        $rawMonth = (string) ($this->request->getGet('bulan') ?? $this->request->getPost('bulan') ?? date('Ym'));
        $ym       = preg_replace('/\D/', '', $rawMonth) ?: date('Ym');
        if (strlen($ym) !== 6) {
            throw new InvalidArgumentException('Format bulan harus YYYYMM (contoh: 202612).');
        }

        $withDocs = $this->request->getGet('dokumentasi') === '1'
            || $this->request->getPost('dokumentasi') === '1';

        $rows = $this->filterAccessibleRows(function ($builder) use ($ym) {
            $builder->like('laporan.nomor_laporan', 'LAP-' . $ym . '-', 'after');
        });

        $ids   = $this->extractIds($rows);
        $label = "Bulanan_{$ym}";

        if (! $withDocs) {
            $pdf = $this->renderMergedPdfBinary($ids, "Rekap Laporan Bulanan {$ym}");

            $this->recordPeriodAuditLog(
                'pdf_monthly_exported',
                $label,
                'Ekspor PDF rekap bulanan selesai (' . count($ids) . ' laporan)'
            );

            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'attachment; filename="' . $label . '.pdf"')
                ->setBody($pdf);
        }

        $zipPath = $this->buildZipForLaporanIds($ids, 'monthly_' . $ym);

        $this->recordPeriodAuditLog(
            'zip_monthly_exported',
            $label,
            'Ekspor ZIP rekap bulanan dan dokumentasi selesai (' . count($ids) . ' laporan)'
        );

        return $this->sendZipAndCleanup($zipPath, $label . '_Dokumentasi.zip');
    }

    private function recordPeriodAuditLog(string $action, string $label, string $keterangan): void
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $logged = $this->auditLog->catat(
            $action,
            'laporan',
            null,
            $label,
            null,
            null,
            $keterangan
        );

        if (! $logged) {
            $db->transRollback();
            log_message('error', 'Gagal mencatat audit log {action} untuk periode={label}', [
                'action' => $action,
                'label'  => $label,
            ]);
            return;
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            log_message('error', 'Transaction audit log gagal commit untuk {action} periode={label}', [
                'action' => $action,
                'label'  => $label,
            ]);
        }
    }

    public function exportSelected()
    {
        $rawIds = $this->request->getPost('laporan_ids');
        $mode   = (string) ($this->request->getPost('mode') ?? 'pdf'); // 'pdf' | 'zip'

        $ids = is_array($rawIds)
            ? array_values(array_unique(array_filter(array_map('intval', $rawIds), static fn($id) => $id > 0)))
            : [];

        if ($ids === []) {
            return redirect()->back()->with('error', 'Pilih minimal satu laporan di daftar pilihan.');
        }

        $nomorList = [];
        foreach ($ids as $id) {
            $this->assertAllowed($id);
            $row = $this->laporan->getLaporanByAny(['laporan_id' => $id]);
            if (is_array($row) && ! empty($row['nomor_laporan'])) {
                $nomorList[] = (string) $row['nomor_laporan'];
            }
        }

        $label = 'Pilihan_' . date('Ymd_His');
        $meta  = [
            'mode'          => $mode === 'zip' ? 'zip' : 'pdf',
            'count'         => count($ids),
            'laporan_ids'   => $ids,
            'nomor_laporan' => $nomorList,
            'filename'      => $mode === 'zip' ? $label . '_Dokumentasi.zip' : $label . '.pdf',
        ];

        if ($mode === 'zip') {
            $zipPath = $this->buildZipForLaporanIds($ids, 'selected');

            $this->recordSelectedAuditLog(
                'zip_selected_exported',
                $label,
                $meta,
                'Ekspor ZIP pilihan selesai (' . count($ids) . ' laporan)'
            );

            return $this->sendZipAndCleanup($zipPath, $label . '_Dokumentasi.zip');
        }

        $pdf = $this->renderMergedPdfBinary($ids, 'Rekap Laporan Pilihan');

        $this->recordSelectedAuditLog(
            'pdf_selected_exported',
            $label,
            $meta,
            'Ekspor PDF pilihan selesai (' . count($ids) . ' laporan)'
        );

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $label . '.pdf"')
            ->setBody($pdf);
    }

    private function recordSelectedAuditLog(string $action, string $label, array $afterMeta, string $keterangan): void
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $logged = $this->auditLog->catat(
            $action,
            'laporan',
            null,
            $label,
            null,
            $afterMeta,
            $keterangan
        );

        if (! $logged) {
            $db->transRollback();
            log_message('error', 'Gagal mencatat audit log {action} untuk {label}', [
                'action' => $action,
                'label'  => $label,
            ]);
            return;
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            log_message('error', 'Transaction audit log gagal commit untuk {action} {label}', [
                'action' => $action,
                'label'  => $label,
            ]);
        }
    }


    private function hydrateExportableList(): void
    {
        if ($this->userRole === 'kepalaunit') {
            $rowsTanggapanRevisi = $this->tanggapan
                ->select('laporan_id')
                ->whereIn('status_revisi', ['menunggu', 'diproses', 'selesai'])
                ->findAll();

            $laporanIdsRevisi = array_values(array_unique(array_filter(
                array_column($rowsTanggapanRevisi, 'laporan_id'),
                static fn($id) => ! empty($id)
            )));

            $laporanRevisi = [];
            foreach ($laporanIdsRevisi as $laporanId) {
                $detail = $this->laporan->getLaporanByAny(['laporan_id' => (int) $laporanId]);
                if (is_array($detail) && isset($detail['id'])) {
                    $laporanRevisi[] = $detail;
                }
            }

            $merged = [];
            foreach (array_merge($this->laporanExportable, $laporanRevisi) as $row) {
                if (isset($row['id'])) {
                    $merged[(int) $row['id']] = $row;
                }
            }
            $this->laporanExportable = array_values($merged);
        }

        $laporanIds = $this->extractIds($this->laporanExportable);
        $badgeByLaporanId = [];

        if ($laporanIds !== []) {
            $tanggapanRows = $this->tanggapan
                ->whereIn('laporan_id', $laporanIds)
                ->orderBy('id', 'DESC')
                ->findAll();

            foreach ($tanggapanRows as $tanggapan) {
                $lid = (int) ($tanggapan['laporan_id'] ?? 0);
                if ($lid <= 0 || isset($badgeByLaporanId[$lid])) {
                    continue;
                }
                $label = $this->resolveStatusRevisi($tanggapan);
                if ($label !== null) {
                    $badgeByLaporanId[$lid] = $label;
                }
            }
        }

        foreach ($this->laporanExportable as &$row) {
            $lid = (int) ($row['id'] ?? 0);
            $row['revisi_badge'] = $badgeByLaporanId[$lid] ?? null;
        }
        unset($row);
    }

    private function assertAllowed(int $laporan_id): void
    {
        if ($laporan_id <= 0) {
            throw new InvalidArgumentException('ID laporan tidak valid.');
        }
        if ($this->userRole === 'admin') {
            return;
        }

        $allowedIds = $this->extractIds($this->laporanExportable);
        if (! in_array($laporan_id, $allowedIds, true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Laporan tidak ditemukan atau tidak berhak diakses.');
        }
    }

    private function filterAccessibleRows(callable $extraWhere): array
    {
        $builder = $this->laporan->builder()
            ->select('laporan.id, laporan.nomor_laporan, laporan.created_at, laporan.status, laporan.user_id');

        if ($this->userRole === 'user') {
            $builder->where('laporan.user_id', $this->currentUserId)
                ->where('laporan.status', 'selesai');
        } elseif ($this->userRole === 'kepalaunit') {
            $builder->whereIn('laporan.status', ['menunggu pengesahan', 'selesai']);
        } elseif ($this->userRole !== 'admin' && $this->userRole !== 'petugas') {
            $builder->where('laporan.status', 'selesai');
        }

        $extraWhere($builder);

        return $builder->orderBy('laporan.created_at', 'DESC')->get()->getResultArray();
    }

    private function renderSinglePdfBinary(int $laporan_id): string
    {
        $laporan     = $this->laporan->getLaporanByAny(['laporan_id' => $laporan_id]);
        $tanggapan   = $this->tanggapan->getByLaporanId($laporan_id);
        $pengesahan  = $this->pengesahan->getByLaporanId($laporan_id);
        $laporanFoto = $this->foto->getFotoById($laporan_id, null, 'keluhan');

        $html = view('export/pdf_laporan', [
            'laporan'     => $laporan,
            'tanggapan'   => $tanggapan,
            'pengesahan'  => $pengesahan,
            'laporanFoto' => $laporanFoto,
        ]);

        return $this->htmlToPdfBinary($html);
    }

    private function renderMergedPdfBinary(array $laporanIds, string $judul): string
    {
        if ($laporanIds === []) {
            $html = '<h3>' . esc($judul) . '</h3><p>Tidak ada laporan pada rentang/pilihan ini.</p>';
            return $this->htmlToPdfBinary($html);
        }

        $pages = [];
        foreach ($laporanIds as $id) {
            $laporan     = $this->laporan->getLaporanByAny(['laporan_id' => (int) $id]);
            $tanggapan   = $this->tanggapan->getByLaporanId((int) $id);
            $pengesahan  = $this->pengesahan->getByLaporanId((int) $id);
            $laporanFoto = $this->foto->getFotoById((int) $id, null, 'keluhan');

            $pages[] = view('export/pdf_laporan', [
                'laporan'     => $laporan,
                'tanggapan'   => $tanggapan,
                'pengesahan'  => $pengesahan,
                'laporanFoto' => $laporanFoto,
            ]);
        }

        // Gabungkan body tiap formulir dengan page break antar laporan
        $mergedHtml = '';
        foreach ($pages as $i => $html) {
            if ($i > 0) {
                $mergedHtml .= '<div style="page-break-before: always;"></div>';
            }
            if (preg_match('/<body[^>]*>(.*)<\/body>/is', $html, $m)) {
                $mergedHtml .= $m[1];
            } else {
                $mergedHtml .= $html;
            }
        }

        if (preg_match('/<head[^>]*>(.*)<\/head>/is', $pages[0], $h)) {
            $wrapped = '<!DOCTYPE html><html lang="id"><head>' . $h[1] . '</head><body>' . $mergedHtml . '</body></html>';
        } else {
            $wrapped = $mergedHtml;
        }

        return $this->htmlToPdfBinary($wrapped);
    }

    private function htmlToPdfBinary(string $html): string
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    private function buildZipForLaporanIds(array $laporanIds, string $prefix): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new \RuntimeException('Ekstensi PHP ZipArchive tidak aktif.');
        }

        $tmpDir = WRITEPATH . 'cache/exports/';
        if (! is_dir($tmpDir)) {
            mkdir($tmpDir, 0775, true);
        }

        $zipPath = $tmpDir . $prefix . '_' . uniqid('', true) . '.zip';
        $zip     = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Gagal membuat file ZIP.');
        }

        $usedZipPaths = [];

        foreach ($laporanIds as $id) {
            $id      = (int) $id;
            $laporan = $this->laporan->getLaporanByAny(['laporan_id' => $id]);
            $nomor   = $this->sanitizeFilename((string) ($laporan['nomor_laporan'] ?? $id));

            // 1. Masukkan PDF laporan
            $pdfBinary = $this->renderSinglePdfBinary($id);
            $pdfName   = count($laporanIds) === 1
                ? "Laporan_{$nomor}.pdf"
                : "pdf/Laporan_{$nomor}.pdf";
            $zip->addFromString($pdfName, $pdfBinary);

            // 2. Dokumentasi pelapor (kategori: keluhan)
            $fotoPelapor = $this->foto->getFotoById($id, null, 'keluhan');
            $this->addFotosToZip($zip, $fotoPelapor, 'dokumentasi_pelapor', $nomor, $usedZipPaths);

            // 3. Dokumentasi petugas (kategori: perbaikan)
            $fotoPetugas = $this->foto->getFotoById($id, null, 'perbaikan');
            $this->addFotosToZip($zip, $fotoPetugas, 'dokumentasi_petugas', $nomor, $usedZipPaths);
        }

        $zip->close();

        return $zipPath;
    }

    private function addFotosToZip(ZipArchive $zip, array $fotos, string $folder, string $nomorLaporan, array &$usedPaths): void
    {
        foreach ($fotos as $idx => $foto) {
            $relPath = ltrim(str_replace('\\', '/', (string) ($foto['file_path'] ?? '')), '/');
            if ($relPath === '') {
                continue;
            }

            $fullPath = FCPATH . $relPath;
            if (! is_file($fullPath) || ! is_readable($fullPath)) {
                continue;
            }

            $ext      = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION)) ?: 'png';
            $baseName = $this->sanitizeFilename(pathinfo($fullPath, PATHINFO_FILENAME));
            $entry    = "{$folder}/{$nomorLaporan}_{$baseName}.{$ext}";

            if (isset($usedPaths[$entry])) {
                $entry = "{$folder}/{$nomorLaporan}_{$baseName}_" . ($idx + 1) . ".{$ext}";
            }
            $usedPaths[$entry] = true;

            $zip->addFile($fullPath, $entry);
        }
    }

    private function sendZipAndCleanup(string $zipPath, string $downloadName)
    {
        $binary = (string) file_get_contents($zipPath);
        @unlink($zipPath);

        return $this->response
            ->setHeader('Content-Type', 'application/zip')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $downloadName . '"')
            ->setHeader('Content-Length', (string) strlen($binary))
            ->setBody($binary);
    }

    private function extractIds(array $rows): array
    {
        return array_values(array_unique(array_filter(
            array_map(static fn($r) => isset($r['id']) ? (int) $r['id'] : 0, $rows),
            static fn($id) => $id > 0
        )));
    }

    private function sanitizeFilename(string $value): string
    {
        return preg_replace('/[^A-Za-z0-9_-]+/', '_', $value) ?: 'file';
    }

    private function resolveStatusRevisi(array $tanggapan): ?string
    {
        $statusRev = strtolower(trim((string) ($tanggapan['status_revisi'] ?? '')));

        return match ($statusRev) {
            'menunggu' => 'menunggu revisi',
            'diproses' => 'sedang direvisi',
            'selesai'  => 'pernah direvisi',
            default    => null,
        };
    }

    public function openByRef()
    {
        $ref    = trim((string) ($this->request->getPost('ref') ?? ''));
        $action = (string) ($this->request->getPost('action') ?? 'preview');

        if ($ref === '' || ! ctype_xdigit($ref)) {
            return redirect()->to(base_url('ekspor'))->with('error', 'Referensi laporan tidak valid.');
        }

        try {
            $encrypter = \Config\Services::encrypter();
            $laporanId = (int) $encrypter->decrypt(hex2bin($ref));
        } catch (\Throwable) {
            return redirect()->to(base_url('ekspor'))->with('error', 'Token laporan tidak valid.');
        }

        $this->assertAllowed($laporanId);
        session()->set('spoof_export_laporan_id', $laporanId);

        return match ($action) {
            'download' => $this->exportSingle($laporanId, true),
            'zip'      => $this->exportWithDokumentasi($laporanId),
            default    => $this->exportSingle($laporanId, false),
        };
    }
}
