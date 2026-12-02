<?php
// include koneksi kamu disini
// include("koneksi.php");
// echo "Koneksi berhasil"; <-- HAPUS / komen ini, biar gak muncul di atas
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Barang</title>
<style>
    * { box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }
  body {
    margin: 0;
    background: #eef2f7;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    min-height: 100vh;
    padding: 30px 15px;
  }
  .container { width: 100%; max-width: 520px; }
  .back-link {
    display: inline-block;
    margin-bottom: 15px;
    color: #1a3a5a;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
  }
  .card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
  }
  .card-header {
    background: #1a3a5a;
    color: #fff;
    padding: 20px 25px;
  }
  .card-header h2 { margin: 0; font-size: 22px; }
  .card-header p { margin: 5px 0 0; font-size: 13px; opacity: 0.8; }
  .card-body { padding: 25px; }
  .form-group { margin-bottom: 16px; }
  .form-group label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    font-size: 14px;
    color: #333;
  }
  .form-group input,
  .form-group select {
    width: 100%;
    padding: 11px 12px;
    border: 1px solid #d0d7de;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    transition: 0.2s;
  }
  .form-group input:focus,
  .form-group select:focus {
    border-color: #1a3a5a;
    box-shadow: 0 0 0 3px rgba(26,58,90,0.12);
  }
  .row { display: flex; gap: 12px; }
  .row .form-group { flex: 1; }
  input[type="file"] {
    border: 1px dashed #b0b8c1;
    background: #f8fafc;
    cursor: pointer;
  }
  .btn-group { display: flex; gap: 10px; margin-top: 20px; }
  .btn-simpan {
    flex: 1;
    background: #1a3a5a;
    color: #fff;
    border: none;
    padding: 12px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
  }
  .btn-simpan:hover { background: #234e77; }
  .btn-batal {
    flex: 1;
    background: #eef2f7;
    color: #333;
    text-decoration: none;
    text-align: center;
    padding: 12px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    display: block;
  }
</style>
</head>
<body>

<div class="container">
  <a href="index.php" class="back-link">← Kembali ke Data Barang</a>

  <div class="card">
    <div class="card-header">
      <h2>Tambah Barang</h2>
      <p>Lengkapi data barang baru di bawah ini</p>
    </div>

    <div class="card-body">
      <form action="" method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label>Nama Barang</label>
          <input type="text" name="nama" placeholder="Contoh: Laptop ASUS..." required>
        </div>

        <div class="form-group">
          <label>Kategori</label>
          <select name="kategori">
            <option value="Komputer">Komputer</option>
            <option value="Elektronik">Elektronik</option>
            <option value="Handphone">Handphone</option>
          </select>
        </div>

        <div class="row">
          <div class="form-group">
            <label>Harga Jual</label>
            <input type="number" name="harga_jual" placeholder="0" required>
          </div>
          <div class="form-group">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli" placeholder="0" required>
          </div>
        </div>

        <div class="form-group">
          <label>Stok</label>
          <input type="number" name="stok" placeholder="0" required>
        </div>

        <div class="form-group">
          <label>File Gambar</label>
          <input type="file" name="gambar">
        </div>

        <div class="btn-group">
          <button type="submit" name="simpan" class="btn-simpan">Simpan Barang</button>
          <a href="index.php" class="btn-batal">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>