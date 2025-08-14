<?php
// Panggil penjaga akses dan koneksi database
require_once '../../_config/role_guard.php';
restrict_access(['Super Admin']);
require_once '../../_config/db.php';

// Pastikan request adalah POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Ambil data dari form modal
    $userId = $_POST['user_id'];
    $newUsername = $_POST['username'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    // Validasi dasar
    if (empty($userId) || empty($newUsername)) {
        $_SESSION['error_message'] = "Username tidak boleh kosong.";
        header('Location: ../dashboard-admin.php');
        exit();
    }

    // Cek apakah password baru diisi dan cocok
    if (!empty($newPassword)) {
        if ($newPassword !== $confirmPassword) {
            $_SESSION['error_message'] = "Password baru dan konfirmasi tidak cocok.";
            header('Location: ../dashboard-admin.php');
            exit();
        }
        // Jika password baru ada, hash password tersebut
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        // Query untuk update username DAN password
        $stmt = $conn->prepare("UPDATE users SET username = ?, password = ? WHERE id = ?");
        $stmt->bind_param("ssi", $newUsername, $hashedPassword, $userId);

    } else {
        // Jika password tidak diisi, hanya update username
        $stmt = $conn->prepare("UPDATE users SET username = ? WHERE id = ?");
        $stmt->bind_param("si", $newUsername, $userId);
    }

    // Eksekusi query
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Data pengguna berhasil diperbarui.";
        // Jika superadmin mengedit akunnya sendiri, update session username
        if ($userId == $_SESSION['user_id']) {
            $_SESSION['username'] = $newUsername;
        }
    } else {
        if ($conn->errno == 1062) { // Error untuk duplicate entry
            $_SESSION['error_message'] = "Username '{$newUsername}' sudah digunakan.";
        } else {
            $_SESSION['error_message'] = "Gagal memperbarui data pengguna.";
        }
    }
    $stmt->close();
    $conn->close();
} else {
    $_SESSION['error_message'] = "Akses tidak sah.";
}

// Kembali ke halaman dashboard admin
header('Location: ../dashboard-admin.php');
exit();
?>
