<?php
session_start();
require '../config/db.php';

if (!isset($_GET['id'])) {
    echo "ID tidak valid";
    exit();
}

$orderId = intval($_GET['id']);

// Ambil data order dan user
$query = $conn->prepare("
    SELECT 
        o.*, 
        u.username, u.email, u.contact_no, u.paypal_id, u.address, u.city
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ?
");

$query->bind_param("i", $orderId);
$query->execute();
$order = $query->get_result()->fetch_assoc();

if (!$order) {
    echo "Pesanan tidak ditemukan";
    exit();
}

// Ambil item pesanan
$stmt = $conn->prepare("
  SELECT p.id AS product_id, p.name, oi.quantity, oi.subtotal 
  FROM order_items oi 
  JOIN products p ON oi.product_id = p.id 
  WHERE oi.order_id = ?
");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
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
    <link rel="stylesheet" href="templates/style.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&family=Open+Sans:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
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
<body class="container my-4">
  <h2>INVOICE #<?= $orderId ?></h2>
<div class="row mb-4">
  <div class="col-md-6">
  <div class="mb-3">
    <p><strong>User ID:</strong> <?= htmlspecialchars($order['user_id']) ?></p>
    <p><strong>Nama:</strong> <?= htmlspecialchars($order['username']) ?></p>
    <p><strong>Alamat:</strong> <?= htmlspecialchars($order['address'] ?? '-') ?></p>
    <p><strong>No. HP:</strong> <?= htmlspecialchars($order['contact_no'] ?? '-') ?></p>
  </div>
  </div>
  <div class="col-md-6">
    <p><strong>Tanggal:</strong> <?= date('d M Y, H:i', strtotime($order['order_date'])) ?></p>
    <p><strong>ID Paypal:</strong> <?= htmlspecialchars($order['paypal_id'] ?? '-') ?></p>
    <p><strong>Nama Bank:</strong> <?= htmlspecialchars($order['bank_name']) ?></p>
    <p><strong>Cara Bayar:</strong> <?= htmlspecialchars($order['billing_type']) ?></p>
  </div>
  </div>
  <table class="table table-bordered mt-3">
    <thead class="table-light">
      <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>ID Produk</th>
        <th>Jumlah</th>
        <th>Harga Satuan</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php 
        $grandTotal = 0; 
        $no = 1; 
        foreach ($items as $item): 
          $unit_price = $item['subtotal'] / $item['quantity'];
          $grandTotal += $item['subtotal'];
      ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($item['name']) ?></td>
        <td><?= $item['product_id'] ?></td>
        <td><?= $item['quantity'] ?></td>
        <td>Rp<?= number_format($unit_price) ?></td>
        <td>Rp<?= number_format($item['subtotal']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <?php 
    $pajak = 0.11 * $grandTotal;
    $totalFinal = $grandTotal + $pajak;
  ?>

  <div class="text-end mt-4">
    
    <p><strong>Total:</strong> Rp<?= number_format($grandTotal) ?></p>
    <p><strong>Pajak (11%):</strong> Rp<?= number_format($pajak) ?></p>
    <p><strong>Total Akhir:</strong> <span class="text-success">Rp<?= number_format($totalFinal) ?></span></p>
  </div>

  <a href="export_invoice_pdf.php?id=<?= $orderId ?>" class="btn btn-primary mt-3">Export PDF</a>
  <a href="index.php" class="btn btn-outline-primary mt-3">Back Home</a>
</body>

</html>
