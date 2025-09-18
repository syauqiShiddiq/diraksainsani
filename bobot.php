<?php
include 'session.php';
include 'db.php';

// Hanya admin yang boleh akses
if ($_SESSION['role'] != 'admin') {
  header("Location: dashboard.php");
  exit();
}

// Ambil data bobot saat ini
$data = $conn->query("SELECT * FROM bobot_kriteria LIMIT 1")->fetch_assoc();

// Proses simpan bobot jika disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $suhu = $_POST['suhu']/100;
  $kelembaban = $_POST['kelembaban']/100;
  $curah = $_POST['curah_hujan']/100;
  $elevasi = $_POST['elevasi']/100;
  $tanah = $_POST['jenis_tanah']/100;

  $conn->query("UPDATE bobot_kriteria SET 
    suhu = $suhu, 
    kelembaban = $kelembaban,
    curah_hujan = $curah,
    elevasi = $elevasi,
    jenis_tanah = $tanah
    WHERE id = {$data['id']}");
    
  header("Location: bobot.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pengaturan Bobot - CV Diraksa Insani</title>
  <link rel="icon" href="img/logo-navbar.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/styleAdmin.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <style>
    .legend { background: white; padding: 8px; font-size: 14px; line-height: 1.4; }
    .legend i { width: 16px; height: 16px; float: left; margin-right: 8px; opacity: 0.7; }
  </style>
</head>
<body>
  <button class="btn btn-green d-md-none" id="toggleSidebar" style="margin:10px;">
    ☰ Menu
  </button>
  <div class="d-flex">
    <div class="sidebar bg-light p-3 shadow-sm">
      <a class="navbar-brand mb-3" href="index.php">
        <img src="img/logo-navbar.png" alt="Logo" height="40">
      </a>
      <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="tanaman.php">Tanaman</a></li>
        <li class="nav-item"><a class="nav-link" href="lahan.php">Lahan</a></li>
        <?php if ($_SESSION['role'] == 'admin'): ?>
          <li class="nav-item"><a class="nav-link active fw-bold" href="bobot.php">Pengaturan Bobot</a></li>
        <?php endif; ?>
      </ul>
      <div class="mt-auto">
        <a class="nav-link text-danger" href="logout.php">Logout</a>
        <a class="nav-link text-secondary" href="index.php">Kembali ke Beranda</a>
      </div>
    </div>

    <!-- Content -->
    <div class="content flex-grow-1 p-4">
        <h3 class="fw-bold mb-4">Pengaturan Bobot Rekomendasi</h3>
        <p>Bobot rekomendasi digunakan untuk mengatur seberapa besar pengaruh sebuah kriteria dalam menentukan rekomendasi.</p>
        <form method="POST" class="row g-3">
        <div class="col-md-4">
            <label>Suhu (%)
              <i class="bi bi-info-circle text-primary" data-bs-toggle="tooltip" title="Bobot suhu mempengaruhi seberapa besar peran suhu terhadap kecocokan tanaman."></i>
            </label>
            <input type="number" step="0.01" min="1" max="100" name="suhu" value="<?= $data['suhu'] * 100?>" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label>Kelembaban (%)
              <i class="bi bi-info-circle text-primary" data-bs-toggle="tooltip" title="Bobot kelembaban menentukan pengaruh kelembaban udara terhadap hasil rekomendasi."></i>
            </label>
            <input type="number" step="0.01" min="1" max="100" name="kelembaban" value="<?= $data['kelembaban'] * 100 ?>" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label>Curah Hujan (%)
              <i class="bi bi-info-circle text-primary" data-bs-toggle="tooltip" title="Bobot curah hujan mempengaruhi kecocokan tanaman berdasarkan kebutuhan air."></i>
            </label>
            <input type="number" step="0.01" name="curah_hujan" value="<?= $data['curah_hujan'] * 100?>" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label>Elevasi (%)
              <i class="bi bi-info-circle text-primary" data-bs-toggle="tooltip" title="Bobot elevasi menentukan pengaruh ketinggian lokasi terhadap kecocokan tanaman."></i>
            </label>
            <input type="number" step="0.01" name="elevasi" value="<?= $data['elevasi'] * 100?>" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label>Jenis Tanah (%)
              <i class="bi bi-info-circle text-primary" data-bs-toggle="tooltip" title="Bobot jenis tanah menentukan kesesuaian tekstur/tipe tanah dengan tanaman."></i>
            </label>
            <input type="number" step="0.01" name="jenis_tanah" value="<?= $data['jenis_tanah'] * 100?>" class="form-control" required>
        </div>
        <div class="col-12">
            <button class="btn btn-green">Simpan Perubahan</button>
        </div>
        </form>
    </div>
  </div>
  <script>
    // Toggle Sidebar
    document.getElementById('toggleSidebar').addEventListener('click', function() {
      document.querySelector('.sidebar').classList.toggle('active');
    });
    // Aktifkan tooltip
    document.addEventListener("DOMContentLoaded", function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
      new bootstrap.Tooltip(tooltipTriggerEl)
    })
  });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
