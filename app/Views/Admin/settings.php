<?= $this->extend('layout/main') ?>
<?= $this->section('styles') ?>
<style>
    .cfg { max-width: 1140px; margin: 1.5rem auto 4rem; padding: 0 1rem 0 6.5rem; }
    .cfg-head { padding: 1rem 1.5rem; border-bottom: 2px solid var(--glass-primary); }
    .cfg-head span { color: var(--gt-accent-text); }
    .cfg-top { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 1rem; }
    .cfg .tabs { display: flex; flex-wrap: wrap; gap: .75rem; }
    .cfg .tab-btn { min-width: 6.5rem; padding: .6rem 1rem; border: 1px solid var(--gt-border); border-radius: .75rem;
        background: var(--gt-surface); color: var(--gt-ink); font-weight: 600; transition: translate .2s, border-color .2s, background-color .2s; }
    .cfg .tab-btn:hover { translate: 0 -2px; border-color: var(--glass-primary); }
    .cfg .tab-btn.active { background: var(--glass-primary); border-color: var(--glass-primary); color: #2a1600; }
    .jurusan-filter { flex-direction: column; min-width: min(100%, 15rem); padding: .75rem; border: 1px solid var(--gt-border);
        border-radius: 1rem; background: var(--gt-surface); }
    .jurusan-filter label { font-size: 1.15rem; font-weight: 700; margin-bottom: .4rem; }
    .pils-container { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .75rem 1.25rem; margin-top: 1rem; }
    .pil { display: flex; align-items: center; justify-content: space-between; gap: .5rem; min-height: 2.75rem; padding: .4rem .5rem .4rem .75rem;
        border: 1px solid var(--gt-border); border-radius: .5rem; background: var(--gt-field); color: var(--gt-ink);
        font-weight: 600; font-size: .9rem; user-select: none; overflow-wrap: anywhere; transition: border-color .2s, translate .2s; }
    .pil[draggable="true"] { cursor: grab; }
    .pil[draggable="true"]:hover { translate: 0 -2px; border-color: var(--glass-primary); }
    .pil.dragging, .pil.disabled-pil { opacity: .5; }
    .pil.drag-over { outline: 2px dashed var(--glass-primary); }
    .pil.editing { border: 2px solid var(--glass-primary); }
    .pil .edit-input, .add-inline-form input { width: 100%; min-width: 0; padding: .35rem .6rem; border: 1px solid var(--gt-border);
        border-radius: .5rem; background: var(--gt-pop); color: var(--gt-ink); }
    .pil .remove-btn { display: grid; place-items: center; flex: 0 0 1.5rem; height: 1.5rem; border: 1px solid var(--gt-border); border-radius: .25rem;
        background: #fff; color: #172033; }
    .pil .remove-btn:hover { background: #b42318; color: #fff; }
    .cfg-actions { display: flex; flex-wrap: wrap; justify-content: space-between; gap: .75rem; margin-top: 1.25rem; }
    .cfg-actions .btn { border-radius: .6rem; padding: .6rem 1.25rem; }
    #addSlot { flex: 0 1 17rem; }
    .cfg-add { width: 100%; }
    .add-inline-form { display: flex; gap: .4rem; }
    @media (max-width: 991.98px) { .pils-container { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 575.98px) { .pils-container { grid-template-columns: 1fr; } .cfg { padding-left: 5.5rem; } }
</style>
<?= $this->endsection() ?>

<?= $this->section('content') ?>
    <div class="cfg">
        <section class="glass-card" id="konfigurasi-container" aria-labelledby="cfg-title">
            <div class="cfg-head">
                <h1 class="h3 fw-bold mb-0" id="cfg-title">Konfigurasi <span>Sistem</span></h1>
            </div>
            <div class="p-3 p-md-4">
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
        </section>
    </div>

    <script>
        const CATEGORIES = <?= json_encode($categories, JSON_UNESCAPED_UNICODE); ?>;
        const INITIAL_DATA = <?= json_encode($groupedOptions, JSON_UNESCAPED_UNICODE); ?>;
        const JURUSAN_LIST = <?= json_encode($jurusanList, JSON_UNESCAPED_UNICODE); ?>;
        const PRODI_BY_JURUSAN = <?= json_encode($prodiByJurusan, JSON_UNESCAPED_UNICODE); ?>;
        const STRICT_CATEGORIES = ['jurusan', 'program studi'];

        const originalFlatState = {};
        const workingFlatState = {};
        const originalProdiState = {};
        const workingProdiState = {};

        function isStrictCategory(cat) {
            return STRICT_CATEGORIES.includes(cat);
        }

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
                original: {
                    items: JSON.parse(JSON.stringify(cloned)),
                    useLainnya,
                },
                working: {
                    items: JSON.parse(JSON.stringify(cloned)),
                    useLainnya,
                    deletedIds: [],
                },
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
            if (cat !== 'program studi') {
                initFlatCategory(cat);
            }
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

        function getActiveState() {
            if (currentCategory === 'program studi') {
                if (!workingProdiState[currentJurusanId]) {
                    initProdiJurusan(currentJurusanId);
                }
                return workingProdiState[currentJurusanId];
            }
            if (!workingFlatState[currentCategory]) {
                initFlatCategory(currentCategory);
            }
            return workingFlatState[currentCategory];
        }

        function getOriginalState() {
            if (currentCategory === 'program studi') {
                return originalProdiState[currentJurusanId];
            }
            return originalFlatState[currentCategory];
        }

        function renderPils() {
            const isProdi = currentCategory === 'program studi';
            const strict = isStrictCategory(currentCategory);

            if (jurusanFilterBox) {
                jurusanFilterBox.style.display = isProdi ? 'flex' : 'none';
            }
            if (isProdi && jurusanSelect && currentJurusanId) {
                jurusanSelect.value = currentJurusanId;
            }

            if (lainnyaToggleWrapper) {
                lainnyaToggleWrapper.style.display = strict ? 'none' : 'block';
            }
            if (lainnyaToggle) {
                lainnyaToggle.disabled = strict;
            }

            kategoriInput.value = currentCategory;
            if (parentIdInput) {
                parentIdInput.value = isProdi ? currentJurusanId : '';
            }

            const state = getActiveState();
            if (lainnyaToggle) {
                lainnyaToggle.checked = strict ? false : Boolean(state.useLainnya);
            }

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
                        if (trimmed !== '' && (strict || trimmed.toLowerCase() !== 'lainnya')) {
                            item.label = trimmed;
                        }
                        editingIndex = null;
                        renderAll();
                    };

                    editInput.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            commitEdit();
                        } else if (e.key === 'Escape') {
                            e.preventDefault();
                            editingIndex = null;
                            renderAll();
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
                textSpan.textContent = isLockedLainnya && !state.useLainnya ?
                    `${item.label} (Nonaktif)` :
                    item.label;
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
                        if (item.id !== null && item.id > 0) {
                            state.deletedIds.push(item.id);
                        }
                        state.items.splice(index, 1);
                        editingIndex = null;
                        renderAll();
                    });
                    pil.appendChild(removeBtn);
                }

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
                pil.addEventListener('dragleave', () => pil.classList.remove('drag-over'));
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
                addSlot.appendChild(addBox);
                input.focus();
            } else {
                const addPil = document.createElement('button');
                addPil.type = 'button';
                addPil.className = 'btn btn-glass-secondary cfg-add';
                addPil.innerHTML = '<i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Tambah Data';
                addPil.addEventListener('click', () => {
                    isAddingNew = true;
                    renderPils();
                });
                addSlot.appendChild(addPil);
            }

            itemsJsonInput.value = JSON.stringify(state.items);
            deletedIdsJsonInput.value = JSON.stringify(state.deletedIds);
        }

        function renderAll() {
            renderPils();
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

        if (jurusanSelect) {
            jurusanSelect.addEventListener('change', () => {
                currentJurusanId = jurusanSelect.value;
                isAddingNew = false;
                editingIndex = null;
                statusMsg.textContent = '';
                renderAll();
            });
        }

        if (lainnyaToggle) {
            lainnyaToggle.addEventListener('change', () => {
                if (isStrictCategory(currentCategory)) return;
                const state = getActiveState();
                state.useLainnya = lainnyaToggle.checked;
                const lainnyaItem = state.items.find((i) => i.isLainnya);
                if (lainnyaItem) lainnyaItem.is_aktif = state.useLainnya ? 1 : 0;
                renderAll();
            });
        }

        resetBtn.addEventListener('click', () => {
            const base = getOriginalState();
            if (!base) return;
            const resetCopy = {
                items: JSON.parse(JSON.stringify(base.items)),
                useLainnya: isStrictCategory(currentCategory) ? false : base.useLainnya,
                deletedIds: [],
            };
            if (currentCategory === 'program studi') {
                workingProdiState[currentJurusanId] = resetCopy;
            } else {
                workingFlatState[currentCategory] = resetCopy;
            }
            isAddingNew = false;
            editingIndex = null;
            statusMsg.textContent = 'Perubahan dikembalikan ke kondisi tersimpan.';
            renderAll();
        });

        configForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const state = getActiveState();
            state.items.forEach((it, idx) => {
                it.urutan = idx + 1;
            });

            itemsJsonInput.value = JSON.stringify(state.items);
            deletedIdsJsonInput.value = JSON.stringify(state.deletedIds);
            if (parentIdInput) {
                parentIdInput.value = currentCategory === 'program studi' ? currentJurusanId : '';
            }

            try {
                const response = await fetch(configForm.action, {
                    method: 'POST',
                    body: new FormData(configForm),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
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
    </script>
<?= $this->endsection() ?>