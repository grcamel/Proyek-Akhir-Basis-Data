<?php
include 'config.php';

$transaksi = mysqli_query($koneksi, "
  SELECT pr.nama_produk, pel.nama_pelanggan, p.tanggal, p.jumlah, p.total_harga
  FROM penjualan p
  JOIN produk pr ON p.id_produk = pr.id_produk
  JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan
  ORDER BY p.tanggal
");
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Laporan Penjualan - Gracey</title>
  <style>
    @media print { 
      .no-print { display: none; } 
    }
    body {
      font-family: 'Poppins', Arial, sans-serif;
      padding: 30px;
      background: white;
    }
    .header {
      text-align: center;
      margin-bottom: 30px;
    }
    .header h1 {
      color: #8A6BBE;
      font-size: 28px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      border: 1px solid #333;
      padding: 10px;
      text-align: left;
    }
    th {
      background-color: #F0ECFB;
      color: #5D3A9B;
    }
    .footer {
      margin-top: 40px;
      text-align: center;
      color: #666;
      font-size: 14px;
    }
  </style>
</head>
<body>

<div class="header">
  <h1>LAPORAN PENJUALAN</h1>
  <p><strong>Gracey Toko</strong><br>SMK Negeri 1 Kota Bengkulu</p>
</div>

<table>
  <thead>
    <tr>
      <th>Produk</th>
      <th>Pelanggan</th>
      <th>Tanggal</th>
      <th>Jumlah</th>
      <th>Total Harga</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($t = mysqli_fetch_assoc($transaksi)): ?>
    <tr>
      <td><?= $t['nama_produk'] ?></td>
      <td><?= $t['nama_pelanggan'] ?></td>
      <td><?= $t['tanggal'] ?></td>
      <td><?= $t['jumlah'] ?></td>
      <td>Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<div class="footer">
  &copy; 2025 Grace Amelia Manullang — Proyek Akhir Basis Data
</div>

<div class="no-print" style="text-align: center; margin-top: 30px;">
  <button onclick="window.print()" style="
    background: #8A6BBE; color: white; padding: 10px 24px; border: none; 
    border-radius: 8px; font-weight: 600; cursor: pointer;
  ">🖨️ Cetak Laporan</button>
  <a href="dashboard.php" style="
    background: #EDE9FE; color: #5D3A9B; padding: 10px 24px; text-decoration: none; 
    border-radius: 8px; font-weight: 600; margin-left: 10px;
  ">Kembali ke Dashboard</a>
</div>

</body>
</html>