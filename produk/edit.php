<?php include '../config.php';
$id = (int)$_GET['id'];
$produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = $id"));
$error = '';

if ($_POST) {
    $nama = trim($_POST['nama_produk']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    if ($nama && $harga > 0 && $stok >= 0) {
        mysqli_query($koneksi, "UPDATE produk SET nama_produk='$nama', harga=$harga, stok=$stok WHERE id_produk=$id");
        header("Location: index.php?pesan=edit_berhasil");
        exit;
    } else {
        $error = "Data tidak valid.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>✏️ Edit Produk - Gracey</title>
  <?php include '../config.php'; ?>
  <style>
    body { background: #F9F7FF; font-family: 'Poppins', sans-serif; padding: 30px; }
    .container { max-width: 600px; margin: 0 auto; }
    .header { display: flex; align-items: center; gap: 15px; margin-bottom: 25px; }
    .header h1 { color: #5D3A9B; font-weight: 600; }
    .form-card { background: white; padding: 2rem; border-radius: 16px; box-shadow: 0 6px 16px rgba(138,107,190,0.12); }
    .form-group { margin-bottom: 20px; }
    label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
    input { width: 100%; padding: 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 1rem; }
    input:focus { border-color: #A78BFA; outline: none; box-shadow: 0 0 0 3px rgba(167,139,250,0.2); }
    .btn-update { background: #FFB74D; color: #333; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%; font-size: 1.05rem; }
    .btn-update:hover { background: #ffa726; }
    .back-link { color: #8A6BBE; text-decoration: none; display: inline-block; margin-top: 15px; font-weight: 600; }
    .error { background: #F48FB1; color: white; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; text-align: center; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <span style="font-size:1.8rem;">✏️</span>
      <h1>Edit Produk</h1>
    </div>

    <div class="form-card">
      <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label for="nama_produk">Nama Produk</label>
          <input type="text" id="nama_produk" name="nama_produk" value="<?= htmlspecialchars($produk['nama_produk']) ?>" required>
        </div>
        <div class="form-group">
          <label for="harga">Harga (Rp)</label>
          <input type="number" id="harga" name="harga" value="<?= $produk['harga'] ?>" min="1" required>
        </div>
        <div class="form-group">
          <label for="stok">Stok</label>
          <input type="number" id="stok" name="stok" value="<?= $produk['stok'] ?>" min="0" required>
        </div>
        <button type="submit" class="btn-update">✏️ Simpan Perubahan</button>
      </form>
      <a href="index.php" class="back-link">← Kembali ke Daftar Produk</a>
    </div>
  </div>
</body>
</html>