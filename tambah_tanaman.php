<?php
include 'session.php';
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $stmt = $conn->prepare("INSERT INTO tanaman (nama, curah_min, curah_max, suhu_min, suhu_max, kelembaban_min, kelembaban_max, elevasi_min, elevasi_max, jenis_tanah)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param(
    "siiiddiiss",
    $_POST['nama'],
    $_POST['curah_min'], $_POST['curah_max'],
    $_POST['suhu_min'], $_POST['suhu_max'],
    $_POST['kelembaban_min'], $_POST['kelembaban_max'],
    $_POST['elevasi_min'], $_POST['elevasi_max'],
    $_POST['jenis_tanah']
  );
  $stmt->execute();
  $stmt->close();
  header("Location: tanaman.php");
  exit;
}
?>
