<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Laporan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .panel { border: 1px solid #ccc; padding: 6px; margin-bottom: 16px; border-radius: 6px; }
        .row-flex { display: flex; gap: 16px; flex-wrap: wrap; align-items: center; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .alert-err { background: #fde8e8; color: #9b1c1c; padding: 10px; margin-bottom: 12px; }
        .checkout-list { list-style: none; padding: 0; margin: 8px 0; }
        .checkout-list li { display: flex; justify-content: space-between; padding: 4px 0; border-bottom: 1px dashed #ddd; }
    </style>
</head>

<body>
    <nav>
        <a href="<?= base_url('beranda'); ?>">Beranda</a>
        <a href="<?= base_url('dashboard'); ?>">Dashboard</a>
    </nav>
    <h1>Export Laporan</h1>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert-err"><?= esc(session()->getFlashdata('error')); ?></div>
    <?php endif; ?>

    <!-- Opsi Ekspor Periode -->
    <div class="panel row-flex">
        <form action="<?= base_url('ekspor/mingguan'); ?>" method="get" class="row-flex">
            <strong>Mingguan (<?= esc($weeklyRange ?? ''); ?>):</strong>
            <label><input type="checkbox" name="dokumentasi" value="1"> + Dokumentasi (.zip)</label>
            <button type="submit">Ekspor Mingguan</button>
        </form>

        <form action="<?= base_url('ekspor/bulanan'); ?>" method="get" class="row-flex">
            <strong>Bulanan:</strong>
            <select name="bulan">
                <?php $months = $bulanTersedia ?: [$defaultMonth ?? date('Ym')]; ?>
                <?php foreach ($months as $ym): ?>
                    <option value="<?= esc($ym); ?>" <?= $ym === ($defaultMonth ?? '') ? 'selected' : ''; ?>>
                        <?= esc(substr($ym, 0, 4) . '-' . substr($ym, 4, 2)); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label><input type="checkbox" name="dokumentasi" value="1"> + Dokumentasi (.zip)</label>
            <button type="submit">Ekspor Bulanan</button>
        </form>
    </div>

    <!-- Form Checkout Laporan Pilihan -->
    <form id="formPilihan" action="<?= base_url('ekspor/pilihan'); ?>" method="post">
        <?= csrf_field(); ?>

        <div class="panel">
            <strong>Checkout Laporan Pilihan (<span id="selectedCount">0</span> dipilih)</strong>
            <ul id="checkoutList" class="checkout-list"></ul>
            <div class="row-flex">
                <button type="submit" name="mode" value="pdf">Ekspor Pilihan (PDF Only)</button>
                <button type="submit" name="mode" value="zip">Ekspor Pilihan (+ Dokumentasi .zip)</button>
                <button type="button" id="btnClear">Kosongkan Pilihan</button>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 40px;"><input type="checkbox" id="checkAll"></th>
                    <th>Nomor Laporan</th>
                    <th>Pelapor</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                    <th>Ekspor</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($laporanExportable as $exportable): ?>
                    <?php
                    $id          = (int) $exportable['id'];
                    $nomor       = (string) $exportable['nomor_laporan'];
                    $revisiBadge = $exportable['revisi_badge'] ?? null;
                    ?>
                    <tr>
                        <td>
                            <input type="checkbox"
                                class="row-check"
                                name="laporan_ids[]"
                                value="<?= $id; ?>"
                                data-nomor="<?= esc($nomor); ?>"
                                data-pelapor="<?= esc($exportable['nama_pelapor']); ?>">
                        </td>
                        <td><?= esc($nomor); ?></td>
                        <td><?= esc($exportable['nama_pelapor']); ?></td>
                        <td><?= esc($exportable['tanggal_laporan']); ?></td>
                        <td>
                            <?= esc($exportable['status']); ?>
                            <?php if ($revisiBadge !== null): ?>
                                (<?= esc($revisiBadge); ?>)
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= base_url('detail/' . $id); ?>">Detail</a>
                        </td>
                        <td>
                            <a href="<?= base_url('ekspor/' . $id); ?>" target="_blank">Preview PDF</a> |
                            <a href="<?= base_url('ekspor/' . $id . '?download=1'); ?>">Download PDF</a> |
                            <a href="<?= base_url('ekspor/dokumentasi/' . $id); ?>">ZIP + Dokumentasi</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </form>

    <script>
        const checks = Array.from(document.querySelectorAll('.row-check'));
        const checkAll = document.getElementById('checkAll');
        const listEl = document.getElementById('checkoutList');
        const countEl = document.getElementById('selectedCount');
        const btnClear = document.getElementById('btnClear');

        function renderCheckout() {
            const selected = checks.filter(c => c.checked);
            countEl.textContent = selected.length;
            listEl.innerHTML = '';

            selected.forEach(c => {
                const li = document.createElement('li');
                li.innerHTML = `<span><strong>${c.dataset.nomor}</strong> — ${c.dataset.pelapor}</span>`;
                const rm = document.createElement('button');
                rm.type = 'button';
                rm.textContent = 'Hapus';
                rm.onclick = () => {
                    c.checked = false;
                    renderCheckout();
                };
                li.appendChild(rm);
                listEl.appendChild(li);
            });

            checkAll.checked = checks.length > 0 && selected.length === checks.length;
        }

        checks.forEach(c => c.addEventListener('change', renderCheckout));
        checkAll.addEventListener('change', () => {
            checks.forEach(c => c.checked = checkAll.checked);
            renderCheckout();
        });
        btnClear.addEventListener('click', () => {
            checks.forEach(c => c.checked = false);
            renderCheckout();
        });
    </script>
</body>

</html>
