<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

$orderId = $_GET['id'] ?? null;

if (!$orderId) {
    echo "ID pesanan tidak valid.";
    exit();
}

// Cek apakah order milik user dan statusnya adalah 'shipped'
$check = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ? AND status = 'shipped'");
$check->bind_param("ii", $orderId, $_SESSION['user_id']);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    echo "Pesanan tidak valid atau tidak dalam status 'shipped'.";
    exit();
}

// Update status menjadi 'completed'
$update = $conn->prepare("UPDATE orders SET status = 'completed' WHERE id = ?");
$update->bind_param("i", $orderId);
$update->execute();

header("Location: history_detail.php?id=" . $orderId); // Kembali ke halaman detail
exit();
?>
