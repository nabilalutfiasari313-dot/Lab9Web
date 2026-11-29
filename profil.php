<?php
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/header.php';
?>

<section class="content">
    <h2>Profil</h2>
    <?php $email = "nabila@example.com"; ?>
    <p>Email: <?php echo e($email); ?></p>
    <p>Status email: <?php echo validasiEmail($email) ? "Valid" : "Tidak valid"; ?></p>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>