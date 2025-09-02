<?php 
// Panggil penjaga akses berbasis peran di baris paling atas
require_once '../_config/role_guard.php';

// Batasi akses hanya untuk Super Admin dan Admin Umum
restrict_access(['Super Admin', 'Admin Umum']);

// Atur zona waktu ke Asia/Jakarta
date_default_timezone_set('Asia/Jakarta');

// Atur judul khusus untuk halaman ini
$pageTitle = 'Buku Tamu Umum'; 

require_once __DIR__ . '/../../templates/tamu/form_umum.php';
