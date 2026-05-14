<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  echo "Akses ditolak.";
  exit();
}

if (isset($_GET['id'])) {
  $id = (int)$_GET['id'];
  $stmt = $conn->prepare("UPDATE users SET deleted_at = NULL WHERE id = ? AND role = 'customer'");
  $stmt->bind_param("i", $id);
  $stmt->execute();
}

header("Location: trash_users.php");
exit();
?>
