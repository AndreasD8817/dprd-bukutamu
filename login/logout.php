<?php
session_start(); // Mulai session untuk mengaksesnya

// 1. Hapus semua variabel session
$_SESSION = array();

// 2. Hancurkan session
session_destroy();

// 3. Mulai session baru untuk menyimpan pesan logout
session_start();
$_SESSION['success_message'] = "Anda telah berhasil logout.";

// 4. Arahkan kembali ke halaman login
header('Location: index.php');
exit();
?>
