<?php
require_once 'included/config.php';
require_once 'included/function.php';
session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['action']) && $_POST['action'] === 'register') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
      $errors[] = 'Semua field harus diisi.';
    }
    if ($password !== $confirm) {
      $errors[] = 'Password dan konfirmasi tidak cocok.';
    }

    if (empty($errors)) {
      $db = get_db();
      if ($db) {
        try {
          $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
          $stmt->execute([$email]);
          if ($stmt->fetch()) {
            $errors[] = 'Email sudah terdaftar.';
          } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare('INSERT INTO users (name, email, password_hash, created_at) VALUES (?, ?, ?, NOW())');
            $stmt->execute([$name, $email, $hash]);
            $userId = $db->lastInsertId();
            $_SESSION['signin']['user_id'] = $userId;
            $_SESSION['signin']['user_email'] = $email;
            $_SESSION['signin']['user_name'] = $name;
            safe_redirect('./');
          }
        } catch (PDOException $e) {
          error_log('Register error: ' . $e->getMessage());
          $errors[] = 'Terjadi kesalahan database: ' . $e->getMessage();
        }
      } else {
        $errors[] = 'Koneksi database gagal. Pastikan database "billnya" sudah dibuat.';
      }
    }
  } elseif (isset($_POST['action']) && $_POST['action'] === 'login') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email === '' || $password === '') {
      $errors[] = 'Email dan password harus diisi.';
    } else {
      $db = get_db();
      if ($db) {
        try {
          $stmt = $db->prepare('SELECT id, name, password_hash FROM users WHERE email = ?');
          $stmt->execute([$email]);
          $row = $stmt->fetch();
          if ($row && password_verify($password, $row['password_hash'])) {
            $_SESSION['signin']['user_id'] = $row['id'];
            $_SESSION['signin']['user_email'] = $email;
            $_SESSION['signin']['user_name'] = $row['name'];
            safe_redirect('./');
          } else {
            $errors[] = 'Email atau password salah.';
          }
        } catch (PDOException $e) {
          error_log('Login error: ' . $e->getMessage());
          $errors[] = 'Terjadi kesalahan database: ' . $e->getMessage();
        }
      } else {
        $errors[] = 'Koneksi database gagal. Pastikan database "billnya" sudah dibuat.';
      }
    }
  }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login & Register - Billnya</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/login.css">
</head>

<body class="login-page">

  <?php if (!empty($errors)): ?>
    <div class="container mt-4">
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $err): ?>
            <li><?php echo htmlspecialchars($err); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  <?php endif; ?>

  <!-- Background Animation -->
  <div class="background-animation">
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>
    <div class="shape shape-3"></div>
    <div class="shape shape-4"></div>
  </div>

  <!-- Tombol Kembali -->
  <a href="index.php" class="back-btn">
    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
  </a>

  <!-- Card -->
  <section class="login-section d-flex align-items-center justify-content-center">
    <div class="login-card shadow-lg">
      <!-- Logo -->
      <div class="logo-container text-center mb-4">
        <div class="logo-circle">
          <img src="assets/images/logo.png" alt="Billnya Logo" class="logo-img">
        </div>

      </div>

      <!-- ================= LOGIN FORM ================= -->
      <div id="loginFormSection">
        <h3 class="text-center mb-4">Masuk ke <span class="brand-highlight">Billnya</span></h3>
        <form id="loginForm" method="post">
          <input type="hidden" name="action" value="login">
          <div class="mb-3 form-floating">
            <input type="text" class="form-control" id="loginEmail" name="email" placeholder="Masukkan email" required>
            <label for="loginEmail"><i class="fas fa-user me-2"></i>Email</label>
          </div>
          <div class="mb-3 form-floating">
            <input type="password" class="form-control" id="loginPassword" name="password" placeholder="Masukkan password" required>
            <label for="loginPassword"><i class="fas fa-lock me-2"></i>Password</label>
          </div>

          <div class="mb-3 d-flex justify-content-between align-items-center">
            <div>
              <input type="checkbox" id="rememberMe" class="form-check-input">
              <label for="rememberMe" class="form-check-label">Ingat saya</label>
            </div>
            <a href="#" class="text-decoration-none text-primary small">Lupa password?</a>
          </div>

          <button type="submit" class="btn btn-primary w-100 login-btn">
            <i class="fas fa-sign-in-alt me-2"></i>Masuk
          </button>
        </form>

        <div class="text-center mt-4">
          <p class="mb-0">Belum punya akun?
            <a href="#" id="showRegister" class="text-decoration-none text-primary fw-semibold">Daftar di sini</a>
          </p>
        </div>
      </div>

      <!-- ================= REGISTER FORM ================= -->
      <div id="registerFormSection" class="d-none">
        <h3 class="text-center mb-4">Daftar <span class="brand-highlight">Gratis</span></h3>
        <form id="registerForm" method="post">
          <input type="hidden" name="action" value="register">
          <div class="mb-3 form-floating">
            <input type="text" class="form-control" id="regName" name="name" placeholder="Nama Lengkap" required>
            <label for="regName"><i class="fas fa-user me-2"></i>Nama Lengkap</label>
          </div>
          <div class="mb-3 form-floating">
            <input type="email" class="form-control" id="regEmail" name="email" placeholder="Email" required>
            <label for="regEmail"><i class="fas fa-envelope me-2"></i>Email</label>
          </div>
          <div class="mb-3 form-floating">
            <input type="password" class="form-control" id="regPassword" name="password" placeholder="Password" required>
            <label for="regPassword"><i class="fas fa-lock me-2"></i>Password</label>
          </div>
          <div class="mb-3 form-floating">
            <input type="password" class="form-control" id="regConfirmPassword" name="confirm_password" placeholder="Konfirmasi password" required>
            <label for="regConfirmPassword"><i class="fas fa-lock me-2"></i>Konfirmasi Password</label>
          </div>
          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="agreeTerms" required>
            <label class="form-check-label" for="agreeTerms">
              Saya setuju dengan <a href="#" class="terms-link text-primary">Syarat & Ketentuan</a>
            </label>
          </div>
          <button type="submit" class="btn btn-success w-100 register-btn">
            <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
          </button>
        </form>

        <div class="text-center mt-4">
          <p class="mb-0">Sudah punya akun?
            <a href="#" id="showLogin" class="text-decoration-none text-primary fw-semibold">Masuk di sini</a>
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="login-footer text-center">
    <p>&copy; 2025 Billnya. Semua hak dilindungi.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const loginSection = document.getElementById('loginFormSection');
    const registerSection = document.getElementById('registerFormSection');
    const showRegister = document.getElementById('showRegister');
    const showLogin = document.getElementById('showLogin');

    // Tampilkan form register
    showRegister.addEventListener('click', (e) => {
      e.preventDefault();
      loginSection.classList.add('d-none');
      registerSection.classList.remove('d-none');
    });

    // Kembali ke form login
    showLogin.addEventListener('click', (e) => {
      e.preventDefault();
      registerSection.classList.add('d-none');
      loginSection.classList.remove('d-none');
    });

    // Form submission is handled server-side; JS prevents were removed to allow POST requests.
  </script>

</body>

</html>