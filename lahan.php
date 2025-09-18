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
  <title>Lahan - CV Diraksa Insani</title>
  <link rel="icon" href="img/logo-navbar.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/styleAdmin.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
  <link rel="stylesheet" href="https://unpkg.com/leaflet-draw/dist/leaflet.draw.css"/>
  <style>
    #mapAdd, #mapEdit { height: 400px; border: 1px solid #ccc; }
  </style>
</head>
<body>
<div class="d-flex">
  <!-- Sidebar -->
    <div class="sidebar bg-light p-3 shadow-sm">
      <a class="navbar-brand mb-3" href="index.php">
        <img src="img/logo-navbar.png" alt="Logo" height="40">
      </a>
      <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="tanaman.php">Tanaman</a></li>
        <li class="nav-item"><a class="nav-link  active fw-bold" href="lahan.php">Lahan</a></li>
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
  <div class="content flex-fill p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="fw-bold">Daftar Lahan</h3>
      <?php if ($_SESSION['role'] == 'admin'): ?>
        <button class="btn btn-success d-none d-md-inline-block" data-bs-toggle="modal" data-bs-target="#modalAdd">+ Tambah Lahan</button>
      <?php endif; ?>
    </div>

    <div class="table-responsive">
      <table class="table table-striped">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Nama Lahan</th>
            <th>Pemilik</th>
            <th>Jenis Tanah</th>
            <th>Elevasi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; while ($row = $lahan->fetch_assoc()): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nama_lahan'] ?></td>
            <td><?= $row['pemilik'] ?></td>
            <td><?= $row['jenis_tanah'] ?></td>
            <td><?= $row['elevasi'] ?> mdpl</td>
            <td>
              <a href="detailLahan.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Detail</a>
              <?php if ($_SESSION['role'] == 'admin'): ?>
                <button class="btn btn-warning btn-sm btn-edit" 
                        data-id="<?= $row['id'] ?>" 
                        data-nama="<?= $row['nama_lahan'] ?>" 
                        data-pemilik="<?= $row['pemilik'] ?>" 
                        data-jenis="<?= $row['jenis_tanah'] ?>" 
                        data-elevasi="<?= $row['elevasi'] ?>" 
                        data-geojson='<?= $row['geojson'] ?>'
                        data-bs-toggle="modal" data-bs-target="#modalEdit">Edit</button>
                <a href="hapus_lahan.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus lahan ini?')">Hapus</a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Tambah Lahan -->
<div class="modal fade" id="modalAdd" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Lahan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="post" action="tambah_lahan.php" enctype="multipart/form-data">
          <div class="mb-3"><label>Nama Lahan</label>
            <input type="text" name="nama_lahan" class="form-control" required></div>
          <div class="mb-3"><label>Pemilik</label>
            <input type="text" name="pemilik" class="form-control" required></div>
          <div class="mb-3"><label>Jenis Tanah</label>
            <input type="text" name="jenis_tanah" class="form-control" required></div>
          

          <div class="mb-3">
            <label>Gambar Lahan (Draw Tool)</label>
            <div id="mapAdd"></div>
            <input type="hidden" name="geojson" id="geojsonAdd">
          </div>

          <div class="mb-3">
            <label>Atau Upload File GeoJSON</label>
            <input type="file" name="geojson_file" class="form-control" accept=".geojson,application/geo+json">
          </div>

          <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit Lahan -->
<div class="modal fade" id="modalEdit" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Lahan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="post" action="edit_lahan.php" enctype="multipart/form-data">
          <input type="hidden" name="id" id="editId">
          <div class="mb-3"><label>Nama Lahan</label>
            <input type="text" name="nama_lahan" id="editNama" class="form-control" required></div>
          <div class="mb-3"><label>Pemilik</label>
            <input type="text" name="pemilik" id="editPemilik" class="form-control" required></div>
          <div class="mb-3"><label>Jenis Tanah</label>
            <input type="text" name="jenis_tanah" id="editJenis" class="form-control" required></div>
          <div class="mb-3"><label>Elevasi</label>
            <input type="number" name="elevasi" id="editElevasi" class="form-control" required></div>

          <div class="mb-3">
            <label>Edit Lahan (Draw Tool)</label>
            <div id="mapEdit"></div>
            <input type="hidden" name="geojson" id="geojsonEdit">
          </div>

          <div class="mb-3">
            <label>Atau Upload File GeoJSON</label>
            <input type="file" name="geojson_file" class="form-control" accept=".geojson,application/geo+json">
          </div>

          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-draw/dist/leaflet.draw.js"></script>

<script>
// === Map Tambah Lahan ===
var mapAdd = L.map('mapAdd').setView([-7.2, 107.6], 12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom:19}).addTo(mapAdd);
var drawnItemsAdd = new L.FeatureGroup().addTo(mapAdd);
new L.Control.Draw({ edit: { featureGroup: drawnItemsAdd }, draw: { polygon:true, rectangle:true, circle:false, marker:false, polyline:false } }).addTo(mapAdd);
mapAdd.on(L.Draw.Event.CREATED, function (e) {
  drawnItemsAdd.clearLayers();
  drawnItemsAdd.addLayer(e.layer);
  document.getElementById('geojsonAdd').value = JSON.stringify(drawnItemsAdd.toGeoJSON());
});
document.getElementById('modalAdd').addEventListener('shown.bs.modal', () => { setTimeout(()=>{mapAdd.invalidateSize()},300); });

// Modal Edit isi data
  var modalEdit = document.getElementById('modalEdit');
  modalEdit.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    document.getElementById('editId').value = button.getAttribute('data-id');
    document.getElementById('editNama').value = button.getAttribute('data-nama');
    document.getElementById('editPemilik').value = button.getAttribute('data-pemilik');
    document.getElementById('editJenis').value = button.getAttribute('data-jenis');
    document.getElementById('editElevasi').value = button.getAttribute('data-elevasi');
    var geojson = JSON.parse(button.getAttribute('data-geojson'));

    // inisialisasi ulang map edit
    setTimeout(() => {
      mapEdit.invalidateSize();
      drawnItemsEdit.clearLayers();
      L.geoJSON(geojson).eachLayer(function (layer) {
        drawnItemsEdit.addLayer(layer);
        mapEdit.fitBounds(layer.getBounds());
        document.getElementById('geojsonEdit').value = JSON.stringify(layer.toGeoJSON());
      });
    }, 300);
  });

  var mapEdit = L.map('mapEdit').setView([-7.2, 107.6], 13);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(mapEdit);
  var drawnItemsEdit = new L.FeatureGroup();
  mapEdit.addLayer(drawnItemsEdit);
  var drawControlEdit = new L.Control.Draw({ edit: { featureGroup: drawnItemsEdit } });
  mapEdit.addControl(drawControlEdit);
  mapEdit.on(L.Draw.Event.CREATED, function (e) {
    drawnItemsEdit.clearLayers();
    drawnItemsEdit.addLayer(e.layer);
    document.getElementById('geojsonEdit').value = JSON.stringify(e.layer.toGeoJSON());
  });

  mapEdit.on(L.Draw.Event.CREATED, function (e) {
  drawnItemsEdit.clearLayers();
  drawnItemsEdit.addLayer(e.layer);
  document.getElementById('geojsonEdit').value = JSON.stringify(drawnItemsEdit.toGeoJSON());
});

mapEdit.on(L.Draw.Event.EDITED, function () {
  document.getElementById('geojsonEdit').value = JSON.stringify(drawnItemsEdit.toGeoJSON());
});

</script>
</body>
</html>
