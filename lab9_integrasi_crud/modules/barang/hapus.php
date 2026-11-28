<?php
require_once __DIR__ . '/../../config/database.php';

// Mengambil ID barang dari URL
$id = $_GET['id'] ?? null;

if (!$id) {
    die('Error: ID barang tidak ditemukan');
}

// Query menghapus data barang
$sql = "DELETE FROM data_barang WHERE id_barang = '{$id}'";
$result = mysqli_query($conn, $sql);

if ($result) {
    // Kembali ke halaman daftar barang
    header('Location: index.php?page=barang/list');
    exit;
} else {
    die('Gagal menghapus data: ' . mysqli_error($conn));
}