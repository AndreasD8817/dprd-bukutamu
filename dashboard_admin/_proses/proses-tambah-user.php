<?php
// Panggil penjaga akses dan koneksi database
require_once '../../_config/role_guard.php';
restrict_access(['Super Admin']);
require_once '../../_config/db.php';

// Pastikan request adalah POST dari form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Ambil data dari form modal
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];

    // --- Validasi Input ---
    // 1. Cek apakah ada field yang kosong
    if (empty($username) || empty($password) || empty($confirm_password) || empty($role)) {
        $_SESSION['error_message'] = "Semua field wajib diisi!";
        header('Location: dashboard-admin.php');
        exit();
    }

    // 2. Cek apakah password dan konfirmasi password cocok
    if ($password !== $confirm_password) {
        $_SESSION['error_message'] = "Password dan konfirmasi password tidak cocok!";
        header('Location: dashboard-admin.php');
        exit();
    }
    
    // --- Proses ke Database ---
    // 3. Hash password untuk keamanan sebelum disimpan
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 4. Gunakan prepared statements untuk mencegah SQL Injection
    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    // 'sss' berarti ketiga parameter adalah string
    $stmt->bind_param("sss", $username, $hashed_password, $role);

    // 5. Eksekusi statement dan berikan notifikasi
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Pengguna baru berhasil ditambahkan.";
    } else {
        // Cek jika error karena username sudah ada (error code 1062 untuk duplicate entry)
        if ($conn->errno == 1062) {
            $_SESSION['error_message'] = "Username '{$username}' sudah digunakan. Silakan pilih username lain.";
        } else {
            $_SESSION['error_message'] = "Gagal menambahkan pengguna! Error: " . $stmt->error;
        }
    }
    
    // Tutup statement dan koneksi
    $stmt->close();
    $conn->close();
    
} else {
    // Jika halaman diakses langsung tanpa melalui form POST
    $_SESSION['error_message'] = "Akses tidak sah.";
}

// Kembali ke halaman dashboard admin
header('Location: ../dashboard-admin.php');
exit();
?>
