<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Kepala Unit</title>
</head>

<body>
    <nav>
        <a href="<?= base_url('beranda'); ?>">Beranda</a>
        <a href="<?= base_url('kepalaunit/pengesahan'); ?>">Pengesahan</a>
        <a href="<?= base_url('kepalaunit/pengaturan'); ?>">Pengaturan</a>
        <a href="<?= url_to('logout') ?>">Logout</a>
    </nav>

    <h1>Dashboard Kepala Unit</h1>
    <p>Selamat datang <?= esc(user()->username); ?></p>

    <button type="button" data-filter="gabungan">Semua + Revisi</button>
    <button type="button" data-filter="semua">Menunggu Saja</button>
    <button type="button" data-filter="direvisi">Revisi</button>
    <button type="button" data-filter="hariIni">Hari Ini</button>
    <button type="button" data-filter="kemarin">Kemarin</button>

    <div class="total">
        <p>Jumlah laporan yang belum disahkan</p>
        <span><?= count($laporan['semua']); ?> <span>Laporan</span></span>
        <p>Jumlah laporan yang telah selesai disahkan</p>
        <span><?= count($laporan['selesai']); ?> <span>Laporan</span></span>
        <p>Jumlah laporan yang direvisi</p>
        <span><?= count($laporan['direvisi']); ?> <span>Laporan</span></span>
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
                        <?php if (! $one['is_revisi']): ?>
                            <a href="<?= base_url('kepalaunit/detail/' . $one['id']); ?>">Sahkan</a>
                        <?php elseif ($one['has_jawaban_revisi']): ?>
                            <button type="button"
                                data-type="info"
                                data-open-modal="catatan-revisi"
                                data-catatan="<?= esc($one['catatan_revisi'], 'attr'); ?>"
                                data-jawaban="<?= esc($one['jawaban_revisi'], 'attr'); ?>"
                                data-tanggaljawab="<?= esc($one['tanggal_jawaban_revisi'], 'attr'); ?>">Revisi</button>
                        <?php endif; ?>
                        <a href="<?= base_url('kepalaunit/detail/' . $one['id']); ?>">Detail</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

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
            console.log(mode);
            console.log(trigger);
            const template = document.getElementById(`tpl-${key}`);

            if (!template) {
                console.warn(`Template "tpl-${key}" tidak ditemukan`);
                return;
            }

            modalTitle.textContent = template.dataset.title || "Informasi";
            const fragment = template.content.cloneNode(true);

            fragment.querySelectorAll("[data-bind-form]").forEach((el) => {
                const prop = el.dataset.bindForm;
                if (trigger.dataset[prop] !== undefined) {
                    el.value = trigger.dataset[prop];
                    console.log(el.value);
                }
            });


            if (mode === "info") {
                modalInfoContainer.hidden = false;
                modalInfoBody.replaceChildren(fragment);

                const catatan = document.getElementById('catatan');
                const jawaban = document.getElementById('jawaban');
                const tglJawab = document.getElementById('tglJwb');

                catatan.textContent = trigger.dataset.catatan ?? '';
                jawaban.textContent = trigger.dataset.jawaban ?? '';
                tglJawab.textContent = trigger.dataset.tanggaljawab ?? '';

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

        closeModalBtn.addEventListener("click", () => modal.close());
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
        
        const detailBaseUrl = <?= json_encode(base_url('kepalaunit/detail') . '/'); ?>;
        const dataLaporan = <?= json_encode($laporan, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
        dataLaporan.gabungan = mergeUniqueById(dataLaporan.semua || [], dataLaporan.direvisi || []);

        const tbody = document.getElementById('laporan-body');

        function mergeUniqueById(primary, secondary) {
            const map = new Map();
            [...primary, ...secondary].forEach((row) => {
                if (!map.has(row.id)) map.set(row.id, row);
            });
            return Array.from(map.values());
        }

        function escapeHtml(val) {
            return String(val ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function renderRows(rows) {
            if (!rows || rows.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5">Tidak ada laporan.</td></tr>';
                return;
            }

            tbody.innerHTML = rows.map((one) => {
                const detailUrl = `${detailBaseUrl}${encodeURIComponent(one.id)}`;
                const sahkanBtn = !one.is_revisi ?
                    `<a href="${detailUrl}">Sahkan</a> ` :
                    '';
                const revisiBtn = one.has_jawaban_revisi ?
                    `<button type="button" data-type="info" data-open-modal="catatan-revisi" ` +
                    `data-catatan="${escapeHtml(one.catatan_revisi)}" ` +
                    `data-jawaban="${escapeHtml(one.jawaban_revisi)}" ` +
                    `data-tanggaljawab="${escapeHtml(one.tanggal_jawaban_revisi)}">Revisi</button> ` :
                    '';

                return `
                <tr>
                    <td>${escapeHtml(one.nomor_laporan)}</td>
                    <td>${escapeHtml(one.nama_pelapor)}</td>
                    <td>${escapeHtml(one.objek)}</td>
                    <td>${escapeHtml(one.status_label)}</td>
                    <td>${sahkanBtn}${revisiBtn}<a href="${detailUrl}">Detail</a></td>
                </tr>
            `;
            }).join('');
        }

        document.querySelectorAll('button[data-filter]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const key = btn.dataset.filter;
                renderRows(dataLaporan[key] || []);
            });
        });
    </script>
</body>

</html>