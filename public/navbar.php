<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Optional fallback kalau dipanggil langsung
}
$isCustomer = isset($_SESSION['role']) && $_SESSION['role'] === 'customer';
$isVendor = isset($_SESSION['role']) && $_SESSION['role'] === 'vendor';
$isVendorActive = isset($_SESSION['is_vendor_active']) && $_SESSION['is_vendor_active'] == 1;

?>


<header>
  <div class="container-fluid">
  <div class="row align-items-center py-2 border-bottom">
    
    <!-- Logo dan Welcome -->
<div class="col-6 col-md-3 col-lg-2 d-flex align-items-center">
  <a href="index.php" class="d-inline-block me-2">
    <img src="../assets/img/logo_brillian.png" alt="logo" style="width: 120px;" class="img-fluid">
  </a>
  
  <?php if (isset($_SESSION['username'])): ?>
    <span class="d-none d-md-inline fw-semibold small text-dark">Welcome, <?= htmlspecialchars($_SESSION['username']) ?></span>
  <?php endif; ?>
</div>


<!-- search -->
<div class="col-sm-12 offset-sm-2 offset-md-0 col-lg-7 d-none d-lg-block">
  <div class="search-bar row bg-light p-2 my-2 rounded-4 ms-5">
    <form id="search-form" class="d-flex" action="search.php" method="GET">
      <div class="col-11">
        <input type="text" class="form-control border-0 bg-transparent" placeholder="Search products" name="q" required />
      </div>
      <div class="col-1 d-flex align-items-center justify-content-center">
        <button type="submit" class="btn p-0 border-0 bg-transparent">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
            <path fill="currentColor" d="M21.71 20.29L18 16.61A9 9 0 1 0 16.61 18l3.68 3.68a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.39ZM11 18a7 7 0 1 1 7-7a7 7 0 0 1-7 7Z"/>
          </svg>
        </button>
      </div>
    </form>
  </div>
</div>


<!-- Right Menu -->
<div class="col-6 col-md-3 col-lg-3 d-flex justify-content-end align-items-center gap-2">
  <ul class="d-flex list-unstyled m-0 align-items-center gap-3">

    <?php if ($isVendor): ?>
      <!-- Kelola Toko -->
      <li>
        <a href="<?= $isVendorActive ? 'vendor_dashboard.php' : 'vendor_dashboard.php' ?>" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-2" title="Kelola Toko">
          <svg width="16" height="16" viewBox="0 0 24 24"><use xlink:href="#store"></use></svg>
          Kelola Toko
        </a>
      </li>
      <!-- Logout -->
      <li>
        <a href="../logout.php" class="rounded-circle bg-light p-2 d-inline-flex" title="Logout"
           onclick="return confirm('Yakin ingin keluar dari halaman ini?')">
          <svg width="24" height="24" viewBox="0 0 24 24">
            <use xlink:href="#logout"></use>
          </svg>
        </a>
      </li>

    <?php elseif ($isCustomer): ?>
      <!-- Customer menu (history, profile, cart, logout) -->
      <li>
        <a href="history.php" class="rounded-circle bg-light p-2 d-inline-flex" title="History">
          <svg width="24" height="24"><use xlink:href="#history"></use></svg>
        </a>
      </li>
      <li>
        <a href="profile.php" class="rounded-circle bg-light p-2 d-inline-flex" title="Profile">
          <svg width="24" height="24"><use xlink:href="#user"></use></svg>
        </a>
      </li>
      <li>
        <a href="cart.php" class="rounded-circle bg-light p-2 d-inline-flex" title="Cart">
          <svg width="24" height="24"><use xlink:href="#cart"></use></svg>
        </a>
      </li>
      <li>
        <a href="../logout.php" class="rounded-circle bg-light p-2 d-inline-flex" title="Logout"
           onclick="return confirm('Yakin ingin keluar dari halaman ini?')">
          <svg width="24" height="24" viewBox="0 0 24 24">
            <use xlink:href="#logout"></use>
          </svg>
        </a>
      </li>

    <?php else: ?>
      <!-- Belum login -->
      <li>
        <a href="login.php" class="btn btn-sm btn-primary d-flex align-items-center gap-2 ms-auto">
          <svg width="16" height="16" viewBox="0 0 24 24">
            <use xlink:href="#user"></use>
          </svg>
          Login
        </a>
      </li>
    <?php endif; ?>
    
  </ul>
</div>


  </div>
</div>

</header>
