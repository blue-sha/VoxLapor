<?php
$hasRevisi = ! empty($tanggapan['catatan_revisi']);
$isProsesRevisi = false;
$pernahDirevisi = false;
if ($hasRevisi) {
    $isProsesRevisi = ! empty($tanggapan['jawaban_revisi'] && $tanggapan['status_revisi'] && $tanggapan['tanggal_jawaban_revisi']);
    $pernahDirevisi = ! empty($tanggapan['catatan_revisi'] && $tanggapan['jawaban_revisi'] && $tanggapan['tanggal_jawaban_revisi'] && $tanggapan['status_revisi']) && $tanggapan['status_revisi'] === 'selesai';
}

$encrypter = \Config\Services::encrypter();
$id = (int) ($laporan['id'] ?? 0);
$laporan['ref_token'] = $id > 0 ? bin2hex($encrypter->encrypt((string) $id)) : '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan</title>
    <style>
        .signature-canvas {
            display: block;
            max-width: 100%;
            touch-action: none;
            background: #fff;
        }
    </style>
</head>

<body>
    <nav>
        <a href="<?= base_url('beranda'); ?>">Beranda</a>
        <a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a>
        <a href="<?= base_url('admin/users'); ?>">Pengguna</a>
        <a href="<?= base_url('admin/settings'); ?>">Konfigurasi</a>
        <a href="<?= base_url('ekspor'); ?>">Ekspor</a>
    </nav>
    <button>
        <?php $backUrl = previous_url() ?: base_url('beranda'); ?>
        <a href="<?= esc($backUrl); ?>">Kembali</a>
    </button>
    <h1>Detail Laporan <?= esc($laporan['nama_pelapor'] ?? ''); ?></h1>

    <div>
        <h2>Detail Laporan</h2>
        <p><b>Nomor Laporan</b> <?= esc($laporan['nomor_laporan'] ?? ''); ?></p>
        <p><b>Waktu Pengaduan</b> <?= esc($laporan['tanggal_laporan'] ?? ''); ?></p>
        <p><b>Objek Aduan</b> <?= esc($laporan['objek'] ?? ''); ?></p>
    </div>

    <div>
        <h2>Identitas Pelapor</h2>
        <p><b><?= esc($laporan['nama_pelapor'] ?? ''); ?></b></p>
        <p><?= esc($laporan['kontak'] ?? ''); ?></p>
        <p><?= esc($laporan['no_identitas'] ?? ''); ?></p>
        <p><?= esc($laporan['jabatan'] ?? ''); ?></p>
    </div>

    <div>
        <h2>Informasi Lokasi</h2>
        <p><b>Gedung</b> <?= esc($laporan['gedung'] ?? ''); ?></p>
        <p><b>Lantai</b> <?= esc($laporan['lantai'] ?? ''); ?></p>
        <p><b>Ruangan</b> <?= esc($laporan['ruangan'] ?? ''); ?></p>
        <p><b>Tanggal Ditemukan</b> <?= esc($laporan['tanggal_ditemukan'] ?? ''); ?></p>
    </div>

    <div>
        <h2>Uraian Keluhan</h2>
        <p><?= esc($laporan['keluhan'] ?? ''); ?></p>
    </div>

    <div>
        <h2>Dampak Yang Ditimbulkan</h2>
        <p><b><?= esc($laporan['dampak'] ?? ''); ?></b></p>
        <p>Tingkat Prioritas <b><?= esc($laporan['prioritas'] ?? ''); ?></b></p>
    </div>

    <div>
        <h2>Dokumentasi</h2>
        <?php foreach ($laporanFoto as $foto): ?>
            <img src="<?= esc(base_url($foto['file_path'])); ?>" alt="Foto Dokumentasi" style="max-width: 5rem;">
        <?php endforeach; ?>
    </div>

    <div>
        <h2>Tanda Tangan Pelapor</h2>
        <?php if (! empty($laporan['tanda_tangan'])): ?>
            <img src="<?= esc(base_url('uploads/tanda_tangan/pelapor/' . $laporan['tanda_tangan'])); ?>" alt="Tanda tangan pelapor">
        <?php else: ?>
            <p>Tidak ada tanda tangan</p>
        <?php endif; ?>
    </div>

    <div>
        <?php $statusTanggapan = $tanggapan['status_penanganan'] ?? null; ?>
        <?php if (($laporan['status'] ?? '') === 'menunggu pengesahan'): ?>
            <?php if ($isProsesRevisi || $hasRevisi): ?>
                <button type="button" data-open-modal="catatan-revisi" data-type="info">Revisi</button>
            <?php endif; ?>
            <button type="button" data-open-modal="tanggap" data-type="info">Lihat Tanggapan Petugas</button>
        <?php elseif (($laporan['status'] ?? '') === 'tindak lanjut' || $statusTanggapan === 'dalam proses'): ?>
            <?php if ($isProsesRevisi || $hasRevisi || $pernahDirevisi): ?>
                <button type="button" data-open-modal="catatan-revisi" data-type="info">Revisi</button>
            <?php endif; ?>
            <button type="button" data-open-modal="tanggap" data-type="info">Lihat Tanggapan Petugas</button>
        <?php elseif (($laporan['status'] ?? '') === 'selesai'): ?>
            <button type="button" data-open-modal="pengesahan" data-type="info">Lihat Pengesahan</button>
            <?php if ($pernahDirevisi): ?>
                <button type="button" data-open-modal="catatan-revisi" data-type="info">Riwayat Revisi</button>
            <?php endif; ?>
            <button type="button" data-open-modal="tanggap" data-type="info">Lihat Tanggapan Petugas</button>
            <button type="button"
                class="btn-ekspor-ref"
                data-action="preview"
                data-ref="<?= esc($laporan['ref_token'] ?? '', 'attr'); ?>">
                Ekspor
            </button>
        <?php elseif (($laporan['status'] ?? '') === 'ditolak'): ?>
            <button type="button" data-open-modal="alasan-ditolak" data-type="info">Lihat Alasan Penolakan</button>
        <?php else: ?>
            <button type="button" disabled>Belum ada tanggapan</button>
        <?php endif; ?>
    </div>

    <dialog id="appModal">
        <div class="modal-box">
            <header class="modal-header">
                <h2 id="modalTitle">Modal</h2>
                <button type="button" id="closeModalBtn" aria-label="Tutup">✕</button>
            </header>

            <form id="modalForm" hidden>
                <?= csrf_field() ?>
                <div id="modalBody"></div>
                <div class="modal-actions" id="formActions">
                    <button type="button" id="cancelBtn">Batal</button>
                    <button type="reset" id="resetBtn">Reset</button>
                    <button type="submit" id="submitBtn">Simpan</button>
                </div>
            </form>

            <div id="modalInfoContainer" hidden>
                <div id="modalInfoBody"></div>
                <div class="modal-actions">
                    <button type="button" id="closeInfoBtn">Kembali</button>
                </div>
            </div>
        </div>
    </dialog>

    <template id="tpl-tanggap" data-title="Tanggapan Petugas">
        <?php if (($laporan['status'] ?? '') !== 'ditolak'): ?>
            <p><b>Status Penanganan:</b> <?= esc($tanggapan['status_penanganan'] ?? '-'); ?></p>
            <p><b>Hasil Pemeriksaan:</b> <?= esc($tanggapan['hasil_pemeriksaan'] ?? '-'); ?></p>
            <p><b>Tindakan Yang Dilakukan: </b><?= esc($tanggapan['tindakan_dilakukan'] ?? '-'); ?></p>
            <?php if (! empty($tanggapan['tanda_tangan'])): ?>
                <img src="<?= esc(base_url('uploads/tanda_tangan/petugas/' . $tanggapan['tanda_tangan'])); ?>" alt="Tanda tangan petugas">
            <?php else: ?>
                <p>Tidak ada tanda tangan petugas</p>
            <?php endif; ?>
            <p>Tanggal Pemeriksaan: <?= esc($tanggapan['tanggal_pemeriksaan'] ?? '-'); ?></p>
            <p>Petugas: <?= esc($laporan['petugas_nama_lengkap'] ?? '-'); ?></p>
            <?php foreach ($tanggapanFoto as $tFoto): ?>
                <img src="<?= esc(base_url($tFoto['file_path'])); ?>" alt="Foto Dokumentasi Petugas" style="max-width: 5rem;">
            <?php endforeach; ?>
        <?php else: ?>
            <p><b><?= esc($laporan['status'] ?? ''); ?></b></p>
            <p><b>Hasil Analisis Petugas: </b><?= esc($laporan['alasan_ditolak'] ?? '-'); ?></p>
            <p>Tanggal Pemeriksaan: <?= esc($laporan['updated_at'] ?? '-'); ?></p>
            <p>Petugas: <?= esc($laporan['petugas_nama_lengkap'] ?? '-'); ?></p>
        <?php endif; ?>
        <br>
    </template>

    <template id="tpl-pengesahan" data-title="Hasil Pengesahan">
        <?php foreach ($pengesahan as $role): ?>
            <p><b>Pihak: </b><?= $role['pihak_role']; ?></p>
            <?php if (! empty($role['jabatan'])): ?>
                <p><b>Jabatan: </b><?= $role['jabatan']; ?></p>
            <?php endif; ?>
            <p><b>Nama: </b><?= $role['nama']; ?></p>
            <p><b>Tanggal: </b><?= $role['tanggal']; ?></p>
            <p><b>Tanda Tangan: </b></p>
            <?php if (! empty($role['tanda_tangan'])): ?>
                <img src="<?= esc(base_url('uploads/tanda_tangan/' . $role['pihak_role'] . '/' . $role['tanda_tangan'])); ?>" alt="Tanda tangan pihak">
                <span>Sudah Terisi</span>
            <?php else: ?>
                <span>Tanda tangan diisi manual</span>
            <?php endif; ?>
        <?php endforeach; ?>
    </template>

    <template id="tpl-catatan-revisi" data-title="Detail Revisi">
        <p><b>Catatan Revisi: </b> <?= $tanggapan['catatan_revisi'] ?? 'Belum ada catatan'; ?></p>
        <p><b>Jawaban Petugas: </b><?= $tanggapan['jawaban_revisi'] ?? 'Belum ada jawaban dari petugas'; ?></p>
        <p><b>Tanggal Dijawab: </b><?= $tanggapan['tanggal_jawaban_revisi'] ?? '-'; ?></p>
    </template>

    <template id="tpl-alasan-ditolak" data-title="Alasan Penolakan">
        <p><b>Status:</b> <?= esc($laporan['status'] ?? 'ditolak'); ?></p>
        <p><b>Alasan Penolakan:</b> <?= esc($laporan['alasan_ditolak'] ?? 'Tidak ada alasan penolakan.'); ?></p>
        <p><b>Tanggal Diperbarui:</b> <?= esc($laporan['updated_at'] ?? '-'); ?></p>
    </template>

    <form id="formEksporRef" action="<?= base_url('ekspor/buka'); ?>" method="post" target="_blank" style="display:none;">
        <?= csrf_field(); ?>
        <input type="hidden" name="ref" id="expRefInput" value="">
        <input type="hidden" name="action" id="expActionInput" value="preview">
    </form>

    <script>
        const modal = document.getElementById("appModal");
        const modalTitle = document.getElementById("modalTitle");
        const modalForm = document.getElementById("modalForm");
        const modalBody = document.getElementById("modalBody");
        const submitBtn = document.getElementById("submitBtn");
        const cancelBtn = document.getElementById("cancelBtn");
        const closeModalBtn = document.getElementById("closeModalBtn");

        const modalInfoContainer = document.getElementById("modalInfoContainer");
        const modalInfoBody = document.getElementById("modalInfoBody");
        const closeInfoBtn = document.getElementById("closeInfoBtn");
        const resetBtn = document.getElementById("resetBtn");
        const formEksporRef = document.getElementById('formEksporRef');
        const expRefInput = document.getElementById('expRefInput');
        const expActionInput = document.getElementById('expActionInput');

        document.addEventListener('click', (event) => {
            const btn = event.target.closest('.btn-ekspor-ref');
            if (!btn) return;

            const ref = btn.dataset.ref || '';
            if (!ref) return;

            const action = btn.dataset.action || 'preview';
            expRefInput.value = ref;
            expActionInput.value = action;
            // Preview PDF cocok di tab baru; download/zip bisa pakai _self
            formEksporRef.target = action === 'preview' ? '_blank' : '_self';
            formEksporRef.submit();
        });

        function initSignaturePad(container) {
            const canvas = container.querySelector("#ttd");
            const input = container.querySelector("#ttdData");
            const clearBtn = container.querySelector("#clearSignature");

            if (!canvas || !input) return null;

            const ctx = canvas.getContext("2d");
            ctx.strokeStyle = "black";
            ctx.lineWidth = 3;
            ctx.lineCap = "round";
            ctx.lineJoin = "round";

            let drawing = false;
            let hasStroke = false;

            function getPos(event) {
                const rect = canvas.getBoundingClientRect();
                return {
                    x: (event.clientX - rect.left) * (canvas.width / rect.width),
                    y: (event.clientY - rect.top) * (canvas.height / rect.height),
                };
            }

            canvas.addEventListener("pointerdown", (event) => {
                drawing = true;
                hasStroke = true;
                canvas.setPointerCapture(event.pointerId);
                const pos = getPos(event);
                ctx.beginPath();
                ctx.moveTo(pos.x, pos.y);
            });

            canvas.addEventListener("pointermove", (event) => {
                if (!drawing) return;
                const pos = getPos(event);
                ctx.lineTo(pos.x, pos.y);
                ctx.stroke();
            });

            const stopDrawing = () => {
                drawing = false;
            };

            canvas.addEventListener("pointerup", stopDrawing);
            canvas.addEventListener("pointercancel", stopDrawing);

            clearBtn?.addEventListener("click", () => {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                input.value = "";
                hasStroke = false;
            });

            return {
                exportToInput() {
                    input.value = hasStroke ? canvas.toDataURL("image/png") : "";
                },
                reset() {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    input.value = "";
                    hasStroke = false;
                },
            };
        }

        function openModalFromTrigger(trigger) {
            const key = trigger.dataset.openModal;
            const mode = trigger.dataset.type || "form";
            const template = document.getElementById(`tpl-${key}`);

            if (!template) {
                console.warn(`Template "tpl-${key}" tidak ditemukan`);
                return;
            }

            modalTitle.textContent = template.dataset.title || "Informasi";
            const fragment = template.content.cloneNode(true);
            activeSignature = null;

            if (mode === "info") {
                modalForm.hidden = true;
                modalInfoContainer.hidden = false;
                modalInfoBody.replaceChildren(fragment);
            }

            if (!modal.open) {
                modal.showModal();
            }
        }

        document.addEventListener("click", (event) => {
            const trigger = event.target.closest("[data-open-modal]");
            if (!trigger) return;
            openModalFromTrigger(trigger);
        });

        modalForm.addEventListener("submit", () => {
            if (activeSignature) {
                activeSignature.exportToInput();
            }
        });

        modalForm.addEventListener("reset", () => {
            if (activeSignature) {
                activeSignature.reset();
            }
        });

        closeModalBtn.addEventListener("click", () => modal.close());
        cancelBtn.addEventListener("click", () => modal.close());
        closeInfoBtn.addEventListener("click", () => modal.close());

        modal.addEventListener("click", (event) => {
            const box = modal.querySelector(".modal-box");
            if (!box) return;
            const rect = box.getBoundingClientRect();
            const outside =
                event.clientX < rect.left ||
                event.clientX > rect.right ||
                event.clientY < rect.top ||
                event.clientY > rect.bottom;

            if (outside) modal.close();
        });
    </script>
</body>

</html>