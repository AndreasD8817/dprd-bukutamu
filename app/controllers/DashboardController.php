<?php 
// Gunakan session_manager biasa, karena semua yang login boleh lihat halaman ini.
// Perbedaannya ada di konten yang ditampilkan.
require_once '_config/session_manager.php'; 

// Atur judul halaman
$pageTitle = 'Menu Dashboard'; 

require_once __DIR__ . '/templates/dashboard/index.php';
