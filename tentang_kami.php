<?php
session_start();
$isLoggedIn = isset($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tentang Kami - CV Diraksa Insani</title>
  <link rel="icon" href="img/logo-navbar.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
      <a class="navbar-brand" href="index.php">
        <img src="img/logo-navbar.png" alt="Logo" height="40">
      </a>
      
      <!-- Toggle Button -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" 
        aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Navbar links -->
      <div class="collapse navbar-collapse" id="navbarNavDropdown">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
          <li class="nav-item"><a class="nav-link fw-bold active" href="tentang_kami.php">Tentang Kami</a></li>
        </ul>
      </div>
    </div>
  </nav>


  <main class="hero">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <h1 class="fw-bold mb-3">Profil Perusahaan</h1>
                <p class="mb-4" style="text-align: justify !important;">CV Diraksa Insani adalah perusahaan yang bergerak di bidang agribisnis dengan fokus utama pada budidaya tanaman sayur berkualitas. Berdiri sejak tahun 2015 di Kabupaten Bandung, Jawa Barat. Kami berkomitmen menghadirkan produk sayur yang segar, sehat, dan bersertifikat, sekaligus mendukung kesejahteraan petani lokal.</p>
                <a href="https://wa.me/6288990672677" class="btn btn-green"><i class="bi bi-whatsapp"></i> Hubungi Kami</a>
            </div>
            <div class="col-lg-6 text-center">
                <div class="image-container">
                    <img src="img/logo-navbar.png" alt="Kentang" style="width: 250px !important; height: auto !important;">
                </div>
            </div>
            <div class="col-lg-6">
                <h3 class="mt-4 fw-bold">Visi</h3>
                <p>Menjadi perusahaan agribisnis yang menjunjung tinggi mutu produk.</p>
            </div>
            <div class="col-lg-6">
                <h3 class="mt-4 fw-bold">Misi</h3>
                <ul>
                    <li>Menjamin mutu produk yang berkualitas dan bersertifikat.</li>
                    <li>Mendukung kesejahteraan petani lokal.</li>
                </ul>
            </div>
            <h3 class="mt-4 fw-bold">Lokasi</h3>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15833.1885562638!2d107.6096949!3d-7.2069025999999985!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6896e91c823f41%3A0x1aac84b25ccf27d8!2s%22Diraksa%20Insani%22!5e0!3m2!1sen!2sid!4v1755180906746!5m2!1sen!2sid" width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

        </div>
    </div>
  </main>

  <footer>
    <div class="container text-center">
        <div>
            <a href="https://wa.me/6288990672677" class="me-3" style=" color: #4e944f; font-weight: 500; text-decoration: none !important;">Kontak</a>
            <a href="dashboard.php" class="me-3" style=" color: #4e944f; font-weight: 500; text-decoration: none !important;">Dashboard</a>
        </div>
        <p class="mb-1 mt-3">&copy; 2025 CV Diraksa Insani. Semua Hak Dilindungi.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
