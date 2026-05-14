<?php
session_start();
include 'head.php'; 
include 'navbar.php';
include_once '../config/db.php';

// Ambil kategori dari URL
$selectedCategoryId = isset($_GET['category_id']) ? (int) $_GET['category_id'] : null;

$categoryName = null;
if ($selectedCategoryId) {
    $result = $conn->prepare("SELECT name FROM categories WHERE id = ?");
    $result->bind_param("i", $selectedCategoryId);
    $result->execute();
    $result->bind_result($categoryName);
    $result->fetch();
    $result->close();
}

// Query produk
if ($selectedCategoryId) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category_id = ? AND deleted_at IS NULL");
    $stmt->bind_param("i", $selectedCategoryId);
    $stmt->execute();
    $query = $stmt->get_result();
} else {
    $query = $conn->query("SELECT * FROM products WHERE deleted_at IS NULL");
}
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
  .text-yellow {
  color: #ffeb5b;
}
  </style>
</head>
  
<body>
  <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
      <defs>
        <symbol xmlns="http://www.w3.org/2000/svg" id="link" viewBox="0 0 24 24">
          <path fill="currentColor" d="M12 19a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm5 0a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm0-4a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm-5 0a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm7-12h-1V2a1 1 0 0 0-2 0v1H8V2a1 1 0 0 0-2 0v1H5a3 3 0 0 0-3 3v14a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V6a3 3 0 0 0-3-3Zm1 17a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-9h16Zm0-11H4V6a1 1 0 0 1 1-1h1v1a1 1 0 0 0 2 0V5h8v1a1 1 0 0 0 2 0V5h1a1 1 0 0 1 1 1ZM7 15a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm0 4a1 1 0 1 0-1-1a1 1 0 0 0 1 1Z"/>
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="arrow-right" viewBox="0 0 24 24">
          <path fill="currentColor" d="M17.92 11.62a1 1 0 0 0-.21-.33l-5-5a1 1 0 0 0-1.42 1.42l3.3 3.29H7a1 1 0 0 0 0 2h7.59l-3.3 3.29a1 1 0 0 0 0 1.42a1 1 0 0 0 1.42 0l5-5a1 1 0 0 0 .21-.33a1 1 0 0 0 0-.76Z"/>
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="category" viewBox="0 0 24 24">
          <path fill="currentColor" d="M19 5.5h-6.28l-.32-1a3 3 0 0 0-2.84-2H5a3 3 0 0 0-3 3v13a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3v-10a3 3 0 0 0-3-3Zm1 13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-13a1 1 0 0 1 1-1h4.56a1 1 0 0 1 .95.68l.54 1.64a1 1 0 0 0 .95.68h7a1 1 0 0 1 1 1Z"/>
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="calendar" viewBox="0 0 24 24">
          <path fill="currentColor" d="M19 4h-2V3a1 1 0 0 0-2 0v1H9V3a1 1 0 0 0-2 0v1H5a3 3 0 0 0-3 3v12a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3Zm1 15a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-7h16Zm0-9H4V7a1 1 0 0 1 1-1h2v1a1 1 0 0 0 2 0V6h6v1a1 1 0 0 0 2 0V6h2a1 1 0 0 1 1 1Z"/>
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="plus" viewBox="0 0 24 24">
          <path fill="currentColor" d="M19 11h-6V5a1 1 0 0 0-2 0v6H5a1 1 0 0 0 0 2h6v6a1 1 0 0 0 2 0v-6h6a1 1 0 0 0 0-2Z"/>
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="minus" viewBox="0 0 24 24">
          <path fill="currentColor" d="M19 11H5a1 1 0 0 0 0 2h14a1 1 0 0 0 0-2Z"/>
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="cart" viewBox="0 0 24 24">
          <path fill="currentColor" d="M8.5 19a1.5 1.5 0 1 0 1.5 1.5A1.5 1.5 0 0 0 8.5 19ZM19 16H7a1 1 0 0 1 0-2h8.491a3.013 3.013 0 0 0 2.885-2.176l1.585-5.55A1 1 0 0 0 19 5H6.74a3.007 3.007 0 0 0-2.82-2H3a1 1 0 0 0 0 2h.921a1.005 1.005 0 0 1 .962.725l.155.545v.005l1.641 5.742A3 3 0 0 0 7 18h12a1 1 0 0 0 0-2Zm-1.326-9l-1.22 4.274a1.005 1.005 0 0 1-.963.726H8.754l-.255-.892L7.326 7ZM16.5 19a1.5 1.5 0 1 0 1.5 1.5a1.5 1.5 0 0 0-1.5-1.5Z"/>
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="check" viewBox="0 0 24 24">
          <path fill="currentColor" d="M18.71 7.21a1 1 0 0 0-1.42 0l-7.45 7.46l-3.13-3.14A1 1 0 1 0 5.29 13l3.84 3.84a1 1 0 0 0 1.42 0l8.16-8.16a1 1 0 0 0 0-1.47Z"/>
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="trash" viewBox="0 0 24 24">
          <path fill="currentColor" d="M10 18a1 1 0 0 0 1-1v-6a1 1 0 0 0-2 0v6a1 1 0 0 0 1 1ZM20 6h-4V5a3 3 0 0 0-3-3h-2a3 3 0 0 0-3 3v1H4a1 1 0 0 0 0 2h1v11a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V8h1a1 1 0 0 0 0-2ZM10 5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v1h-4Zm7 14a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1V8h10Zm-3-1a1 1 0 0 0 1-1v-6a1 1 0 0 0-2 0v6a1 1 0 0 0 1 1Z"/>
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="search" viewBox="0 0 24 24">
          <path fill="currentColor" d="M21.71 20.29L18 16.61A9 9 0 1 0 16.61 18l3.68 3.68a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.39ZM11 18a7 7 0 1 1 7-7a7 7 0 0 1-7 7Z"/>
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="user" viewBox="0 0 24 24">
          <path fill="currentColor" d="M15.71 12.71a6 6 0 1 0-7.42 0a10 10 0 0 0-6.22 8.18a1 1 0 0 0 2 .22a8 8 0 0 1 15.9 0a1 1 0 0 0 1 .89h.11a1 1 0 0 0 .88-1.1a10 10 0 0 0-6.25-8.19ZM12 12a4 4 0 1 1 4-4a4 4 0 0 1-4 4Z"/>
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="close" viewBox="0 0 15 15">
          <path fill="currentColor" d="M7.953 3.788a.5.5 0 0 0-.906 0L6.08 5.85l-2.154.33a.5.5 0 0 0-.283.843l1.574 1.613l-.373 2.284a.5.5 0 0 0 .736.518l1.92-1.063l1.921 1.063a.5.5 0 0 0 .736-.519l-.373-2.283l1.574-1.613a.5.5 0 0 0-.283-.844L8.921 5.85l-.968-2.062Z"/>
        </symbol>
        <symbol id="logout" viewBox="0 0 24 24">
          <path fill="currentColor" d="M16 13v-2H7V8l-5 4l5 4v-3zM20 3h-8a2 2 0 0 0-2 2v4h2V5h8v14h-8v-4h-2v4a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2z"/>
        </symbol>
        <symbol id="history" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path fill="currentColor" d="M13 3a9 9 0 1 0 9 9h-2a7 7 0 1 1-7-7V3zm1 5v5h4v-2h-2V8h-2z"/>
        </symbol>
        <symbol id="store" viewBox="0 0 24 24">
  <path fill="currentColor" d="M4 4h16v4h2v2l-2 2v8a2 2 0 0 1-2 2h-3v-6H9v6H6a2 2 0 0 1-2-2v-8L2 10V8h2V4Zm2 6v10h3v-6h6v6h3V10l2-2H4l2 2Zm12-4V6H6v2h12Z"/>
