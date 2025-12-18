<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billnya.com - Solusi Billing Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <a class="navbar-brand" href="#">
    <img src="assets/images/logo.png" alt="Billnya.com Logo" height="40" class="me-2">
   
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                   <li class="nav-item"><a class="nav-link active" href="#home">Beranda</a></li>
                   <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
                   <li class="nav-item"><a class="nav-link" href="#features">Fitur</a></li>
                   <li class="nav-item"><a class="nav-link" href="#produk">Produk</a></li>
                   <li class="nav-item"><a class="nav-link" href="#testimoni">Testimoni</a></li>
                </ul>
               <div class="ms-lg-3 mt-3 mt-lg-0">
  <a href="login.php" class="btn btn-outline-custom me-2">Masuk</a>
</div>

            </div>
        </div>
    </nav>

  <!-- Hero Section -->
<section id="home" class="hero" style="background: url('assets/images/hero.jpg') center center/cover no-repeat;">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Konten Teks -->
      <div class="col-lg-8 col-md-10">
        <div class="hero-content text-white">
          <h1>
            Kelola Tagihan Bisnis Anda dengan 
            <span class="text-highlight">Mudah & Cepat</span>
          </h1>
          <p class="lead">
            Platform billing all-in-one untuk mengotomatisasi invoice, pembayaran, dan laporan keuangan bisnis Anda.
          </p>
          
          <!-- Tombol CTA -->
          <div class="hero-btns mt-4">
            <a href="https://api.whatsapp.com/send?phone=6282137374862&text=Assalamua%27laikum%20IMSolusi,%20Saya%20Mau%20Tanya%20Product%20IMSolousi" 
               target="_blank" class="btn btn-primary-custom btn-lg me-3">
                Coba Gratis 30 Hari
            </a>
            <a href="https://billnya.com/billingnya/" target="_blank" class="btn btn-outline-custom btn-lg">
                Lihat Demo
            </a>
          </div>

          <!-- Statistik -->
          <div class="hero-stats mt-5 row text-center text-md-start">
            <div class="col-4">
              <h3>500+</h3>
              <p>Bisnis Terpercaya</p>
            </div>
            <div class="col-4">
              <h3>50K+</h3>
              <p>Invoice/Bulan</p>
            </div>
            <div class="col-4">
              <h3>99.9%</h3>
              <p>Uptime</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
  
  <!-- Overlay gelap biar teks jelas -->
  <div class="hero-overlay"></div>
</section>



    <!-- About Section -->
    <section id="about" class="about section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-image">
                        <!-- SVG About Illustration -->
                        <svg viewBox="0 0 500 400" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="aboutGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#4361ee" />
                                    <stop offset="100%" stop-color="#4cc9f0" />
                                </linearGradient>
                            </defs>
                            <!-- Main Shapes -->
                            <rect x="50" y="50" width="400" height="300" rx="20" fill="url(#aboutGrad)" opacity="0.1"/>
                            
                            <!-- Person -->
                            <circle cx="250" cy="150" r="40" fill="#4361ee"/>
                            <ellipse cx="250" cy="240" rx="60" ry="40" fill="#4361ee" opacity="0.8"/>
                            
                            <!-- Charts -->
                            <rect x="120" y="100" width="80" height="120" rx="10" fill="#4cc9f0" opacity="0.3"/>
                            <rect x="130" y="110" width="60" height="20" rx="5" fill="white"/>
                            <rect x="130" y="140" width="40" height="60" rx="5" fill="white" opacity="0.7"/>
                            <rect x="130" y="210" width="60" height="5" rx="2" fill="white" opacity="0.5"/>
                            
                            <!-- Document -->
                            <rect x="300" y="100" width="100" height="140" rx="10" fill="#7209b7" opacity="0.3"/>
                            <rect x="315" y="120" width="70" height="10" rx="5" fill="white"/>
                            <rect x="315" y="140" width="50" height="8" rx="4" fill="white" opacity="0.7"/>
                            <rect x="315" y="155" width="60" height="8" rx="4" fill="white" opacity="0.7"/>
                            <rect x="315" y="170" width="40" height="8" rx="4" fill="white" opacity="0.7"/>
                            <rect x="315" y="200" width="70" height="15" rx="7" fill="#f72585"/>
                        </svg>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-content">
                        <span class="section-subtitle">Tentang Kami</span>
                        <h2 class="section-title">Mengubah Cara Bisnis Mengelola Keuangan</h2>
                        <p class="lead">
                            <strong>Billnya.com</strong> adalah platform billing modern yang dirancang khusus untuk memudahkan bisnis UKM dan enterprise dalam mengelola tagihan, invoice, dan pembayaran secara otomatis.
                        </p>
                        <div class="about-features">
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <div>
                                    <h5>Terintegrasi Lengkap</h5>
                                    <p>Sistem yang terhubung dengan bank dan payment gateway terkemuka</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <div>
                                    <h5>Keamanan Terjamin</h5>
                                    <p>Data keuangan Anda dilindungi dengan enkripsi tingkat tinggi</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <div>
                                    <h5>Dukungan 24/7</h5>
                                    <p>Tim support siap membantu kapan pun Anda membutuhkan</p>
                                </div>
                            </div>
                        </div>
                        <a href="https://api.whatsapp.com/send?phone=6282137374862&text=Assalamua%27laikum%20IMSolusi,%20Saya%20Mau%20Tanya%20Product%20IMSolousi" 
   target="_blank" class="btn btn-primary-custom mt-4">
   Pelajari Lebih Lanjut
