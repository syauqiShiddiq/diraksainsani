<?php
session_start();
$isLoggedIn = isset($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Beranda - CV Diraksa Insani</title>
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
          <li class="nav-item"><a class="nav-link fw-bold active" href="index.php">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="tentang_kami.php">Tentang Kami</a></li>
        </ul>
      </div>
    </div>
  </nav>


  <main class="hero">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <h1 class="fw-bold mb-3">CV Diraksa Insani: Produsen Sayur dan Benih Sayur <span class="highlight">Berkualitas</span></h1>
          <p class="mb-4">Sejak 2015, CV Diraksa Insani menjadi mitra terpercaya dalam menghadirkan sayuran segar berkualitas tinggi langsung dari lahan terbaik di Kabupaten Bandung, Jawa Barat.
          Kami menggabungkan keahlian budidaya modern, standar mutu bersertifikat, dan komitmen terhadap kesejahteraan petani lokal.</p>
          <a href="https://wa.me/6288990672677" class="btn btn-green"><i class="bi bi-whatsapp"></i> Hubungi Kami</a>
        </div>
        <div class="col-lg-6 text-center">
          <div class="image-container">
            <img src="img/kentang.png" alt="Kentang">
          </div>
        </div>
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
