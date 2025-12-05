<?php
include '../config.php';
$id = (int)$_GET['id'];
$trans = mysqli_fetch_assoc(mysqli_query($koneksi, "
  SELECT pr.nama_produk, pel.nama_pelanggan, p.jumlah
  FROM penjualan p
  JOIN produk pr ON p.id_produk = pr.id_produk
  JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan
  WHERE p.id_penjualan = $id
"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>🗑️ Hapus Transaksi - Gracey</title>
  <?php include '../config.php'; ?>
  <style>
    body { background: #F9F7FF; font-family: 'Poppins', sans-serif; padding: 40px 20px; margin: 0; }
    .container { max-width: 520px; margin: 0 auto; text-align: center; }
    .card { background: white; padding: 2.5rem; border-radius: 20px; box-shadow: 0 8px 24px rgba(138, 107, 190, 0.15); }
    .icon { font-size: 3rem; color: #F48FB1; margin-bottom: 20px; }
    .title { color: #5D3A9B; font-weight: 600; font-size: 1.5rem; margin-bottom: 15px; }
    .message { color: #6B7280; margin-bottom: 30px; line-height: 1.6; }
    .trans-detail { background: #F9F5FF; padding: 12px; border-radius: 10px; margin: 15px 0; font-weight: 600; }
    .btn { padding: 10px 24px; border-radius: 50px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; margin: 0 8px; }
    .btn-danger { background: #F48FB1; color: white; }
    .btn-danger:hover { background: #f06d9b; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(244, 143, 177, 0.3); }
    .btn-secondary { background: #EDE9FE; color: #8A6BBE; }
    .btn-secondary:hover { background: #D1C4E9; }
  </style>
</head>
<body>
  <div class="container">
    <div class="card">
      <div class="icon">⚠️</div>
      <div class="title">Yakin Hapus Transaksi?</div>
      <div class="trans-detail">
        <?= htmlspecialchars($trans['nama_produk']) ?> × <?= $trans['jumlah'] ?> → <?= htmlspecialchars($trans['nama_pelanggan']) ?>
      </div>
      <div class="message">
        Transaksi ini akan dihapus dan stok produk akan dikembalikan.
      </div>
      <div>
        <a href="hapus_aksi.php?id=<?= $id ?>" class="btn btn-danger">✅ Ya, Hapus</a>
        <a href="index.php" class="btn btn-secondary">❌ Batal</a>
      </div>
    </div>
  </div>
</body>
</html>