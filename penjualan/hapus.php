<?php
include '../config.php';

$id = (int)$_GET['id'];

// Ambil data transaksi yang akan dihapus
$trans = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_produk, jumlah FROM penjualan WHERE id_penjualan = $id"));

// Kembalikan stok
mysqli_query($koneksi, "UPDATE produk SET stok = stok + {$trans['jumlah']} WHERE id_produk = {$trans['id_produk']}");

// Hapus transaksi
mysqli_query($koneksi, "DELETE FROM penjualan WHERE id_penjualan = $id");

header("Location: index.php?pesan=hapus_berhasil");
exit;
?>