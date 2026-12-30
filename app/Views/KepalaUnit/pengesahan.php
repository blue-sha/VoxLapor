<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengesahan</title>
</head>

<body>
    <nav>
        <a href="<?= base_url('beranda'); ?>">Beranda</a>
        <a href="<?= base_url('dashboard'); ?>">Dashboard</a>
        <a href="<?= base_url('kepalaunit/pengesahan'); ?>">Pengesahan</a>
        <a href="<?= base_url('kepalaunit/pengaturan'); ?>">Pengaturan</a>
        <a href="<?= base_url('ekspor'); ?>">Ekspor</a>
    </nav>

    <h1>Pengesahan Laporan</h1>
    <table border="1" cellpadding=5>
        <tr>
            <th colspan="5">Daftar Laporan yang telah Disahkan</th>
        </tr>
        <tr>
            <th>Nomor Laporan</th>
            <th>Pelapor</th>
            <th>Objek</th>
            <th>Tanggal Disahkan</th>
            <th></th>
        </tr>
        <?php foreach ($selesai as $one): ?>
            <tr>
                <td><?= $one['laporan']['nomor_laporan'] ?? '-'; ?></td>
                <td><?= $one['laporan']['nama_pelapor'] ?? '-'; ?></td>
                <td><?= $one['laporan']['objek'] ?? '-'; ?></td>
                <td><?= $one['pengesahan'][2]['tanggal'] ?? '-'; ?></td>
                <td>
                    <button type="button"
                        class="btn-buka-detail"
                        data-ref="<?= esc($one['laporan']['ref_token'] ?? '', 'attr'); ?>">
                        Detail
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <table border="1" cellpadding="5">
        <thead>
            <th colspan=5>Daftar Laporan Yang Belum Disahkan</th>
        </thead>
        <tr>
        <tr>
            <th>Nomor Laporan</th>
            <th>Pelapor</th>
            <th>Objek</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        </tr>
        <tbody id="laporan-body">
            <?php foreach ($menungguPengesahan as $one): ?>
                <tr>
                    <td><?= esc($one['laporan']['nomor_laporan']); ?></td>
                    <td><?= esc($one['laporan']['nama_pelapor']); ?></td>
                    <td><?= esc($one['laporan']['objek']); ?></td>
                    <td><?= esc($one['laporan']['status']); ?></td>
                    <td>
                        <button type="button"
                            class="btn-buka-detail"
                            data-ref="<?= esc($one['laporan']['ref_token'] ?? '', 'attr'); ?>">
                            Sahkan
                        </button>
                        <button type="button"
                            class="btn-buka-detail"
                            data-ref="<?= esc($one['laporan']['ref_token'] ?? '', 'attr'); ?>">
                            Detail
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <table border="1" cellpadding=5>
        <thead>
            <th colspan="5">Daftar Laporan Direvisi</th>
        </thead>
        <tr>
            <th>Nomor Laporan</th>
            <th>Pelapor</th>
            <th>Objek</th>
            <th>Status Revisi</th>
            <th>Detail</th>
        </tr>
        <tbody>
            <?php foreach ($direvisi as $one): ?>
                <tr>
                    <td><?= $one['laporan']['nomor_laporan']; ?></td>
                    <td><?= $one['laporan']['nama_pelapor']; ?></td>
                    <td><?= $one['laporan']['objek']; ?></td>
                    <td><?= $one['tanggapan']['status_revisi']; ?></td>
                    <td>
                        <?php if (! empty($one['tanggapan']['jawaban_revisi'])): ?>
                            <button type="button"
                                data-type="info"
                                data-open-modal="catatan-revisi"
                                data-catatan="<?= $one['tanggapan']['catatan_revisi']; ?>"
                                data-jawaban="<?= $one['tanggapan']['jawaban_revisi']; ?>"
                                data-tanggaljawab="<?= $one['tanggapan']['tanggal_jawaban_revisi']; ?>">Revisi</button>
                        <?php endif; ?>
                        <button type="button"
                            class="btn-buka-detail"
                            data-ref="<?= esc($one['laporan']['ref_token'] ?? '', 'attr'); ?>">
                            Detail
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <form id="formBukaDetail" action="<?= base_url('keluhan/detail'); ?>" method="post" style="display:none;">
        <?= csrf_field(); ?>
        <input type="hidden" name="ref" id="detRefInput" value="">
    </form>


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
        const formDetail = document.getElementById('formBukaDetail');
        const detRefInput = document.getElementById('detRefInput');

        document.addEventListener('click', (event) => {
            const btn = event.target.closest('.btn-buka-detail');
            if (!btn) return;

            const ref = btn.dataset.ref || '';
            if (!ref) return;

            detRefInput.value = ref;
            formDetail.submit();
        });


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
    </script>
</body>

</html>