</a>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features section-padding bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <span class="section-subtitle">Fitur Unggulan</span>
                    <h2 class="section-title">Semua yang Anda Butuhkan dalam Satu Platform</h2>
                    <p class="lead">Kelola seluruh aspek billing dan keuangan bisnis Anda dengan fitur-fitur canggih kami</p>
                </div>
            </div>
            <div class="row g-4 mt-5">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                        <h4>Tagihan Otomatis</h4>
                        <p>Buat dan kirim invoice secara otomatis dengan template profesional yang dapat disesuaikan</p>
                        <ul class="feature-list">
                            <li><i class="bi bi-check"></i>Jadwal berulang</li>
                            <li><i class="bi bi-check"></i>Notifikasi otomatis</li>
                            <li><i class="bi bi-check"></i>Template kustom</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-bar-chart-fill"></i>
                        </div>
                        <h4>Analitik Real-time</h4>
                        <p>Pantau kesehatan keuangan bisnis Anda dengan dashboard dan laporan detail</p>
                        <ul class="feature-list">
                            <li><i class="bi bi-check"></i>Dashboard interaktif</li>
                            <li><i class="bi bi-check"></i>Laporan keuangan</li>
                            <li><i class="bi bi-check"></i>Prediksi pendapatan</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-credit-card-fill"></i>
                        </div>
                        <h4>Pembayaran Multi-channel</h4>
                        <p>Terima pembayaran melalui berbagai metode yang nyaman bagi pelanggan Anda</p>
                        <ul class="feature-list">
                            <li><i class="bi bi-check"></i>Transfer bank</li>
                            <li><i class="bi bi-check"></i>E-wallet</li>
                            <li><i class="bi bi-check"></i>Kartu kredit</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h4>Manajemen Pelanggan</h4>
                        <p>Kelola data pelanggan dengan riwayat transaksi lengkap dalam satu tempat</p>
                        <ul class="feature-list">
                            <li><i class="bi bi-check"></i>Database pelanggan</li>
                            <li><i class="bi bi-check"></i>Riwayat transaksi</li>
                            <li><i class="bi bi-check"></i>Segmentasi otomatis</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4>Keamanan Data</h4>
                        <p>Data keuangan Anda dilindungi dengan teknologi enkripsi dan backup otomatis</p>
                        <ul class="feature-list">
                            <li><i class="bi bi-check"></i>Enkripsi end-to-end</li>
                            <li><i class="bi bi-check"></i>Backup harian</li>
                            <li><i class="bi bi-check"></i>Autentikasi 2 faktor</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-phone-fill"></i>
                        </div>
                        <h4>Akses Mobile</h4>
                        <p>Kelola bisnis Anda dari mana saja dengan aplikasi mobile yang responsif</p>
                        <ul class="feature-list">
                            <li><i class="bi bi-check"></i>iOS & Android</li>
                            <li><i class="bi bi-check"></i>Notifikasi push</li>
                            <li><i class="bi bi-check"></i>Offline mode</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

   <section id="produk" class="produk">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-subtitle">Produk Unggulan</span>
      <h2 class="section-title">Paket All In One</h2>
      <p class="lead">Solusi billing digital lengkap untuk bisnis Anda — kelola tagihan, pelanggan, dan laporan dalam satu sistem terpadu.</p>
    </div>

    <div class="product-card">
      <div class="product-image">
        <img src="https://cdn-icons-png.flaticon.com/512/4228/4228705.png" alt="Paket All In One">
      </div>

      <div class="product-content">
        <h3>Paket All In One</h3>
        <p>
          Didesain untuk bisnis yang ingin efisiensi penuh. Nikmati fitur invoice otomatis, laporan keuangan real-time, dan integrasi multi-pembayaran.
        </p>
        <div class="price">Rp450.000 / bulan</div>
        <a href="login.php?redirect=checkout" class="btn btn-primary">Beli Sekarang</a>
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



    <!-- Contact Section -->
    <section id="contact" class="contact section-padding bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <span class="section-subtitle">Kontak Kami</span>
                    <h2 class="section-title">Siap Membantu Bisnis Anda Tumbuh</h2>
                    <p class="lead">Tim kami siap menjawab pertanyaan dan membantu Anda memulai</p>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-lg-8 mx-auto">
                    <div class="row g-4">
                        <div class="col-md-4 text-center">
                            <div class="contact-info">
                                <div class="contact-icon">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <h5>Lokasi</h5>
                                <p>Office : Jl. Grompol -Jambangan Km. 1,5 Krebet, Masaran, Sragen<br>Business Office : Ruko Spring Garden Jl. Boulevard Spring Garden No. A6 Pondok Melati Cibubur</p>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="contact-info">
                                <div class="contact-icon">
                                    <i class="bi bi-telephone-fill"></i>
                                </div>
                                <h5>Telepon</h5>
                                <p>+62271 688 2958<br>+62821 3737 4862</p>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="contact-info">
                                <div class="contact-icon">
                                    <i class="bi bi-envelope-fill"></i>
                                </div>
                                <h5>Email</h5>
                                <p>info@ichwan-ms.com</p>
                            </div>
                        </div>
                    </div>
                    <div class="contact-form mt-5">
                        <form>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="text" class="form-control" placeholder="Nama Lengkap" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="email" class="form-control" placeholder="Email" required>
                                </div>
                                <div class="col-12">
                                    <input type="text" class="form-control" placeholder="Subjek" required>
                                </div>
                                <div class="col-12">
                                    <textarea class="form-control" rows="5" placeholder="Pesan Anda" required></textarea>
                                </div>
                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-primary-custom btn-lg">Kirim Pesan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="footer-brand">
                        <a href="#" class="navbar-brand">
                            <a class="navbar-brand" href="#">
    <img src="assets/images/logo.png" alt="Billnya.com Logo" height="40" class="me-2">
    
