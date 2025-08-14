<?php
/**
 * ROLE GUARD
 * * File ini bertugas untuk:
 * 1. Memastikan pengguna sudah login.
 * 2. Memeriksa apakah role pengguna diizinkan untuk mengakses halaman ini.
 */

// Memulai session jika belum ada yang aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Cek apakah sudah login. Jika belum, lempar ke halaman login.
if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    $_SESSION['error_message'] = "Akses ditolak! Anda harus login terlebih dahulu.";
    header('Location: ../login/index.php');
    exit();
}

/**
 * Fungsi untuk membatasi akses berdasarkan role.
 * @param array $allowedRoles Array berisi nama-nama role yang diizinkan.
 * Contoh: restrict_access(['Super Admin', 'Admin Umum']);
 */
function restrict_access(array $allowedRoles) {
    // 2. Cek apakah role pengguna ada di dalam daftar yang diizinkan
    if (!in_array($_SESSION['role'], $allowedRoles)) {
        // Jika tidak diizinkan, lempar ke halaman dashboard utama dengan pesan error.
        $_SESSION['error_message'] = "Akses ditolak! Anda tidak memiliki hak untuk mengakses halaman tersebut.";
        header('Location: ../dashboard.php');
        exit();
    }
}
?>
