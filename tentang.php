<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tentang Sistem Buku Tamu - DPRD Kota Surabaya</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .feature-icon {
            font-size: 3rem; /* Ukuran ikon fitur */
            color: var(--bs-primary); /* Warna ikon mengambil dari warna utama bootstrap */
        }
    </style>
</head>
<body>
    <?php 
    // Memanggil komponen navbar yang sudah ada
    // Pastikan path/jalur file ini benar sesuai struktur folder Anda
    include '_partials/navbar.php'; 
    ?>

    <main class="container my-5">

        <section class="text-center mb-5">
            <h1 class="display-5 fw-bold">Selamat Datang di Sistem Buku Tamu Digital</h1>
            <p class="lead text-muted">Sebuah langkah maju dalam modernisasi layanan publik di lingkungan DPRD Kota Surabaya untuk memberikan kemudahan, transparansi, dan efisiensi bagi masyarakat.</p>
        </section>

        <hr class="my-5">

        <section class="mb-5">
            <h2 class="text-center mb-4">Kenapa Menggunakan Sistem Ini?</h2>
            <div class="row g-4">
                
                <div class="col-md-4">
                    <div class="card text-center h-100 shadow-sm">
                        <div class="card-body">
                            <div class="feature-icon mb-3">
                                <i class="bi bi-speedometer2"></i>
                            </div>
                            <h5 class="card-title">Efisien & Cepat</h5>
                            <p class="card-text">Proses pendaftaran tamu menjadi lebih cepat dan praktis. Ucapkan selamat tinggal pada antrean panjang dan pengisian buku manual.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card text-center h-100 shadow-sm">
                        <div class="card-body">
                            <div class="feature-icon mb-3">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <h5 class="card-title">Keamanan Data Terjamin</h5>
                            <p class="card-text">Kami berkomitmen menjaga kerahasiaan data pribadi Anda sesuai dengan standar keamanan dan privasi yang berlaku.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card text-center h-100 shadow-sm">
                        <div class="card-body">
                            <div class="feature-icon mb-3">
                                <i class="bi bi-tree"></i>
                            </div>
                            <h5 class="card-title">Ramah Lingkungan</h5>
                            <p class="card-text">Dengan beralih ke sistem digital, kita bersama-sama mengurangi penggunaan kertas dan berkontribusi untuk lingkungan yang lebih baik.</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <hr class="my-5">

        <section class="mb-5">
            <h2 class="text-center mb-4">Alur Penggunaan Sistem</h2>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <ul class="list-group list-group-numbered">
                        <li class="list-group-item fs-5 p-3">Buka halaman registrasi buku tamu melalui menu yang tersedia.</li>
                        <li class="list-group-item fs-5 p-3">Isi data diri dan tujuan kunjungan Tamu dengan lengkap dan benar.</li>
                        <li class="list-group-item fs-5 p-3">Klik tombol "Submit" atau "Kirim" untuk merekam data kunjungan Anda.</li>
                        <li class="list-group-item fs-5 p-3">Anda akan mendapatkan notifikasi bahwa data telah berhasil disimpan.</li>
                        <!-- <li class="list-group-item fs-5 p-3">Laporkan kepada petugas di meja resepsionis saat Anda tiba di lokasi.</li> -->
                    </ul>
                </div>
            </div>
        </section>

        <section class="text-center bg-light p-5 rounded">
            <h3>Siap untuk Berkunjung?</h3>
            <p>Jadwalkan pertemuan atau daftarkan kunjungan Anda sekarang juga melalui platform kami.</p>
            <a href="index.php" class="btn btn-primary btn-lg">
                <i class="bi bi-pencil-square me-2"></i>Isi Buku Tamu Sekarang
            </a>
        </section>

    </main>

    <?php 
    // Memanggil komponen footer
    include '_partials/footer.php'; 
    ?>
</body>
</html>