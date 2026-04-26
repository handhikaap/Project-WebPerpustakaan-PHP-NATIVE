<?php
require_once "../backend/login_handler.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - PerpusMini</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/login.css">
  
</head>
<body>

  <!-- Background animasi -->
  <div class="background-shape shape1"></div>
  <div class="background-shape shape2"></div>

  <!-- Card Login -->
  <div class="login-card">
    <h2><i class="fa fa-book me-2"></i>Login</h2>
    <p>Masuk ke akun PerpusMini Anda</p>

    <?php if (!empty($message)): ?>
      <div class="alert alert-danger text-center">
        <?= htmlspecialchars($message) ?>
      </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
      <div class="mb-3 input-group">
        <span class="input-icon"><i class="fa fa-user"></i></span>
        <input type="text" class="form-control" id="username" name="username" placeholder="Nama pengguna" required>
      </div>

      <div class="mb-3 input-group">
        <span class="input-icon"><i class="fa fa-lock"></i></span>
        <input type="password" class="form-control" id="password" name="password" placeholder="Kata sandi" required>
      </div>

      <button type="submit" class="btn btn-login w-100">Masuk Sekarang</button>

      <p class="register-text">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
