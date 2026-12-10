<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
</head>
<body>
    <table>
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
                <td><?= esc($username['username']); ?></td>
                <td><?= esc($username['full_name']); ?></td>
                <td><?= esc($username['email']); ?></td>
                <td><?= esc($username['role']); ?></td>
                <td><?= esc($username['username']); ?></td>
            </tr>
            <?php endforeach ?>
    </table>
</body>
</html>