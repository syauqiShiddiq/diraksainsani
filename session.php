<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}

// Cek apakah session role tersedia, jika belum ambil dari database
if (!isset($_SESSION['role'])) {
  require_once 'db.php'; // pastikan file koneksi database tersedia

  $username = $_SESSION['username'];
  $query = $conn->prepare("SELECT role FROM users WHERE username = ?");
  $query->bind_param("s", $username);
  $query->execute();
  $result = $query->get_result();

  if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();
    $_SESSION['role'] = $data['role'];
  } else {
    // Jika user tidak ditemukan di database, logout
    session_destroy();
    header("Location: login.php");
    exit();
  }
}
?>
