<?php
include_once '../config/db.php';

$id = $_GET['id'];
$stmt = $conn->prepare("UPDATE products SET deleted_at = NOW() WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: manage_products.php?trashed=1");
exit();
?>
