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
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .um-action-btn:hover:not(:disabled) {
        transform: translateY(-1px);
        color: #ffffff;
    }

    .um-action-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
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
        color: #2a1600;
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
    :root[data-theme="light"] .modal-box :is(input, select),
    :root[data-theme="light"] .modal-header button,
    :root[data-theme="light"] .modal-actions button:not([type="submit"]) {
        background: var(--gt-field); border-color: var(--gt-border); color: var(--gt-ink);
    }
    :root[data-theme="light"] .modal-box select option { background: #fff; color: var(--gt-ink); }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$totalKepalaUnit = (int) ($totalKepalaUnit ?? 0);
$currentUserId   = (int) user_id();
?>
<div class="um-wrapper">
    <?php if (session()->has('errors')): ?>
        <div class="alert glass-alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <ul class="mb-0 ps-3">
                <?php foreach (session('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif ?>

    <?php if (session()->has('success')): ?>
        <div class="alert glass-alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>
            <?= esc(session('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif ?>

    <!-- 5 Kartu Ringkasan Pengguna -->
    <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-5 g-3 mb-4">
        <div class="col">
            <div class="glass-card p-3 h-100">
                <div class="um-stat-icon" style="background: rgba(255,255,255,0.12); color: #ffffff;">
                    <i class="bi bi-people-fill" aria-hidden="true"></i>
                </div>
                <div class="small text-white-50 fw-medium">Total Pengguna</div>
                <div class="h3 fw-bold text-white mb-0 mt-1"><?= esc($totalUser ?? 0) ?></div>
            </div>
        </div>

        <div class="col">
            <div class="glass-card p-3 h-100">
                <div class="um-stat-icon" style="background: rgba(99,102,241,0.2); color: #818cf8;">
                    <i class="bi bi-shield-lock-fill" aria-hidden="true"></i>
                </div>
                <div class="small text-white-50 fw-medium">Admin</div>
                <div class="h3 fw-bold text-white mb-0 mt-1"><?= esc($totalAdmin ?? 0) ?></div>
            </div>
        </div>

        <div class="col">
            <div class="glass-card p-3 h-100">
                <div class="um-stat-icon" style="background: rgba(16,185,129,0.2); color: #34d399;">
                    <i class="bi bi-person-badge-fill" aria-hidden="true"></i>
                </div>
                <div class="small text-white-50 fw-medium">Petugas</div>
                <div class="h3 fw-bold text-white mb-0 mt-1"><?= esc($totalPetugas ?? 0) ?></div>
            </div>
        </div>

        <div class="col">
            <div class="glass-card p-3 h-100">
                <div class="um-stat-icon" style="background: rgba(245,158,11,0.2); color: #fbbf24;">
                    <i class="bi bi-person-fill" aria-hidden="true"></i>
                </div>
                <div class="small text-white-50 fw-medium">Pelapor</div>
                <div class="h3 fw-bold text-white mb-0 mt-1"><?= esc($totalPengguna ?? 0) ?></div>
            </div>
        </div>

        <div class="col">
            <div class="glass-card p-3 h-100">
                <div class="um-stat-icon" style="background: rgba(168,85,247,0.2); color: #c084fc;">
                    <i class="bi bi-person-workspace" aria-hidden="true"></i>
                </div>
                <div class="small text-white-50 fw-medium">Kepala Unit</div>
                <div class="h3 fw-bold text-white mb-0 mt-1"><?= esc($totalKepalaUnit) ?></div>
            </div>
        </div>
    </div>

    <!-- Panel Utama Management Pengguna -->
    <section class="glass-card-orange overflow-hidden">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 px-4 py-3" style="border-bottom: 1.5px solid rgba(255, 162, 0, 0.85);">
            <h1 class="h4 fw-bold text-white mb-0">
                Management <span style="color: #FC9406;">Pengguna</span>
            </h1>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="<?= base_url('admin/users/deleted') ?>" class="btn btn-glass-secondary btn-sm px-3 py-2 fw-semibold text-decoration-none">
                    <i class="bi bi-archive me-1" aria-hidden="true"></i> Arsip Akun
                </a>
                <button
                    type="button"
                    class="btn btn-glass-primary btn-sm px-3 py-2 fw-semibold"
                    data-open-modal="tambah"
                    data-action="<?= base_url('admin/users') ?>"
                    data-method="POST">
                    + Tambah Pengguna
                </button>
            </div>
        </div>

        <!-- Bar Pencarian & Filter -->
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
                            <option value="kepalaunit">Kepala Unit</option>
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
                        $roleKey = str_replace([' ', '_'], '', $roleRaw);
                        $isActive = (int) ($user['active'] ?? 0) === 1;
                        $statusLabel = $isActive ? 'aktif' : 'nonaktif';
                        $isSelf = (int) ($user['id'] ?? 0) === $currentUserId;

                        $roleClass = match ($roleKey) {
                            'admin' => 'um-role-admin',
                            'petugas' => 'um-role-petugas',
                            'kepalaunit' => 'um-role-kepala',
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
                            data-role="<?= esc($roleKey, 'attr') ?>"
                            data-status="<?= esc($statusLabel, 'attr') ?>"
                            data-search="<?= esc($searchStr, 'attr') ?>">
                            <td class="py-3 px-4 text-white-50"><?= esc($user['username']) ?></td>
                            <td class="py-3 px-3"><?= esc($user['full_name']) ?></td>
                            <td class="py-3 px-3 text-white-50"><?= esc($user['email']) ?></td>
                            <td class="py-3 px-3">
                                <span class="um-role-badge <?= esc($roleClass, 'attr') ?>">
                                    <?= esc($user['role']) ?>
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
                                    <!-- Lacak -->
                                    <button
                                        type="button"
                                        class="um-action-btn"
                                        style="border-color: rgba(99, 102, 241, 0.8); color: #a5b4fc;"
                                        data-open-modal="lacak"
                                        data-type="info"
                                        data-user-id="<?= esc($user['id'], 'attr') ?>"
                                        title="Lacak"
                                        aria-label="Lacak">
                                        <i class="bi bi-crosshair" aria-hidden="true"></i>
                                    </button>

                                    <!-- Edit -->
                                    <button
                                        type="button"
                                        class="um-action-btn"
                                        style="border-color: rgba(251, 191, 36, 0.8); color: #fcd34d;"
                                        data-open-modal="edit"
                                        data-type="edit"
                                        data-action="<?= esc(base_url('admin/users/' . $user['id']), 'attr') ?>"
                                        data-method="POST"
                                        data-userid="<?= esc($user['id'], 'attr') ?>"
                                        data-username="<?= esc($user['username'], 'attr') ?>"
                                        data-namalengkap="<?= esc($user['full_name'], 'attr') ?>"
                                        data-role="<?= esc($roleKey, 'attr') ?>"
                                        data-jabatan="<?= esc($user['jabatan'] ?? '', 'attr') ?>"
                                        data-email="<?= esc($user['email'], 'attr') ?>"
                                        data-currentid="<?= esc($currentUserId, 'attr') ?>"
                                        title="Edit"
                                        aria-label="Edit">
                                        <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                    </button>

                                    <!-- Activate / Deactivate -->
                                    <?php if ($isSelf): ?>
                                        <button
                                            type="button"
                                            class="um-action-btn"
                                            style="border-color: rgba(148, 163, 184, 0.6); color: #94a3b8;"
                                            disabled
                                            title="Tidak dapat menonaktifkan akun sendiri"
                                            aria-label="Tidak dapat menonaktifkan akun sendiri">
                                            <i class="bi bi-slash-circle" aria-hidden="true"></i>
                                        </button>
                                    <?php elseif ($isActive): ?>
                                        <form action="<?= esc(base_url('admin/users/activation/' . $user['id']), 'attr') ?>" method="POST" class="d-inline m-0">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="state" value="deactivation">
                                            <button
                                                type="submit"
                                                class="um-action-btn"
                                                style="border-color: rgba(56, 189, 248, 0.8); color: #7dd3fc;"
                                                title="Nonaktifkan"
                                                aria-label="Nonaktifkan">
                                                <i class="bi bi-pause-fill" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <form action="<?= esc(base_url('admin/users/activation/' . $user['id']), 'attr') ?>" method="POST" class="d-inline m-0">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="state" value="activation">
                                            <button
                                                type="submit"
                                                class="um-action-btn"
                                                style="border-color: rgba(56, 189, 248, 0.8); color: #7dd3fc;"
                                                title="Aktifkan"
                                                aria-label="Aktifkan">
                                                <i class="bi bi-play-fill" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <!-- Hapus -->
                                    <button
                                        type="button"
                                        class="um-action-btn"
                                        style="border-color: rgba(248, 113, 113, 0.8); color: #fca5a5;"
                                        data-open-modal="hapus"
                                        data-action="<?= esc(base_url('admin/users/' . $user['id']), 'attr') ?>"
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

    <!-- Modal Global -->
    <dialog id="appModal">
        <div class="modal-box">
            <header class="modal-header">
                <h2 id="modalTitle">Modal</h2>
                <button type="button" id="closeModalBtn" aria-label="Tutup">✕</button>
            </header>

            <form id="modalForm" hidden>
                <?= csrf_field() ?>
                <div id="modalBody"></div>
                <div class="modal-actions" id="formActions">
                    <button type="button" id="cancelBtn">Batal</button>
                    <button type="reset" id="resetBtn">Reset</button>
                    <button type="submit" id="submitBtn">Simpan</button>
                </div>
            </form>

            <div id="modalInfoContainer" hidden>
                <div id="modalInfoBody"></div>
                <div class="modal-actions">
                    <button type="button" id="closeInfoBtn">Kembali</button>
                </div>
            </div>

            <form id="modalHapusContainer" hidden>
                <?= csrf_field() ?>
                <div id="modalHapusBody"></div>
                <div class="modal-actions">
                    <button type="button" id="cancelHapusBtn">Batal</button>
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
            <button type="button" id="btnGeneratePassword" class="btn btn-glass-secondary btn-sm mt-2">Generate Password</button>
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
        <p class="mb-0">Apakah anda yakin ingin menghapus akun ini?</p>
    </template>

    <template id="tpl-lacak" data-title="Kredensial Pengguna"></template>
</div>

<script>
(() => {
    const modal = document.getElementById("appModal");
    const modalTitle = document.getElementById("modalTitle");
    const modalForm = document.getElementById("modalForm");
    const modalBody = document.getElementById("modalBody");
    const submitBtn = document.getElementById("submitBtn");
    const submitHapusBtn = document.getElementById("submitHapusBtn");
    const cancelBtn = document.getElementById("cancelBtn");
    const cancelHapusBtn = document.getElementById("cancelHapusBtn");
    const closeModalBtn = document.getElementById("closeModalBtn");

    const modalInfoContainer = document.getElementById("modalInfoContainer");
    const modalInfoBody = document.getElementById("modalInfoBody");
    const modalHapusContainer = document.getElementById("modalHapusContainer");
    const modalHapusBody = document.getElementById("modalHapusBody");
    const closeInfoBtn = document.getElementById("closeInfoBtn");

    function toggleJabatanField(selectEl, fieldEl, inputEl, presetValue = "") {
        if (!selectEl || !fieldEl || !inputEl) return;

        const isKepalaUnit = String(selectEl.value) === "3";
        fieldEl.hidden = !isKepalaUnit;
        inputEl.required = isKepalaUnit;

        if (isKepalaUnit && presetValue !== "" && inputEl.value === "") {
            inputEl.value = presetValue;
        } else if (!isKepalaUnit) {
            inputEl.value = "";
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

            const userId = trigger.dataset.userId;
            const pre = document.createElement("pre");
            pre.style.whiteSpace = "pre-line";
            pre.style.margin = "0";
            pre.textContent = "Memuat data pelacakan...";
            modalInfoBody.replaceChildren(pre);

            if (!userId) {
                pre.textContent = "ID user tidak ditemukan.";
            } else {
                fetch(`<?= base_url('admin/users/track/') ?>${encodeURIComponent(userId)}`, {
                    headers: { "X-Requested-With": "XMLHttpRequest" }
                })
                    .then((res) => res.json())
                    .then((json) => {
                        pre.textContent = json.ok
                            ? json.data
                            : (json.message || "Gagal mengambil data pelacakan.");
                    })
                    .catch(() => {
                        pre.textContent = "Terjadi kesalahan saat menghubungi server.";
                    });
            }
        } else if (mode === "edit") {
            modalInfoContainer.hidden = true;
            modalForm.hidden = false;
            modalHapusContainer.hidden = true;
            modalForm.action = trigger.dataset.action || template.dataset.action || "";
            modalForm.method = (trigger.dataset.method || template.dataset.method || "POST").toUpperCase();
            submitBtn.textContent = template.dataset.submitText || "Simpan perubahan";
            modalBody.replaceChildren(fragment);

            const inputNamaLengkap = document.getElementById("namaLengkapEdit");
            const inputUsername = document.getElementById("usernameEdit");
            const inputEmail = document.getElementById("emailEdit");
            const inputRole = document.getElementById("roleEdit");
            const jabatanField = document.getElementById("jabatanEditField");
            const jabatanInput = document.getElementById("jabatanEdit");

            if (inputNamaLengkap) inputNamaLengkap.value = trigger.dataset.namalengkap ?? "";
            if (inputUsername) inputUsername.value = trigger.dataset.username ?? "";
            if (inputEmail) inputEmail.value = trigger.dataset.email ?? "";

            const roleMap = {
                user: 1,
                petugas: 2,
                kepalaunit: 3,
                admin: 4,
            };
            const roleKey = String(trigger.dataset.role ?? "").toLowerCase().replace(/[\s_]/g, "");
            if (inputRole) {
                inputRole.value = roleMap[roleKey] ?? "";

                const presetJabatan = trigger.dataset.jabatan ?? "";
                toggleJabatanField(inputRole, jabatanField, jabatanInput, presetJabatan);

                inputRole.addEventListener("change", () => {
                    toggleJabatanField(inputRole, jabatanField, jabatanInput, presetJabatan);
                });

                if (String(trigger.dataset.currentid) === String(trigger.dataset.userid)) {
                    const roleContainer = inputRole.closest(".field");
                    const warning = document.createElement("i");
                    warning.textContent = "Anda tidak dapat mengubah role akun yang sedang digunakan";
                    if (roleContainer) {
                        roleContainer.replaceWith(warning);
                    } else {
                        modalBody.appendChild(warning);
                    }
                    if (jabatanField) jabatanField.hidden = true;
                    if (jabatanInput) jabatanInput.required = false;
                }
            }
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
                    fetch("<?= base_url('admin/users/generate-password') ?>", {
                        headers: { "X-Requested-With": "XMLHttpRequest" }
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

    closeModalBtn?.addEventListener("click", () => modal.close());
    cancelBtn?.addEventListener("click", () => modal.close());
    cancelHapusBtn?.addEventListener("click", () => modal.close());
    closeInfoBtn?.addEventListener("click", () => modal.close());

    modal?.addEventListener("click", (event) => {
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

    // Pencarian, Filter Role, Filter Status & Sort A-Z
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
        const roleVal = (umRoleFilter?.value || "semua").toLowerCase().replace(/[\s_]/g, "");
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
})();
</script>
<?= $this->endSection() ?>