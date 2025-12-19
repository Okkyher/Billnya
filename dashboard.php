<?php
require_once 'included/config.php';
require_once 'included/function.php';
session_start();

// Require login
if (empty($_SESSION['user_id']) && empty($_SESSION['user_email'])) {
    safe_redirect('login.php');
    exit;
}

$user_name = $_SESSION['user_name'] ?? '';
$user_email = $_SESSION['user_email'] ?? '';

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard - Billnya</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3>Halo, <?php echo htmlspecialchars($user_name ?: $user_email); ?></h3>
      <div>
        <a href="checkout.php" class="btn btn-primary me-2">Buat Pesanan</a>
        <a href="logout.php" class="btn btn-outline-secondary">Keluar</a>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user_email); ?></p>
        <p><strong>Nama:</strong> <?php echo htmlspecialchars($user_name); ?></p>
        <hr>
        <p>Ini halaman dashboard sederhana untuk memverifikasi bahwa proses login dan sesi bekerja.</p>
      </div>
    </div>
  </div>
</body>
</html>
