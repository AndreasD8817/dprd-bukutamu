<?php
// Panggil penjaga akses dan koneksi database
require_once '../../_config/role_guard.php';
restrict_access(['Super Admin']);
require_once '../../_config/db.php';

// Pastikan request adalah POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Ambil data dari form modal
    $userId = $_POST['user_id'];
    $newRole = $_POST['role'];

    // Validasi data
    if (!empty($userId) && !empty($newRole)) {
        
        // Gunakan prepared statement untuk keamanan
        $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->bind_param("si", $newRole, $userId);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Role pengguna berhasil diubah.";
        } else {
            $_SESSION['error_message'] = "Gagal mengubah role pengguna.";
        }
        $stmt->close();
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
