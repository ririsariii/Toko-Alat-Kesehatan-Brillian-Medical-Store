<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

$orderId = $_GET['id'] ?? null;

if (!$orderId) {
    echo "ID pesanan tidak ditemukan.";
    exit();
}
// ambil data user
$user = $conn->query("SELECT * FROM users WHERE id = {$_SESSION['user_id']}")->fetch_assoc();

// Ambil data order
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $orderId, $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    echo "Data pesanan tidak ditemukan.";
    exit();
}

// Ambil detail item
$itemStmt = $conn->prepare("
    SELECT oi.*, p.name, p.price 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$itemStmt->bind_param("i", $orderId);
$itemStmt->execute();
$items = $itemStmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Brillian Medical Store</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="format-detection" content="telephone=no">
  <meta name="toko-alat-kesehatan-web" content="yes">
  <meta name="author" content="">
  <meta name="keywords" content="">
  <meta name="description" content="">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="templates/css/vendor.css">
  <link rel="stylesheet" type="text/css" href="templates/style.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&family=Open+Sans:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  
<style>
.btn-purple {
  color: #fff;
  background-color: #6f42c1;
  border: 1px solid #6610f2;
  transition: all 0.3s ease;
}
.btn-purple:hover {
  background-color: #fff;
  color: #6610f2;
  border: 1px solid #6610f2;
}
</style>

</head>
<body>
  <div class="container my-5">
    <div class="bg-white p-4 rounded-4 shadow-sm">
      <a href="history.php" class="btn btn-outline-secondary btn-sm mb-3">
        ← Back
      </a>

      <h4 class="text-center mb-4">Detail Pesanan #<?= $order['id'] ?></h4>

      <div class="row mb-4">
        <div class="col-md-6">
          <p><strong>Tanggal Pesanan:</strong> <?= date('d-m-Y', strtotime($order['order_date'])) ?></p>
          <p><strong>Status:</strong> <?= ucfirst($order['status']) ?></p>
          <p><strong>Alamat:</strong> <?= htmlspecialchars($user['address']) ?></p>
        </div>
        <div class="col-md-6">
          <p><strong>Bank:</strong> <?= htmlspecialchars($order['bank_name']) ?></p>
          <p><strong>Metode Pembayaran:</strong> <?= htmlspecialchars($order['billing_type']) ?></p>
          <p><strong>ID PayPal:</strong> <?= htmlspecialchars($user['paypal_id']) ?></p>
        </div>
      </div>

      <table class="table table-bordered">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>ID Produk</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $no = 1;
          $total = 0;
          while ($item = $items->fetch_assoc()):
            $subtotal = $item['quantity'] * $item['price'];
            $total += $subtotal;
          ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= $item['product_id'] ?></td>
            <td><?= $item['quantity'] ?></td>
            <td>Rp<?= number_format($item['price']) ?></td>
            <td>Rp<?= number_format($subtotal) ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>

      <?php
      $tax = $total * 0.11;
      $grandTotal = $total + $tax;
      ?>
      <p><strong>Total:</strong> Rp<?= number_format($total) ?></p>
      <p><strong>Pajak (11%):</strong> Rp<?= number_format($tax) ?></p>
      <p><strong>Total Keseluruhan:</strong> Rp<?= number_format($grandTotal) ?></p>

      <div class="mt-4">
        <?php if ($order['status'] === 'pending'): ?>
          <div class="alert alert-warning">Menunggu Disetujui Penjual.</div>

        <?php elseif ($order['status'] === 'approved'): ?>
          <a href="cancel_order.php?id=<?= $order['id'] ?>" 
          class="btn btn-danger" onclick="return 
          confirm('Yakin ingin membatalkan pesanan ini?')">Batalkan Pesanan
        </a>

        <?php elseif ($order['status'] === 'shipped'): ?>
          <a href="complete_order.php?id=<?= $order['id'] ?>" 
          class="btn btn-outline-primary"
          onclick="return confirm('Yakin ingin menandai pesanan ini sebagai selesai?')">
          Pesanan Selesai
        </a>

        <?php elseif ($order['status'] === 'completed'): ?>
          <a href="feedback.php?order_id=<?= $order['id'] ?>" class="btn btn-warning">Beri Feedback</a>

        <?php elseif ($order['status'] === 'cancelled'): ?>
          <div class="alert alert-danger">Pesanan ini telah dibatalkan.</div>
        <?php endif; ?>
      </div>
      <a href="export_invoice_pdf.php?id=<?= $orderId ?>" class="btn btn-primary mt-3">Export Invoice</a>
    </div>
  </div>
  
</body>
</html>
