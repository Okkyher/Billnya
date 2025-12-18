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
          <input type="text" class="form-control" value="Paket All In One" readonly>
        </div>

        <!-- Harga -->
        <div class="mb-3">
          <label class="form-label">Harga</label>
          <input type="text" class="form-control" value="Rp450.000" readonly>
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