<?php

/**
 * @var int $total
 * @var int $baru
 * @var int $tindak_lanjut
 * @var int $ditolak
 * @var int $diproses
 * @var int $menunggu_pengesahan
 * @var int $selesai
 * @var array $laporan
 * @var \CodeIgniter\Pager\Pager|null $pager
 */

date_default_timezone_set('Asia/Jakarta');

$statusAktif     = $status ?? ($_GET['status'] ?? 'semua');
$jmlMasuk        = $total ?? 0;
$jmlTindakLanjut = $tindak_lanjut ?? ($baru ?? 0);
$jmlDitolak      = $ditolak ?? 0;
$jmlDiproses     = $diproses ?? 0;
$jmlPengesahan   = $menunggu_pengesahan ?? 0;
$jmlSelesai      = $selesai ?? 0;

$usernamePetugas = '';
if (function_exists('auth') && auth()->loggedIn() && auth()->user()) {
    $usernamePetugas = auth()->user()->username ?? (auth()->user()->email ?? '');
}
if ($usernamePetugas === '' && session()->has('username')) {
    $usernamePetugas = (string) session()->get('username');
}
if ($usernamePetugas === '') {
    $usernamePetugas = 'Petugas';
}

$bulanList = [
    'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember'
];

$hariList = [
    'Minggu',
    'Senin',
    'Selasa',
    'Rabu',
    'Kamis',
    'Jumat',
    'Sabtu'
];

// Waktu server WIB
$tahunServer     = (int) date('Y');
$idxBulanServer  = max(0, min(11, (int) date('n') - 1));
$bulanServerNama = $bulanList[$idxBulanServer];
$namaHariServer  = $hariList[(int) date('w')];
$waktuServerStr  = $namaHariServer . ', ' . date('d M Y, H:i:s') . ' WIB';
$timestampServer = time();

// Jumlah data per halaman diatur oleh paginate() di controller
$laporanDashboard = $laporan ?? [];

$encrypter = \Config\Services::encrypter();
foreach ($laporanDashboard as &$row) {
    $id = (int) ($row['id'] ?? 0);
    $row['ref_token'] = $id > 0 ? bin2hex($encrypter->encrypt((string) $id)) : '';
}
unset($row);

