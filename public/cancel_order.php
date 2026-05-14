<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    die("Akses ditolak.");
}

if (!isset($_GET['id'])) {
    die("ID pesanan tidak ditemukan.");
}

$order_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Pastikan order milik user dan statusnya masih bisa dibatalkan
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ? AND status = 'approved'");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['popup_error'] = "Pesanan tidak dapat dibatalkan.";
    header("Location: history.php");
    exit();
}

// Update status jadi cancelled
$update = $conn->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ?");
$update->bind_param("i", $order_id);

if ($update->execute()) {
    $_SESSION['popup_success'] = "Pesanan berhasil dibatalkan.";
} else {
    $_SESSION['popup_error'] = "Gagal membatalkan pesanan.";
}

header("Location: history.php");
exit();
?>
