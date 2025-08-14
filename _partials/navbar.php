<?php
// Memulai session jika belum dimulai, agar kita bisa cek status login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mengambil nama file yang sedang dibuka
$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="../index.php">
            <img src="../assets/img/logo/logo.png" alt="Logo DPRD" width="30" height="30" class="d-inline-block align-text-top me-2">
            DPRD Kota Surabaya
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-exclude me-1"></i>
                        Home
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item bi bi-houses-fill me-2  <?php if ($currentPage == 'index.php') echo 'active'; ?>" href="../index.php"></i> Beranda</a></li>
                        <li><a class="dropdown-item bi bi-amd me-2          <?php if ($currentPage == 'tentang.php') echo 'active'; ?>" href="tentang.php"> Tentang</a></li>
                        <li><a class="dropdown-item bi bi-c-square me-2     <?php if ($currentPage == 'kontak.php') echo 'active'; ?>" href="kontak.php"> Kontak</a></li>
                    </ul>
                </li>


                <?php if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true) : ?>
                    <!-- MENU JIKA PENGGUNA SUDAH LOGIN -->
                    <li class="nav-item ">
                        <a class="nav-link bi bi-microsoft <?php if ($currentPage == 'dashboard.php') echo 'active'; ?>" href="../dashboard.php"> Dashboard</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i>
                            <?php echo htmlspecialchars($_SESSION['username']); // Tampilkan username ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="../login/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                <?php else : ?>
                    <!-- MENU JIKA PENGGUNA BELUM LOGIN -->
                    
                    <li class="nav-item">
                        <a class="nav-link" href="login/index.php">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
