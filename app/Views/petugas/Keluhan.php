<?php
/**
 * @var array  $laporan
 * @var string $status
 * @var \CodeIgniter\Pager\Pager $pager
 */

date_default_timezone_set('Asia/Jakarta');

$statusAktif    = $status ?? ($_GET['status'] ?? 'semua');
$waktuServerStr = date('d M Y, H:i') . ' WIB';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Keluhan - VoxLapor</title>
    <style>
        :root {
            --primary: #1428b8;
            --primary-dark: #091566;
            --bg-page: #f4f6fb;
            --bg-soft: #eef2ff;
            --border: #cbd5e1;
            --text: #1e293b;
            --muted: #64748b;
        }
        *, *::before, *::after { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body { margin: 0; background: var(--bg-page); color: var(--text); overflow-x: hidden; }

        .topbar {
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;
            background: #fff; padding: 12px 24px; border-bottom: 1px solid var(--border);
        }
        .topbar .brand { font-weight: 800; color: var(--primary-dark); }
        .topbar nav { display: flex; flex-wrap: wrap; gap: 18px; }
        .topbar nav a { text-decoration: none; color: var(--primary); font-weight: 600; font-size: 0.92rem; }

        .container { max-width: 1120px; margin: 28px auto 40px; padding: 0 16px; }
        .page-top {
            display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;
            gap: 12px; margin-bottom: 16px;
        }
        .page-top h2 { margin: 0; color: var(--primary-dark); font-size: clamp(1.25rem, 3.5vw, 1.45rem); }

        .filter-bar { display: flex; flex-wrap: wrap; gap: 8px; }
        .filter-link {
            text-decoration: none; padding: 6px 14px; border-radius: 999px;
            font-size: 0.85rem; font-weight: 600; border: 1px solid var(--primary);
            color: var(--primary); background: #fff;
        }
        .filter-link.active { background: var(--primary); color: #fff; }

        .flash-msg {
            background: #dcfce7; border: 1px solid #86efac; color: #15803d;
            padding: 10px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 0.9rem;
        }

        .laporan-card {
            background: #fff; border-radius: 12px; overflow: hidden;
            box-shadow: 0 8px 24px rgba(9, 21, 102, 0.08);
        }
        .laporan-header {
            background: var(--primary-dark); color: #fff; padding: 14px 20px;
            display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;
        }
        .laporan-header h3 { margin: 0; font-size: 1.1rem; font-weight: 700; }
        .btn-export {
            background: #fff; color: var(--primary-dark); border: none;
            border-radius: 6px; padding: 6px 14px; font-size: 0.82rem; font-weight: 700; cursor: pointer;
        }
        .btn-export:hover { background: var(--bg-soft); }

        .table-wrap { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table.daftar-table { width: 100%; min-width: 600px; border-collapse: collapse; font-size: 0.92rem; }
        table.daftar-table thead th {
            background: #0d1d8a; color: #fff; text-align: left;
            padding: 12px 18px; font-weight: 600; white-space: nowrap;
        }
        table.daftar-table tbody tr {
            background: var(--primary-dark); color: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        }
        table.daftar-table tbody tr:last-child { border-bottom: none; }
        table.daftar-table tbody td { padding: 13px 18px; vertical-align: middle; }
        .empty-row td { text-align: center; color: #e2e8f0; padding: 20px !important; }

        .aksi-group { display: inline-flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .aksi-link, .aksi-btn {
            color: #fff; background: none; border: none; padding: 0;
            font-size: 0.88rem; font-weight: 700; text-decoration: underline; cursor: pointer;
        }
        .aksi-link:hover, .aksi-btn:hover { opacity: 0.85; }

        /* Pagination Bar Horizontal Ala Navbar */
        .pagination-wrap {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }
        .pagination-wrap nav {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 6px 10px;
            box-shadow: 0 4px 14px rgba(9, 21, 102, 0.06);
        }
        .pagination-wrap ul {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 6px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .pagination-wrap ul li {
            margin: 0;
            padding: 0;
        }
        .pagination-wrap ul li a,
        .pagination-wrap ul li span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 12px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--primary);
            background: transparent;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .pagination-wrap ul li a:hover {
            background: var(--bg-soft);
            color: var(--primary-dark);
        }
        .pagination-wrap ul li.active a,
        .pagination-wrap ul li.active span,
        .pagination-wrap ul li a[aria-current="page"],
        .pagination-wrap ul li span[aria-current="page"] {
            background: var(--primary-dark);
            color: #fff;
            font-weight: 700;
        }

        /* Lembar Cetak Satuan (Tersembunyi di layar biasa, tampil saat print satuan) */
        #area-print-satuan {
            display: none;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 20px;
        }
        .print-satuan-head {
            background: var(--primary);
            color: #fff;
            padding: 16px 20px;
        }
        .print-satuan-head h3 { margin: 0 0 4px; font-size: 1.15rem; }
        .print-satuan-head p { margin: 0; font-size: 0.85rem; opacity: 0.92; }
        .print-satuan-body { padding: 20px; }
        .print-meta-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 20px;
            margin-bottom: 16px;
            font-size: 0.9rem;
        }
        .print-item-lbl { font-size: 0.78rem; color: var(--muted); font-weight: 600; }
        .print-item-val { font-weight: 700; color: var(--text); margin-top: 2px; }
        .print-uraian-box {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 12px 14px;
            background: #f8faff;
            font-size: 0.9rem;
        }

        dialog#popup-tolak {
            border: 1px solid var(--border); border-radius: 10px;
            padding: 20px; max-width: 420px; width: 92%;
        }
        dialog#popup-tolak h3 { margin: 0 0 10px; color: var(--primary-dark); }
        dialog#popup-tolak textarea {
            width: 100%; padding: 8px 10px; border: 1px solid var(--border);
            border-radius: 6px; font-size: 0.9rem; resize: vertical;
        }
        .dialog-actions { margin-top: 14px; display: flex; justify-content: flex-end; gap: 8px; }
        .btn-tolak {
            background: #b91c1c; color: #fff; border: none;
            border-radius: 6px; padding: 8px 14px; font-weight: 600; cursor: pointer;
        }
        .btn-batal {
            background: #fff; color: var(--text); border: 1px solid var(--border);
            border-radius: 6px; padding: 8px 14px; cursor: pointer;
        }

        @media (max-width: 520px) {
            .topbar { padding: 12px 16px; }
            .print-meta-grid { grid-template-columns: 1fr; }
        }

        @media print {
            body { background: #fff; }
            .topbar, .page-top, .flash-msg, .btn-export, .pagination-wrap, dialog { display: none !important; }
            body.print-satuan .laporan-card { display: none !important; }
            body.print-satuan #area-print-satuan { display: block !important; box-shadow: none; }
            body:not(.print-satuan) .laporan-card { box-shadow: none; }
        }
    </style>
</head>
<body>

<header class="topbar">
    <div class="brand">VoxLapor</div>
    <nav>
        <a href="<?= base_url('petugas/dashboard') ?>">Home</a>
    </nav>
</header>

<main class="container">
    <div class="page-top">
        <h2>Daftar Keluhan</h2>

        <div class="filter-bar">
            <?php
            $filters = [
                'menunggu' => 'Baru',
                'diproses' => 'Diproses',
                'selesai'  => 'Selesai',
                'semua'    => 'Semua',
            ];
            foreach ($filters as $key => $label):
                $isActive = ($statusAktif === $key) ? 'active' : '';
            ?>
                <a href="?status=<?= esc($key) ?>" class="filter-link <?= $isActive ?>"><?= esc($label) ?></a>
            <?php endforeach ?>
        </div>
    </div>

    <?php if (session()->getFlashdata('pesan')): ?>
        <div class="flash-msg"><?= esc(session()->getFlashdata('pesan')) ?></div>
    <?php endif ?>

    <!-- Lembar Detail Khusus Print / Export Satuan -->
    <section id="area-print-satuan">
        <div class="print-satuan-head">
            <h3>Informasi Detail Laporan - VoxLapor POLBAN</h3>
            <p>Lembar Export / Print Satuan Keluhan</p>
        </div>      
        <div class="print-satuan-body">
            <div class="print-meta-grid">
                <div>
                    <div class="print-item-lbl">Nomor Pengaduan</div>
                    <div class="print-item-val" id="psNomor">-</div>
                </div>
                <div>
                    <div class="print-item-lbl">Status</div>
                    <div class="print-item-val" id="psStatus">-</div>
                </div>
                <div>
                    <div class="print-item-lbl">Pelapor</div>
                    <div class="print-item-val" id="psPelapor">-</div>
                </div>
                <div>
                    <div class="print-item-lbl">Objek Keluhan</div>
                    <div class="print-item-val" id="psObjek">-</div>
                </div>
                <div>
                    <div class="print-item-lbl">Gedung / Lokasi</div>
                    <div class="print-item-val" id="psGedung">-</div>
                </div>
                <div>
                    <div class="print-item-lbl">Waktu Export / Print</div>
                    <div class="print-item-val" id="psWaktu"><?= esc($waktuServerStr) ?></div>
                </div>
            </div>
            <div class="print-item-lbl" style="margin-bottom:6px;">Uraian / Keterangan Keluhan</div>
            <div class="print-uraian-box" id="psDeskripsi">-</div>
        </div>
    </section>

    <section class="laporan-card">
        <div class="laporan-header">
            <h3>Daftar Laporan</h3>
            <button type="button" class="btn-export" onclick="printSemuaLaporan()">Export/print</button>
        </div>

        <div class="table-wrap">
            <table class="daftar-table">
                <thead>
                    <tr>
                        <th>Nomor Pengaduan</th>
                        <th>Pelapor</th>
                        <th>Objek</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($laporan)): ?>
                        <tr class="empty-row">
                            <td colspan="5">Belum ada riwayat laporan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($laporan as $l): ?>
                            <?php
                            $noPengaduan = $l['nomor_laporan'] ?? ('LAP-' . $l['id']);
                            $pelapor     = $l['nama_pelapor'] ?: 'Unknown';
                            $gedung      = $l['gedung'] ?? '-';
                            $objek       = $l['objek'] ?? '-';
                            $statusRaw   = (string) ($l['status'] ?? '');
                            $statusLabel = $statusRaw !== '' ? ucwords(str_replace('_', ' ', $statusRaw)) : '-';
                            $deskripsi   = $l['deskripsi'] ?? ($l['keterangan'] ?? ($l['alasan'] ?? '-'));
                            ?>
                            <tr>
                                <td><?= esc($noPengaduan) ?></td>
                                <td><?= esc($pelapor) ?></td>
                                <td><?= esc($objek) ?></td>
                                <td><?= esc($statusLabel) ?></td>
                                <td>
                                    <div class="aksi-group">
                                        <?php if ($statusRaw === 'menunggu'): ?>
                                            <form action="<?= base_url('petugas/setujui/' . $l['id']) ?>" method="post" style="display:inline;">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="aksi-btn">Approve</button>
                                            </form>
                                            <button type="button" class="aksi-btn" onclick="bukaTolak(<?= (int) $l['id'] ?>)">Reject</button>
                                        <?php endif ?>
                                        <a href="<?= base_url('petugas/detail/' . $l['id']) ?>" class="aksi-link">Detail</a>
                                        <button type="button" class="aksi-btn"
                                            data-nomor="<?= esc($noPengaduan) ?>"
                                            data-pelapor="<?= esc($pelapor) ?>"
                                            data-gedung="<?= esc($gedung) ?>"
                                            data-objek="<?= esc($objek) ?>"
                                            data-status="<?= esc($statusLabel) ?>"
                                            data-deskripsi="<?= esc($deskripsi) ?>"
                                            onclick="exportSatuanPrint(this)">Export</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php if (isset($pager) && $pager): ?>
        <div class="pagination-wrap">
            <?= $pager->links() ?>
        </div>
    <?php endif ?>
</main>

<dialog id="popup-tolak">
    <form method="post" id="form-tolak">
        <?= csrf_field() ?>
        <h3>Tolak Laporan</h3>
        <label for="alasan">Alasan penolakan:</label><br><br>
        <textarea name="alasan" id="alasan" rows="4" required></textarea>
        <div class="dialog-actions">
            <button type="button" class="btn-batal" onclick="document.getElementById('popup-tolak').close()">Batal</button>
            <button type="submit" class="btn-tolak">Tolak</button>
        </div>
    </form>
</dialog>

<script>
function bukaTolak(id) {
    document.getElementById('form-tolak').action = '<?= base_url('petugas/tolak') ?>/' + id;
    document.getElementById('alasan').value = '';
    document.getElementById('popup-tolak').showModal();
}

function printSemuaLaporan() {
    document.body.classList.remove('print-satuan');
    window.print();
}

function exportSatuanPrint(btn) {
    document.getElementById('psNomor').textContent = btn.dataset.nomor || '-';
    document.getElementById('psPelapor').textContent = btn.dataset.pelapor || '-';
    document.getElementById('psGedung').textContent = btn.dataset.gedung || '-';
    document.getElementById('psObjek').textContent = btn.dataset.objek || '-';
    document.getElementById('psStatus').textContent = btn.dataset.status || '-';
    document.getElementById('psDeskripsi').textContent = btn.dataset.deskripsi || '-';

    document.body.classList.add('print-satuan');
    window.print();
    setTimeout(() => {
        document.body.classList.remove('print-satuan');
    }, 300);
}
</script>
</body>
</html>