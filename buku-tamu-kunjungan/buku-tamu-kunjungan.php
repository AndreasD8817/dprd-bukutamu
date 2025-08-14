<?php 
// Panggil penjaga akses berbasis peran di baris paling atas
require_once '../_config/role_guard.php';

// Batasi akses hanya untuk Super Admin dan Admin Kunjungan
restrict_access(['Super Admin', 'Admin Kunjungan']);

// Atur judul khusus untuk halaman ini
$pageTitle = 'Form Kunjungan Kerja'; 

// Panggil bagian header
include '../_partials/header.php'; 

// Panggil bagian navbar
include '../_partials/navbar.php'; 
?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-9">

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
                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">Formulir Kunjungan Kerja</h4>
                </div>
                <div class="card-body">
                    <form action="proses-simpan-kunjungan.php" method="POST" enctype="multipart/form-data">
                        <!-- ... (Seluruh isi form Anda tetap sama) ... -->
                        <div class="mb-3">
                            <label for="nama_instansi" class="form-label">1. Nama Instansi</label>
                            <input type="text" class="form-control" id="nama_instansi" name="nama_instansi" placeholder="Contoh: Universitas Airlangga" required>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_kunjungan" class="form-label">2. Tanggal Kunjungan Kerja</label>
                            <input type="date" class="form-control" id="tanggal_kunjungan" name="tanggal_kunjungan" required>
                        </div>
                        <div class="mb-3">
                            <label for="pimpinan_rombongan" class="form-label">3. Nama Pimpinan Rombongan</label>
                            <input type="text" class="form-control" id="pimpinan_rombongan" name="pimpinan_rombongan" placeholder="Masukkan nama lengkap pimpinan" required>
                        </div>
                        <div class="mb-3">
                            <label for="jabatan_pimpinan" class="form-label">4. Jabatan Pimpinan Rombongan</label>
                            <input type="text" class="form-control" id="jabatan_pimpinan" name="jabatan_pimpinan" placeholder="Contoh: Dekan Fakultas Ilmu Sosial" required>
                        </div>
                        <div class="mb-3">
                            <label for="jumlah_peserta" class="form-label">5. Jumlah Peserta Kunjungan</label>
                            <input type="number" class="form-control" id="jumlah_peserta" name="jumlah_peserta" placeholder="Masukkan hanya angka" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama_pendamping" class="form-label">6. Nama Pendamping Rombongan</label>
                            <input type="text" class="form-control" id="nama_pendamping" name="nama_pendamping" placeholder="Nama narahubung yang bisa dihubungi" required>
                        </div>
                        <div class="mb-3">
                            <label for="telepon_pendamping" class="form-label">7. No. HP/WA Pendamping</label>
                            <input type="tel" class="form-control" id="telepon_pendamping" name="telepon_pendamping" placeholder="Contoh: 081234567890" required>
                        </div>
                        <div class="mb-3">
                            <label for="surat_permohonan" class="form-label">8. Unggah Surat Permohonan (Opsional)</label>
                            <input class="form-control" type="file" id="surat_permohonan" name="surat_permohonan" accept=".pdf,.doc,.docx">
                            <div class="form-text">Format file yang diizinkan: PDF, DOC, DOCX.Ukuran maksimal: 3MB.</div>
                        </div>
                        <div class="mb-3">
                            <label for="foto_kegiatan" class="form-label">9. Unggah Foto Kegiatan (Opsional)</label>
                            <input class="form-control" type="file" id="foto_kegiatan" name="foto_kegiatan" accept="image/jpeg,image/png">
                            <div class="form-text">Format file yang diizinkan: JPG, PNG.Ukuran maksimal: 3MB.</div>
                        </div>
                        <hr>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">Simpan Data Kunjungan</button>
                            <a href="index.php" class="btn btn-secondary">Kembali ke Beranda</a>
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
