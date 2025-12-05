<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "gracey";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>

<!-- Font & Gaya Bootstrap -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Gaya Tema Ungu Pastel Gracey -->
<style>
:root {
  --primary: #8A6BBE;
  --primary-light: #A78BFA;
  --primary-pastel: #EDE9FE;
  --bg-light: #F9F7FF;
}

body {
  font-family: 'Poppins', sans-serif;
  background-color: var(--bg-light);
  color: #333;
}

.btn-primary {
  background-color: var(--primary);
  border-color: var(--primary);
}
.btn-primary:hover {
  background-color: #7a5cb5;
}
</style>