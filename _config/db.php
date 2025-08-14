<?php
// Pengaturan koneksi database
$db_host = 'localhost';     // Biasanya 'localhost'
$db_user = 'root';          // User default XAMPP/Laragon
$db_pass = '';              // Password default XAMPP/Laragon kosong
$db_name = 'db_dprd_bukutamu'; // Sesuaikan dengan nama database Anda

// Membuat koneksi
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>