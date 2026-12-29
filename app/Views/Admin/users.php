<?= $this->extend('layout/main') ?>
<?= $this->section('styles') ?>
<style>
    .um-wrapper {
        padding: 3.5rem 1.25rem 4.5rem;
    }

    @media (min-width: 768px) {
        .um-wrapper {
            padding: 4.5rem 3.5rem 5.5rem;
        }
    }

    .um-stat-icon {
        --stat-color: #ffffff;
        width: 60px;
        height: 60px;
        border-radius: 0.9rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.85rem;
        color: var(--stat-color);
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.28);
    }

    .um-stat-icon i.bi {
        font-size: 2rem !important;
        line-height: 1 !important;
        width: auto !important;
        height: auto !important;
    }

    .um-role-badge {
        display: inline-block;
        padding: 0.22rem 0.7rem;
        border-radius: 0.55rem;
        font-size: 0.82rem;
        font-weight: 600;
        border: 1px solid;
    }

    .um-role-admin {
        background: rgba(99, 102, 241, 0.18);
        border-color: #818cf8;
        color: #c7d2fe;
    }

    .um-role-petugas {
        background: rgba(16, 185, 129, 0.18);
        border-color: #34d399;
        color: #a7f3d0;
    }

    .um-role-user {
        background: rgba(245, 158, 11, 0.18);
        border-color: #fbbf24;
        color: #fde68a;
    }

    .um-role-kepala {
        background: rgba(168, 85, 247, 0.18);
        border-color: #c084fc;
        color: #e9d5ff;
    }

    .um-status-badge {
        display: inline-block;
        padding: 0.22rem 0.7rem;
        border-radius: 0.55rem;
        font-size: 0.82rem;
        font-weight: 600;
        background: rgba(34, 197, 94, 0.16);
        border: 1px solid #4ade80;
        color: #bbf7d0;
    }

    .um-status-badge.inactive {
        background: rgba(148, 163, 184, 0.16);
        border-color: #94a3b8;
        color: #e2e8f0;
    }

    .um-action-btn {
        width: 34px;
        height: 34px;
        border-radius: 0.55rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #ffffff;
        text-decoration: none;
        transition: all 0.18s ease;
    }

    .um-action-btn:hover {
        transform: translateY(-1px);
        color: #ffffff;
    }

    dialog#appModal {
        border: none;
        background: transparent;
        padding: 1rem;
        max-width: 540px;
        width: 100%;
        margin: auto;
        color: #ffffff;
    }

    dialog#appModal::backdrop {
        background: rgba(0, 0, 0, 0.65);
        backdrop-filter: blur(5px);
    }

    .modal-box {
        background: rgba(25, 25, 25, 0.92);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 3px solid rgba(255, 162, 0, 0.85);
        border-radius: 1.5rem;
        padding: 1.5rem;
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.6);
    }

    .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 0.85rem;
        margin-bottom: 1.1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.16);
    }

    .modal-header h2 {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 700;
        color: #fbbf24;
    }

    .modal-header button {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #ffffff;
        border-radius: 0.5rem;
        width: 32px;
        height: 32px;
        cursor: pointer;
    }

    .modal-box .field {
        margin-bottom: 0.95rem;
    }

    .modal-box label {
        display: block;
        font-size: 0.88rem;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 0.35rem;
    }

    .modal-box input,
    .modal-box select {
        width: 100%;
        background: rgba(0, 0, 0, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 0.75rem;
        padding: 0.55rem 0.85rem;
        color: #ffffff;
    }

    .modal-box select option {
        background-color: #1f2937;
        color: #ffffff;
    }

    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.6rem;
        margin-top: 1.2rem;
        padding-top: 0.9rem;
        border-top: 1px solid rgba(255, 255, 255, 0.14);
    }

    .modal-actions button {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #ffffff;
        border-radius: 50rem;
        padding: 0.45rem 1.2rem;
        font-weight: 600;
        cursor: pointer;
    }

    .modal-actions button[type="submit"] {
        background: linear-gradient(90deg, #FBBF49 0%, #FC8A00 100%);
        border-color: rgba(255, 255, 255, 0.5);
    }

    /* ===== Penyesuaian mode terang ===== */
    :root[data-theme="light"] .um-stat-icon { background: var(--gt-field) !important; border-color: var(--gt-border); }
    :root[data-theme="light"] .um-stat-icon i { filter: brightness(.55) saturate(1.6); }
    :root[data-theme="light"] .um-role-admin { color: #3730a3; }
    :root[data-theme="light"] .um-role-petugas { color: #065f46; }
    :root[data-theme="light"] .um-role-user { color: #7c4700; }
    :root[data-theme="light"] .um-role-kepala { color: #6b21a8; }
    :root[data-theme="light"] .um-status-badge { color: #14532d; }
    :root[data-theme="light"] .um-status-badge.inactive { color: #334155; }
    :root[data-theme="light"] #umUsersTable {
        --bs-table-color: var(--gt-ink); --bs-table-border-color: var(--gt-border);
        --bs-table-hover-color: var(--gt-ink); --bs-table-hover-bg: rgba(252, 148, 6, .14);
    }
    :root[data-theme="light"] .um-action-btn { background: var(--gt-field); border-color: var(--gt-border); color: var(--gt-ink); }
    :root[data-theme="light"] .um-action-btn[style] i { filter: brightness(.55) saturate(1.6); }
    :root[data-theme="light"] dialog#appModal { color: var(--gt-ink); }
    :root[data-theme="light"] .modal-box { background: var(--gt-pop); }
    :root[data-theme="light"] .modal-header h2 { color: var(--gt-accent-text); }
    :root[data-theme="light"] .modal-header, :root[data-theme="light"] .modal-actions { border-color: var(--gt-border); }
    :root[data-theme="light"] .modal-box label { color: var(--gt-muted); }
    :root[data-theme="light"] .modal-box :is(input, select), :root[data-theme="light"] .modal-header button, :root[data-theme="light"] .modal-actions button:not([type="submit"]) {
        background: var(--gt-field); border-color: var(--gt-border); color: var(--gt-ink);
    }
    :root[data-theme="light"] .modal-box select option { background: #fff; color: var(--gt-ink); }
    .modal-actions button[type="submit"] { color: #2a1600; }
</style>
<?= $this->endsection() ?>

<?= $this->section('content') ?>
<?php
$totalKepalaUnit = (int) ($totalKepalaUnit ?? 0);
?>
    <!-- 5 Kartu Ringkasan Pengguna -->
    <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-5 g-3 mb-4">
        <div class="col">
            <div class="glass-card p-3 h-100">
                <div class="um-stat-icon" style="background: rgba(255,255,255,0.12); color: #ffffff;">
                    <i class="bi bi-people-fill w-25" aria-hidden="true"></i>
                </div>
                <div class="small text-white-50 fw-medium">Total Pengguna</div>
                <div class="h3 fw-bold text-white mb-0 mt-1"><?= esc($totalUser ?? 0); ?></div>
            </div>
        </div>

        <div class="col">
            <div class="glass-card p-3 h-100">
                <div class="um-stat-icon" style="background: rgba(99,102,241,0.2); color: #818cf8;">
                    <i class="bi bi-shield-lock-fill" aria-hidden="true"></i>
                </div>
                <div class="small text-white-50 fw-medium">Admin</div>
                <div class="h3 fw-bold text-white mb-0 mt-1"><?= esc($totalAdmin ?? 0); ?></div>
            </div>
        </div>

        <div class="col">
            <div class="glass-card p-3 h-100">
                <div class="um-stat-icon" style="background: rgba(16,185,129,0.2); color: #34d399;">
                    <i class="bi bi-person-badge-fill" aria-hidden="true"></i>
                </div>
                <div class="small text-white-50 fw-medium">Petugas</div>
                <div class="h3 fw-bold text-white mb-0 mt-1"><?= esc($totalPetugas ?? 0); ?></div>
            </div>
        </div>

        <div class="col">
            <div class="glass-card p-3 h-100">
                <div class="um-stat-icon" style="background: rgba(245,158,11,0.2); color: #fbbf24;">
                    <i class="bi bi-person-fill" aria-hidden="true"></i>
                </div>
                <div class="small text-white-50 fw-medium">Pelapor</div>
                <div class="h3 fw-bold text-white mb-0 mt-1"><?= esc($totalPengguna ?? 0); ?></div>
            </div>
        </div>

        <div class="col">
            <div class="glass-card p-3 h-100">
                <div class="um-stat-icon" style="background: rgba(168,85,247,0.2); color: #c084fc;">
                    <i class="bi bi-person-workspace" aria-hidden="true"></i>
                </div>
                <div class="small text-white-50 fw-medium">Kepala unit</div>
                <div class="h3 fw-bold text-white mb-0 mt-1"><?= esc($totalKepalaUnit); ?></div>
            </div>
        </div>
    </div>

    <!-- Panel Utama Management Pengguna -->
    <section class="glass-card-orange overflow-hidden">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 px-4 py-3" style="border-bottom: 1.5px solid rgba(255, 162, 0, 0.85);">
            <h1 class="h4 fw-bold text-white mb-0">
                Management <span style="color: #FC9406;">Pengguna</span>
            </h1>

            <button
                type="button"
                class="btn btn-glass-secondary btn-sm px-3 py-2 fw-semibold"
                data-open-modal="tambah"
                data-action="<?= base_url('admin/users'); ?>"
                data-method="POST">
                + Tambah Data
            </button>
        </div>

        <!-- Bar Pencarian & Filter Memakai .glass-input-group dari main.php -->
        <div class="px-4 py-3" style="border-bottom: 1px solid rgba(255, 255, 255, 0.16);">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="glass-input-group">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <input type="text" id="umSearchInput" class="form-control" placeholder="Cari username, nama lengkap, atau email">
                    </div>
                </div>

                <div class="col-sm-4 col-md-3">
                    <div class="glass-input-group">
                        <select id="umRoleFilter" class="form-select" aria-label="Filter Role">
                            <option value="semua" selected>Semua Role</option>
                            <option value="admin">Admin</option>
                            <option value="petugas">Petugas</option>
                            <option value="user">Pelapor</option>
                            <option value="kepala unit">Kepala unit</option>
                        </select>
                    </div>
                </div>

                <div class="col-sm-4 col-md-2">
                    <div class="glass-input-group">
                        <select id="umStatusFilter" class="form-select" aria-label="Filter Status">
                            <option value="semua" selected>Semua status</option>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="col-sm-4 col-md-2 d-flex justify-content-md-end gap-2">
                    <button type="button" id="umSortAzBtn" class="btn btn-glass-secondary btn-sm px-3 py-2 fw-semibold" title="Urutkan A-Z">A-Z</button>
                    <button type="button" id="umResetBtn" class="btn btn-glass-secondary btn-sm px-3 py-2" title="Reset Filter">
                        <i class="bi bi-arrow-clockwise" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0" id="umUsersTable" style="--bs-table-bg: transparent;">
                <thead>
                    <tr style="background: rgba(255, 255, 255, 0.08);">
                        <th class="py-3 px-4">Username</th>
                        <th class="py-3 px-3">Nama Lengkap</th>
                        <th class="py-3 px-3">Email</th>
                        <th class="py-3 px-3">Role</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <?php
                        $roleRaw = strtolower(trim((string) ($user['role'] ?? '')));
                        $isActive = (int) ($user['active'] ?? 0) === 1;
                        $statusLabel = $isActive ? 'aktif' : 'nonaktif';

                        $roleClass = match ($roleRaw) {
                            'admin' => 'um-role-admin',
                            'petugas' => 'um-role-petugas',
                            'kepala unit', 'kepala_unit' => 'um-role-kepala',
                            default => 'um-role-user',
                        };

                        $searchStr = strtolower(trim(
                            ($user['username'] ?? '') . ' ' .
                                ($user['full_name'] ?? '') . ' ' .
                                ($user['email'] ?? '') . ' ' .
                                ($user['role'] ?? '')
                        ));
                        ?>
                        <tr
                            data-um-row
                            data-name="<?= esc(strtolower((string) ($user['full_name'] ?? $user['username'] ?? '')), 'attr') ?>"
                            data-role="<?= esc($roleRaw, 'attr') ?>"
                            data-status="<?= esc($statusLabel, 'attr') ?>"
                            data-search="<?= esc($searchStr, 'attr') ?>">
                            <td class="py-3 px-4 text-white-50"><?= esc($user['username']); ?></td>
                            <td class="py-3 px-3"><?= esc($user['full_name']); ?></td>
                            <td class="py-3 px-3 text-white-50"><?= esc($user['email']); ?></td>
                            <td class="py-3 px-3">
                                <span class="um-role-badge <?= esc($roleClass, 'attr') ?>">
                                    <?= esc($user['role']); ?>
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <?php if ($isActive): ?>
                                    <span class="um-status-badge">Aktif</span>
                                <?php else: ?>
                                    <span class="um-status-badge inactive">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-4 text-end">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <button
                                        type="button"
                                        class="um-action-btn"
                                        style="border-color: rgba(99, 102, 241, 0.8); color: #a5b4fc;"
                                        data-open-modal="lacak"
                                        data-type="info"
                                        title="Lacak"
                                        aria-label="Lacak">
                                        <i class="bi bi-crosshair" aria-hidden="true"></i>
                                    </button>

                                    <button
                                        type="button"
                                        class="um-action-btn"
                                        style="border-color: rgba(251, 191, 36, 0.8); color: #fcd34d;"
                                        data-open-modal="edit"
                                        data-type="edit"
                                        data-action="<?= base_url('admin/users/' . $user['id']); ?>"
                                        data-method="POST"
                                        data-username="<?= esc($user['username'], 'attr'); ?>"
                                        data-namalengkap="<?= esc($user['full_name'], 'attr'); ?>"
                                        data-role="<?= esc($user['role'], 'attr'); ?>"
                                        data-email="<?= esc($user['email'], 'attr'); ?>"
                                        title="Edit"
                                        aria-label="Edit">
                                        <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                    </button>

                                    <a
                                        href=""
                                        class="um-action-btn"
                                        style="border-color: rgba(56, 189, 248, 0.8); color: #7dd3fc;"
                                        title="<?= $isActive ? 'Nonaktif' : 'Aktif'; ?>"
                                        aria-label="<?= $isActive ? 'Nonaktif' : 'Aktif'; ?>">
                                        <i class="bi <?= $isActive ? 'bi-pause-fill' : 'bi-play-fill'; ?>" aria-hidden="true"></i>
                                    </a>

                                    <button
                                        type="button"
                                        class="um-action-btn"
                                        style="border-color: rgba(248, 113, 113, 0.8); color: #fca5a5;"
                                        data-open-modal="hapus"
                                        data-action="<?= base_url('admin/users/' . $user['id']); ?>"
                                        data-method="POST"
                                        data-type="hapus"
                                        title="Hapus"
                                        aria-label="Hapus">
                                        <i class="bi bi-trash3" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <div id="umEmptyState" class="text-center text-white-50 py-4 <?= count($users) > 0 ? 'd-none' : '' ?>">
            <?= count($users) > 0 ? 'Tidak ada data pengguna yang cocok.' : 'Belum ada data pengguna.' ?>
        </div>
    </section>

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
                    <button type="submit" id="submitHapusBtn">Hapus</button>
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
                <option value="user">Pelapor (User)</option>
                <option value="petugas">Petugas</option>
                <option value="admin">Admin</option>
            </select>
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
            <input type="password" name="password" id="password" required placeholder="Masukkan password">
            <button type="button" class="mt-2">Generate Password</button>
        </div>
        <div class="field">
            <label for="role">Role</label>
            <select name="role" id="role">
                <option selected disabled>Pilih role</option>
                <option value="user">Pelapor (User)</option>
                <option value="petugas">Petugas</option>
                <option value="admin">Admin</option>
            </select>
        </div>
    </template>

    <template id="tpl-hapus" data-title="Hapus Pengguna" data-submit-text="Hapus">
        <input type="hidden" name="_method" value="DELETE">
        <p class="mb-0">Apakah anda yakin ingin menghapus akun ini?</p>
    </template>

    <!-- POP UP INFO LACAK PENGGUNA -->
    <template id="tpl-lacak" data-title="Kredensial Pengguna">
        <p><b>user_demo</b></p>
        <p><b>20</b> Login</p>
        <p><b>18</b> Berhasil</p>
        <p><b>2</b> Gagal</p>
        <p><b>Terakhir Login:</b> 2026-12-05</p>
        <p><b>IP Address:</b> ::1</p>
        <p class="mb-0"><b>Status:</b> Sedang Beroperasi</p>
    </template>
</div>

<script>
    const modal = document.getElementById("appModal");
    const modalTitle = document.getElementById("modalTitle");
    const modalForm = document.getElementById("modalForm");
    const modalBody = document.getElementById("modalBody");
    const submitBtn = document.getElementById("submitBtn");
    const submitHapusBtn = document.getElementById("submitHapusBtn");
    const cancelBtn = document.getElementById("cancelBtn");
    const closeModalBtn = document.getElementById("closeModalBtn");

    const modalInfoContainer = document.getElementById("modalInfoContainer");
    const modalInfoBody = document.getElementById("modalInfoBody");
    const modalHapusContainer = document.getElementById("modalHapusContainer");
    const modalHapusBody = document.getElementById("modalHapusBody");
    const closeInfoBtn = document.getElementById("closeInfoBtn");

    function openModalFromTrigger(trigger) {
        const key = trigger.dataset.openModal;
        const mode = trigger.dataset.type || "form";
        const template = document.getElementById(`tpl-${key}`);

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
                modalForm.hidden = true;
                modalInfoContainer.hidden = false;
                modalHapusContainer.hidden = true;
                modalInfoBody.replaceChildren(fragment);
            } else if (mode === "edit") {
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
                inputNamaLengkap.value = trigger.dataset.namalengkap ?? '';
                inputUsername.value = trigger.dataset.username ?? '';
                inputEmail.value = trigger.dataset.email ?? '';
                const role = trigger.dataset.role;
                let idRole = 0;
                switch (role) {
                    case 'user':
                        idRole = 1;
                        break;
                    case 'petugas':
                        idRole = 2;
                        break;
                    case 'kepalaunit':
                        idRole = 3;
                        break;
                    case 'admin':
                        idRole = 4;
                        break;
                }
                inputRole.value = idRole;
                console.log(trigger.dataset.role);
                console.log(trigger.dataset.currentid);
                console.log(trigger.dataset.userid);
                if (trigger.dataset.currentid == trigger.dataset.userid) {
                    const target = modalBody.children[4];
                    const replacement = document.createElement("i");
                    replacement.textContent = "Anda tidak dapat mengubah role akun yang sedang digunakan";
                    modalBody.removeChild(target);
                    modalBody.appendChild(replacement);
                }
            } else if (mode === "hapus") {
                modalInfoContainer.hidden = true;
                modalForm.hidden = true;
                modalHapusContainer.hidden = false;
                modalHapusContainer.action = trigger.dataset.action || template.dataset.action || "";
                modalHapusContainer.method = (trigger.dataset.method || template.dataset.method || "POST").toUpperCase();
                console.log(modalForm.method);
                submitBtn.textContent = template.dataset.submitText || "Kirim";
                modalHapusBody.replaceChildren(fragment);
            } else {
                modalInfoContainer.hidden = true;
                modalForm.hidden = false;
                modalHapusContainer.hidden = true;
                modalForm.reset();
                modalForm.action = trigger.dataset.action || template.dataset.action || "";
                modalForm.method = (trigger.dataset.method || template.dataset.method || "POST").toUpperCase();
                submitBtn.textContent = template.dataset.submitText || "Kirim";

                modalBody.replaceChildren(fragment);
            }

            if (!modal.open) {
                modal.showModal();
            }
        }

        modalTitle.textContent = template.dataset.title || "Informasi";
        const fragment = template.content.cloneNode(true);

        fragment.querySelectorAll("[data-bind-form]").forEach((el) => {
            const prop = el.dataset.bindForm;
            if (trigger.dataset[prop] !== undefined) {
                el.value = trigger.dataset[prop];
            }
        });

        if (mode === "info") {
            modalForm.hidden = true;
            modalInfoContainer.hidden = false;
            modalHapusContainer.hidden = true;
            modalInfoBody.replaceChildren(fragment);
        } else if (mode === "edit") {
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
            if (inputNamaLengkap) inputNamaLengkap.value = trigger.dataset.namalengkap ?? '';
            if (inputUsername) inputUsername.value = trigger.dataset.username ?? '';
            if (inputEmail) inputEmail.value = trigger.dataset.email ?? '';
            if (inputRole) inputRole.value = (trigger.dataset.role ?? '').toLowerCase();
        } else if (mode === "hapus") {
            modalInfoContainer.hidden = true;
            modalForm.hidden = true;
            modalHapusContainer.hidden = false;
            modalHapusContainer.action = trigger.dataset.action || template.dataset.action || "";
            modalHapusContainer.method = (trigger.dataset.method || template.dataset.method || "POST").toUpperCase();
            submitHapusBtn.textContent = template.dataset.submitText || "Hapus";
            modalHapusBody.replaceChildren(fragment);
        } else {
            modalInfoContainer.hidden = true;
            modalForm.hidden = false;
            modalHapusContainer.hidden = true;
            modalForm.reset();
            modalForm.action = trigger.dataset.action || template.dataset.action || "";
            modalForm.method = (trigger.dataset.method || template.dataset.method || "POST").toUpperCase();
            submitBtn.textContent = template.dataset.submitText || "Kirim";
            modalBody.replaceChildren(fragment);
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

    const umSearchInput = document.getElementById("umSearchInput");
    const umRoleFilter = document.getElementById("umRoleFilter");
    const umStatusFilter = document.getElementById("umStatusFilter");
    const umSortAzBtn = document.getElementById("umSortAzBtn");
    const umResetBtn = document.getElementById("umResetBtn");
    const umTbody = document.querySelector("#umUsersTable tbody");
    const umEmptyState = document.getElementById("umEmptyState");
    let umSortedAz = false;

    function filterUmUsers() {
        const q = (umSearchInput?.value || "").toLowerCase().trim();
        const roleVal = (umRoleFilter?.value || "semua").toLowerCase();
        const statusVal = (umStatusFilter?.value || "semua").toLowerCase();
        const rows = Array.from(document.querySelectorAll("[data-um-row]"));
        let visible = 0;

        rows.forEach((row) => {
            const matchQ = q === "" || (row.dataset.search || "").includes(q);
            const matchRole = roleVal === "semua" || (row.dataset.role || "") === roleVal;
            const matchStatus = statusVal === "semua" || (row.dataset.status || "") === statusVal;
            const show = matchQ && matchRole && matchStatus;
            row.classList.toggle("d-none", !show);
            if (show) visible++;
        });

        if (umEmptyState) {
            umEmptyState.classList.toggle("d-none", visible > 0);
        }
    }

    umSortAzBtn?.addEventListener("click", () => {
        umSortedAz = !umSortedAz;
        umSortAzBtn.classList.toggle("active", umSortedAz);
        const rows = Array.from(umTbody.querySelectorAll("[data-um-row]"));
        rows.sort((a, b) => {
            const nameA = a.dataset.name || "";
            const nameB = b.dataset.name || "";
            return umSortedAz ? nameA.localeCompare(nameB, "id") : 0;
        });
        rows.forEach((row) => umTbody.appendChild(row));
    });

    umResetBtn?.addEventListener("click", () => {
        if (umSearchInput) umSearchInput.value = "";
        if (umRoleFilter) umRoleFilter.value = "semua";     
        if (umStatusFilter) umStatusFilter.value = "semua";
        umSortedAz = false;
        umSortAzBtn?.classList.remove("active");
        filterUmUsers();
    });

    [umSearchInput, umRoleFilter, umStatusFilter].forEach((el) => {
        el?.addEventListener("input", filterUmUsers);
        el?.addEventListener("change", filterUmUsers);
    });
</script>
<?= $this->endsection() ?>