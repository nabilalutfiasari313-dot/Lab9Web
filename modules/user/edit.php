<?php
require_once __DIR__ . '/../../config/database.php';

$id = (int) ($_GET['id'] ?? 0);
$error = '';

$stmt = $pdo->prepare("SELECT id, nama, email FROM users WHERE id = :id");
$stmt->execute(['id' => $id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "<section class='content'><p>Data pengguna tidak ditemukan.</p><a href='index.php?page=user/list'>Kembali</a></section>";
    return;
}

$nama  = $user['nama'];
$email = $user['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nama === '' || !validasiEmail($email)) {
        $error = 'Nama wajib diisi dan email harus valid.';
    } else {
        $update = $pdo->prepare("UPDATE users SET nama = :nama, email = :email WHERE id = :id");
        $update->execute([
            'nama'  => $nama,
            'email' => $email,
            'id'    => $id,
        ]);
        header('Location: index.php?page=user/list');
        exit;
    }
}
?>

<section class="content">
    <h2>Edit Pengguna</h2>

    <?php if ($error !== ''): ?>
        <p style="color: red;"><?php echo e($error); ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <p>
            <label>Nama</label><br>
            <input type="text" name="nama" value="<?php echo e($nama); ?>" required>
        </p>
        <p>
            <label>Email</label><br>
            <input type="email" name="email" value="<?php echo e($email); ?>" required>
        </p>
        <button type="submit">Update</button>
        <a href="index.php?page=user/list">Batal</a>
    </form>
</section>