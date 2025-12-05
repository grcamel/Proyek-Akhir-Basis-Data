<?php
include 'config.php'; 

$produk = mysqli_query($koneksi, "SELECT * FROM produk");
$transaksi = mysqli_query($koneksi, "
  SELECT p.id_penjualan, pr.nama_produk, pel.nama_pelanggan, p.tanggal, p.jumlah, p.total_harga
  FROM penjualan p
  JOIN produk pr ON p.id_produk = pr.id_produk
  JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan
  ORDER BY p.tanggal DESC
");
$res_pendapatan = mysqli_query($koneksi, "SELECT SUM(total_harga) AS total_pendapatan FROM penjualan");
$total_pendapatan = mysqli_fetch_assoc($res_pendapatan)['total_pendapatan'] ?? 0;
$statistik = mysqli_query($koneksi, "
  SELECT pel.id_pelanggan, pel.nama_pelanggan, COUNT(p.id_penjualan) AS jumlah_transaksi
  FROM pelanggan pel
  LEFT JOIN penjualan p ON pel.id_pelanggan = p.id_pelanggan
  GROUP BY pel.id_pelanggan, pel.nama_pelanggan
  ORDER BY jumlah_transaksi DESC
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>🏡 Dashboard - Gracey Toko</title>
  <?php include 'config.php'; ?>
  <style>
    :root { --primary: #8A6BBE; --primary-light: #A78BFA; --primary-bg: #F9F7FF; --text: #1F2937; }
    body { font-family: 'Poppins', sans-serif; background-color: var(--primary-bg); color: var(--text); padding: 20px; margin: 0; }
    .header { background: linear-gradient(135deg, var(--primary), var(--primary-light)); color: white; padding: 1.8rem 1.5rem; text-align: center; border-radius: 0 0 20px 20px; box-shadow: 0 4px 12px rgba(138, 107, 190, 0.2); }
    .header h1 { font-weight: 700; font-size: 2.4rem; letter-spacing: -0.5px; }
    .nav-links { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; margin-top: 1rem; }
    .nav-links a { background: rgba(255,255,255,0.2); color: white; text-decoration: none; padding: 8px 20px; border-radius: 20px; font-weight: 600; transition: all 0.3s; }
    .nav-links a:hover { background: white; color: var(--primary); transform: translateY(-2px); }
    .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
    .gracey-card { background: white; border-radius: 16px; box-shadow: 0 6px 20px rgba(138, 107, 190, 0.15); padding: 1.5rem; margin-bottom: 1.8rem; }
    .gracey-card h2 { color: var(--primary); font-weight: 600; margin-top: 0; padding-bottom: 0.5rem; border-bottom: 2px solid #f0ecfb; }
    .table-responsive { overflow-x: auto; }
    .gracey-table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
    .gracey-table th { background-color: #f0ecfb; color: var(--primary); font-weight: 600; padding: 12px 15px; text-align: left; }
    .gracey-table td { padding: 12px 15px; border-bottom: 1px solid #eee; }
    .gracey-table tr:hover { background-color: rgba(167, 139, 250, 0.08); }
    .summary-box { background: #f0ecfb; color: var(--primary); padding: 12px 20px; border-radius: 8px; font-weight: 600; text-align: center; margin: 1rem 0; font-size: 1.1rem; }
    .footer { text-align: center; margin-top: 3rem; padding: 1.5rem 0; color: #6B7280; font-size: 0.9rem; border-top: 1px solid #eee; }
  </style>
</head>
<body>

<div class="header">
  <h1>Gracey</h1>
  <p>Sistem Penjualan Berbasis Web — Proyek Akhir Basis Data</p>
  <div class="nav-links">
    <a href="produk/index.php">📦 Produk</a>
    <a href="pelanggan/index.php">👥 Pelanggan</a>
    <a href="penjualan/index.php">🧾 Penjualan</a>
    <a href="statistik.php">📊 Statistik</a>
  </div>
</div>

<div class="container">

  <!-- Query 1 -->
  <div class="gracey-card">
    <h2>1. Daftar Produk beserta Stok</h2>
    <div class="table-responsive">
      <table class="gracey-table">
        <thead><tr><th>ID</th><th>Produk</th><th>Harga</th><th>Stok</th></tr></thead>
        <tbody>
          <?php while ($p = mysqli_fetch_assoc($produk)): ?>
          <tr>
            <td><?= $p['id_produk'] ?></td>
            <td><?= htmlspecialchars($p['nama_produk']) ?></td>
            <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
            <td><?= $p['stok'] ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Query 2 -->
  <div class="gracey-card">
    <h2>2. Daftar Transaksi (JOIN)</h2>
    <div class="table-responsive">
      <table class="gracey-table">
        <thead><tr><th>ID</th><th>Produk</th><th>Pelanggan</th><th>Tanggal</th><th>Jumlah</th><th>Total Harga</th></tr></thead>
        <tbody>
          <?php while ($t = mysqli_fetch_assoc($transaksi)): ?>
          <tr>
            <td><?= $t['id_penjualan'] ?></td>
            <td><?= htmlspecialchars($t['nama_produk']) ?></td>
            <td><?= htmlspecialchars($t['nama_pelanggan']) ?></td>
            <td><?= $t['tanggal'] ?></td>
            <td><?= $t['jumlah'] ?></td>
            <td>Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Query 3 -->
  <div class="gracey-card">
    <h2>3. Total Pendapatan</h2>
    <div class="summary-box">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></div>
  </div>

  <!-- Query 4 -->
<div class="gracey-card">
  <h2>4. Jumlah Transaksi per Pelanggan</h2>
  <div class="table-responsive">
    <table class="gracey-table">
      <thead><tr><th>ID Pelanggan</th><th>Nama Pelanggan</th><th>Jumlah Transaksi</th></tr></thead>
      <tbody>
        <?php
        $statistik = mysqli_query($koneksi, "
          SELECT pel.id_pelanggan, pel.nama_pelanggan, COUNT(p.id_penjualan) AS jumlah_transaksi
          FROM pelanggan pel
          LEFT JOIN penjualan p ON pel.id_pelanggan = p.id_pelanggan
          GROUP BY pel.id_pelanggan, pel.nama_pelanggan
          ORDER BY jumlah_transaksi DESC
        ");
        while ($s = mysqli_fetch_assoc($statistik)) {
        ?>
          <tr>
            <td><?= $s['id_pelanggan'] ?></td>
            <td><?= htmlspecialchars($s['nama_pelanggan']) ?></td>
            <td><?= $s['jumlah_transaksi'] ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

  <div class="footer">
    &copy; 2025 Grace Amelia Manullang — XI PPLG, SMKN 1 Kota Bengkulu
  </div>
</div>

</body>
</html>