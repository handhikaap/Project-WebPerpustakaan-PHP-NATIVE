<?php
require_once "../backend/register_handler.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi - Perpustakaan Mini</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/register.css">
  
</head>
<body>

  <div class="register-container">
    <div class="register-header">
      <img src="../frontend/assets/library_icon.png" alt="Logo Perpustakaan" onerror="this.style.display='none'">
      <h2>Registrasi Akun</h2>
      <p class="text-muted">Gabung dan nikmati layanan <strong>Perpustakaan Mini</strong></p>
    </div>

    <?php if (!empty($message)): ?>
      <div class="alert alert-info text-center">
        <?= htmlspecialchars($message) ?>
      </div>
    <?php endif; ?>

    <form action="register.php" method="POST">
      <div class="mb-3">
        <label for="username" class="form-label">Nama Pengguna</label>
        <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Kata Sandi</label>
        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
      </div>
      <button type="submit" class="btn btn-primary w-100 py-2 mt-2">Daftar</button>

      <p class="text-center mt-4 mb-0">
        Sudah punya akun?
        <a href="login.php" class="login-link">Login di sini</a>
      </p>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
