<?php
include '../config.php';
$id = (int)$_GET['id'];

// Ambil data transaksi untuk kembalikan stok
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "
  SELECT id_produk, jumlah FROM penjualan WHERE id_penjualan = $id
"));
mysqli_query($koneksi, "UPDATE produk SET stok = stok + {$data['jumlah']} WHERE id_produk = {$data['id_produk']}");
mysqli_query($koneksi, "DELETE FROM penjualan WHERE id_penjualan = $id");

header("Location: index.php?pesan=hapus_berhasil");
exit;
?>