<?php
// ===== delete_user.php =====
include_once '../config/db.php';
session_start();

// delete_user.php
$id = $_GET['id'];
$conn->query("UPDATE users SET deleted_at = NOW() WHERE id = $id");
?>