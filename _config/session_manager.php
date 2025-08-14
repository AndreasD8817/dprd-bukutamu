<?php
/**
 * SESSION MANAGER
 * * File ini bertugas untuk:
 * 1. Memulai session.
 * 2. Memeriksa apakah pengguna sudah login.
 * 3. Jika belum login, akan dilempar kembali ke halaman login.
 * * Letakkan file ini di baris paling atas dari setiap halaman yang ingin Anda proteksi.
 */

// Memulai session jika belum ada yang aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah variabel session 'is_logged_in' ada dan bernilai true
// Jika tidak, artinya pengguna belum login
if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    
    // Simpan pesan error untuk ditampilkan di halaman login
    $_SESSION['error_message'] = "Akses ditolak! Anda harus login terlebih dahulu.";
    
    // Arahkan pengguna kembali ke halaman login
    // Pastikan path ini sesuai dengan struktur folder Anda
    header('Location: login/index.php');
    exit(); // Hentikan eksekusi script selanjutnya
}
?>
