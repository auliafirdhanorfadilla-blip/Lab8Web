<?php include("koneksi.php"); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Barang</title>
<style>
    * { box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }
  body { margin: 0; background: #eef2f7; padding: 30px 15px; display:flex; justify-content:center; }
  .container { width: 100%; max-width: 900px; background:#fff; padding:25px 30px; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.08); }
  h1 { margin:0 0 15px; font-size:28px; }
  hr { border:none; border-top:1px solid #ddd; margin:0 0 15px; }
  .btn-tambah { display:inline-block; background:#1a3a5a; color:#fff; text-decoration:none; padding:10px 18px; border-radius:8px; font-weight:600; margin-bottom:18px; }
  table { width:100%; border-collapse:collapse; font-size:14px; }
  th, td { border:1px solid #d0d7de; padding:10px; text-align:center; }
  th { background:#f2f4f7; }
  td:nth-child(2) { text-align:left; }
  img.produk { width:80px; height:80px; object-fit:cover; border-radius:6px; }
  a.aksi { text-decoration:none; font-weight:600; margin:0 3px; }
  a.ubah { color:#2563eb; }
  a.hapus { color:#dc2626; }
</style>
</head>
<body>
<div class="container">
  <h1>Data Barang</h1>
  <hr>
  <a href="tambah.php" class="btn-tambah">+ Tambah Barang</a>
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
    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM data_barang");
    while($data = mysqli_fetch_array($query)){
    ?>
    <tr>
      <td>
        <?php if($data['Gambar'] != ""): ?>
          <img class="Produk" src="Gambar/<?= $data['Gambar'] ?>">
        <?php else: ?>
          <span style="color:#999;font-size:12px;">No Image</span>
        <?php endif; ?>
      </td>
      <td><?= $data['Nama'] ?></td>
      <td><?= $data['Kategori'] ?></td>
      <td><?= number_format($data['Harga_Jual'], 0, ',', '.') ?></td>
      <td><?= number_format($data['Harga_Beli'], 0, ',', '.') ?></td>
      <td><?= $data['Stok'] ?></td>
      <td>
        <a class="aksi ubah" href="ubah.php?id=<?= $data['id_Barang'] ?>">Ubah</a>
        <a class="aksi hapus" href="hapus.php?id=<?= $data['id_Barang'] ?>" onclick="return confirm('Yakin dihapus?')">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </table>
</div>
</body>
</html>