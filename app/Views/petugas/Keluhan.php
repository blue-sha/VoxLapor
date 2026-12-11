<?php
/**
 * @var array  $laporan
 * @var string $status
 * @var \CodeIgniter\Pager\Pager $pager
 */

$statusAktif = $status ?? ($_GET['status'] ?? 'semua');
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
        * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body { margin: 0; background: var(--bg-page); color: var(--text); }

        .topbar {
            display: flex; justify-content: space-between; align-items: center;
            background: #fff; padding: 12px 24px; border-bottom: 1px solid var(--border);
        }
        .topbar .brand { font-weight: 800; color: var(--primary-dark); }
        .topbar nav a { margin-left: 18px; text-decoration: none; color: var(--primary); font-weight: 600; font-size: 0.92rem; }

        .container { max-width: 1120px; margin: 28px auto 40px; padding: 0 16px; }
        .page-top {
            display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;
            gap: 12px; margin-bottom: 16px;
        }
        .page-top h2 { margin: 0; color: var(--primary-dark); font-size: 1.45rem; }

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
            display: flex; justify-content: space-between; align-items: center;
        }
        .laporan-header h3 { margin: 0; font-size: 1.1rem; font-weight: 700; }
        .btn-export {
            background: #fff; color: var(--primary-dark); border: none;
            border-radius: 6px; padding: 6px 14px; font-size: 0.82rem; font-weight: 700; cursor: pointer;
        }
        .btn-export:hover { background: var(--bg-soft); }

        .table-wrap { overflow-x: auto; }
        table.daftar-table { width: 100%; border-collapse: collapse; font-size: 0.92rem; }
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

        .pagination-wrap { margin-top: 18px; display: flex; justify-content: center; }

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

        @media print {
            .topbar, .page-top, .btn-export, .pagination-wrap, dialog { display: none !important; }
            .laporan-card { box-shadow: none; }
        }
    </style>
</head>
<body>

<header class="topbar">
    <div class="brand">VoxLapor</div>
    <nav>
        <a href="<?= base_url('petugas/dashboard') ?>">Dashboard</a>
        <a href="<?= base_url('petugas/keluhan') ?>">Keluhan</a>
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

    <section class="laporan-card">
        <div class="laporan-header">
            <h3>Daftar Laporan</h3>
            <button type="button" class="btn-export" onclick="window.print()">Export/print</button>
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
                            $statusLabel = ucwords(str_replace('_', ' ', (string) $l['status']));
                            ?>
                            <tr>
                                <td><?= esc($noPengaduan) ?></td>
                                <td><?= esc($pelapor) ?></td>
                                <td><?= esc($l['objek']) ?></td>
                                <td><?= esc($statusLabel) ?></td>
                                <td>
                                    <div class="aksi-group">
                                        <?php if ($l['status'] === 'menunggu'): ?>
                                            <form action="<?= base_url('petugas/setujui/' . $l['id']) ?>" method="post" style="display:inline;">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="aksi-btn">Approve</button>
                                            </form>
                                            <button type="button" class="aksi-btn" onclick="bukaTolak(<?= (int) $l['id'] ?>)">Reject</button>
                                        <?php endif ?>
                                        <a href="<?= base_url('petugas/detail/' . $l['id']) ?>" class="aksi-link">Detail</a>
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
</script>
</body>
</html>