</a>

                        <p>Platform billing modern untuk mengoptimalkan pengelolaan keuangan bisnis Anda.</p>
                       <div class="social-links">
                       <a href="https://web.facebook.com/ichwanmedia" target="_blank"><i class="bi bi-facebook"></i></a>
                       <a href="https://instagram.com/YourPage" target="_blank"><i class="bi bi-instagram"></i></a>
                       <a href="https://youtube.com/@YourChannel" target="_blank"><i class="bi bi-youtube"></i></a>
                       </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5>Menu</h5>
                    <ul class="footer-links">
                        <li><a href="#home">Beranda</a></li>
                        <li><a href="#about">Tentang</a></li>
                        <li><a href="#features">Fitur</a></li>
                        <li><a href="#contact">Kontak</a></li>
                        <li><a href="#testimoni">Testimoni</a></li>

                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5>Layanan</h5>
                    <ul class="footer-links">
                        <li><a href="#">Billing Automation</a></li>
                        <li><a href="#">Payment Processing</a></li>
                        <li><a href="#">Financial Reports</a></li>
                        <li><a href="#">Customer Management</a></li>
                        <li><a href="#">API Integration</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5>Berlangganan Newsletter</h5>
                    <p>Dapatkan tips dan update terbaru seputar manajemen keuangan bisnis</p>
                    <div class="newsletter-form">
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Email Anda">
                            <button class="btn btn-primary-custom" type="button">
                                <i class="bi bi-send"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="row">
                    <div class="col-12">
                        <div class="text-center">
                            <p>&copy; 2025 Billnya.com. All rights reserved.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
    <!-- Modal Masuk -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">
      <h5 class="mb-3">Masuk</h5>
      <form>
        <div class="mb-3">
          <input type="email" class="form-control" placeholder="Email">
        </div>
        <div class="mb-3">
          <input type="password" class="form-control" placeholder="Password">
        </div>
        <button type="submit" class="btn btn-primary-custom w-100">Masuk</button>
      </form>
    </div>
  </div>
</div>

<!-- Modal Daftar -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">
      <h5 class="mb-3">Daftar Gratis</h5>
      <form>
        <div class="mb-3">
          <input type="text" class="form-control" placeholder="Nama Lengkap">
        </div>
        <div class="mb-3">
          <input type="email" class="form-control" placeholder="Email">
        </div>
        <div class="mb-3">
          <input type="password" class="form-control" placeholder="Password">
        </div>
        <button type="submit" class="btn btn-primary-custom w-100">Daftar</button>
      </form>
    </div>
  </div>
</div>

</body>
</html>