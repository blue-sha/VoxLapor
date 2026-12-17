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
    </style>
</head>

<body>
    <aside>
        <nav>
            <a href="<?= base_url('beranda'); ?>">Beranda</a>
            <a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a>
            <a href="<?= base_url('admin/users'); ?>">Pengguna</a>
            <a href="<?= url_to('logout') ?>">Logout</a>
        </nav>
        <nav>
            <a href="<?= base_url('lapor'); ?>">Input Form</a>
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
            <form id="configForm" action="<?= base_url('admin/settings/save'); ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="kategori" id="kategoriInput" value="<?= esc($activeCategory); ?>">
                <input type="hidden" name="items_json" id="itemsJsonInput">
                <input type="hidden" name="deleted_ids_json" id="deletedIdsJsonInput">

                <div>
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

        // Snapshot data asli per kategori untuk fitur Reset
        const originalState = {};
        // State aktif (belum disimpan) per kategori: { items: [], useLainnya: bool, deletedIds: [] }
        const workingState = {};

        function cloneItems(rows) {
            return (rows || []).map((row, idx) => ({
                id: row.id !== null && row.id !== undefined ? Number(row.id) : null,
                label: String(row.label),
                urutan: row.urutan !== null && row.urutan !== undefined ? Number(row.urutan) : idx + 1,
                is_aktif: Number(row.is_aktif ?? 1),
                isLainnya: String(row.label).trim().toLowerCase() === 'lainnya',
                tempKey: `item_${Date.now()}_${Math.random().toString(36).slice(2, 7)}_${idx}`,
            }));
        }

        function initCategoryState(cat) {
            const raw = INITIAL_DATA[cat] || [];
            const cloned = cloneItems(raw);

            // Pastikan "Lainnya" selalu ada di state
            const hasLainnya = cloned.some((i) => i.isLainnya);
            if (!hasLainnya) {
                cloned.push({
                    id: null,
                    label: 'Lainnya',
                    urutan: cloned.length + 1,
                    is_aktif: 1,
                    isLainnya: true,
                    tempKey: `lainnya_${cat}`,
                });
            }

            const lainnyaItem = cloned.find((i) => i.isLainnya);
            const useLainnya = lainnyaItem ? Number(lainnyaItem.is_aktif) === 1 : true;

            originalState[cat] = {
                items: JSON.parse(JSON.stringify(cloned)),
                useLainnya,
            };
            workingState[cat] = {
                items: JSON.parse(JSON.stringify(cloned)),
                useLainnya,
                deletedIds: [],
            };
        }

        Object.keys(CATEGORIES).forEach(initCategoryState);

        let currentCategory = <?= json_encode($activeCategory); ?>;
        let isAddingNew = false;
        let editingIndex = null;
        let draggedIndex = null;

        const tabsContainer = document.getElementById('categoryTabs');
        const kategoriInput = document.getElementById('kategoriInput');
        const itemsJsonInput = document.getElementById('itemsJsonInput');
        const deletedIdsJsonInput = document.getElementById('deletedIdsJsonInput');
        const lainnyaToggle = document.getElementById('lainnyaToggle');
        const pilsContainer = document.getElementById('pilsContainer');
        const resetBtn = document.getElementById('resetBtn');
        const configForm = document.getElementById('configForm');
        const statusMsg = document.getElementById('statusMsg');
        const exampleLabel = document.getElementById('exampleLabel');
        const exampleFieldWrapper = document.getElementById('exampleFieldWrapper');

        function renderExampleInput() {
            const state = workingState[currentCategory];
            exampleLabel.textContent = CATEGORIES[currentCategory] || currentCategory;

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

            const placeholderOpt = document.createElement('option');
            placeholderOpt.value = '';
            placeholderOpt.textContent = `-- Pilih ${CATEGORIES[currentCategory]} --`;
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
                    textInput.placeholder = `Masukkan ${CATEGORIES[currentCategory]} lainnya...`;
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

            exampleFieldWrapper.appendChild(select);
        }

        function renderPils() {
            const state = workingState[currentCategory];
            kategoriInput.value = currentCategory;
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
                    removeBtn.textContent = 'X';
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

            // Tombol / form inline "+ Tambah"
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

        // Ganti tab kategori
        tabsContainer.addEventListener('click', (e) => {
            const btn = e.target.closest('.tab-btn');
            if (!btn) return;

            currentCategory = btn.dataset.type;
            isAddingNew = false;
            statusMsg.textContent = '';

            tabsContainer.querySelectorAll('.tab-btn').forEach((b) => {
                b.classList.toggle('active', b === btn);
            });

            renderAll();
        });

        // Toggle checkbox "Lainnya"
        lainnyaToggle.addEventListener('change', () => {
            const state = workingState[currentCategory];
            state.useLainnya = lainnyaToggle.checked;
            const lainnyaItem = state.items.find((i) => i.isLainnya);
            if (lainnyaItem) {
                lainnyaItem.is_aktif = state.useLainnya ? 1 : 0;
            }
            renderAll();
        });

        // Tombol Reset perubahan belum tersimpan
        resetBtn.addEventListener('click', () => {
            const base = originalState[currentCategory];
            workingState[currentCategory] = {
                items: JSON.parse(JSON.stringify(base.items)),
                useLainnya: base.useLainnya,
                deletedIds: [],
            };
            isAddingNew = false;
            statusMsg.textContent = 'Perubahan pada kategori ini dikembalikan ke kondisi tersimpan.';
            renderAll();
        });

        // Simpan perubahan via fetch POST ke Controller
        configForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const state = workingState[currentCategory];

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

                // Perbarui INITIAL_DATA, originalState, dan workingState dari data terbaru DB
                INITIAL_DATA[currentCategory] = result.data || [];
                initCategoryState(currentCategory);
                isAddingNew = false;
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