<?php
session_start();
require_once '../_config/db.php'; // Panggil koneksi database

// Cek apakah form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi sederhana
    if (empty($username) || empty($password) || empty($confirm_password)) {
        $_SESSION['error_message'] = "Semua field wajib diisi!";
        header('Location: index.php');
        exit();
    }

    if ($password !== $confirm_password) {
        $_SESSION['error_message'] = "Password dan konfirmasi password tidak cocok!";
        header('Location: index.php');
        exit();
    }
    
    // Hash password sebelum disimpan ke database
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // DIUBAH: Tentukan status default untuk pengguna baru
    $default_status = 'Non-aktif';

    // DIUBAH: Tambahkan kolom 'status' ke dalam query INSERT
    $stmt = $conn->prepare("INSERT INTO users (username, password, status) VALUES (?, ?, ?)");
    
    // DIUBAH: 'ss' menjadi 'sss' karena ada 3 parameter string
    $stmt->bind_param("sss", $username, $hashed_password, $default_status);

    // Eksekusi statement
    if ($stmt->execute()) {
        // DIUBAH: Pesan sukses disesuaikan
        $_SESSION['success_message'] = "Registrasi berhasil! Akun Anda akan segera diaktifkan oleh Admin.";
    } else {
        // Cek jika error karena username sudah ada
        if ($conn->errno == 1062) {
            $_SESSION['error_message'] = "Username sudah digunakan, silakan pilih yang lain.";
        } else {
            $_SESSION['error_message'] = "Registrasi gagal! Error: " . $stmt->error;
        }
    }
    $stmt->close();
    $conn->close();
    
    // Kembali ke halaman login
    header('Location: index.php');
    exit();
}
?>
