<?php
include 'session.php';
include 'db.php';
date_default_timezone_set('Asia/Jakarta');

$id = intval($_GET['id']);
$lahan = $conn->query("SELECT * FROM lahan WHERE id=$id")->fetch_assoc();
if (!$lahan) die("Lahan tidak ditemukan.");
$tanaman = $conn->query("SELECT * FROM tanaman");

// Hitung titik tengah lahan
$geo = json_decode($lahan['geojson'], true);
$coords = $geo['features'][0]['geometry']['coordinates'][0];
$totalLat = $totalLng = 0;
foreach ($coords as $p) {
  $totalLng += $p[0];
  $totalLat += $p[1];
}
$centerLat = $totalLat / count($coords);
$centerLng = $totalLng / count($coords);

// Ambil data cuaca
$api = "https://api.open-meteo.com/v1/forecast?latitude=$centerLat&longitude=$centerLng&daily=temperature_2m_max,temperature_2m_min,precipitation_sum,relative_humidity_2m_mean&forecast_days=16&timezone=auto";
$response = file_get_contents($api);
$w = json_decode($response, true);

if (isset($w['daily'])) {
  $tempsMax = $w['daily']['temperature_2m_max'];
  $tempsMin = $w['daily']['temperature_2m_min'];
  $precips  = $w['daily']['precipitation_sum'];
  $humids   = $w['daily']['relative_humidity_2m_mean'];

  $n = count($tempsMax);
  $avgTemp = array_sum($tempsMax) / $n;
  $avgRain = array_sum($precips) / $n;
  $avgHumid = array_sum($humids) / $n;
} else {
  $avgTemp = $avgRain = $avgHumid = 0;
}

// Ambil bobot terakhir
$bobot = $conn->query("SELECT * FROM bobot_kriteria ORDER BY id DESC LIMIT 1")->fetch_assoc();
$id_bobot = $bobot['id'];

