<?php
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/header.php';
?>

<section class="content">
    <h2>Kontak</h2>
    <?php $emailKontak = "admin@contoh.local"; ?>
    <p>Email resmi: <?php echo e($emailKontak); ?></p>
    <p>Validasi email: <?php echo validasiEmail($emailKontak) ? "Valid" : "Tidak valid"; ?></p>
    <p>Catatan: <?php echo e(ringkasTeks("Layanan bantuan tersedia pada hari kerja pukul 08.00 - 16.00 WIB untuk keperluan informasi dan administrasi.", 55)); ?></p>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>