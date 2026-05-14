<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'vendor') {
  header("Location: login.php");
  exit();
}

$vendor_id = $_SESSION['user_id'];

// Tambah produk baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
  $name = $_POST['name'];
  $description = $_POST['description'];
  $price = $_POST['price'];
  $stock = $_POST['stock'];

  // Upload gambar
  $image = '';
  if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $ext;
$target_dir = '../uploads/';
$target_path = $target_dir . $filename;

if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
    $image = 'uploads/' . $filename; // disimpan di DB
} else {
    $image = ''; // upload gagal
}  }

  $stmt = $conn->prepare("INSERT INTO products_vendor (vendor_id, name, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("issdis", $vendor_id, $name, $description, $price, $stock, $image);
  $stmt->execute();
  header("Location: manage_products_vendor.php");
  exit();
}

// Hapus produk
if (isset($_GET['delete'])) {
  $product_id = $_GET['delete'];
  $stmt = $conn->prepare("DELETE FROM products_vendor WHERE id = ? AND vendor_id = ?");
  $stmt->bind_param("ii", $product_id, $vendor_id);
  $stmt->execute();
  header("Location: manage_products_vendor.php");
  exit();
}

// Ambil semua produk vendor
$stmt = $conn->prepare("SELECT * FROM products_vendor WHERE vendor_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$products = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Kelola Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="bg-white p-4 rounded shadow-sm">
    <h3 class="mb-4">Kelola Produk</h3>

    <!-- Form Tambah Produk -->
    <form method="POST" action="manage_products_vendor.php" enctype="multipart/form-data"  class="mb-5">
      <input type="hidden" name="add_product" value="1">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Nama Produk</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Harga (Rp)</label>
          <input type="number" name="price" class="form-control" step="0.01" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Stok</label>
          <input type="number" name="stock" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Gambar</label>
          <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>
        <div class="col-12">
          <label class="form-label">Deskripsi</label>
          <textarea name="description" class="form-control" rows="3" required></textarea>
        </div>
      </div>
      <button class="btn btn-primary mt-3">Tambah Produk</button>
    </form>

    <!-- Daftar Produk -->
    <h5>Daftar Produk Anda</h5>
    <?php if ($products->num_rows > 0): ?>
      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead class="table-light">
            <tr>
              <th>Gambar</th>
              <th>Nama</th>
              <th>Harga</th>
              <th>Stok</th>
              <th>Deskripsi</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($p = $products->fetch_assoc()): ?>
              <tr>

                <td><img src="../uploads/<?= htmlspecialchars(basename($p['image'])) ?>" alt="gambar" width="60">
</td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td>Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                <td><?= $p['stock'] ?></td>
                <td><?= htmlspecialchars($p['description']) ?></td>
                <td>
                  <a href="?delete=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="alert alert-info">Belum ada produk.</div>
    <?php endif; ?>

    <a href="vendor_dashboard.php" class="btn btn-secondary mt-4">Kembali ke Dashboard</a>
  </div>
</div>

</body>
</html>
