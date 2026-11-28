# Praktikum 9 — PHP Modular

## Identitas Praktikum

| Keterangan | Informasi |
|---|---|
| Nama | Mu’ammar Kadafi |
| NIM | 312510192 |
| Program Studi / Semester | Teknik Informatika / 3 |
| Mata Kuliah | Pemrograman Web |
| Dosen Pengampu | Agung Nugroho, S.Kom., M.Kom. |
| Kelas | I253C |
| Hari / Tanggal | Sabtu, 28 November 2026 |
| Pertemuan | 11 (Online) |

## Tujuan Praktikum

1. Menjelaskan pengertian, tujuan, dan manfaat modularisasi program.
2. Membedakan penggunaan `include`, `require`, `include_once`, dan `require_once`.
3. Membuat template halaman web yang digunakan bersama oleh beberapa halaman.
4. Membuat dan menggunakan function PHP dengan parameter dan nilai kembalian.
5. Menyusun struktur direktori aplikasi PHP secara modular.
6. Menerapkan routing berdasarkan parameter URL dengan validasi halaman.
7. Mengintegrasikan modularisasi dan routing ke aplikasi database dari praktikum sebelumnya.

## Kebutuhan Perangkat

1. Memahami dasar PHP, meliputi variabel, percabangan, perulangan, array, dan pemrosesan form.
2. Memiliki project aplikasi database/CRUD dari praktikum sebelumnya.
3. Web server lokal, seperti Apache melalui XAMPP/Laragon, PHP, dan browser.
4. Visual Studio Code atau editor kode sejenis.

## Langkah - Langkah Praktikum

1. Mempersiapkan text editor, misalnya Visual Studio Code.
2. Menginstal atau menyiapkan XAMPP/Laragon yang menyediakan PHP dan web server Apache/Nginx.
3. Membuat folder baru dengan nama `lab9_php_modular` pada direktori `htdocs` web server.
4. Menyiapkan database server menggunakan MySQL untuk menjalankan aplikasi CRUD sederhana. Pastikan MySQL Server dapat dijalankan melalui XAMPP.
5. Menjalankan MySQL Server.

   Untuk menjalankan MySQL Server, buka XAMPP Control Panel, kemudian klik tombol **Start** pada bagian MySQL.

   ![Menjalankan MySQL Server dari XAMPP Control Panel](screenshots/xampp.png)

6. Mengakses MySQL Client menggunakan phpMyAdmin.

   Pastikan web server Apache dan MySQL Server sudah dijalankan. Kemudian, buka phpMyAdmin melalui browser:

   [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/)

## Integrasi dengan Aplikasi Database Praktikum Sebelumnya

1. **Salin project `lab8_php_database`.**

   Di dalam folder `C:\xampp\htdocs`, salin folder tersebut, kemudian ubah nama folder hasil salinan menjadi `lab9_integrasi_crud`.

2. **Buat struktur direktori.**

   Selanjutnya, dilakukan penyesuaian struktur direktori dengan mengelompokkan file berdasarkan fungsinya. Beberapa file dipindahkan dan diubah namanya agar sesuai dengan konsep modularisasi PHP.

   Penyesuaian file dari project sebelumnya:

   ![Tabel Penyesuaian File](screenshots/tabel_penyesuain.png)

   Selain itu, dilakukan penambahan file `style.css` dan folder `gambar` untuk mendukung tampilan aplikasi serta penyimpanan gambar barang.

   Berikut struktur folder setelah dilakukan penyesuaian:

   ![Struktur Folder Project](screenshots/struktur_folder.png)

3. **Perbaiki `modules/barang/list.php`.**

   Ganti seluruh isi file `list.php` dengan kode berikut yang sudah disesuaikan:

   ```php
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
   ```

4. **Perbaiki `modules/barang/tambah.php`.**

   Ganti seluruh isi file `tambah.php` dengan kode berikut yang sudah disesuaikan:

   ```php
   <?php
   error_reporting(E_ALL);
   global $conn;

   // Proses tambah data barang
   if (isset($_POST['submit'])) {
       $nama = $_POST['nama'];
       $kategori = $_POST['kategori'];
       $harga_jual = $_POST['harga_jual'];
       $harga_beli = $_POST['harga_beli'];
       $stok = $_POST['stok'];

       $file_gambar = $_FILES['file_gambar'];
       $gambar = null;

       // Proses upload gambar
       if ($file_gambar['error'] == 0) {
           $filename = str_replace(' ', '_', basename($file_gambar['name']));

           $destination = dirname(__DIR__, 2) . '/gambar/' . $filename;

           if (move_uploaded_file($file_gambar['tmp_name'], $destination)) {
               $gambar = $filename;
           }
       }

       // Query tambah data
       $sql = 'INSERT INTO data_barang (nama, kategori, harga_jual,
               harga_beli, stok, gambar) ';

       $sql .= "VALUES ('{$nama}', '{$kategori}', '{$harga_jual}',
               '{$harga_beli}', '{$stok}', '{$gambar}')";

       $result = mysqli_query($conn, $sql);

       if ($result) {
           header('Location: index.php?page=barang/list');
           exit;
       } else {
           echo "Gagal menambahkan data: " . mysqli_error($conn);
       }
   }
   ?>

   <section class="content">
       <h2>Tambah Barang</h2>

       <form method="post" action="index.php?page=barang/tambah" enctype="multipart/form-data">

           <div class="input">
               <label>Nama Barang</label>
               <input type="text" name="nama" required />
           </div>

           <div class="input">
               <label>Kategori</label>
               <select name="kategori">
                   <option value="Komputer">Komputer</option>
                   <option value="Elektronik">Elektronik</option>
                   <option value="Hand Phone">Hand Phone</option>
               </select>
           </div>

           <div class="input">
               <label>Harga Jual</label>
               <input type="text" name="harga_jual" required />
           </div>

           <div class="input">
               <label>Harga Beli</label>
               <input type="text" name="harga_beli" required />
           </div>

           <div class="input">
               <label>Stok</label>
               <input type="text" name="stok" required />
           </div>

           <div class="input">
               <label>File Gambar</label>
               <input type="file" name="file_gambar" accept="image/*" />
           </div>

           <div class="submit">
               <input type="submit" name="submit" value="Simpan" />
           </div>

       </form>
   </section>
   ```

5. **Perbaiki `modules/barang/ubah.php`.**

   Ganti seluruh isi file `ubah.php` dengan kode berikut yang sudah disesuaikan:

   ```php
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
   ```

6. **Perbaiki `modules/barang/hapus.php`.**

   Ganti seluruh isi file `hapus.php` dengan kode berikut yang sudah disesuaikan:

   ```php
   <?php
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
   ?>
   ```

7. **Pengujian CRUD.**

   Setelah seluruh file disesuaikan, lakukan pengujian untuk memastikan fitur CRUD berjalan dengan baik.

   **Tampilan Awal**

   ![Tampilan Awal](screenshots/tampilan_awal.png)

   **Tambah Data**

   ![Tambah Data](screenshots/tambah_data.png)

   ![Tambah Data - Hasil](screenshots/tambah_data2.png)

   **Ubah Data**

   ![Ubah Data](screenshots/ubah_data.png)

   ![Ubah Data - Hasil](screenshots/ubah_data2.png)

   **Hapus Data**

   ![Hapus Data](screenshots/hapus_data.png)

   ![Hapus Data - Hasil](screenshots/hapus_data2.png)
