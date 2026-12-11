<?php
/** @var array $laporan */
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
        * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body { margin: 0; background: #f8fafc; color: var(--text); }
        .container { max-width: 900px; margin: 24px auto; padding: 0 16px; }
        .topbar {
            display: flex; justify-content: space-between; align-items: center;
            background: #fff; padding: 12px 24px; border-bottom: 1px solid var(--border);
        }
        .topbar nav a { margin-left: 20px; text-decoration: none; color: var(--primary); font-weight: 600; }
        .hero {
            background: linear-gradient(rgba(15, 23, 82, 0.78), rgba(15, 23, 82, 0.78)), #1e3a8a;
            color: #fff; text-align: center; padding: 36px 16px; margin-bottom: 24px;
        }
        .hero h1 { margin: 0 0 8px; font-size: 2rem; }
        .hero .tagline { color: #fbbf24; font-weight: 700; margin-bottom: 6px; }
        .card {
            background: #fff; border: 1px solid var(--border);
            border-radius: 10px; overflow: hidden; margin-bottom: 20px;
        }
        .card-header { background: var(--primary); color: #fff; padding: 12px 18px; }
        .card-header h3 { margin: 0; font-size: 1rem; }
        .card-header p { margin: 2px 0 0; font-size: 0.8rem; opacity: 0.9; }
        .card-body { padding: 18px; }
        .summary-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; text-align: center; }
        .summary-val { font-weight: 700; color: var(--primary); font-size: 1.05rem; }
        .summary-lbl { font-size: 0.8rem; color: var(--muted); margin-top: 4px; }
        .pelapor-flex { display: flex; gap: 20px; align-items: center; }
        .avatar {
            width: 84px; height: 84px; border-radius: 50%; background: var(--primary-dark);
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-size: 2rem; flex-shrink: 0;
        }
        .badge {
            display: inline-block; background: var(--primary); color: #fff;
            padding: 4px 14px; border-radius: 999px; font-size: 0.8rem; font-weight: 600; margin-top: 8px;
        }
        .two-col { display: grid; grid-template-columns: 1.3fr 1fr; gap: 20px; align-items: start; }
        .field-box {
            background: var(--bg-soft); border-radius: 6px; padding: 8px 12px;
            margin-top: 4px; margin-bottom: 12px; font-size: 0.92rem;
        }
        .field-label { font-weight: 700; color: var(--primary-dark); font-size: 0.85rem; }
        .priority-pill {
            display: inline-block; border: 1px solid var(--border);
            padding: 4px 12px; border-radius: 6px; font-size: 0.82rem; font-weight: 600; margin: 8px 0;
        }
        .doc-img { max-width: 100%; max-height: 260px; border-radius: 8px; object-fit: contain; }
        .ttd-img { max-height: 120px; object-fit: contain; }
        .actions { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; margin-top: 10px; }
        .btn {
            border: none; border-radius: 6px; padding: 10px 18px; font-weight: 600;
            cursor: pointer; text-decoration: none; font-size: 0.9rem; display: inline-block;
        }
        .btn-reject { background: var(--danger); color: #fff; }
        .btn-approve { background: var(--success); color: #fff; }
        .btn-followup { background: var(--primary); color: #fff; margin-left: auto; }
        .info-banner {
            background: var(--bg-soft); color: var(--primary-dark); text-align: center;
            padding: 12px 16px; border-radius: 8px; font-size: 0.85rem; margin-top: 20px;
        }
        @media (max-width: 720px) {
            .summary-grid, .two-col { grid-template-columns: 1fr; }
            .btn-followup { margin-left: 0; }
        }
    </style>
</head>
<body>

<header class="topbar">
    <strong>VoxLapor</strong>
    <nav>
        <a href="<?= base_url('petugas') ?>">Home</a>
        <a href="<?= base_url('petugas/riwayat') ?>">Riwayat</a>
        <a href="<?= base_url('petugas/keluhan') ?>">Laporan</a>
        <a href="<?= base_url('petugas/pengaturan') ?>">Pengaturan</a>
    </nav>
</header>

<section class="hero">
    <h1>Selamat Datang di VoxLapor</h1>
    <div class="tagline">Suara anda, Perubahan untuk Kita</div>
    <p>Sampaikan laporan dan pengaduan terkait fasilitas serta layanan prasarana kampus dengan mudah dan cepat.</p>
</section>

<main class="container">
    <!-- Ringkasan Informasi Detail -->
    <section class="card">
        <div class="card-header">
            <h3>Informasi Detail</h3>
            <p>Tinjau dan kelola detail laporan yang masuk</p>
        </div>
        <div class="card-body summary-grid">
            <div>
                <div class="summary-val"><?= esc($laporan['nomor_pengaduan'] ?? ('LAP-' . $laporan['id'])) ?></div>
                <div class="summary-lbl">Nomor Pengaduan</div>
            </div>
            <div>
                <div class="summary-val"><?= esc($laporan['tanggal_pengaduan'] ?? $laporan['tanggal_ditemukan']) ?></div>
                <div class="summary-lbl">Waktu Pengaduan</div>
            </div>
            <div>
                <div class="summary-val"><?= esc($laporan['objek']) ?></div>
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
                <h4 style="margin:0 0 6px;"><?= esc($laporan['nama_pelapor']) ?></h4>
                <div>&#9993; <?= esc($laporan['kontak']) ?></div>
                <div>&#127979; <?= esc($laporan['unit_program']) ?></div>
                <?php if (!empty($laporan['identitas_id'])): ?>
                    <div style="font-size:0.85rem; color:var(--muted);"><?= esc($laporan['identitas_id']) ?></div>
                <?php endif ?>
                <span class="badge"><?= esc($laporan['jabatan']) ?></span>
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
                    <?= nl2br(esc($laporan['keluhan'])) ?>
                </div>
            </section>

            <section class="card">
                <div class="card-header">
                    <h3>Dampak yang ditimbulkan</h3>
                </div>
                <div class="card-body">
                    <div><?= esc($laporan['dampak']) ?></div>
                    <div class="priority-pill">Tingkat Prioritas</div>
                    <div>
                        <label>
                            <input type="checkbox" checked disabled>
                            <?= esc($laporan['prioritas']) ?>
                        </label>
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="card-header">
                    <h3>Dokumentasi</h3>
                </div>
                <div class="card-body">
                    <?php if (!empty($laporan['foto'])): ?>
                        <img class="doc-img" src="<?= base_url('uploads/laporan/' . $laporan['foto']) ?>" alt="Dokumentasi Keluhan">
                    <?php else: ?>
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
                    <div class="field-box"><?= esc($laporan['gedung']) ?></div>

                    <div class="field-label">Lantai</div>
                    <div class="field-box"><?= esc($laporan['lantai']) ?></div>

                    <div class="field-label">Ruangan</div>
                    <div class="field-box"><?= esc($laporan['ruangan']) ?></div>

                    <div class="field-label">Tanggal ditemukan</div>
                    <div class="field-box"><?= esc($laporan['tanggal_ditemukan']) ?></div>
                </div>
            </section>

            <section class="card">
                <div class="card-header">
                    <h3>Tanda Tangan pelapor</h3>
                </div>
                <div class="card-body" style="text-align:center;">
                    <?php if (!empty($laporan['tanda_tangan'])): ?>
                        <img class="ttd-img" src="<?= base_url('uploads/ttd/' . $laporan['tanda_tangan']) ?>" alt="Tanda Tangan Pelapor">
                    <?php else: ?>
                        <span style="color:var(--muted);">Belum ada tanda tangan.</span>
                    <?php endif ?>
                </div>
            </section>
        </div>
    </div>

    <!-- Tombol Aksi -->
    <div class="actions">
        <form action="<?= base_url('petugas/keluhan/' . $laporan['id'] . '/reject') ?>" method="post" style="display:inline;">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-reject">Reject</button>
        </form>

        <form action="<?= base_url('petugas/keluhan/' . $laporan['id'] . '/approve') ?>" method="post" style="display:inline;">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-approve">Approve</button>
        </form>

        <a href="<?= base_url('petugas/tanggap/' . $laporan['id']) ?>" class="btn btn-followup">Lihat Tindak Lanjut Petugas</a>
    </div>

    <div class="info-banner">
        &#9432; Informasi ini dapat diperbarui sebelum disetujui oleh petugas dan dalam status diproses
    </div>
</main>

</body>
</html>