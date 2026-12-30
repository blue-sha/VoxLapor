<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfigurasi Sistem</title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            margin: 1.5rem;
            line-height: 1.5;
        }

        nav {
            display: flex;
            gap: 1rem;
            margin-bottom: 0.75rem;
        }

        .example-box {
            margin: 1rem 0 1.5rem;
            padding: 1rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #f9fafb;
        }

        .tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .tab-btn {
            padding: 0.45rem 0.85rem;
            border: 1px solid #374151;
            background: #ffffff;
            color: #111827;
            border-radius: 6px;
            cursor: pointer;
        }

        .tab-btn.active {
            background: #111827;
            color: #ffffff;
            font-weight: 600;
        }

        .option-config {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 1rem;
        }

        .jurusan-filter {
            margin-bottom: 0.9rem;
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .jurusan-filter select {
            padding: 0.4rem 0.65rem;
            border: 1px solid #9ca3af;
            border-radius: 6px;
            min-width: 260px;
        }

        .pils-container {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-items: center;
            margin-top: 1rem;
            gap: 0.65rem;
        }

        .pil {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            background-color: #111827;
            color: #ffffff;
            padding: 0.55rem 0.75rem;
            border-radius: 6px;
            user-select: none;
        }

        .pil[draggable="true"] {
            cursor: grab;
        }

        .pil.dragging {
            opacity: 0.45;
        }

        .pil.drag-over {
            outline: 2px dashed #2563eb;
        }

        .pil.lainnya-pil {
            background-color: #374151;
            border: 1px dashed #9ca3af;
        }

        .pil.disabled-pil {
            opacity: 0.45;
        }

        .pil .remove-btn {
            background: #dc2626;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            padding: 0.15rem 0.45rem;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .pil.tambah {
            background-color: #e5e7eb;
            color: #111827;
            border: 1px dashed #4b5563;
            cursor: pointer;
            justify-content: center;
        }

        .add-inline-form {
            display: inline-flex;
            gap: 0.35rem;
            align-items: center;
        }

        .add-inline-form input {
            padding: 0.35rem 0.5rem;
            border-radius: 4px;
            border: 1px solid #9ca3af;
        }

        .action {
            margin-top: 1rem;
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .status-msg {
            margin-top: 0.75rem;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .pil.editing {
            background-color: #ffffff;
            color: #111827;
            border: 2px solid #2563eb;
            padding: 0.35rem 0.5rem;
        }

        .pil .edit-input {
            width: 100%;
            min-width: 120px;
            padding: 0.25rem 0.45rem;
            border: 1px solid #9ca3af;
            border-radius: 4px;
            font-size: 0.95rem;
            color: #111827;
        }

        .lokasi-layout {
            display: grid;
            grid-template-columns: 1.25fr 1fr;
            gap: 1rem;
            margin-top: 0.75rem;
        }

        .lokasi-card {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 1rem;
            background: #ffffff;
        }

        .lokasi-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
        }

        .lokasi-field {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }

        .lokasi-field.full {
            grid-column: 1 / -1;
        }

        .lokasi-field input,
        .lokasi-field textarea,
        .lokasi-field select {
            padding: 0.48rem 0.65rem;
            border: 1px solid #9ca3af;
            border-radius: 6px;
            font: inherit;
        }

        #adminMapLokasi {
            width: 100%;
            height: 360px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
        }

        .save-status-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-bottom: 0.85rem;
            padding: 0.6rem 0.85rem;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background: #f9fafb;
        }

        .save-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .save-badge.idle {
            background: #e5e7eb;
            color: #374151;
        }

        .save-badge.dirty {
            background: #fef3c7;
            color: #92400e;
        }

        .save-badge.saving {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .save-badge.saved {
            background: #d1fae5;
            color: #065f46;
        }

        .save-badge.error {
            background: #fee2e2;
            color: #991b1b;
        }

        .save-flash {
            animation: savePulse 0.9s ease;
        }

        @keyframes savePulse {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.55);
            }

            100% {
                box-shadow: 0 0 0 12px rgba(16, 185, 129, 0);
            }
        }

        @media (max-width: 900px) {

            .lokasi-layout,
            .lokasi-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <aside>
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
    </aside>

    <!-- CONTOH INPUTAN -->
    <div class="example-box">
        <label for="exampleSelect" id="exampleLabel">Unit Program Studi</label><br>
        <div id="exampleFieldWrapper" style="margin-top: 0.4rem;">
            <select name="example" id="exampleSelect"></select>
        </div>
    </div>

    <!-- TABS & EDITOR PIL -->
    <div id="konfigurasi-container">
        <div class="tabs" id="categoryTabs">
            <?php foreach ($categories as $key => $label): ?>
                <button
                    type="button"
                    class="tab-btn <?= $key === $activeCategory ? 'active' : '' ?>"
                    data-type="<?= esc($key); ?>">
                    <?= esc($label); ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="option-config">
            <div class="jurusan-filter" id="jurusanFilterBox" style="display: none;">
                <label for="jurusanSelect"><strong>Jurusan:</strong></label>
                <select id="jurusanSelect">
                    <?php foreach ($jurusanList as $jurusan): ?>
                        <option value="<?= esc($jurusan['id']); ?>">
                            <?= esc($jurusan['label']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <form id="configForm" action="<?= base_url('admin/settings/save'); ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="kategori" id="kategoriInput" value="<?= esc($activeCategory); ?>">
                <input type="hidden" name="parent_id" id="parentIdInput" value="<?= esc((string) ($defaultJurusanId ?? '')); ?>">
                <input type="hidden" name="items_json" id="itemsJsonInput">
                <input type="hidden" name="deleted_ids_json" id="deletedIdsJsonInput">

                <div id="lainnyaToggleWrapper">
                    <input type="checkbox" name="use_lainnya" id="lainnyaToggle" value="1">
                    <label for="lainnyaToggle">Gunakan Pilihan "Lainnya" (tidak dapat dihapus/diedit langsung)</label>
                </div>


                <div class="pils-container" id="pilsContainer"></div>

                <div class="action">
                    <button type="button" id="resetBtn">Reset</button>
                    <button type="submit" id="saveBtn">Simpan Perubahan</button>
                </div>

                <div class="status-msg" id="statusMsg"></div>
            </form>
        </div>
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
        const exampleLabel = document.getElementById('exampleLabel');
        const exampleFieldWrapper = document.getElementById('exampleFieldWrapper');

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

        function renderExampleInput() {
            const strict = isStrictCategory(currentCategory);
            const state = getActiveState();
            const jurusanLabel = JURUSAN_LIST.find((j) => String(j.id) === String(currentJurusanId))?.label || '';

            exampleLabel.textContent = currentCategory === 'program studi' ?
                `${CATEGORIES[currentCategory] || currentCategory} (${jurusanLabel})` :
                (CATEGORIES[currentCategory] || currentCategory);

            const activeItems = (state?.items || []).filter((item) => {
                if (strict) {
                    return !item.isLainnya && Number(item.is_aktif) === 1;
                }
                return item.isLainnya ? state.useLainnya : Number(item.is_aktif) === 1;
            });

            exampleFieldWrapper.innerHTML = '';

            const select = document.createElement('select');
            select.id = 'exampleSelect';
            select.name = 'example';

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

                        const textInput = document.createElement('input');
                        textInput.type = 'text';
                        textInput.placeholder = `Masukkan ${CATEGORIES[currentCategory] || currentCategory} lainnya...`;
                        textInput.style.marginRight = '0.5rem';

                        const backBtn = document.createElement('button');
                        backBtn.type = 'button';
                        backBtn.textContent = 'Kembali ke pilihan';
                        backBtn.addEventListener('click', () => renderExampleInput());

                        exampleFieldWrapper.appendChild(textInput);
                        exampleFieldWrapper.appendChild(backBtn);
                        textInput.focus();
                    }
                });
            }

            exampleFieldWrapper.appendChild(select);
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
                    removeBtn.textContent = 'X';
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
            } else {
                const addPil = document.createElement('span');
                addPil.className = 'pil tambah';
                addPil.textContent = '+ Tambah';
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

</body>

</html>