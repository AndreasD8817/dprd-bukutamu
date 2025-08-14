<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    
    <!-- Font Awesome (untuk ikon) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Kustomisasi CSS -->
    <style>
        /* CSS untuk Sticky Footer */
        html {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Memastikan body mengisi seluruh tinggi layar */
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        .main-content {
            flex: 1; /* Membuat konten utama tumbuh dan mendorong footer ke bawah */
        }
        /* Akhir dari CSS untuk Sticky Footer */


        .contact-container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .contact-info {
            background-color: #ffffff;
            padding: 40px;
            border-right: 1px solid #e9ecef;
        }

        .contact-info .icon {
            font-size: 24px;
            color: #00bcd4; /* Warna ikon toska */
            margin-right: 20px;
            width: 40px;
            text-align: center;
        }

        .contact-info h5 {
            font-weight: 700;
            color: #343a40;
        }

        .contact-info p {
            color: #6c757d;
            margin-bottom: 0;
        }

        .contact-form {
            padding: 40px;
        }

        .contact-form h2 {
            font-weight: 700;
            color: #00bcd4; /* Warna judul toska */
        }
        
        .contact-form .form-control {
            background-color: #eefbfc; /* Warna latar input toska muda */
            border: 1px solid transparent;
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .contact-form .form-control:focus {
            background-color: white;
            border-color: #00bcd4;
            box-shadow: 0 0 0 0.25rem rgba(0, 188, 212, 0.25);
        }

        .btn-custom {
            background-color: #00bcd4;
            color: white;
            border-radius: 8px;
            padding: 12px 25px;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .btn-custom:hover {
            background-color: #0097a7;
            color: white;
        }
        
        .btn-whatsapp {
            background-color: #25D366;
            color: white;
            border-radius: 8px;
            padding: 12px 25px;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .btn-whatsapp:hover {
            background-color: #1EBE57;
            color: white;
        }

        /* Garis pemisah vertikal hanya untuk desktop */
        @media (max-width: 767.98px) {
            .contact-info {
                border-right: none;
                border-bottom: 1px solid #e9ecef;
            }
        }
    </style>
</head>
<body>

    <?php include '_partials/navbar.php'; ?>

    <!-- Wrapper Konten Utama untuk Sticky Footer -->
    <main class="main-content">
        <div class="container my-5">
            <div class="contact-container">
                <div class="row g-0">
                    <!-- Kolom Kiri: Info Kontak -->
                    <div class="col-md-4 contact-info">
                        <div class="d-flex align-items-start mb-4">
                            <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <h5>Alamat</h5>
                                <p>Gedung DPRD Kota Surabaya Jl. Yos Sudarso No. 123,<br>Surabaya, Indonesia 60111</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-4">
                            <div class="icon"><i class="fas fa-phone-alt"></i></div>
                            <div>
                                <h5>Telepon</h5>
                                <p>+62 21 1234 5678</p>
                                <p>+62 812 3456 7890</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start">
                            <div class="icon"><i class="fas fa-envelope"></i></div>
                            <div>
                                <h5>Email</h5>
                                <p>dprd.surabaya.go.id</p>
                                <p>dukungan@gmail.com</p>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Form Kontak -->
                    <div class="col-md-8 contact-form">
                        <h2>Kirim Pesan</h2>
                        <p class="text-muted mb-4">Jika Anda memiliki pertanyaan atau butuh bantuan, jangan ragu untuk menghubungi kami.</p>
                        
                        <form id="mainContactForm">
                            <div class="mb-3">
                                <input type="text" class="form-control" id="name" placeholder="Nama Lengkap Anda" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control" id="email" placeholder="Alamat Email Anda" required>
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" id="message" rows="6" placeholder="Tuliskan pesan Anda di sini..." required></textarea>
                            </div>
                            
                            <!-- Tombol Kirim Form -->
                            <button type="submit" class="btn btn-custom">Kirim Sekarang</button>
                            
                            <!-- Tombol Chat WhatsApp -->
                            <a href="#" id="whatsappBtn" class="btn btn-whatsapp ms-2" target="_blank">
                                <i class="fab fa-whatsapp"></i> Chat via WhatsApp
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // --- Fungsionalitas Tombol WhatsApp ---
        
        // 1. Ganti dengan nomor WhatsApp Anda (gunakan format internasional tanpa '+' atau '00')
        const aphoneNumber = '6281234567890'; 

        // 2. Ambil elemen-elemen yang dibutuhkan
        const whatsappBtn = document.getElementById('whatsappBtn');
        const nameInput = document.getElementById('name');
        const messageInput = document.getElementById('message');

        // 3. Fungsi untuk memperbarui link WhatsApp
        function updateWhatsAppLink() {
            const name = encodeURIComponent(nameInput.value);
            const message = encodeURIComponent(messageInput.value);
            
            let defaultMessage = `Halo, saya ${name || '[Nama]'}. Saya ingin bertanya mengenai...`;
            if (message) {
                defaultMessage = message; // Jika ada pesan di form, gunakan itu
            }

            const whatsappUrl = `https://wa.me/${aphoneNumber}?text=${encodeURIComponent(defaultMessage)}`;
            whatsappBtn.href = whatsappUrl;
        }

        // 4. Panggil fungsi saat ada perubahan pada input nama atau pesan
        nameInput.addEventListener('input', updateWhatsAppLink);
        messageInput.addEventListener('input', updateWhatsAppLink);
        
        // 5. Panggil sekali di awal untuk set link default
        updateWhatsAppLink();

        // --- Fungsionalitas Pengiriman Form (Contoh) ---
        document.getElementById('mainContactForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Mencegah form dikirim secara default
            alert('Fitur pengiriman form perlu dihubungkan dengan backend (misal: PHP, Node.js) untuk dapat berfungsi. Ini adalah tampilan depan saja.');
            // Di sini Anda akan menambahkan kode untuk mengirim data ke server
        });
    </script>

    <?php include '_partials/footer.php'; ?>
