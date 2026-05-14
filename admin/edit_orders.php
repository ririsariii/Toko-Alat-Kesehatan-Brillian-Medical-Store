<?php
session_start();
$page = 'orders';
include_once '../config/db.php';
include 'admin_header.php';

// Cek admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "Akses ditolak.";
    exit();
}

// Validasi ID order
if (!isset($_GET['id'])) {
    echo "ID pesanan tidak ditemukan.";
    exit();
}

$id = intval($_GET['id']);
$query = $conn->query("SELECT o.*, u.username FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.id = $id");

if ($query->num_rows == 0) {
    echo "Data pesanan tidak ditemukan.";
    exit();
}

$order = $query->fetch_assoc();
?>

<div class="container-fluid">
  <h1 class="h3 mb-4 text-gray-800"><i class="fas fa-edit"></i> Edit Pesanan</h1>

  <div class="card shadow mb-4 col-lg-8 p-0">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Form Edit Pesanan #<?= $order['id'] ?></h6>
    </div>
    <div class="card-body">
      <form action="proses_edit_order.php" method="POST">
        <input type="hidden" name="id" value="<?= $order['id'] ?>">

        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" class="form-control" value="<?= htmlspecialchars($order['username']) ?>" disabled>
        </div>

        <div class="mb-3">
          <label class="form-label">Tanggal Order</label>
          <input type="text" class="form-control" value="<?= date("d-m-Y H:i", strtotime($order['order_date'])) ?>" disabled>
        </div>

        <div class="mb-3">
          <label class="form-label">Status Pesanan</label>
          <select name="status" class="form-control" required>
            <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
            <option value="approved" <?= $order['status'] == 'approved' ? 'selected' : '' ?>>Approved</option>
            <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            <option value="shipped" <?= $order['status'] == 'shipped' ? 'selected' : '' ?>>Shipped</option>
            <option value="completed" <?= $order['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Bank</label>
          <input type="text" class="form-control" name="bank_name" value="<?= htmlspecialchars($order['bank_name']) ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Jenis Billing</label>
          <input type="text" class="form-control" name="billing_type" value="<?= htmlspecialchars($order['billing_type']) ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Total (Rp)</label>
          <input type="number" class="form-control" name="total_amount" value="<?= $order['total_amount'] ?>" required>
        </div>

        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
        <a href="manage_orders.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>

<?php include 'admin_footer.php'; ?>
