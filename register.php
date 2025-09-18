<?php
include 'db.php'; // Pastikan file ini berisi koneksi ke MySQL (variabel $conn)

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);

  // Cek input kosong
  if (empty($username) || empty($password)) {
    echo "<script>alert('Username dan password harus diisi.'); window.location='register.php';</script>";
    exit;
  }

  // Cek apakah username sudah digunakan
  $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows > 0) {
    echo "<script>alert('Username sudah digunakan. Silakan pilih yang lain.'); window.location='register.php';</script>";
    exit;
  }

  $stmt->close();

  // Enkripsi password
  $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

  // Tambahkan user baru dengan status tidak aktif (menunggu aktivasi admin)
  $insert = $conn->prepare("INSERT INTO users (username, password, is_active) VALUES (?, ?, 0)");
  $insert->bind_param("ss", $username, $hashedPassword);

  if ($insert->execute()) {
    echo "<script>alert('Registrasi berhasil! Tunggu aktivasi oleh admin.'); window.location='login.php';</script>";
  } else {
    echo "<script>alert('Terjadi kesalahan saat menyimpan data.'); window.location='register.php';</script>";
  }

  $insert->close();
}

$conn->close();
?>
