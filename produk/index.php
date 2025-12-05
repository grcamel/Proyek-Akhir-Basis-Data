<?php
include '../config.php';
$cari = $_GET['cari'] ?? '';
$where = $cari ? "WHERE nama_produk LIKE '%" . mysqli_real_escape_string($koneksi, $cari) . "%'" : '';
$result = mysqli_query($koneksi, "SELECT * FROM produk $where ORDER BY id_produk ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>📦 Produk - Gracey</title>
  <?php include '../config.php'; ?>
  <style>
    body { background-color: #FCFCFF; font-family: 'Poppins', sans-serif; padding: 20px; margin: 0; }
    .container { max-width: 1200px; margin: 0 auto; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #EDE9FE; }
    .page-title { display: flex; align-items: center; gap: 10px; color: #333; font-size: 1.8rem; font-weight: 600; }
    .btn-add { background: #8A6BBE; color: white; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.2s; }
    .btn-add:hover { background: #7a5cb5; transform: translateY(-1px); }
    .search-form { margin: 15px 0; display: flex; gap: 10px; }
    .search-input { flex-grow: 1; padding: 10px 15px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 1rem; }
    .search-btn { background: #EDE9FE; border: 1px solid #D1D5DB; color: #6B7280; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; }
    .search-btn:hover { background: #D1D5DB; color: #333; }
    .table-container { background: white; border-radius: 12px; box-shadow: 0 4px 16px rgba(138, 107, 190, 0.1); overflow: hidden; }
    table { width: 100%; border-collapse: collapse; font-size: 0.95rem; }
    th { background-color: #1F2937; color: white; padding: 12px 15px; text-align: left; font-weight: 600; font-size: 0.9rem; }
    td { padding: 12px 15px; border-bottom: 1px solid #E5E7EB; }
    tr:nth-child(even) { background-color: #F9F7FF; }
    tr:hover { background-color: #F3F0FD !important; }
    .btn-edit { background: #A78BFA; color: white; padding: 5px 12px; border-radius: 4px; text-decoration: none; font-size: 0.85rem; font-weight: 600; transition: all 0.2s; }
    .btn-edit:hover { background: #9474e8; transform: scale(1.05); }
    .btn-delete { background: #F48FB1; color: white; padding: 5px 12px; border-radius: 4px; text-decoration: none; font-size: 0.85rem; font-weight: 600; transition: all 0.2s; }
    .btn-delete:hover { background: #f06d9b; transform: scale(1.05); }
    .footer-btn { text-align: center; margin-top: 25px; }
    .btn-dashboard { background: #8A6BBE; color: white; padding: 10px 24px; border-radius: 50px; text-decoration: none; font-weight: 600; display: inline-block; }
    .btn-dashboard:hover { background: #7a5cb5; }
  </style>
</head>
<body>
  <div class="container">
    <div class="page-header">
      <div class="page-title">
        <span>📦</span> Daftar Produk
      </div>
      <a href="tambah.php" class="btn-add">+ Tambah Produk</a>
    </div>

    <form method="GET" class="search-form">
      <input type="text" name="cari" class="search-input" placeholder="Cari produk..." value="<?= htmlspecialchars($cari) ?>">
      <button type="submit" class="search-btn">Cari</button>
      <?php if ($cari): ?>
        <a href="index.php" class="search-btn">Reset</a>
      <?php endif; ?>
    </form>

    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= $row['id_produk'] ?></td>
                <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                <td>
                  <?= $row['stok'] ?>
                  <?php if ($row['stok'] <= 10): ?>
                    <span class="badge bg-warning ms-2" style="color: #5D3A9B; font-weight: 600;">❗ Menipis</span>
                  <?php endif; ?>
                </td>
                <td>
                  <a href="edit.php?id=<?= $row['id_produk'] ?>" class="btn-edit">Edit</a>
                  <a href="hapus_konfirmasi.php?id=<?= $row['id_produk'] ?>" class="btn-delete">Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="5" style="text-align:center; padding: 20px;">Tidak ada produk.</td></tr>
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