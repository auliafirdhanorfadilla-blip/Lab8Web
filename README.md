# Lab8Web

# Praktikum 8: PHP dan Database MySQL

## Tujuan Praktikum
1. Mahasiswa mampu memahami konsep dasar Database.
2. Mahasiswa mampu memahami konsep dasar CRUD menggunakan PHP.
3. Mahasiswa mampu membuat program CRUD sederhana menggunakan PHP.

> CRUD = **Create** (Tambah), **Read** (Tampil), **Update** (Ubah), **Delete** (Hapus).

> Ini adalah dasar dari hampir semua aplikasi web: toko online, sistem kasir, sistem inventory, dll.

## Teknologi yang Digunakan

- XAMPP (Apache + MySQL / MariaDB)
- PHP 7 / 8
- MySQL via phpMyAdmin (`http://localhost/phpmyadmin`)
- HTML & CSS
- VS Code

## Struktur Folder
```text
Lab8Web/
│
├── gambar/            # Tempat menyimpan file gambar hasil upload
│   ├── hp_samsung.jpg
│   ├── hp_xiaomi.jpg
│   └── hp_oppo.jpg
│
├── koneksi.php        # 1x dibuat, dipakai semua file. Isinya koneksi ke database.
├── index.php          # Halaman utama. Menampilkan semua data (READ)
├── tambah.php         # Form + proses tambah barang (CREATE)
├── ubah.php           # Form + proses ubah barang (UPDATE)
├── hapus.php          # Proses hapus barang, tanpa tampilan (DELETE)
├── style.css          # Semua tampilan / CSS terpusat di sini
└── README.md          # Penjelasan proyek ini
```

## Cara Menjalankan

1. Jalankan **XAMPP Control Panel**, Start `Apache` dan `MySQL`.
2. Copy folder `Lab8Web` / `lab8web_php` ke `C:\xampp\htdocs\`
3. Buka di browser: `http://localhost/lab8web_php/`
4. Buka phpMyAdmin: `http://localhost/phpmyadmin`

---

## Langkah 1: Persiapan & Menjalankan MySQL Server

XAMPP digunakan sebagai web server lokal. Apache menjalankan PHP, sedangkan MySQL menjalankan database.

**Penjelasan:**
Tanpa Apache dan MySQL yang aktif, file `.php` tidak akan bisa dibuka dan data tidak akan tersimpan.

![XAMPP Control](screenshot/01-xampp.png)
> Screenshot: Apache dan MySQL sudah Running di XAMPP Control Panel

## Langkah 2: Membuat Database dan Tabel

Database dibuat dengan nama `latihan1`.

```sql
CREATE DATABASE latihan1;

Kemudian buat tabel data_barang:

CREATE TABLE data_barang (
  id_barang int(10) auto_increment Primary Key,
  kategori varchar(30),
  nama varchar(30),
  gambar varchar(100),
  harga_beli decimal(10,0),
  harga_jual decimal(10,0),
  stok int(4)
);
```

**Penjelasan Struktur Tabel**
- id_Barang — ID unik tiap barang. Terisi otomatis (1, 2, 3...). Dipakai untuk Ubah & Hapus.
- Kategori — Kelompok barang. Contoh: Elektronik, Komputer, Handphone.
- Nama — Nama barang. Contoh: HP Samsung Android.
- Gambar — Hanya menyimpan nama file-nya saja, contoh: hp_samsung.jpg. File aslinya disimpan di folder gambar/, agar database tidak berat.
- Harga_Beli — Harga modal dari supplier. Contoh: 2.000.000.
- Harga_Jual — Harga jual ke pembeli. Contoh: 2.400.000. Harus lebih besar dari harga beli agar untung.stok — Jumlah barang yang tersedia. Contoh: 5.

## Langkah 3: Menambahkan Data Awal (INSERT)
Data awal dimasukkan langsung lewat SQL agar saat membuka index.php sudah ada datanya.

```sql
INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok)
VALUES
('Elektronik', 'HP Samsung Android', 'hp_samsung.jpg', 2000000, 2400000, 5),
('Elektronik', 'HP Xiaomi Android', 'hp_xiaomi.jpg', 1000000, 1400000, 5),
('Elektronik', 'HP OPPO Android', 'hp_oppo.jpg', 1800000, 2300000, 5);
```
**Hasilnya**: 3 data berhasil masuk ke tabel data_barang.Data Awal

## Langkah 4: Membuat File Koneksi - koneksi.php
File ini adalah jembatan antara PHP dan MySQL. Semua file lain (index.php, tambah.php, dll) akan memanggil file ini.

```php
php<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "latihan1";

$conn = mysqli_connect($host, $user, $pass, $db);
if ($conn == false) {
  echo "Koneksi ke server gagal.";
  die();
}
// else echo "Koneksi berhasil";
?>
```