</symbol>

      </defs>
    </svg>
    
  <!-- Kategori Produk -->
  <section class="py-3 overflow-hidden">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="section-header d-flex flex-wrap justify-content-between mb-2">
              <h2 class="section-title">Category</h2>
              <div class="d-flex align-items-center">
                <a href="index.php" class="btn-link text-decoration-none">View All Categories  </a>

                <div class="swiper-buttons">
                  <button class="swiper-prev category-carousel-prev btn btn-yellow">❮</button>
                  <button class="swiper-next category-carousel-next btn btn-yellow">❯</button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
        <!-- pilihan kategori -->
            <div class="category-carousel swiper">
              <div class="swiper-wrapper">
                <a href="index.php?category_id=1" class="nav-link category-item swiper-slide">
                  <img src="../assets/img/kategori_1.png" alt="Category Thumbnail" style="width: 100px;">
                  <h3 class="category-title">Alat Medis Diagnostik</h3>
                </a>
                <a href="index.php?category_id=2" class="nav-link category-item swiper-slide">
                  <img src="../assets/img/kategori_2.png" alt="Category Thumbnail" style="width: 100px;">
                  <h3 class="category-title">Alat Terapi dan Rehabilitasi</h3>
                </a>
                <a href="index.php?category_id=3" class="nav-link category-item swiper-slide">
                  <img src="../assets/img/kategori_3.png" alt="Category Thumbnail" style="width: 100px;">
                  <h3 class="category-title">Alat Pelindung Diri (APD)</h3>
                </a>
                <a href="index.php?category_id=4" class="nav-link category-item swiper-slide">
                  <img src="../assets/img/kategori_4.png" alt="Category Thumbnail" style="width: 100px;">
                  <h3 class="category-title">Alat Laboratorium</h3>
                </a>
                <a href="index.php?category_id=5" class="nav-link category-item swiper-slide">
                 <img src="../assets/img/kategori_5.png" alt="Category Thumbnail" style="width: 100px;">
                  <h3 class="category-title">Peralatan Rumah Sakit</h3>
                </a>
                <a href="index.php?category_id=6" class="nav-link category-item swiper-slide">
                  <img src="../assets/img/kategori_6.png" alt="Category Thumbnail" style="width: 100px;">
                  <h3 class="category-title">Perawatan Luka & P3K</h3>
                </a>
                <a href="index.php?category_id=7" class="nav-link category-item swiper-slide">
                  <img src="../assets/img/kategori_7.png" alt="Category Thumbnail" style="width: 100px;">
                  <h3 class="category-title">Alat Kesehatan Ibu & Anak</h3>
                </a>
                <a href="index.php?category_id=8" class="nav-link category-item swiper-slide">
                  <img src="../assets/img/kategori_8.png" alt="Category Thumbnail" style="width: 100px;">
                  <h3 class="category-title">Alat Sterilisasi & Disinfeksi</h3>
                </a>
                <a href="index.php?category_id=9" class="nav-link category-item swiper-slide">
                  <img src="../assets/img/kategori_9.png" alt="Category Thumbnail" style="width: 100px;">
                  <h3 class="category-title">Suplemen Kesehatan</h3>
                </a>
                <a href="index.php?category_id=10" class="nav-link category-item swiper-slide">
                  <img src="../assets/img/kategori_10.png" alt="Category Thumbnail" style="width: 100px;">
                  <h3 class="category-title">Alat Kesehatan Umum</h3>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

  <!-- Produk -->
  <section class="py-1">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="bootstrap-tabs product-tabs">
            <div class="tabs-header d-flex justify-content-between border-bottom my-1">
              <h3>All Products<?= $categoryName ? " - Kategori: " . htmlspecialchars($categoryName) : '' ?></h3>
            </div>
            <div class="product-grid row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5">
              <?php while ($row = $query->fetch_assoc()): ?>
              <div class="col mb-4">
                <div class="product-item card h-100 p-3">
                  <figure>
                    <a href="detail.php?id=<?= $row['id'] ?>">
                      <img src="../uploads/<?= htmlspecialchars($row['image']) ?>" class="img-fluid" alt="Product Image">
                    </a>
                  </figure>
                  <h5><?= htmlspecialchars($row['name']) ?></h5>
                  <span class="qty">Stok: <?= $row['stock'] ?></span><br>
                  <span class="price">Rp<?= number_format($row['price']) ?></span>
                  <div class="mt-3 d-flex align-items-center justify-content-between">
                    <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-outline-secondary rounded-pill btn-sm">View Detail</a>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'customer'): ?>
                      <a href="cart.php?add=<?= $row['id'] ?>" class="btn btn-primary rounded-pill btn-sm px-4">+ Buy</a>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
              <?php endwhile; ?>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>
  <?php if (!isset($_SESSION['user_id'])): ?>
