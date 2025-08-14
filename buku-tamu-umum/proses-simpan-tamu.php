<?php
// Mulai session dan panggil koneksi database
session_start();
require_once '../_config/db.php';

// Pastikan request adalah POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Ambil semua data dari form
    $resepsionis = $_POST['resepsionis'];
    $nik = $_POST['nik'];
    $nama_tamu = $_POST['nama'];
    $telepon = $_POST['telepon'];
    $tujuan = $_POST['tujuan'];
    
    // Konversi format tanggal dari form ke format DATETIME MySQL
    $jam_datang_str = $_POST['jam_datang'];
    $jam_datang_dt = DateTime::createFromFormat('d F Y, H:i:s', $jam_datang_str);
    $jam_datang_mysql = $jam_datang_dt->format('Y-m-d H:i:s');

    $nama_file_pendukung = null;

    // --- Proses Upload File (dengan validasi ukuran) ---
    if (isset($_FILES['data_pendukung']) && $_FILES['data_pendukung']['error'] == 0) {
        
        // --- PENGECEKAN UKURAN FILE DITAMBAHKAN DI SINI ---
        $max_size = 3 * 1024 * 1024; // 3 MB dalam bytes
        if ($_FILES['data_pendukung']['size'] > $max_size) {
            $_SESSION['error_message'] = "Gagal! Ukuran file tidak boleh melebihi 3MB.";
            header('Location: buku-tamu-umum.php');
            exit(); // Hentikan script jika file terlalu besar
        }

        $upload_dir = 'uploads/tamu_umum/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_extension = pathinfo($_FILES['data_pendukung']['name'], PATHINFO_EXTENSION);
        $nama_file_pendukung = "tamu_" . time() . "." . $file_extension;
        $target_file = $upload_dir . $nama_file_pendukung;

        if (!move_uploaded_file($_FILES['data_pendukung']['tmp_name'], $target_file)) {
            $_SESSION['error_message'] = "Gagal mengunggah file pendukung.";
            header('Location: buku-tamu-umum.php');
            exit();
        }
    }

    // --- Simpan ke Database ---
    $stmt = $conn->prepare("INSERT INTO tamu_umum (nama_resepsionis, nik, nama_tamu, telepon, tujuan, jam_datang, data_pendukung) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $resepsionis, $nik, $nama_tamu, $telepon, $tujuan, $jam_datang_mysql, $nama_file_pendukung);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Data tamu berhasil disimpan.";
    } else {
        $_SESSION['error_message'] = "Gagal menyimpan data tamu. Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {
    $_SESSION['error_message'] = "Akses tidak sah.";
}

// Kembali ke halaman form buku tamu
header('Location: buku-tamu-umum.php');
exit();
?>
