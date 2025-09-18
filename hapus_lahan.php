<?php
include 'session.php';
include 'db.php';

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $stmt = $conn->prepare("DELETE FROM lahan WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
}

header("Location: lahan.php");
exit();
