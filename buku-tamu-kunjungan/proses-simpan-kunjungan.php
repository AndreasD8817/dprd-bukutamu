<?php
// Mulai session dan panggil koneksi database
session_start();
require_once '../_config/db.php';

// Pastikan request adalah POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Ambil semua data dari form
    $nama_instansi = $_POST['nama_instansi'];
    $tanggal_kunjungan = $_POST['tanggal_kunjungan'];
    $pimpinan_rombongan = $_POST['pimpinan_rombongan'];
    $jabatan_pimpinan = $_POST['jabatan_pimpinan'];
    $jumlah_peserta = $_POST['jumlah_peserta'];
    $nama_pendamping = $_POST['nama_pendamping'];
    $telepon_pendamping = $_POST['telepon_pendamping'];

    $nama_file_surat = null;
    $nama_file_foto = null;

    // --- Fungsi Bantuan untuk Upload File ---
    function upload_file($file_input_name, $upload_sub_dir) {
        if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] == 0) {
            
            // --- PENGECEKAN UKURAN FILE DITAMBAHKAN DI SINI ---
            $max_size = 3 * 1024 * 1024; // 3 MB dalam bytes
            if ($_FILES[$file_input_name]['size'] > $max_size) {
                // Kembalikan pesan error jika file terlalu besar
                return 'size_error';
            }

            $upload_dir = 'uploads/' . $upload_sub_dir . '/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $file_extension = pathinfo($_FILES[$file_input_name]['name'], PATHINFO_EXTENSION);
            $unique_filename = "kunjungan_" . time() . "_" . uniqid() . "." . $file_extension;
            $target_file = $upload_dir . $unique_filename;

            if (move_uploaded_file($_FILES[$file_input_name]['tmp_name'], $target_file)) {
                return $unique_filename;
            }
        }
        return null;
    }

    // --- Proses Upload Surat dan Foto ---
    $nama_file_surat = upload_file('surat_permohonan', 'surat_kunjungan');
    $nama_file_foto = upload_file('foto_kegiatan', 'foto_kunjungan');
    
    // --- Tangani Error Ukuran File ---
    if ($nama_file_surat === 'size_error' || $nama_file_foto === 'size_error') {
        $_SESSION['error_message'] = "Gagal! Ukuran file tidak boleh melebihi 3MB.";
        header('Location: buku-tamu-kunjungan.php');
        exit();
    }

    // --- Simpan ke Database ---
    $stmt = $conn->prepare(
        "INSERT INTO tamu_kunjungan (nama_instansi, tanggal_kunjungan, pimpinan_rombongan, jabatan_pimpinan, jumlah_peserta, nama_pendamping, telepon_pendamping, surat_permohonan, foto_kegiatan) 
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("ssssissss", $nama_instansi, $tanggal_kunjungan, $pimpinan_rombongan, $jabatan_pimpinan, $jumlah_peserta, $nama_pendamping, $telepon_pendamping, $nama_file_surat, $nama_file_foto);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Data kunjungan kerja berhasil disimpan.";
    } else {
        $_SESSION['error_message'] = "Gagal menyimpan data. Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {
    $_SESSION['error_message'] = "Akses tidak sah.";
}

// Kembali ke halaman form
header('Location: buku-tamu-kunjungan.php');
exit();
?>
