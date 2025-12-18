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
        <form id="loginForm">
          <div class="mb-3 form-floating">
            <input type="text" class="form-control" id="loginUsername" placeholder="Masukkan username" required>
            <label for="loginUsername"><i class="fas fa-user me-2"></i>Username</label>
          </div>
          <div class="mb-3 form-floating">
            <input type="text" class="form-control" id="loginEmail" placeholder="Masukkan email" required>
            <label for="loginEmail"><i class="fas fa-user me-2"></i>Email</label>
          </div>
          <div class="mb-3 form-floating">
            <input type="password" class="form-control" id="loginPassword" placeholder="Masukkan password" required>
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
        <form id="registerForm">
          <div class="mb-3 form-floating">
            <input type="text" class="form-control" id="regName" placeholder="Nama Lengkap" required>
            <label for="regName"><i class="fas fa-user me-2"></i>Nama Lengkap</label>
          </div>
          <div class="mb-3 form-floating">
            <input type="email" class="form-control" id="regEmail" placeholder="Email" required>
            <label for="regEmail"><i class="fas fa-envelope me-2"></i>Email</label>
          </div>
          <div class="mb-3 form-floating">
            <input type="password" class="form-control" id="regPassword" placeholder="Password" required>
            <label for="regPassword"><i class="fas fa-lock me-2"></i>Password</label>
          </div>
          <div class="mb-3 form-floating">
            <input type="password" class="form-control" id="regConfirmPassword" placeholder="Konfirmasi password" required>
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

    // Setelah login sukses → arahkan ke checkout.php
    document.getElementById("loginForm").addEventListener("submit", function(e) {
      e.preventDefault();
      window.location.href = "checkout.php";
    });

    // Setelah daftar sukses → arahkan ke checkout.php
    document.getElementById("registerForm").addEventListener("submit", function(e) {
      e.preventDefault();
      window.location.href = "checkout.php";
    });
  </script>
  <script src="assets/js/login.js"></script>
</body>

</html>