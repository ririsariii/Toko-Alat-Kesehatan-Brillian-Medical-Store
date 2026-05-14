<?php
session_start();
$page = 'products';
include_once '../config/db.php';
include_once 'check_admin.php';
include 'admin_header.php';

$query = $conn->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id");
?>

<!-- Page Content -->
<div class="container-fluid">

  <!-- Page Heading -->
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 text-gray-800"><i class="fas fa-box"></i> Manajemen Produk</h1>
    <a href="add_product.php" class="btn btn-sm btn-primary shadow-sm">
      <i class="fas fa-plus-circle fa-sm text-white-50"></i> Tambah Produk
    </a>
  </div>

  <!-- Data Table -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Daftar Produk</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
          <thead class="thead">
            <tr>
              <th>No</th>
              <th>Foto</th> 
              <th>Nama</th>
              <th>Kategori</th>
              <th>Harga</th>
              <th>Stok</th>
              
              <th style="width: 150px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
  <?php $no = 1; while ($row = $query->fetch_assoc()): ?>
  <tr>
    <td><?= $no++ ?></td>

    <td>
      <?php if (!empty($row['image'])): ?>
        <img src="../uploads/<?= htmlspecialchars($row['image']) ?>" width="60" class="img-thumbnail">
      <?php else: ?>
        <span class="text-muted">Belum ada foto</span>
      <?php endif; ?>
    </td>

    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['category_name']) ?></td>
    <td>Rp<?= number_format($row['price'], 0, ',', '.') ?></td>
    <td><?= $row['stock'] ?></td>
    <td>
      <a href="edit_product.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
        <i class="fas fa-edit"></i> Edit
      </a>
      <a href="delete_product.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus produk ini?')" class="btn btn-danger btn-sm">
        <i class="fas fa-trash-alt"></i> Hapus
      </a>
    </td>
  </tr>
  <?php endwhile; ?>
</tbody>

        </table>
      </div>
    </div>
  </div>
</div>

<?php include 'admin_footer.php'; ?>
