<?php
session_start();
include_once '../config/db.php';

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "Akses ditolak.";
    exit();
}

// Cek jika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $status = $_POST['status'];
    $bank_name = trim($_POST['bank_name']);
    $billing_type = trim($_POST['billing_type']);
    $total_amount = floatval($_POST['total_amount']);

    // Validasi status yang diperbolehkan
    $allowed_statuses = ['pending', 'approved', 'cancelled', 'shipped', 'completed'];
    if (!in_array($status, $allowed_statuses)) {
        echo "Status tidak valid.";
        exit();
    }

    // Update ke database
    $stmt = $conn->prepare("UPDATE orders SET status = ?, bank_name = ?, billing_type = ?, total_amount = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $status, $bank_name, $billing_type, $total_amount, $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Pesanan berhasil diperbarui.";
        header("Location: manage_orders.php");
        exit();
    } else {
        echo "Gagal memperbarui pesanan: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Permintaan tidak valid.";
}

$conn->close();
