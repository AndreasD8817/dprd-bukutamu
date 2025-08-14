<?php 
// Panggil penjaga akses dan koneksi database
require_once '../_config/role_guard.php';
restrict_access(['Super Admin']);
require_once '../_config/db.php';
?>
<?php 
// Atur judul halaman
$pageTitle = 'Dashboard Super Admin'; 

// Panggil header
include '../_partials/header.php'; 
?>

<!-- CSS Kustom untuk Tombol Non-aktif dan Sticky Footer -->
<style>
    html, body { height: 100%; }
    body { display: flex; flex-direction: column; }
    main { flex: 1 0 auto; }
    @keyframes fast-pulse-danger {
        0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
        70% { box-shadow: 0 0 0 8px rgba(220, 53, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
    }
    .btn-pulse-danger { animation: fast-pulse-danger 1s infinite; }
</style>

<?php
// Panggil navbar
include '../_partials/navbar.php'; 
?>

<!-- KONTEN UTAMA HALAMAN DASHBOARD ADMIN -->
<main class="container-fluid my-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Pengguna</h1>
        <button type="button" class="btn btn-danger shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahUserModal">
            <i class="bi bi-person-plus-fill me-2"></i>Tambah Pengguna Baru
        </button>
    </div>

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

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-danger">Daftar Pengguna Sistem</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="userTable" width="100%" cellspacing="0">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT id, username, role, status, created_at FROM users ORDER BY id ASC";
                        $result = mysqli_query($conn, $query);
                        $no = 1;
                        while ($user = mysqli_fetch_assoc($result)) {
                        ?>
                        <tr>
                            <td class="text-center"><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td class="text-center">
                                <?php 
                                $role_badge_class = 'bg-secondary';
                                if ($user['role'] == 'Super Admin') $role_badge_class = 'bg-danger';
                                if ($user['role'] == 'Admin Umum') $role_badge_class = 'bg-primary';
                                if ($user['role'] == 'Admin Kunjungan') $role_badge_class = 'bg-success';
                                ?>
                                <span class="badge <?php echo $role_badge_class; ?>"><?php echo htmlspecialchars($user['role']); ?></span>
                            </td>
                            <td class="text-center">
                                <?php 
                                $status_badge_class = $user['status'] == 'Aktif' ? 'bg-success' : 'bg-danger';
                                ?>
                                <span class="badge <?php echo $status_badge_class; ?>"><?php echo htmlspecialchars($user['status']); ?></span>
                            </td>
                            <td class="text-center"><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editUserModal"
                                        data-user-id="<?php echo $user['id']; ?>"
                                        data-username="<?php echo htmlspecialchars($user['username']); ?>">
                                    Edit
                                </button>
                                <?php if ($user['username'] == 'superadmin') : ?>
                                    <!-- Tombol lain dinonaktifkan untuk superadmin -->
                                    <button class="btn btn-sm btn-secondary" disabled>Ubah Role</button>
                                    <button class="btn btn-sm btn-secondary" disabled>Hapus</button>
                                    <button class="btn btn-sm btn-secondary" disabled>Ubah Status</button>
                                <?php else : ?>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#ubahRoleModal" 
                                            data-user-id="<?php echo $user['id']; ?>" 
                                            data-username="<?php echo htmlspecialchars($user['username']); ?>" 
                                            data-user-role="<?php echo htmlspecialchars($user['role']); ?>">
                                        Ubah Role
                                    </button>

                                    <!-- DIUBAH: Tombol Hapus selalu muncul, tapi dinonaktifkan jika bukan superadmin -->
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#hapusUserModal"
                                            data-user-id="<?php echo $user['id']; ?>"
                                            data-username="<?php echo htmlspecialchars($user['username']); ?>"
                                            <?php echo (isset($_SESSION['username']) && $_SESSION['username'] == 'superadmin') ? '' : 'disabled'; ?>>
                                        Hapus
                                    </button>
                                    
                                    <!-- Tombol Aktifkan/Non-aktifkan -->
                                    <form action="_proses/proses-ubah-status.php" method="POST" class="d-inline">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <?php if ($user['status'] == 'Aktif') : ?>
                                            <input type="hidden" name="new_status" value="Non-aktif">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Non-aktifkan</button>
                                        <?php else : ?>
                                            <input type="hidden" name="new_status" value="Aktif">
                                            <button type="submit" class="btn btn-sm btn-success btn-pulse-danger">Aktifkan</button>
                                        <?php endif; ?>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- ... (Modal Tambah User dan Ubah Role tetap sama) ... -->
<div class="modal fade" id="tambahUserModal" tabindex="-1" aria-labelledby="tambahUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahUserModalLabel">Form Tambah Pengguna Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="_proses/proses-tambah-user.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="" selected disabled>-- Pilih Role --</option>
                            <option value="Admin Umum">Admin Umum</option>
                            <option value="Admin Kunjungan">Admin Kunjungan</option>
                            <option value="Super Admin">Super Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="ubahRoleModal" tabindex="-1" aria-labelledby="ubahRoleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ubahRoleModalLabel">Ubah Role Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="_proses/proses-ubah-role.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" id="editUserId" name="user_id">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" id="editUsername" name="username" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="editUserRole" class="form-label">Role Baru</label>
                        <select class="form-select" id="editUserRole" name="role" required>
                            <option value="Admin Umum">Admin Umum</option>
                            <option value="Admin Kunjungan">Admin Kunjungan</option>
                            <option value="Super Admin">Super Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update Role</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL BARU UNTUK KONFIRMASI HAPUS -->
<div class="modal fade" id="hapusUserModal" tabindex="-1" aria-labelledby="hapusUserModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="hapusUserModalLabel">Konfirmasi Hapus Pengguna</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Apakah Anda yakin ingin menghapus pengguna <strong id="usernameToDelete"></strong>? Tindakan ini tidak dapat dibatalkan.
      </div>
      <div class="modal-footer">
        <form action="_proses/proses-hapus-user.php" method="POST">
            <input type="hidden" id="userIdToDelete" name="user_id_to_delete">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- AKHIR MODAL HAPUS -->
<!-- MODAL BARU UNTUK EDIT USER -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editUserModalLabel">Edit Pengguna</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="_proses/proses-edit-user.php" method="POST">
          <div class="modal-body">
            <input type="hidden" id="editDataUserId" name="user_id">
            
            <div class="mb-3">
                <label for="editDataUsername" class="form-label">Username</label>
                <input type="text" class="form-control" id="editDataUsername" name="username" required>
            </div>
            <hr>
            <p class="text-muted small">Kosongkan password jika tidak ingin mengubahnya.</p>
            <div class="mb-3">
                <label for="new_password" class="form-label">Password Baru</label>
                <input type="password" class="form-control" id="new_password" name="new_password">
            </div>
            <div class="mb-3">
                <label for="confirm_password_edit" class="form-label">Konfirmasi Password Baru</label>
                <input type="password" class="form-control" id="confirm_password_edit" name="confirm_password">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
          </div>
      </form>
    </div>
  </div>
</div>
<!-- AKHIR MODAL EDIT USER -->


<!-- JavaScript untuk semua modal -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Script untuk Modal Ubah Role
    var ubahRoleModal = document.getElementById('ubahRoleModal');
    if(ubahRoleModal) {
        ubahRoleModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var userId = button.getAttribute('data-user-id');
            var username = button.getAttribute('data-username');
            var userRole = button.getAttribute('data-user-role');
            ubahRoleModal.querySelector('#editUserId').value = userId;
            ubahRoleModal.querySelector('#editUsername').value = username;
            ubahRoleModal.querySelector('#editUserRole').value = userRole;
            ubahRoleModal.querySelector('.modal-title').textContent = 'Ubah Role untuk ' + username;
        });
    }

    // Script untuk Modal Hapus Pengguna
    var hapusUserModal = document.getElementById('hapusUserModal');
    if(hapusUserModal) {
        hapusUserModal.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            var userId = button.getAttribute('data-user-id');
            var username = button.getAttribute('data-username');
            hapusUserModal.querySelector('#userIdToDelete').value = userId;
            hapusUserModal.querySelector('#usernameToDelete').textContent = username;
        });
    }

    // SCRIPT BARU UNTUK MODAL EDIT USER
    var editUserModal = document.getElementById('editUserModal');
    if(editUserModal) {
        editUserModal.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            var userId = button.getAttribute('data-user-id');
            var username = button.getAttribute('data-username');

            // Perbarui konten modal
            editUserModal.querySelector('.modal-title').textContent = 'Edit Pengguna: ' + username;
            editUserModal.querySelector('#editDataUserId').value = userId;
            editUserModal.querySelector('#editDataUsername').value = username;

            // Kosongkan field password setiap kali modal dibuka
            editUserModal.querySelector('#new_password').value = '';
            editUserModal.querySelector('#confirm_password_edit').value = '';
        });
    }
});
</script>


<?php 
// Panggil footer
include '../_partials/footer.php'; 
?>
