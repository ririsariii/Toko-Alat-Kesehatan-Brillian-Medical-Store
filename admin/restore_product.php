<?php
include '../config/db.php';
$id = $_GET['id'];
$conn->query("UPDATE products SET deleted_at = NULL WHERE id = $id");
header("Location: trash_products.php");
?>
