<?php
// Gunakan koneksi database yang dibuat oleh index.php
global $conn;

// Query untuk menampilkan data barang
$sql = 'SELECT * FROM data_barang';
$result = mysqli_query($conn, $sql);
?>

<section class="content">
    <h2>Data Barang</h2>

    <a href="index.php?page=barang/tambah" class="btn btn-primary">
        Tambah Barang
    </a>

    <br><br>

    <table>
        <tr>
            <th>Gambar</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Jual</th>
            <th>Harga Beli</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php if ($result && mysqli_num_rows($result) > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>
                        <img
                            src="gambar/<?= htmlspecialchars($row['gambar']); ?>"
                            alt="<?= htmlspecialchars($row['nama']); ?>">
                    </td>

                    <td><?= htmlspecialchars($row['nama']); ?></td>
                    <td><?= htmlspecialchars($row['kategori']); ?></td>
                    <td><?= htmlspecialchars($row['harga_jual']); ?></td>
                    <td><?= htmlspecialchars($row['harga_beli']); ?></td>
                    <td><?= htmlspecialchars($row['stok']); ?></td>

                    <td>
                        <a href="index.php?page=barang/ubah&id=<?= $row['id_barang']; ?>"
                            class="btn btn-edit">Ubah</a>

                        <a href="index.php?page=barang/hapus&id=<?= $row['id_barang']; ?>"
                            class="btn btn-delete"
                            onclick="return confirm('Yakin ingin menghapus barang ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>

        <?php else: ?>
            <tr>
                <td colspan="7">Belum ada data</td>
            </tr>
        <?php endif; ?>
    </table>
</section>