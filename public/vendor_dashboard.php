<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'vendor') {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data permintaan vendor milik user
$query = $conn->prepare("SELECT * FROM vendor_requests WHERE user_id = ? AND status = 'approved'");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
$vendor = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Vendor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="bg-white p-4 shadow rounded">
      <h3 class="mb-4">Dashboard Vendor</h3>

      <?php if ($vendor): ?>
        <div class="mb-4">
          <h5 class="text-primary">Informasi Toko</h5>
          <p><strong>Nama Toko:</strong> <?= htmlspecialchars($vendor['store_name']) ?></p>
          <p><strong>Nama Pemilik:</strong> <?= htmlspecialchars($vendor['owner_name']) ?></p>
          <p><strong>Alamat:</strong> <?= htmlspecialchars($vendor['address']) ?></p>
          <p><strong>Deskripsi:</strong> <?= htmlspecialchars($vendor['description']) ?></p>
        </div>

        <div class="mb-4">
          <h5 class="text-success">Menu Tindakan</h5>
          <a href="manage_products_vendor.php" class="btn btn-outline-primary">Kelola Produk</a>
          
        </div>
      <?php else: ?>
        <div class="alert alert-warning">Toko Anda belum disetujui atau tidak ditemukan.</div>
      <?php endif; ?>

      <hr>
      <a href="index.php" class="btn btn-secondary">Kembali ke Beranda</a>
    </div>
  </div>
</body>
</html>
