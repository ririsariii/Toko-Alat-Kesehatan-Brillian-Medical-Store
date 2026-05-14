<?php
include_once '../config/db.php';
include 'admin_header.php';

$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
$categories = $conn->query("SELECT * FROM categories");
?>

<div class="container-fluid">
  <h1 class="h3 mb-4 text-gray-800"><i class="fas fa-edit"></i> Edit Produk</h1>

  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Form Edit Produk</h6>
    </div>
    <div class="card-body">
      <form action="proses_edit_product.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $product['id'] ?>">

        <div class="form-group">
          <label>Nama Produk</label>
          <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
        </div>

        <div class="form-group">
          <label>Kategori</label>
          <select name="category_id" class="form-control" required>
            <?php while ($cat = $categories->fetch_assoc()): ?>
              <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $product['category_id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['name']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-group">
          <label>Deskripsi</label>
          <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($product['description']) ?></textarea>
        </div>

        <div class="form-group">
          <label>Harga (Rp)</label>
          <input type="number" name="price" class="form-control" value="<?= $product['price'] ?>" required>
        </div>

        <div class="form-group">
          <label>Stok</label>
          <input type="number" name="stock" class="form-control" value="<?= $product['stock'] ?>" required>
        </div>

        <div class="form-group">
          <label>Foto Produk Saat Ini</label><br>
          <?php if (!empty($product['image'])): ?>
            <img src="../uploads/<?= htmlspecialchars($product['image']) ?>" width="100" class="img-thumbnail mb-2">
          <?php else: ?>
            <p class="text-muted">Belum ada foto.</p>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label>Ganti Foto Produk</label>
          <input type="file" name="image" class="form-control-file">
          <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
        </div>

        <button type="submit" name="edit" class="btn btn-success">
          <i class="fas fa-save"></i> Simpan Perubahan
        </button>
        <a href="manage_products.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>

<?php include 'admin_footer.php'; ?>
