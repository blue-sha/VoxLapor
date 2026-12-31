<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    .home-page {
        padding-top: clamp(4.75rem, 9vw, 6.5rem);
        padding-bottom: 4.5rem;
    }

    .home-page section[id] {
        scroll-margin-top: 1.5rem;
    }

    .home-hero {
        position: relative;
    }

    .home-hero-title {
        font-size: clamp(2.8rem, 7vw, 5.2rem);
        font-weight: 800;
        line-height: 1.05;
        letter-spacing: -.03em;
        margin: 0 0 .65rem;
        color: var(--gt-ink);
    }

    .home-hero-tagline {
        font-size: clamp(1.25rem, 2.8vw, 1.95rem);
        font-weight: 700;
        line-height: 1.25;
        margin: 0 0 1rem;
        color: var(--gt-ink);
        max-width: 620px;
    }

    .home-hero-desc {
        max-width: 640px;
        font-size: 1rem;
        line-height: 1.65;
        color: var(--gt-muted);
    }

    .home-highlight-item {
        display: flex;
        align-items: flex-start;
        gap: .85rem;
        padding: .95rem 1.1rem;
        border-radius: var(--gt-radius-input);
        background: var(--gt-field);
        border: 1px solid var(--gt-field-border);
    }

    .home-highlight-icon {
        width: 40px;
        height: 40px;
        border-radius: .75rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.15rem;
        background: var(--gt-primary-soft);
        color: var(--gt-accent-text);
        border: 1px solid var(--gt-primary-ring);
    }

    .home-step-card,
    .home-cat-card {
        height: 100%;
        padding: 1.25rem;
        border-radius: var(--gt-radius-input);
        background: var(--gt-field);
        border: 1px solid var(--gt-field-border);
        transition: transform .18s ease, border-color .18s ease;
    }

    .home-step-card:hover,
    .home-cat-card:hover {
        transform: translateY(-2px);
        border-color: var(--gt-primary-ring);
    }

    .home-cat-icon {
        width: 42px;
        height: 42px;
        border-radius: .8rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        background: var(--gt-primary-soft);
        color: var(--gt-accent-text);
        margin-bottom: .75rem;
    }

    .home-cta-card {
        padding: clamp(1.5rem, 3.5vw, 2.5rem);
        border-radius: var(--gt-radius-card);
        background: linear-gradient(145deg, var(--gt-surface-top), var(--gt-surface-bottom));
        border: 1px solid var(--gt-border);
        box-shadow: var(--gt-shadow);
    }

    html[data-reduced-motion="true"] .home-step-card,
    html[data-reduced-motion="true"] .home-cat-card {
        transition: none !important;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container home-page">
    <!-- Hero seragam dengan standar .gt-hero main.php -->
    <section class="gt-hero home-hero mb-4" aria-labelledby="home-title">
        <div class="gt-hero-top mb-3">
            <span class="hero-badge">
                <i class="bi bi-shield-check me-2 gt-accent" aria-hidden="true"></i>
                Layanan Aspirasi &amp; Pengaduan Sarana Prasarana POLBAN
            </span>
        </div>

        <h1 id="home-title" class="home-hero-title">
            Vox<span class="gt-accent">Lapor</span>
        </h1>
        <h2 class="home-hero-tagline">
            Pengaduan Anda, Perubahan <span class="gt-accent">Untuk Kita.</span>
        </h2>
        <p class="home-hero-desc mb-4">
            Layanan pengaduan resmi bagi seluruh sivitas akademika Politeknik Negeri Bandung untuk menyampaikan keluhan terkait sarana dan prasarana kampus. Mulai dari ruang kelas, laboratorium, jaringan internet, toilet, hingga fasilitas umum lainnya, setiap laporan dicatat dan ditindaklanjuti agar lingkungan belajar semakin nyaman dan layak.
        </p>

        <div class="d-flex flex-wrap gap-2 gap-md-3">
            <a href="<?= base_url('user/lapor') ?>" class="btn btn-glass-primary">
                <i class="bi bi-megaphone me-2" aria-hidden="true"></i>Laporkan Sekarang
            </a>
            <a href="<?= base_url('user/dashboard') ?>" class="btn btn-glass-secondary">
                <i class="bi bi-grid me-2" aria-hidden="true"></i>Lihat Dashboard
            </a>
        </div>
    </section>

    <!-- Latar Belakang VoxLapor -->
    <section id="latar-belakang" class="glass-card-light p-4 p-md-5 mb-4" aria-labelledby="latar-title">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="step-badge"><i class="bi bi-journal-text" aria-hidden="true"></i></span>
                    <h2 id="latar-title" class="step-title mb-0">Latar Belakang</h2>
                </div>
                <p class="gt-muted mb-3" style="line-height: 1.75;">
                    Pelaporan kerusakan fasilitas kampus sering kali masih disampaikan secara terpisah—melalui pesan singkat, lisan, atau pencatatan manual. Pola tersebut menyulitkan pemantauan status, memperlambat penentuan prioritas, dan membuat pelapor tidak mengetahui sejauh mana laporan telah ditangani.
                </p>
                <p class="gt-muted mb-0" style="line-height: 1.75;">
                    <strong>VoxLapor</strong> hadir sebagai satu pintu digital bagi mahasiswa, dosen, dan tenaga kependidikan Politeknik Negeri Bandung untuk mendokumentasikan kerusakan lingkungan, fasilitas, maupun struktur bangunan secara cepat, terstruktur, dan dapat ditelusuri hingga tuntas.
                </p>
            </div>

            <div class="col-lg-5">
                <div class="d-flex flex-column gap-3">
                    <div class="home-highlight-item">
                        <span class="home-highlight-icon" aria-hidden="true"><i class="bi bi-inboxes"></i></span>
                        <div>
                            <div class="fw-semibold mb-1">Tercatat Terpusat</div>
                            <div class="small gt-muted">Setiap aduan lengkap dengan lokasi, tingkat prioritas, foto, dan tanda tangan pelapor dalam satu sistem.</div>
                        </div>
                    </div>
                    <div class="home-highlight-item">
                        <span class="home-highlight-icon" aria-hidden="true"><i class="bi bi-eye"></i></span>
                        <div>
                            <div class="fw-semibold mb-1">Terpantau Transparan</div>
                            <div class="small gt-muted">Pelapor dapat memantau status laporan mulai dari menunggu, diproses, ditolak dengan alasan, hingga selesai.</div>
                        </div>
                    </div>
                    <div class="home-highlight-item">
                        <span class="home-highlight-icon" aria-hidden="true"><i class="bi bi-tools"></i></span>
                        <div>
                            <div class="fw-semibold mb-1">Tertangani Terukur</div>
                            <div class="small gt-muted">Admin dan petugas dapat memprioritaskan laporan mendesak dan melampirkan bukti tindak lanjut secara langsung.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Alur Pengaduan (4 Langkah) -->
    <section id="panduan" class="glass-card-light p-4 p-md-5 mb-4" aria-labelledby="alur-title">
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="step-badge"><i class="bi bi-signpost-split" aria-hidden="true"></i></span>
            <h2 id="alur-title" class="step-title mb-0">Alur Pengaduan</h2>
        </div>

        <div class="row g-3">
            <?php
            $steps = [
                ['1', 'Kirim Laporan', 'Lengkapi identitas, lokasi gedung/lantai/ruangan, uraian keluhan, foto pendukung, dan tanda tangan.'],
                ['2', 'Tindak Lanjut Petugas', 'Petugas melakukan pemeriksaan lapangan, perbaikan, mendokumentasikan tindakan yang diambil atau memberi alasan jika ditolak.'],
                ['3', 'Verifikasi Admin', 'Admin memeriksa kelengkapan laporan dan meneruskannya ke Kepala Unit untuk disahkan.'],
                ['4', 'Selesai &amp; Terkonfirmasi', 'Status diperbarui menjadi selesai dan hasil penanganan dapat dilihat langsung di detail laporan.'],
            ];
            foreach ($steps as [$num, $judul, $ket]):
            ?>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="home-step-card">
                        <span class="step-badge mb-3"><?= $num ?></span>
                        <h3 class="h6 fw-bold mb-2"><?= $judul ?></h3>
                        <p class="small gt-muted mb-0" style="line-height: 1.6;"><?= $ket ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Kategori Fasilitas -->
    <section id="kategori" class="glass-card-light p-4 p-md-5 mb-4" aria-labelledby="kategori-title">
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="step-badge"><i class="bi bi-grid-1x2" aria-hidden="true"></i></span>
            <h2 id="kategori-title" class="step-title mb-0">Kategori yang Dapat Dilaporkan</h2>
        </div>

        <div class="row g-3">
            <?php
            $kategori = [
                ['bi-easel2', 'Ruang Kelas &amp; Furnitur', 'Meja, kursi, papan tulis, proyektor, pintu, jendela, dan perlengkapan belajar.'],
                ['bi-cpu', 'Laboratorium &amp; Perangkat', 'Komputer, instrumen praktikum, serta fasilitas pendukung kegiatan laboratorium.'],
                ['bi-lightning-charge', 'Listrik &amp; Pendingin (AC)', 'Stopkontak, lampu penerangan, instalasi listrik, maupun gangguan pendingin ruangan.'],
                ['bi-wifi', 'Jaringan Internet', 'Kendala koneksi Wi-Fi, akses jaringan lokal, atau titik akses yang tidak berfungsi.'],
                ['bi-droplet', 'Toilet &amp; Sanitasi', 'Saluran air, keran, kebocoran pipa, kebersihan toilet, dan fasilitas sanitasi.'],
                ['bi-building-exclamation', 'Struktur &amp; Lingkungan', 'Keramik retak, atap bocor, kerusakan jalan/taman, hingga masalah kebersihan area kampus.'],
            ];
            foreach ($kategori as [$ikon, $judul, $ket]):
            ?>
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="home-cat-card">
                        <span class="home-cat-icon" aria-hidden="true"><i class="bi <?= $ikon ?>"></i></span>
                        <h3 class="h6 fw-bold mb-1"><?= $judul ?></h3>
                        <p class="small gt-muted mb-0" style="line-height: 1.55;"><?= $ket ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Ajakan Akhir -->
    <section class="home-cta-card text-center" aria-label="Buat laporan baru">
        <h2 class="h4 fw-bold mb-2">Menemukan fasilitas kampus yang rusak?</h2>
        <p class="gt-muted mb-4 mx-auto" style="max-width: 520px;">
            Sampaikan laporan dalam beberapa menit agar kerusakan dapat segera tercatat dan ditangani oleh pihak terkait.
        </p>
        <a href="<?= base_url('user/lapor') ?>" class="btn btn-glass-primary">
            <i class="bi bi-megaphone me-2" aria-hidden="true"></i>Buat Laporan Sekarang
        </a>
    </section>
</div>
<?= $this->endSection() ?>