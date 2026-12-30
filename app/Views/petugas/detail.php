<?php

/**
 * @var array       $laporan
 * @var array|null  $tanggapan
 * @var string      $status_penanganan
 * @var bool        $isEdit
 * @var string      $namaPetugas
 * @var string      $nama_petugas
 */

$tanggapan        = is_array($tanggapan ?? null) ? $tanggapan : [];
$adaTanggapan     = $tanggapan !== [];
$statusLaporan    = (string) ($laporan['status'] ?? '');
$statusPenanganan = (string) ($status_penanganan ?? ($tanggapan['status_penanganan'] ?? ''));
$bisaTindakLanjut = ! in_array($statusLaporan, ['menunggu', 'ditolak'], true);

$statusRevisiDb   = $tanggapan['status_revisi'] ?? null; // null | 'menunggu' | 'diproses' | 'selesai'
$adaRevisi        = in_array($statusRevisiDb, ['menunggu', 'diproses', 'selesai'], true);
$revisiMenunggu   = $statusRevisiDb === 'menunggu';
$revisiDiproses   = $statusRevisiDb === 'diproses';
$revisiSelesai    = $statusRevisiDb === 'selesai';

$bisaRevisi         = $statusLaporan === 'tindak lanjut' && $adaRevisi;
$bisaTeruskanRevisi = $revisiSelesai && ($statusLaporan === 'tindak lanjut' || $statusLaporan === 'diproses');
$sudahDirevisi      = $revisiSelesai && $statusLaporan === 'menunggu pengesahan';
$isEditRev          = $revisiDiproses || $revisiSelesai;

$modeEditAwal     = (bool) ($isEdit ?? false);
$isEdit           = $modeEditAwal || $adaTanggapan;
$namaPetugasTampil = $namaPetugas ?? ($nama_petugas ?? 'Petugas');

$statusVal        = old('statusPenanganan', $tanggapan['status_penanganan'] ?? '');
$statusRev        = old('statusRevisi', $revisiMenunggu ? 'diproses' : ($statusRevisiDb ?? 'diproses'));
$jawabanRev       = old('jawabanRevisi', $tanggapan['jawaban_revisi'] ?? '');
$tglJawabRev      = old('tglJawabRev', $tanggapan['tanggal_jawaban_revisi'] ?? '');
$hasilVal         = old('hasilPemeriksaan', $tanggapan['hasil_pemeriksaan'] ?? '');
$tindakanVal      = old('tindakan', $tanggapan['tindakan_dilakukan'] ?? '');
$tglPeriksa       = old('tanggalPemeriksaan', $tanggapan['tanggal_pemeriksaan'] ?? '');
$targetVal        = old('target', $tanggapan['target_penyelesaian'] ?? '');
$ttdLama          = $tanggapan['tanda_tangan'] ?? '';
$validationErrors = session('errors') ?? [];
$laporanId        = (int) ($laporan['id'] ?? ($tanggapan['laporan_id'] ?? 0));

