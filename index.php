<?php 

$pageTitle = 'Beranda'; 

// Panggil bagian header
include '_partials/header.php'; 

// Panggil bagian navbar
include '_partials/navbar.php'; 
?>

<header id="fotoSlider" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#fotoSlider" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#fotoSlider" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#fotoSlider" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="assets/img/gambar/foto1.jpg" class="d-block w-100" alt="Foto Gedung DPRD Surabaya">
        </div>
        <div class="carousel-item">
            <img src="assets/img/gambar/foto2.jpg" class="d-block w-100" alt="Ruang Rapat Paripurna">
        </div>
        <div class="carousel-item">
            <img src="assets/img/gambar/foto3.jpg" class="d-block w-100" alt="Suasana Kunjungan Kerja">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#fotoSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#fotoSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</header>

<main class="container my-5">
    <section id="bukuTamu" class="text-center mb-5">
        <h1 class="mb-4 text-center fw-bold">Layanan Buku Tamu</h1>
        <p class="lead mb-5">Silakan pilih jenis kunjungan Anda untuk mengisi buku tamu.</p>
        <div class="row g-4 justify-content-center">
            
            <div class="col-lg-5 col-md-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-body p-4">
                        <div class="card-icon mb-3"><i class="bi bi-people-fill"></i></div>
                        <h5 class="card-title">Buku Tamu Umum</h5>
                        <p class="card-text">Untuk tamu perseorangan atau umum yang berkunjung ke Sekretariat DPRD Kota Surabaya.</p>
                        <a href="buku-tamu-umum/buku-tamu-umum.php" class="btn btn-primary stretched-link">Isi Buku Tamu</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 col-md-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-body p-4">
                        <div class="card-icon mb-3"><i class="bi bi-briefcase-fill"></i></div>
                        <h5 class="card-title">Kunjungan Kerja</h5>
                        <p class="card-text">Untuk instansi atau lembaga yang melakukan kunjungan kerja resmi ke DPRD Kota Surabaya.</p>
                        <a href="buku-tamu-kunjungan/buku-tamu-kunjungan.php" class="btn btn-primary stretched-link">Isi Buku Tamu</a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section id="portal" class="pt-5">
        <h2 class="text-center mb-4">Portal Website</h2>

        <div class="d-flex align-items-center justify-content-center">

            <button class="btn btn-light rounded-circle p-2 lh-1 mx-2" type="button" data-bs-target="#portalCarousel" data-bs-slide="prev">
                <i class="bi bi-chevron-left"></i>
                <span class="visually-hidden">Previous</span>
            </button>

            <div id="portalCarousel" class="carousel slide" data-bs-ride="carousel" style="width: 85%;">
                <?php include '_partials/portal_carousel_content.php'; //carousel juga saya pisah ?>
            </div>

            <button class="btn btn-light rounded-circle p-2 lh-1 mx-2" type="button" data-bs-target="#portalCarousel" data-bs-slide="next">
                <i class="bi bi-chevron-right"></i>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section>
</main>
<?php 
// Panggil bagian footer
include '_partials/footer.php'; 
?>