<?php
include '../config/db.php';

// Hapus permanen produk yang sudah 30 hari di trash
$conn->query("DELETE FROM products WHERE deleted_at < NOW() - INTERVAL 30 DAY");
$conn->query("DELETE FROM users WHERE deleted_at < NOW() - INTERVAL 30 DAY");
$conn->query("DELETE FROM orders WHERE deleted_at < NOW() - INTERVAL 30 DAY");
?>
