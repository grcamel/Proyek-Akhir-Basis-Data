<?php
include '../config.php';

// Ambil ID dari URL (contoh: hapus.php?id=1)
$id = (int)$_GET['id'];

// Hapus data dari tabel pelanggan
mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id_pelanggan = $id");

// Redirect kembali ke daftar pelanggan
header("Location: index.php?pesan=pelanggan_dihapus");
exit;
?>