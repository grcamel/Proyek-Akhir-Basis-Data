<?php include '../config.php';
$produk = mysqli_query($koneksi, "SELECT id_produk, nama_produk, harga, stok FROM produk");
$pelanggan = mysqli_query($koneksi, "SELECT id_pelanggan, nama_pelanggan FROM pelanggan");

$error = '';
if ($_POST) {
    $id_produk = (int)$_POST['id_produk'];
    $id_pelanggan = (int)$_POST['id_pelanggan'];
    $tanggal = $_POST['tanggal'];
    $jumlah = (int)$_POST['jumlah'];
    $total_harga = (int)$_POST['total_harga_raw'];

    $stok_tersedia = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT stok FROM produk WHERE id_produk = $id_produk"))['stok'];

    if ($jumlah > $stok_tersedia) {
        $error = "Stok tidak mencukupi! Tersedia: $stok_tersedia";
    } elseif ($id_produk && $id_pelanggan && $tanggal && $jumlah > 0) {
        mysqli_query($koneksi, "INSERT INTO penjualan (id_produk, id_pelanggan, tanggal, jumlah, total_harga) VALUES ($id_produk, $id_pelanggan, '$tanggal', $jumlah, $total_harga)");
        mysqli_query($koneksi, "UPDATE produk SET stok = stok - $jumlah WHERE id_produk = $id_produk");
        header("Location: index.php?pesan=transaksi_berhasil");
        exit;
    } else {
        $error = "Isi semua field dengan benar.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>➕ Tambah Transaksi - Gracey</title>
  <?php include '../config.php'; ?>
  <style>
    body { background: #F9F7FF; font-family: 'Poppins', sans-serif; padding: 30px; }
    .container { max-width: 650px; margin: 0 auto; }
    .header { display: flex; align-items: center; gap: 15px; margin-bottom: 25px; }
    .header h1 { color: #5D3A9B; font-weight: 600; }
    .form-card { background: white; padding: 2rem; border-radius: 16px; box-shadow: 0 6px 16px rgba(138,107,190,0.12); }
    .form-group { margin-bottom: 20px; }
    label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
    select, input { width: 100%; padding: 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 1rem; }
    select:focus, input:focus { border-color: #A78BFA; outline: none; box-shadow: 0 0 0 3px rgba(167,139,250,0.2); }
    .btn-save { background: #81C784; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%; font-size: 1.05rem; }
    .btn-save:hover { background: #66bb6a; }
    .back-link { color: #8A6BBE; text-decoration: none; display: inline-block; margin-top: 15px; font-weight: 600; }
    .error { background: #F48FB1; color: white; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; text-align: center; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <span style="font-size:1.8rem;">🧾</span>
      <h1>Tambah Transaksi Baru</h1>
    </div>

    <div class="form-card">
      <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" id="formTransaksi">
        <div class="form-group">
          <label for="id_produk">Pilih Produk</label>
          <select name="id_produk" id="id_produk" required onchange="hitungTotal()">
            <option value="">-- Pilih Produk --</option>
            <?php while ($p = mysqli_fetch_assoc($produk)): ?>
              <option value="<?= $p['id_produk'] ?>" data-harga="<?= $p['harga'] ?>" data-stok="<?= $p['stok'] ?>">
                <?= htmlspecialchars($p['nama_produk']) ?> (Stok: <?= $p['stok'] ?>, Rp <?= number_format($p['harga'], 0, ',', '.') ?>)
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="id_pelanggan">Pilih Pelanggan</label>
          <select name="id_pelanggan" required>
            <option value="">-- Pilih Pelanggan --</option>
            <?php while ($pl = mysqli_fetch_assoc($pelanggan)): ?>
              <option value="<?= $pl['id_pelanggan'] ?>"><?= htmlspecialchars($pl['nama_pelanggan']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="tanggal">Tanggal Transaksi</label>
          <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="form-group">
          <label for="jumlah">Jumlah</label>
          <input type="number" name="jumlah" id="jumlah" min="1" value="1" required onchange="hitungTotal()">
        </div>

        <div class="form-group">
          <label for="total_harga">Total Harga</label>
          <input type="text" id="total_harga" readonly placeholder="Akan dihitung otomatis">
          <input type="hidden" name="total_harga_raw" id="total_harga_raw">
        </div>

        <button type="submit" class="btn-save">✅ Simpan Transaksi</button>
      </form>
      <a href="index.php" class="back-link">← Kembali ke Daftar Transaksi</a>
    </div>
  </div>

  <script>
    function hitungTotal() {
      const produk = document.getElementById('id_produk');
      const jumlah = parseInt(document.getElementById('jumlah').value) || 0;
      const harga = parseInt(produk.options[produk.selectedIndex]?.dataset.harga) || 0;
      const total = harga * jumlah;
      document.getElementById('total_harga').value = total ? 'Rp ' + total.toLocaleString('id-ID') : '';
      document.getElementById('total_harga_raw').value = total;
    }
    document.getElementById('jumlah').addEventListener('input', hitungTotal);
  </script>
</body>
</html>