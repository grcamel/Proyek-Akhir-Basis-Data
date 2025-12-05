<?php include '../config.php';
$id = (int)$_GET['id'];
$pel = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan = $id"));
$error = '';

if ($_POST) {
    $nama = trim($_POST['nama_pelanggan']);
    $alamat = trim($_POST['alamat']);
    $telepon = trim($_POST['telepon']);
    if ($nama && $alamat && $telepon) {
        mysqli_query($koneksi, "UPDATE pelanggan SET nama_pelanggan='$nama', alamat='$alamat', telepon='$telepon' WHERE id_pelanggan=$id");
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
  <title>✏️ Edit Pelanggan - Gracey</title>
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
      <h1>Edit Pelanggan</h1>
    </div>

    <div class="form-card">
      <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label for="nama_pelanggan">Nama Pelanggan</label>
          <input type="text" id="nama_pelanggan" name="nama_pelanggan" value="<?= htmlspecialchars($pel['nama_pelanggan']) ?>" required>
        </div>
        <div class="form-group">
          <label for="alamat">Alamat</label>
          <input type="text" id="alamat" name="alamat" value="<?= htmlspecialchars($pel['alamat']) ?>" required>
        </div>
        <div class="form-group">
          <label for="telepon">Telepon</label>
          <input type="tel" id="telepon" name="telepon" value="<?= htmlspecialchars($pel['telepon']) ?>" required>
        </div>
        <button type="submit" class="btn-update">✏️ Simpan Perubahan</button>
      </form>
      <a href="index.php" class="back-link">← Kembali ke Daftar Pelanggan</a>
    </div>
  </div>
</body>
</html>