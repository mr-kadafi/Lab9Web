<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/helpers.php';

// Menggunakan function konversi suhu
$suhuCelcius = 30;
$suhuFahrenheit = konversiCelciusKeFahrenheit($suhuCelcius);

// Menggunakan function penentuan predikat
$nilai = 90;
$predikat = tentukanStatusNilai($nilai);
?>

<section class="content">
    <h2>Halaman Home</h2>
    <p>Ini adalah konten khusus halaman hasil pengujian function.</p>

    <h3>Hasil Pengujian Function</h3>

    <p>
        Suhu Celcius: <?= $suhuCelcius; ?> &deg;C
    </p>
    <p>
        Hasil Konversi: <?= $suhuFahrenheit; ?> &deg;F
    </p>

    <hr>

    <p>Nilai: <?= $nilai; ?></p>
    <p>Predikat: <?= $predikat; ?></p>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>
