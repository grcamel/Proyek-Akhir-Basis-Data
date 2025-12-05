<?php
include '../config.php';

$filter = $_GET['filter'] ?? 'all';
$where = '';
if ($filter === 'hari_ini') {
    $where = "WHERE p.tanggal = CURDATE()";
} elseif ($filter === 'minggu_ini') {
    $where = "WHERE p.tanggal >= CURDATE() - INTERVAL 7 DAY";
} elseif ($filter === 'bulan_ini') {
    $where = "WHERE p.tanggal >= CURDATE() - INTERVAL 1 MONTH";
}

$result = mysqli_query($koneksi, "
  SELECT p.id_penjualan, pr.nama_produk, pel.nama_pelanggan, p.tanggal, p.jumlah, p.total_harga
  FROM penjualan p
  JOIN produk pr ON p.id_produk = pr.id_produk
  JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan
  $where
  ORDER BY p.tanggal DESC
");
$total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_harga) AS total FROM penjualan"))['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>🧾 Penjualan - Gracey</title>
  <?php include '../config.php'; ?>
  <style>
    body { background-color: #FCFCFF; font-family: 'Poppins', sans-serif; padding: 20px; margin: 0; }
    .container { max-width: 1200px; margin: 0 auto; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #EDE9FE; }
    .page-title { display: flex; align-items: center; gap: 10px; color: #333; font-size: 1.8rem; font-weight: 600; }
    .summary-box { background: #F0ECFB; padding: 10px 20px; border-radius: 8px; font-weight: 600; color: #5D3A9B; display: inline-block; margin-bottom: 15px; }
    .btn-add, .btn-print, .btn-export { background: #8A6BBE; color: white; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.2s; display: inline-block; margin-left: 8px; }
    .btn-add:hover, .btn-print:hover, .btn-export:hover { background: #7a5cb5; transform: translateY(-1px); }
    .table-container { background: white; border-radius: 12px; box-shadow: 0 4px 16px rgba(138, 107, 190, 0.1); overflow: hidden; margin-top: 10px; }
    table { width: 100%; border-collapse: collapse; font-size: 0.95rem; }
    th { background-color: #1F2937; color: white; padding: 12px 15px; text-align: left; font-weight: 600; font-size: 0.9rem; }
    td { padding: 12px 15px; border-bottom: 1px solid #E5E7EB; }
    tr:nth-child(even) { background-color: #F9F7FF; }
    tr:hover { background-color: #F3F0FD !important; }
    .btn-edit { background: #A78BFA; color: white; padding: 5px 12px; border-radius: 4px; text-decoration: none; font-size: 0.85rem; font-weight: 600; }
    .btn-delete { background: #F48FB1; color: white; padding: 5px 12px; border-radius: 4px; text-decoration: none; font-size: 0.85rem; font-weight: 600; }
    .footer-btn { text-align: center; margin-top: 25px; }
    .btn-dashboard { background: #8A6BBE; color: white; padding: 10px 24px; border-radius: 50px; text-decoration: none; font-weight: 600; display: inline-block; }
    .btn-dashboard:hover { background: #7a5cb5; }
  </style>
</head>
<body>
  <div class="container">
    <div class="page-header">
      <div class="page-title">
        <span>🧾</span> Daftar Transaksi Penjualan
      </div>
      <div>
        <a href="tambah.php" class="btn-add">+ Tambah Transaksi</a>
        <a href="../cetak.php" class="btn-print">🖨️ Cetak</a>
        <a href="export_csv.php" class="btn-export">📤 Export CSV</a>
      </div>
    </div>

    <div class="summary-box">
      Total Pendapatan: <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong>
    </div>

    <!-- Filter Tanggal -->
    <div class="btn-group mb-3" role="group" style="margin: 15px 0;">
      <a href="?filter=all" class="btn btn-outline-secondary <?= $filter=='all' ? 'active' : '' ?>">Semua</a>
      <a href="?filter=hari_ini" class="btn btn-outline-secondary <?= $filter=='hari_ini' ? 'active' : '' ?>">Hari Ini</a>
      <a href="?filter=minggu_ini" class="btn btn-outline-secondary <?= $filter=='minggu_ini' ? 'active' : '' ?>">Minggu Ini</a>
      <a href="?filter=bulan_ini" class="btn btn-outline-secondary <?= $filter=='bulan_ini' ? 'active' : '' ?>">Bulan Ini</a>
    </div>

    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Produk</th>
            <th>Pelanggan</th>
            <th>Tanggal</th>
            <th>Jumlah</th>
            <th>Total Harga</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= $row['id_penjualan'] ?></td>
                <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                <td><?= $row['tanggal'] ?></td>
                <td><?= $row['jumlah'] ?></td>
                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                <td>
                  <a href="edit.php?id=<?= $row['id_penjualan'] ?>" class="btn-edit">Edit</a>
                  <a href="hapus_konfirmasi.php?id=<?= $row['id_penjualan'] ?>" class="btn-delete">Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="7" style="text-align:center; padding: 20px;">Belum ada transaksi.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="footer-btn">
      <a href="../dashboard.php" class="btn-dashboard">🏡 Kembali ke Dashboard</a>
    </div>
  </div>
</body>
</html>