<?php
session_start();
$isLoggedIn = isset($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Peta Interaktif - IklimTanam</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="index.php">
        <img src="img/logo-navbar.png" alt="Logo IklimTanam">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav align-items-center">
          <li class="nav-item"><a class="nav-link text-dark" href="index.php">Beranda</a></li>
          <li class="nav-item"><a class="nav-link fw-semibold text-success" href="peta.php">Peta</a></li>
          <li class="nav-item"><a class="nav-link text-dark" href="<?= $isLoggedIn ? 'dashboard.php' : 'login.php' ?>">Dashboard</a></li>
          <?php if ($isLoggedIn): ?>
            <li class="nav-item">
              <a class="btn btn-green ms-lg-3 mt-2 mt-lg-0" href="logout.php"><?= $_SESSION['username']; ?></a>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a class="btn btn-green ms-lg-3 mt-2 mt-lg-0" href="login.php">Masuk</a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="container py-4">
    <div class="row">
      <div class="col-md-4">
        <h2 class="fw-bold mb-4">Peta Interaktif</h2>
        <p>Klik lahan untuk menampilkan rekomendasi tanaman.</p>
        <p>Rekomendasi dibuat berdasarkan kondisi cuaca, seperti curah hujan, suhu, dan kelembaban.</p>
        <p>Silahkan melakukan Sign In untuk mengakses seluruh fitur.</p>
      </div>
      <div class="col-md-8">
        <div id="map" style="height: 400px;"></div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-white text-muted text-center py-3 mt-5 border-top">
    IklimTanam: WebGIS Rekomendasi Tanaman Sayur Berbasis Data Cuaca Presisi
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Leaflet JS -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

  <!-- Leaflet Init -->
  <script>
    var map = L.map('map').setView([-7.2306, 107.589], 13); // Pangalengan

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors'
    }).addTo(map);

    // Contoh marker
    L.marker([-7.2306, 107.589]).addTo(map)
      .bindPopup('Contoh Lahan<br>Klik untuk rekomendasi.')
      .openPopup();
  </script>
</body>
</html>
