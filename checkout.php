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
      <form>
        <!-- Nama Perusahaan -->
        <div class="mb-3">
          <label class="form-label">Nama Perusahaan</label>
          <input type="text" class="form-control" placeholder="Masukkan nama perusahaan" required>
        </div>

        <!-- Nama Lengkap -->
        <div class="mb-3">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" class="form-control" placeholder="Masukkan nama lengkap" required>
        </div>

        <!-- Email -->
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" placeholder="Masukkan email aktif" required>
        </div>

        <!-- kata sandi -->
        <div class="mb-3">
          <label class="form-label">Kata Sandi</label>
          <input type="email" class="form-control" placeholder="Masukkan kata sandi aktif" required>
        </div>

        <!-- Nomor Telepon -->
        <div class="mb-3">
          <label class="form-label">Nomor Telepon</label>
          <input type="text" class="form-control" placeholder="Masukkan nomor WhatsApp" required>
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
          <select class="form-select" required>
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