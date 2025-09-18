<?php
include 'db.php';
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

// Ambil semua informasi user (termasuk id dan role)
$stmt = $conn->prepare("SELECT id, username, password, is_active, role FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  $user = $result->fetch_assoc();

  if (password_verify($password, $user['password'])) {
    if ($user['is_active']) {
      // Simpan informasi ke session
      $_SESSION['username'] = $user['username'];
      $_SESSION['id_user'] = $user['id'];      
      $_SESSION['role'] = $user['role'];        
      header("Location: dashboard.php");
      exit();
    } else {
      echo "<script>alert('Akun belum diaktivasi oleh admin.'); window.location='login.php';</script>";
    }
  } else {
    echo "<script>alert('Password salah.'); window.location='login.php';</script>";
  }
} else {
  echo "<script>alert('Username tidak ditemukan.'); window.location='login.php';</script>";
}
?>
