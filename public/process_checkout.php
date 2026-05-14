<?php 
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
  echo "<script>alert('Keranjang kosong.'); window.location.href='checkout.php';</script>";
  exit();
}

// Ambil data dari form
$total_amount  = $_POST['total_amount'] ?? 0;
$bank_name     = $_POST['bank_name'] ?? '';
$billing_type  = $_POST['billing_type'] ?? '';


if (empty($bank_name) || empty($billing_type)) {
  echo "<script>alert('Mohon lengkapi data pembayaran.'); window.location.href='checkout.php';</script>";
  exit();
}

// Simpan ke tabel orders
$order_date   = date('Y-m-d H:i:s');
$status       = 'pending';
$pdf_invoice  = null;

$stmt = $conn->prepare("
  INSERT INTO orders 
  (user_id, order_date, status, total_amount, pdf_invoice, bank_name, billing_type) 
  VALUES (?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param("issdsss", 
  $user_id, 
  $order_date, 
  $status, 
  $total_amount,   
  $pdf_invoice,    
  $bank_name,      
  $billing_type    
);



$stmt->bind_param("issssss", 
  $user_id, $order_date, $status, $total_amount,  $pdf_invoice, $bank_name, $billing_type 
);

if ($stmt->execute()) {
  $order_id = $stmt->insert_id;

  // Simpan detail pesanan ke tabel order_items
  foreach ($cart as $product_id => $qty) {
    $product_stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
    $product_stmt->bind_param("i", $product_id);
    $product_stmt->execute();
    $product = $product_stmt->get_result()->fetch_assoc();

    if ($product) {
      $subtotal = $product['price'] * $qty;
      $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, subtotal) VALUES (?, ?, ?, ?)");
      $item_stmt->bind_param("iiid", $order_id, $product_id, $qty, $subtotal);
      $item_stmt->execute();
      $item_stmt->close();
    }

    $product_stmt->close();
    }

  // Hapus keranjang dari database
  $stmt = $conn->prepare("DELETE FROM carts WHERE user_id = ?");
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $stmt->close();

  // Hapus keranjang dari session
  unset($_SESSION['cart']);

  $conn->close();

  // Redirect ke invoice
  header("Location: invoice.php?id=$order_id");
  exit();

} else {
  echo "<script>alert('Terjadi kesalahan saat menyimpan pesanan.'); window.location.href='checkout.php';</script>";
  $stmt->close();
  $conn->close();
}


?>
