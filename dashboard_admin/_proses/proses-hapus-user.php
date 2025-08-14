<?php
// Panggil penjaga akses dan koneksi database
require_once '../../_config/role_guard.php';
restrict_access(['Super Admin']);
require_once '../../_config/db.php';

// Pastikan request adalah POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $userId = $_POST['user_id_to_delete'];

    // Validasi data
    if (!empty($userId)) {
        // PENTING: Tambahan keamanan untuk mencegah Super Admin menghapus dirinya sendiri
        $stmt_check = $conn->prepare("SELECT username FROM users WHERE id = ?");
        $stmt_check->bind_param("i", $userId);
        $stmt_check->execute();
        $result = $stmt_check->get_result();
        $user = $result->fetch_assoc();

        if ($user && $user['username'] == 'superadmin') {
            $_SESSION['error_message'] = "Aksi ditolak! Akun 'superadmin' tidak dapat dihapus.";
        } else {
            // Lanjutkan proses hapus jika bukan superadmin
            $stmt_delete = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt_delete->bind_param("i", $userId);

            if ($stmt_delete->execute()) {
                $_SESSION['success_message'] = "Pengguna berhasil dihapus.";
            } else {
                $_SESSION['error_message'] = "Gagal menghapus pengguna.";
            }
            $stmt_delete->close();
        }
        $stmt_check->close();
    } else {
        $_SESSION['error_message'] = "Data tidak valid.";
    }
    $conn->close();
} else {
    $_SESSION['error_message'] = "Akses tidak sah.";
}

// Kembali ke halaman dashboard admin
header('Location: ../dashboard-admin.php');
exit();
?>
