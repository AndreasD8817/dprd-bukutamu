<?php 
// Panggil penjaga akses dan koneksi database
require_once '../_config/role_guard.php';
restrict_access(['Super Admin', 'Admin Kunjungan']);
require_once '../_config/db.php';
?>
<?php 
// Atur judul halaman
$pageTitle = 'Dashboard Kunjungan Kerja'; 

require_once __DIR__ . '/../../templates/dashboard/kunjungan.php';
