<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<style>
    .cfg { max-width: 1180px; margin: 1.5rem auto 4rem; padding: 0 1rem 0 6.5rem; }
    .cfg-head {
        padding: 1rem 1.5rem;
        border-bottom: 2px solid var(--glass-primary);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
    }
    .cfg-head span { color: var(--gt-accent-text); }

    /* Sub-nav Switcher Section */
    .cfg-subnav { display: flex; flex-wrap: wrap; gap: .5rem; }
    .cfg-subnav .cfg-switch-btn {
        display: inline-flex; align-items: center; gap: .4rem;
        padding: .46rem .95rem; border-radius: .65rem;
        border: 1px solid var(--gt-border); background: var(--gt-surface);
        color: var(--gt-ink); font-size: .88rem; font-weight: 600;
        cursor: pointer; transition: border-color .18s, background-color .18s, color .18s;
    }
    .cfg-subnav .cfg-switch-btn:hover { border-color: var(--glass-primary); }
    .cfg-subnav .cfg-switch-btn.active {
        border-color: var(--glass-primary);
        background: var(--glass-primary);
        color: #2a1600;
    }

    /* Section: Konfigurasi Input Form */
    .cfg-example {
        margin-bottom: 1.25rem;
        padding: 1rem 1.25rem;
        border-radius: var(--gt-radius-input);
        border: 1px solid var(--gt-border);
        background: var(--gt-surface);
    }
    .cfg-example label { display: block; font-size: .88rem; font-weight: 700; color: var(--gt-muted); margin-bottom: .45rem; }
    .cfg-top { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 1rem; }
    .cfg .tabs { display: flex; flex-wrap: wrap; gap: .75rem; }
    .cfg .tab-btn {
        min-width: 6.5rem; padding: .6rem 1rem; border: 1px solid var(--gt-border); border-radius: .75rem;
        background: var(--gt-surface); color: var(--gt-ink); font-weight: 600;
        transition: translate .2s, border-color .2s, background-color .2s;
    }
    .cfg .tab-btn:hover { translate: 0 -2px; border-color: var(--glass-primary); }
    .cfg .tab-btn.active { background: var(--glass-primary); border-color: var(--glass-primary); color: #2a1600; }

    .jurusan-filter {
        flex-direction: column; min-width: min(100%, 15rem); padding: .75rem;
        border: 1px solid var(--gt-border); border-radius: 1rem; background: var(--gt-surface);
    }
    .jurusan-filter label { font-size: 1.05rem; font-weight: 700; margin-bottom: .4rem; }

    .pils-container { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .75rem 1.25rem; margin-top: 1rem; }
    .pil {
        display: flex; align-items: center; justify-content: space-between; gap: .5rem; min-height: 2.75rem;
        padding: .4rem .5rem .4rem .75rem; border: 1px solid var(--gt-border); border-radius: .5rem;
        background: var(--gt-field); color: var(--gt-ink); font-weight: 600; font-size: .9rem;
        user-select: none; overflow-wrap: anywhere; transition: border-color .2s, translate .2s;
    }
    .pil[draggable="true"] { cursor: grab; }
    .pil[draggable="true"]:hover { translate: 0 -2px; border-color: var(--glass-primary); }
    .pil.dragging, .pil.disabled-pil { opacity: .5; }
    .pil.drag-over { outline: 2px dashed var(--glass-primary); }
    .pil.editing { border: 2px solid var(--glass-primary); }
    .pil .edit-input, .add-inline-form input {
        width: 100%; min-width: 0; padding: .35rem .6rem;
        border: 1px solid var(--gt-border); border-radius: .5rem; background: var(--gt-pop); color: var(--gt-ink);
    }
    .pil .remove-btn {
        display: grid; place-items: center; flex: 0 0 1.5rem; height: 1.5rem;
        border: 1px solid var(--gt-border); border-radius: .25rem; background: #fff; color: #172033;
    }
    .pil .remove-btn:hover { background: #b42318; color: #fff; }
    .cfg-actions { display: flex; flex-wrap: wrap; justify-content: space-between; gap: .75rem; margin-top: 1.25rem; }
    .cfg-actions .btn { border-radius: .6rem; padding: .6rem 1.25rem; }
    #addSlot { flex: 0 1 17rem; }
    .cfg-add { width: 100%; }
    .add-inline-form { display: flex; gap: .4rem; }

    /* Section: Konfigurasi Lokasi Sarpras */
    .lok-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: .75rem;
        flex-wrap: wrap;
        margin-bottom: 1.15rem;
        padding: .85rem 1rem;
        border-radius: var(--gt-radius-input);
        background: var(--gt-surface);
        border: 1px solid var(--gt-border);
    }
    .lok-layout {
        display: grid;
        grid-template-columns: 1.1fr 1fr;
        gap: 1.25rem;
        align-items: start;
    }
    .lok-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .85rem;
    }
    .lok-field { display: flex; flex-direction: column; gap: .3rem; }
    .lok-field.full { grid-column: 1 / -1; }
    .lok-field label { font-size: .86rem; font-weight: 700; color: var(--gt-muted); }

    #adminMap {
        width: 100%;
        height: 410px;
        border-radius: var(--gt-radius-input);
        border: 1px solid var(--gt-border);
        background: var(--gt-field);
    }
    .lok-map-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: .5rem;
        margin-bottom: .6rem;
        flex-wrap: wrap;
    }
    .lok-map-actions { display: flex; gap: .4rem; flex-wrap: wrap; }
    .lok-hint { margin-top: .5rem; font-size: .83rem; color: var(--gt-muted); }

    .lok-badge {
        display: inline-flex;
        align-items: center;
        padding: .25rem .7rem;
        border-radius: 999px;
        font-size: .8rem;
        font-weight: 700;
        border: 1px solid transparent;
    }
    .lok-badge.idle { background: rgba(148, 163, 184, .18); border-color: rgba(148, 163, 184, .45); color: var(--gt-ink); }
    .lok-badge.dirty { background: rgba(245, 158, 11, .2); border-color: #fbbf24; color: #fde68a; }
    .lok-badge.saving { background: rgba(59, 130, 246, .2); border-color: #60a5fa; color: #bfdbfe; }
    .lok-badge.saved { background: rgba(34, 197, 94, .2); border-color: #4ade80; color: #bbf7d0; }
    .lok-badge.error { background: rgba(239, 68, 68, .2); border-color: #f87171; color: #fecaca; }

    :root[data-theme="light"] .lok-badge.dirty { color: #92400e; }
    :root[data-theme="light"] .lok-badge.saving { color: #1d4ed8; }
    :root[data-theme="light"] .lok-badge.saved { color: #065f46; }
    :root[data-theme="light"] .lok-badge.error { color: #991b1b; }

    .lok-flash { animation: lokPulse .9s ease; }
    @keyframes lokPulse {
        0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, .55); }
        100% { box-shadow: 0 0 0 12px rgba(16, 185, 129, 0); }
    }

    dialog.lok-dialog {
        width: min(92vw, 560px);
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
    .leaflet-tooltip.lokasi-hover-tip::before { border-top-color: #f59e0b; }

    @media (max-width: 991.98px) {
        .pils-container { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .lok-layout { grid-template-columns: 1fr; }
    }
    @media (max-width: 575.98px) {
        .pils-container, .lok-grid { grid-template-columns: 1fr; }
        .cfg { padding-left: 5.5rem; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$lokasiList        = $lokasiList ?? [];
$tipeLokasiOptions = $tipeLokasiOptions ?? ['Gedung', 'Lahan Terbuka', 'Fasilitas Umum'];
?>
<div class="cfg">
    <section class="glass-card" id="konfigurasi-wrapper" aria-labelledby="cfg-title">
        <div class="cfg-head">
            <h1 class="h3 fw-bold mb-0" id="cfg-title">Konfigurasi <span>Sistem</span></h1>
            <div class="cfg-subnav" role="tablist" aria-label="Pilih Bagian Konfigurasi">
                <button type="button" class="cfg-switch-btn active" role="tab" aria-selected="true" data-section="form">
                    <i class="bi bi-ui-checks-grid" aria-hidden="true"></i> Konfigurasi Input Form
                </button>
                <button type="button" class="cfg-switch-btn" role="tab" aria-selected="false" data-section="lokasi">
                    <i class="bi bi-geo-alt" aria-hidden="true"></i> Konfigurasi Lokasi Sarpras
                </button>
            </div>
        </div>

        <!-- =========================================================
             SECTION 1: KONFIGURASI INPUT FORM
        ========================================================== -->
        <div id="section-form" class="p-3 p-md-4">
            <div class="cfg-example">
                <label for="exampleSelect" id="exampleLabel">Unit Program Studi</label>
                <div id="exampleFieldWrapper">
                    <select name="example" id="exampleSelect" class="form-select"></select>
                </div>
            </div>

            <div class="cfg-top">
                <div class="tabs" id="categoryTabs">
                    <?php foreach ($categories as $key => $label): ?>
                        <button type="button" class="tab-btn <?= $key === $activeCategory ? 'active' : '' ?>" data-type="<?= esc($key); ?>">
                            <?= esc($label); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <div class="jurusan-filter" id="jurusanFilterBox" style="display: none;">
                    <label for="jurusanSelect">Jurusan</label>
                    <select id="jurusanSelect" class="form-select">
                        <?php foreach ($jurusanList as $jurusan): ?>
                            <option value="<?= esc($jurusan['id']); ?>"><?= esc($jurusan['label']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <form id="configForm" action="<?= base_url('admin/settings/save'); ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="kategori" id="kategoriInput" value="<?= esc($activeCategory); ?>">
                <input type="hidden" name="parent_id" id="parentIdInput" value="<?= esc((string) ($defaultJurusanId ?? '')); ?>">
                <input type="hidden" name="items_json" id="itemsJsonInput">
                <input type="hidden" name="deleted_ids_json" id="deletedIdsJsonInput">

                <div id="lainnyaToggleWrapper" class="form-check">
                    <input type="checkbox" class="form-check-input" name="use_lainnya" id="lainnyaToggle" value="1">
                    <label class="form-check-label" for="lainnyaToggle">Gunakan Pilihan “Lainnya” (tidak dapat dihapus/diedit langsung)</label>
                </div>

                <div class="pils-container" id="pilsContainer"></div>

                <div class="cfg-actions">
                    <div id="addSlot"></div>
                    <div class="d-flex gap-2 ms-auto">
                        <button type="button" id="resetBtn" class="btn btn-glass-secondary"><i class="bi bi-arrow-repeat me-2" aria-hidden="true"></i>Reset</button>
                        <button type="submit" id="saveBtn" class="btn btn-glass-primary"><i class="bi bi-floppy-fill me-2" aria-hidden="true"></i>Simpan Perubahan</button>
                    </div>
                </div>
                <div class="mt-3 fw-medium" id="statusMsg" role="status"></div>
            </form>
        </div>

        <!-- =========================================================
             SECTION 2: KONFIGURASI LOKASI SARPRAS
        ========================================================== -->
        <div id="section-lokasi" class="p-3 p-md-4" hidden>
            <div id="lokasiCard">
                <div class="lok-toolbar">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <label for="lokasiSelect" class="fw-bold mb-0">Lokasi:</label>
                        <select id="lokasiSelect" class="form-select form-select-sm" style="min-width: 260px; width: auto;"></select>
                        <button type="button" id="openCreateBtn" class="btn btn-glass-primary btn-sm">+ Tambah Lokasi</button>
                        <button type="button" id="deleteLokasiBtn" class="btn btn-glass-danger btn-sm">Hapus Lokasi</button>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span id="coordCounter" class="small fw-semibold gt-muted"></span>
                        <span id="saveBadge" class="lok-badge idle">Siap</span>
                        <span id="saveMeta" class="small gt-muted"></span>
                    </div>
                </div>

                <div class="lok-layout">
                    <form id="lokasiForm" action="<?= base_url('admin/settings/lokasi/save'); ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="lokasi_id" id="lokasiId">

                        <div class="lok-grid">
                            <div class="lok-field">
                                <label for="namaLokasi">Nama Lokasi</label>
                                <input type="text" class="form-control" name="nama_lokasi" id="namaLokasi" required>
                            </div>
                            <div class="lok-field">
                                <label for="tipeLokasi">Tipe Lokasi</label>
                                <select class="form-select" name="tipe_lokasi" id="tipeLokasi" required>
                                    <?php foreach ($tipeLokasiOptions as $opt): ?>
                                        <option value="<?= esc($opt); ?>"><?= esc($opt); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="lok-field">
                                <label for="fungsiLokasi">Fungsi Lokasi</label>
                                <input type="text" class="form-control" name="fungsi_lokasi" id="fungsiLokasi" required>
                            </div>
                            <div class="lok-field">
                                <label for="jumlahLantai">Jumlah Lantai</label>
                                <input type="text" class="form-control" name="jumlah_lantai" id="jumlahLantai" required>
                            </div>
                            <div class="lok-field">
                                <label for="latitude">Latitude</label>
                                <input type="number" class="form-control" step="0.0000001" min="-90" max="90" name="latitude" id="latitude" placeholder="-6.8723500">
                            </div>
                            <div class="lok-field">
                                <label for="longitude">Longitude</label>
                                <input type="number" class="form-control" step="0.0000001" min="-180" max="180" name="longitude" id="longitude" placeholder="107.5740500">
                            </div>
                            <div class="lok-field full">
                                <label for="ruanganSingkat">Ruangan Singkat</label>
                                <textarea class="form-control" name="ruangan_singkat" id="ruanganSingkat" rows="4"></textarea>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <button type="button" class="btn btn-glass-secondary btn-sm" id="lokResetBtn">Reset</button>
                            <button type="submit" class="btn btn-glass-primary btn-sm" id="lokSaveBtn">Simpan Lokasi &amp; Koordinat</button>
                        </div>
                    </form>

                    <div>
                        <div class="lok-map-bar">
                            <strong class="small">Peta Semua Titik</strong>
                            <div class="lok-map-actions">
                                <button type="button" class="btn btn-glass-secondary btn-sm" id="showAllPointsBtn">Lihat Semua Titik</button>
                                <button type="button" class="btn btn-glass-secondary btn-sm" id="placeAtCenterBtn">Pasang di Tengah</button>
                                <button type="button" class="btn btn-glass-secondary btn-sm" id="saveCoordBtn">Simpan Titik Saja</button>
                            </div>
                        </div>
                        <div id="adminMap"></div>
                        <div class="lok-hint" id="mapHint">Klik marker untuk pindah lokasi, drag marker untuk menggeser, atau klik peta untuk memindahkan titik aktif.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Dialog Tambah Lokasi Baru -->
<dialog id="createDialog" class="glass-dialog lok-dialog">
    <form id="createLokasiForm" method="post">
        <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 1px solid var(--gt-border-soft);">
            <h2 class="h5 fw-bold mb-0">Tambah Lokasi Baru (Parent)</h2>
            <button type="button" class="btn btn-glass-secondary btn-sm" id="closeCreateTopBtn" aria-label="Tutup">✕</button>
        </div>

        <div class="lok-grid">
            <div class="lok-field full">
                <label for="newNama">Nama Lokasi</label>
                <input type="text" class="form-control" name="nama_lokasi" id="newNama" required placeholder="Contoh: Gedung G">
            </div>
            <div class="lok-field">
                <label for="newTipe">Tipe Lokasi</label>
                <select class="form-select" name="tipe_lokasi" id="newTipe" required>
                    <?php foreach ($tipeLokasiOptions as $opt): ?>
                        <option value="<?= esc($opt); ?>"><?= esc($opt); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="lok-field">
                <label for="newLantai">Jumlah Lantai</label>
                <input type="text" class="form-control" name="jumlah_lantai" id="newLantai" value="1" required>
            </div>
            <div class="lok-field full">
                <label for="newFungsi">Fungsi Lokasi</label>
                <input type="text" class="form-control" name="fungsi_lokasi" id="newFungsi" required placeholder="Contoh: Ruang kuliah & lab">
            </div>
            <div class="lok-field">
                <label for="newLat">Latitude (opsional)</label>
                <input type="number" class="form-control" step="0.0000001" min="-90" max="90" name="latitude" id="newLat" placeholder="-6.8723500">
            </div>
            <div class="lok-field">
                <label for="newLng">Longitude (opsional)</label>
                <input type="number" class="form-control" step="0.0000001" min="-180" max="180" name="longitude" id="newLng" placeholder="107.5740500">
            </div>
            <div class="lok-field full">
                <label for="newRuangan">Ruangan Singkat</label>
                <textarea class="form-control" name="ruangan_singkat" id="newRuangan" rows="3" placeholder="Daftar ruangan singkat"></textarea>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-3 pt-2" style="border-top: 1px solid var(--gt-border-soft);">
            <button type="button" class="btn btn-glass-secondary btn-sm" id="closeCreateBtn">Batal</button>
            <button type="submit" class="btn btn-glass-primary btn-sm">Simpan Lokasi Baru</button>
        </div>
    </form>
</dialog>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
(() => {
    /* =========================================================
       SWITCHER SECTION (Input Form <-> Lokasi Sarpras)
    ========================================================== */
    const switchBtns = document.querySelectorAll('.cfg-switch-btn');
    const secForm = document.getElementById('section-form');
    const secLokasi = document.getElementById('section-lokasi');
    let lokasiInitialized = false;

    function switchSection(target) {
        const isLokasi = target === 'lokasi';
        secForm.hidden = isLokasi;
        secLokasi.hidden = !isLokasi;

        switchBtns.forEach((btn) => {
            const active = btn.dataset.section === target;
            btn.classList.toggle('active', active);
            btn.setAttribute('aria-selected', String(active));
        });

        if (isLokasi) {
            if (!lokasiInitialized) {
                initLokasiSection();
                lokasiInitialized = true;
            }
            // Pastikan peta Leaflet menyesuaikan ukuran kontainer setelah tampil
            setTimeout(() => {
                if (map) {
                    map.invalidateSize();
                    showAllPoints();
                }
            }, 60);
        }
    }

    switchBtns.forEach((btn) => {
        btn.addEventListener('click', () => switchSection(btn.dataset.section));
    });

    /* =========================================================
       SECTION 1: KONFIGURASI INPUT FORM
    ========================================================== */
    const CATEGORIES = <?= json_encode($categories, JSON_UNESCAPED_UNICODE); ?>;
    const INITIAL_DATA = <?= json_encode($groupedOptions, JSON_UNESCAPED_UNICODE); ?>;
    const JURUSAN_LIST = <?= json_encode($jurusanList, JSON_UNESCAPED_UNICODE); ?>;
    const PRODI_BY_JURUSAN = <?= json_encode($prodiByJurusan, JSON_UNESCAPED_UNICODE); ?>;
    const STRICT_CATEGORIES = ['jurusan', 'program studi'];

    const originalFlatState = {};
    const workingFlatState = {};
    const originalProdiState = {};
    const workingProdiState = {};

    const isStrictCategory = (cat) => STRICT_CATEGORIES.includes(cat);

    function buildStateFromRows(rows, fallbackKey, strict = false) {
        const cloned = (rows || [])
            .filter((row) => !strict || String(row.label ?? '').trim().toLowerCase() !== 'lainnya')
            .map((row, idx) => ({
                id: row.id !== null && row.id !== undefined ? Number(row.id) : null,
                parent_id: row.parent_id !== null && row.parent_id !== undefined ? Number(row.parent_id) : null,
                label: String(row.label ?? ''),
                urutan: row.urutan !== null && row.urutan !== undefined ? Number(row.urutan) : idx + 1,
                is_aktif: Number(row.is_aktif ?? 1),
                isLainnya: !strict && String(row.label ?? '').trim().toLowerCase() === 'lainnya',
                tempKey: `item_${fallbackKey}_${idx}`,
            }));

        if (!strict && !cloned.some((i) => i.isLainnya)) {
            cloned.push({
                id: null,
                parent_id: null,
                label: 'Lainnya',
                urutan: cloned.length + 1,
                is_aktif: 1,
                isLainnya: true,
                tempKey: `lainnya_${fallbackKey}`,
            });
        }

        const lainnyaItem = strict ? null : cloned.find((i) => i.isLainnya);
        const useLainnya = strict ? false : (lainnyaItem ? Number(lainnyaItem.is_aktif) === 1 : true);

        return {
            original: { items: JSON.parse(JSON.stringify(cloned)), useLainnya },
            working: { items: JSON.parse(JSON.stringify(cloned)), useLainnya, deletedIds: [] },
        };
    }

    function initFlatCategory(cat) {
        const built = buildStateFromRows(INITIAL_DATA[cat] || [], cat, isStrictCategory(cat));
        originalFlatState[cat] = built.original;
        workingFlatState[cat] = built.working;
    }

    function initProdiJurusan(jurusanId) {
        const key = String(jurusanId);
        const built = buildStateFromRows(PRODI_BY_JURUSAN[key] || [], `prodi_${key}`, true);
        originalProdiState[key] = built.original;
        workingProdiState[key] = built.working;
    }

    Object.keys(CATEGORIES).forEach((cat) => {
        if (cat !== 'program studi') initFlatCategory(cat);
    });
    JURUSAN_LIST.forEach((j) => initProdiJurusan(j.id));

    let currentCategory = <?= json_encode($activeCategory ?? 'program studi', JSON_UNESCAPED_UNICODE); ?>;
    let currentJurusanId = JURUSAN_LIST.length > 0 ? String(JURUSAN_LIST[0].id) : '';
    let isAddingNew = false;
    let editingIndex = null;
    let draggedIndex = null;

    const tabsContainer = document.getElementById('categoryTabs');
    const jurusanFilterBox = document.getElementById('jurusanFilterBox');
    const jurusanSelect = document.getElementById('jurusanSelect');
    const kategoriInput = document.getElementById('kategoriInput');
    const parentIdInput = document.getElementById('parentIdInput');
    const itemsJsonInput = document.getElementById('itemsJsonInput');
    const deletedIdsJsonInput = document.getElementById('deletedIdsJsonInput');
    const lainnyaToggleWrapper = document.getElementById('lainnyaToggleWrapper');
    const lainnyaToggle = document.getElementById('lainnyaToggle');
    const pilsContainer = document.getElementById('pilsContainer');
    const resetBtn = document.getElementById('resetBtn');
    const configForm = document.getElementById('configForm');
    const statusMsg = document.getElementById('statusMsg');
    const addSlot = document.getElementById('addSlot');
    const exampleLabel = document.getElementById('exampleLabel');
    const exampleFieldWrapper = document.getElementById('exampleFieldWrapper');

    function getActiveState() {
        if (currentCategory === 'program studi') {
            if (!workingProdiState[currentJurusanId]) initProdiJurusan(currentJurusanId);
            return workingProdiState[currentJurusanId];
        }
        if (!workingFlatState[currentCategory]) initFlatCategory(currentCategory);
        return workingFlatState[currentCategory];
    }

    function getOriginalState() {
        return currentCategory === 'program studi'
            ? originalProdiState[currentJurusanId]
            : originalFlatState[currentCategory];
    }

    function renderExampleInput() {
        const strict = isStrictCategory(currentCategory);
        const state = getActiveState();
        const jurusanLabel = JURUSAN_LIST.find((j) => String(j.id) === String(currentJurusanId))?.label || '';

        exampleLabel.textContent = currentCategory === 'program studi'
            ? `${CATEGORIES[currentCategory] || currentCategory} (${jurusanLabel})`
            : (CATEGORIES[currentCategory] || currentCategory);

        const activeItems = (state?.items || []).filter((item) => {
            if (strict) return !item.isLainnya && Number(item.is_aktif) === 1;
            return item.isLainnya ? state.useLainnya : Number(item.is_aktif) === 1;
        });

        exampleFieldWrapper.innerHTML = '';
        const select = document.createElement('select');
        select.id = 'exampleSelect';
        select.name = 'example';
        select.className = 'form-select';

        const placeholderOpt = document.createElement('option');
        placeholderOpt.value = '';
        placeholderOpt.textContent = `-- Pilih ${CATEGORIES[currentCategory] || currentCategory} --`;
        select.appendChild(placeholderOpt);

        activeItems.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.label;
            opt.textContent = item.label;
            opt.dataset.isLainnya = (!strict && item.isLainnya) ? '1' : '0';
            select.appendChild(opt);
        });

        if (!strict) {
            select.addEventListener('change', () => {
                const selectedOpt = select.options[select.selectedIndex];
                if (selectedOpt && selectedOpt.dataset.isLainnya === '1') {
                    exampleFieldWrapper.innerHTML = '';
                    const row = document.createElement('div');
                    row.className = 'd-flex flex-wrap gap-2 align-items-center';

                    const textInput = document.createElement('input');
                    textInput.type = 'text';
                    textInput.className = 'form-control';
                    textInput.style.flex = '1 1 220px';
                    textInput.placeholder = `Masukkan ${CATEGORIES[currentCategory] || currentCategory} lainnya...`;

                    const backBtn = document.createElement('button');
                    backBtn.type = 'button';
                    backBtn.className = 'btn btn-glass-secondary btn-sm';
                    backBtn.textContent = 'Kembali ke pilihan';
                    backBtn.addEventListener('click', () => renderExampleInput());

                    row.appendChild(textInput);
                    row.appendChild(backBtn);
                    exampleFieldWrapper.appendChild(row);
                    textInput.focus();
                }
            });
        }
        exampleFieldWrapper.appendChild(select);
    }

    function renderPils() {
        const isProdi = currentCategory === 'program studi';
        const strict = isStrictCategory(currentCategory);

        if (jurusanFilterBox) jurusanFilterBox.style.display = isProdi ? 'flex' : 'none';
        if (isProdi && jurusanSelect && currentJurusanId) jurusanSelect.value = currentJurusanId;
        if (lainnyaToggleWrapper) lainnyaToggleWrapper.style.display = strict ? 'none' : 'block';
        if (lainnyaToggle) lainnyaToggle.disabled = strict;

        kategoriInput.value = currentCategory;
        if (parentIdInput) parentIdInput.value = isProdi ? currentJurusanId : '';

        const state = getActiveState();
        if (lainnyaToggle) lainnyaToggle.checked = strict ? false : Boolean(state.useLainnya);

        pilsContainer.innerHTML = '';
        addSlot.innerHTML = '';

        state.items.forEach((item, index) => {
            const isLockedLainnya = !strict && item.isLainnya;
            const isEditingThis = !isLockedLainnya && editingIndex === index;

            const pil = document.createElement('span');
            pil.className = 'pil';
            pil.draggable = !isEditingThis;

            if (isLockedLainnya) {
                pil.classList.add('lainnya-pil');
                if (!state.useLainnya) pil.classList.add('disabled-pil');
            }

            if (isEditingThis) {
                pil.classList.add('editing');
                const editInput = document.createElement('input');
                editInput.type = 'text';
                editInput.className = 'edit-input';
                editInput.value = item.label;

                let committed = false;
                const commitEdit = () => {
                    if (committed) return;
                    committed = true;
                    const trimmed = editInput.value.trim();
                    if (trimmed !== '' && (strict || trimmed.toLowerCase() !== 'lainnya')) item.label = trimmed;
                    editingIndex = null;
                    renderAll();
                };

                editInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') { e.preventDefault(); commitEdit(); }
                    else if (e.key === 'Escape') { e.preventDefault(); editingIndex = null; renderAll(); }
                });
                editInput.addEventListener('blur', commitEdit);

                pil.appendChild(editInput);
                pilsContainer.appendChild(pil);
                editInput.focus();
                editInput.select();
                return;
            }

            const textSpan = document.createElement('span');
            textSpan.textContent = isLockedLainnya && !state.useLainnya ? `${item.label} (Nonaktif)` : item.label;
            pil.appendChild(textSpan);

            if (!isLockedLainnya) {
                pil.addEventListener('dblclick', (e) => {
                    e.stopPropagation();
                    isAddingNew = false;
                    editingIndex = index;
                    renderPils();
                });

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'remove-btn';
                removeBtn.innerHTML = '<i class="bi bi-x-lg" aria-hidden="true"></i>';
                removeBtn.setAttribute('aria-label', `Hapus ${item.label}`);
                removeBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (item.id !== null && item.id > 0) state.deletedIds.push(item.id);
                    state.items.splice(index, 1);
                    editingIndex = null;
                    renderAll();
                });
                pil.appendChild(removeBtn);
            }

            pil.addEventListener('dragstart', () => { draggedIndex = index; pil.classList.add('dragging'); });
            pil.addEventListener('dragend', () => {
                draggedIndex = null;
                pil.classList.remove('dragging');
                pilsContainer.querySelectorAll('.pil').forEach((el) => el.classList.remove('drag-over'));
            });
            pil.addEventListener('dragover', (e) => { e.preventDefault(); pil.classList.add('drag-over'); });
            pil.addEventListener('dragleave', () => pil.classList.remove('drag-over'));
            pil.addEventListener('drop', (e) => {
                e.preventDefault();
                pil.classList.remove('drag-over');
                if (draggedIndex === null || draggedIndex === index) return;
                const [movedItem] = state.items.splice(draggedIndex, 1);
                state.items.splice(index, 0, movedItem);
                state.items.forEach((it, idx) => { it.urutan = idx + 1; });
                draggedIndex = null;
                renderAll();
            });

            pilsContainer.appendChild(pil);
        });

        if (isAddingNew) {
            const addBox = document.createElement('div');
            addBox.className = 'add-inline-form';

            const input = document.createElement('input');
            input.type = 'text';
            input.placeholder = 'Nama opsi baru...';

            const confirmBtn = document.createElement('button');
            confirmBtn.type = 'button';
            confirmBtn.className = 'btn btn-glass-primary';
            confirmBtn.textContent = 'OK';

            const cancelAddBtn = document.createElement('button');
            cancelAddBtn.type = 'button';
            cancelAddBtn.className = 'btn btn-glass-secondary';
            cancelAddBtn.textContent = 'Batal';

            const submitNewOption = () => {
                const val = input.value.trim();
                if (val !== '') {
                    state.items.push({
                        id: null,
                        parent_id: isProdi ? Number(currentJurusanId) : null,
                        label: val,
                        urutan: state.items.length + 1,
                        is_aktif: 1,
                        isLainnya: false,
                        tempKey: `new_${Date.now()}`,
                    });
                }
                isAddingNew = false;
                renderAll();
            };

            confirmBtn.addEventListener('click', submitNewOption);
            cancelAddBtn.addEventListener('click', () => { isAddingNew = false; renderAll(); });
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') { e.preventDefault(); submitNewOption(); }
                else if (e.key === 'Escape') { isAddingNew = false; renderAll(); }
            });

            addBox.appendChild(input);
            addBox.appendChild(confirmBtn);
            addBox.appendChild(cancelAddBtn);
            addSlot.appendChild(addBox);
            input.focus();
        } else {
            const addPil = document.createElement('button');
            addPil.type = 'button';
            addPil.className = 'btn btn-glass-secondary cfg-add';
            addPil.innerHTML = '<i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Tambah Data';
            addPil.addEventListener('click', () => { isAddingNew = true; renderPils(); });
            addSlot.appendChild(addPil);
        }

        itemsJsonInput.value = JSON.stringify(state.items);
        deletedIdsJsonInput.value = JSON.stringify(state.deletedIds);
    }

    function renderAll() {
        renderPils();
        renderExampleInput();
    }

    tabsContainer.addEventListener('click', (e) => {
        const btn = e.target.closest('.tab-btn');
        if (!btn) return;
        currentCategory = btn.dataset.type;
        isAddingNew = false;
        editingIndex = null;
        statusMsg.textContent = '';
        tabsContainer.querySelectorAll('.tab-btn').forEach((b) => b.classList.toggle('active', b === btn));
        renderAll();
    });

    jurusanSelect?.addEventListener('change', () => {
        currentJurusanId = jurusanSelect.value;
        isAddingNew = false;
        editingIndex = null;
        statusMsg.textContent = '';
        renderAll();
    });

    lainnyaToggle?.addEventListener('change', () => {
        if (isStrictCategory(currentCategory)) return;
        const state = getActiveState();
        state.useLainnya = lainnyaToggle.checked;
        const lainnyaItem = state.items.find((i) => i.isLainnya);
        if (lainnyaItem) lainnyaItem.is_aktif = state.useLainnya ? 1 : 0;
        renderAll();
    });

    resetBtn.addEventListener('click', () => {
        const base = getOriginalState();
        if (!base) return;
        const resetCopy = {
            items: JSON.parse(JSON.stringify(base.items)),
            useLainnya: isStrictCategory(currentCategory) ? false : base.useLainnya,
            deletedIds: [],
        };
        if (currentCategory === 'program studi') workingProdiState[currentJurusanId] = resetCopy;
        else workingFlatState[currentCategory] = resetCopy;
        isAddingNew = false;
        editingIndex = null;
        statusMsg.textContent = 'Perubahan dikembalikan ke kondisi tersimpan.';
        renderAll();
    });

    configForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const state = getActiveState();
        state.items.forEach((it, idx) => { it.urutan = idx + 1; });

        itemsJsonInput.value = JSON.stringify(state.items);
        deletedIdsJsonInput.value = JSON.stringify(state.deletedIds);
        if (parentIdInput) parentIdInput.value = currentCategory === 'program studi' ? currentJurusanId : '';

        try {
            const response = await fetch(configForm.action, {
                method: 'POST',
                body: new FormData(configForm),
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            const result = await response.json();

            if (!response.ok || result.status !== 'success') {
                statusMsg.textContent = result.message || 'Gagal menyimpan perubahan.';
                return;
            }

            if (currentCategory === 'program studi') {
                PRODI_BY_JURUSAN[currentJurusanId] = result.data || [];
                initProdiJurusan(currentJurusanId);
            } else {
                INITIAL_DATA[currentCategory] = result.data || [];
                initFlatCategory(currentCategory);
            }

            isAddingNew = false;
            editingIndex = null;
            statusMsg.textContent = result.message || 'Berhasil disimpan.';
            renderAll();
        } catch (err) {
            statusMsg.textContent = 'Terjadi kesalahan jaringan saat menyimpan.';
        }
    });

    renderAll();

    /* =========================================================
       SECTION 2: KONFIGURASI LOKASI SARPRAS
    ========================================================== */
    const LOKASI_LIST = <?= json_encode($lokasiList, JSON_UNESCAPED_UNICODE); ?>;
    const URL_CREATE = <?= json_encode(base_url('admin/settings/lokasi/create')); ?>;
    const URL_SAVE   = <?= json_encode(base_url('admin/settings/lokasi/save')); ?>;
    const URL_COORD  = <?= json_encode(base_url('admin/settings/lokasi/koordinat')); ?>;
    const URL_DELETE = <?= json_encode(base_url('admin/settings/lokasi/delete')); ?>;

    const lokasiSelect = document.getElementById('lokasiSelect');
    const lokasiForm   = document.getElementById('lokasiForm');
    const saveBadge    = document.getElementById('saveBadge');
    const saveMeta     = document.getElementById('saveMeta');
    const coordCounter = document.getElementById('coordCounter');
    const mapHint      = document.getElementById('mapHint');
    const lokasiCard   = document.getElementById('lokasiCard');
    const createDialog = document.getElementById('createDialog');
    const createForm   = document.getElementById('createLokasiForm');

    let activeId = LOKASI_LIST.length ? Number(LOKASI_LIST[0].id) : null;
    let map = null;
    let markersLayer = null;
    const markerById = new Map();

    function setVisual(state, text, meta = '') {
        saveBadge.className = `lok-badge ${state}`;
        saveBadge.textContent = text;
        saveMeta.textContent = meta;
        if (state === 'saved') {
            lokasiCard.classList.remove('lok-flash');
            void lokasiCard.offsetWidth;
            lokasiCard.classList.add('lok-flash');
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
        if (!row || row.latitude === null || row.longitude === null || row.latitude === '' || row.longitude === '') return false;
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

    function getActiveRow() {
        return LOKASI_LIST.find((r) => Number(r.id) === Number(activeId)) || null;
    }

    function buildTooltipHtml(namaLokasi, lat, lng) {
        const safeName = String(namaLokasi ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
        return `<div><strong>${safeName}</strong></div><div>Lat: ${lat}, Lng: ${lng}</div>`;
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
            upsertMarkerForRow({ ...getActiveRow(), latitude: latVal, longitude: lngVal });
            setVisual('dirty', 'Belum disimpan', 'Titik dipindah dari peta.');
        });
    }

    function upsertMarkerForRow(row) {
        if (!map || !markersLayer || !hasValidCoord(row)) return;
        const id = Number(row.id);
        const lat = Number(row.latitude);
        const lng = Number(row.longitude);
        const tipHtml = buildTooltipHtml(row.nama_lokasi, lat, lng);

        let m = markerById.get(id);
        if (!m) {
            m = L.marker([lat, lng], { draggable: true }).addTo(markersLayer);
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
            if (hasValidCoord(row)) upsertMarkerForRow(row);
        });
    }

    function showAllPoints() {
        renderAllMarkers();
        if (!map || markerById.size === 0) {
            setVisual('idle', 'Belum ada titik', 'Gunakan "Pasang di Tengah" atau klik peta.');
            return;
        }
        const bounds = L.latLngBounds(Array.from(markerById.values()).map((m) => m.getLatLng()));
        map.fitBounds(bounds.pad(0.18));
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
            mapHint.textContent = `${row.nama_lokasi} belum punya koordinat di DB. Klik "Pasang di Tengah" atau klik peta lalu simpan.`;
        }
        setVisual('idle', 'Tersinkron', `ID #${row.id}`);
    }

    async function postJson(url, formData) {
        const csrf = getCsrfInput();
        if (csrf && !formData.has(csrf.name)) formData.append(csrf.name, csrf.value);
        const res = await fetch(url, {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });
        const json = await res.json();
        updateCsrf(json);
        return { res, json };
    }

    function initLokasiSection() {
        rebuildSelect();
        renderAllMarkers();
        if (LOKASI_LIST.length) fillForm(getActiveRow(), false);
    }

    lokasiSelect.addEventListener('change', () => {
        activeId = Number(lokasiSelect.value);
        fillForm(getActiveRow(), true);
    });

    lokasiForm.addEventListener('input', () => setVisual('dirty', 'Ada perubahan', 'Belum disimpan.'));

    document.getElementById('lokResetBtn').addEventListener('click', () => {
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
        upsertMarkerForRow({ ...getActiveRow(), latitude: latVal, longitude: lngVal });
        setVisual('dirty', 'Belum disimpan', 'Titik dipasang di tengah peta.');
    });

    document.getElementById('saveCoordBtn').addEventListener('click', async () => {
        const fd = new FormData();
        fd.append('lokasi_id', document.getElementById('lokasiId').value);
        fd.append('latitude', document.getElementById('latitude').value);
        fd.append('longitude', document.getElementById('longitude').value);

        setVisual('saving', 'Menyimpan titik...', '');
        try {
            const { res, json } = await postJson(URL_COORD, fd);
            if (!res.ok || json.status !== 'success') {
                setVisual('error', 'Gagal simpan titik', json.message || '');
                return;
            }
            if (Array.isArray(json.lokasiList)) LOKASI_LIST.splice(0, LOKASI_LIST.length, ...json.lokasiList);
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
            const { res, json } = await postJson(URL_SAVE, new FormData(lokasiForm));
            if (!res.ok || json.status !== 'success') {
                setVisual('error', 'Gagal simpan', json.message || '');
                return;
            }
            if (Array.isArray(json.lokasiList)) LOKASI_LIST.splice(0, LOKASI_LIST.length, ...json.lokasiList);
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
    document.getElementById('closeCreateTopBtn').addEventListener('click', () => createDialog.close());

    createForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        setVisual('saving', 'Menambah lokasi...', '');
        try {
            const { res, json } = await postJson(URL_CREATE, new FormData(createForm));
            if (!res.ok || json.status !== 'success') {
                setVisual('error', 'Gagal tambah', json.message || '');
                return;
            }
            if (Array.isArray(json.lokasiList)) LOKASI_LIST.splice(0, LOKASI_LIST.length, ...json.lokasiList);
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
            const { res, json } = await postJson(URL_DELETE, fd);
            if (!res.ok || json.status !== 'success') {
                setVisual('error', 'Gagal hapus', json.message || '');
                return;
            }
            if (Array.isArray(json.lokasiList)) LOKASI_LIST.splice(0, LOKASI_LIST.length, ...json.lokasiList);
            activeId = json.lokasi ? Number(json.lokasi.id) : null;
            rebuildSelect();
            fillForm(getActiveRow(), true);
            setVisual('saved', 'Terhapus', json.message || '');
        } catch (_) {
            setVisual('error', 'Error jaringan', '');
        }
    });
})();
</script>
<?= $this->endSection() ?>