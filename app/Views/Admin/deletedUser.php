<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Akun</title>
</head>
<body>
    <a href="<?= base_url('admin/users'); ?>">Kembali</a>
    <table border=1 cellpadding=5>
        <tr>
            <th>Username</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($deleted_user as $dUser): ?>
            <tr>
                <td><?= esc($dUser['username']); ?></td>
                <td><?= esc($dUser['full_name']); ?></td>
                <td><?= esc($dUser['email']); ?></td>
                <td><?= esc($dUser['role']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>