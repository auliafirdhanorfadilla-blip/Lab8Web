<?php
include("koneksi.php");

// 1. CEK ID, kalau gak ada langsung balik ke index
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// 2. AMBIL DATA LAMA
$query = mysqli_query($koneksi, "SELECT * FROM data_barang WHERE id_barang = '$id'");
$data = mysqli_fetch_array($query);

// Kalau data gak ketemu, balik juga
if (!$data) {
    header("Location: index.php");
    exit;
}

// 3. PROSES SIMPAN KALAU TOMBOL DIKLIK
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok = $_POST['stok'];

    // Kalau ada gambar baru, upload. Kalau gak ada, pakai gambar lama
    if ($_FILES['gambar']['name'] != "") {
        $gambar = $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "gambar/" . $gambar);
    } else {
        $gambar = $data['gambar'];
    }

    $update = mysqli_query($koneksi, "UPDATE data_barang SET 
        nama='$nama', kategori='$kategori', harga_jual='$harga_jual', 
        harga_beli='$harga_beli', stok='$stok', gambar='$gambar' 
        WHERE id_barang='$id'");

    if ($update) {
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Ubah Barang</title>
<style>
    * { box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }
  body { margin:0; background:#eef2f7; display:flex; justify-content:center; padding:30px 15px; }
  .container { width:100%; max-width:520px; }
  .back-link { display:inline-block; margin-bottom:15px; color:#1a3a5a; text-decoration:none; font-weight:600; font-size:14px; }
  .card { background:#fff; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.08); overflow:hidden; }
  .card-header { background:#1a3a5a; color:#fff; padding:20px 25px; }
  .card-header h2 { margin:0; font-size:22px; }
  .card-header p { margin:5px 0 0; font-size:13px; opacity:.8; }
  .card-body { padding:25px; }
  .form-group { margin-bottom:16px; }
  .form-group label { display:block; margin-bottom:6px; font-weight:600; font-size:14px; }
  .form-group input, .form-group select { width:100%; padding:11px 12px; border:1px solid #d0d7de; border-radius:8px; font-size:14px; outline:none; }
  .row { display:flex; gap:12px; } .row .form-group { flex:1; }
  .btn-group { display:flex; gap:10px; margin-top:20px; }
  .btn-simpan { flex:1; background:#1a3a5a; color:#fff; border:none; padding:12px; border-radius:8px; font-weight:700; cursor:pointer; }
  .btn-batal { flex:1; background:#eef2f7; color:#333; text-decoration:none; text-align:center; padding:12px; border-radius:8px; font-weight:600; }
  .gambar-lama img { width:100px; border-radius:8px; margin-top:5px; }
</style>
</head>
<body>
<div class="container">
  <a href="index.php" class="back-link">← Kembali ke Data Barang</a>
  <div class="card">
    <div class="card-header"><h2>Ubah Barang</h2><p>Ubah data barang di bawah ini</p></div>
    <div class="card-body">
      <form method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label>Nama Barang</label>
          <input type="text" name="Nama" value="<?= $data['Nama'] ?>" required>
        </div>
        <div class="form-group">
          <label>Kategori</label>
          <select name="Kategori">
            <option value="Komputer" <?= $data['Kategori']=='Komputer' ? 'selected' : '' ?>>Komputer</option>
            <option value="Elektronik" <?= $data['Kategori']=='Elektronik' ? 'selected' : '' ?>>Elektronik</option>
            <option value="Handphone" <?= $data['Kategori']=='Handphone' ? 'selected' : '' ?>>Handphone</option>
          </select>
        </div>
        <div class="row">
          <div class="form-group"><label>Harga Jual</label><input type="number" name="Harga_Jual" value="<?= $data['Harga_Jual'] ?>" required></div>
          <div class="form-group"><label>Harga Beli</label><input type="number" name="Harga_Beli" value="<?= $data['Harga_Beli'] ?>" required></div>
        </div>
        <div class="form-group"><label>Stok</label><input type="number" name="Stok" value="<?= $data['Stok'] ?>" required></div>
        <div class="form-group">
          <label>File Gambar</label>
          <input type="file" name="Gambar">
          <?php if($data['Gambar'] != ""): ?>
          <div class="Gambar-lama"><small>Gambar lama:</small><br><img src="Gambar/<?= $data['Gambar'] ?>"></div>
          <?php endif; ?>
        </div>
        <div class="btn-group">
          <button type="submit" name="simpan" class="btn-simpan">Simpan Perubahan</button>
          <a href="index.php" class="btn-batal">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>