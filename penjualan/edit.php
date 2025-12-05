<?php include '../config.php';
$id = (int)$_GET['id'];
$trans = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM penjualan WHERE id_penjualan = $id"));
$produk = mysqli_query($koneksi, "SELECT id_produk, nama_produk, harga FROM produk");
$pelanggan = mysqli_query($koneksi, "SELECT id_pelanggan, nama_pelanggan FROM pelanggan");

if ($_POST) {
    $id_produk = (int)$_POST['id_produk'];
    $id_pelanggan = (int)$_POST['id_pelanggan'];
    $tanggal = $_POST['tanggal'];
    $jumlah = (int)$_POST['jumlah'];
    $total_harga = (int)$_POST['total_harga_raw'];

    // Update transaksi
    mysqli_query($koneksi, "UPDATE penjualan SET id_produk=$id_produk, id_pelanggan=$id_pelanggan, tanggal='$tanggal', jumlah=$jumlah, total_harga=$total_harga WHERE id_penjualan=$id");
    header("Location: index.php?pesan=edit_berhasil");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>✏️ Edit Transaksi - Gracey</title>
  <?php include '../config.php'; ?>
  <style>
    /* SALIN STYLE DARI TAMBAH.PHP DI ATAS */
    body { background: #F9F7FF; font-family: 'Poppins', sans-serif; padding: 30px; }
    .container { max-width: 650px; margin: 0 auto; }
    .header { display: flex; align-items: center; gap: 15px; margin-bottom: 25px; }
    .header h1 { color: #5D3A9B; font-weight: 600; }
    .form-card { background: white; padding: 2rem; border-radius: 16px; box-shadow: 0 6px 16px rgba(138,107,190,0.12); }
    .form-group { margin-bottom: 20px; }
    label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
    select, input { width: 100%; padding: 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 1rem; }
    select:focus, input:focus { border-color: #A78BFA; outline: none; box-shadow: 0 0 0 3px rgba(167,139,250,0.2); }
    .btn-update { background: #FFB74D; color: #333; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%; font-size: 1.05rem; }
    .btn-update:hover { background: #ffa726; }
    .back-link { color: #8A6BBE; text-decoration: none; display: inline-block; margin-top: 15px; font-weight: 600; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <span style="font-size:1.8rem;">✏️</span>
      <h1>Edit Transaksi</h1>
    </div>

    <div class="form-card">
      <form method="POST">
        <div class="form-group">
          <label>Pilih Produk</label>
          <select name="id_produk" required>
            <?php while ($p = mysqli_fetch_assoc($produk)): ?>
              <option value="<?= $p['id_produk'] ?>" <?= $p['id_produk'] == $trans['id_produk'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['nama_produk']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-group">
          <label>Pilih Pelanggan</label>
          <select name="id_pelanggan" required>
            <?php while ($pl = mysqli_fetch_assoc($pelanggan)): ?>
              <option value="<?= $pl['id_pelanggan'] ?>" <?= $pl['id_pelanggan'] == $trans['id_pelanggan'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($pl['nama_pelanggan']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-group">
          <label>Tanggal</label>
          <input type="date" name="tanggal" value="<?= $trans['tanggal'] ?>" required>
        </div>

        <div class="form-group">
          <label>Jumlah</label>
          <input type="number" name="jumlah" value="<?= $trans['jumlah'] ?>" min="1" required>
        </div>

        <input type="hidden" name="total_harga_raw" value="<?= $trans['total_harga'] ?>">
        <button type="submit" class="btn-update">✏️ Simpan Perubahan</button>
      </form>
      <a href="index.php" class="back-link">← Kembali ke Daftar Transaksi</a>
    </div>
  </div>
</body>
</html>