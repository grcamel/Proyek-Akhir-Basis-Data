<?php
include 'config.php';

$result = mysqli_query($koneksi, "
  SELECT pel.id_pelanggan, pel.nama_pelanggan, COUNT(p.id_penjualan) AS jumlah_transaksi
  FROM pelanggan pel
  LEFT JOIN penjualan p ON pel.id_pelanggan = p.id_pelanggan
  GROUP BY pel.id_pelanggan, pel.nama_pelanggan
  ORDER BY jumlah_transaksi DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>📊 Statistik - Gracey</title>
  <?php include 'config.php'; ?>
  <style>
    body {
      background-color: #FCFCFF;
      font-family: 'Poppins', sans-serif;
      padding: 20px;
    }

    .container {
      max-width: 1000px;
      margin: 0 auto;
    }

    .page-header {
      text-align: center;
      margin-bottom: 30px;
      padding-bottom: 15px;
      border-bottom: 2px solid #EDE9FE;
    }

    .page-header h1 {
      color: #333;
      font-size: 2rem;
      font-weight: 600;
    }

    .table-container {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(138, 107, 190, 0.1);
      overflow: hidden;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th {
      background-color: #1F2937;
      color: white;
      padding: 12px 15px;
      text-align: left;
      font-weight: 600;
    }

    td {
      padding: 12px 15px;
      border-bottom: 1px solid #E5E7EB;
    }

    tr:nth-child(even) {
      background-color: #F9F7FF;
    }

    tr:hover {
      background-color: #F3F0FD !important;
    }

    .btn-back {
      background: #8A6BBE;
      color: white;
      padding: 8px 20px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      display: inline-block;
      margin-top: 20px;
    }
    .btn-back:hover {
      background: #7a5cb5;
    }

    .footer {
      text-align: center;
      margin-top: 30px;
      color: #6B7280;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="page-header">
      <h1>📊 Jumlah Transaksi per Pelanggan</h1>
    </div>

    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>ID Pelanggan</th>
            <th>Nama Pelanggan</th>
            <th>Jumlah Transaksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= $row['id_pelanggan'] ?></td>
                <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                <td><?= $row['jumlah_transaksi'] ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="3" style="text-align:center; padding: 20px;">Tidak ada data.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div style="text-align: center;">
      <a href="dashboard.php" class="btn-back">🏡 Kembali ke Dashboard</a>
    </div>

    <div class="footer">
      © 2025 Grace Amelia Manullang — XI PPLG, SMKN 1 Kota Bengkulu
    </div>
  </div>
</body>
</html>