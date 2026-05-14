<?php
session_start();
$page = 'products';
include_once '../config/db.php';
include_once 'check_admin.php';
include 'admin_header.php';

$categories = $conn->query("SELECT * FROM categories");
?>

<div class="container-fluid">
  <h1 class="h3 mb-4 text-gray-800"><i class="fas fa-plus-circle"></i> Tambah Produk</h1>

  <form action="proses_add_product.php" method="POST" enctype="multipart/form-data" class="p-4 bg-white shadow rounded">
    <div class="form-group">
      <label>Nama Produk</label>
      <input type="text" name="name" class="form-control" required>
    </div>

    <div class="form-group">
      <label>Kategori</label>
      <select name="category_id" class="form-control" required>
        <option value="">-- Pilih Kategori --</option>
        <?php while ($cat = $categories->fetch_assoc()): ?>
          <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="form-group">
      <label>Deskripsi</label>
      <textarea name="description" class="form-control" rows="3"></textarea>
    </div>

    <div class="form-group">
      <label>Harga</label>
      <input type="number" name="price" class="form-control" required>
    </div>

    <div class="form-group">
      <label>Stok</label>
      <input type="number" name="stock" class="form-control" required>
    </div>

    <div class="form-group">
      <label>Foto Produk</label>
      <input type="file" name="image" class="form-control-file" accept="image/*" required>
    </div>

    <button type="submit" name="add" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
    <a href="manage_products.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>

<?php include 'admin_footer.php'; ?>
