<?php
error_reporting(E_ALL);
global $conn;

// Proses update data barang
if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok = $_POST['stok'];

    $file_gambar = $_FILES['file_gambar'];
    $gambar = null;

    // Proses upload gambar baru
    if ($file_gambar['error'] == 0) {
        $filename = str_replace(' ', '_', basename($file_gambar['name']));

        $destination = dirname(__DIR__, 2) . '/gambar/' . $filename;

        if (move_uploaded_file($file_gambar['tmp_name'], $destination)) {
            $gambar = $filename;
        }
    }

    // Query update data
    $sql = 'UPDATE data_barang SET ';
    $sql .= "nama = '{$nama}', kategori = '{$kategori}', ";
    $sql .= "harga_jual = '{$harga_jual}', harga_beli = '{$harga_beli}', ";
    $sql .= "stok = '{$stok}' ";

    // Update gambar jika ada gambar baru
    if (!empty($gambar)) {
        $sql .= ", gambar = '{$gambar}' ";
    }

    $sql .= "WHERE id_barang = '{$id}'";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        header('Location: index.php?page=barang/list');
        exit;
    } else {
        echo "Gagal mengubah data: " . mysqli_error($conn);
    }
}

// Mengambil ID barang dari URL
$id = $_GET['id'] ?? null;

if (!$id) {
    die('Error: ID barang tidak ditemukan');
}

// Query mengambil data barang
$sql = "SELECT * FROM data_barang WHERE id_barang = '{$id}'";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die('Error: Data tidak tersedia');
}

$data = mysqli_fetch_assoc($result);

if (!$data) {
    die('Error: Data tidak ditemukan');
}
?>

<section class="content">
    <h2>Ubah Barang</h2>

    <form method="post" action="index.php?page=barang/ubah&id=<?= htmlspecialchars($data['id_barang']); ?>" enctype="multipart/form-data">

        <div class="input">
            <label>Nama Barang</label>
            <input type="text" name="nama"
                value="<?= htmlspecialchars($data['nama']); ?>" required />
        </div>

        <div class="input">
            <label>Kategori</label>

            <select name="kategori">
                <option value="Komputer"
                    <?= is_select('Komputer', $data['kategori']); ?>>
                    Komputer
                </option>

                <option value="Elektronik"
                    <?= is_select('Elektronik', $data['kategori']); ?>>
                    Elektronik
                </option>

                <option value="Hand Phone"
                    <?= is_select('Hand Phone', $data['kategori']); ?>>
                    Hand Phone
                </option>
            </select>
        </div>

        <div class="input">
            <label>Harga Jual</label>
            <input type="text" name="harga_jual"
                value="<?= htmlspecialchars($data['harga_jual']); ?>" required />
        </div>

        <div class="input">
            <label>Harga Beli</label>
            <input type="text" name="harga_beli"
                value="<?= htmlspecialchars($data['harga_beli']); ?>" required />
        </div>

        <div class="input">
            <label>Stok</label>
            <input type="text" name="stok"
                value="<?= htmlspecialchars($data['stok']); ?>" required />
        </div>

        <div class="input">
            <label>Gambar Saat Ini</label>

            <?php if (!empty($data['gambar'])): ?>
                <br>
                <img src="gambar/<?= htmlspecialchars($data['gambar']); ?>"
                    alt="<?= htmlspecialchars($data['nama']); ?>"
                    width="100">
            <?php else: ?>
                <p>Belum ada gambar.</p>
            <?php endif; ?>
        </div>

        <div class="input">
            <label>Ganti Gambar</label>
            <input type="file" name="file_gambar" accept="image/*" />
        </div>

        <div class="submit">
            <input type="hidden" name="id"
                value="<?= htmlspecialchars($data['id_barang']); ?>" />

            <input type="submit" name="submit" value="Simpan Perubahan" />
        </div>

    </form>
</section>