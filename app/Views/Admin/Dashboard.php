<?php

/**
 * @var string $username
 * @var array  $laporan
 * @var array  $initialRows
 * @var string $activeFilter
 */

$encrypter = \Config\Services::encrypter();
foreach ($initialRows as &$row) {
    $id = (int) ($row['id'] ?? 0);
    $row['ref_token'] = $id > 0 ? bin2hex($encrypter->encrypt((string) $id)) : '';
}
unset($row);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Admin</title>
</head>

<body>
    <nav>
        <a href="<?= base_url('beranda'); ?>">Beranda</a> |
        <a href="<?= base_url('admin/users'); ?>">Pengguna</a> |
        <a href="<?= base_url('admin/settings'); ?>">Konfigurasi</a> |
        <a href="<?= base_url('ekspor'); ?>">Ekspor</a> |
        <a href="<?= base_url('avatar/profil'); ?>">Profil</a> |
        <a href="<?= url_to('logout') ?>">Logout</a> |
    </nav>

    <h1>Dashboard Admin</h1>
    <p>Kelola laporan, user, dan konfigurasi sistem.</p>
    <p>Selamat datang, <?= esc($username); ?></p>

    <!-- Filter (sinkron dengan query ?filter= dan JS) -->
    <div>
        <a href="<?= base_url('admin/dashboard?filter=semua_laporan'); ?>"><button type="button" data-filter="semua_laporan">Semua Laporan</button></a>
        <button type="button" data-filter="gabungan">Menunggu + Revisi</button>
        <button type="button" data-filter="semua">Menunggu Pengesahan</button>
        <button type="button" data-filter="direvisi">Revisi</button>
        <button type="button" data-filter="hariIni">Hari Ini</button>
        <button type="button" data-filter="kemarin">Kemarin</button>
        <button type="button" data-filter="selesai">Selesai</button>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="glass-panel" style="padding:14px 20px; color:#fca5a5; border-color:rgba(248,113,113,0.45);">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif ?>

    <!-- Rekap Statistik Admin (tidak dibuang) -->
    <div class="total">
        <p>Laporan Masuk: <span><?= (int) $total; ?></span></p>
        <p>Menunggu: <span><?= (int) $totalMenunggu; ?></span></p>
        <p>Diproses: <span><?= (int) $totalDiproses; ?></span></p>
        <p>Tindak Lanjut: <span><?= (int) $totalTindakLanjut; ?></span></p>
        <p>Menunggu Pengesahan: <span><?= (int) $totalMenungguPengesahan; ?></span></p>
        <p>Selesai: <span><?= (int) $totalSelesai; ?></span></p>
        <p>Direvisi: <span><?= count($laporan['direvisi'] ?? []); ?></span></p>
        <p>Ditolak: <span><?= (int) $totalDitolak; ?></span></p>
    </div>

    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>Nomor Laporan</th>
                <th>Pelapor</th>
                <th>Objek</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="laporan-body">
            <?php foreach ($initialRows as $one): ?>
                <tr>
                    <td><?= esc($one['nomor_laporan']); ?></td>
                    <td><?= esc($one['nama_pelapor']); ?></td>
                    <td><?= esc($one['objek']); ?></td>
                    <td><?= esc($one['status_label']); ?></td>
                    <td>
                        <?php if ($one['has_jawaban_revisi']): ?>
                            <button type="button"
                                data-type="info"
                                data-open-modal="catatan-revisi"
                                data-catatan="<?= esc($one['catatan_revisi'], 'attr'); ?>"
                                data-jawaban="<?= esc($one['jawaban_revisi'], 'attr'); ?>"
                                data-tanggaljawab="<?= esc($one['tanggal_jawaban_revisi'], 'attr'); ?>">Revisi</button>
                        <?php endif; ?>
                        <form id="formBukaDetail" action="<?= base_url('keluhan/detail') ?>" method="post" style="margin:0;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="ref" id="detRefInput" value="<?= esc($one['ref_token'] ?? '', 'attr') ?>">
                            <button type="submit">
                                Detail
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div>
        <a href="<?= url_to('admin/users'); ?>">User Management</a> |
        <a href="<?= url_to('admin/settings'); ?>">System Configuration</a>
    </div>

    <dialog id="appModal">
        <div class="modal-box">
            <header class="modal-header">
                <h2 id="modalTitle">Modal</h2>
                <button type="button" id="closeModalBtn" aria-label="Tutup">✕</button>
            </header>

            <div id="modalInfoContainer" hidden>
                <div id="modalInfoBody"></div>
                <div class="modal-actions">
                    <button type="button" id="closeInfoBtn">Kembali</button>
                </div>
            </div>
        </div>
    </dialog>

    <template id="tpl-catatan-revisi" data-title="Detail Revisi">
        <p><b>Catatan Revisi: </b><span id="catatan"></span></p>
        <p><b>Jawaban Petugas: </b><span id="jawaban"></span></p>
        <p><b>Tanggal Dijawab: </b><span id="tglJwb"></span></p>
    </template>

    <script>
        const modal = document.getElementById("appModal");
        const modalTitle = document.getElementById("modalTitle");
        const closeModalBtn = document.getElementById("closeModalBtn");

        const modalInfoContainer = document.getElementById("modalInfoContainer");
        const modalInfoBody = document.getElementById("modalInfoBody");
        const closeInfoBtn = document.getElementById("closeInfoBtn");

        function openModalFromTrigger(trigger) {
            const key = trigger.dataset.openModal;
            const mode = trigger.dataset.type || "form";
            const template = document.getElementById(`tpl-${key}`);
            if (!template) return;

            modalTitle.textContent = template.dataset.title || "Informasi";
            const fragment = template.content.cloneNode(true);

            if (mode === "info") {
                modalInfoContainer.hidden = false;
                modalInfoBody.replaceChildren(fragment);

                document.getElementById("catatan").textContent = trigger.dataset.catatan ?? "";
                document.getElementById("jawaban").textContent = trigger.dataset.jawaban ?? "";
                document.getElementById("tglJwb").textContent = trigger.dataset.tanggaljawab ?? "";
            }
            if (!modal.open) modal.showModal();
        }

        document.addEventListener("click", (event) => {
            const trigger = event.target.closest("[data-open-modal]");
            if (!trigger) return;
            openModalFromTrigger(trigger);
        });

        closeModalBtn.addEventListener("click", () => modal.close());
        closeInfoBtn.addEventListener("click", () => modal.close());

        modal.addEventListener("click", (event) => {
            const box = modal.querySelector(".modal-box");
            if (!box) return;
            const rect = box.getBoundingClientRect();
            const outside = event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom;
            if (outside) modal.close();
        });

        const detailBaseUrl = <?= json_encode(base_url('admin/detail') . '/'); ?>;
        const dataLaporan = <?= json_encode($laporan, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
        const activeFilter = <?= json_encode($activeFilter ?? 'semua_laporan'); ?>;
        const tbody = document.getElementById("laporan-body");

        function escapeHtml(val) {
            return String(val ?? "")
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        function renderRows(rows) {
            if (!rows || rows.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5">Tidak ada laporan.</td></tr>';
                return;
            }

            tbody.innerHTML = rows.map((one) => {
                const detailUrl = `${detailBaseUrl}${encodeURIComponent(one.id)}`;
                const revisiBtn = one.has_jawaban_revisi ?
                    `<button type="button" data-type="info" data-open-modal="catatan-revisi" ` +
                    `data-catatan="${escapeHtml(one.catatan_revisi)}" ` +
                    `data-jawaban="${escapeHtml(one.jawaban_revisi)}" ` +
                    `data-tanggaljawab="${escapeHtml(one.tanggal_jawaban_revisi)}">Revisi</button> ` :
                    "";

                return `
                    <tr>
                        <td>${escapeHtml(one.nomor_laporan)}</td>
                        <td>${escapeHtml(one.nama_pelapor)}</td>
                        <td>${escapeHtml(one.objek)}</td>
                        <td>${escapeHtml(one.status_label)}</td>
                        <td>${revisiBtn}
                        <form class="form-buka-detail" action="<?= base_url('keluhan/detail') ?>" method="post" style="margin:0;">
    <?= csrf_field() ?>
    <input type="hidden" name="ref" value="${escapeHtml(one.ref_token || '')}">
    <button type="submit">Detail</button>
</form>
                        </td>
                    </tr>
                `;
            }).join("");
        }

        document.querySelectorAll("button[data-filter]").forEach((btn) => {
            btn.addEventListener("click", () => {
                const key = btn.dataset.filter;
                const url = new URL(window.location.href);
                url.searchParams.set("filter", key);
                window.history.replaceState({}, "", url);
                renderRows(dataLaporan[key] || []);
            });
        });

        if (activeFilter && dataLaporan[activeFilter]) {
            renderRows(dataLaporan[activeFilter]);
        }
    </script>
</body>

</html>