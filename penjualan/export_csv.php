<?php
include '../config.php';
$result = mysqli_query($koneksi, "
  SELECT pr.nama_produk, pel.nama_pelanggan, p.tanggal, p.jumlah, p.total_harga
  FROM penjualan p
  JOIN produk pr ON p.id_produk = pr.id_produk
  JOIN pelanggan pel ON p.id_pelanggan = pel.id_pelanggan
  ORDER BY p.tanggal
");

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="laporan_penjualan_gracey.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['Produk', 'Pelanggan', 'Tanggal', 'Jumlah', 'Total Harga']);
while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, $row);
}
fclose($output);
exit;
?>