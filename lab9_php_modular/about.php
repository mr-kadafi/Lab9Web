<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/helpers.php';

// Menggunakan function menghitung total belanja
$harga = 25000;
$jumlah = 4;
$total = hitungTotal($harga, $jumlah);
?>

<section class="content">
    <h2>Tentang Aplikasi</h2>
    <p>Halaman ini menjelaskan perhitungan total belanja.</p>

    <h3>Perhitungan Total Belanja</h3>

    <p>Harga Barang: Rp <?= number_format($harga, 0, ',', '.'); ?></p>
    <p>Jumlah Pembelian: <?= $jumlah; ?></p>
    <p>
        <strong>
            Total Belanja: Rp <?= number_format($total, 0, ',', '.'); ?>
        </strong>
    </p>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>