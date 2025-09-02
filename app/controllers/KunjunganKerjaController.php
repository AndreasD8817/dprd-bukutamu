<?php 
// Panggil penjaga akses berbasis peran di baris paling atas
require_once '../_config/role_guard.php';

// Batasi akses hanya untuk Super Admin dan Admin Kunjungan
restrict_access(['Super Admin', 'Admin Kunjungan']);

// Atur judul khusus untuk halaman ini
$pageTitle = 'Form Kunjungan Kerja'; 

require_once __DIR__ . '/../../templates/kunjungan/form_kunjungan.php';
