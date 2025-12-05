<?php
include '../config.php';

$id = (int)$_GET['id'];

// Hapus data dari tabel produk
mysqli_query($koneksi, "DELETE FROM produk WHERE id_produk = $id");

// Redirect kembali ke daftar produk
header("Location: index.php?pesan=hapus_berhasil");
exit;
?>