$modeEditAwal = $modeEditAwal || ! empty($validationErrors) || (bool) session()->getFlashdata('error');
if (! in_array($statusLaporan, ['diproses', 'tindak lanjut'], true)) {
    $modeEditAwal = false;
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Detail Keluhan - VoxLapor</title>
    <style>
        :root {
            --primary: #1428b8;
            --primary-dark: #0b1978;
            --bg-soft: #eef2ff;
            --border: #d0d7e6;
            --text: #1e293b;
            --muted: #64748b;
            --danger: #b91c1c;
            --success: #2e7d5b;
        }

        * {
            box-sizing: border-box;
            font-family: system-ui, -apple-system, sans-serif;
        }

        body {
            margin: 0;
            background: #f8fafc;
            color: var(--text);
        }

        .container {
            max-width: 900px;
            margin: 24px auto;
            padding: 0 16px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
            padding: 12px 24px;
            border-bottom: 1px solid var(--border);
        }

        .topbar nav a {
            margin-left: 20px;
            text-decoration: none;
            color: var(--primary);
            font-weight: 600;
        }

        .hero {
            background: linear-gradient(rgba(15, 23, 82, 0.78), rgba(15, 23, 82, 0.78)), #1e3a8a;
            color: #fff;
            text-align: center;
            padding: 36px 16px;
            margin-bottom: 24px;
        }

        .hero h1 {
            margin: 0 0 8px;
            font-size: 2rem;
        }

        .hero .tagline {
            color: #fbbf24;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .card-header {
            background: var(--primary);
            color: #fff;
            padding: 12px 18px;
        }

        .card-header h3 {
            margin: 0;
            font-size: 1rem;
        }

        .card-header p {
            margin: 2px 0 0;
            font-size: 0.8rem;
            opacity: 0.9;
        }

        .card-body {
            padding: 18px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            text-align: center;
        }

        .summary-val {
            font-weight: 700;
            color: var(--primary);
            font-size: 1.05rem;
        }

        .summary-lbl {
            font-size: 0.8rem;
            color: var(--muted);
            margin-top: 4px;
        }

        .pelapor-flex {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .avatar {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            background: var(--primary-dark);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            flex-shrink: 0;
        }

        .badge {
            display: inline-block;
            background: var(--primary);
            color: #fff;
            padding: 4px 14px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 8px;
        }

        .two-col {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 20px;
            align-items: start;
        }

        .field-box {
            background: var(--bg-soft);
            border-radius: 6px;
            padding: 8px 12px;
            margin-top: 4px;
            margin-bottom: 12px;
            font-size: 0.92rem;
        }

        .field-label {
            font-weight: 700;
            color: var(--primary-dark);
            font-size: 0.85rem;
        }

        .priority-pill {
            display: inline-block;
            border: 1px solid var(--border);
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.82rem;
            font-weight: 600;
            margin: 8px 0;
        }

        .doc-img {
            max-width: 100%;
            max-height: 260px;
            border-radius: 8px;
            object-fit: contain;
        }

        .ttd-img {
            max-height: 120px;
            object-fit: contain;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            margin-top: 10px;
        }

        .btn {
            border: none;
            border-radius: 6px;
            padding: 10px 18px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-block;
        }

        .btn-reject {
            background: var(--danger);
            color: #fff;
        }

        .btn-approve {
            background: var(--success);
            color: #fff;
        }

        .btn-followup {
            background: var(--primary);
            color: #fff;
            margin-left: auto;
        }

        .btn-secondary-vox {
            background: #fff;
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-edit-vox {
            background: var(--primary-dark);
            color: #fff;
            padding: 7px 14px;
            font-size: 0.85rem;
        }

        dialog.vox-dialog {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0;
            max-width: 540px;
            width: 92%;
            background: #fff;
            color: var(--text);
            box-shadow: 0 18px 40px rgba(11, 25, 120, 0.22);
            overflow: hidden;
        }

        dialog.vox-dialog::backdrop {
            background: rgba(11, 25, 120, 0.5);
        }

        .vox-dialog-header {
            background: var(--primary);
            color: #fff;
            padding: 12px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .vox-dialog-header.danger {
            background: var(--danger);
        }

        .vox-dialog-header h3 {
            margin: 0;
            font-size: 1rem;
        }

        .vox-dialog-close {
            background: none;
            border: none;
            color: #fff;
            font-size: 1.25rem;
            line-height: 1;
            cursor: pointer;
            padding: 0 4px;
        }

        .vox-dialog-body {
            padding: 18px;
            font-size: 0.92rem;
            max-height: 70vh;
            overflow-y: auto;
        }

        .vox-dialog-item {
            background: var(--bg-soft);
            border-radius: 6px;
            padding: 8px 12px;
            margin-bottom: 12px;
        }

        .vox-dialog-label {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 4px;
        }

        .vox-dialog-footer {
            padding: 12px 18px;
            border-top: 1px solid var(--border);
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 10px;

        }

        :root {
            --primary: #1428b8;
            --primary-dark: #0b1978;
            --bg-soft: #eef2ff;
            --bg-tab: #dbe4ff;
            --border: #c7d2fe;
            --text: #1e293b;
            --muted: #64748b;
            --success-bg: #dcfce7;
            --success-text: #15803d;
            --danger-bg: #fef2f2;
            --danger-text: #b91c1c;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            font-family: system-ui, -apple-system, sans-serif;
        }

        body {
            margin: 0;
            background: #f1f5f9;
            color: var(--text);
        }

        .modal-card {
            max-width: 760px;
            margin: 0 auto;
            background: #fff;
            border: 2px solid var(--primary);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(15, 23, 82, 0.12);
        }

        .modal-header {
            background: var(--primary);
            color: #fff;
            padding: 14px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 1.15rem;
        }

        .close-link {
            color: #fff;
            text-decoration: none;
            font-size: 1.4rem;
            line-height: 1;
            padding: 0 6px;
        }

        .modal-body {
            padding: 20px;
        }

        .alert-error {
            background: var(--danger-bg);
            color: var(--danger-text);
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 16px;
            font-size: 0.88rem;
        }

        .status-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .status-icon {
            width: 44px;
            height: 44px;
            border-radius: 50% 50% 50% 4px;
            background: var(--bg-soft);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .status-box {
            flex: 1;
            background: var(--bg-soft);
            border-radius: 10px;
            padding: 10px 14px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .status-label {
            font-size: 0.85rem;
            color: var(--primary-dark);
            font-weight: 600;
        }

        .status-options {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .status-pill {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 0.8rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .status-pill input:checked+span {
            font-weight: 700;
            color: var(--success-text);
        }

        .section-box {
            background: var(--bg-soft);
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 18px;
        }

        .section-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary);
            color: #fff;
            padding: 6px 14px;
            border-radius: 8px 8px 0 0;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .section-box textarea {
            width: 100%;
            min-height: 110px;
            border: 1px solid var(--border);
            border-radius: 0 8px 8px 8px;
            padding: 10px 12px;
            font-size: 0.92rem;
            background: #f8faff;
            color: var(--text);
            resize: vertical;
        }

        .two-col-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 18px;
        }

        .ttd-area {
            background: #f8faff;
            border: 1px solid var(--border);
            border-radius: 0 8px 8px 8px;
            padding: 10px;
            text-align: center;
        }

        .ttd-area canvas {
            width: 100%;
            max-width: 100%;
            height: 110px;
            background: #fff;
            border: 1px dashed #94a3b8;
            border-radius: 6px;
            touch-action: none;
        }

        .ttd-preview {
            margin-bottom: 8px;
        }

        .ttd-preview img {
            max-height: 60px;
            border: 1px solid var(--border);
            border-radius: 4px;
            background: #fff;
        }

        .btn-clear {
            margin-top: 8px;
            background: #fff;
            border: 1px solid var(--border);
            color: var(--primary-dark);
            border-radius: 6px;
            padding: 4px 12px;
            font-size: 0.8rem;
            cursor: pointer;
        }

        .date-box {
            background: var(--bg-soft);
            border-radius: 10px;
            padding: 10px;
        }

        .date-box input[type="date"] {
            width: 100%;
            margin-top: 6px;
            padding: 8px 10px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #f8faff;
            font-weight: 600;
            color: var(--primary-dark);
        }

        .footer-bar {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--bg-soft);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 18px;
        }

        .footer-cell {
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-cell>div {
            flex: 1;
        }

        .footer-cell+.footer-cell {
            border-left: 1px solid var(--border);
        }

        .footer-cell label {
            display: block;
            font-size: 0.75rem;
            color: var(--muted);
        }

        .footer-cell input[type="date"] {
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 4px 8px;
            background: #fff;
            font-weight: 700;
            color: var(--primary-dark);
            margin-top: 2px;
        }

        .petugas-name {
            font-weight: 700;
            color: var(--primary-dark);
            font-size: 0.92rem;
            margin-top: 2px;
        }

        .submit-wrap {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-submit {
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 22px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: var(--primary-dark);
        }

        @media (max-width: 640px) {

            .two-col-form,
            .footer-bar {
                grid-template-columns: 1fr;
            }

            .footer-cell+.footer-cell {
                border-left: none;
                border-top: 1px solid var(--border);
            }
        }

        .foto-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            margin-top: 6px;
        }

        .foto-grid img {
            display: block;
            width: 100%;
            height: 140px;
            object-fit: cover;
            border: 1px solid var(--border);
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <header class="topbar">
        <strong>VoxLapor</strong>
        <nav>
            <a href="<?= base_url('petugas/dashboard') ?>">Home</a>
        </nav>
    </header>

    <section class="hero">
        <h1>Selamat Datang di VoxLapor</h1>
        <div class="tagline">Suara anda, Perubahan untuk Kita</div>
        <p>Sampaikan laporan dan pengaduan terkait fasilitas serta layanan prasarana kampus dengan mudah dan cepat.</p>
    </section>

    <main class="container">
        <?php foreach (['pesan' => '#15803d', 'error' => '#b91c1c'] as $kunci => $warna): ?>
            <?php if (session()->getFlashdata($kunci)): ?>
                <div class="card" style="padding:12px 18px; color:<?= $warna ?>;"><?= esc(session()->getFlashdata($kunci)) ?></div>
            <?php endif ?>
        <?php endforeach ?>

        <!-- Ringkasan Informasi Detail -->
        <section class="card">
            <div class="card-header">
                <h3>Informasi Detail</h3>
                <p>Tinjau dan kelola detail laporan yang masuk</p>
            </div>
            <div class="card-body summary-grid">
                <div>
                    <div class="summary-val"><?= esc($laporan['nomor_pengaduan'] ?? ($laporan['nomor_laporan'] ?? '-')) ?></div>
                    <div class="summary-lbl">Nomor Pengaduan</div>
                </div>
                <div>
                    <div class="summary-val"><?= esc($laporan['tanggal_pengaduan'] ?? ($laporan['tanggal_ditemukan'] ?? '-')) ?></div>
                    <div class="summary-lbl">Waktu Pengaduan</div>
                </div>
                <div>
                    <div class="summary-val"><?= esc($laporan['objek'] ?? '-') ?></div>
                    <div class="summary-lbl">Jenis Keluhan</div>
                </div>
            </div>
        </section>

        <!-- Identitas Pelapor -->
        <section class="card">
            <div class="card-header">
                <h3>Identitas Pelapor</h3>
            </div>
            <div class="card-body pelapor-flex">
                <div class="avatar">&#128100;</div>
                <div>
                    <h4 style="margin:0 0 6px;"><?= esc($laporan['nama_pelapor'] ?? '-') ?></h4>
                    <div>&#9993; <?= esc($laporan['kontak'] ?? '-') ?></div>
                    <div>&#127979; <?= esc($laporan['unit_program'] ?? '-') ?></div>
                    <?php if (!empty($laporan['identitas_id'])): ?>
                        <div style="font-size:0.85rem; color:var(--muted);"><?= esc($laporan['identitas_id']) ?></div>
                    <?php endif ?>
                    <span class="badge"><?= esc($laporan['jabatan'] ?? '-') ?></span>
                </div>
            </div>
        </section>

        <!-- Kolom Kiri & Kanan -->
        <div class="two-col">
            <div>
                <section class="card">
                    <div class="card-header">
                        <h3>Uraian Keluhan</h3>
                    </div>
                    <div class="card-body">
                        <?= nl2br(esc($laporan['keluhan'] ?? '-')) ?>
                    </div>
                </section>

                <section class="card">
                    <div class="card-header">
                        <h3>Dampak yang ditimbulkan</h3>
                    </div>
                    <div class="card-body">
                        <div><?= esc($laporan['dampak'] ?? '-') ?></div>
                        <div class="priority-pill">Tingkat Prioritas</div>
                        <div>
                            <label>
                                <input type="checkbox" checked disabled>
                                <?= esc($laporan['prioritas'] ?? '-') ?>
                            </label>
                        </div>
                    </div>
                </section>

                <section class="card">
                    <div class="card-header">
                        <h3>Dokumentasi</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        $daftarFoto = array_column($fotoKeluhan ?? [], 'file_path');
                        if (empty($daftarFoto) && ! empty($laporan['foto'])) {
                            $daftarFoto = [$laporan['foto']];
                        }
                        ?>
                        <div class="foto-grid">
                            <?php foreach ($daftarFoto as $namaFoto): ?>
                                <?php $urlFoto = esc(base_url($namaFoto), 'attr'); ?>
                                <a href="<?= $urlFoto ?>" target="_blank"><img src="<?= $urlFoto ?>" alt="Dokumentasi Keluhan"></a>
                            <?php endforeach ?>
                        </div>
                        <?php if (empty($daftarFoto)): ?>
                            <span style="color:var(--muted);">Tidak ada foto dokumentasi.</span>
                        <?php endif ?>
                    </div>
                </section>
            </div>

            <div>
                <section class="card">
                    <div class="card-header">
                        <h3>Informasi Lokasi</h3>
                    </div>
                    <div class="card-body">
                        <div class="field-label">Gedung</div>
                        <div class="field-box"><?= esc($laporan['gedung'] ?? '-') ?></div>

                        <div class="field-label">Lantai</div>
                        <div class="field-box"><?= esc($laporan['lantai'] ?? '-') ?></div>

                        <div class="field-label">Ruangan</div>
                        <div class="field-box"><?= esc($laporan['ruangan'] ?? '-') ?></div>

                        <div class="field-label">Tanggal ditemukan</div>
                        <div class="field-box"><?= esc($laporan['tanggal_ditemukan'] ?? '-') ?></div>
                    </div>
                </section>

                <section class="card">
                    <div class="card-header">
                        <h3>Tanda Tangan pelapor</h3>
                    </div>
                    <div class="card-body" style="text-align:center;">
                        <?php if (!empty($laporan['tanda_tangan'])): ?>
                            <img class="ttd-img" src="<?= esc(base_url('uploads/tanda_tangan/pelapor/' . $laporan['tanda_tangan']), 'attr') ?>" alt="Tanda Tangan Pelapor">
                        <?php else: ?>
                            <span style="color:var(--muted);">Belum ada tanda tangan.</span>
                        <?php endif ?>
                    </div>
                </section>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="actions">
            <?php if ($adaRevisi): ?>
                <button type="button" onclick="document.getElementById('popup-revisi').showModal()">
                    Lihat Revisi
                </button>

                <dialog id="popup-revisi" class="vox-dialog">
                    <div class="vox-dialog-header danger">
                        <h3><?= $isEditRev ? 'Detail Revisi' : 'Catatan Revisi dari Kepala Unit'; ?></h3>
                        <button type="button" class="vox-dialog-close" aria-label="Tutup" onclick="document.getElementById('popup-revisi').close()">&times;</button>
                    </div>
                    <div class="vox-dialog-body">
                        <div class="vox-dialog-item" style="background:#fef2f2; color:var(--danger-text);">
                            <span>Catatan Kepala Unit</span><br>
                            <?= nl2br(esc($tanggapan['catatan_revisi'] ?? '-')) ?>
                        </div>
                        <?php if ($revisiDiproses || $revisiSelesai): ?>
                            <div class="vox-dialog-item">
                                <span>Jawaban Petugas</span><br>
                                <?= nl2br(esc($tanggapan['jawaban_revisi'])); ?>
                            </div>
                            <div class="vox-dialog-item">
                                <span>Status Revisi</span><br>
                                <?= nl2br(esc($tanggapan['status_revisi'])); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="vox-dialog-footer">
                        <?php if ($bisaTeruskanRevisi): ?>
                            <form action="<?= site_url('petugas/ajukan/' . $laporanId) ?>" method="post" onsubmit="return confirm('Yakin ingin mengajukan pengesahan? Setelah diajukan, revisi tidak bisa diedit lagi.');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-approve">Teruskan & Ajukan</button>
                            </form>
                        <?php endif; ?>
                        <?php if (! $sudahDirevisi): ?>
                            <button type="button" class="btn btn-secondary-vox" onclick="document.getElementById('popup-balas-revisi').showModal()"><?= $revisiMenunggu ? 'Balas' : 'Edit'; ?></button>
                        <?php endif; ?>
                        <button type="button" class="btn btn-secondary-vox" onclick="document.getElementById('popup-revisi').close()">Tutup</button>
                    </div>
                </dialog>
                <button type="button" class="btn btn-followup" onclick="document.getElementById('popup-tanggapan').showModal(); sesuaikanResolusiCanvas();">
                    Lihat Tanggapan
                </button>
            <?php elseif ($statusLaporan === 'menunggu'): ?>
                <form action="<?= base_url('petugas/tolak/' . $laporanId) ?>" method="post" style="display:inline;">
                    <?= csrf_field() ?>
                    <input type="text" name="alasan" placeholder="Alasan penolakan" required>
                    <button type="submit" class="btn btn-reject">Reject</button>
                </form>

                <form action="<?= base_url('petugas/setujui/' . $laporanId) ?>" method="post" style="display:inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-approve">Approve</button>
                </form>
            <?php elseif ($statusLaporan === 'ditolak'): ?>
                <button type="button" class="btn btn-reject" onclick="document.getElementById('popup-alasan').showModal()">
                    Lihat Alasan Penolakan
                </button>

                <dialog id="popup-alasan" class="vox-dialog">
                    <div class="vox-dialog-header danger">
                        <h3>Alasan Penolakan</h3>
                        <button type="button" class="vox-dialog-close" aria-label="Tutup" onclick="document.getElementById('popup-alasan').close()">&times;</button>
                    </div>
                    <div class="vox-dialog-body">
                        <div class="vox-dialog-item" style="background:#fef2f2; color:var(--danger-text); margin-bottom:0;">
                            <?= nl2br(esc($laporan['alasan_ditolak'] ?? '-')) ?>
                        </div>
                    </div>
                    <div class="vox-dialog-footer">
                        <button type="button" class="btn btn-secondary-vox" onclick="document.getElementById('popup-alasan').close()">Tutup</button>
                    </div>
                </dialog>
            <?php elseif (in_array($statusLaporan, ['diproses', 'selesai', 'menunggu pengesahan'], true)): ?>
                <button type="button" class="btn btn-followup" onclick="document.getElementById('popup-tanggapan').showModal(); sesuaikanResolusiCanvas();">
                    <?= $adaTanggapan ? 'Lihat Tanggapan' : 'Balas Laporan' ?>
                </button>
            <?php elseif ($statusLaporan === 'tindak lanjut'): ?>
                <button type="button" class="btn btn-followup" onclick="document.getElementById('popup-tanggapan').showModal(); sesuaikanResolusiCanvas();">
                    <?= $adaTanggapan ? 'Lihat Tindakan Lanjut' : 'Balas Laporan' ?>
                </button>
            <?php endif ?>
        </div>

        <?php if ($bisaRevisi): ?>
            <dialog id="popup-balas-revisi" class="vox-dialog">
                <div class="vox-dialog-header">
                    <h3><?= $isEditRev ? 'Edit Revisi' : 'Balas Revisi'; ?></h3>
                    <button type="button" class="vox-dialog-close" aria-label="Tutup"
                        onclick="document.getElementById('popup-balas-revisi').close()">&times;</button>
                </div>
                <div class="vox-dialog-body">
                    <?php if ($adaRevisi): ?>
                        <div class="vox-dialog-item">
                            <div class="vox-dialog-label">Catatan Revisi</div>
                            <div><?= esc($tanggapan['catatan_revisi']); ?></div>
                        </div>
                        <div class="vox-dialog-item">
                            <form id="formLapor" class="modal-body" action="<?= esc(base_url('petugas/revisi/' . $laporanId), 'attr') ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field(); ?>
                                <div class="status-bar">
                                    <div class="status-icon">&#10003;</div>
                                    <div class="status-box">
                                        <span class="status-label">Status Revisi</span>
                                        <div class="status-options">
                                            <label class="status-pill">
                                                <input type="radio" name="statusRevisi" value="menunggu" <?= $statusRev === 'diproses' ? 'checked' : '' ?> required>
                                                <span>Diproses</span>
                                            </label>
                                            <label class="status-pill">
                                                <input type="radio" name="statusRevisi" value="selesai" <?= $statusRev === 'selesai' ? 'checked' : '' ?>>
                                                <span>Selesai</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <label for="jawabanRevisi">Jawaban Revisi</label>
                                <textarea name="jawabanRevisi" id="jawabanRevisi"><?= esc($tanggapan['jawaban_revisi']); ?></textarea>
                                <div class="submit-wrap">
                                    <button type="submit" class="btn-submit">
                                        <?= $isEditRev ? 'Update Balasan' : 'Submit Balasan' ?>
                                    </button>
                                </div>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </dialog>
        <?php endif; ?>

        <?php if ($bisaTindakLanjut): ?>
            <dialog id="popup-tanggapan" class="vox-dialog">
                <div class="vox-dialog-header">
                    <h3>Tindak Lanjut Petugas</h3>
                    <button type="button" class="vox-dialog-close" aria-label="Tutup" onclick="document.getElementById('popup-tanggapan').close()">&times;</button>
                </div>

                <div class="vox-dialog-body">
                    <?php if ($adaTanggapan): ?>
                        <div id="view-tanggapan" <?= $modeEditAwal ? 'style="display:none"' : '' ?>>
                            <?php if ($laporan['status'] === 'menunggu pengesahan'): ?>
                                <div class="vox-dialog-item">
                                    <div class="vox-dialog-label">
                                        Sedang Dalam Proses Pengesahan.
                                    </div>
                                </div>
                            <?php endif; ?>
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

                            <?php if (!empty($tanggapan['target_penyelesaian'])): ?>
                                <div class="vox-dialog-item">
                                    <div class="vox-dialog-label">Target Penyelesaian</div>
                                    <div><?= esc($tanggapan['target_penyelesaian']) ?></div>
                                </div>
                            <?php endif ?>

                            <?php if (!empty($fotoBalasan)): ?>
                                <div class="vox-dialog-item">
                                    <div class="vox-dialog-label">Foto Balasan</div>
                                    <div class="foto-grid">
                                        <?php foreach ($fotoBalasan as $f): ?>
                                            <?php $urlFoto = esc(base_url($f['file_path']), 'attr'); ?>
                                            <a href="<?= $urlFoto ?>" target="_blank"><img src="<?= $urlFoto ?>" alt="Foto balasan"></a>
                                        <?php endforeach ?>
                                    </div>
                                </div>
                            <?php endif ?>

                            <?php if (!empty($tanggapan['tanda_tangan'])): ?>
                                <div class="vox-dialog-item" style="margin-bottom:0;">
                                    <div class="vox-dialog-label">Tanda Tangan Petugas</div>
                                    <img src="<?= esc(base_url('uploads/tanda_tangan/petugas/' . $tanggapan['tanda_tangan']), 'attr') ?>" height="80" alt="Tanda tangan petugas" style="object-fit:contain; margin-top:4px;">
                                </div>
                            <?php endif ?>
                        </div>
                    <?php endif ?>

                    <div id="form-tanggapan" <?= ($adaTanggapan && ! $modeEditAwal) ? 'style="display:none"' : '' ?>>
                        <div class="modal-card">
                            <form id="formLapor" class="modal-body" action="<?= esc(base_url('petugas/tanggapan/' . $laporanId), 'attr') ?>" method="post" enctype="multipart/form-data">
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

                                <!-- Status Penanganan -->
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

                                <!-- Hasil Pemeriksaan -->
                                <div class="section-box">
                                    <label for="hasilPemeriksaan" class="section-tab">&#128196; Hasil Pemeriksaan</label>
                                    <textarea name="hasilPemeriksaan" id="hasilPemeriksaan" maxlength="500"
                                        placeholder="Hasil Pemeriksaan Petugas..." required><?= esc($hasilVal) ?></textarea>
                                </div>

                                <!-- Tindakan Yang Dilakukan -->
                                <div class="section-box">
                                    <label for="tindakan" class="section-tab">&#9881; Tindakan Yang Dilakukan</label>
                                    <textarea name="tindakan" id="tindakan" maxlength="500"
                                        placeholder="Tindakan Yang Dilakukan Oleh Petugas" required><?= esc($tindakanVal) ?></textarea>
                                </div>

                                <!-- Foto Balasan -->
                                <div class="section-box">
                                    <label for="fotoBalasan" class="section-tab">&#128247; Foto Balasan (maks 5, per foto 2 MB)</label>
                                    <?php if (! empty($fotoBalasan)): ?>
                                        <div style="font-size:0.8rem; margin-top:8px;">Foto saat ini (centang untuk menghapus):</div>
                                        <div class="foto-grid">
                                            <?php foreach ($fotoBalasan as $f): ?>
                                                <label>
                                                    <img src="<?= esc(base_url($f['file_path']), 'attr') ?>" alt="Foto balasan">
                                                    <input type="checkbox" name="hapusFoto[]" value="<?= (int) $f['id'] ?>"> Hapus
                                                </label>
                                            <?php endforeach ?>
                                        </div>
                                    <?php endif ?>
                                    <input type="file" name="foto[]" id="fotoBalasan" accept="image/jpeg,image/png" multiple style="display:block; width:100%; padding:10px;">
                                    <button type="button" class="btn-clear" id="btnKameraBalasan">&#128247; Ambil dengan Kamera</button>
                                    <input type="file" id="kameraBawaan" accept="image/*" capture="environment" style="display:none">
                                    <div id="areaKamera" style="display:none; margin-top:8px;">
                                        <video id="videoBalasan" autoplay playsinline muted style="width:100%; border-radius:8px; background:#000;"></video>
                                        <button type="button" class="btn-clear" id="btnJepretBalasan">Ambil Foto</button>
                                        <button type="button" class="btn-clear" id="btnTutupKamera">Tutup Kamera</button>
                                    </div>
                                    <div id="previewBalasan" class="foto-grid"></div>
                                </div>

                                <!-- Tanda Tangan & Tanggal Pemeriksaan -->
                                <div class="two-col-form">
                                    <div class="section-box" style="margin-bottom:0;">
                                        <div class="section-tab">&#9998; Tanda Tangan Petugas</div>
                                        <div class="ttd-area">
                                            <?php if ($isEdit && ! empty($ttdLama)) : ?>
                                                <div class="ttd-preview">
                                                    <div style="font-size:0.75rem; color:var(--muted); margin-bottom:4px;">Tanda tangan saat ini:</div>
                                                    <img src="<?= esc(base_url('uploads/tanda_tangan/petugas/' . $ttdLama), 'attr') ?>" alt="Tanda tangan saat ini">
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
                                        <input type="date" name="tanggalPemeriksaan" id="tanggalPemeriksaan" value="<?= esc($tglPeriksa) ?>" required>
                                    </div>
                                </div>

                                <br>

                                <!-- Target Penyelesaian & Nama Petugas -->
                                <div class="footer-bar">
                                    <div class="footer-cell">
                                        <span style="font-size:1.3rem; color:var(--primary);">&#128197;</span>
                                        <div>
                                            <label for="target">Target Penyelesaian</label>
                                            <input type="date" name="target" id="target" value="<?= esc($targetVal) ?>">
                                        </div>
                                    </div>
                                    <div class="footer-cell">
                                        <span style="font-size:1.3rem; color:var(--primary);">&#128100;</span>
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
                </div>

                <div class="vox-dialog-footer">
                    <?php if ($adaTanggapan && in_array($statusLaporan, ['diproses', 'tindak lanjut'], true)): ?>
                        <button type="button" id="btn-edit-vox" class="btn btn-edit-vox" onclick="bukaEdit()" <?= $modeEditAwal ? 'style="display:none"' : '' ?>>Edit</button>
                        <button type="button" id="btn-batal-vox" class="btn btn-secondary-vox" onclick="batalEdit()" <?= $modeEditAwal ? '' : 'style="display:none"' ?>>Batal</button>
                    <?php endif ?>

                    <?php if ($statusPenanganan === 'selesai' && $statusLaporan === 'diproses'): ?>
                        <form action="<?= site_url('petugas/ajukan/' . $laporanId) ?>" method="post" onsubmit="return confirm('Yakin ingin mengajukan pengesahan? Setelah diajukan, tanggapan tidak bisa diedit lagi.');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-approve">Ajukan Pengesahan</button>
                        </form>
                    <?php endif ?>

                    <button type="button" class="btn btn-secondary-vox" onclick="document.getElementById('popup-tanggapan').close()">Tutup</button>
                </div>
            </dialog>
        <?php endif ?>
    </main>
    <script>
        const isEditMode = <?= $isEdit ? 'true' : 'false' ?>;
        const bukaDialog = <?= $modeEditAwal ? 'true' : 'false' ?>;
        const canvas = document.getElementById("ttd");
        const formLapor = document.getElementById("formLapor");
        const ttdDataInput = document.getElementById("ttdData");
        const ctx = canvas ? canvas.getContext("2d") : null;
        let lagiGambar = false;
        let adaTtd = false;

        function sesuaikanResolusiCanvas() {
            if (!canvas) return;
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
            if (!canvas) return;
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ttdDataInput.value = "";
            adaTtd = false;
        }

        if (canvas && formLapor) {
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
                ttdDataInput.value = adaTtd ? canvas.toDataURL("image/png") : "";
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

        // Foto balasan: dari file atau kamera, ditambahkan satu per satu
        const inputBalasan = document.getElementById("fotoBalasan");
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
                if (stream) stream.getTracks().forEach(function(t) {
                    t.stop();
                });
                stream = null;
                areaKamera.style.display = "none";
            }

            inputBalasan.addEventListener("change", function() {
                tambahFoto(Array.from(inputBalasan.files));
            });

            kameraBawaan.addEventListener("change", function() {
                tambahFoto(Array.from(kameraBawaan.files));
                kameraBawaan.value = "";
            });

            document.getElementById("btnKameraBalasan").addEventListener("click", async function() {
                // Tanpa HTTPS/localhost, pakai kamera bawaan HP
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    kameraBawaan.click();
                    return;
                }
                if (stream) return;
                try {
                    stream = await navigator.mediaDevices.getUserMedia({
                        video: {
                            facingMode: {
                                ideal: "environment"
                            }
                        }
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
                    if (blob) tambahFoto([new File([blob], "kamera-" + Date.now() + ".jpg", {
                        type: "image/jpeg"
                    })]);
                }, "image/jpeg", 0.85);
            });

            document.getElementById("btnTutupKamera").addEventListener("click", tutupKamera);
            document.getElementById("popup-tanggapan").addEventListener("close", tutupKamera);
        }

        if (bukaDialog) {
            const dlg = document.getElementById("popup-tanggapan");
            if (dlg) {
                dlg.showModal();
                sesuaikanResolusiCanvas();
            }
        }
    </script>
</body>

</html>