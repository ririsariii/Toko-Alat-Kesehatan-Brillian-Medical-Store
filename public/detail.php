<?php
session_start();
include_once '../config/db.php';

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
  echo "Produk tidak ditemukan.";
  exit();
}

$isCustomer = isset($_SESSION['role']) && $_SESSION['role'] === 'customer';
?>

<?php include 'head.php'; ?>
<?php include 'navbar.php'; ?>

<section class="py-5">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-md-10 col-lg-8">
        <div class="card p-4 shadow rounded-4">
          <div class="row">
            <!-- Gambar Produk -->
            <div class="col-md-5 text-center">
              <?php if ($product['image']): ?>
                <img src="../uploads/<?= htmlspecialchars($product['image']) ?>" class="img-fluid rounded-3" alt="Product Image">
              <?php else: ?>
                <img src="https://via.placeholder.com/300x300?text=No+Image" class="img-fluid rounded-3" alt="No Image">
              <?php endif; ?>
            </div>

            <!-- Detail Produk -->
            <div class="col-md-7 mt-4 mt-md-0">
              <h3 class="mb-3"><?= htmlspecialchars($product['name']) ?></h3>
              <p class="text-muted mb-1"><strong>Kategori:</strong> <?= htmlspecialchars($product['category_name']) ?></p>
              <p class="text-muted mb-1"><strong>Stok:</strong> <?= $product['stock'] ?></p>
              <p class="fs-4 text-primary"><strong>Rp<?= number_format($product['price']) ?></strong></p>
              <p class="mt-3"><strong>Deskripsi:</strong><br><?= nl2br(htmlspecialchars($product['description'])) ?></p>

              <?php if ($isCustomer): ?>
  <form action="cart.php" method="POST" class="mt-3">
    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

    <div class="d-flex align-items-center justify-content-start gap-3">
      <!-- Quantity Selector -->
      <div class="input-group product-qty" style="max-width: 160px;">
        <button type="button" class="quantity-left-minus btn btn-danger btn-number" data-type="minus">
          <svg width="16" height="16"><use xlink:href="#minus"></use></svg>
        </button>
        <input type="text" id="quantity" name="quantity" class="form-control text-center input-number" value="1" min="1" max="<?= $product['stock'] ?>">
        <button type="button" class="quantity-right-plus btn btn-success btn-number" data-type="plus">
          <svg width="16" height="16"><use xlink:href="#plus"></use></svg>
        </button>
      </div>

      <!-- Add to Cart Button -->
      <button type="submit" class="btn btn-purple d-flex align-items-center gap-2">
        <svg width="20" height="20"><use xlink:href="#cart"></use>
      </svg>
        Add to Cart
      </button>
    </div>
  </form>
<?php endif; ?>

              <div class="mt-4">
                <a href="index.php" class="btn btn-outline-secondary">← Back to Products</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
  document.querySelector('.quantity-left-minus').addEventListener('click', function(e) {
    e.preventDefault();
    const input = document.getElementById('quantity');
    let value = parseInt(input.value);
    const min = parseInt(input.min) || 1;
    if (value > min) input.value = value - 1;
  });

  document.querySelector('.quantity-right-plus').addEventListener('click', function(e) {
    e.preventDefault();
    const input = document.getElementById('quantity');
    let value = parseInt(input.value);
    const max = parseInt(input.max) || 99;
    if (value < max) input.value = value + 1;
  });
</script>



<?php include 'footer.php'; ?>
