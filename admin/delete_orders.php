<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  die("Akses ditolak.");
}

if (!isset($_GET['id'])) {
  die("ID pesanan tidak ditemukan.");
}

$id = intval($_GET['id']);

// Eksekusi update untuk soft delete
$stmt = $conn->prepare("UPDATE orders SET deleted_at = NOW() WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
  $_SESSION['popup_success'] = "Pesanan berhasil dihapus.";
} else {
  $_SESSION['popup_error'] = "Gagal menghapus pesanan.";
}

$stmt->close();
$conn->close();

// Kembali ke halaman manajemen
header("Location: manage_orders.php");
exit();
