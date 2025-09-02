<?php
// /public/index.php

// Mulai sesi di titik masuk utama aplikasi
session_start();

/**
 * =================================================================
 * FRONT CONTROLLER (Router Utama)
 * =================================================================
 * Semua permintaan (request) akan masuk melalui file ini.
 * Tugasnya adalah mem-parsing URL dan memanggil Controller yang sesuai.
 */

// Panggil file konfigurasi database
// Path disesuaikan karena file ini ada di dalam folder public
require_once __DIR__ . '/../config/database.php';

// Mendapatkan path URL yang diminta, tanpa query string (cth: ?page=1)
$request_uri = strtok($_SERVER['REQUEST_URI'], '?');
// Menghilangkan garis miring di awal dan akhir agar mudah di-parsing
$request = trim($request_uri, '/');

/**
 * Daftar Rute (Routing) Aplikasi
 * Format: 'URL' => 'lokasi file controller.php'
 * Ini adalah cara sederhana untuk memetakan URL ke file yang akan menanganinya.
 */
$routes = [
    // Rute halaman utama & umum
    '' => '../app/controllers/HomeController.php', // Halaman utama
    'tentang' => '../app/controllers/TentangController.php',
    'kontak' => '../app/controllers/KontakController.php',

    // Rute untuk proses Autentikasi (Login/Logout)
    'login' => '../app/controllers/AuthController.php',
    'auth/proses-login' => '../app/controllers/auth/ProsesLoginController.php',
    'auth/logout' => '../app/controllers/auth/LogoutController.php',
    'auth/signup' => '../app/controllers/auth/SignupController.php',

    // Rute untuk dashboard setelah login
    'dashboard' => '../app/controllers/DashboardController.php',

    // Rute untuk Buku Tamu Umum
    'tamu-umum' => '../app/controllers/TamuUmumController.php',
    'tamu-umum/simpan' => '../app/controllers/tamu/ProsesSimpanTamuUmum.php',
    'dashboard-umum' => '../app/controllers/DashboardUmumController.php',
    'dashboard-umum/kembali' => '../app/controllers/tamu/ProsesKembaliTamuUmum.php',


    // Rute untuk Kunjungan Kerja
    'kunjungan-kerja' => '../app/controllers/KunjunganKerjaController.php',
    'kunjungan-kerja/simpan' => '../app/controllers/kunjungan/ProsesSimpanKunjungan.php',
    'dashboard-kunjungan' => '../app/controllers/DashboardKunjunganController.php',

    // Rute untuk Panel Admin
    'admin' => '../app/controllers/AdminController.php',
    'admin/users' => '../app/controllers/admin/ManajemenUserController.php',
    'admin/users/tambah' => '../app/controllers/admin/ProsesTambahUserController.php',
    'admin/users/ubah-status' => '../app/controllers/admin/ProsesUbahStatusController.php',
    // ... tambahkan rute admin lainnya di sini
];

// Cek apakah rute yang diminta ada di dalam daftar $routes
if (array_key_exists($request, $routes)) {
    // Jika ada, panggil file controller yang sesuai
    require $routes[$request];
} else {
    // Jika tidak ada, tampilkan halaman 404 Not Found
    http_response_code(404);
    // Anda bisa membuat file 404.php yang lebih bagus
    echo "<h1>404 - Halaman Tidak Ditemukan</h1>";
    echo "Maaf, halaman yang Anda cari tidak ada.";
}