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

    .um-status-badge.deleted {
        display: inline-block;
        padding: 0.22rem 0.7rem;
        border-radius: 0.55rem;
        font-size: 0.82rem;
        font-weight: 600;
        background: rgba(239, 68, 68, 0.16);
        border: 1px solid #f87171;
        color: #fca5a5;
    }

    /* ===== Penyesuaian mode terang ===== */
    :root[data-theme="light"] .um-role-admin { color: #3730a3; }
    :root[data-theme="light"] .um-role-petugas { color: #065f46; }
    :root[data-theme="light"] .um-role-user { color: #7c4700; }
    :root[data-theme="light"] .um-role-kepala { color: #6b21a8; }
    :root[data-theme="light"] .um-status-badge.deleted { color: #991b1b; }
    :root[data-theme="light"] #umDeletedTable {
        --bs-table-color: var(--gt-ink);
        --bs-table-border-color: var(--gt-border);
        --bs-table-hover-color: var(--gt-ink);
        --bs-table-hover-bg: rgba(252, 148, 6, .14);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="um-wrapper">
    <section class="glass-card-orange overflow-hidden">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 px-4 py-3" style="border-bottom: 1.5px solid rgba(255, 162, 0, 0.85);">
            <h1 class="h4 fw-bold text-white mb-0">
                Arsip <span style="color: #FC9406;">Akun</span>
            </h1>

            <a href="<?= base_url('admin/users') ?>" class="btn btn-glass-secondary btn-sm px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0" id="umDeletedTable" style="--bs-table-bg: transparent;">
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
                    <?php if (empty($deleted_user)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-white-50 py-4">
                                Belum ada akun di dalam arsip.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($deleted_user as $dUser): ?>
                            <?php
                            $roleRaw = strtolower(trim((string) ($dUser['role'] ?? '')));
                            $roleKey = str_replace([' ', '_'], '', $roleRaw);
                            $roleClass = match ($roleKey) {
                                'admin' => 'um-role-admin',
                                'petugas' => 'um-role-petugas',
                                'kepalaunit' => 'um-role-kepala',
                                default => 'um-role-user',
                            };
                            ?>
                            <tr>
                                <td class="py-3 px-4 text-white-50"><?= esc($dUser['username'] ?? '-') ?></td>
                                <td class="py-3 px-3"><?= esc($dUser['full_name'] ?? '-') ?></td>
                                <td class="py-3 px-3 text-white-50"><?= esc($dUser['email'] ?? '-') ?></td>
                                <td class="py-3 px-3">
                                    <span class="um-role-badge <?= esc($roleClass, 'attr') ?>">
                                        <?= esc($dUser['role'] ?? '-') ?>
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="um-status-badge deleted">Dihapus</span>
                                </td>
                                <td class="py-3 px-4 text-end text-white-50">-</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?= $this->endSection() ?>