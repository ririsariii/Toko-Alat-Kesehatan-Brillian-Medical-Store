<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  echo "Akses ditolak.";
  exit();
}

if (isset($_GET['id'])) {
  $id = (int)$_GET['id'];
  $stmt = $conn->prepare("UPDATE orders SET deleted_at = NULL WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
}

header("Location: trash_orders.php");
exit();
?>
