<?php
// Konfigurasi koneksi database Eleora Marketplace

$host = "localhost";     // Default Laragon
$user = "root";          // Default Laragon
$pass = "";              // Default Laragon (kosong)
$db   = "marketplace_eleora"; // Nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Jika ingin debugging koneksi:
// echo "Connected successfully!";
?>
