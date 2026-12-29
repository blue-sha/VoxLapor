<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
</head>

<body>
    <nav>
        <a href="<?= base_url('beranda'); ?>">Beranda</a>
        <a href="<?= base_url('admin/dashboard'); ?>">Dashboard</a>
        <a href="<?= base_url('admin/settings'); ?>">Konfigurasi</a>
        <a href="<?= base_url('ekspor'); ?>">Ekspro</a>
    </nav>
    <?php if (session()->has('errors')) : ?>
        <div>
            <ul>
                <?php foreach (session('errors') as $error) : ?>
                    <li style="color: red;"><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif ?>
    <?php if (session()->has('success')) : ?>
        <div>
            <ul>
                <li style="color: green;"><?= session('success') ?></li>
            </ul>
        </div>
    <?php endif ?>
    <p><b>Total Pengguna:</b> <?= esc($totalUser); ?></p>
    <p><b>Admin:</b> <?= esc($totalAdmin); ?></p>
    <p><b>Kepala Unit:</b> <?= esc($totalKepalaUnit); ?></p>
    <p><b>Petugas:</b> <?= esc($totalPetugas); ?></p>
    <p><b>Pelapor:</b> <?= esc($totalPengguna); ?></p>
    <button type="button" data-open-modal="tambah" data-action="<?= base_url('admin/users'); ?>" data-method="POST">+ Tambah Pengguna</button>
    <table border="1" cellpadding=2>
        <tr>
            <th>Username</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= esc($user['username']); ?></td>
                <td><?= esc($user['full_name']); ?></td>
                <td><?= esc($user['email']); ?></td>
                <td><?= esc($user['role']); ?></td>
                <?php if ((int) ($user['active'] ?? 0) === 1): ?>
                    <td>Aktif</td>
                <?php else: ?>
                    <td>Nonaktif</td>
                <?php endif; ?>
                <td>
                    <button type="button" data-open-modal="lacak" data-type="info" data-user-id="<?= esc($user['id']); ?>">Lacak</button>
                    <button
                        type="button"
                        data-open-modal="edit"
                        data-type="edit"
                        data-action="<?= base_url('admin/users/' . $user['id']); ?>"
                        data-method="POST"
                        data-userId="<?= esc($user['id']) ?>"
                        data-username="<?= esc($user['username']); ?>"
                        data-namalengkap="<?= esc($user['full_name']); ?>"
                        data-role="<?= esc($user['role']); ?>"
                        data-jabatan="<?= esc($user['jabatan'] ?? ''); ?>"
                        data-email="<?= esc($user['email']); ?>"
                        data-currentId="<?= user_id(); ?>">Edit</button>
                    <?php if ((int) esc($user['id']) == user_id()): ?>
                        <button type="button" disabled>No</button>
                    <?php elseif ((int) ($user['active'] ?? 0) === 1): ?>
                        <form action="<?= base_url('admin/users/activation/' . esc($user['id'])); ?>" method="POST">
                            <input type="hidden" name="state" value="deactivation">
                            <button type="submit">Deactivate</button>
                        </form>
                    <?php else: ?>
                        <form action="<?= base_url('admin/users/activation/' . esc($user['id'])); ?>" method="POST">
                            <input type="hidden" name="state" value="activation">
                            <button type="submit">Activate</button>
                        </form>
                    <?php endif; ?>
                    <button type="button" data-open-modal="hapus" data-action="<?= base_url('admin/users/' . $user['id']); ?>" data-method="POST" data-type="hapus">Hapus</button>
                </td>
            </tr>
        <?php endforeach ?>
    </table>

    <a href="<?= base_url('admin/users/deleted'); ?>">Arsip Akun yang telah dihapus</a>

    <dialog id="appModal">
        <div class="modal-box">
            <header class="modal-header">
                <h2 id="modalTitle">Modal</h2>
                <button type="button" id="closeModalBtn" aria-label="Tutup">✕</button>
            </header>

            <form id="modalForm">
                <?= csrf_field() ?>
                <div id="modalBody"></div>
                <div class="modal-actions" id="formActions">
                    <button type="button" id="cancelBtn">Batal</button>
                    <button type="reset" id="resetBtn">Reset</button>
                    <button type="submit" id="submitBtn">Simpan</button>
                </div>
            </form>

            <div id="modalInfoContainer">
                <div id="modalInfoBody"></div>
                <div class="modal-actions">
                    <button type="button" id="closeInfoBtn">Kembali</button>
                </div>
            </div>

            <form id="modalHapusContainer">
                <?= csrf_field() ?>
                <div id="modalHapusBody"></div>
                <div class="modal-actions">
                    <button type="submit" id="submitBtn">Hapus</button>
                </div>
            </form>
        </div>
    </dialog>

    <!-- POP UP FORM EDIT -->
    <template id="tpl-edit" data-title="Edit User" data-submit-text="Simpan perubahan">
        <input type="hidden" name="_method" value="PUT">
        <div class="field">
            <label for="namaLengkapEdit">Nama Lengkap</label>
            <input type="text" id="namaLengkapEdit" name="namaLengkapEdit" placeholder="Masukkan nama lengkap">
        </div>
        <div class="field">
            <label for="usernameEdit">Username</label>
            <input type="text" id="usernameEdit" name="usernameEdit" required placeholder="Masukkan username">
        </div>
        <div class="field">
            <label for="emailEdit">Email</label>
            <input type="email" name="emailEdit" id="emailEdit" required placeholder="Masukkan email">
        </div>
        <div class="field">
            <label for="roleEdit">Role</label>
            <select name="roleEdit" id="roleEdit">
                <option selected disabled>Pilih role</option>
                <option value="1">Pelapor (User)</option>
                <option value="2">Petugas</option>
                <option value="3">Kepala Unit/Lab</option>
                <option value="4">Admin</option>
            </select>
        </div>
        <div class="field" id="jabatanEditField" hidden>
            <label for="jabatanEdit">Jabatan (Kepala Unit/Lab)</label>
            <input type="text" id="jabatanEdit" name="jabatanEdit" placeholder="Contoh: Kepala Lab Komputer">
        </div>
    </template>

    <!-- POP UP FORM TAMBAH -->
    <template id="tpl-tambah" data-title="Buat Pengguna" data-submit-text="+ Tambah Pengguna">
        <div class="field">
            <label for="namaLengkap">Nama Lengkap</label>
            <input type="text" id="namaLengkap" name="namaLengkap" placeholder="Masukkan nama lengkap">
        </div>
        <div class="field">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required placeholder="Masukkan username">
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required placeholder="Masukkan email">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="text" name="password" id="password" required placeholder="Masukkan password">
            <button type="button" id="btnGeneratePassword">Generate Password</button>
        </div>
        <div class="field">
            <label for="role">Role</label>
            <select name="role" id="role">
                <option selected disabled>Pilih role</option>
                <option value="1">Pelapor (User)</option>
                <option value="2">Petugas</option>
                <option value="3">Kepala Unit/Lab</option>
                <option value="4">Admin</option>
            </select>
        </div>
        <div class="field" id="jabatanTambahField" hidden>
            <label for="jabatan">Jabatan (Kepala Unit/Lab)</label>
            <input type="text" id="jabatan" name="jabatan" placeholder="Contoh: Kepala Lab Komputer">
        </div>
    </template>

    <template id="tpl-hapus" data-title="Hapus Pengguna" data-submit-text="Hapus">
        <input type="hidden" name="_method" value="DELETE">
        <p>Apakah anda yakin ingin menghapus akun ini?</p>
    </template>

    <!-- POP UP INFO LACAK PENGGUNA -->
    <template id="tpl-lacak" data-title="Kredensial Pengguna">
        <p><b>user_demo</b></p>
        <p><b>20</b> Login</p>
        <p><b>18</b> Berhasil</p>
        <p><b>2</b> Gagal</p>
        <p><b>Terakhir Login:</b> 2026-12-05</p>
        <p><b>IP Address:</b> ::1</p>
        <p><b>Status:</b> Sedang Beroperasi</p>
    </template>


    <script>
        const modal = document.getElementById("appModal");
        const modalTitle = document.getElementById("modalTitle");
        const modalForm = document.getElementById("modalForm");
        const modalBody = document.getElementById("modalBody");
        const submitBtn = document.getElementById("submitBtn");
        const cancelBtn = document.getElementById("cancelBtn");
        const closeModalBtn = document.getElementById("closeModalBtn");

        const modalInfoContainer = document.getElementById("modalInfoContainer");
        const modalInfoBody = document.getElementById("modalInfoBody");
        const modalHapusContainer = document.getElementById("modalHapusContainer");
        const modalHapusBody = document.getElementById("modalHapusBody");
        const closeInfoBtn = document.getElementById("closeInfoBtn");

        function toggleJabatanField(selectEl, fieldEl, inputEl, presetValue = '') {
            if (!selectEl || !fieldEl || !inputEl) return;

            const isKepalaUnit = String(selectEl.value) === '3';
            fieldEl.hidden = !isKepalaUnit;
            inputEl.required = isKepalaUnit;

            if (isKepalaUnit && presetValue !== '' && inputEl.value === '') {
                inputEl.value = presetValue;
            } else if (!isKepalaUnit) {
                inputEl.value = '';
            }
        }

        function openModalFromTrigger(trigger) {
            const key = trigger.dataset.openModal;
            const mode = trigger.dataset.type || "form";
            const template = document.getElementById(`tpl-${key}`);

            if (!template) {
                console.warn(`Template "tpl-${key}" tidak ditemukan`);
                return;
            }

            modalTitle.textContent = template.dataset.title || "Informasi";
            const fragment = template.content.cloneNode(true);

            // Binding atribut data-bind-form jika ada
            fragment.querySelectorAll("[data-bind-form]").forEach((el) => {
                const prop = el.dataset.bindForm;
                if (trigger.dataset[prop] !== undefined) {
                    el.value = trigger.dataset[prop];
                }
            });

            if (mode === "info") {
                // Mode Lacak User -> fetch hasil trackUser() dari controller
                modalForm.hidden = true;
                modalInfoContainer.hidden = false;
                modalHapusContainer.hidden = true;
                modalInfoBody.replaceChildren(fragment);

                const userId = trigger.dataset.userId;
                const pre = document.createElement("pre");
                pre.style.whiteSpace = "pre-line";
                pre.textContent = "Memuat data pelacakan...";
                modalInfoBody.replaceChildren(pre);

                if (!userId) {
                    pre.textContent = "ID user tidak ditemukan.";
                } else {
                    fetch(`<?= base_url('admin/users/track/'); ?>${encodeURIComponent(userId)}`, {
                            headers: {
                                "X-Requested-With": "XMLHttpRequest"
                            }
                        })
                        .then((res) => res.json())
                        .then((json) => {
                            pre.textContent = json.ok ?
                                json.data :
                                (json.message || "Gagal mengambil data pelacakan.");
                        })
                        .catch(() => {
                            pre.textContent = "Terjadi kesalahan saat menghubungi server.";
                        });
                }
            } else if (mode === "edit") {
                // Mode Edit User
                modalInfoContainer.hidden = true;
                modalForm.hidden = false;
                modalHapusContainer.hidden = true;
                modalForm.action = trigger.dataset.action || template.dataset.action || "";
                modalForm.method = (trigger.dataset.method || template.dataset.method || "POST").toUpperCase();
                submitBtn.textContent = template.dataset.submitText || "Kirim";
                modalBody.replaceChildren(fragment);

                const inputNamaLengkap = document.getElementById("namaLengkapEdit");
                const inputUsername = document.getElementById("usernameEdit");
                const inputEmail = document.getElementById("emailEdit");
                const inputRole = document.getElementById("roleEdit");
                const jabatanField = document.getElementById("jabatanEditField");
                const jabatanInput = document.getElementById("jabatanEdit");

                inputNamaLengkap.value = trigger.dataset.namalengkap ?? "";
                inputUsername.value = trigger.dataset.username ?? "";
                inputEmail.value = trigger.dataset.email ?? "";

                const roleMap = {
                    user: 1,
                    petugas: 2,
                    kepalaunit: 3,
                    admin: 4,
                };
                inputRole.value = roleMap[trigger.dataset.role] ?? "";

                const presetJabatan = trigger.dataset.jabatan ?? "";
                toggleJabatanField(inputRole, jabatanField, jabatanInput, presetJabatan);

                inputRole.addEventListener("change", () => {
                    toggleJabatanField(inputRole, jabatanField, jabatanInput, presetJabatan);
                });

                // Cegah ubah role akun sendiri
                if (trigger.dataset.currentid == trigger.dataset.userid) {
                    const roleContainer = inputRole.closest(".field") || modalBody.children[4];
                    const warning = document.createElement("i");
                    warning.textContent = "Anda tidak dapat mengubah role akun yang sedang digunakan";
                    if (roleContainer) {
                        roleContainer.replaceWith(warning);
                    } else {
                        modalBody.appendChild(warning);
                    }
                }
            } else if (mode === "hapus") {
                // Mode Hapus User
                modalInfoContainer.hidden = true;
                modalForm.hidden = true;
                modalHapusContainer.hidden = false;
                modalHapusContainer.action = trigger.dataset.action || template.dataset.action || "";
                modalHapusContainer.method = (trigger.dataset.method || template.dataset.method || "POST").toUpperCase();
                submitBtn.textContent = template.dataset.submitText || "Kirim";
                modalHapusBody.replaceChildren(fragment);
            } else {
                // Mode Tambah User
                modalInfoContainer.hidden = true;
                modalForm.hidden = false;
                modalHapusContainer.hidden = true;
                modalForm.reset();
                modalForm.action = trigger.dataset.action || template.dataset.action || "";
                modalForm.method = (trigger.dataset.method || template.dataset.method || "POST").toUpperCase();
                submitBtn.textContent = template.dataset.submitText || "Kirim";
                modalBody.replaceChildren(fragment);

                const roleSelect = document.getElementById("role");
                const jabatanField = document.getElementById("jabatanTambahField");
                const jabatanInput = document.getElementById("jabatan");
                const btnGenerate = document.getElementById("btnGeneratePassword");
                const passwordInput = document.getElementById("password");

                if (roleSelect) {
                    toggleJabatanField(roleSelect, jabatanField, jabatanInput);
                    roleSelect.addEventListener("change", () => {
                        toggleJabatanField(roleSelect, jabatanField, jabatanInput);
                    });
                }

                if (btnGenerate && passwordInput) {
                    btnGenerate.addEventListener("click", () => {
                        btnGenerate.disabled = true;
                        fetch("<?= base_url('admin/users/generate-password'); ?>", {
                                headers: {
                                    "X-Requested-With": "XMLHttpRequest"
                                }
                            })
                            .then((res) => res.json())
                            .then((json) => {
                                if (json.password) {
                                    passwordInput.value = json.password;
                                }
                            })
                            .finally(() => {
                                btnGenerate.disabled = false;
                            });
                    });
                }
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
        cancelBtn.addEventListener("click", () => modal.close());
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