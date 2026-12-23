<?php

namespace App\Controllers\Export;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\LaporanModel;
use App\Models\TanggapanLaporanModel;
use App\Models\PengesahanLaporanModel;

class ExportController extends BaseController
{
    protected LaporanModel $laporan;
    protected TanggapanLaporanModel $tanggapan;
    protected PengesahanLaporanModel $pengesahan;

    public function __construct()
    {
        $this->laporan = new LaporanModel();
        $this->tanggapan = new TanggapanLaporanModel();
        $this->pengesahan = new PengesahanLaporanModel();
    }
    public function index()
    {
        $laporanExportable = $this->laporan->getLaporanByAny(['status' => 'selesai']);
        $data = [
            'laporanExportable' => $laporanExportable
        ];
        return view('export/export', $data);
    }

    public function exportSingle(int $laporan_id)
    {
        $laporan = $this->laporan->getLaporanByAny(['laporan_id' => $laporan_id]);
        $tanggapan = $this->tanggapan->getByLaporanId($laporan_id);
        $pengesahan = $this->pengesahan->getByLaporanId($laporan_id);

        if ($laporan['status'] !== 'selesai') {
            return redirect()->back()->with('error', 'Hanya laporan berstatus selesai yang dapat diekspor.');
        }

        $html = view('export/pdf_laporan', [
            'laporan'    => $laporan,
            'tanggapan'  => $tanggapan,
            'pengesahan' => $pengesahan,
        ]);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $dompdf->stream('Laporan_' . $laporan['nomor_laporan'] . '.pdf', [
            'Attachment' => false, // false = buka preview di tab baru, true = langsung download
        ]);
    }
}
