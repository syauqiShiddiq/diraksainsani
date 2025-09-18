<?php
include 'session.php';
include 'db.php';

// Ambil semua data lahan
$lahan = $conn->query("SELECT * FROM lahan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard - CV Diraksa Insani</title>
  <link rel="icon" href="img/logo-navbar.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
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
    <!-- Sidebar -->
    <div class="sidebar bg-light p-3 shadow-sm">
      <a class="navbar-brand mb-3" href="index.php">
        <img src="img/logo-navbar.png" alt="Logo" height="40">
      </a>
      <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link active fw-bold" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="tanaman.php">Tanaman</a></li>
        <li class="nav-item"><a class="nav-link" href="lahan.php">Lahan</a></li>
        <?php if ($_SESSION['role'] == 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="bobot.php">Pengaturan Bobot</a></li>
        <?php endif; ?>
      </ul>
      <div class="mt-auto">
        <a class="nav-link text-danger" href="logout.php">Logout</a>
        <a class="nav-link text-secondary" href="index.php">Kembali ke Beranda</a>
      </div>
    </div>

    <!-- Content -->
    <div class="content flex-fill">
      <div class="container py-4">
        <h3 class="fw-bold mb-3">Dashboard</h3>
        <div id="map" style="height: 500px;"></div>
      </div>
    </div>
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script>
    const map = L.map('map', {
    zoomControl: false
    }).setView([-7.204421, 107.602154], 19);


    // Basemap
    const baseLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 18,
      attribution: '© OpenStreetMap'
    }).addTo(map);

    const satelliteLayer = L.tileLayer(
      'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
      {
        attribution: 'Tiles © Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye'
      }
    );

    // Layer batas wilayah
    const batasLayer = L.geoJSON(null, {
      style: { color: 'blue', weight: 2 }
    });

    fetch('geojson/pangalengan.geojson')
      .then(res => res.json())
      .then(data => {
        batasLayer.addData(data);
        map.fitBounds(batasLayer.getBounds());
      });

    // Layer kebun
    const lahanLayer = L.layerGroup();

    <?php while ($l = $lahan->fetch_assoc()):
      $geojson = json_encode(json_decode($l['geojson']));
      $popup = "<strong>{$l['nama_lahan']}</strong><br>"
             . "Pemilik: {$l['pemilik']}<br>"
             . "Jenis Tanah: {$l['jenis_tanah']}<br>"
             . "Elevasi: {$l['elevasi']} mdpl<br>"
             . "<a href='detailLahan.php?id={$l['id']}' class='btn btn-sm btn-primary text-white mt-1'>Detail</a>";
    ?>
      L.geoJSON(<?= $geojson ?>, {
        style: { color: 'orange', weight: 1 },
        onEachFeature: function (feature, layer) {
          layer.bindPopup(`<?= $popup ?>`);
        }
      }).addTo(lahanLayer);
    <?php endwhile; ?>

    lahanLayer.addTo(map);

    // Kontrol Layer
    const baseMaps = {
      'OpenStreetMap': baseLayer,
      'Satelit (Esri)': satelliteLayer
    };

    const overlayMaps = {
      'Batas Kecamatan': batasLayer,
      'Kebun/Lahan': lahanLayer
    };

    L.control.zoom({
    position: 'topright'
    }).addTo(map);

    L.control.layers(baseMaps, overlayMaps).addTo(map);

    // Legenda
    const legend = L.control({position: 'bottomright'});
    legend.onAdd = function () {
      const div = L.DomUtil.create('div', 'legend');
      div.innerHTML += '<i style="background: blue"></i> Batas Kecamatan<br>';
      div.innerHTML += '<i style="background: orange"></i> Kebun / Lahan<br>';
      return div;
    };
    legend.addTo(map);
  </script>
  <script>
    // Toggle Sidebar
    document.getElementById('toggleSidebar').addEventListener('click', function() {
      document.querySelector('.sidebar').classList.toggle('active');
      setTimeout(() => {
        map.invalidateSize();
      }, 200);
    });
  </script>
</body>
</html>
