<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login & Sign Up</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <!-- Link Bootstrap sudah dihapus -->
</head>

<body>
  <?php session_start(); ?>

  <!-- Notifikasi dengan kelas kustom -->
  <div style="position: absolute; top: 20px; left: 50%; transform: translateX(-50%); z-index: 1000;">
    <?php if (isset($_SESSION['success_message'])) : ?>
      <!-- Menggunakan kelas custom-alert -->
      <div class="custom-alert custom-alert-success" role="alert">
        <?php 
          echo $_SESSION['success_message']; 
          unset($_SESSION['success_message']);
        ?>
      </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_message'])) : ?>
      <!-- Menggunakan kelas custom-alert -->
      <div class="custom-alert custom-alert-danger" role="alert">
        <?php 
          echo $_SESSION['error_message']; 
          unset($_SESSION['error_message']);
        ?>
      </div>
    <?php endif; ?>
  </div>

  <video autoplay muted loop id="bg-video">
    <source src="assets/img/background-video.mp4" type="video/mp4">
    Browser Anda tidak mendukung tag video.
  </video>

  <div class="container" id="container">
    <!-- Sign Up -->
    <div class="form-container sign-up-container">
      <form action="signup.php" method="POST">
        <h1>Buat Akun</h1>
        <input type="text" name="username" placeholder="Username" required />
        <input type="password" name="password" placeholder="Password" required />
        <input type="password" name="confirm_password" placeholder="Ulangi Password" required />
        <div class="button-group">
          <button type="submit">Sign Up</button>
          <button type="button" class="ghost" id="signIn">Login</button>
        </div>
      </form>
    </div>

    <!-- Sign In -->
    <div class="form-container sign-in-container">
      <form action="login.php" method="POST">
        <h1>Login</h1>
        <input type="text" name="username" placeholder="Username" required />
        <input type="password" name="password" placeholder="Password" required />
        <div class="button-group">
          <button type="submit">Login</button>
          <button type="button" class="ghost" id="signUp">Sign Up</button>
        </div>
      </form>
    </div>

    <!-- Overlay -->
    <div class="overlay-container">
      <div class="overlay">
        <div class="overlay-panel overlay-left">
          <a href="../index.php">
            <img src="../assets/img/logo/logo.png" alt="Logo DPRD Surabaya" style="width: 80px; margin-bottom: 15px;">
          </a>
          <h1>Halo, Pengguna Baru!</h1>
          <p>Masukkan data Anda untuk memulai</p>
        </div>
        <div class="overlay-panel overlay-right">
          <a href="../index.php">
            <img src="../assets/img/logo/logo.png" alt="Logo DPRD Surabaya" style="width: 80px; margin-bottom: 15px;">
          </a>
          <h1>Selamat Datang</h1>
          <p>Silakan login dengan akun yang sudah terdaftar</p>
        </div>
      </div>
    </div>
  </div>

  <script src="assets/js/script.js"></script>
</body>
</html>
