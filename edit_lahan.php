<?php
include 'session.php';
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $id = $_POST['id'];
  $nama = $_POST['nama_lahan'];
  $pemilik = $_POST['pemilik'];
  $jenis_tanah = $_POST['jenis_tanah'];

  $geojsonContent = null;

  // 1. Jika ada file GeoJSON diupload
  if (isset($_FILES['geojson_file']) && $_FILES['geojson_file']['error'] == 0) {
      $fileTmpPath = $_FILES['geojson_file']['tmp_name'];
      $geojsonContent = file_get_contents($fileTmpPath);
  } 
  // 2. Kalau tidak ada file, pakai hidden input dari draw tool
  elseif (!empty($_POST['geojson'])) {
      $geojsonContent = $_POST['geojson'];
  }

  if (!$geojsonContent) {
      die("GeoJSON tidak ditemukan. Silakan gambar ulang atau upload file.");
  }

  // Decode untuk hitung elevasi
  $geo = json_decode($geojsonContent, true);
  if (!$geo) {
      die("Format GeoJSON tidak valid.");
  }

  // Ambil koordinat poligon
  $coords = null;
  if (isset($geo['features'][0]['geometry']['coordinates'][0])) {
      $coords = $geo['features'][0]['geometry']['coordinates'][0];
  } elseif (isset($geo['geometry']['coordinates'][0])) {
      $coords = $geo['geometry']['coordinates'][0];
  } else {
      die("Koordinat tidak ditemukan dalam GeoJSON.");
  }

  // Hitung titik tengah koordinat
  $totalLat = 0; $totalLng = 0; $count = count($coords);
  foreach ($coords as $point) {
      $totalLng += $point[0]; // lng
      $totalLat += $point[1]; // lat
  }
  $centerLat = $totalLat / $count;
  $centerLng = $totalLng / $count;

  // Ambil elevasi
  $url = "https://api.open-elevation.com/api/v1/lookup?locations={$centerLat},{$centerLng}";
  $response = @file_get_contents($url);
  $data = json_decode($response, true);
  $elevasi = isset($data['results'][0]['elevation']) ? $data['results'][0]['elevation'] : 0;

  // Update ke database
  $stmt = $conn->prepare("UPDATE lahan SET nama_lahan=?, pemilik=?, jenis_tanah=?, geojson=?, elevasi=? WHERE id=?");
  $stmt->bind_param("ssssii", $nama, $pemilik, $jenis_tanah, $geojsonContent, $elevasi, $id);

  if ($stmt->execute()) {
      header("Location: lahan.php");
      exit();
  } else {
      echo "Gagal update data: " . $stmt->error;
  }
}
?>
