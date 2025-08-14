<?php
session_start();
require_once '../_config/db.php'; // Panggil koneksi database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $_SESSION['error_message'] = "Username dan password wajib diisi!";
        header('Location: index.php');
        exit();
    }

    // Ambil data user dari database, TERMASUK STATUS
    $stmt = $conn->prepare("SELECT id, username, password, role, status FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verifikasi password yang diinput dengan hash di database
        if (password_verify($password, $user['password'])) {
            
            // PENGECEKAN STATUS DITAMBAHKAN DI SINI
            if ($user['status'] == 'Non-aktif') {
                $_SESSION['error_message'] = "Login gagal. Akun Anda belum diaktifkan Hubungi Admin.";
                header('Location: index.php');
                exit();
            }

            // Jika password cocok DAN status Aktif, simpan data ke session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['is_logged_in'] = true;

            // Arahkan ke dashboard utama
            // header('Location: ../dashboard.php');
            header('Location: ../index.php');//ganti arahkan ke index.php
            exit();
        } else {
            // Jika password salah
            $_SESSION['error_message'] = "Username atau password salah.";
            header('Location: index.php');
            exit();
        }
    } else {
        // Jika username tidak ditemukan
        $_SESSION['error_message'] = "Username atau password salah.";
        header('Location: index.php');
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>
