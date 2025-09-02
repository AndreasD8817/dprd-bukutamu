<?php 
// Panggil penjaga akses dan koneksi database
require_once '../_config/role_guard.php';
restrict_access(['Super Admin', 'Admin Umum']);
require_once '../_config/db.php';
?>
<?php 
// Atur judul halaman
$pageTitle = 'Dashboard Tamu Umum'; 

require_once __DIR__ . '/../../templates/dashboard/umum.php';
