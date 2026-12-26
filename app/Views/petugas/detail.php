<?php

/**
 * @var array       $laporan
 * @var array|null  $tanggapan
 * @var string      $status_penanganan
 * @var bool        $isEdit
 * @var string      $namaPetugas
 * @var string      $nama_petugas
 * @var array       $fotoKeluhan
 * @var array       $fotoBalasan
 */

$statusLaporan     = (string) ($laporan['status'] ?? '');
$statusPenanganan  = (string) ($status_penanganan ?? ($tanggapan['status_penanganan'] ?? ''));
$bisaTindakLanjut  = ! in_array($statusLaporan, ['menunggu', 'ditolak'], true);

$modeEditAwal      = (bool) ($isEdit ?? false);
$tanggapan         = $tanggapan ?? [];
$adaTanggapan      = ! empty($tanggapan);
$isEdit            = $modeEditAwal || $adaTanggapan;
$namaPetugasTampil = $namaPetugas ?? ($nama_petugas ?? 'Petugas');

$statusVal         = old('statusPenanganan', $tanggapan['status_penanganan'] ?? '');
$hasilVal          = old('hasilPemeriksaan', $tanggapan['hasil_pemeriksaan'] ?? '');
$tindakanVal       = old('tindakan', $tanggapan['tindakan_dilakukan'] ?? '');
$tglPeriksa        = old('tanggalPemeriksaan', $tanggapan['tanggal_pemeriksaan'] ?? '');
$targetVal         = old('target', $tanggapan['target_penyelesaian'] ?? '');
$ttdLama           = $tanggapan['tanda_tangan'] ?? '';
$validationErrors  = session('errors') ?? [];
$laporanId         = (int) ($laporan['id'] ?? ($tanggapan['laporan_id'] ?? 0));

$modeEditAwal = $modeEditAwal || ! empty($validationErrors) || (bool) session()->getFlashdata('error');
if (! in_array($statusLaporan, ['disetujui', 'diproses', 'tindak lanjut'], true)) {
    $modeEditAwal = false;
}

$daftarFoto = array_column($fotoKeluhan ?? [], 'nama_file');
if (empty($daftarFoto) && ! empty($laporan['foto'])) {
    $daftarFoto = [$laporan['foto']];
}

// Helper aman untuk membentuk URL file upload (menghindari double slash atau spasi)
$urlUpload = static function (string $folder, string $filename): string {
    $filename = ltrim($filename, '/');
    return base_url(rtrim($folder, '/') . '/' . $filename);
};

$labelStatus = match ($statusLaporan) {
    'menunggu'            => 'Menunggu Verifikasi',
    'ditolak'             => 'Ditolak',
    'disetujui'           => 'Disetujui',
    'diproses'            => 'Diproses',
    'tindak lanjut'       => 'Tindak Lanjut',
    'menunggu pengesahan' => 'Menunggu Pengesahan',
    'selesai'             => 'Selesai',
    default               => $statusLaporan !== '' ? ucwords($statusLaporan) : 'Status Tidak Diketahui',
};

