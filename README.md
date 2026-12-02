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
Lab8Web/
├── koneksi.php      # Koneksi ke database
├── index.php        # Menampilkan data (Read)
├── tambah.php       # Menambah data (Create)
├── ubah.php         # Mengubah data (Update)
├── hapus.php        # Menghapus data (Delete)
├── style.css        # Tampilan
├── gambar/          # Folder upload gambar barang
└── README.md        # File ini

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

sql
CREATE TABLE data_barang (
  id_barang int(10) auto_increment Primary Key,
  kategori varchar(30),
  nama varchar(30),
  gambar varchar(100),
  harga_beli decimal(10,0),
  harga_jual decimal(10,0),
  stok int(4)
);
