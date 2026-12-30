<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    .lapor-header {
        padding-top: clamp(4.75rem, 9vw, 7.5rem);
    }
    .lapor-section {
        scroll-margin-top: 5.5rem;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="container lapor-header pb-2">
    <div class="d-flex align-items-center gap-3 gap-md-4">
        <div class="glass-icon-box" aria-hidden="true">
            <i class="bi bi-megaphone"></i>
        </div>
        <div>
            <h1 class="fw-bold mb-1 display-5">Laporan <span class="gt-accent">Aduan</span></h1>
            <p class="fw-medium gt-muted mb-0" style="max-width: 650px;">
                Sampaikan kritik, saran, dan keluhan fasilitas kampus Anda untuk ditampung, ditindaklanjuti, dan dikonfirmasi hingga tuntas.
            </p>
        </div>
    </div>

    <nav class="gt-step-nav" aria-label="Navigasi langkah laporan">
        <a href="#step-1" class="gt-step-chip"><span>1</span> Identitas</a>
        <a href="#step-2" class="gt-step-chip"><span>2</span> Lokasi &amp; Keluhan</a>
        <a href="#step-3" class="gt-step-chip"><span>3</span> Dampak &amp; Foto</a>
        <a href="#step-4" class="gt-step-chip"><span>4</span> Tanda Tangan</a>
    </nav>
</header>

<?php if (session()->getFlashdata('pesan')): ?>
    <div class="container pt-3">
        <div class="alert alert-success alert-dismissible fade show glass-alert mb-0" role="alert">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i><?= esc(session()->getFlashdata('pesan')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    </div>
<?php endif ?>

<form id="formLapor" action="<?= base_url('user/lapor/simpan') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <!-- 1. Identitas Pelapor -->
    <section id="step-1" class="container py-3 py-md-4 lapor-section" aria-labelledby="identitas-title">
        <div class="glass-form-card">
            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="step-badge">1</span>
                <h2 id="identitas-title" class="step-title mb-0">Identitas Pelapor</h2>
            </div>

            <div class="row g-3 g-md-4">
                <div class="col-md-6">
                    <label for="namaPelapor" class="form-label fw-semibold">Nama Pelapor</label>
                    <div class="glass-input-group">
                        <i class="bi bi-person-fill" aria-hidden="true"></i>
                        <input type="text" class="form-control" name="namaPelapor" id="namaPelapor" required placeholder="Masukkan nama Anda">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="unitProgram" class="form-label fw-semibold">Unit / Program Studi</label>
                    <div class="glass-input-group">
                        <i class="bi bi-mortarboard" aria-hidden="true"></i>
                        <select name="unitProgram" id="unitProgram" class="selectDenganLainnya form-select">
                            <option value="" selected disabled>Pilih unit / program studi</option>
                            <option value="Teknik Sipil">Teknik Sipil</option>
                            <option value="Teknik Mesin">Teknik Mesin</option>
                            <option value="Teknik Refrigerasi dan Tata Udara">Teknik Refrigerasi dan Tata Udara</option>
                            <option value="Teknik Konversi Energi">Teknik Konversi Energi</option>
                            <option value="Teknik Elektro">Teknik Elektro</option>
                            <option value="Teknik Kimia">Teknik Kimia</option>
                            <option value="Teknik Komputer dan Informatika">Teknik Komputer dan Informatika</option>
                            <option value="Akuntansi">Akuntansi</option>
                            <option value="Administrasi Niaga">Administrasi Niaga</option>
                            <option value="Bahasa Inggris">Bahasa Inggris</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="lainnyaContainer mt-2" hidden>
                        <div class="glass-input-group">
                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                            <input type="text" name="UnitProgramLainnya" id="UnitProgramLainnya" class="lainnya form-control" aria-label="Unit atau program studi lainnya" placeholder="Masukkan unit atau program studi lainnya">
                        </div>
                        <button type="button" class="btn-glass-link mt-2" data-choose-from-list>
                            <i class="bi bi-arrow-left-short" aria-hidden="true"></i>Pilih dari daftar
                        </button>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="noIdentitas" class="form-label fw-semibold">NIP / NIDN / NIM</label>
                    <div class="glass-input-group">
                        <i class="bi bi-person-vcard" aria-hidden="true"></i>
                        <input type="text" inputmode="numeric" autocomplete="off" class="form-control" name="noIdentitas" id="noIdentitas" required placeholder="Masukkan NIP, NIDN, atau NIM">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="jabatan" class="form-label fw-semibold">Jabatan Pelapor</label>
                    <div class="glass-input-group">
                        <i class="bi bi-briefcase" aria-hidden="true"></i>
                        <select name="jabatan" id="jabatan" class="selectDenganLainnya form-select">
                            <option value="" selected disabled>Pilih jabatan</option>
                            <option value="dosen">Dosen</option>
                            <option value="tenagaKependidikan">Tenaga Kependidikan</option>
                            <option value="mahasiswa">Mahasiswa</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="lainnyaContainer mt-2" hidden>
                        <div class="glass-input-group">
                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                            <input type="text" class="lainnya form-control" name="jabatanLainnya" aria-label="Jabatan pelapor lainnya" placeholder="Masukkan jabatan lainnya">
                        </div>
                        <button type="button" class="btn-glass-link mt-2" data-choose-from-list>
                            <i class="bi bi-arrow-left-short" aria-hidden="true"></i>Pilih dari daftar
                        </button>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="telEmail" class="form-label fw-semibold">No. HP / Email</label>
                    <div class="glass-input-group">
                        <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                        <input type="text" class="form-control" name="telEmail" id="telEmail" required placeholder="Masukkan nomor HP atau email">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Informasi Lokasi -->
    <section id="step-2" class="container py-3 py-md-4 lapor-section" aria-labelledby="lokasi-title">
        <div class="glass-form-card">
            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="step-badge">2</span>
                <h2 id="lokasi-title" class="step-title mb-0">Informasi Lokasi &amp; Keluhan</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="gedung" class="form-label fw-semibold">Gedung</label>
                            <div class="glass-input-group">
                                <i class="bi bi-building" aria-hidden="true"></i>
                                <input type="text" name="gedung" id="gedung" required class="form-control" placeholder="Masukkan nama gedung">
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <label for="lantai" class="form-label fw-semibold">Lantai</label>
                            <div class="glass-input-group">
                                <i class="bi bi-layers" aria-hidden="true"></i>
                                <input type="text" name="lantai" id="lantai" required class="form-control" placeholder="Masukkan lantai">
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="ruanganLab" class="form-label fw-semibold">Ruangan / Laboratorium</label>
                            <div class="glass-input-group">
                                <i class="bi bi-door-open" aria-hidden="true"></i>
                                <input type="text" name="ruanganLab" id="ruanganLab" required class="form-control" placeholder="Masukkan nama ruangan">
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="objekFasil" class="form-label fw-semibold">Jenis Keluhan</label>
                            <div class="glass-input-group">
                                <i class="bi bi-tools" aria-hidden="true"></i>
                                <select name="objekFasil" id="objekFasil" class="selectDenganLainnya form-select">
                                    <option value="" selected disabled>Pilih jenis keluhan</option>
                                    <option value="Ac">AC</option>
                                    <option value="Komputer">Komputer</option>
                                    <option value="Proyektor">Proyektor</option>
                                    <option value="Jaringan Internet">Jaringan Internet</option>
                                    <option value="Meja / Kursi">Meja / Kursi</option>
                                    <option value="Listrik">Listrik</option>
                                    <option value="Lampu Penerangan">Lampu Penerangan</option>
                                    <option value="Pintu/Jendela">Pintu / Jendela</option>
                                    <option value="Lantai/Keramik">Lantai / Keramik</option>
                                    <option value="Toilet">Toilet</option>
                                    <option value="Kebersihan Ruangan">Kebersihan Ruangan</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div class="lainnyaContainer mt-2" hidden>
                                <div class="glass-input-group">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                    <input type="text" name="objekFasilLainnya" id="objekFasilLainnya" class="lainnya form-control" aria-label="Jenis keluhan lainnya" placeholder="Masukkan jenis keluhan lainnya">
                                </div>
                                <button type="button" class="btn-glass-link mt-2" data-choose-from-list>
                                    <i class="bi bi-arrow-left-short" aria-hidden="true"></i>Pilih dari daftar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 d-flex flex-column justify-content-between">
                    <div class="mb-3">
                        <label for="keluhan" class="form-label fw-semibold">Uraian Keluhan</label>
                        <div class="glass-textarea-group">
                            <i class="bi bi-chat-left-text" aria-hidden="true"></i>
                            <textarea class="form-control" id="keluhan" name="keluhan" rows="5" maxlength="2000" placeholder="Jelaskan kondisi atau permasalahan yang ditemukan..." required></textarea>
                        </div>
                    </div>

                    <div>
                        <label for="tanggaldi" class="form-label fw-semibold">Tanggal Ditemukan</label>
                        <div class="glass-input-group">
                            <i class="bi bi-calendar-event" aria-hidden="true"></i>
                            <input type="date" name="tanggaldi" id="tanggaldi" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Dampak & Dokumentasi -->
    <section id="step-3" class="container py-3 py-md-4 lapor-section" aria-labelledby="dampak-title">
        <div class="glass-form-card">
            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="step-badge">3</span>
                <h2 id="dampak-title" class="step-title mb-0">Dampak yang Ditimbulkan &amp; Dokumentasi</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <label for="dampak" class="form-label fw-semibold">Dampak yang Ditimbulkan</label>
                    <div class="glass-input-group">
                        <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                        <select name="dampak" id="dampak" class="selectDenganLainnya form-select">
                            <option value="" selected disabled>Pilih dampak</option>
                            <option value="Mengganggu Kegiatan Perkuliahan">Mengganggu Kegiatan Perkuliahan</option>
                            <option value="Mengganggu Kegiatan Praktikum">Mengganggu Kegiatan Praktikum</option>
                            <option value="Mengganggu Pelayanan Administrasi">Mengganggu Pelayanan Administrasi</option>
                            <option value="Mengganggu Kenyamanan Pengguna Ruangan">Mengganggu Kenyamanan Pengguna Ruangan</option>
                            <option value="Berpotensi Menimbulkan Kecelakaan/Cedera">Berpotensi Menimbulkan Kecelakaan/Cedera</option>
                            <option value="Berpotensi Merusak Peralatan Lainnya">Berpotensi Merusak Peralatan Lainnya</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="lainnyaContainer mt-2" hidden>
                        <div class="glass-input-group">
                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                            <input type="text" class="lainnya form-control" name="DampaknyaLainnya" aria-label="Dampak lainnya" placeholder="Masukkan dampak lainnya">
                        </div>
                        <button type="button" class="btn-glass-link mt-2" data-choose-from-list>
                            <i class="bi bi-arrow-left-short" aria-hidden="true"></i>Pilih dari daftar
                        </button>
                    </div>

                    <fieldset class="mt-4">
                        <legend class="fs-6 fw-semibold mb-3">Tingkat Prioritas</legend>
                        <div class="d-flex flex-wrap gap-3 glass-radio">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" id="prioritasRendah" name="prioritas" value="rendah" required>
                                <label class="form-check-label" for="prioritasRendah">Rendah</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" id="prioritasSedang" name="prioritas" value="sedang">
                                <label class="form-check-label" for="prioritasSedang">Sedang</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" id="prioritasTinggi" name="prioritas" value="tinggi">
                                <label class="form-check-label" for="prioritasTinggi">Tinggi</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" id="prioritasSangatMendesak" name="prioritas" value="sangat mendesak">
                                <label class="form-check-label" for="prioritasSangatMendesak">Sangat Mendesak</label>
                            </div>
                        </div>
                    </fieldset>
                </div>

                <div class="col-md-6">
                    <label for="foto" class="form-label fw-semibold">Lampiran Foto (Opsional)</label>
                    <div class="glass-upload-box p-4 text-center">
                        <i class="bi bi-cloud-arrow-up fs-1 gt-accent" aria-hidden="true"></i>
                        <p class="small gt-muted mt-2 mb-3">Pilih foto pendukung laporan (jika ada)</p>
                        <input type="file" name="foto" id="foto" accept="image/*" class="form-control glass-file-input">

                        <div id="fotoPreviewBox" class="glass-upload-preview" hidden>
                            <img id="fotoPreviewImg" alt="Pratinjau lampiran foto">
                            <div class="flex-grow-1 text-truncate">
                                <div id="fotoPreviewName" class="small fw-semibold text-truncate"></div>
                                <div class="small gt-muted">Siap dikirim</div>
                            </div>
                            <button type="button" id="clearFoto" class="btn btn-sm btn-glass-clear" aria-label="Hapus foto">Hapus</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Tanda Tangan Pelapor -->
    <section id="step-4" class="container py-3 py-md-4 lapor-section" aria-labelledby="signature-title">
        <div class="glass-form-card">
            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="step-badge">4</span>
                <h2 id="signature-title" class="step-title mb-0">Tanda Tangan Pelapor</h2>
            </div>

            <div class="glass-signature-wrapper mb-3">
                <canvas id="ttd" width="600" height="220" aria-label="Area tanda tangan"></canvas>
            </div>

            <input type="hidden" name="ttdData" id="ttdData">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="small gt-muted">
                    <i class="bi bi-info-circle me-1" aria-hidden="true"></i>Goreskan tanda tangan di kotak putih
                </span>
                <button type="button" id="clearSignature" class="btn btn-sm btn-glass-clear">
                    <i class="bi bi-eraser me-1" aria-hidden="true"></i>Hapus tanda tangan
                </button>
            </div>
        </div>
    </section>

    <div class="container pt-2 pb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <a href="<?= site_url('/') ?>" class="btn btn-glass-secondary">
                <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Kembali
            </a>

            <div class="d-flex flex-wrap gap-2 gap-md-3 ms-auto">
                <button type="reset" class="btn btn-glass-danger">
                    <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>Reset Form
                </button>
                <button type="submit" class="btn btn-glass-primary">
                    <i class="bi bi-send-fill me-2" aria-hidden="true"></i>Kirim Laporan
                </button>
            </div>
        </div>
    </div>
</form>

<script>
(() => {
    const formLapor = document.getElementById('formLapor');

    // Dropdown kustom mengikuti token warna main.php + dukungan "Lainnya"
    const customControls = [];
    function closeAllDropdowns(except = null) {
        customControls.forEach((ctrl) => {
            if (ctrl !== except) ctrl.close();
        });
    }

    document.querySelectorAll('.glass-input-group .form-select').forEach((selectEl, idx) => {
        if (selectEl.dataset.glassInit) return;
        selectEl.dataset.glassInit = 'true';

        const inputGroup = selectEl.closest('.glass-input-group');
        const card = selectEl.closest('.glass-form-card');
        const fieldWrap = inputGroup?.parentElement;
        const lainnyaContainer = fieldWrap?.querySelector('.lainnyaContainer') || null;
        const lainnyaInput = lainnyaContainer?.querySelector('.lainnya') || null;
        const chooseBtn = lainnyaContainer?.querySelector('[data-choose-from-list]') || null;

        selectEl.classList.add('d-none');

        const wrapper = document.createElement('div');
        wrapper.className = 'glass-dropdown-wrapper';

        const menuId = `glassMenu-${selectEl.id || idx}`;
        const toggleBtn = document.createElement('button');
        toggleBtn.type = 'button';
        toggleBtn.className = 'glass-dropdown-toggle';
        toggleBtn.setAttribute('aria-haspopup', 'listbox');
        toggleBtn.setAttribute('aria-expanded', 'false');
        toggleBtn.setAttribute('aria-controls', menuId);

        const labelSpan = document.createElement('span');
        labelSpan.className = 'text-truncate';

        const arrowIcon = document.createElement('i');
        arrowIcon.className = 'bi bi-chevron-down';
        arrowIcon.setAttribute('aria-hidden', 'true');
        toggleBtn.append(labelSpan, arrowIcon);

        const menu = document.createElement('ul');
        menu.id = menuId;
        menu.className = 'glass-dropdown-menu d-none';
        menu.setAttribute('role', 'listbox');

        const ctrl = {
            wrapper,
            close() {
                menu.classList.add('d-none');
                wrapper.classList.remove('is-open');
                inputGroup?.classList.remove('is-open');
                card?.classList.remove('has-open-dropdown');
                toggleBtn.setAttribute('aria-expanded', 'false');
            },
            open() {
                closeAllDropdowns(ctrl);
                menu.classList.remove('d-none');
                wrapper.classList.add('is-open');
                inputGroup?.classList.add('is-open');
                card?.classList.add('has-open-dropdown');
                toggleBtn.setAttribute('aria-expanded', 'true');
            },
            syncLabel() {
                const selectedOpt = selectEl.options[selectEl.selectedIndex];
                const isPlaceholder = !selectedOpt || selectedOpt.disabled || selectedOpt.value === '';
                labelSpan.textContent = selectedOpt ? selectedOpt.text : 'Pilih opsi';
                toggleBtn.classList.toggle('is-placeholder', isPlaceholder);
                menu.querySelectorAll('[role="option"]').forEach((item) => {
                    const active = !isPlaceholder && item.dataset.value === selectedOpt.value;
                    item.classList.toggle('active', active);
                    item.setAttribute('aria-selected', String(active));
                });
            },
            toggleLainnya(focusInput = false) {
                if (!lainnyaContainer || !lainnyaInput || !inputGroup) return;
                const isLainnya = selectEl.value === 'lainnya';
                if (isLainnya) {
                    ctrl.close();
                    inputGroup.hidden = true;
                    lainnyaContainer.hidden = false;
                    lainnyaInput.required = true;
                    if (focusInput) lainnyaInput.focus();
                } else {
                    inputGroup.hidden = false;
                    lainnyaContainer.hidden = true;
                    lainnyaInput.required = false;
                    lainnyaInput.value = '';
                }
            }
        };
        customControls.push(ctrl);

        function renderOptions() {
            menu.innerHTML = '';
            Array.from(selectEl.options).forEach((opt) => {
                if (opt.disabled) return;
                const li = document.createElement('li');
                li.setAttribute('role', 'none');
                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'dropdown-item';
                item.dataset.value = opt.value;
                item.setAttribute('role', 'option');
                item.textContent = opt.text;

                item.addEventListener('click', (e) => {
                    e.stopPropagation();
                    selectEl.value = opt.value;
                    ctrl.close();
                    selectEl.dispatchEvent(new Event('change', { bubbles: true }));
                    if (opt.value === 'lainnya' && lainnyaInput) {
                        lainnyaInput.focus();
                    }
                });

                li.appendChild(item);
                menu.appendChild(li);
            });
            ctrl.syncLabel();
        }

        toggleBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            if (menu.classList.contains('d-none')) ctrl.open();
            else ctrl.close();
        });

        toggleBtn.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') ctrl.close();
        });

        menu.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                ctrl.close();
                toggleBtn.focus();
            }
        });

        selectEl.addEventListener('change', () => {
            ctrl.syncLabel();
            ctrl.toggleLainnya(false);
        });

        if (chooseBtn) {
            chooseBtn.addEventListener('click', () => {
                selectEl.value = '';
                ctrl.syncLabel();
                ctrl.toggleLainnya(false);
                selectEl.dispatchEvent(new Event('change', { bubbles: true }));
                toggleBtn.focus();
            });
        }

        new MutationObserver(renderOptions).observe(selectEl, { childList: true, subtree: true });

        renderOptions();
        ctrl.toggleLainnya(false);
        wrapper.append(toggleBtn, menu);
        selectEl.parentNode.appendChild(wrapper);
    });

    document.addEventListener('click', (e) => {
        const inside = customControls.some((ctrl) => ctrl.wrapper.contains(e.target));
        if (!inside) closeAllDropdowns();
    });

    // Pratinjau lampiran foto
    const fotoInput = document.getElementById('foto');
    const previewBox = document.getElementById('fotoPreviewBox');
    const previewImg = document.getElementById('fotoPreviewImg');
    const previewName = document.getElementById('fotoPreviewName');
    const clearFotoBtn = document.getElementById('clearFoto');
    let previewUrl = null;

    function clearPhotoPreview() {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }
        previewImg.removeAttribute('src');
        previewName.textContent = '';
        previewBox.hidden = true;
    }

    if (fotoInput) {
        fotoInput.addEventListener('change', () => {
            clearPhotoPreview();
            const file = fotoInput.files?.[0];
            if (!file || !file.type.startsWith('image/')) return;
            previewUrl = URL.createObjectURL(file);
            previewImg.src = previewUrl;
            previewName.textContent = file.name;
            previewBox.hidden = false;
        });
    }
    if (clearFotoBtn) {
        clearFotoBtn.addEventListener('click', () => {
            fotoInput.value = '';
            clearPhotoPreview();
        });
    }

    // Kanvas tanda tangan (tinta gelap agar jelas di kotak terang)
    const canvas = document.getElementById('ttd');
    const ctx = canvas.getContext('2d');
    const ttdDataInput = document.getElementById('ttdData');
    const clearSignatureButton = document.getElementById('clearSignature');
    let isDrawing = false;
    let hasSigned = false;

    ctx.strokeStyle = '#142033';
    ctx.lineWidth = 2.8;
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';

    function posisiCanvas(event) {
        const bounds = canvas.getBoundingClientRect();
        return {
            x: (event.clientX - bounds.left) * (canvas.width / bounds.width),
            y: (event.clientY - bounds.top) * (canvas.height / bounds.height)
        };
    }

    function clearSignature() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ttdDataInput.value = '';
        hasSigned = false;
    }

    canvas.addEventListener('pointerdown', (event) => {
        isDrawing = true;
        hasSigned = true;
        canvas.setPointerCapture(event.pointerId);
        const pos = posisiCanvas(event);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
    });
    canvas.addEventListener('pointermove', (event) => {
        if (!isDrawing) return;
        const pos = posisiCanvas(event);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
    });
    const stopDrawing = () => { isDrawing = false; };
    canvas.addEventListener('pointerup', stopDrawing);
    canvas.addEventListener('pointercancel', stopDrawing);

    clearSignatureButton.addEventListener('click', clearSignature);

    formLapor.addEventListener('submit', () => {
        ttdDataInput.value = hasSigned ? canvas.toDataURL('image/png') : '';
    });

    formLapor.addEventListener('reset', () => {
        setTimeout(() => {
            document.querySelectorAll('.selectDenganLainnya').forEach((sel) => {
                sel.dispatchEvent(new Event('change'));
            });
            clearPhotoPreview();
            clearSignature();
        }, 0);
    });
})();
</script>
<?= $this->endSection() ?>