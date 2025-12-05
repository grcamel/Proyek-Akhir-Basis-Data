<?php
include '../config.php';
$id = (int)$_GET['id'];
mysqli_query($koneksi, "DELETE FROM produk WHERE id_produk = $id");
header("Location: index.php?pesan=hapus_berhasil");
exit;
?>