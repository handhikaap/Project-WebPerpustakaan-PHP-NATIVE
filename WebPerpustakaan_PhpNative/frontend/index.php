<?php
// index.php (Halaman Home Publik Cantik)
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Selamat Datang di PerpusMini</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/index.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="fa fa-book me-2"></i>PerpusMini</a>
    <div class="ms-auto">
      <a href="login.php" class="btn btn-login me-2">Login</a>
      <a href="register.php" class="btn btn-register">Daftar</a>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
  <div class="container">
    <h1>Selamat Datang di <span style="color:#e8f5e9;">PerpusMini</span></h1>
    <p>Tempat terbaik untuk mengelola buku, anggota, dan transaksi perpustakaan secara digital dan modern 🌿</p>
    <div class="hero-buttons">
      <a href="login.php" class="btn btn-login me-2"><i class="fa fa-sign-in-alt me-1"></i> Login</a>
      <a href="register.php" class="btn btn-register"><i class="fa fa-user-plus me-1"></i> Daftar</a>
    </div>
  </div>
</section>

<!-- Info Section -->
<section class="features">
  <div class="container text-center">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="feature-box">
          <i class="fa fa-book"></i>
          <h4>Manajemen Buku</h4>
          <p>Tambah, edit, dan kelola koleksi buku dengan mudah dan cepat menggunakan tampilan modern.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-box">
          <i class="fa fa-users"></i>
          <h4>Manajemen Anggota</h4>
          <p>Kelola data anggota dengan sistem otomatis dan efisien tanpa ribet secara real-time.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-box">
          <i class="fa fa-history"></i>
          <h4>Riwayat Transaksi</h4>
          <p>Lihat semua riwayat peminjaman buku, status, serta pengembalian secara detail.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer>
  <p>&copy; <?php echo date('Y'); ?> <strong>PerpusMini</strong> — Dibuat oleh Handhika menggunakan PHP & Bootstrap.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Navbar scroll effect
  window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    navbar.classList.toggle('scrolled', window.scrollY > 50);
  });
</script>
</body>
</html>
