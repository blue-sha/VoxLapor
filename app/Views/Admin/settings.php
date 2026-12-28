<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    .cfg-page {
        padding: 3.5rem 1.25rem 4.5rem;
    }

    @media (min-width: 768px) {
        .cfg-page {
            padding: 4.5rem 3.5rem 5.5rem;
        }
    }

    .cfg-tab-btn {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: rgba(255, 255, 255, 0.85);
        border-radius: 0.7rem;
        padding: 0.5rem 1.15rem;
        font-weight: 600;
        font-size: 0.92rem;
        transition: all 0.2s ease;
    }

    .cfg-tab-btn:hover {
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
    }

    .cfg-tab-btn.active {
        background: linear-gradient(90deg, rgba(251, 191, 73, 0.28) 0%, rgba(252, 138, 0, 0.35) 100%);
        border-color: #fbbf24;
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(252, 148, 6, 0.25);
    }

    .cfg-preview-box {
        background: rgba(0, 0, 0, 0.22);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 1rem;
        padding: 0.85rem 1rem;
        min-width: 240px;
    }

    .cfg-preview-select,
    .cfg-preview-input {
        width: 100%;
        background-color: rgba(0, 0, 0, 0.35) !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        border-radius: 0.65rem !important;
        color: #ffffff !important;
        padding: 0.45rem 0.75rem !important;
        font-size: 0.9rem;
    }

    .cfg-preview-select option {
        background-color: #1f2937;
        color: #ffffff;
    }

    .jurusan-filter {
        margin-bottom: 0.9rem;
        display: flex;
        gap: 0.5rem;
        align-items: center;
        color: #ffffff;
    }

    .jurusan-filter select {
        min-width: 260px;
        width: auto;
    }

    .pils-container {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.75rem;
        margin-top: 1rem;
    }

    @media (min-width: 768px) {
        .pils-container {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    .pil {
        background: rgba(18, 20, 32, 0.55);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 0.65rem;
        padding: 0.65rem 0.9rem;
        color: #ffffff;
        font-weight: 500;
        font-size: 0.92rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        cursor: grab;
        user-select: none;
        transition: all 0.18s ease;
    }

    .pil:hover {
        border-color: rgba(251, 191, 36, 0.65);
        background: rgba(255, 255, 255, 0.08);
    }

    .pil.dragging {
        opacity: 0.5;
        cursor: grabbing;
    }

    .pil.drag-over {
        border-color: #FC9406;
        box-shadow: 0 0 0 2px rgba(252, 148, 6, 0.35);
    }

    .pil.lainnya-pil {
        background: rgba(255, 255, 255, 0.06);
        border-style: dashed;
        border-color: rgba(255, 255, 255, 0.32);
        color: rgba(255, 255, 255, 0.85);
        cursor: default;
    }

    .pil.disabled-pil {
        opacity: 0.45;
    }

    .pil.editing {
        cursor: text;
        border-color: #fbbf24;
        background: rgba(0, 0, 0, 0.45);
    }

    .pil .edit-input {
        width: 100%;
        background: transparent;
        border: none;
        color: #ffffff;
        outline: none;
        font-size: 0.92rem;
    }

    .pil .remove-btn {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #ffffff;
        border-radius: 0.4rem;
        width: 24px;
        height: 24px;
        line-height: 1;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }

    .pil .remove-btn:hover {
        background: rgba(239, 68, 68, 0.85);
        border-color: #ef4444;
    }

    .pil.tambah {
        grid-column: 1 / -1;
        justify-content: center;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #ffffff;
        font-weight: 600;
        cursor: pointer;
        padding: 0.75rem 1rem;
    }

    .pil.tambah:hover {
        border-color: #fbbf24;
        background: rgba(252, 148, 6, 0.16);
    }

    .add-inline-form {
        grid-column: 1 / -1;
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        background: rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(251, 191, 36, 0.55);
        border-radius: 0.75rem;
        padding: 0.65rem 0.85rem;
    }

    .add-inline-form input {
        flex: 1 1 200px;
        background: rgba(0, 0, 0, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 0.55rem;
        padding: 0.45rem 0.75rem;
        color: #ffffff;
        outline: none;
    }

    .add-inline-form button {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #ffffff;
        border-radius: 0.55rem;
        padding: 0.45rem 0.9rem;
        font-weight: 600;
        cursor: pointer;
    }

    .cfg-checkbox {
        accent-color: #FC9406;
        width: 16px;
        height: 16px;
        cursor: pointer;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container cfg-page">
    <section class="glass-card-orange overflow-hidden" id="konfigurasi-container">
        <!-- Header Panel -->
        <div class="px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-bottom: 1.5px solid rgba(255, 162, 0, 0.85);">
            <h1 class="h4 fw-bold text-white mb-0">
                Konfigurasi <span style="color: #FC9406;">Sistem</span>
            </h1>
            <span class="small text-white-50">Klik 2x pada opsi untuk mengedit atau seret untuk mengubah urutan</span>
        </div>

        <div class="p-4 p-md-4">
            <!-- Baris Atas: Tab Kategori di Kiri & Pratinjau Input di Kanan -->
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-start gap-3 mb-4">
                <div class="tabs d-flex flex-wrap gap-2" id="categoryTabs">
                    <?php foreach ($categories as $key => $label): ?>
                        <button
                            type="button"
                            class="cfg-tab-btn tab-btn <?= $key === $activeCategory ? 'active' : '' ?>"
                            data-type="<?= esc($key); ?>">
                            <?= esc($label); ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="cfg-preview-box">
                    <div id="exampleLabel" class="small fw-semibold text-white mb-2">
                        <?= esc($categories[$activeCategory] ?? $activeCategory); ?>
                    </div>
                    <div id="exampleFieldWrapper" class="d-flex align-items-center gap-2"></div>
                </div>
            </div>

            <!-- Form Konfigurasi Opsi -->
            <div class="option-config">
                <div class="jurusan-filter" id="jurusanFilterBox" style="display: none;">
                    <label for="jurusanSelect"><strong>Jurusan:</strong></label>
                    <select id="jurusanSelect" class="cfg-preview-select">
                        <?php foreach ($jurusanList as $jurusan): ?>
                            <option value="<?= esc($jurusan['id']); ?>"><?= esc($jurusan['label']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <form id="configForm" action="<?= base_url('admin/settings/save'); ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="kategori" id="kategoriInput" value="<?= esc($activeCategory); ?>">
                    <input type="hidden" name="parent_id" id="parentIdInput">
                    <input type="hidden" name="items_json" id="itemsJsonInput">
                    <input type="hidden" name="deleted_ids_json" id="deletedIdsJsonInput">

                    <div class="d-flex align-items-center gap-2 mb-2" id="lainnyaToggleWrapper">
                        <input type="checkbox" name="use_lainnya" id="lainnyaToggle" class="cfg-checkbox" value="1">
                        <label for="lainnyaToggle" class="text-white small fw-medium mb-0" style="cursor: pointer;">
                            Gunakan Pilihan "Lainnya" <span class="text-white-50">(Tidak dapat dihapus/diedit langsung)</span>
                        </label>
                    </div>

                    <div class="pils-container" id="pilsContainer"></div>

                    <div class="action d-flex flex-wrap justify-content-end gap-2 mt-4 pt-3" style="border-top: 1px solid rgba(255, 255, 255, 0.14);">
                        <button type="button" id="resetBtn" class="btn btn-glass-secondary btn-sm px-4 py-2 d-inline-flex align-items-center gap-2">
                            <i class="bi bi-arrow-clockwise" aria-hidden="true"></i>
                            <span>Reset</span>
                        </button>
                        <button type="submit" id="saveBtn" class="btn btn-glass-primary btn-sm px-4 py-2 d-inline-flex align-items-center gap-2">
                            <i class="bi bi-floppy-fill" aria-hidden="true"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>

                    <div class="status-msg small text-warning mt-3" id="statusMsg" role="status" aria-live="polite"></div>
                </form>
            </div>
        </div>
    </section>
</div>

<script>
    const CATEGORIES = <?= json_encode($categories, JSON_UNESCAPED_UNICODE); ?>;
    const INITIAL_DATA = <?= json_encode($groupedOptions, JSON_UNESCAPED_UNICODE); ?>;
    const JURUSAN_LIST = <?= json_encode($jurusanList, JSON_UNESCAPED_UNICODE); ?>;
    const PRODI_BY_JURUSAN = <?= json_encode($prodiByJurusan, JSON_UNESCAPED_UNICODE); ?>;
    const STRICT_CATEGORIES = ['jurusan', 'program studi']; // tanpa opsi "Lainnya"

    // Snapshot data asli per kategori untuk fitur Reset
    const originalState = {};
    // State aktif (belum disimpan) per kategori: { items: [], useLainnya: bool, deletedIds: [] }
    const workingState = {};

    function cloneItems(rows) {
        return (rows || []).map((row, idx) => ({
            id: row.id !== null && row.id !== undefined ? Number(row.id) : null,
            parent_id: row.parent_id !== null && row.parent_id !== undefined ? Number(row.parent_id) : null,
            label: String(row.label),
            urutan: row.urutan !== null && row.urutan !== undefined ? Number(row.urutan) : idx + 1,
            is_aktif: Number(row.is_aktif ?? 1),
            isLainnya: String(row.label).trim().toLowerCase() === 'lainnya',
            tempKey: `item_${Date.now()}_${Math.random().toString(36).slice(2, 7)}_${idx}`,
        }));
    }

    // key: nama kategori, atau "prodi_<idJurusan>" untuk program studi
    function initCategoryState(key) {
        const isProdi = key.startsWith('prodi_');
        const strict = isProdi || STRICT_CATEGORIES.includes(key);
        let items = cloneItems(isProdi ? PRODI_BY_JURUSAN[key.slice(6)] : INITIAL_DATA[key]);

        if (strict) {
            items = items.filter((i) => !i.isLainnya);
        } else if (!items.some((i) => i.isLainnya)) {
            items.push({
                id: null,
                parent_id: null,
                label: 'Lainnya',
                urutan: items.length + 1,
                is_aktif: 1,
                isLainnya: true,
                tempKey: `lainnya_${key}`,
            });
        }

        const useLainnya = !strict && Number(items.find((i) => i.isLainnya).is_aktif) === 1;

        originalState[key] = {
            items: JSON.parse(JSON.stringify(items)),
            useLainnya,
        };
        workingState[key] = {
            items: JSON.parse(JSON.stringify(items)),
            useLainnya,
            deletedIds: [],
        };
    }

    Object.keys(CATEGORIES).filter((c) => c !== 'program studi').forEach(initCategoryState);
    JURUSAN_LIST.forEach((j) => initCategoryState(`prodi_${j.id}`));

    let currentCategory = <?= json_encode($activeCategory); ?>;
    let currentJurusanId = String(JURUSAN_LIST[0]?.id ?? '');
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
    const exampleLabel = document.getElementById('exampleLabel');
    const exampleFieldWrapper = document.getElementById('exampleFieldWrapper');

    const stateKey = () => currentCategory === 'program studi' ? `prodi_${currentJurusanId}` : currentCategory;

    function getState() {
        if (!workingState[stateKey()]) initCategoryState(stateKey());
        return workingState[stateKey()];
    }

    function renderExampleInput() {
        const state = getState();
        const catTitle = CATEGORIES[currentCategory] || currentCategory;
        const jurusan = JURUSAN_LIST.find((j) => String(j.id) === currentJurusanId);
        exampleLabel.textContent = currentCategory === 'program studi' && jurusan ?
            `${catTitle} (${jurusan.label})` :
            catTitle;

        const activeItems = state.items.filter((item) => {
            if (item.isLainnya) {
                return state.useLainnya;
            }
            return Number(item.is_aktif) === 1;
        });

        exampleFieldWrapper.innerHTML = '';

        const select = document.createElement('select');
        select.id = 'exampleSelect';
        select.name = 'example';
        select.className = 'form-select cfg-preview-select';

        const placeholderOpt = document.createElement('option');
        placeholderOpt.value = '';
        placeholderOpt.textContent = `Pilih ${catTitle.toLowerCase()}`;
        select.appendChild(placeholderOpt);

        activeItems.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.label;
            opt.textContent = item.label;
            opt.dataset.isLainnya = item.isLainnya ? '1' : '0';
            select.appendChild(opt);
        });

        select.addEventListener('change', () => {
            const selectedOpt = select.options[select.selectedIndex];
            const isLainnyaSelected = selectedOpt && selectedOpt.dataset.isLainnya === '1';

            if (isLainnyaSelected) {
                exampleFieldWrapper.innerHTML = '';

                const textInput = document.createElement('input');
                textInput.type = 'text';
                textInput.id = 'exampleTextInput';
                textInput.name = 'example_custom';
                textInput.className = 'form-control cfg-preview-input';
                textInput.placeholder = `Masukkan ${catTitle.toLowerCase()} lainnya...`;

                const backBtn = document.createElement('button');
                backBtn.type = 'button';
                backBtn.className = 'btn btn-glass-secondary btn-sm px-2 py-1 flex-shrink-0';
                backBtn.textContent = 'Kembali';
                backBtn.addEventListener('click', () => renderExampleInput());

                exampleFieldWrapper.appendChild(textInput);
                exampleFieldWrapper.appendChild(backBtn);
                textInput.focus();
            }
        });

        exampleFieldWrapper.appendChild(select);
    }

    function renderPils() {
        const state = getState();
        const isProdi = currentCategory === 'program studi';
        const strict = STRICT_CATEGORIES.includes(currentCategory);

        jurusanFilterBox.style.display = isProdi ? 'flex' : 'none';
        lainnyaToggleWrapper.classList.toggle('d-none', strict);
        lainnyaToggle.disabled = strict;
        kategoriInput.value = currentCategory;
        parentIdInput.value = isProdi ? currentJurusanId : '';
        lainnyaToggle.checked = state.useLainnya;

        pilsContainer.innerHTML = '';

        state.items.forEach((item, index) => {
            const isEditingThis = !item.isLainnya && editingIndex === index;

            const pil = document.createElement('span');
            pil.className = 'pil';
            pil.draggable = !isEditingThis;
            pil.dataset.index = String(index);

            if (item.isLainnya) {
                pil.classList.add('lainnya-pil');
                if (!state.useLainnya) {
                    pil.classList.add('disabled-pil');
                }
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
                    if (trimmed !== '' && trimmed.toLowerCase() !== 'lainnya') {
                        item.label = trimmed;
                    }
                    editingIndex = null;
                    renderAll();
                };

                const cancelEdit = () => {
                    if (committed) return;
                    committed = true;
                    editingIndex = null;
                    renderAll();
                };

                editInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        commitEdit();
                    } else if (e.key === 'Escape') {
                        e.preventDefault();
                        cancelEdit();
                    }
                });

                editInput.addEventListener('blur', commitEdit);

                pil.appendChild(editInput);
                pilsContainer.appendChild(pil);
                editInput.focus();
                editInput.select();
                return;
            }

            const textSpan = document.createElement('span');
            textSpan.textContent = item.isLainnya && !state.useLainnya ?
                `${item.label} (Nonaktif)` :
                item.label;
            if (!item.isLainnya) {
                textSpan.title = 'Klik 2x untuk mengedit';
            }
            pil.appendChild(textSpan);

            // Double-click untuk mengedit pil biasa
            if (!item.isLainnya) {
                pil.addEventListener('dblclick', (e) => {
                    e.stopPropagation();
                    isAddingNew = false;
                    editingIndex = index;
                    renderPils();
                });

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'remove-btn';
                removeBtn.textContent = '×';
                removeBtn.title = 'Hapus opsi';
                removeBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (item.id !== null && item.id > 0) {
                        state.deletedIds.push(item.id);
                    }
                    state.items.splice(index, 1);
                    editingIndex = null;
                    renderAll();
                });
                pil.appendChild(removeBtn);
            }

            // Drag and drop events
            pil.addEventListener('dragstart', () => {
                draggedIndex = index;
                pil.classList.add('dragging');
            });

            pil.addEventListener('dragend', () => {
                draggedIndex = null;
                pil.classList.remove('dragging');
                pilsContainer.querySelectorAll('.pil').forEach((el) => el.classList.remove('drag-over'));
            });

            pil.addEventListener('dragover', (e) => {
                e.preventDefault();
                pil.classList.add('drag-over');
            });

            pil.addEventListener('dragleave', () => {
                pil.classList.remove('drag-over');
            });

            pil.addEventListener('drop', (e) => {
                e.preventDefault();
                pil.classList.remove('drag-over');
                if (draggedIndex === null || draggedIndex === index) return;

                const [movedItem] = state.items.splice(draggedIndex, 1);
                state.items.splice(index, 0, movedItem);
                state.items.forEach((it, idx) => {
                    it.urutan = idx + 1;
                });
                draggedIndex = null;
                renderAll();
            });

            pilsContainer.appendChild(pil);
        });

        // Tombol / form inline "+ Tambah Data"
        if (isAddingNew) {
            const addBox = document.createElement('div');
            addBox.className = 'add-inline-form';

            const input = document.createElement('input');
            input.type = 'text';
            input.placeholder = 'Nama opsi baru...';

            const confirmBtn = document.createElement('button');
            confirmBtn.type = 'button';
            confirmBtn.textContent = 'OK';

            const cancelAddBtn = document.createElement('button');
            cancelAddBtn.type = 'button';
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
            cancelAddBtn.addEventListener('click', () => {
                isAddingNew = false;
                renderAll();
            });
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    submitNewOption();
                } else if (e.key === 'Escape') {
                    isAddingNew = false;
                    renderAll();
                }
            });

            addBox.appendChild(input);
            addBox.appendChild(confirmBtn);
            addBox.appendChild(cancelAddBtn);
            pilsContainer.appendChild(addBox);
            input.focus();
        } else if (!isProdi || currentJurusanId) {
            const addPil = document.createElement('span');
            addPil.className = 'pil tambah';
            addPil.innerHTML = '<i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Data';
            addPil.addEventListener('click', () => {
                isAddingNew = true;
                renderPils();
            });
            pilsContainer.appendChild(addPil);
        }

        itemsJsonInput.value = JSON.stringify(state.items);
        deletedIdsJsonInput.value = JSON.stringify(state.deletedIds);
    }

    function renderAll() {
        renderPils();
        renderExampleInput();
    }

    // Ganti tab kategori
    tabsContainer.addEventListener('click', (e) => {
        const btn = e.target.closest('.tab-btn');
        if (!btn) return;

        currentCategory = btn.dataset.type;
        isAddingNew = false;
        editingIndex = null;
        statusMsg.textContent = '';

        tabsContainer.querySelectorAll('.tab-btn').forEach((b) => {
            b.classList.toggle('active', b === btn);
        });

        renderAll();
    });

    // Ganti jurusan (khusus tab Program Studi)
    jurusanSelect.addEventListener('change', () => {
        currentJurusanId = jurusanSelect.value;
        isAddingNew = false;
        editingIndex = null;
        statusMsg.textContent = '';
        renderAll();
    });

    // Toggle checkbox "Lainnya"
    lainnyaToggle.addEventListener('change', () => {
        if (STRICT_CATEGORIES.includes(currentCategory)) return;
        const state = getState();
        state.useLainnya = lainnyaToggle.checked;
        const lainnyaItem = state.items.find((i) => i.isLainnya);
        if (lainnyaItem) {
            lainnyaItem.is_aktif = state.useLainnya ? 1 : 0;
        }
        renderAll();
    });

    // Tombol Reset perubahan belum tersimpan
    resetBtn.addEventListener('click', () => {
        const base = originalState[stateKey()];
        workingState[stateKey()] = {
            items: JSON.parse(JSON.stringify(base.items)),
            useLainnya: base.useLainnya,
            deletedIds: [],
        };
        isAddingNew = false;
        editingIndex = null;
        statusMsg.textContent = 'Perubahan pada kategori ini dikembalikan ke kondisi tersimpan.';
        renderAll();
    });

    // Simpan perubahan via fetch POST ke Controller
    configForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const state = getState();
        // Dicatat sebelum fetch: pengguna bisa pindah tab saat menunggu respons
        const key = stateKey();
        const category = currentCategory;
        const jurusanId = currentJurusanId;

        state.items.forEach((it, idx) => {
            it.urutan = idx + 1;
        });

        itemsJsonInput.value = JSON.stringify(state.items);
        deletedIdsJsonInput.value = JSON.stringify(state.deletedIds);

        const formData = new FormData(configForm);

        try {
            const response = await fetch(configForm.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            const result = await response.json();

            if (!response.ok || result.status !== 'success') {
                statusMsg.textContent = result.message || 'Gagal menyimpan perubahan.';
                return;
            }

            // Perbarui data sumber, originalState, dan workingState dari data terbaru DB
            if (category === 'program studi') {
                PRODI_BY_JURUSAN[jurusanId] = result.data || [];
            } else {
                INITIAL_DATA[category] = result.data || [];
            }
            initCategoryState(key);
            isAddingNew = false;
            editingIndex = null;
            statusMsg.textContent = result.message || 'Berhasil disimpan.';
            renderAll();
        } catch (err) {
            statusMsg.textContent = 'Terjadi kesalahan jaringan saat menyimpan.';
        }
    });

    renderAll();
</script>
<?= $this->endSection() ?>