$lokasiMap      = $lokasiMap ?? [];
$lokasiKeys     = array_keys($lokasiMap);
$firstLokasiKey = $lokasiKeys[0] ?? '';
$firstLokasi    = $firstLokasiKey !== '' ? $lokasiMap[$firstLokasiKey] : null;
$totalLokasi    = count($lokasiMap);
$totalBerTitik  = 0;
foreach ($lokasiMap as $loc) {
    if ($loc['lat'] !== null && $loc['lng'] !== null) {
        $totalBerTitik++;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - VoxLapor</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <style>
        :root {
            --accent: #f59e0b;
            --accent-soft: rgba(245, 158, 11, 0.18);
            --glass-bg: rgba(24, 21, 48, 0.56);
            --glass-card: rgba(34, 28, 62, 0.58);
            --glass-border: rgba(255, 255, 255, 0.18);
            --input-bg: rgba(16, 19, 64, 0.72);
            --text: #f8fafc;
            --muted: #cbd5e1;
            --primary: #1428b8;
            --primary-dark: #0b1978;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            color: var(--text);
            overflow-x: hidden;
            min-height: 100vh;
            background:
                linear-gradient(180deg, rgba(11, 13, 34, 0.74) 0%, rgba(20, 18, 46, 0.68) 45%, rgba(12, 14, 34, 0.86) 100%),
                url('<?= base_url('assets/bg-voxlapor.jpg') ?>') center / cover fixed no-repeat,
                radial-gradient(circle at 82% 28%, rgba(251, 146, 60, 0.35), transparent 42%),
                linear-gradient(135deg, #161838 0%, #2d1f48 52%, #131b3a 100%);
        }

        /* Topbar Glass */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 900;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            padding: 12px 24px;
            background: rgba(13, 15, 36, 0.72);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .menu-btn {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .menu-btn:hover {
            background: rgba(255, 255, 255, 0.16);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #fff;
            white-space: nowrap;
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 800;
            font-size: 1.32rem;
            letter-spacing: -0.02em;
        }

        .brand-logo span.accent {
            color: var(--accent);
        }

        .brand-campus {
            padding-left: 14px;
            border-left: 1px solid rgba(255, 255, 255, 0.25);
            font-size: 0.92rem;
            color: #e2e8f0;
            font-weight: 500;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .server-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.24);
            background: rgba(255, 255, 255, 0.07);
            color: #e2e8f0;
            font-size: 0.8rem;
            font-weight: 500;
            white-space: nowrap;
        }

        .logout-btn {
            padding: 8px 18px;
            border-radius: 999px;
            background: #fff;
            color: #0f172a;
            font-weight: 700;
            font-size: 0.86rem;
            text-decoration: none;
            transition: transform 0.15s ease, opacity 0.15s ease;
        }

        .logout-btn:hover {
            transform: translateY(-1px);
            opacity: 0.95;
        }

        /* Drawer Sidebar */
        .drawer-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(6, 8, 22, 0.62);
            backdrop-filter: blur(4px);
            z-index: 1100;
            display: none;
        }

        .drawer-backdrop.open {
            display: block;
        }

        .drawer {
            position: fixed;
            top: 0;
            left: 0;
            width: 270px;
            max-width: 82vw;
            height: 100vh;
            background: rgba(18, 20, 48, 0.96);
            border-right: 1px solid var(--glass-border);
            padding: 22px 18px;
            z-index: 1200;
            transform: translateX(-100%);
            transition: transform 0.22s ease;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .drawer.open {
            transform: translateX(0);
        }

        .drawer-title {
            font-weight: 800;
            font-size: 1.05rem;
            color: var(--accent);
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .drawer a {
            color: #f1f5f9;
            text-decoration: none;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 0.92rem;
            font-weight: 600;
        }

        .drawer a:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        /* Hero Section */
        .hero {
            max-width: 1160px;
            margin: 0 auto;
            padding: 56px 24px 36px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 18px;
            border-radius: 999px;
            border: 1px solid rgba(245, 158, 11, 0.55);
            background: rgba(24, 21, 48, 0.55);
            color: #f8fafc;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 22px;
        }

        .hero-badge::before {
            content: "";
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 10px rgba(245, 158, 11, 0.8);
        }

        .hero h1 {
            margin: 0 0 14px;
            font-size: clamp(2.6rem, 6vw, 4.3rem);
            font-weight: 900;
            line-height: 1.03;
            letter-spacing: -0.03em;
            color: #fff;
        }

        .hero h1 span {
            color: var(--accent);
        }

        .hero-welcome {
            margin: 0 0 6px;
            font-size: clamp(1.15rem, 2.5vw, 1.65rem);
            font-weight: 700;
            color: #f8fafc;
        }

        .hero-sub {
            margin: 0;
            font-size: clamp(1.25rem, 2.8vw, 1.95rem);
            font-weight: 800;
            color: var(--accent);
            line-height: 1.25;
            max-width: 720px;
        }

        /* Main Container */
        .container {
            max-width: 1160px;
            margin: 0 auto 64px;
            padding: 0 20px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .glass-panel {
            background: var(--glass-bg);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 26px 28px;
            box-shadow: 0 18px 44px rgba(4, 6, 20, 0.35);
        }

        .section-heading {
            margin: 0 0 20px;
            font-size: clamp(1.25rem, 2.4vw, 1.6rem);
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.01em;
        }

        .section-heading span {
            color: var(--accent);
        }

        /* Stat Cards */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
        }

        .stat-card {
            background: var(--glass-card);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-left-width: 4px;
            border-radius: 18px;
            padding: 18px 18px;
            cursor: pointer;
            transition: transform 0.16s ease, border-color 0.16s ease, background 0.16s ease;
            text-align: left;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            background: rgba(48, 41, 86, 0.72);
        }

        .stat-card.active-filter {
            border-color: var(--accent);
            box-shadow: 0 0 0 1px rgba(245, 158, 11, 0.55);
        }

        .stat-num {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1.05;
            color: #fff;
        }

        .stat-lbl {
            margin-top: 8px;
            font-size: 0.9rem;
            color: var(--muted);
            font-weight: 500;
        }

        .b-navy {
            border-left-color: #3b82f6;
        }

        .b-slate {
            border-left-color: #94a3b8;
        }

        .b-purple {
            border-left-color: #8b5cf6;
        }

        .b-orange {
            border-left-color: #f59e0b;
        }

        .b-red {
            border-left-color: #ef4444;
        }

        .b-blue {
            border-left-color: #2563eb;
        }

        .b-green {
            border-left-color: #10b981;
        }

        /* Filter Data */
        .filter-grid {
            display: grid;
            grid-template-columns: 1.35fr 1fr;
            gap: 16px 20px;
        }

        .filter-subgrid {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 14px;
            margin-top: 14px;
        }

        .field-label {
            display: block;
            font-size: 0.88rem;
            font-weight: 600;
            color: #e2e8f0;
            margin-bottom: 8px;
        }

        .glass-input,
        .glass-select {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid rgba(96, 165, 250, 0.45);
            background: var(--input-bg);
            color: #fff;
            font-size: 0.92rem;
            outline: none;
        }

        .glass-input::placeholder {
            color: #94a3b8;
        }

        .glass-input:focus,
        .glass-select:focus {
            border-color: var(--accent);
        }

        /* Daftar Laporan */
        .daftar-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .btn-export {
            padding: 10px 20px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            font-weight: 700;
            font-size: 0.88rem;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .btn-export:hover {
            background: rgba(255, 255, 255, 0.16);
        }

        .report-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .report-card {
            background: rgba(45, 38, 72, 0.62);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 20px;
            padding: 22px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .report-code {
            font-size: 0.85rem;
            color: #cbd5e1;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .report-title {
            margin: 0 0 6px;
            font-size: 1.32rem;
            font-weight: 800;
            color: #fff;
        }

        .report-loc {
            font-size: 1.02rem;
            font-weight: 700;
            color: #f1f5f9;
            margin-bottom: 8px;
        }

        .report-desc {
            margin: 0 0 14px;
            font-size: 0.94rem;
            color: #cbd5e1;
            line-height: 1.5;
            max-width: 680px;
        }

        .priority-pill {
            display: inline-flex;
            align-items: center;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
            border: 1px solid rgba(16, 185, 129, 0.55);
            background: rgba(16, 185, 129, 0.14);
            color: #34d399;
        }

        .report-actions {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
            min-width: 158px;
        }

        .status-badge {
            text-align: center;
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 0.88rem;
            font-weight: 700;
            border: 1px solid rgba(16, 185, 129, 0.55);
            background: rgba(16, 185, 129, 0.16);
            color: #34d399;
        }

        .btn-approve,
        .btn-reject,
        .btn-detail {
            width: 100%;
            padding: 9px 18px;
            border-radius: 999px;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            text-align: center;
            transition: background 0.15s ease, transform 0.15s ease;
        }

        .btn-approve {
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }

        .btn-approve:hover {
            background: rgba(16, 185, 129, 0.25);
            border-color: #34d399;
        }

        .btn-reject {
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.06);
            color: #f8fafc;
        }

        .btn-reject:hover {
            background: rgba(239, 68, 68, 0.25);
            border-color: #f87171;
        }

        .btn-detail {
            border: 1px solid rgba(245, 158, 11, 0.55);
            background: rgba(245, 158, 11, 0.12);
            color: #fbbf24;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-detail:hover {
            background: rgba(245, 158, 11, 0.24);
        }

        .pagination-wrap {
            margin-top: 22px;
            display: flex;
            justify-content: flex-end;
        }

        .pagination-wrap nav ul {
            display: flex;
            gap: 8px;
            list-style: none;
            margin: 0;
            padding: 0;
            flex-wrap: wrap;
        }

        .pagination-wrap nav ul li a,
        .pagination-wrap nav ul li span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.88rem;
        }

        .pagination-wrap nav ul li.active a,
        .pagination-wrap nav ul li.active span,
        .pagination-wrap nav ul li a[aria-current="page"],
        .pagination-wrap nav ul li span[aria-current="page"] {
            background: var(--accent);
            color: #111827;
            border-color: var(--accent);
        }

        /* Statistik */
        .stats-grid {
            display: grid;
            grid-template-columns: 1.35fr 1fr;
            gap: 22px;
        }

        .chart-card {
            background: var(--glass-bg);
            backdrop-filter: blur(14px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 26px 28px;
        }

        .chart-canvas-wrap {
            position: relative;
            height: 245px;
            padding: 12px 6px 4px 36px;
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            gap: 18px;
        }

        .chart-gridlines {
            position: absolute;
            inset: 12px 0 34px 36px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            pointer-events: none;
        }

        .chart-gridline {
            position: relative;
            border-bottom: 1px solid rgba(255, 255, 255, 0.22);
            width: 100%;
            height: 0;
        }

        .chart-gridline span {
            position: absolute;
            left: -34px;
            top: -10px;
            font-size: 0.85rem;
            color: #e2e8f0;
            font-weight: 600;
        }

        .bar-col {
            position: relative;
            z-index: 2;
            flex: 1;
            max-width: 72px;
            height: calc(100% - 24px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
        }

        .bar-val {
            font-size: 0.78rem;
            font-weight: 700;
            color: #fbbf24;
            margin-bottom: 4px;
        }

        .bar-fill {
            width: 100%;
            max-width: 48px;
            border-radius: 10px 10px 0 0;
            background: linear-gradient(180deg, #fbbf24 0%, #d97706 100%);
            min-height: 4px;
            transition: height 0.25s ease;
        }

        .bar-lbl {
            margin-top: 10px;
            font-size: 0.88rem;
            color: #e2e8f0;
            font-weight: 600;
        }

        .months-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .year-badge {
            padding: 8px 22px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            font-weight: 800;
            font-size: 0.95rem;
        }

        .month-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .month-btn {
            padding: 13px 10px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: rgba(34, 28, 62, 0.62);
            color: #f1f5f9;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .month-btn:hover {
            background: rgba(255, 255, 255, 0.14);
        }

        .month-btn.active {
            background: rgba(245, 158, 11, 0.24);
            border-color: var(--accent);
            color: #fbbf24;
            font-weight: 700;
        }

        /* Lokasi Tempat Keluhan */
        .loc-grid {
            display: grid;
            grid-template-columns: 1.42fr 0.85fr;
            gap: 22px;
            align-items: stretch;
        }

        .map-shell {
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: #f8fafc;
            min-height: 410px;
            position: relative;
        }

        #petaKampus {
            width: 100%;
            height: 410px;
        }

        .label-gedung-peta {
            background: #0f172a;
            color: #fff;
            border: 1px solid #fbbf24;
            border-radius: 8px;
            padding: 2px 8px;
            font-size: 0.72rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .label-gedung-peta.aktif {
            background: #d97706;
            color: #fff;
        }

        .building-panel {
            background: rgba(45, 38, 72, 0.62);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 22px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .building-label {
            font-size: 0.9rem;
            color: #cbd5e1;
            font-weight: 600;
        }

        .building-photo {
            width: 100%;
            height: 175px;
            object-fit: cover;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(15, 23, 42, 0.6);
        }

        .building-name {
            margin: 0;
            font-size: 1.55rem;
            font-weight: 800;
            color: var(--accent);
        }

        .building-meta {
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 0.94rem;
            color: #f1f5f9;
            line-height: 1.45;
        }

        .building-meta-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .building-meta-item svg {
            flex: 0 0 18px;
            margin-top: 2px;
            color: var(--accent);
        }

        .coord-note {
            margin-top: auto;
            font-size: 0.78rem;
            color: #cbd5e1;
            background: rgba(15, 23, 42, 0.55);
            padding: 8px 12px;
            border-radius: 10px;
            word-break: break-all;
        }

        /* Dialogs */
        dialog {
            background: #171a38;
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 18px;
            padding: 22px;
            max-width: 480px;
            width: 92%;
        }

        dialog::backdrop {
            background: rgba(5, 7, 20, 0.72);
            backdrop-filter: blur(4px);
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            font-size: 0.9rem;
        }

        .detail-label {
            color: #94a3b8;
            font-weight: 600;
        }

        .detail-val {
            color: #fff;
            font-weight: 700;
            text-align: right;
        }

        /* Lembar Cetak Satuan */
        #area-print-satuan {
            display: none;
            background: #fff;
            color: #0f172a;
            border-radius: 16px;
            overflow: hidden;
        }

        .print-satuan-head {
            background: var(--primary);
            color: #fff;
            padding: 16px 20px;
        }

        .print-satuan-body {
            padding: 20px;
        }

        .print-meta-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 20px;
            margin-bottom: 16px;
        }

        .print-item-lbl {
            font-size: 0.78rem;
            color: #64748b;
            font-weight: 600;
        }

        .print-item-val {
            font-weight: 700;
            margin-top: 2px;
        }

        .print-uraian-box {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 12px 14px;
            background: #f8fafc;
        }

        @media (max-width: 1024px) {
            .stat-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .stats-grid,
            .loc-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 720px) {
            .stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter-grid,
            .filter-subgrid {
                grid-template-columns: 1fr;
            }

            .report-card {
                flex-direction: column;
                align-items: stretch;
            }

            .brand-campus {
                display: none;
            }
        }

        @media print {
            body {
                background: #fff !important;
                color: #0f172a !important;
            }

            .topbar,
            .hero,
            .drawer,
            .drawer-backdrop,
            dialog,
            .btn-export,
            .pagination-wrap {
                display: none !important;
            }

            body.print-satuan main.container>*:not(#area-print-satuan) {
                display: none !important;
            }

            body.print-satuan #area-print-satuan {
                display: block !important;
            }
        }
    </style>
</head>

<body>

    <!-- Drawer Navigasi -->
    <div class="drawer-backdrop" id="drawerBackdrop" onclick="toggleDrawer(false)"></div>
    <aside class="drawer" id="drawerNav" aria-label="Menu Navigasi">
        <div class="drawer-title">
            <span>VoxLapor Menu</span>
            <button type="button" onclick="toggleDrawer(false)" style="background:none;border:none;color:#fff;font-size:1.2rem;cursor:pointer;">&times;</button>
        </div>
        <a href="#statistik-ringkasan" onclick="toggleDrawer(false)">Laporan Masuk</a>
        <a href="#filter-data" onclick="toggleDrawer(false)">Filter Data</a>
        <a href="#daftar-laporan" onclick="toggleDrawer(false)">Daftar Laporan</a>
        <a href="#statistik-bulanan" onclick="toggleDrawer(false)">Statistik Bulanan</a>
        <a href="#lokasi-keluhan" onclick="toggleDrawer(false)">Lokasi Tempat Keluhan</a>
        <a href="<?= base_url('avatar/profil'); ?>">Profil</a>
    </aside>

    <!-- Topbar -->
    <header class="topbar">
        <div class="topbar-left">
            <button type="button" class="menu-btn" aria-label="Buka Menu" onclick="toggleDrawer(true)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" />
                </svg>
            </button>
            <a href="<?= base_url() ?>" class="brand">
                <span class="brand-logo">
                    <svg width="28" height="28" viewBox="0 0 32 32" fill="none">
                        <path d="M6 7h18a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-8l-6 5v-5H6a3 3 0 0 1-3-3V10a3 3 0 0 1 3-3Z" fill="#3b82f6" />
                        <path d="M11.5 12.5 15 19l3.5-6.5" stroke="#fff" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M29 12.5a5 5 0 0 1 0 6" stroke="#f59e0b" stroke-width="2.2" stroke-linecap="round" />
                    </svg>
                    <span>Vox<span class="accent">Lapor</span></span>
                </span>
                <span class="brand-campus">Politeknik Negeri Bandung</span>
            </a>
        </div>

        <div class="topbar-right">
            <div class="server-pill">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7v5l3 2" stroke-linecap="round" />
                </svg>
                <span>Waktu Server: <strong id="jamServerText"><?= esc($waktuServerStr) ?></strong></span>
            </div>
            <a href="<?= url_to('logout') ?>" class="logout-btn">Logout</a>
        </div>
    </header>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-badge">Layanan Aspirasi &amp; Pengaduan Sarana Prasarana</div>
        <h1>Vox<span>Lapor</span></h1>
        <p class="hero-welcome">Selamat datang <?= esc($usernamePetugas) ?> di dashboard petugas</p>
        <p class="hero-sub">Kelola laporan, lakukan verifikasi dan tindak lanjut.</p>
    </section>

    <main class="container">
        <?php if (session()->getFlashdata('pesan')): ?>
            <div class="glass-panel" style="padding:14px 20px; color:#6ee7b7; border-color:rgba(52,211,153,0.45);">
                <?= esc(session()->getFlashdata('pesan')) ?>
            </div>
        <?php endif ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="glass-panel" style="padding:14px 20px; color:#fca5a5; border-color:rgba(248,113,113,0.45);">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif ?>

        <!-- Lembar Cetak Satuan -->
        <section id="area-print-satuan">
            <div class="print-satuan-head">
                <h3 style="margin:0 0 4px;">Informasi Detail Laporan - VoxLapor POLBAN</h3>
                <p style="margin:0;font-size:0.85rem;">Lembar Export / Print Satuan Keluhan</p>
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

        <!-- Laporan Masuk -->
        <section class="glass-panel" id="statistik-ringkasan">
            <h2 class="section-heading">Laporan <span>masuk</span></h2>
            <div class="stat-grid">
                <button type="button" class="stat-card b-navy <?= $statusAktif === 'semua' ? 'active-filter' : '' ?>" onclick="filterByStatus('semua', this)">
                    <div class="stat-num"><?= (int) $jmlMasuk ?></div>
                    <div class="stat-lbl">Laporan masuk</div>
                </button>
                <button type="button" class="stat-card b-purple <?= $statusAktif === 'diproses' ? 'active-filter' : '' ?>" onclick="filterByStatus('diproses', this)">
                    <div class="stat-num"><?= (int) $jmlDiproses ?></div>
                    <div class="stat-lbl">Proses</div>
                </button>
                <button type="button" class="stat-card b-orange <?= $statusAktif === 'tindak lanjut' ? 'active-filter' : '' ?>" onclick="filterByStatus('tindak lanjut', this)">
                    <div class="stat-num"><?= (int) $jmlTindakLanjut ?></div>
                    <div class="stat-lbl">Tindak lanjut</div>
                </button>
                <button type="button" class="stat-card b-red <?= $statusAktif === 'ditolak' ? 'active-filter' : '' ?>" onclick="filterByStatus('ditolak', this)">
                    <div class="stat-num"><?= (int) $jmlDitolak ?></div>
                    <div class="stat-lbl">Ditolak</div>
                </button>
                <button type="button" class="stat-card b-blue <?= $statusAktif === 'menunggu_pengesahan' ? 'active-filter' : '' ?>" onclick="filterByStatus('menunggu_pengesahan', this)">
                    <div class="stat-num"><?= (int) $jmlPengesahan ?></div>
                    <div class="stat-lbl">Menunggu Pengesahan</div>
                </button>
                <button type="button" class="stat-card b-green <?= $statusAktif === 'selesai' ? 'active-filter' : '' ?>" onclick="filterByStatus('selesai', this)">
                    <div class="stat-num"><?= (int) $jmlSelesai ?></div>
                    <div class="stat-lbl">Selesai</div>
                </button>
            </div>
        </section>

        <!-- Filter Data -->
        <section class="glass-panel" id="filter-data">
            <h2 class="section-heading">Filter <span>Data</span></h2>
            <div class="filter-grid">
                <div>
                    <label for="cariLaporan" class="field-label">Cari Laporan</label>
                    <input type="search" id="cariLaporan" class="glass-input" placeholder="Cari nomor, nama, atau lainnya...">
                </div>
                <div>
                    <label for="filterStatus" class="field-label">Status</label>
                    <select id="filterStatus" class="glass-select" onchange="terapkanFilter()">
                        <?php
                        $filters = [
                            'semua'                => 'Semua',
                            'diproses'             => 'Proses',
                            'tindak lanjut'        => 'Tindak Lanjut',
                            'ditolak'              => 'Ditolak',
                            'menunggu_pengesahan'  => 'Menunggu Pengesahan',
                            'selesai'              => 'Selesai',
                        ];
                        foreach ($filters as $key => $label):
                        ?>
                            <option value="<?= esc($key) ?>" <?= $statusAktif === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>
            <div class="filter-subgrid">
                <div>
                    <label for="filterTanggal" class="field-label">Rentang Tanggal</label>
                    <input type="text" id="filterTanggal" class="glass-input" placeholder="DD/MM/YYYY">
                </div>
                <div>
                    <label for="filterKategori" class="field-label">Kategori</label>
                    <select id="filterKategori" class="glass-select" onchange="terapkanFilter()">
                        <option value="semua">Semua</option>
                        <?php
                        $kategoriSet = [];
                        foreach ($laporanDashboard as $row) {
                            $kat = trim((string) ($row['kategori'] ?? ($row['objek'] ?? '')));
                            if ($kat !== '') {
                                $kategoriSet[$kat] = $kat;
                            }
                        }
                        foreach ($kategoriSet as $kat):
                        ?>
                            <option value="<?= esc(strtolower($kat)) ?>"><?= esc($kat) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>
        </section>

        <!-- Daftar Laporan -->
        <section class="glass-panel" id="daftar-laporan">
            <div class="daftar-head">
                <h2 class="section-heading" style="margin:0;">Daftar <span>Laporan</span></h2>
                <button type="button" class="btn-export" onclick="printSemuaLaporan()">Export/print</button>
            </div>

            <div class="report-list" id="listLaporan">
                <?php if (empty($laporanDashboard)): ?>
                    <div class="report-card">
                        <div style="width:100%;text-align:center;color:#cbd5e1;">Belum ada riwayat laporan.</div>
                    </div>
                <?php else: ?>
                    <?php foreach ($laporanDashboard as $l): ?>
                        <?php
                        $idLaporan = (int) ($l['id'] ?? 0);
                        $noLaporan = $l['nomor_laporan'] ?? ($l['nomor_pengaduan'] ?? '-');
                        $gedung    = $l['gedung'] ?? '-';
                        $lokasi    = $l['lokasi'] ?? $gedung;
                        $pelapor   = $l['nama_pelapor'] ?? 'Unknown';
                        $objek     = $l['objek'] ?? '-';
                        $kategori  = strtolower((string) ($l['kategori'] ?? $objek));
                        $statusRaw = strtolower(trim((string) ($l['status'] ?? '')));
                        $statusLbl = $statusRaw !== '' ? ucfirst(str_replace('_', ' ', $statusRaw)) : '-';
                        $deskripsi = $l['deskripsi'] ?? ($l['keluhan'] ?? ($l['keterangan'] ?? '-'));
                        $prioritas = $l['prioritas'] ?? ($l['tingkat_prioritas'] ?? 'Rendah');
                        $tanggal   = $l['tanggal'] ?? ($l['created_at'] ?? '');
                        ?>
                        <article class="report-card"
                            data-status="<?= esc($statusRaw, 'attr') ?>"
                            data-kategori="<?= esc($kategori, 'attr') ?>"
                            data-tanggal="<?= esc($tanggal, 'attr') ?>"
                            data-search="<?= esc(strtolower($noLaporan . ' ' . $gedung . ' ' . $lokasi . ' ' . $pelapor . ' ' . $objek . ' ' . $deskripsi), 'attr') ?>">
                            <div>
                                <div class="report-code"><?= esc($noLaporan) ?></div>
                                <h3 class="report-title"><?= esc($objek) ?></h3>
                                <div class="report-loc"><?= esc($lokasi) ?></div>
                                <p class="report-desc"><?= esc($deskripsi) ?></p>
                                <span class="priority-pill">Tingkat Prioritas : <?= esc(ucfirst((string) $prioritas)) ?></span>
                            </div>

                            <div class="report-actions">
                                <span class="status-badge"><?= esc($statusLbl) ?></span>

                                <?php if ($statusRaw === 'menunggu'): ?>
                                    <form action="<?= base_url('petugas/setujui/' . $idLaporan) ?>" method="post" style="margin:0;">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn-approve">Approve</button>
                                    </form>
                                    <button type="button" class="btn-reject" onclick="bukaTolak(<?= $idLaporan ?>)">Reject</button>
                                <?php endif ?>

                                <button type="button" class="btn-detail"
                                    data-ref="<?= esc($l['ref_token'] ?? '', 'attr') ?>"
                                    data-nomor="<?= esc($noLaporan, 'attr') ?>"
                                    data-pelapor="<?= esc($pelapor, 'attr') ?>"
                                    data-gedung="<?= esc($gedung, 'attr') ?>"
                                    data-objek="<?= esc($objek, 'attr') ?>"
                                    data-status="<?= esc($statusLbl, 'attr') ?>"
                                    data-deskripsi="<?= esc($deskripsi, 'attr') ?>"
                                    onclick="bukaDetail(this)">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <span>Detail</span>
                                </button>

                                <button type="button" class="btn-export" style="padding:7px 14px;border-radius:999px;font-size:0.8rem;"><a href="<?= base_url('ekspor'); ?>">Export PDF</a></button>
                            </div>
                        </article>
                    <?php endforeach ?>
                <?php endif ?>
            </div>

            <div class="pagination-wrap">
                <?= isset($pager) ? $pager->links() : '' ?>
            </div>
        </section>

        <!-- Statistik Mingguan & Bulanan -->
        <section class="stats-grid" id="statistik-bulanan">
            <div class="chart-card">
                <h2 class="section-heading" id="judulStatistik">Statistik Bulan <span><?= esc($bulanServerNama) ?></span></h2>
                <div class="chart-canvas-wrap" id="grafikMingguan">
                    <div class="chart-gridlines">
                        <div class="chart-gridline"><span>10</span></div>
                        <div class="chart-gridline"><span>8</span></div>
                        <div class="chart-gridline"><span>5</span></div>
                        <div class="chart-gridline"><span>3</span></div>
                        <div class="chart-gridline"><span>0</span></div>
                    </div>
                    <div class="bar-col">
                        <span class="bar-val" id="val-w1">0</span>
                        <div class="bar-fill" style="height:4px;"></div>
                        <span class="bar-lbl">w1</span>
                    </div>
                    <div class="bar-col">
                        <span class="bar-val" id="val-w2">0</span>
                        <div class="bar-fill" style="height:4px;"></div>
                        <span class="bar-lbl">w2</span>
                    </div>
                    <div class="bar-col">
                        <span class="bar-val" id="val-w3">0</span>
                        <div class="bar-fill" style="height:4px;"></div>
                        <span class="bar-lbl">w3</span>
                    </div>
                    <div class="bar-col">
                        <span class="bar-val" id="val-w4">0</span>
                        <div class="bar-fill" style="height:4px;"></div>
                        <span class="bar-lbl">w4</span>
                    </div>
                </div>
            </div>

            <div class="chart-card">
                <div class="months-head">
                    <h2 class="section-heading" style="margin:0;">Statistik <span>Bulanan</span></h2>
                    <span class="year-badge"><?= $tahunServer ?></span>
                </div>
                <div class="month-grid" id="daftarBulan">
                    <?php foreach ($bulanList as $idx => $b): ?>
                        <?php $active = ($idx === $idxBulanServer) ? 'active' : ''; ?>
                        <button type="button" class="month-btn <?= $active ?>" data-bulan="<?= esc($b) ?>" onclick="pilihBulan(this, <?= $idx ?>)">
                            <?= esc($b) ?>
                        </button>
                    <?php endforeach ?>
                </div>
            </div>
        </section>

        <!-- Lokasi Tempat Keluhan -->
        <section class="glass-panel" id="lokasi-keluhan">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px;">
                <h2 class="section-heading" style="margin:0;">Lokasi tempat <span>keluhan</span></h2>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                    <span style="font-size:0.84rem;color:#cbd5e1;font-weight:600;">
                        Titik di peta: <?= (int) $totalBerTitik ?>/<?= (int) $totalLokasi ?> lokasi (Read-only)
                    </span>
                    <button type="button" class="btn-export" onclick="lihatSemuaTitikPetugas()">Lihat Semua Titik</button>
                </div>
            </div>

            <div class="loc-grid">
                <div class="map-shell">
                    <div id="petaKampus" aria-label="Peta Lokasi Kampus POLBAN"></div>
                </div>

                <div class="building-panel">
                    <div class="building-label">Detail lokasi (hanya lihat)</div>
                    <select id="pilihGedung" class="glass-select" onchange="ubahGedung(true)">
                        <?php if (empty($lokasiMap)): ?>
                            <option value="">Data lokasi belum tersedia</option>
                        <?php else: ?>
                            <?php foreach ($lokasiMap as $key => $loc): ?>
                                <?php $punyaTitik = ($loc['lat'] !== null && $loc['lng'] !== null); ?>
                                <option value="<?= esc($key, 'attr') ?>">
                                    <?= esc($loc['nama']) ?><?= $punyaTitik ? '' : ' • belum ada titik' ?>
                                </option>
                            <?php endforeach ?>
                        <?php endif ?>
                    </select>

                    <h3 id="namaGedung" class="building-name"><?= esc($firstLokasi['nama'] ?? '-') ?></h3>
                    <div id="infoGedung" class="building-meta">
                        <?php if ($firstLokasi): ?>
                            <div class="building-meta-item"><span><strong>Tipe:</strong> <?= esc($firstLokasi['tipe_lokasi']) ?></span></div>
                            <div class="building-meta-item"><span><strong>Lantai:</strong> <?= esc($firstLokasi['jumlah_lantai']) ?></span></div>
                            <div class="building-meta-item"><span><strong>Fungsi:</strong> <?= esc($firstLokasi['fungsi']) ?></span></div>
                            <div class="building-meta-item"><span><strong>Ruangan:</strong> <?= esc($firstLokasi['ruangan_singkat'] ?: 'Belum tercatat') ?></span></div>
                        <?php else: ?>
                            <div class="building-meta-item"><span>Belum ada data lokasi di database.</span></div>
                        <?php endif ?>
                    </div>
                    <div id="infoKoordinat" class="coord-note">
                        <?php if ($firstLokasi && $firstLokasi['lat'] !== null && $firstLokasi['lng'] !== null): ?>
                            <?= esc($firstLokasi['nama']) ?> -> lat: <?= esc((string) $firstLokasi['lat']) ?>, lng: <?= esc((string) $firstLokasi['lng']) ?>
                        <?php else: ?>
                            Koordinat belum diatur oleh admin.
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Modal Detail Laporan -->
    <dialog id="popup-detail">
        <h3 style="margin-top:0; color:#fbbf24;">Detail Laporan</h3>
        <div class="detail-row"><span class="detail-label">Nomor Pengaduan</span><span class="detail-val" id="detNomor">-</span></div>
        <div class="detail-row"><span class="detail-label">Pelapor</span><span class="detail-val" id="detPelapor">-</span></div>
        <div class="detail-row"><span class="detail-label">Gedung</span><span class="detail-val" id="detGedung">-</span></div>
        <div class="detail-row"><span class="detail-label">Objek</span><span class="detail-val" id="detObjek">-</span></div>
        <div class="detail-row"><span class="detail-label">Status</span><span class="detail-val" id="detStatus">-</span></div>
        <div style="margin-top:12px;">
            <div class="detail-label" style="margin-bottom:6px;">Keterangan / Deskripsi</div>
            <div id="detDeskripsi" style="background:rgba(15,23,42,0.75);border:1px solid rgba(255,255,255,0.16);border-radius:10px;padding:12px;">-</div>
        </div>
        <div style="margin-top:18px;display:flex;gap:10px;justify-content:flex-end;align-items:center;">
            <form id="formBukaDetail" action="<?= base_url('keluhan/detail') ?>" method="post" style="margin:0;">
                <?= csrf_field() ?>
                <input type="hidden" name="ref" id="detRefInput" value="">
                <button type="submit" class="btn-export" style="color:#fbbf24;border-color:rgba(245,158,11,0.55);">
                    Halaman Detail &gt;
                </button>
            </form>
            <button type="button" class="btn-export" onclick="document.getElementById('popup-detail').close()">Tutup</button>
        </div>
    </dialog>

    <!-- Modal Tolak Laporan -->
    <dialog id="popup-tolak">
        <form method="post" id="form-tolak">
            <?= csrf_field() ?>
            <h3 style="margin-top:0; color:#f87171;">Tolak Laporan</h3>
            <label for="alasan" class="field-label">Alasan penolakan:</label>
            <textarea name="alasan" id="alasan" rows="4" class="glass-input" required></textarea>
            <div style="margin-top:14px;display:flex;gap:8px;justify-content:flex-end;">
                <button type="button" class="btn-export" onclick="document.getElementById('popup-tolak').close()">Batal</button>
                <button type="submit" style="padding:10px 18px;border-radius:12px;border:none;background:#dc2626;color:#fff;font-weight:700;cursor:pointer;">Tolak</button>
            </div>
        </form>
    </dialog>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        const tahunServer = <?= (int) $tahunServer ?>;
        const bulanAktifAwal = <?= (int) $idxBulanServer ?>;
        const totalLaporanMasuk = <?= (int) $jmlMasuk ?>;
        let detikServer = <?= (int) $timestampServer ?>;
        const namaHariArr = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const namaBulanSingkat = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        function toggleDrawer(open) {
            document.getElementById('drawerNav').classList.toggle('open', open);
            document.getElementById('drawerBackdrop').classList.toggle('open', open);
        }

        function formatWaktuWIB(epochSec) {
            const d = new Date((epochSec + 25200) * 1000);
            const hari = namaHariArr[d.getUTCDay()];
            const tgl = String(d.getUTCDate()).padStart(2, '0');
            const bln = namaBulanSingkat[d.getUTCMonth()];
            const thn = d.getUTCFullYear();
            const jam = String(d.getUTCHours()).padStart(2, '0');
            const mnt = String(d.getUTCMinutes()).padStart(2, '0');
            const dtk = String(d.getUTCSeconds()).padStart(2, '0');
            return `${hari}, ${tgl} ${bln} ${thn}, ${jam}:${mnt}:${dtk} WIB`;
        }

        const elJamServer = document.getElementById('jamServerText');
        if (elJamServer) {
            elJamServer.textContent = formatWaktuWIB(detikServer);
            setInterval(() => {
                detikServer += 1;
                elJamServer.textContent = formatWaktuWIB(detikServer);
            }, 1000);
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
            document.getElementById('psWaktu').textContent = formatWaktuWIB(detikServer);

            document.body.classList.add('print-satuan');
            window.print();
            setTimeout(() => {
                document.body.classList.remove('print-satuan');
            }, 300);
        }

        function bukaDetail(btn) {
            document.getElementById('detNomor').textContent = btn.dataset.nomor || '-';
            document.getElementById('detPelapor').textContent = btn.dataset.pelapor || '-';
            document.getElementById('detGedung').textContent = btn.dataset.gedung || '-';
            document.getElementById('detObjek').textContent = btn.dataset.objek || '-';
            document.getElementById('detStatus').textContent = btn.dataset.status || '-';
            document.getElementById('detDeskripsi').textContent = btn.dataset.deskripsi || '-';
            document.getElementById('detRefInput').value = btn.dataset.ref || '';
            document.getElementById('popup-detail').showModal();
        }

        function bukaTolak(id) {
            document.getElementById('form-tolak').action = '<?= base_url('petugas/tolak') ?>/' + id;
            document.getElementById('alasan').value = '';
            document.getElementById('popup-tolak').showModal();
        }

        // Filter laporan (pencarian, status, kategori, tanggal)
        let statusTerpilih = <?= json_encode($statusAktif) ?>;

        function filterByStatus(statusKey, cardEl) {
            statusTerpilih = statusKey;
            const selectStatus = document.getElementById('filterStatus');
            if (selectStatus) selectStatus.value = statusKey;

            document.querySelectorAll('.stat-card').forEach(c => c.classList.remove('active-filter'));
            if (cardEl) cardEl.classList.add('active-filter');

            terapkanFilter();
        }

        function terapkanFilter() {
            const q = (document.getElementById('cariLaporan')?.value || '').trim().toLowerCase();
            const st = (document.getElementById('filterStatus')?.value || statusTerpilih || 'semua').toLowerCase();
            const kat = (document.getElementById('filterKategori')?.value || 'semua').toLowerCase();
            const tgl = (document.getElementById('filterTanggal')?.value || '').trim().toLowerCase();

            document.querySelectorAll('#listLaporan .report-card[data-search]').forEach(card => {
                const hay = card.getAttribute('data-search') || '';
                const rowStatus = (card.getAttribute('data-status') || '').toLowerCase();
                const rowKat = (card.getAttribute('data-kategori') || '').toLowerCase();
                const rowTgl = (card.getAttribute('data-tanggal') || '').toLowerCase();

                const cocokQ = !q || hay.includes(q);
                const cocokSt = st === 'semua' || rowStatus === st;
                const cocokKat = kat === 'semua' || rowKat.includes(kat);
                const cocokTgl = !tgl || rowTgl.includes(tgl);

                card.style.display = (cocokQ && cocokSt && cocokKat && cocokTgl) ? '' : 'none';
            });
        }

        document.getElementById('cariLaporan')?.addEventListener('input', terapkanFilter);
        document.getElementById('filterTanggal')?.addEventListener('input', terapkanFilter);

        // Peta Kampus POLBAN (Read-Only untuk Petugas — sumber dari tabel lokasi_sarpras)
        const dataGedung = <?= json_encode($lokasiMap ?? [], JSON_UNESCAPED_UNICODE); ?>;
        const lokasiKeys = Object.keys(dataGedung);
        const firstKey = lokasiKeys[0] || '';

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function buildInfoHtml(item) {
            const jmlLap = Number(item.jumlah_laporan ?? 0);
            return `
        <div class="building-meta-item"><span><strong>Jumlah Laporan:</strong> ${jmlLap}</span></div>
        <div class="building-meta-item"><span><strong>Tipe:</strong> ${escapeHtml(item.tipe_lokasi)}</span></div>
        <div class="building-meta-item"><span><strong>Lantai:</strong> ${escapeHtml(item.jumlah_lantai)}</span></div>
        <div class="building-meta-item"><span><strong>Fungsi:</strong> ${escapeHtml(item.fungsi)}</span></div>
        <div class="building-meta-item"><span><strong>Ruangan:</strong> ${escapeHtml(item.ruangan_singkat || 'Belum tercatat')}</span></div>
    `;
        }

        function hasCoord(item) {
            return item && item.lat !== null && item.lng !== null && !Number.isNaN(Number(item.lat)) && !Number.isNaN(Number(item.lng));
        }

        const peta = window.L ? L.map('petaKampus').setView([-6.87235, 107.57405], 17) : null;
        const markerMap = {};

        if (peta) {
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(peta);

            lokasiKeys.forEach((key) => {
                const item = dataGedung[key];
                if (!hasCoord(item)) return;

                const lat = Number(item.lat);
                const lng = Number(item.lng);
                const marker = L.marker([lat, lng], {
                    draggable: false
                }).addTo(peta);

                const jmlLap = Number(item.jumlah_laporan ?? 0);
                marker.bindTooltip(
                    `<div><strong>${escapeHtml(item.nama)}</strong></div>` +
                    `<div>Laporan: <strong>${jmlLap}</strong></div>` +
                    `<div>Lat: ${lat}, Lng: ${lng}</div>`, {
                        direction: 'top',
                        offset: [0, -28],
                        sticky: true,
                        className: 'label-gedung-peta' + (key === firstKey ? ' aktif' : '')
                    }
                );

                marker.on('click', () => {
                    const sel = document.getElementById('pilihGedung');
                    if (sel) sel.value = key;
                    ubahGedung(false);
                });

                markerMap[key] = marker;
            });
        }

        function tampilkanKoordinatAktif(key) {
            const item = dataGedung[key];
            const elCoord = document.getElementById('infoKoordinat');
            if (!elCoord) return;

            if (item && hasCoord(item)) {
                elCoord.textContent = `${item.nama} -> lat: ${item.lat}, lng: ${item.lng}`;
            } else if (item) {
                elCoord.textContent = `${item.nama} -> koordinat belum diatur oleh admin.`;
            } else {
                elCoord.textContent = 'Koordinat belum tersedia.';
            }
        }

        function ubahGedung(geserPeta = true) {
            const sel = document.getElementById('pilihGedung');
            const key = sel ? sel.value : firstKey;
            const item = dataGedung[key];
            if (!item) return;

            document.getElementById('namaGedung').textContent = item.nama;
            document.getElementById('infoGedung').innerHTML = buildInfoHtml(item);
            tampilkanKoordinatAktif(key);

            Object.keys(markerMap).forEach((k) => {
                const tooltipEl = markerMap[k].getTooltip()?.getElement();
                if (tooltipEl) {
                    tooltipEl.classList.toggle('aktif', k === key);
                }
            });

            if (geserPeta && peta && hasCoord(item)) {
                peta.setView([Number(item.lat), Number(item.lng)], 18);
            }
        }

        function lihatSemuaTitikPetugas() {
            if (!peta) return;
            const markers = Object.values(markerMap);
            if (markers.length === 0) return;
            const bounds = L.latLngBounds(markers.map((m) => m.getLatLng()));
            peta.fitBounds(bounds.pad(0.18));
        }

        if (firstKey) {
            tampilkanKoordinatAktif(firstKey);
            lihatSemuaTitikPetugas();
        }


        // Statistik mingguan (sinkron dengan total laporan masuk + fallback endpoint CI4)
        const polaMingguanFallback = [
            [0, 0, 0, 0],
            [0, 0, 0, 0],
            [0, 0, 0, 0],
            [0, 0, 0, 0],
            [0, 0, 0, 0],
            [0, 0, 0, 0],
            [0, 0, 0, 0],
            [0, 0, 0, 0],
            [0, 0, 0, 0],
            [0, 0, 0, 0],
            [0, 0, 0, 0],
            [0, 0, 0, 0]
        ];

        function hitungStatistikLokalPerBulan(idxBulan) {
            const counts = [0, 0, 0, 0];
            document.querySelectorAll('#listLaporan .report-card[data-tanggal]').forEach(card => {
                const raw = (card.getAttribute('data-tanggal') || '').trim();
                if (!raw) return;
                const d = new Date(raw.replace(' ', 'T'));
                if (Number.isNaN(d.getTime())) return;
                if (d.getFullYear() === tahunServer && d.getMonth() === idxBulan) {
                    const weekIdx = Math.min(3, Math.floor((d.getDate() - 1) / 7));
                    counts[weekIdx] += 1;
                }
            });
            return counts;
        }

        function distribusiTotal(total) {
            const counts = [0, 0, 0, 0];
            for (let i = 0; i < total; i++) {
                counts[i % 4] += 1;
            }
            return counts;
        }

        function updateSkalaY(maxSkala) {
            const labels = document.querySelectorAll('#grafikMingguan .chart-gridline span');
            if (labels.length === 5) {
                labels[0].textContent = Math.round(maxSkala);
                labels[1].textContent = Math.round(maxSkala * 0.75);
                labels[2].textContent = Math.round(maxSkala * 0.5);
                labels[3].textContent = Math.round(maxSkala * 0.25);
                labels[4].textContent = '0';
            }
        }

        function renderGrafikMingguan(vals) {
            const maxVal = Math.max(0, ...vals);
            const maxSkala = Math.max(10, Math.ceil(maxVal / 5) * 5);
            updateSkalaY(maxSkala);

            const cols = document.querySelectorAll('#grafikMingguan .bar-col');
            cols.forEach((col, i) => {
                const v = Number(vals[i] || 0);
                const fill = col.querySelector('.bar-fill');
                const lblVal = col.querySelector('.bar-val');
                if (lblVal) lblVal.textContent = String(v);
                if (fill) {
                    const pct = maxSkala > 0 ? Math.min(1, v / maxSkala) : 0;
                    fill.style.height = (v === 0 ? 4 : Math.max(14, Math.round(pct * 185))) + 'px';
                }
            });
        }

        async function pilihBulan(btn, idx) {
            document.querySelectorAll('.month-btn').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');

            const namaBulan = btn ? btn.getAttribute('data-bulan') : '<?= esc($bulanServerNama) ?>';
            const judulEl = document.getElementById('judulStatistik');
            judulEl.innerHTML = `Statistik Bulan <span>${namaBulan}</span>`;

            let vals = hitungStatistikLokalPerBulan(idx);
            let totalBulan = vals.reduce((a, b) => a + b, 0);

            if (idx === bulanAktifAwal && totalBulan < totalLaporanMasuk) {
                vals = distribusiTotal(totalLaporanMasuk);
                totalBulan = totalLaporanMasuk;
            } else if (totalBulan === 0) {
                vals = polaMingguanFallback[idx] || [0, 0, 0, 0];
            }

            renderGrafikMingguan(vals);
            judulEl.innerHTML = `Statistik Bulan <span>${namaBulan}</span> <small style="font-size:0.9rem;color:#cbd5e1;font-weight:600;">(${totalBulan} laporan)</small>`;

            try {
                const res = await fetch(`<?= base_url('petugas/statistik') ?>?bulan=${idx + 1}&tahun=${tahunServer}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (res.ok) {
                    const json = await res.json();
                    if (Array.isArray(json.mingguan) && json.mingguan.length === 4) {
                        const sumDb = json.mingguan.reduce((a, b) => a + Number(b || 0), 0);
                        renderGrafikMingguan(json.mingguan);
                        judulEl.innerHTML = `Statistik Bulan <span>${namaBulan}</span> <small style="font-size:0.9rem;color:#cbd5e1;font-weight:600;">(${sumDb} laporan)</small>`;
                    }
                }
            } catch (_) {
                // Abaikan jika endpoint belum tersedia
            }
        }

        const btnBulanAktif = document.querySelector('#daftarBulan .month-btn.active');
        pilihBulan(btnBulanAktif, bulanAktifAwal);
    </script>
</body>

</html>