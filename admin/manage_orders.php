<?php
// ===== manage_orders.php =====
session_start();
$page = 'orders';
include_once '../config/db.php';
include 'admin_header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  echo "Akses ditolak.";
  exit();
}

$query = $conn->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.order_date DESC");

if (isset($_SESSION['popup_success'])): ?>
  <div class="alert alert-success"><?= $_SESSION['popup_success']; unset($_SESSION['popup_success']); ?></div>
<?php elseif (isset($_SESSION['popup_error'])): ?>
  <div class="alert alert-danger"><?= $_SESSION['popup_error']; unset($_SESSION['popup_error']); ?></div>
<?php endif; ?>

<div class="container-fluid">
  <!-- Page Heading -->
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 text-gray-800"><i class="fas fa-clipboard-list"></i> Manajemen Pesanan</h1>
  </div>

  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Kelola Pesanan</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead class="thead-purple">
            <tr>
              <th>No</th>
              <th>Username</th>
              <th>Tanggal Order</th>
              <th>Status</th>
              <th>Bank</th>
              <th>Billing Type</th>
              <th>Total (Rp)</th>
              <th>Invoice</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            $query = "SELECT o.*, u.username FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            WHERE o.deleted_at IS NULL
            ORDER BY o.order_date DESC";

            $result = $conn->query($query);

            while ($row = $result->fetch_assoc()):
              // Status dan badge
              $status = $row['status'];
              $badge = match ($status) {
                'pending'   => 'secondary',
                'approved'  => 'primary',
                'cancelled' => 'danger',
                'shipped'   => 'warning',
                'completed' => 'success',
                default     => 'light'
              };
              ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= date("d-m-Y", strtotime($row['order_date'])) ?></td>
                <td><span class="badge badge-<?= $badge ?> text-capitalize"><?= $status ?></span></td>
                <td><?= htmlspecialchars($row['bank_name']) ?></td>
                <td><?= htmlspecialchars($row['billing_type']) ?></td>
                <td>Rp<?= number_format($row['total_amount'], 0, ',', '.') ?></td>
                <td>
                  <?php if (!empty($row['pdf_invoice'])): ?>
                    <a href="../invoices/<?= $row['pdf_invoice'] ?>" target="_blank" class="btn btn-sm btn-info">Lihat</a>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
                <td>
                  <a href="edit_orders.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                  <a href="delete_orders.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus pesanan ini?')" class="btn btn-sm btn-danger">Hapus</a>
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
