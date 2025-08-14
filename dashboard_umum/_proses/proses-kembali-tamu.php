<?php
// Panggil penjaga akses dan koneksi database
require_once '../../_config/role_guard.php';
restrict_access(['Super Admin', 'Admin Umum']);
require_once '../../_config/db.php';

// Pastikan request adalah POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $tamuId = $_POST['tamu_id'];
    // Ambil waktu saat ini dalam format MySQL
    $jamKembali = date('Y-m-d H:i:s');

    if (!empty($tamuId)) {
        $stmt = $conn->prepare("UPDATE tamu_umum SET jam_kembali = ? WHERE id = ?");
        $stmt->bind_param("si", $jamKembali, $tamuId);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Jam kembali tamu berhasil dicatat.";
        } else {
            $_SESSION['error_message'] = "Gagal mencatat jam kembali.";
        }
        $stmt->close();
    } else {
        $_SESSION['error_message'] = "ID Tamu tidak valid.";
    }
    $conn->close();
} else {
    $_SESSION['error_message'] = "Akses tidak sah.";
}

// Kembali ke halaman dashboard umum
header('Location: ../dashboard-umum.php');
exit();
?>