<section class="py-5">
  <div class="container-fluid">
    <div class="bg-secondary py-5 my-5 rounded-5" style="background: url('../assets/img/bg_guestbook.png') no-repeat;">
      <div class="container my-5">
        <div class="row">
          <div class="col-md-6 p-5">
            <div class="section-header">
              <h2 class="section-title display-4">Leave a <span class="text-yellow">Message</span> for Us</h2>
            </div>
            <p>We'd love to hear from you. Please fill out the form below to submit your comments or questions.</p>
          </div>
          <div class="col-md-6 p-5">
            <form method="POST">
              <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" class="form-control form-control-lg" name="name" id="name" placeholder="Your Name" required>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control form-control-lg" name="email" id="email" placeholder="email@example.com" required>
              </div>
              <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control form-control-lg" name="message" id="message" rows="4" placeholder="Leave your message here..." required></textarea>
              </div>
              <input type="hidden" name="guest_submit" value="1">
              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-dark btn-lg">Submit Message</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>


  <?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guest_submit'])) {
  // Hanya izinkan pengunjung yang belum login
  if (!isset($_SESSION['user_id'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if ($name && $email && $message) {
      $stmt = $conn->prepare("INSERT INTO guest_book (name, email, message) VALUES (?, ?, ?)");
      $stmt->bind_param("sss", $name, $email, $message);
      $stmt->execute();
      $stmt->close();
      echo "<script>alert('Terima kasih telah meninggalkan pesan!');</script>";
    } else {
      echo "<script>alert('Semua field wajib diisi!');</script>";
    }
  } else {
    echo "<script>alert('Fitur ini hanya untuk pengunjung. Login tidak dapat mengisi guest book.');</script>";
  }
}
?>


</body>
</html>
<?php include 'footer.php'; ?>