$nomorLaporan = $laporan['nomor_pengaduan'] ?? ($laporan['nomor_laporan'] ?? '-');
$waktuLapor   = $laporan['tanggal_pengaduan'] ?? ($laporan['tanggal_ditemukan'] ?? '-');
$jenisKeluhan = $laporan['objek'] ?? '-';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan - VoxLapor</title>
    <style>
        :root {
            --accent: #f59e0b;
            --accent-deep: #d97706;
            --glass: rgba(24, 29, 54, 0.56);
            --glass-strong: rgba(16, 20, 40, 0.84);
            --glass-input: rgba(15, 19, 36, 0.62);
            --border: rgba(255, 255, 255, 0.20);
            --text: #f8fafc;
            --muted: #cbd5e1;
            --danger: #ef4444;
            --success: #22c55e;
            --bg-mountain: url('<?= esc(base_url('assets/img/bg-mountain.jpg'), 'attr') ?>');
        }

        *, *::before, *::after {
            box-sizing: border-box;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--text);
            background:
                linear-gradient(180deg, rgba(13, 17, 36, 0.72) 0%, rgba(28, 25, 48, 0.62) 55%, rgba(15, 18, 34, 0.85) 100%),
                var(--bg-mountain) center / cover fixed no-repeat,
                linear-gradient(135deg, #1b2244 0%, #3b2d4a 55%, #161b33 100%);
        }

        body.drawer-open {
            overflow: hidden;
        }

        /* Backdrop & Drawer Sidebar di pinggir */
        .nav-backdrop {
            position: fixed;
            inset: 0;
            z-index: 35;
            background: rgba(9, 12, 26, 0.62);
            backdrop-filter: blur(4px);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.22s ease;
        }

        .nav-backdrop.open {
            opacity: 1;
            pointer-events: auto;
        }

        .side-drawer {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 40;
            width: 268px;
            max-width: 84vw;
            background: rgba(16, 20, 40, 0.94);
            backdrop-filter: blur(18px);
            border-right: 1px solid var(--border);
            box-shadow: 18px 0 44px rgba(0, 0, 0, 0.45);
            transform: translateX(-100%);
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1);
            display: flex;
            flex-direction: column;
            padding: 18px 16px;
            gap: 14px;
        }

        .side-drawer.open {
            transform: translateX(0);
        }

        .drawer-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
        }

        .drawer-title {
            font-weight: 800;
            font-size: 1.05rem;
            color: #fff;
        }

        .drawer-title span { color: var(--accent); }

        .drawer-close {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.07);
            color: #fff;
            font-size: 1.25rem;
            line-height: 1;
            cursor: pointer;
        }

        .drawer-nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .drawer-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 14px;
            border-radius: 11px;
            color: var(--muted);
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 600;
            border: 1px solid transparent;
        }

        .drawer-link:hover, .drawer-link.active {
            color: #fff;
            background: rgba(245, 158, 11, 0.16);
            border-color: rgba(245, 158, 11, 0.45);
        }

        .drawer-foot {
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid var(--border);
            font-size: 0.8rem;
            color: var(--muted);
        }

        .main-wrap {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 20;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            background: rgba(14, 18, 36, 0.72);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
        }

        .brand-group {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .burger-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.06);
            color: #fff;
            font-size: 1.15rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .burger-btn:hover {
            border-color: rgba(245, 158, 11, 0.55);
            background: rgba(245, 158, 11, 0.14);
        }

        .brand-logo {
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: -0.02em;
            color: #fff;
            text-decoration: none;
        }

        .brand-logo span { color: var(--accent); }

        .brand-divider {
            width: 1px;
            height: 20px;
            background: var(--border);
        }

        .brand-inst {
            font-size: 0.9rem;
            color: var(--muted);
            font-weight: 500;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .server-clock {
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.06);
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 0.8rem;
            color: var(--muted);
            white-space: nowrap;
        }

        .btn-logout {
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.22);
            border-color: rgba(239, 68, 68, 0.5);
        }

        .content {
            max-width: 1020px;
            width: 100%;
            margin: 0 auto;
            padding: 24px 24px 48px;
        }

        .page-head {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 14px;
        }

        .page-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .page-head h1 {
            margin: 0;
            font-size: 1.85rem;
            font-weight: 800;
        }

        .page-head h1 span { color: var(--accent); }
        .page-head p { margin: 4px 0 0; color: var(--muted); font-size: 0.92rem; }

        .status-pill-top {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(245, 158, 11, 0.22);
            border: 1px solid rgba(245, 158, 11, 0.65);
            color: #fde68a;
            border-radius: 999px;
            padding: 5px 14px;
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .status-pill-top::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--accent);
        }

        .summary-strip {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            background: var(--glass);
            backdrop-filter: blur(14px);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 12px;
            margin-bottom: 18px;
        }

        .summary-box {
            background: rgba(15, 19, 36, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            padding: 10px 14px;
            min-width: 0;
        }

        .summary-k { font-size: 0.74rem; color: var(--muted); margin-bottom: 3px; }
        .summary-v { font-size: 0.98rem; font-weight: 700; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .summary-v.accent { color: var(--accent); }

        .glass-card {
            background: var(--glass);
            backdrop-filter: blur(14px);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 20px 22px;
            margin-bottom: 18px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 16px;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--accent);
        }

        .step-badge {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--accent);
            color: #111827;
            font-size: 0.9rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .field-glass {
            background: var(--glass-input);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 12px;
            padding: 10px 14px;
        }

        .field-glass .lbl {
            display: block;
            font-size: 0.74rem;
            color: var(--muted);
            margin-bottom: 3px;
        }

        .field-glass .val {
            font-size: 0.95rem;
            font-weight: 600;
            color: #fff;
            word-break: break-word;
        }

        .field-glass.tall .val {
            min-height: 76px;
            font-weight: 400;
            line-height: 1.5;
        }

        .span-2 { grid-column: 1 / -1; }

        .chip-val {
            display: inline-block;
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 999px;
            padding: 6px 16px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #fff;
        }

        .foto-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-top: 8px;
        }

        .foto-item {
            display: block;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: rgba(15, 19, 36, 0.5);
            overflow: hidden;
            text-decoration: none;
            color: var(--muted);
        }

        .foto-item img {
            display: block;
            width: 100%;
            height: 140px;
            object-fit: cover;
        }

        .img-fallback {
            padding: 14px;
            font-size: 0.8rem;
            color: #fca5a5;
            text-align: center;
            word-break: break-all;
        }

        .ttd-panel {
            background: var(--glass-input);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 14px;
            min-height: 150px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .ttd-box-white {
            width: 100%;
            max-width: 560px;
            min-height: 130px;
            background: #ffffff;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
        }

        .ttd-img {
            display: block;
            max-width: 100%;
            max-height: 120px;
            object-fit: contain;
        }

        .ttd-meta { margin-top: 10px; font-size: 0.85rem; color: var(--muted); }

        .flash-banner {
            border-radius: 14px;
            padding: 12px 16px;
            margin-bottom: 16px;
            font-weight: 600;
            border: 1px solid var(--border);
            background: var(--glass-strong);
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-top: 20px;
        }

        .reject-form {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .reject-input {
            background: var(--glass-input);
            border: 1px solid var(--border);
            color: #fff;
            border-radius: 10px;
            padding: 10px 14px;
            min-width: 240px;
            font-size: 0.9rem;
        }

        .btn {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 700;
            font-size: 0.92rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-back { background: rgba(255, 255, 255, 0.08); color: #fff; }
        .btn-reject { background: rgba(239, 68, 68, 0.22); border-color: rgba(239, 68, 68, 0.55); color: #fecaca; }
        .btn-approve { background: rgba(34, 197, 94, 0.22); border-color: rgba(34, 197, 94, 0.55); color: #bbf7d0; }
        .btn-followup { background: var(--accent); border-color: var(--accent); color: #111827; margin-left: auto; }
        .btn-followup:hover { background: var(--accent-deep); }
        .btn-secondary-vox { background: rgba(255, 255, 255, 0.10); color: #fff; border-color: var(--border); }
        .btn-edit-vox { background: rgba(245, 158, 11, 0.22); color: #fde68a; border-color: rgba(245, 158, 11, 0.55); padding: 8px 16px; font-size: 0.88rem; }

        /* Dialog Glassmorphism */
        dialog.vox-dialog,
        dialog.vox-dialog.vox-glass-dialog {
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 18px;
            padding: 0;
            max-width: 780px;
            width: 94%;
            background: rgba(18, 22, 42, 0.88);
            backdrop-filter: blur(16px);
            color: var(--text);
            box-shadow: 0 22px 50px rgba(10, 14, 30, 0.55);
            overflow: hidden;
        }

        dialog.vox-dialog::backdrop {
            background: rgba(10, 14, 30, 0.65);
            backdrop-filter: blur(4px);
        }

        .vox-dialog-header {
            background: rgba(15, 19, 36, 0.82);
            border-bottom: 1px solid var(--border);
            color: #fff;
            padding: 14px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .vox-dialog-header.danger {
            background: rgba(185, 28, 28, 0.35);
            border-bottom-color: rgba(239, 68, 68, 0.45);
        }

        .vox-dialog-header h3 { margin: 0; font-size: 1rem; color: var(--accent); }
        .vox-dialog-header.danger h3 { color: #fecaca; }
        .vox-dialog-close { background: none; border: none; color: #fff; font-size: 1.35rem; cursor: pointer; }
        .vox-dialog-body { padding: 18px; font-size: 0.92rem; max-height: 74vh; overflow-y: auto; }
        .vox-dialog-item { background: rgba(24, 29, 54, 0.62); border: 1px solid rgba(255, 255, 255, 0.16); border-radius: 10px; padding: 10px 12px; margin-bottom: 12px; }
        .vox-dialog-label { font-size: 0.78rem; font-weight: 700; color: #fbbf24; margin-bottom: 4px; }
        .vox-dialog-footer { padding: 12px 18px; border-top: 1px solid var(--border); background: rgba(15, 19, 36, 0.78); display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 10px; }

        .alert-error { background: rgba(185, 28, 28, 0.25); color: #fecaca; border: 1px solid rgba(239, 68, 68, 0.5); border-radius: 10px; padding: 12px 14px; margin-bottom: 16px; font-size: 0.88rem; }
        .status-bar { display: flex; align-items: center; gap: 12px; margin-bottom: 18px; }
        .status-icon { width: 42px; height: 42px; border-radius: 50% 50% 50% 4px; background: rgba(245, 158, 11, 0.2); border: 1px solid rgba(245, 158, 11, 0.5); color: var(--accent); display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0; }
        .status-box { flex: 1; background: rgba(24, 29, 54, 0.62); border: 1px solid rgba(255, 255, 255, 0.16); border-radius: 12px; padding: 10px 14px; display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
        .status-label { font-size: 0.85rem; color: #fbbf24; font-weight: 600; }
        .status-options { display: flex; flex-wrap: wrap; gap: 8px; }
        .status-pill { background: rgba(15, 19, 36, 0.65); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 999px; padding: 5px 12px; font-size: 0.8rem; color: var(--text); cursor: pointer; display: inline-flex; align-items: center; gap: 5px; }
        .status-pill input { accent-color: var(--accent); }
        .status-pill input:checked + span { font-weight: 700; color: #fbbf24; }

        .section-box { background: rgba(24, 29, 54, 0.62); border: 1px solid rgba(255, 255, 255, 0.16); border-radius: 12px; padding: 12px; margin-bottom: 16px; }
        .section-tab { display: inline-flex; align-items: center; gap: 6px; background: var(--accent); color: #111827; padding: 6px 14px; border-radius: 8px; font-size: 0.84rem; font-weight: 700; }
        .section-box textarea { width: 100%; min-height: 100px; margin-top: 8px; border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 10px; padding: 10px 12px; background: rgba(15, 19, 36, 0.65); color: #fff; resize: vertical; }

        .two-col-form { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 16px; }
        .ttd-area { background: rgba(15, 19, 36, 0.65); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 10px; padding: 10px; margin-top: 8px; text-align: center; }
        .ttd-area canvas { width: 100%; height: 110px; background: #fff; border: 1px dashed rgba(245, 158, 11, 0.65); border-radius: 8px; touch-action: none; }
        .ttd-preview img { max-height: 60px; border: 1px solid var(--border); border-radius: 6px; margin-bottom: 6px; background: #fff; }
        .btn-clear { margin-top: 8px; background: rgba(255, 255, 255, 0.10); border: 1px solid rgba(255, 255, 255, 0.22); color: #fde68a; border-radius: 8px; padding: 6px 12px; font-size: 0.8rem; font-weight: 600; cursor: pointer; }

        .date-box { background: rgba(24, 29, 54, 0.62); border: 1px solid rgba(255, 255, 255, 0.16); border-radius: 12px; padding: 12px; }
        .date-box input[type="date"] { width: 100%; margin-top: 8px; padding: 8px 10px; border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 8px; background: rgba(15, 19, 36, 0.65); font-weight: 600; color: #fff; color-scheme: dark; }

        .footer-bar { display: grid; grid-template-columns: 1fr 1fr; background: rgba(24, 29, 54, 0.62); border: 1px solid rgba(255, 255, 255, 0.16); border-radius: 12px; overflow: hidden; margin-bottom: 16px; }
        .footer-cell { padding: 10px 14px; display: flex; align-items: center; gap: 10px; }
        .footer-cell + .footer-cell { border-left: 1px solid rgba(255, 255, 255, 0.16); }
        .footer-cell label { display: block; font-size: 0.75rem; color: var(--muted); }
        .footer-cell input[type="date"] { border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 6px; padding: 4px 8px; background: rgba(15, 19, 36, 0.65); font-weight: 700; color: #fff; margin-top: 2px; color-scheme: dark; }
        .petugas-name { font-weight: 700; color: #fbbf24; margin-top: 2px; }

        .submit-wrap { display: flex; justify-content: flex-end; gap: 10px; }
        .btn-submit { background: var(--accent); color: #111827; border: none; border-radius: 10px; padding: 10px 22px; font-weight: 700; cursor: pointer; }
        .btn-submit:hover { background: var(--accent-deep); }

        @media (max-width: 820px) {
            .summary-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid-2, .two-col-form, .footer-bar { grid-template-columns: 1fr; }
            .foto-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .footer-cell + .footer-cell { border-left: none; border-top: 1px solid rgba(255, 255, 255, 0.16); }
            .brand-divider, .brand-inst { display: none; }
            .btn-followup { margin-left: 0; }
        }
    </style>
</head>
<body>
<div id="navBackdrop" class="nav-backdrop" aria-hidden="true"></div>

<aside id="sideDrawer" class="side-drawer" aria-label="Menu navigasi samping" aria-hidden="true">
    <div class="drawer-head">
        <div class="drawer-title">Vox<span>Lapor</span></div>
        <button type="button" id="btnCloseDrawer" class="drawer-close" aria-label="Tutup menu">&times;</button>
    </div>
    <nav class="drawer-nav">
        <a class="drawer-link active" href="<?= esc(base_url('petugas/dashboard'), 'attr') ?>">Dashboard Petugas</a>
        <a class="drawer-link" href="<?= esc(base_url('logout'), 'attr') ?>">Log Out</a>
    </nav>
    <div class="drawer-foot">
        Petugas: <strong style="color:#fbbf24;"><?= esc($namaPetugasTampil) ?></strong>
    </div>
</aside>

<div class="main-wrap">
    <header class="topbar">
        <div class="brand-group">
            <button type="button" id="btnOpenDrawer" class="burger-btn" aria-label="Buka menu" aria-controls="sideDrawer" aria-expanded="false">&#9776;</button>
            <a class="brand-logo" href="<?= esc(base_url('petugas/dashboard'), 'attr') ?>">Vox<span>Lapor</span></a>
            <span class="brand-divider"></span>
            <span class="brand-inst">Politeknik Negeri Bandung</span>
        </div>
        <div class="topbar-right">
            <div class="server-clock">Waktu Server: <span id="serverClock">--:--:-- WIB</span></div>
            <a class="btn-logout" href="<?= esc(base_url('logout'), 'attr') ?>">Log Out</a>
        </div>
    </header>

    <main class="content">
        <div class="page-head">
            <div class="page-icon">&#128196;</div>
            <div>
                <h1>Detail <span>Laporan</span></h1>
                <p>Berikut rincian laporan yang masuk dan perkembangan penanganannya.</p>
            </div>
        </div>

        <div class="status-pill-top"><?= esc($labelStatus) ?></div>

        <?php foreach (['pesan' => '#86efac', 'error' => '#fca5a5'] as $kunci => $warna): ?>
            <?php if (session()->getFlashdata($kunci)): ?>
                <div class="flash-banner" style="color:<?= $warna ?>;">
                    <?= esc(session()->getFlashdata($kunci)) ?>
                </div>
            <?php endif ?>
        <?php endforeach ?>

        <section class="summary-strip" aria-label="Ringkasan laporan">
            <div class="summary-box">
                <div class="summary-k">Nomor Laporan</div>
                <div class="summary-v accent"><?= esc($nomorLaporan) ?></div>
            </div>
            <div class="summary-box">
                <div class="summary-k">Waktu Pengaduan</div>
                <div class="summary-v"><?= esc($waktuLapor) ?></div>
            </div>
            <div class="summary-box">
                <div class="summary-k">Jenis Keluhan</div>
                <div class="summary-v"><?= esc($jenisKeluhan) ?></div>
            </div>
            <div class="summary-box">
                <div class="summary-k">Tanggapan Petugas</div>
                <div class="summary-v accent">
                    <?php if ($bisaTindakLanjut): ?>
                        <?= $adaTanggapan ? 'Lihat Tanggapan' : 'Beri Tanggapan' ?>
                    <?php else: ?>
                        <?= esc($labelStatus) ?>
                    <?php endif ?>
                </div>
            </div>
        </section>

        <!-- 1. Identitas Pelapor -->
        <section class="glass-card">
            <h2 class="section-title"><span class="step-badge">1</span> Identitas pelapor</h2>
            <div class="grid-2">
                <div class="field-glass">
                    <span class="lbl">Nama Pelapor</span>
                    <div class="val"><?= esc($laporan['nama_pelapor'] ?? '-') ?></div>
                </div>
                <div class="field-glass">
                    <span class="lbl">Jurusan</span>
                    <div class="val"><?= esc($laporan['jurusan'] ?? '-') ?></div>
                </div>
                <div class="field-glass">
                    <span class="lbl">UNIT / Program Studi</span>
                    <div class="val"><?= esc($laporan['unit_program'] ?? '-') ?></div>
                </div>
                <div class="field-glass">
                    <span class="lbl">NIP / NIDN / NIM</span>
                    <div class="val"><?= esc($laporan['identitas_id'] ?? '-') ?></div>
                </div>
                <div class="field-glass">
                    <span class="lbl">Jabatan</span>
                    <div class="val"><?= esc($laporan['jabatan'] ?? '-') ?></div>
                </div>
                <div class="field-glass">
                    <span class="lbl">NO. HP / Email</span>
                    <div class="val"><?= esc($laporan['kontak'] ?? '-') ?></div>
                </div>
            </div>
        </section>

        <!-- 2. Lokasi, Jenis Keluhan dan Uraian -->
        <section class="glass-card">
            <h2 class="section-title"><span class="step-badge">2</span> Lokasi, jenis keluhan dan uraian</h2>
            <div class="grid-2">
                <div class="field-glass">
                    <span class="lbl">Gedung</span>
                    <div class="val"><?= esc($laporan['gedung'] ?? '-') ?></div>
                </div>
                <div class="field-glass">
                    <span class="lbl">Lantai</span>
                    <div class="val"><?= esc($laporan['lantai'] ?? '-') ?></div>
                </div>
                <div class="field-glass">
                    <span class="lbl">Ruangan</span>
                    <div class="val"><?= esc($laporan['ruangan'] ?? '-') ?></div>
                </div>
                <div class="field-glass">
                    <span class="lbl">Tanggal Ditemukan</span>
                    <div class="val"><?= esc($laporan['tanggal_ditemukan'] ?? '-') ?></div>
                </div>
                <div class="field-glass tall span-2">
                    <span class="lbl">Uraian Keluhan</span>
                    <div class="val"><?= nl2br(esc($laporan['keluhan'] ?? '-')) ?></div>
                </div>
            </div>
        </section>

        <!-- 3. Dampak dan Dokumentasi -->
        <section class="glass-card">
            <h2 class="section-title"><span class="step-badge">3</span> Dampak dan Dokumentasi</h2>
            <div class="grid-2" style="margin-bottom:14px;">
                <div class="field-glass">
                    <span class="lbl">Dampak yang ditimbulkan</span>
                    <div class="val"><?= esc($laporan['dampak'] ?? '-') ?></div>
                </div>
                <div class="field-glass">
                    <span class="lbl">Tingkat prioritas</span>
                    <div class="val"><span class="chip-val"><?= esc($laporan['prioritas'] ?? '-') ?></span></div>
                </div>
            </div>

            <div class="field-glass">
                <span class="lbl">Lampiran foto (<?= count($daftarFoto) ?>)</span>
                <?php if (! empty($daftarFoto)): ?>
                    <div class="foto-grid">
                        <?php foreach ($daftarFoto as $namaFoto): ?>
                            <?php $urlFoto = esc($urlUpload('uploads/laporan', $namaFoto), 'attr'); ?>
                            <a class="foto-item" href="<?= $urlFoto ?>" target="_blank" rel="noopener">
                                <img
                                    src="<?= $urlFoto ?>"
                                    alt="Dokumentasi Keluhan"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                <div class="img-fallback" style="display:none;">
                                    Foto tidak ditemukan di server.<br><small><?= $urlFoto ?></small>
                                </div>
                            </a>
                        <?php endforeach ?>
                    </div>
                <?php else: ?>
                    <div class="val" style="color:var(--muted);">Tidak ada foto dokumentasi.</div>
                <?php endif ?>
            </div>
        </section>

        <!-- 4. Tanda Tangan -->
        <section class="glass-card">
            <h2 class="section-title"><span class="step-badge">4</span> Tanda tangan</h2>
            <div class="ttd-panel">
                <?php if (! empty($laporan['tanda_tangan'])): ?>
                    <?php $urlTtdPelapor = esc($urlUpload('uploads/tanda_tangan/pelapor', $laporan['tanda_tangan']), 'attr'); ?>
                    <div class="ttd-box-white">
                        <img
                            class="ttd-img"
                            src="<?= $urlTtdPelapor ?>"
                            alt="Tanda Tangan Pelapor"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <div class="img-fallback" style="display:none; color:#b91c1c;">
                            Tanda tangan tidak ditemukan di server.<br><small><?= $urlTtdPelapor ?></small>
                        </div>
                    </div>
                <?php else: ?>
                    <span style="color:var(--muted);">Belum ada tanda tangan.</span>
                <?php endif ?>
            </div>
            <div class="ttd-meta">
                Ditandatangani oleh <?= esc($laporan['nama_pelapor'] ?? '-') ?> pada <?= esc($laporan['tanggal_ditemukan'] ?? '-') ?>
            </div>
        </section>

        <!-- Tombol Aksi -->
        <div class="actions">
            <a class="btn btn-back" href="<?= esc(base_url('petugas/dashboard'), 'attr') ?>">Kembali</a>

            <?php if ($statusLaporan === 'menunggu'): ?>
                <form class="reject-form" action="<?= esc(base_url('petugas/tolak/' . $laporanId), 'attr') ?>" method="post">
                    <?= csrf_field() ?>
                    <input class="reject-input" type="text" name="alasan" placeholder="Alasan penolakan" required>
                    <button type="submit" class="btn btn-reject">Reject</button>
                </form>

                <form action="<?= esc(base_url('petugas/setujui/' . $laporanId), 'attr') ?>" method="post" style="display:inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-approve">Approve</button>
                </form>
            <?php elseif ($statusLaporan === 'ditolak'): ?>
                <button type="button" class="btn btn-reject" onclick="document.getElementById('popup-alasan').showModal()">
                    Lihat Alasan Penolakan
                </button>

                <dialog id="popup-alasan" class="vox-dialog vox-glass-dialog">
                    <div class="vox-dialog-header danger">
                        <h3>Alasan Penolakan</h3>
                        <button type="button" class="vox-dialog-close" aria-label="Tutup" onclick="document.getElementById('popup-alasan').close()">&times;</button>
                    </div>
                    <div class="vox-dialog-body">
                        <div class="vox-dialog-item" style="background:rgba(185,28,28,0.22); color:#fecaca; margin-bottom:0;">
                            <?= nl2br(esc($laporan['alasan_ditolak'] ?? '-')) ?>
                        </div>
                    </div>
                    <div class="vox-dialog-footer">
                        <button type="button" class="btn btn-secondary-vox" onclick="document.getElementById('popup-alasan').close()">Tutup</button>
                    </div>
                </dialog>
            <?php elseif ($bisaTindakLanjut): ?>
                <button type="button" class="btn btn-followup" onclick="document.getElementById('popup-tanggapan').showModal(); sesuaikanResolusiCanvas();">
                    <?php if ($statusLaporan === 'tindak lanjut'): ?>
                        <?= $adaTanggapan ? 'Lihat Tindak Lanjut' : 'Balas Laporan' ?>
                    <?php else: ?>
                        <?= $adaTanggapan ? 'Lihat Tanggapan' : 'Balas Laporan' ?>
                    <?php endif ?>
                </button>
            <?php endif ?>
        </div>

        <?php if ($bisaTindakLanjut): ?>
            <dialog id="popup-tanggapan" class="vox-dialog vox-glass-dialog">
                <div class="vox-dialog-header">
                    <h3>Tindak Lanjut Petugas</h3>
                    <button type="button" class="vox-dialog-close" aria-label="Tutup" onclick="document.getElementById('popup-tanggapan').close()">&times;</button>
                </div>

                <div class="vox-dialog-body">
                    <?php if ($adaTanggapan): ?>
                        <div id="view-tanggapan" <?= $modeEditAwal ? 'style="display:none"' : '' ?>>
                            <div class="vox-dialog-item">
                                <div class="vox-dialog-label">Tanggal Pemeriksaan</div>
                                <div><?= esc($tanggapan['tanggal_pemeriksaan'] ?? '-') ?></div>
                            </div>
                            <div class="vox-dialog-item">
                                <div class="vox-dialog-label">Hasil Pemeriksaan</div>
                                <div><?= nl2br(esc($tanggapan['hasil_pemeriksaan'] ?? '-')) ?></div>
                            </div>
                            <div class="vox-dialog-item">
                                <div class="vox-dialog-label">Tindakan yang Dilakukan</div>
                                <div><?= nl2br(esc($tanggapan['tindakan_dilakukan'] ?? '-')) ?></div>
                            </div>
                            <div class="vox-dialog-item">
                                <div class="vox-dialog-label">Status Penanganan</div>
                                <div><?= esc($statusPenanganan !== '' ? ucwords(str_replace('_', ' ', $statusPenanganan)) : '-') ?></div>
                            </div>
                            <?php if (! empty($tanggapan['target_penyelesaian'])): ?>
                                <div class="vox-dialog-item">
                                    <div class="vox-dialog-label">Target Penyelesaian</div>
                                    <div><?= esc($tanggapan['target_penyelesaian']) ?></div>
                                </div>
                            <?php endif ?>
                            <?php if (! empty($fotoBalasan)): ?>
                                <div class="vox-dialog-item">
                                    <div class="vox-dialog-label">Foto Balasan</div>
                                    <div class="foto-grid">
                                        <?php foreach ($fotoBalasan as $f): ?>
                                            <?php $urlBalasan = esc($urlUpload('uploads/balasan', $f['nama_file']), 'attr'); ?>
                                            <a class="foto-item" href="<?= $urlBalasan ?>" target="_blank" rel="noopener">
                                                <img src="<?= $urlBalasan ?>" alt="Foto balasan"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                                <div class="img-fallback" style="display:none;">Foto balasan tidak ditemukan.</div>
                                            </a>
                                        <?php endforeach ?>
                                    </div>
                                </div>
                            <?php endif ?>
                            <?php if (! empty($tanggapan['tanda_tangan'])): ?>
                                <div class="vox-dialog-item" style="margin-bottom:0;">
                                    <div class="vox-dialog-label">Tanda Tangan Petugas</div>
                                    <?php $urlTtdPetugas = esc($urlUpload('uploads/tanda_tangan/petugas', $tanggapan['tanda_tangan']), 'attr'); ?>
                                    <div style="background:#fff; display:inline-block; padding:6px 12px; border-radius:8px; margin-top:4px;">
                                        <img class="ttd-img" style="max-height:80px;" src="<?= $urlTtdPetugas ?>" alt="Tanda tangan petugas"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                        <div class="img-fallback" style="display:none; color:#b91c1c;">Tanda tangan petugas tidak ditemukan.</div>
                                    </div>
                                </div>
                            <?php endif ?>
                        </div>
                    <?php endif ?>

                    <div id="form-tanggapan" <?= ($adaTanggapan && ! $modeEditAwal) ? 'style="display:none"' : '' ?>>
                        <form id="formLapor" action="<?= esc(base_url('petugas/tanggapan/' . $laporanId), 'attr') ?>" method="post" enctype="multipart/form-data">
                            <?= csrf_field() ?>

                            <?php if (session()->getFlashdata('error')): ?>
                                <div class="alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
                            <?php endif ?>

                            <?php if (! empty($validationErrors)): ?>
                                <div class="alert-error">
                                    <ul style="margin:0; padding-left:18px;">
                                        <?php foreach ($validationErrors as $err): ?>
                                            <li><?= esc($err) ?></li>
                                        <?php endforeach ?>
                                    </ul>
                                </div>
                            <?php endif ?>

                            <div class="status-bar">
                                <div class="status-icon">&#10003;</div>
                                <div class="status-box">
                                    <span class="status-label">Status Penanganan</span>
                                    <div class="status-options">
                                        <label class="status-pill">
                                            <input type="radio" name="statusPenanganan" value="selesai" <?= $statusVal === 'selesai' ? 'checked' : '' ?> required>
                                            <span>Selesai</span>
                                        </label>
                                        <label class="status-pill">
                                            <input type="radio" name="statusPenanganan" value="dalam proses" <?= $statusVal === 'dalam proses' ? 'checked' : '' ?>>
                                            <span>Dalam Proses</span>
                                        </label>
                                        <label class="status-pill">
                                            <input type="radio" name="statusPenanganan" value="menunggu pengadaan/penggantian" <?= $statusVal === 'menunggu pengadaan/penggantian' ? 'checked' : '' ?>>
                                            <span>Menunggu Pengadaan</span>
                                        </label>
                                        <label class="status-pill">
                                            <input type="radio" name="statusPenanganan" value="diteruskan ke unit terkait" <?= $statusVal === 'diteruskan ke unit terkait' ? 'checked' : '' ?>>
                                            <span>Diteruskan</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="section-box">
                                <label for="hasilPemeriksaan" class="section-tab">&#128196; Hasil Pemeriksaan</label>
                                <textarea name="hasilPemeriksaan" id="hasilPemeriksaan" maxlength="500"
                                    placeholder="Hasil Pemeriksaan Petugas..." required><?= esc($hasilVal) ?></textarea>
                            </div>

                            <div class="section-box">
                                <label for="tindakan" class="section-tab">&#9881; Tindakan Yang Dilakukan</label>
                                <textarea name="tindakan" id="tindakan" maxlength="500"
                                    placeholder="Tindakan Yang Dilakukan Oleh Petugas" required><?= esc($tindakanVal) ?></textarea>
                            </div>

                            <div class="section-box">
                                <label for="fotoBalasan" class="section-tab">&#128247; Foto Balasan (maks 5, per foto 2 MB)</label>
                                <?php if (! empty($fotoBalasan)): ?>
                                    <div style="font-size:0.8rem; margin-top:8px; color:var(--muted);">Foto saat ini (centang untuk menghapus):</div>
                                    <div class="foto-grid">
                                        <?php foreach ($fotoBalasan as $f): ?>
                                            <label style="color:var(--text);">
                                                <img src="<?= esc($urlUpload('uploads/balasan', $f['nama_file']), 'attr') ?>" alt="Foto balasan">
                                                <input type="checkbox" name="hapusFoto[]" value="<?= (int) $f['id'] ?>"> Hapus
                                            </label>
                                        <?php endforeach ?>
                                    </div>
                                <?php endif ?>
                                <input type="file" name="foto[]" id="fotoBalasan" accept="image/jpeg,image/png" multiple style="display:block; width:100%; padding:10px; color:var(--text);">
                                <button type="button" class="btn-clear" id="btnKameraBalasan">&#128247; Ambil dengan Kamera</button>
                                <input type="file" id="kameraBawaan" accept="image/*" capture="environment" style="display:none">
                                <div id="areaKamera" style="display:none; margin-top:8px;">
                                    <video id="videoBalasan" autoplay playsinline muted style="width:100%; border-radius:8px; background:#000; border:1px solid var(--border);"></video>
                                    <button type="button" class="btn-clear" id="btnJepretBalasan">Ambil Foto</button>
                                    <button type="button" class="btn-clear" id="btnTutupKamera">Tutup Kamera</button>
                                </div>
                                <div id="previewBalasan" class="foto-grid"></div>
                            </div>

                            <div class="two-col-form">
                                <div class="section-box" style="margin-bottom:0;">
                                    <div class="section-tab">&#9998; Tanda Tangan Petugas</div>
                                    <div class="ttd-area">
                                        <?php if ($isEdit && ! empty($ttdLama)): ?>
                                            <div class="ttd-preview">
                                                <div style="font-size:0.75rem; color:var(--muted); margin-bottom:4px;">Tanda tangan saat ini:</div>
                                                <img src="<?= esc($urlUpload('uploads/tanda_tangan/petugas', $ttdLama), 'attr') ?>" alt="Tanda tangan saat ini">
                                            </div>
                                        <?php endif ?>
                                        <canvas id="ttd" width="300" height="110"></canvas>
                                        <input type="hidden" name="ttdData" id="ttdData">
                                        <div>
                                            <button type="button" class="btn-clear" onclick="hapus()">Hapus</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="date-box">
                                    <label for="tanggalPemeriksaan" class="section-tab">&#128197; Tanggal pemeriksaan</label>
                                    <input type="date" name="tanggalPemeriksaan" id="tanggalPemeriksaan" value="<?= esc($tglPeriksa, 'attr') ?>" required>
                                </div>
                            </div>

                            <br>

                            <div class="footer-bar">
                                <div class="footer-cell">
                                    <span style="font-size:1.3rem; color:var(--accent);">&#128197;</span>
                                    <div>
                                        <label for="target">Target Penyelesaian</label>
                                        <input type="date" name="target" id="target" value="<?= esc($targetVal, 'attr') ?>">
                                    </div>
                                </div>
                                <div class="footer-cell">
                                    <span style="font-size:1.3rem; color:var(--accent);">&#128100;</span>
                                    <div>
                                        <label>Petugas</label>
                                        <div class="petugas-name"><?= esc($namaPetugasTampil) ?></div>
                                    </div>
                                </div>
                            </div>

                            <div class="submit-wrap">
                                <button type="submit" class="btn-submit">
                                    <?= $isEdit ? 'Update Balasan' : 'Submit Balasan' ?>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="vox-dialog-footer">
                    <?php if ($adaTanggapan && in_array($statusLaporan, ['disetujui', 'diproses', 'tindak lanjut'], true)): ?>
                        <button type="button" id="btn-edit-vox" class="btn btn-edit-vox" onclick="bukaEdit()" <?= $modeEditAwal ? 'style="display:none"' : '' ?>>Edit</button>
                        <button type="button" id="btn-batal-vox" class="btn btn-secondary-vox" onclick="batalEdit()" <?= $modeEditAwal ? '' : 'style="display:none"' ?>>Batal</button>
                    <?php endif ?>

                    <?php if ($statusPenanganan === 'selesai' && $statusLaporan === 'diproses'): ?>
                        <form action="<?= esc(site_url('petugas/ajukan/' . $laporanId), 'attr') ?>" method="post" onsubmit="return confirm('Yakin ingin mengajukan pengesahan? Setelah diajukan, tanggapan tidak bisa diedit lagi.');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-approve">Ajukan Pengesahan</button>
                        </form>
                    <?php endif ?>

                    <button type="button" class="btn btn-secondary-vox" onclick="document.getElementById('popup-tanggapan').close()">Tutup</button>
                </div>
            </dialog>
        <?php endif ?>
    </main>
</div>

<script>
// Drawer navbar samping (muncul saat garis tiga ditekan)
(function () {
    const drawer = document.getElementById('sideDrawer');
    const backdrop = document.getElementById('navBackdrop');
    const openBtn = document.getElementById('btnOpenDrawer');
    const closeBtn = document.getElementById('btnCloseDrawer');
    if (!drawer || !backdrop || !openBtn) return;

    const setOpen = (isOpen) => {
        drawer.classList.toggle('open', isOpen);
        backdrop.classList.toggle('open', isOpen);
        document.body.classList.toggle('drawer-open', isOpen);
        drawer.setAttribute('aria-hidden', String(!isOpen));
        backdrop.setAttribute('aria-hidden', String(!isOpen));
        openBtn.setAttribute('aria-expanded', String(isOpen));
    };

    openBtn.addEventListener('click', () => setOpen(true));
    if (closeBtn) closeBtn.addEventListener('click', () => setOpen(false));
    backdrop.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && drawer.classList.contains('open')) {
            setOpen(false);
        }
    });
})();

// Jam WIB santai di topbar (tanpa ikon & tanpa milidetik)
(function () {
    const clockEl = document.getElementById('serverClock');
    if (clockEl) {
        const updateClock = () => {
            const now = new Date();
            const fmt = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            }).format(now).replaceAll('.', ':');
            clockEl.textContent = `${fmt} WIB`;
        };
        updateClock();
        setInterval(updateClock, 1000);
    }
})();

const isEditMode = <?= $isEdit ? 'true' : 'false' ?>;
const bukaDialog = <?= $modeEditAwal ? 'true' : 'false' ?>;
const canvas = document.getElementById("ttd");
const formLapor = document.getElementById("formLapor");
const ttdDataInput = document.getElementById("ttdData");
const ctx = canvas ? canvas.getContext("2d") : null;
let lagiGambar = false;
let adaTtd = false;

function sesuaikanResolusiCanvas() {
    if (!canvas || !ctx) return;
    const rect = canvas.getBoundingClientRect();
    if (rect.width > 0 && rect.height > 0) {
        canvas.width = Math.round(rect.width);
        canvas.height = Math.round(rect.height);
        ctx.lineWidth = 2;
        ctx.lineCap = "round";
        ctx.strokeStyle = "#0f172a";
        adaTtd = false;
    }
}
sesuaikanResolusiCanvas();
window.addEventListener("resize", sesuaikanResolusiCanvas);

function posisi(e) {
    const r = canvas.getBoundingClientRect();
    return {
        x: e.clientX - r.left,
        y: e.clientY - r.top
    };
}

function hapus() {
    if (!canvas || !ctx) return;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    if (ttdDataInput) ttdDataInput.value = "";
    adaTtd = false;
}

if (canvas && formLapor && ctx) {
    canvas.addEventListener("pointerdown", function(e) {
        lagiGambar = true;
        const p = posisi(e);
        ctx.beginPath();
        ctx.moveTo(p.x, p.y);
        canvas.setPointerCapture(e.pointerId);
    });

    canvas.addEventListener("pointermove", function(e) {
        if (!lagiGambar) return;
        const p = posisi(e);
        ctx.lineTo(p.x, p.y);
        ctx.stroke();
        adaTtd = true;
    });

    canvas.addEventListener("pointerup", function() {
        lagiGambar = false;
    });

    formLapor.addEventListener("submit", function(e) {
        if (!isEditMode && !adaTtd) {
            e.preventDefault();
            alert("Tanda tangan wajib diisi.");
            return;
        }
        if (ttdDataInput) {
            ttdDataInput.value = adaTtd ? canvas.toDataURL("image/png") : "";
        }
    });
}

function tampil(id, show) {
    const el = document.getElementById(id);
    if (el) el.style.display = show ? "" : "none";
}

function bukaEdit() {
    tampil("view-tanggapan", false);
    tampil("form-tanggapan", true);
    tampil("btn-edit-vox", false);
    tampil("btn-batal-vox", true);
    sesuaikanResolusiCanvas();
}

function batalEdit() {
    tampil("form-tanggapan", false);
    tampil("view-tanggapan", true);
    tampil("btn-batal-vox", false);
    tampil("btn-edit-vox", true);
}

const inputBalasan = document.getElementById("fotoBalasan");
const dialogTanggapan = document.getElementById("popup-tanggapan");
if (inputBalasan) {
    const video = document.getElementById("videoBalasan");
    const areaKamera = document.getElementById("areaKamera");
    const kameraBawaan = document.getElementById("kameraBawaan");
    let daftarFotoBaru = [];
    let stream = null;

    function tambahFoto(files) {
        daftarFotoBaru = daftarFotoBaru.concat(files);
        if (daftarFotoBaru.length > 5) {
            alert("Maksimal 5 foto.");
            daftarFotoBaru = daftarFotoBaru.slice(0, 5);
        }
        const dt = new DataTransfer();
        const preview = document.getElementById("previewBalasan");
        preview.innerHTML = "";
        daftarFotoBaru.forEach(function(file) {
            dt.items.add(file);
            const img = document.createElement("img");
            img.src = URL.createObjectURL(file);
            img.alt = file.name;
            preview.appendChild(img);
        });
        inputBalasan.files = dt.files;
    }

    function tutupKamera() {
        if (stream) stream.getTracks().forEach(function(t) { t.stop(); });
        stream = null;
        if (areaKamera) areaKamera.style.display = "none";
    }

    inputBalasan.addEventListener("change", function() {
        tambahFoto(Array.from(inputBalasan.files));
    });

    kameraBawaan.addEventListener("change", function() {
        tambahFoto(Array.from(kameraBawaan.files));
        kameraBawaan.value = "";
    });

    document.getElementById("btnKameraBalasan").addEventListener("click", async function() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            kameraBawaan.click();
            return;
        }
        if (stream) return;
        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: "environment" } }
            });
            video.srcObject = stream;
            areaKamera.style.display = "";
        } catch (e) {
            alert("Kamera tidak bisa diakses. Cek izin kamera di browser.");
        }
    });

    document.getElementById("btnJepretBalasan").addEventListener("click", function() {
        if (!video.videoWidth) return;
        const skala = Math.min(1, 1600 / Math.max(video.videoWidth, video.videoHeight));
        const kanvas = document.createElement("canvas");
        kanvas.width = Math.round(video.videoWidth * skala);
        kanvas.height = Math.round(video.videoHeight * skala);
        kanvas.getContext("2d").drawImage(video, 0, 0, kanvas.width, kanvas.height);
        kanvas.toBlob(function(blob) {
            if (blob) tambahFoto([new File([blob], "kamera-" + Date.now() + ".jpg", { type: "image/jpeg" })]);
        }, "image/jpeg", 0.85);
    });

    document.getElementById("btnTutupKamera").addEventListener("click", tutupKamera);
    if (dialogTanggapan) dialogTanggapan.addEventListener("close", tutupKamera);
}

if (bukaDialog && dialogTanggapan) {
    dialogTanggapan.showModal();
    sesuaikanResolusiCanvas();
}
</script>
</body>
</html>