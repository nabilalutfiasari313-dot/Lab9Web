<?php
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/header.php';
?>

<section class="content">
    <h2>Halaman Home</h2>
    <p>Harga: <?php echo e(formatRupiah(150000)); ?></p>
    <p>Diskon 10%: <?php echo e(formatRupiah(hitungDiskon(150000))); ?></p>
    <p>Ringkasan: <?php echo e(ringkasTeks("Ini adalah contoh teks panjang untuk diuji fungsi ringkas teks pada praktikum PHP modular.", 40)); ?></p>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>