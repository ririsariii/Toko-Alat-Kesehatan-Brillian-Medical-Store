<?php
session_start();
$page = 'dashboard';
include_once '../config/db.php';
include 'admin_header.php';


// Proteksi role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  echo "Akses ditolak.";
  exit();
}

// Query total customer
$q_customers = $conn->query("SELECT COUNT(*) AS total_customers FROM users WHERE role = 'customer'");
$total_customers = $q_customers->fetch_assoc()['total_customers'];

// Total Produk Terjual (SUM dari order_items.quantity)
$sql_total_produk = "
  SELECT SUM(oi.quantity) as total_produk 
  FROM order_items oi
  JOIN orders o ON o.id = oi.order_id
  WHERE o.status = 'completed' AND o.deleted_at IS NULL
";
$result_produk = $conn->query($sql_total_produk);
$total_orders = 0;
if ($row = $result_produk->fetch_assoc()) {
    $total_orders = $row['total_produk'] ?? 0;
}

// Total Penjualan (SUM dari orders.total_amount)
$sql_total_income = "
  SELECT SUM(total_amount) as total_income 
  FROM orders 
  WHERE status = 'completed' AND deleted_at IS NULL
";
$result_income = $conn->query($sql_total_income);
$total_income = 0;
if ($row = $result_income->fetch_assoc()) {
    $total_income = $row['total_income'] ?? 0;
}

// Produk Terlaris
$q_popular = $conn->query("
  SELECT p.name, SUM(oi.quantity) as total_sold 
  FROM order_items oi
  JOIN products p ON p.id = oi.product_id
  JOIN orders o ON o.id = oi.order_id
  WHERE o.status = 'completed' AND o.deleted_at IS NULL
  GROUP BY p.id
  ORDER BY total_sold DESC
  LIMIT 5
");

// Daftar user
$q_users = $conn->query("SELECT username, email, created_at FROM users ORDER BY created_at DESC LIMIT 5");

// Data grafik pendapatan bulanan
$monthly_data = [];
$q_chart = $conn->query("
  SELECT DATE_FORMAT(order_date, '%Y-%m') AS month, SUM(total_amount) AS total 
  FROM orders 
  WHERE status = 'completed' AND deleted_at IS NULL
  GROUP BY month
  ORDER BY month ASC
");
while ($row = $q_chart->fetch_assoc()) {
  $monthly_data[] = $row;
}

// Data pie chart status pesanan
$q_pie = $conn->query("
  SELECT status, COUNT(*) AS total 
  FROM orders 
  WHERE deleted_at IS NULL
  GROUP BY status
");
$pie_data = [];
while ($row = $q_pie->fetch_assoc()) {
  $pie_data[$row['status']] = $row['total'];
}


?>

<!-- Main Content -->
<div class="container-fluid">
  <h1 class="h3 mb-4 text-gray-800">Dashboard Admin</h1>

  <div class="row">
    <!-- Card Total Customer -->
    <div class="col-xl-4 col-md-6 mb-4">
      <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body">
          <div class="text-xs font-weight-bold text-uppercase mb-1">Total Customer</div>
          <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_customers ?></div>
        </div>
      </div>
    </div>

   <!-- Card Total Produk Terjual -->
<div class="col-xl-4 col-md-6 mb-4">
  <div class="card border-left-success shadow h-100 py-2">
    <div class="card-body">
      <div class="text-xs font-weight-bold text-uppercase mb-1">Total Produk Terjual</div>
      <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($total_orders) ?> pcs</div>
    </div>
  </div>
</div>

<!-- Card Total Penjualan -->
<div class="col-xl-4 col-md-6 mb-4">
  <div class="card border-left-info shadow h-100 py-2">
    <div class="card-body">
      <div class="text-xs font-weight-bold text-uppercase mb-1">Total Penjualan (Rp)</div>
      <div class="h5 mb-0 font-weight-bold text-gray-800">Rp<?= number_format($total_income, 0, ',', '.') ?></div>
    </div>
  </div>
</div>

<!-- Produk Terlaris dan User Terbaru -->
<div class="row">
  <!-- Produk Terlaris -->
  <div class="col-md-6 mb-4">
    <div class="card shadow h-100">
      <div class="card-header font-weight-bold bg-primary text-white">Produk Terlaris</div>
      <div class="card-body">
        <ul class="list-group list-group-flush">
          <?php while($row = $q_popular->fetch_assoc()): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center w-100">
              <?= htmlspecialchars($row['name']) ?>
              <span class="badge bg-success text-white"><?= $row['total_sold'] ?> pcs</span>
            </li>
          <?php endwhile; ?>
        </ul>
      </div>
    </div>
  </div>

  <!-- Pengguna Terbaru -->
<div class="col-md-6 mb-4">
  <div class="card shadow h-100">
    <div class="card-header font-weight-bold bg-info text-white">Pengguna Terbaru</div>
    <div class="card-body p-0">
      <ul class="list-group list-group-flush">
        <?php while($row = $q_users->fetch_assoc()): ?>
          <li class="list-group-item d-flex flex-column justify-content-between w-100">
            <strong><?= htmlspecialchars($row['username']) ?></strong>
            <small class="text-muted"><?= htmlspecialchars($row['email']) ?> - <?= date('d M Y', strtotime($row['created_at'])) ?></small>
          </li>
        <?php endwhile; ?>
      </ul>
    </div>
  </div>
</div>

<!-- Grafik Pendapatan Bulanan dan Pie Chart -->

  <!-- Grafik Pendapatan Bulanan -->
  <div class="col-lg-6 mb-4">
    <div class="card shadow h-100">
      <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white font-weight-bold">
        <span>Grafik Pendapatan Bulanan</span>
        <select class="form-select form-select-sm w-auto bg-light text-dark border-0" id="filterYear">
          <?php
            $currentYear = date('Y');
            for ($i = $currentYear; $i >= $currentYear - 5; $i--) {
              echo "<option value='$i'>$i</option>";
            }
          ?>
        </select>
      </div>
      <div class="card-body">
        <canvas id="incomeChart" height="200"></canvas>
      </div>
    </div>
  </div>

 <!-- Diagram Status Pesanan -->
<div class="col-lg-6 mb-4">
  <div class="card shadow h-100">
    <div class="card-header bg-info text-white font-weight-bold">
      Diagram Status Pesanan
    </div>
    <div class="card-body d-flex flex-column align-items-center">
      <!-- Canvas pie chart yang dikecilkan -->
      <canvas id="statusChart" style="max-width: 250px; max-height: 250px;"></canvas>
      
      <!-- Badge status -->
      <div class="mt-3 d-flex justify-content-around w-100">
        <span class="badge bg-secondary text-light">Pending</span>
        <span class="badge bg-primary text-light">Approved</span>
        <span class="badge bg-warning text-light">Shipped</span>
        <span class="badge bg-success text-light">Completed</span>
        <span class="badge bg-danger text-light">Cancelled</span>
      </div>
    </div>
  </div>
</div>


<?php include 'admin_footer.php'; ?>