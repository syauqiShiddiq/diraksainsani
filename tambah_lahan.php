<?php
include 'session.php';
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lahan = $_POST['nama_lahan'];
    $pemilik = $_POST['pemilik'];
    $jenis_tanah = $_POST['jenis_tanah'];

    $geojsonContent = null;

    // === 1. Jika ada file GeoJSON yang diupload ===
    if (isset($_FILES['geojson_file']) && $_FILES['geojson_file']['error'] == 0) {
        $fileTmpPath = $_FILES['geojson_file']['tmp_name'];
        $geojsonContent = file_get_contents($fileTmpPath);
    } 
    // === 2. Kalau tidak ada file, ambil dari draw tool ===
    elseif (!empty($_POST['geojson'])) {
        $geojsonContent = $_POST['geojson'];
    }

    if (!$geojsonContent) {
        die("GeoJSON tidak ditemukan. Silakan gambar atau upload file.");
    }

    // Decode GeoJSON
    $geo = json_decode($geojsonContent, true);
    if (!$geo) {
        die("Format GeoJSON tidak valid.");
    }

    // Ambil koordinat (pakai polygon pertama)
    $coords = $geo['features'][0]['geometry']['coordinates'][0];

    // Hitung titik tengah koordinat
    $totalLat = 0;
    $totalLng = 0;
    $count = count($coords);
    foreach ($coords as $point) {
        $totalLng += $point[0];
        $totalLat += $point[1];
    }
    $centerLat = $totalLat / $count;
    $centerLng = $totalLng / $count;

    // Ambil elevasi dari API Open-Elevation
    $url = "https://api.open-elevation.com/api/v1/lookup?locations={$centerLat},{$centerLng}";
    $response = file_get_contents($url);
    $data = json_decode($response, true);
    $elevasi = isset($data['results'][0]['elevation']) ? $data['results'][0]['elevation'] : 0;

    // Simpan ke database
    $stmt = $conn->prepare("INSERT INTO lahan (nama_lahan, pemilik, jenis_tanah, geojson, elevasi) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $nama_lahan, $pemilik, $jenis_tanah, $geojsonContent, $elevasi);

    if ($stmt->execute()) {
        header("Location: lahan.php");
        exit();
    } else {
        echo "Gagal menyimpan data: " . $stmt->error;
    }
}
?>