// Jika generate rekomendasi baru
if (isset($_POST['generate'])) {
  $conn->query("DELETE FROM rekomendasi WHERE id_lahan = $id");

  $tanaman->data_seek(0);
  while ($t = $tanaman->fetch_assoc()) {
    $score = 0;
    $mismatch = [];

    if ($avgTemp >= $t['suhu_min'] && $avgTemp <= $t['suhu_max']) $score += ($bobot['suhu'] * 100);
    else $mismatch[] = 'Suhu';

    if ($avgHumid >= $t['kelembaban_min'] && $avgHumid <= $t['kelembaban_max']) $score += ($bobot['kelembaban'] * 100);
    else $mismatch[] = 'Kelembaban';

    if ($avgRain >= $t['curah_min'] && $avgRain <= $t['curah_max']) $score += ($bobot['curah_hujan'] * 100);
    else $mismatch[] = 'Curah Hujan';

    if ($lahan['elevasi'] >= $t['elevasi_min'] && $lahan['elevasi'] <= $t['elevasi_max']) $score += ($bobot['elevasi'] * 100);
    else $mismatch[] = 'Elevasi';

    if (strtolower($lahan['jenis_tanah']) == strtolower($t['jenis_tanah'])) $score += ($bobot['jenis_tanah'] * 100);
    else $mismatch[] = 'Jenis Tanah';

    $alasan = ($score == 100) ? 'Cocok seluruh parameter' : implode(', ', $mismatch) . ' tidak sesuai';

    $stmt = $conn->prepare("INSERT INTO rekomendasi (id_lahan, id_tanaman, skor, alasan, id_bobot, created_at) 
                            VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("iidsi", $id, $t['id'], $score, $alasan, $id_bobot);
    $stmt->execute();
  }
}

// Ambil rekomendasi terakhir dengan urutan skor tertinggi
$r = $conn->query("SELECT r.*, t.nama, b.* 
                   FROM rekomendasi r 
                   JOIN tanaman t ON r.id_tanaman = t.id 
                   JOIN bobot_kriteria b ON r.id_bobot = b.id 
                   WHERE r.id_lahan = $id 
                   ORDER BY r.skor DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Detail Lahan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="css/styleAdmin.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <style>.legend { background:white; padding:5px; }</style>
</head>
<body>
<div class="d-flex">
  <div class="sidebar bg-light p-3 shadow-sm">
    <h4 class="fw-bold">IklimTanam</h4>
    <ul class="nav flex-column">
      <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
      <li class="nav-item"><a class="nav-link" href="tanaman.php">Tanaman</a></li>
      <li class="nav-item"><a class="nav-link active fw-bold" href="lahan.php">Lahan</a></li>
      <?php if ($_SESSION['role'] == 'admin'): ?>
        <li class="nav-item"><a class="nav-link" href="bobot.php">Pengaturan Bobot</a></li>
      <?php endif; ?>
    </ul>
    <div class="mt-auto">
      <a class="nav-link text-danger" href="logout.php">Logout</a>
      <a class="nav-link text-secondary" href="index.php">Kembali ke Beranda</a>
    </div>
  </div>

  <div class="content flex-fill">
    <div class="container py-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">Detail Lahan</h3>
        <a href="lahan.php" class="btn btn-secondary">← Kembali</a>
      </div>

      <div id="map" style="height: 400px;" class="mb-4"></div>

      <div class="row">
        <div class="col-md-6">
          <h5 class="fw-bold">Keterangan Lahan</h5>
          <ul>
            <li><strong>Nama:</strong> <?= $lahan['nama_lahan'] ?></li>
            <li><strong>Pemilik:</strong> <?= $lahan['pemilik'] ?></li>
            <li><strong>Jenis Tanah:</strong> <?= $lahan['jenis_tanah'] ?></li>
            <li><strong>Elevasi:</strong> <?= $lahan['elevasi'] ?> mdpl</li>
            <li><strong>Suhu Rata-rata:</strong> <?= round($avgTemp, 1) ?> °C</li>
            <li><strong>Kelembaban Rata-rata:</strong> <?= round($avgHumid, 1) ?>%</li>
            <li><strong>Curah Hujan Rata-rata:</strong> <?= round($avgRain, 1) ?> mm</li>
          </ul>

          <form method="post">
            <button type="submit" name="generate" class="btn btn-primary mb-3">Minta Rekomendasi</button>
          </form>

          <h5 class="fw-bold">Rekomendasi Tanaman</h5>
<?php
if (isset($_POST['generate'])) {
  $conn->query("DELETE FROM rekomendasi WHERE id_lahan = $id");

  echo "<div class=''>";
  echo "<table class='table table-striped'>";
  echo "<thead class='table-light'>
          <tr>
            <th>Tanaman</th>
            <th>Suhu</th>
            <th>Kelembaban</th>
            <th>Curah Hujan</th>
            <th>Elevasi</th>
            <th>Jenis Tanah</th>
            <th>Skor Akhir</th>
          </tr>
        </thead><tbody>";

  $tanaman->data_seek(0);
  while ($t = $tanaman->fetch_assoc()) {
    $score = 0;

    // Suhu
    if ($avgTemp >= $t['suhu_min'] && $avgTemp <= $t['suhu_max']) {
      $suhuTxt = "+".($bobot['suhu']*100)."%";
      $score += ($bobot['suhu']*100);
    } else {
      $suhuTxt = "X({$avgTemp}°C)";
    }

    // Kelembaban
    if ($avgHumid >= $t['kelembaban_min'] && $avgHumid <= $t['kelembaban_max']) {
      $kelembabanTxt = "+".($bobot['kelembaban']*100)."%";
      $score += ($bobot['kelembaban']*100);
    } else {
      $kelembabanTxt = "x ({$avgHumid}%)";
    }

    // Curah hujan
    if ($avgRain >= $t['curah_min'] && $avgRain <= $t['curah_max']) {
      $curahTxt = "+".($bobot['curah_hujan']*100)."%";
      $score += ($bobot['curah_hujan']*100);
    } else {
      $curahTxt = "x ({$avgRain} mm)";
    }

    // Elevasi
    if ($lahan['elevasi'] >= $t['elevasi_min'] && $lahan['elevasi'] <= $t['elevasi_max']) {
      $elevasiTxt = "+".($bobot['elevasi']*100)."%";
      $score += ($bobot['elevasi']*100);
    } else {
      $elevasiTxt = "x ({$lahan['elevasi']} mdpl)";
    }

    // Jenis tanah
    if (strtolower($lahan['jenis_tanah']) == strtolower($t['jenis_tanah'])) {
      $tanahTxt = "+".($bobot['jenis_tanah']*100)."%";
      $score += ($bobot['jenis_tanah']*100);
    } else {
      $tanahTxt = "x (".$lahan['jenis_tanah'].")";
    }

    $alasan = ($score == 100) ? 'Cocok seluruh parameter' : 'Ada parameter tidak sesuai';

    // Simpan ke DB
    $stmt = $conn->prepare("INSERT INTO rekomendasi (id_lahan, id_tanaman, skor, alasan, id_bobot, created_at) 
                            VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("iidsi", $id, $t['id'], $score, $alasan, $id_bobot);
    $stmt->execute();

    // Tampilkan tabel
    echo "<tr>
            <td>{$t['nama']}</td>
            <td>{$suhuTxt}</td>
            <td>{$kelembabanTxt}</td>
            <td>{$curahTxt}</td>
            <td>{$elevasiTxt}</td>
            <td>{$tanahTxt}</td>
            <td><strong>{$score}%</strong></td>
          </tr>";
  }

  echo "</tbody></table>";
  echo "</div>";
}

// Setelah itu, tampilkan daftar rekomendasi urut skor (seperti sebelumnya)
$r = $conn->query("SELECT r.*, t.nama 
                   FROM rekomendasi r 
                   JOIN tanaman t ON r.id_tanaman = t.id 
                   WHERE r.id_lahan = $id 
                   ORDER BY r.skor DESC");
if ($r->num_rows > 0) {
  echo "<h6 class='fw-bold mt-3'>Hasil Rekomendasi</h6><ul>";
  while ($row = $r->fetch_assoc()) {
    echo "<li>{$row['nama']} - {$row['skor']}% cocok</li>";
  }
  echo "</ul>";
}
?>

          </ul>

          <?php if ($_SESSION['role'] == 'admin'): ?>
            <div class="mt-3">
              <a href="edit_lahan.php?id=<?= $lahan['id'] ?>" class="btn btn-warning">Edit</a>
              <a href="hapus_lahan.php?id=<?= $lahan['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus lahan ini?')">Hapus</a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
  var map = L.map('map').setView([<?= $centerLat ?>, <?= $centerLng ?>], 15);
  const baseLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 18,
    attribution: '© OpenStreetMap'
  }).addTo(map);

  const satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
    attribution: 'Tiles © Esri'
  });

  L.control.layers({ 'OpenStreetMap': baseLayer, 'Satelit': satelliteLayer }).addTo(map);

  const geojson = <?= $lahan['geojson'] ?>;
  const layer = L.geoJSON(geojson).addTo(map);
  map.fitBounds(layer.getBounds());

  const legend = L.control({ position: 'bottomright' });
  legend.onAdd = function () {
    const div = L.DomUtil.create('div', 'legend');
    div.innerHTML += '<i style="background: blue; display:inline-block;width:12px;height:12px;margin-right:5px;"></i> Kebun / Lahan<br>';
    return div;
  };
  legend.addTo(map);
</script>
</body>
</html>
