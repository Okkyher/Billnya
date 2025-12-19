<?php
require_once 'included/config.php';
require_once 'included/function.php';
session_start();

$errors = [];
$success = '';

// Ensure user is logged in or try to resolve user_id from session email
function get_current_user_id()
{
    if (!empty($_SESSION['signin']['user_id'])) return $_SESSION['signin']['user_id'];
    if (!empty($_SESSION['signin']['user_email'])) {
        $db = get_db();
        if ($db) {
            $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
            $stmt->execute([$_SESSION['signin']['user_email']]);
            $r = $stmt->fetch();
            if ($r) return $r['id'];
        }
    }
    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user_id = get_current_user_id();
  if (!$user_id) {
    // require login
    safe_redirect('login.php');
    exit;
  }

  $company_name = trim($_POST['company_name'] ?? '');
  $full_name = trim($_POST['full_name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $product_key = trim($_POST['product'] ?? '');
  $price = (int) ($_POST['price'] ?? 0);
  $payment_method = trim($_POST['payment_method'] ?? '');

  if ($product_key === '' || $price <= 0 || $full_name === '' || $email === '' || $phone === '') {
    $errors[] = 'Mohon lengkapi semua field yang diperlukan.';
  }

  if (empty($errors)) {
    $db = get_db();
    if (!$db) {
      $errors[] = 'Gagal terhubung ke database.';
    } else {
      // map product key to name
      $product_name = ($product_key === 'billpro') ? 'BillPro' : (($product_key === 'quopro') ? 'QouPro' : $product_key);
      try {
        $stmt = $db->prepare('INSERT INTO orders (user_id, product_name, product_key, price, company_name, full_name, email, phone, payment_method, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$user_id, $product_name, $product_key, $price, $company_name, $full_name, $email, $phone, $payment_method, 'pending']);
        $orderId = $db->lastInsertId();
        $success = 'Pesanan berhasil dibuat. ID pesanan: ' . $orderId;
      } catch (PDOException $e) {
        error_log('Checkout save error: ' . $e->getMessage());
        $errors[] = 'Terjadi kesalahan saat menyimpan pesanan: ' . $e->getMessage();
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
  <title>Checkout - Billnya</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

  <!-- Navbar / Header -->
  <nav class="navbar navbar-light bg-light shadow-sm px-4 py-3">
    <a href="index.php#produk" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
      ← Kembali
    </a>
    <h5 class="m-0 fw-bold text-primary">Checkout</h5>
  </nav>

  <!-- Checkout Section -->
  <section class="checkout-section py-5 d-flex align-items-center justify-content-center">
    <div class="checkout-card bg-white shadow-lg p-5 rounded-4" style="max-width: 600px; width: 100%;">
      <h3 class="text-center mb-4 fw-bold">Detail Pembelian</h3>
      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($errors as $err): ?>
              <li><?php echo htmlspecialchars($err); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
      <?php endif; ?>
      <form method="post">
        <!-- Nama Perusahaan -->
        <div class="mb-3">
          <label class="form-label">Nama Perusahaan</label>
          <input type="text" name="company_name" class="form-control" placeholder="Masukkan nama perusahaan">
        </div>

        <!-- Nama Lengkap -->
        <div class="mb-3">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" name="full_name" class="form-control" placeholder="Masukkan nama lengkap" required>
        </div>

        <!-- Email -->
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" placeholder="Masukkan email aktif" required>
        </div>

        <!-- kata sandi -->
        <!-- Nomor Telepon -->
        <div class="mb-3">
          <label class="form-label">Nomor Telepon</label>
          <input type="text" name="phone" class="form-control" placeholder="Masukkan nomor WhatsApp" required>
        </div>

        <!-- Produk -->
        <div class="mb-3">
          <label class="form-label">Produk yang Dipilih</label>
          <select id="productSelect" name="product" class="form-select" required>
            <option value="">-- Pilih Produk --</option>
            <option value="billpro" data-price="75000">BillPro — Rp 75.000 / bulan</option>
            <option value="quopro" data-price="75000">QouPro — Rp 75.000 / bulan</option>
          </select>
        </div>

        <!-- Harga -->
        <div class="mb-3">
          <label class="form-label">Harga</label>
          <input type="text" id="priceField" name="price_display" class="form-control" value="" readonly>
          <input type="hidden" id="priceValue" name="price" value="">
        </div>

        <!-- Metode Pembayaran -->
        <div class="mb-4">
          <label class="form-label">Metode Pembayaran</label>
          <select class="form-select" name="payment_method" required>
            <option value="">-- Pilih Metode --</option>
            <option value="transfer">Transfer Bank</option>
            <option value="ewallet">E-Wallet (OVO, Dana, Gopay)</option>
            <option value="va">Virtual Account</option>
          </select>
        </div>

        <!-- Tombol Submit -->
        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-pill">
          Konfirmasi Pesanan
        </button>
      </form>
    </div>
  </section>

</body>

</html>

<script>
  // Update price display when product changes
  (function() {
    const productSelect = document.getElementById('productSelect');
    const priceField = document.getElementById('priceField');
    const priceValue = document.getElementById('priceValue');

    if (!productSelect) return;

    function formatRupiah(num) {
      if (!num) return '';
      return 'Rp ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ' / bulan';
    }

    productSelect.addEventListener('change', function() {
      const opt = productSelect.options[productSelect.selectedIndex];
      const price = opt ? opt.getAttribute('data-price') : '';
      if (price) {
        priceField.value = formatRupiah(price);
        priceValue.value = price;
      } else {
        priceField.value = '';
        priceValue.value = '';
      }
    });
  })();
</script>