<?php
session_start();
$page = 'trash_orders';
include_once '../config/db.php';
include 'admin_header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  echo "Akses ditolak.";
  exit();
}

// Ambil pesanan yang sudah dihapus (soft delete)
$query = $conn->query("SELECT o.*, u.username FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.deleted_at IS NOT NULL ORDER BY o.order_date DESC");
?>

<div class="container-fluid">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 text-gray-800"><i class="fas fa-trash"></i> Sampah Pesanan</h1>
  </div>
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Pesanan yang Dihapus</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead class="thead-light">
            <tr>
              <th>No</th>
              <th>Username</th>
              <th>Tanggal Order</th>
              <th>Status</th>
              <th>Total</th>
              <th>Dihapus Pada</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; while ($row = $query->fetch_assoc()):
              $badge = match($row['status']) {
                'dikemas' => 'warning',
                'dikirim' => 'info',
                'selesai' => 'success',
                'dibatalkan' => 'danger',
                default => 'secondary'
              };
              ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= date("d-m-Y", strtotime($row['order_date'])) ?></td>
                <td><span class="badge badge-<?= $badge ?>"><?= ucfirst($row['status']) ?></span></td>
                <td>Rp<?= number_format($row['total_amount'], 0, ',', '.') ?></td>
                <td><?= date("d-m-Y H:i", strtotime($row['deleted_at'])) ?></td>
                <td>
                  <a href="restore_orders.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm"><i class="fas fa-undo"></i> Pulihkan</a>
                  <a href="permanent_delete_order.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus permanen pesanan ini?')"><i class="fas fa-trash-alt"></i> Hapus Permanen</a>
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
