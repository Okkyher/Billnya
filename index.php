<?php
session_start();
require_once 'interface/header.php';

if (!empty($_SESSION['signin']['user_id']) || !empty($_SESSION['signin']['user_email'])) {
  require_once 'interface/dashboard.php';
} else {
  require_once 'interface/beranda.php';
}

require_once 'interface/footer.php';
?>  <span class="original-price">Rp 150.000</span>
              <span class="discount-price">Rp 75.000 / bulan</span>
            </div>
            <ul class="feature-list">
              <li><i class="bi bi-check"></i>Database pelanggan</li>
              <li><i class="bi bi-check"></i>Generate invoice bulanan</li>
              <li><i class="bi bi-check"></i>Payment gateway & share via WhatsApp</li>
              <li><i class="bi bi-check"></i>Laporan pembayaran</li>
            </ul>
            <a href="login.php?redirect=checkout" class="btn btn-primary w-100">Beli Sekarang</a>
          </div>
        </div>
      </div>

      <!-- QouPro -->
      <div class="col-lg-6">
        <div class="product-card">
          <div class="product-content">
            <h3>QouPro</h3>
            <p>
              Proses quotation → invoice → kwitansi plus stok barang & jasa, share invoice via WhatsApp, payment gateway, dan laporan pembayaran.
            </p>
            <div class="price">
              <span class="original-price">Rp 150.000</span>
              <span class="discount-price">Rp 75.000 / bulan</span>
            </div>
            <ul class="feature-list">
              <li><i class="bi bi-check"></i>Database pelanggan</li>
              <li><i class="bi bi-check"></i>Quotation, Invoice, Kwitansi</li>
              <li><i class="bi bi-check"></i>Manajemen stok barang & jasa</li>
              <li><i class="bi bi-check"></i>Payment gateway & laporan</li>
            </ul>
            <a href="login.php?redirect=checkout" class="btn btn-primary w-100">Beli Sekarang</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>




</a>
</div>
</div>
</div>
</div>
</section>




<!-- Testimoni Section -->
<section id="testimoni" class="testimoni section-padding bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center">
        <span class="section-subtitle">Apa Kata Mereka</span>
        <h2 class="section-title">Testimoni Pengguna</h2>
        <p class="lead">Dipercaya oleh banyak bisnis dari berbagai industri</p>
      </div>
    </div>

    <div class="row g-4 mt-5">
      <div class="col-md-4">
        <div class="card shadow-sm p-4 h-100">
          <div class="d-flex align-items-center mb-3">
            <img src="assets/images/user1.jpg" alt="User 1" class="rounded-circle me-3" width="60" height="60">
            <div>
              <h6 class="mb-0">Andi Wijaya</h6>
              <small class="text-muted">CEO Startup Tech</small>
            </div>
          </div>
          <p>"Billnya.com sangat membantu dalam mengelola invoice otomatis. Hemat waktu & praktis!"</p>
          <div class="text-warning">
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-half"></i>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-sm p-4 h-100">
          <div class="d-flex align-items-center mb-3">
            <img src="assets/images/user3.jpg" alt="User 2" class="rounded-circle me-3" width="60" height="60">
            <div>
              <h6 class="mb-0">Siti Rahma</h6>
              <small class="text-muted">Pemilik Toko Online</small>
            </div>
          </div>
          <p>"Sistem pembayaran yang terintegrasi membuat pelanggan saya lebih nyaman bertransaksi."</p>
          <div class="text-warning">
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-sm p-4 h-100">
          <div class="d-flex align-items-center mb-3">
            <img src="assets/images/user2.jpg" alt="User 3" class="rounded-circle me-3" width="60" height="60">
            <div>
              <h6 class="mb-0">Budi Santoso</h6>
              <small class="text-muted">Manajer Keuangan</small>
            </div>
          </div>
          <p>"Laporannya detail dan realtime. Sangat membantu dalam pengambilan keputusan bisnis."</p>
          <div class="text-warning">
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require_once 'interface/footer.php'; ?>