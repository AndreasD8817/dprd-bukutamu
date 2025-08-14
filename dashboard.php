<?php 
// Gunakan session_manager biasa, karena semua yang login boleh lihat halaman ini.
// Perbedaannya ada di konten yang ditampilkan.
require_once '_config/session_manager.php'; 

// Atur judul halaman
$pageTitle = 'Menu Dashboard'; 

// Panggil header
include '_partials/header.php'; 
?>

<!-- CSS Kustom (tetap sama) -->
<style>
    html, body { height: 100%; }
    body { display: flex; flex-direction: column; }
    main { flex: 1 0 auto; }
    .card-dashboard { text-decoration: none; color: inherit; }
    .card-hover { transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out; border-width: 0 0 0 4px; }
    .card-hover:hover { transform: translateY(-10px); box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important; }
    .card-dashboard .card-body i { font-size: 3.5rem; opacity: 0.5; }
</style>

<?php
// Panggil navbar
include '_partials/navbar.php'; 
?>

<!-- KONTEN UTAMA HALAMAN MENU DASHBOARD -->
<main class="container my-5">
    <div class="text-center mb-5">
        <h1 class="display-5">Pilih Dashboard</h1>
        <p class="lead">Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>! Silakan pilih panel yang tersedia.</p>
        
        <!-- Menampilkan notifikasi error jika ada -->
        <?php if (isset($_SESSION['error_message'])) : ?>
        <div class="alert alert-warning mt-3">
            <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
        <?php endif; ?>
    </div>

    <div class="row justify-content-center g-4">

        <?php // Ambil role dari session untuk pengecekan
        $userRole = $_SESSION['role']; 
        ?>

        <!-- Tampilkan Card ini HANYA untuk Super Admin atau Admin Umum -->
        <?php if ($userRole == 'Super Admin' || $userRole == 'Admin Umum') : ?>
        <div class="col-lg-4 col-md-6">
            <a href="dashboard_umum/dashboard-umum.php" class="card-dashboard">
                <div class="card card-hover shadow-sm h-100 border-primary">
                    <div class="card-body d-flex flex-column justify-content-center text-center">
                        <i class="bi bi-people-fill mx-auto mb-3 text-primary"></i>
                        <h4 class="card-title">Dashboard Tamu Umum</h4>
                        <p class="card-text text-muted">Lihat dan kelola data kunjungan tamu umum harian.</p>
                    </div>
                </div>
            </a>
        </div>
        <?php endif; ?>


        <!-- Tampilkan Card ini HANYA untuk Super Admin atau Admin Kunjungan -->
        <?php if ($userRole == 'Super Admin' || $userRole == 'Admin Kunjungan') : ?>
        <div class="col-lg-4 col-md-6">
            <a href="dashboard_kunjungan/dashboard-kunjungan.php" class="card-dashboard">
                <div class="card card-hover shadow-sm h-100 border-success">
                    <div class="card-body d-flex flex-column justify-content-center text-center">
                        <i class="bi bi-briefcase-fill mx-auto mb-3 text-success"></i>
                        <h4 class="card-title">Dashboard Kunjungan Kerja</h4>
                        <p class="card-text text-muted">Lihat dan kelola data kunjungan kerja dari instansi.</p>
                    </div>
                </div>
            </a>
        </div>
        <?php endif; ?>


        <!-- Tampilkan Card ini HANYA untuk Super Admin -->
        <?php if ($userRole == 'Super Admin') : ?>
        <div class="col-lg-4 col-md-6">
            <a href="dashboard_admin/dashboard-admin.php" class="card-dashboard">
                <div class="card card-hover shadow-sm h-100 border-danger">
                    <div class="card-body d-flex flex-column justify-content-center text-center">
                        <i class="bi bi-shield-lock-fill mx-auto mb-3 text-danger"></i>
                        <h4 class="card-title">Manajemen Pengguna</h4>
                        <p class="card-text text-muted">Tambah, hapus, dan ubah peran pengguna sistem.</p>
                    </div>
                </div>
            </a>
        </div>
        <?php endif; ?>

    </div>
</main>
<!-- AKHIR DARI KONTEN UTAMA -->

<?php 
// Panggil footer
include '_partials/footer.php'; 
?>
