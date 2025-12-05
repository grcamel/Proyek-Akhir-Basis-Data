<?php
include '../config.php';
$id = (int)$_GET['id'];
mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id_pelanggan = $id");
mysqli_query($koneksi, "DELETE FROM penjualan WHERE id_pelanggan = $id");
header("Location: index.php?pesan=hapus_berhasil");
exit;
?>