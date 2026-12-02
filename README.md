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

### Penjelasan Struktur Tabel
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
