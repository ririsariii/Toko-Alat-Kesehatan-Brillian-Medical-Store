<?php
session_start();
$page = 'trash_products';
include_once '../config/db.php';
include_once 'check_admin.php';
include 'admin_header.php';

// Ambil produk yang sudah dihapus
$query = $conn->query("SELECT * FROM products WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC");
?>

<!-- Page Content -->
<div class="container-fluid">
  <!-- Page Heading -->
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-trash"></i> Keranjang Sampah Produk</h1>
  </div>

  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Produk yang Dihapus</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Produk</th>
              <th>Harga</th>
              <th>Stok</th>
              <th>Dihapus Pada</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; while ($row = $query->fetch_assoc()): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td>Rp<?= number_format($row['price'], 0, ',', '.') ?></td>
                <td><?= $row['stock'] ?></td>
                <td><?= date('d-m-Y H:i', strtotime($row['deleted_at'])) ?></td>
                <td>
                  <a href="restore_product.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm"><i class="fas fa-undo"></i> Pulihkan</a>
                  <a href="permanent_delete_product.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus permanen produk ini?')"><i class="fas fa-trash-alt"></i> Hapus Permanen</a>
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
