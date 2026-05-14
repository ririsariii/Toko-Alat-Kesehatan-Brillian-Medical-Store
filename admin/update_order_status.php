<?php
// ===== update_order_status.php =====
session_start();
include_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['status'])) {
  $id = (int) $_POST['id'];
  $status = $_POST['status'];

  $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
  $stmt->bind_param("si", $status, $id);
  if ($stmt->execute()) {
    header("Location: manage_orders.php");
    exit();
  } else {
    echo "Gagal memperbarui status.";
  }
} else {
  echo "Permintaan tidak valid.";
}
?>
