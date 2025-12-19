<?php
// fragment: dashboard content to be included between header and footer
// expects session already started and `$_SESSION['signin']['user_name']` / `$_SESSION['signin']['user_email']` available
$user_name = $_SESSION['signin']['user_name'] ?? '';
$user_email = $_SESSION['signin']['user_email'] ?? '';
?>

<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3>Halo, <?php echo htmlspecialchars($user_name ?: $user_email ?: 'Pengguna'); ?></h3>
        <p class="text-muted">Selamat datang di panel pengguna Anda.</p>
      </div>
      <div>
        <a href="checkout.php" class="btn btn-primary me-2">Buat Pesanan</a>
        <a href="logout.php" class="btn btn-outline-secondary">Keluar</a>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-4">
        <div class="card mb-4">
          <div class="card-body">
            <h5 class="card-title">Informasi Akun</h5>
            <p><strong>Nama:</strong> <?php echo htmlspecialchars($user_name); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user_email); ?></p>
          </div>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="card mb-4">
          <div class="card-body">
            <h5 class="card-title">Pesanan Terbaru</h5>
            <p>Daftar pesanan akan muncul di sini. (placeholder)</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
