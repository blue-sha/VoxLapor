<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Lokasi &amp; Koordinat Sarpras - VoxLapor</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            margin: 1.5rem;
            line-height: 1.5;
            color: #111827;
            background: #f8fafc;
        }

        nav {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        nav a {
            color: #1d4ed8;
            text-decoration: none;
            font-weight: 600;
        }

        .card {
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            padding: 1.15rem;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-bottom: 1rem;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
        }

        .layout {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            gap: 1rem;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.8rem;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        .field input,
        .field textarea,
        .field select,
        .toolbar select {
            padding: 0.5rem 0.65rem;
            border: 1px solid #9ca3af;
            border-radius: 6px;
            font: inherit;
            background: #fff;
        }

        #adminMap {
            width: 100%;
            height: 390px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
        }

        .map-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            flex-wrap: wrap;
        }

        .map-actions {
            display: flex;
            gap: 0.4rem;
            flex-wrap: wrap;
        }

        .actions {
            display: flex;
            gap: 0.6rem;
            flex-wrap: wrap;
            margin-top: 1rem;
        }

        button {
            padding: 0.5rem 0.85rem;
            border-radius: 6px;
            border: 1px solid #374151;
            background: #111827;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }

        button.secondary {
            background: #fff;
            color: #111827;
        }

        button.danger {
            background: #dc2626;
            border-color: #b91c1c;
            color: #fff;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .badge.idle {
            background: #e5e7eb;
            color: #374151;
        }

        .badge.dirty {
            background: #fef3c7;
            color: #92400e;
        }

        .badge.saving {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .badge.saved {
            background: #d1fae5;
            color: #065f46;
        }

        .badge.error {
            background: #fee2e2;
            color: #991b1b;
        }

        .flash {
            animation: pulse 0.9s ease;
        }

        .hint {
            margin-top: 0.45rem;
            font-size: 0.83rem;
            color: #4b5563;
        }

        dialog {
            border: 1px solid #d1d5db;
            border-radius: 10px;
            padding: 1.15rem;
            width: min(92vw, 560px);
        }

        dialog::backdrop {
            background: rgba(15, 23, 42, 0.55);
        }

        .leaflet-tooltip.lokasi-hover-tip {
            background: rgba(15, 23, 42, 0.94);
            color: #f8fafc;
            border: 1px solid #f59e0b;
            border-radius: 8px;
            padding: 6px 10px;
            font-size: 0.8rem;
            line-height: 1.35;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.22);
            white-space: nowrap;
        }

        .leaflet-tooltip.lokasi-hover-tip::before {
            border-top-color: #f59e0b;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.55);
            }

            100% {
                box-shadow: 0 0 0 12px rgba(16, 185, 129, 0);
            }
        }

        @media (max-width: 920px) {

            .layout,
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <nav>
        <a href="<?= base_url('beranda'); ?>">Beranda</a>
        <a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a>
        <a href="<?= base_url('admin/users'); ?>">Pengguna</a>
        <a href="<?= base_url('ekspor'); ?>">Ekspor</a>
    </nav>
    <nav>
        <a href="<?= base_url('admin/settings'); ?>">Konfigurasi Input Form</a>
        <a href="<?= base_url('admin/settings/lokasi'); ?>">Konfigurasi Lokasi SarPra</a>
    </nav>

    <div class="card" id="lokasiCard">
        <div class="toolbar">
            <div style="display:flex;align-items:center;gap:0.6rem;flex-wrap:wrap;">
                <label for="lokasiSelect"><strong>Lokasi:</strong></label>
                <select id="lokasiSelect" style="min-width:290px;"></select>
                <button type="button" id="openCreateBtn">+ Tambah Lokasi</button>
                <button type="button" class="danger" id="deleteLokasiBtn">Hapus Lokasi</button>
            </div>
            <div style="display:flex;align-items:center;gap:0.6rem;flex-wrap:wrap;">
                <span id="coordCounter" style="font-size:0.84rem;color:#374151;font-weight:600;"></span>
                <span id="saveBadge" class="badge idle">Siap</span>
                <span id="saveMeta" style="font-size:0.85rem;color:#4b5563;"></span>
            </div>
        </div>

        <div class="layout">
            <form id="lokasiForm" action="<?= base_url('admin/settings/lokasi/save'); ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="lokasi_id" id="lokasiId">

                <div class="grid">
                    <div class="field">
                        <label for="namaLokasi"><strong>Nama Lokasi</strong></label>
                        <input type="text" name="nama_lokasi" id="namaLokasi" required>
                    </div>
                    <div class="field">
                        <label for="tipeLokasi"><strong>Tipe Lokasi</strong></label>
                        <select name="tipe_lokasi" id="tipeLokasi" required>
                            <?php foreach ($tipeLokasiOptions as $opt): ?>
                                <option value="<?= esc($opt); ?>"><?= esc($opt); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="fungsiLokasi"><strong>Fungsi Lokasi</strong></label>
                        <input type="text" name="fungsi_lokasi" id="fungsiLokasi" required>
                    </div>
                    <div class="field">
                        <label for="jumlahLantai"><strong>Jumlah Lantai</strong></label>
                        <input type="text" name="jumlah_lantai" id="jumlahLantai" required>
                    </div>
                    <div class="field">
                        <label for="latitude"><strong>Latitude</strong></label>
                        <input type="number" step="0.0000001" min="-90" max="90" name="latitude" id="latitude" placeholder="-6.8723500">
                    </div>
                    <div class="field">
                        <label for="longitude"><strong>Longitude</strong></label>
                        <input type="number" step="0.0000001" min="-180" max="180" name="longitude" id="longitude" placeholder="107.5740500">
                    </div>
                    <div class="field full">
                        <label for="ruanganSingkat"><strong>Ruangan Singkat</strong></label>
                        <textarea name="ruangan_singkat" id="ruanganSingkat" rows="4"></textarea>
                    </div>
                </div>

                <div class="actions">
                    <button type="button" class="secondary" id="resetBtn">Reset</button>
                    <button type="submit" id="saveBtn">Simpan Lokasi &amp; Koordinat</button>
                </div>
            </form>

            <div>
                <div class="map-bar">
                    <strong>Peta Semua Titik</strong>
                    <div class="map-actions">
                        <button type="button" class="secondary" id="showAllPointsBtn">Lihat Semua Titik</button>
                        <button type="button" class="secondary" id="placeAtCenterBtn">Pasang di Tengah Peta</button>
                        <button type="button" class="secondary" id="saveCoordBtn">Simpan Koordinat Saja</button>
                    </div>
                </div>
                <div id="adminMap"></div>
                <div class="hint" id="mapHint">Klik marker untuk pindah lokasi, drag marker untuk menggeser, atau klik peta untuk memindahkan titik aktif.</div>
            </div>
        </div>
    </div>

    <dialog id="createDialog">
        <form id="createLokasiForm" method="post">
            <h3 style="margin-top:0;">Tambah Lokasi Baru (Parent)</h3>
            <div class="grid">
                <div class="field full">
                    <label for="newNama"><strong>Nama Lokasi</strong></label>
                    <input type="text" name="nama_lokasi" id="newNama" required placeholder="Contoh: Gedung G">
                </div>
                <div class="field">
                    <label for="newTipe"><strong>Tipe Lokasi</strong></label>
                    <select name="tipe_lokasi" id="newTipe" required>
                        <?php foreach ($tipeLokasiOptions as $opt): ?>
                            <option value="<?= esc($opt); ?>"><?= esc($opt); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="newLantai"><strong>Jumlah Lantai</strong></label>
                    <input type="text" name="jumlah_lantai" id="newLantai" value="1" required>
                </div>
                <div class="field full">
                    <label for="newFungsi"><strong>Fungsi Lokasi</strong></label>
                    <input type="text" name="fungsi_lokasi" id="newFungsi" required placeholder="Contoh: Ruang kuliah & lab">
                </div>
                <div class="field">
                    <label for="newLat"><strong>Latitude (opsional)</strong></label>
                    <input type="number" step="0.0000001" min="-90" max="90" name="latitude" id="newLat" placeholder="-6.8723500">
                </div>
                <div class="field">
                    <label for="newLng"><strong>Longitude (opsional)</strong></label>
                    <input type="number" step="0.0000001" min="-180" max="180" name="longitude" id="newLng" placeholder="107.5740500">
                </div>
                <div class="field full">
                    <label for="newRuangan"><strong>Ruangan Singkat</strong></label>
                    <textarea name="ruangan_singkat" id="newRuangan" rows="3" placeholder="Daftar ruangan singkat"></textarea>
                </div>
            </div>
            <div class="actions" style="justify-content:flex-end;">
                <button type="button" class="secondary" id="closeCreateBtn">Batal</button>
                <button type="submit">Simpan Lokasi Baru</button>
            </div>
        </form>
    </dialog>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        const LOKASI_LIST = <?= json_encode($lokasiList ?? [], JSON_UNESCAPED_UNICODE); ?>;
        const URL_CREATE = <?= json_encode(base_url('admin/settings/lokasi/create')); ?>;
        const URL_SAVE = <?= json_encode(base_url('admin/settings/lokasi/save')); ?>;
        const URL_COORD = <?= json_encode(base_url('admin/settings/lokasi/koordinat')); ?>;
        const URL_DELETE = <?= json_encode(base_url('admin/settings/lokasi/delete')); ?>;

        const lokasiSelect = document.getElementById('lokasiSelect');
        const lokasiForm = document.getElementById('lokasiForm');
        const saveBadge = document.getElementById('saveBadge');
        const saveMeta = document.getElementById('saveMeta');
        const coordCounter = document.getElementById('coordCounter');
        const mapHint = document.getElementById('mapHint');
        const lokasiCard = document.getElementById('lokasiCard');
        const createDialog = document.getElementById('createDialog');
        const createForm = document.getElementById('createLokasiForm');

        let activeId = LOKASI_LIST.length ? Number(LOKASI_LIST[0].id) : null;
        let map = null;
        let markersLayer = null;
        const markerById = new Map();

        function setVisual(state, text, meta = '') {
            saveBadge.className = `badge ${state}`;
            saveBadge.textContent = text;
            saveMeta.textContent = meta;
            if (state === 'saved') {
                lokasiCard.classList.remove('flash');
                void lokasiCard.offsetWidth;
                lokasiCard.classList.add('flash');
            }
        }

        function getCsrfInput() {
            return lokasiForm.querySelector('input[name^="csrf_"]');
        }

        function updateCsrf(json) {
            const inp = getCsrfInput();
            if (json && json.csrf_name && json.csrf_hash && inp) {
                inp.name = json.csrf_name;
                inp.value = json.csrf_hash;
            }
        }

        function hasValidCoord(row) {
            if (!row || row.latitude === null || row.longitude === null || row.latitude === '' || row.longitude === '') {
                return false;
            }
            const lat = Number(row.latitude);
            const lng = Number(row.longitude);
            return !Number.isNaN(lat) && !Number.isNaN(lng);
        }

        function updateCounter() {
            const total = LOKASI_LIST.length;
            const plotted = LOKASI_LIST.filter(hasValidCoord).length;
            coordCounter.textContent = `Titik di peta: ${plotted}/${total}`;
        }

        function rebuildSelect() {
            lokasiSelect.innerHTML = '';
            LOKASI_LIST.forEach((row) => {
                const opt = document.createElement('option');
                opt.value = String(row.id);
                opt.textContent = `${row.nama_lokasi} (${row.jumlah_lantai} lt)${hasValidCoord(row) ? '' : ' • belum ada titik'}`;
                lokasiSelect.appendChild(opt);
            });
            if (activeId !== null && LOKASI_LIST.some((r) => Number(r.id) === Number(activeId))) {
                lokasiSelect.value = String(activeId);
            } else if (LOKASI_LIST.length) {
                activeId = Number(LOKASI_LIST[0].id);
                lokasiSelect.value = String(activeId);
            } else {
                activeId = null;
            }
            updateCounter();
        }

        function initMapIfNeeded() {
            if (!window.L || map) return;
            map = L.map('adminMap').setView([-6.87235, 107.57405], 17);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap',
            }).addTo(map);
            markersLayer = L.layerGroup().addTo(map);

            map.on('click', (e) => {
                if (activeId === null) return;
                const latVal = Number(e.latlng.lat.toFixed(7));
                const lngVal = Number(e.latlng.lng.toFixed(7));
                document.getElementById('latitude').value = latVal;
                document.getElementById('longitude').value = lngVal;
                upsertMarkerForRow({
                    ...getActiveRow(),
                    latitude: latVal,
                    longitude: lngVal,
                });
                setVisual('dirty', 'Belum disimpan', 'Titik dipindah dari peta.');
            });
        }

        function buildTooltipHtml(namaLokasi, lat, lng) {
            const safeName = String(namaLokasi ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');

            return `
        <div><strong>${safeName}</strong></div>
        <div>Lat: ${lat}, Lng: ${lng}</div>
    `;
        }

        function upsertMarkerForRow(row) {
            if (!map || !markersLayer || !hasValidCoord(row)) return;
            const id = Number(row.id);
            const lat = Number(row.latitude);
            const lng = Number(row.longitude);
            const tipHtml = buildTooltipHtml(row.nama_lokasi, lat, lng);

            let m = markerById.get(id);
            if (!m) {
                m = L.marker([lat, lng], {
                    draggable: true
                }).addTo(markersLayer);
                m.bindTooltip(tipHtml, {
                    direction: 'top',
                    offset: [0, -28],
                    sticky: true,
                    opacity: 1,
                    className: 'lokasi-hover-tip',
                });

                m.on('click', () => {
                    activeId = id;
                    lokasiSelect.value = String(id);
                    fillForm(getActiveRow(), false);
                });
                m.on('drag', () => {
                    const p = m.getLatLng();
                    m.setTooltipContent(buildTooltipHtml(row.nama_lokasi, p.lat.toFixed(7), p.lng.toFixed(7)));
                });
                m.on('dragend', () => {
                    const p = m.getLatLng();
                    const latFixed = Number(p.lat.toFixed(7));
                    const lngFixed = Number(p.lng.toFixed(7));
                    activeId = id;
                    lokasiSelect.value = String(id);
                    fillForm(getActiveRow(), false);
                    document.getElementById('latitude').value = latFixed;
                    document.getElementById('longitude').value = lngFixed;
                    m.setTooltipContent(buildTooltipHtml(row.nama_lokasi, latFixed, lngFixed));
                    setVisual('dirty', 'Belum disimpan', `Marker ${row.nama_lokasi} digeser.`);
                });
                markerById.set(id, m);
            } else {
                m.setLatLng([lat, lng]);
                m.setTooltipContent(tipHtml);
            }
            m.bindPopup(`<strong>${row.nama_lokasi}</strong><br>Lat: ${lat}<br>Lng: ${lng}`);
        }

        function renderAllMarkers() {
            initMapIfNeeded();
            if (!markersLayer) return;
            markersLayer.clearLayers();
            markerById.clear();

            LOKASI_LIST.forEach((row) => {
                if (hasValidCoord(row)) {
                    upsertMarkerForRow(row);
                }
            });
        }

        function showAllPoints() {
            renderAllMarkers();
            if (!map || markerById.size === 0) {
                setVisual('idle', 'Belum ada titik', 'Gunakan "Pasang di Tengah Peta" atau klik peta.');
                return;
            }
            const bounds = L.latLngBounds(Array.from(markerById.values()).map((m) => m.getLatLng()));
            map.fitBounds(bounds.pad(0.18));
        }

        function getActiveRow() {
            return LOKASI_LIST.find((r) => Number(r.id) === Number(activeId)) || null;
        }

        function fillForm(row, centerMap = true) {
            if (!row) {
                lokasiForm.reset();
                document.getElementById('lokasiId').value = '';
                return;
            }
            activeId = Number(row.id);
            document.getElementById('lokasiId').value = row.id;
            document.getElementById('namaLokasi').value = row.nama_lokasi ?? '';
            document.getElementById('tipeLokasi').value = row.tipe_lokasi ?? '';
            document.getElementById('fungsiLokasi').value = row.fungsi_lokasi ?? '';
            document.getElementById('jumlahLantai').value = row.jumlah_lantai ?? '';
            document.getElementById('ruanganSingkat').value = row.ruangan_singkat ?? '';

            const valid = hasValidCoord(row);
            document.getElementById('latitude').value = valid ? Number(row.latitude) : '';
            document.getElementById('longitude').value = valid ? Number(row.longitude) : '';

            renderAllMarkers();
            if (valid && map && centerMap) {
                map.setView([Number(row.latitude), Number(row.longitude)], 18);
                markerById.get(activeId)?.openPopup();
                mapHint.textContent = `Fokus ke ${row.nama_lokasi}. Drag marker atau klik peta untuk mengubah titik.`;
            } else if (!valid) {
                mapHint.textContent = `${row.nama_lokasi} belum punya koordinat di DB. Klik "Pasang di Tengah Peta" atau klik peta lalu simpan.`;
            }
            setVisual('idle', 'Tersinkron', `ID #${row.id}`);
        }

        async function postJson(url, formData) {
            const csrf = getCsrfInput();
            if (csrf && !formData.has(csrf.name)) {
                formData.append(csrf.name, csrf.value);
            }
            const res = await fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
            });
            const json = await res.json();
            updateCsrf(json);
            return {
                res,
                json
            };
        }

        lokasiSelect.addEventListener('change', () => {
            activeId = Number(lokasiSelect.value);
            fillForm(getActiveRow(), true);
        });

        lokasiForm.addEventListener('input', () => {
            setVisual('dirty', 'Ada perubahan', 'Belum disimpan.');
        });

        document.getElementById('resetBtn').addEventListener('click', () => {
            fillForm(getActiveRow(), true);
            setVisual('idle', 'Direset', '');
        });

        document.getElementById('showAllPointsBtn').addEventListener('click', showAllPoints);

        document.getElementById('placeAtCenterBtn').addEventListener('click', () => {
            if (!map || activeId === null) return;
            const c = map.getCenter();
            const latVal = Number(c.lat.toFixed(7));
            const lngVal = Number(c.lng.toFixed(7));
            document.getElementById('latitude').value = latVal;
            document.getElementById('longitude').value = lngVal;
            upsertMarkerForRow({
                ...getActiveRow(),
                latitude: latVal,
                longitude: lngVal
            });
            setVisual('dirty', 'Belum disimpan', 'Titik dipasang di tengah peta.');
        });

        document.getElementById('saveCoordBtn').addEventListener('click', async () => {
            const fd = new FormData();
            fd.append('lokasi_id', document.getElementById('lokasiId').value);
            fd.append('latitude', document.getElementById('latitude').value);
            fd.append('longitude', document.getElementById('longitude').value);

            setVisual('saving', 'Menyimpan titik...', '');
            try {
                const {
                    res,
                    json
                } = await postJson(URL_COORD, fd);
                if (!res.ok || json.status !== 'success') {
                    setVisual('error', 'Gagal simpan titik', json.message || '');
                    return;
                }
                if (Array.isArray(json.lokasiList)) {
                    LOKASI_LIST.splice(0, LOKASI_LIST.length, ...json.lokasiList);
                }
                rebuildSelect();
                fillForm(json.lokasi, false);
                setVisual('saved', 'Titik tersimpan', `Update ${json.saved_at || ''}`);
            } catch (_) {
                setVisual('error', 'Error jaringan', '');
            }
        });

        lokasiForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            setVisual('saving', 'Menyimpan...', '');
            try {
                const {
                    res,
                    json
                } = await postJson(URL_SAVE, new FormData(lokasiForm));
                if (!res.ok || json.status !== 'success') {
                    setVisual('error', 'Gagal simpan', json.message || '');
                    return;
                }
                if (Array.isArray(json.lokasiList)) {
                    LOKASI_LIST.splice(0, LOKASI_LIST.length, ...json.lokasiList);
                }
                rebuildSelect();
                fillForm(json.lokasi, true);
                setVisual('saved', 'Tersimpan', `Update ${json.saved_at || ''}`);
            } catch (_) {
                setVisual('error', 'Error jaringan', '');
            }
        });

        document.getElementById('openCreateBtn').addEventListener('click', () => {
            createForm.reset();
            document.getElementById('newTipe').value = 'Gedung';
            document.getElementById('newLantai').value = '1';
            createDialog.showModal();
        });

        document.getElementById('closeCreateBtn').addEventListener('click', () => createDialog.close());

        createForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            setVisual('saving', 'Menambah lokasi...', '');
            try {
                const {
                    res,
                    json
                } = await postJson(URL_CREATE, new FormData(createForm));
                if (!res.ok || json.status !== 'success') {
                    setVisual('error', 'Gagal tambah', json.message || '');
                    return;
                }
                if (Array.isArray(json.lokasiList)) {
                    LOKASI_LIST.splice(0, LOKASI_LIST.length, ...json.lokasiList);
                }
                activeId = Number(json.lokasi.id);
                rebuildSelect();
                fillForm(json.lokasi, hasValidCoord(json.lokasi));
                createDialog.close();
                setVisual('saved', 'Lokasi ditambahkan', `Update ${json.saved_at || ''}`);
            } catch (_) {
                setVisual('error', 'Error jaringan', '');
            }
        });

        document.getElementById('deleteLokasiBtn').addEventListener('click', async () => {
            const row = getActiveRow();
            if (!row) return;
            if (!confirm(`Hapus lokasi "${row.nama_lokasi}"?`)) return;

            const fd = new FormData();
            fd.append('lokasi_id', String(row.id));

            setVisual('saving', 'Menghapus...', '');
            try {
                const {
                    res,
                    json
                } = await postJson(URL_DELETE, fd);
                if (!res.ok || json.status !== 'success') {
                    setVisual('error', 'Gagal hapus', json.message || '');
                    return;
                }
                if (Array.isArray(json.lokasiList)) {
                    LOKASI_LIST.splice(0, LOKASI_LIST.length, ...json.lokasiList);
                }
                activeId = json.lokasi ? Number(json.lokasi.id) : null;
                rebuildSelect();
                fillForm(getActiveRow(), true);
                setVisual('saved', 'Terhapus', json.message || '');
            } catch (_) {
                setVisual('error', 'Error jaringan', '');
            }
        });

        rebuildSelect();
        renderAllMarkers();
        if (LOKASI_LIST.length) {
            fillForm(getActiveRow(), false);
            showAllPoints();
        }
    </script>
</body>

</html>