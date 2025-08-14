<?php 
// Panggil penjaga akses berbasis peran di baris paling atas
require_once '../_config/role_guard.php';

// Batasi akses hanya untuk Super Admin dan Admin Umum
restrict_access(['Super Admin', 'Admin Umum']);

// Atur zona waktu ke Asia/Jakarta
date_default_timezone_set('Asia/Jakarta');

// Atur judul khusus untuk halaman ini
$pageTitle = 'Buku Tamu Umum'; 

// Panggil bagian header
include '../_partials/header.php'; 

// Panggil bagian navbar
include '../_partials/navbar.php'; 
?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <!-- Menampilkan notifikasi sukses atau error -->
            <?php if (isset($_SESSION['success_message'])) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error_message'])) : ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0 text-center">Form Buku Tamu Umum</h4>
                </div>
                <div class="card-body">
                    <form action="proses-simpan-tamu.php" method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label for="resepsionis" class="form-label">1. Nama Resepsionis</label>
                            <input type="text" class="form-control" id="resepsionis" name="resepsionis" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" readonly required>
                        </div>

                        <div class="mb-3">
                            <label for="nik" class="form-label">3. NIK</label>
                            <input type="text" class="form-control" id="nik" name="nik" placeholder="Masukkan 16 digit NIK" required>
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label">4. Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap tamu" required>
                        </div>

                        <div class="mb-3">
                            <label for="telepon" class="form-label">5. No. Telp/WA</label>
                            <input type="tel" class="form-control" id="telepon" name="telepon" placeholder="Contoh: 081234567890" required>
                        </div>

                        <div class="mb-3">
                            <label for="tujuan" class="form-label">6. Tujuan Kedatangan</label>
                            <textarea class="form-control" id="tujuan" name="tujuan" rows="3" placeholder="Jelaskan tujuan kedatangan Anda" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="jam_datang" class="form-label">7. Jam Kedatangan</label>
                            <input type="text" class="form-control" id="jam_datang" name="jam_datang" value="<?php echo date('d F Y, H:i:s'); ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="data_pendukung" class="form-label">8. Data Pendukung (Opsional)</label>
                            <input class="form-control" type="file" id="data_pendukung" name="data_pendukung" accept=".doc, .docx, .pdf, .jpg, .jpeg">
                            <div class="form-text">
                                Format file yang diizinkan: DOC, PDF, JPG.
                            </div>
                        </div>

                        <hr>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Simpan Data</button>
                            <a href="../index.php" class="btn btn-secondary">Kembali ke Beranda</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<?php 
// Panggil bagian footer
include '../_partials/footer.php'; 
?>
