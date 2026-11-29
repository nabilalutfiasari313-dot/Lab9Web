<?php
require_once __DIR__ . '/../../config/database.php';

$stmt = $pdo->query("SELECT id, nama, email FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="content">
    <h2>Data Pengguna</h2>
    <a href="index.php?page=user/add">+ Tambah Pengguna</a>

    <table border="1" cellpadding="8" cellspacing="0" style="margin-top: 12px; width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="4">Belum ada data pengguna.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($users as $index => $user): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo e($user['nama']); ?></td>
                        <td><?php echo e($user['email']); ?></td>
                        <td>
                            <a href="index.php?page=user/edit&id=<?php echo (int) $user['id']; ?>">Edit</a> |
                            <form method="post" action="index.php?page=user/delete" style="display:inline;" onsubmit="return confirm('Yakin hapus data ini?');">
                                 <input type="hidden" name="id" value="<?php echo (int) $user['id']; ?>">
                                 <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>