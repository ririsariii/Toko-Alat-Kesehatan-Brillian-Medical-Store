<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: ../public/login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="templates/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
  <link href="templates/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,700" rel="stylesheet">
  <link href="templates/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">

<div id="wrapper">
  <!-- Sidebar -->
  <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php">
      <div class="sidebar-brand-icon"><i class="fas fa-user-shield"></i></div>
      <div class="sidebar-brand-text mx-2">Admin Panel</div>
    </a>

    <hr class="sidebar-divider my-0">
    <li class="nav-item <?= ($page == 'dashboard') ? 'active' : '' ?>">
  <a class="nav-link" href="dashboard.php">
    <i class="fas fa-fw fa-tachometer-alt"></i>
    <span> Dashboard</span>
  </a>
</li>

<li class="nav-item <?= ($page == 'products') ? 'active' : '' ?>">
  <a class="nav-link" href="manage_products.php">
    <i class="fas fa-fw fa-box"></i>
    <span> Manage Products</span>
  </a>
</li>

<li class="nav-item <?= ($page == 'orders') ? 'active' : '' ?>">
  <a class="nav-link" href="manage_orders.php">
    <i class="fas fa-clipboard-list"></i>
    <span> Manage Orders</span>
  </a>
</li>

<li class="nav-item <?= ($page == 'users') ? 'active' : '' ?>">
  <a class="nav-link" href="manage_users.php">
    <i class="fas fa-fw fa-users-cog"></i>
    <span> Manage Users</span>
  </a>
</li>

<li class="nav-item <?= ($page == 'income_report') ? 'active' : '' ?>">
  <a class="nav-link" href="income_report.php">
    <i class="fas fa-chart-line"></i>
    <span> Income Report</span>
  </a>
</li>

<!-- Feedback -->
<li class="nav-item <?= ($page == 'feedback') ? 'active' : '' ?>">
  <a class="nav-link" href="customer_feedback.php">
    <i class="fas fa-comment-dots"></i>
    <span> Customer Feedback</span>
  </a>
</li>

<!-- Guest Book -->
<li class="nav-item <?= ($page == 'guestbook') ? 'active' : '' ?>">
  <a class="nav-link" href="guestbook.php">
    <i class="fas fa-book-open"></i>
    <span> Guest Book</span>
  </a>
</li>
<hr class="sidebar-divider d-none d-md-block">
<!-- Vendor Request -->
<li class="nav-item <?= ($page == 'vendor_request') ? 'active' : '' ?>">
  <a class="nav-link" href="admin_vendor_request.php">
    <i class="fas fa-store "></i>
    <span> Vendor Request</span>
  </a>
</li>

<hr class="sidebar-divider d-none d-md-block">

<li class="nav-item <?= ($page == 'trash_products') ? 'active' : '' ?>">
  <a class="nav-link" href="trash_products.php">
    <i class="fas fa-trash-alt "></i>
    <span> Trash Product</span>
  </a>
</li>
<li class="nav-item <?= ($page == 'trash_users') ? 'active' : '' ?>">
  <a class="nav-link" href="trash_users.php">
    <i class="fas fa-user-slash"></i>
    <span>Trash User</span>
  </a>
</li>
<li class="nav-item <?= ($page == 'trash_orders') ? 'active' : '' ?>">
  <a class="nav-link" href="trash_orders.php">
    <i class="fas fa-receipt"></i>
    <span>Trash Orders</span>
  </a>
</li>
<hr class="sidebar-divider d-none d-md-block">

<!-- Logout -->
<li class="nav-item">
  <a class="nav-link text-danger" href="../logout.php" onclick="return confirm('Yakin ingin keluar dari halaman ini?')">
  <i class="fas fa-sign-out-alt fa-sm fa-fw me-2"></i>
  <span>Logout</span>
</a>
</li>

  </ul>

  <!-- Content Wrapper -->
  <div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
      <!-- Topbar -->
      <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
        <span class="font-weight-bold">Selamat Datang, <?= htmlspecialchars($_SESSION['username']) ?>!</span>
      </nav>
      
      <!-- End of Topbar -->
