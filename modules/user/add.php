<?php
require_once __DIR__ . '/../../config/database.php';

$error = '';
$nama  = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nama === '' || !validasiEmail($email)) {
        $error = 'Nama wajib diisi dan email harus valid.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (nama, email) VALUES (:nama, :email)");
        $stmt->execute([
            'nama'  => $nama,
            'email' => $email,
        ]);
        header('Location: index.php?page=user/list');
        exit;
    }
}
?>

<section class="content">
    <h2>Tambah Pengguna</h2>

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
        <button type="submit">Simpan</button>
        <a href="index.php?page=user/list">Batal</a>
    </form>
</section>