**Penjelasan :**
- localhost = server database ada di komputer sendiri.
- root = username default XAMPP.
- "" = password default XAMPP (kosong).
- mysqli_connect() = fungsi PHP untuk menyambung ke MySQL.
- Jika koneksi gagal, program berhenti (die()).
- Jika ingin tes, uncomment baris echo "Koneksi berhasil";, maka di browser akan muncul tulisan "Koneksi berhasil".

## Langkah 5: Menampilkan Data (READ) - index.php
--> File ini menampilkan semua data dari database ke dalam bentuk tabel HTML.
--> Alur kerjanya:include("koneksi.php") -> sambung ke database
--> Jalankan query SELECT * FROM data_barang
--> mysqli_fetch_array() -> ambil data baris per baris
--> Tampilkan dalam <table> dengan while loop

```php
<?php
include("koneksi.php");
$sql = 'SELECT * FROM data_barang';
$result = mysqli_query($conn, $sql);
?>
<!-- ... HTML Tabel ... -->
<?php while($row = mysqli_fetch_array($result)): ?>
<tr>
  <td><img src="gambar/<?= $row['gambar']; ?>" width="80"></td>
  <td><?= $row['nama']; ?></td>
  <td><?= $row['kategori']; ?></td>
  <td><?= $row['harga_jual']; ?></td>
  <td><?= $row['harga_beli']; ?></td>
  <td><?= $row['stok']; ?></td>
  <td>
    <a href="ubah.php?id=<?= $row['id_barang']; ?>">Ubah</a> |
    <a href="hapus.php?id=<?= $row['id_barang']; ?>">Hapus</a>
  </td>
</tr>
<?php endwhile; ?>
```

**Penjelasan**
--> Tombol Ubah dan Hapus membawa id_barang, contoh: ubah.php?id=1. Tanpa ID ini, PHP tidak tahu barang mana yang mau diubah, dan akan muncul error Undefined array key "id".
--> Kolom Gambar menampilkan file gambar, bukan tulisan. File gambar diambil dari folder gambar/.

## Langkah 6: Menambah Data (CREATE) - tambah.php
Alur kerja
1. User isi form (nama, kategori, harga, stok, upload gambar)
2. Form dikirim dengan method="post" dan enctype="multipart/form-data" (wajib untuk upload file)
3. PHP menangkap data lewat $_POST dan file lewat $_FILES
4. File gambar dipindah dari folder sementara ke folder gambar/ dengan move_uploaded_file()
5. Data disimpan ke database dengan query INSERT INTO
6. Setelah berhasil, user diarahkan kembali ke index.php dengan header('location: index.php')

```php
$sql = 'INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar) ';
$sql .= "VALUE ('{$nama}', '{$kategori}', '{$harga_jual}', '{$harga_beli}', '{$stok}', '{$gambar}')";
$result = mysqli_query($conn, $sql);
```

## Langkah 7: Mengubah Data (UPDATE) - ubah.php
Tahap 1 - Ambil data lama:
Ketika user klik Ubah di index.php, id dikirim lewat URL ($_GET['id']). 
PHP mengambil data lama itu dan menampilkannya di form agar user tidak perlu ketik ulang.

```php
$id = $_GET['id'];
$sql = "SELECT * FROM data_barang WHERE id_barang = '{$id}'";
$data = mysqli_fetch_array($result);
```
Tahap 2 - Simpan perubahan:
Setelah user klik Simpan, data baru dikirim lewat $_POST dan disimpan dengan query UPDATE.

```php
$sql = 'UPDATE data_barang SET ';
$sql .= "nama = '{$nama}', kategori = '{$kategori}', ";
$sql .= "harga_jual = '{$harga_jual}', harga_beli = '{$harga_beli}', stok = '{$stok}' ";
if (!empty($gambar)) $sql .= ", gambar = '{$gambar}' ";
$sql .= "WHERE id_barang = '{$id}'";
```

## Langkah 8: Menghapus Data (DELETE) - hapus.php
```php
<?php
include_once 'koneksi.php';
$id = $_GET['id'];
$sql = "DELETE FROM data_barang WHERE id_barang = '{$id}'";
$result = mysqli_query($conn, $sql);
header('location: index.php');
?>
```

<div align="center">
## Kesimpulan
</div>
Dari praktikum ini saya belajar:
1. **Database**: Bagaimana membuat database, tabel, dan relasi field di MySQL melalui phpMyAdmin.
2. **Koneksi**: PHP tidak bisa langsung membaca database. Harus disambungkan dulu lewat mysqli_connect() di file koneksi.php.
3. **CRUD**: 4 operasi dasar aplikasi web sudah berhasil dibuat:
   - SELECT untuk menampilkan (Read),
   - INSERT untuk menambah (Create),
   - UPDATE untuk mengubah (Update)
   - DELETE untuk menghapus (Delete)
4. **Upload File**: Gambar tidak disimpan di dalam database, yang disimpan hanya nama filenya. File aslinya disimpan di folder gambar/.
5. **GET vs POST**: $_GET digunakan untuk mengirim ID lewat URL (misal ubah.php?id=1), sedangkan $_POST digunakan untuk mengirim data form agar tidak terlihat di URL dan lebih aman.
