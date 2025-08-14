<?php
// Panggil penjaga akses, hanya Super Admin yang boleh
// DIUBAH: Tambahkan ../ untuk naik satu level folder
require_once '../../_config/role_guard.php';
restrict_access(['Super Admin']);

// Panggil koneksi database
// DIUBAH: Tambahkan ../ untuk naik satu level folder
require_once '../../_config/db.php';

// Pastikan request adalah POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $userId = $_POST['user_id'];
    $newStatus = $_POST['new_status'];

    // Validasi sederhana
    if (!empty($userId) && ($newStatus == 'Aktif' || $newStatus == 'Non-aktif')) {
        
        // Gunakan prepared statement untuk keamanan
        $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $newStatus, $userId);

        if ($stmt->execute()) {
            // Jika berhasil, set pesan sukses
            $_SESSION['success_message'] = "Status pengguna berhasil diubah.";
        } else {
            // Jika gagal, set pesan error
            $_SESSION['error_message'] = "Gagal mengubah status pengguna.";
        }
        $stmt->close();
    } else {
        $_SESSION['error_message'] = "Data tidak valid.";
    }

    $conn->close();
} else {
    $_SESSION['error_message'] = "Akses tidak sah.";
}

// Kembali ke halaman dashboard admin di folder yang sama
// Path ini sudah benar karena tujuannya ada di folder yang sama
header('Location: ../dashboard-admin.php');
exit();
?>
