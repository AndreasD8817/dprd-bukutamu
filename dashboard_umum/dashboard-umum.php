<?php 
// Panggil penjaga akses dan koneksi database
require_once '../_config/role_guard.php';
restrict_access(['Super Admin', 'Admin Umum']);
require_once '../_config/db.php';
?>
<?php 
// Atur judul halaman
$pageTitle = 'Dashboard Tamu Umum'; 

// Panggil header
include '../_partials/header.php'; 
?>

<!-- CSS Kustom untuk halaman dashboard -->
<style>
    html, body { height: 100%; }
    body { display: flex; flex-direction: column; }
    main { flex: 1 0 auto; }
    @keyframes pulse-warning {
        0% { box-shadow: 0 0 0 0 rgba(255, 28, 7, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(255, 193, 7, 0); }
        100% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0); }
    }
    .alert-pulse { animation: pulse-warning 2s infinite; }
</style>

<?php
// Panggil navbar
include '../_partials/navbar.php'; 

// --- PENGAMBILAN DATA (DENGAN LOGIKA PENCARIAN & PAGINATION) ---

// 1. Pengaturan Pagination
$limit = 10; // Jumlah data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// 2. Logika Pencarian
$search_query_condition = "";
$search_param_url = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_term = mysqli_real_escape_string($conn, $_GET['search']);
    // Kondisi WHERE untuk query
    $search_query_condition = " WHERE nama_tamu LIKE '%$search_term%' OR nik LIKE '%$search_term%'";
    // Parameter untuk URL pagination
    $search_param_url = "&search=" . urlencode($search_term);
}

// 3. Query untuk menghitung total data (dengan filter pencarian)
$total_result = mysqli_query($conn, "SELECT COUNT(id) AS total FROM tamu_umum" . $search_query_condition);
$total_records = mysqli_fetch_assoc($total_result)['total'];
$total_pages = ceil($total_records / $limit);

// 4. Query untuk mengambil data tamu (dengan filter pencarian dan limit)
$query_tamu = "SELECT * FROM tamu_umum" . $search_query_condition . " ORDER BY jam_datang DESC LIMIT $limit OFFSET $offset";
$result_tamu = mysqli_query($conn, $query_tamu);

// Data untuk Card (tidak terpengaruh pagination/pencarian)
$count_today = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) AS total FROM tamu_umum WHERE DATE(jam_datang) = CURDATE()"))['total'];
$count_month = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) AS total FROM tamu_umum WHERE YEAR(jam_datang) = YEAR(CURDATE()) AND MONTH(jam_datang) = MONTH(CURDATE())"))['total'];
$count_year = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) AS total FROM tamu_umum WHERE YEAR(jam_datang) = YEAR(CURDATE())"))['total'];
$count_not_returned = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) AS total FROM tamu_umum WHERE jam_kembali IS NULL"))['total'];
?>

<!-- KONTEN UTAMA HALAMAN DASHBOARD -->
<main class="container-fluid my-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Tamu Umum</h1>
        <a href="../buku-tamu-umum/buku-tamu-umum.php" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-lg me-2"></i>Tambah Kunjungan Baru
        </a>
    </div>

    <!-- Card Jumlah Kunjungan -->
    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Kunjungan (Hari Ini)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $count_today; ?></div>
                        </div>
                        <div class="col-auto"><i class="bi bi-calendar-day fs-2 text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Kunjungan (Bulan Ini)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $count_month; ?></div>
                        </div>
                        <div class="col-auto"><i class="bi bi-calendar-month fs-2 text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Kunjungan (Tahun Ini)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $count_year; ?></div>
                        </div>
                        <div class="col-auto"><i class="bi bi-calendar-event fs-2 text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifikasi Tamu Belum Kembali -->
    <?php if ($count_not_returned > 0) : ?>
    <div class="alert alert-warning alert-pulse" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Perhatian!</strong> Terdapat <strong><?php echo $count_not_returned; ?> tamu</strong> yang belum mengembalikan kartu visitor.
    </div>
    <?php endif; ?>

    <!-- Tabel Kunjungan -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Data Kunjungan Tamu Umum</h6>
            <!-- Form Pencarian Fungsional -->
            <form action="dashboard-umum.php" method="GET" class="d-none d-sm-inline-block form-inline w-50">
                <div class="input-group">
                    <input type="text" name="search" class="form-control small" placeholder="Cari berdasarkan nama atau NIK..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Resepsionis</th>
                            <th>NIK</th>
                            <th>Nama Tamu</th>
                            <th>No. Tlp/WA</th>
                            <th>Tujuan</th>
                            <th>Jam Datang</th>
                            <th>Jam Kembali</th>
                            <th>Data Pendukung</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Penomoran disesuaikan dengan halaman
                        $no = $offset + 1;
                        while ($tamu = mysqli_fetch_assoc($result_tamu)) {
                        ?>
                        <tr>
                            <td class="text-center"><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($tamu['nama_resepsionis']); ?></td>
                            <td><?php echo htmlspecialchars($tamu['nik']); ?></td>
                            <td><?php echo htmlspecialchars($tamu['nama_tamu']); ?></td>
                            <td><?php echo htmlspecialchars($tamu['telepon']); ?></td>
                            <td><?php echo htmlspecialchars($tamu['tujuan']); ?></td>
                            <td class ="text-center"><?php echo date('d M Y, H:i', strtotime($tamu['jam_datang'])); ?></td>
                            <td class ="text-center"><?php echo !empty($tamu['jam_kembali']) ? date('d M Y, H:i', strtotime($tamu['jam_kembali'])) : ''; ?></td>
                            <td class="text-center">
                                <?php if (!empty($tamu['data_pendukung'])) : ?>
                                    <a href="../buku-tamu-umum/uploads/tamu_umum/<?php echo htmlspecialchars($tamu['data_pendukung']); ?>" target="_blank">Lihat File</a>
                                <?php else : ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if (empty($tamu['jam_kembali'])) : ?>
                                    <form action="_proses/proses-kembali-tamu.php" method="POST" class="d-inline">
                                        <input type="hidden" name="tamu_id" value="<?php echo $tamu['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-success">Sudah Kembali</button>
                                    </form>
                                <?php else : ?>
                                    <span class="badge bg-secondary">Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php } // Akhir loop while ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination Dinamis -->
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-end">
                    <!-- Tombol Previous -->
                    <li class="page-item <?php if($page <= 1){ echo 'disabled'; } ?>">
                        <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo $search_param_url; ?>">Previous</a>
                    </li>
                    
                    <!-- Link Halaman -->
                    <?php for($i = 1; $i <= $total_pages; $i++ ): ?>
                    <li class="page-item <?php if($page == $i) {echo 'active'; } ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?><?php echo $search_param_url; ?>"><?php echo $i; ?></a>
                    </li>
                    <?php endfor; ?>
                    
                    <!-- Tombol Next -->
                    <li class="page-item <?php if($page >= $total_pages) { echo 'disabled'; } ?>">
                        <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo $search_param_url; ?>">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</main>

<?php 
// Panggil footer
include '../_partials/footer.php'; 
?>
