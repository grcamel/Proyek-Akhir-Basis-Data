<?php include '../config.php';
$error = '';
if ($_POST) {
    $nama = trim($_POST['nama_produk']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    if ($nama && $harga > 0 && $stok >= 0) {
        mysqli_query($koneksi, "INSERT INTO produk (nama_produk, harga, stok) VALUES ('$nama', $harga, $stok)");
        header("Location: index.php?pesan=berhasil");
        exit;
    } else {
        $error = "Semua field wajib diisi dengan data valid.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>➕ Tambah Produk - Gracey</title>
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
    .btn-save { background: #81C784; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%; font-size: 1.05rem; }
    .btn-save:hover { background: #66bb6a; }
    .back-link { color: #8A6BBE; text-decoration: none; display: inline-block; margin-top: 15px; font-weight: 600; }
    .error { background: #F48FB1; color: white; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; text-align: center; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <span style="font-size:1.8rem;">💜</span>
      <h1>Tambah Produk Baru</h1>
    </div>

    <div class="form-card">
      <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label for="nama_produk">Nama Produk</label>
          <input type="text" id="nama_produk" name="nama_produk" required>
        </div>
        <div class="form-group">
          <label for="harga">Harga (Rp)</label>
          <input type="number" id="harga" name="harga" min="1" required>
        </div>
        <div class="form-group">
          <label for="stok">Stok</label>
          <input type="number" id="stok" name="stok" min="0" required>
        </div>
        <button type="submit" class="btn-save">💾 Simpan Produk</button>
      </form>
      <a href="index.php" class="back-link">← Kembali ke Daftar Produk</a>
    </div>
  </div>
</body>
</html>