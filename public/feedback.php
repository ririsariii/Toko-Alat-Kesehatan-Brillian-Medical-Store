<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
  die("Akses hanya untuk customer.");
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $rating = (int)$_POST['rating'];
  $message = trim($_POST['message']);
  $userId = $_SESSION['user_id'];

  if ($rating < 1 || $rating > 5 || empty($message)) {
    $error = "Rating dan pesan wajib diisi dengan benar.";
  } else {
    $stmt = $conn->prepare("INSERT INTO feedback (user_id, message, rating) VALUES (?, ?, ?)");
    $stmt->bind_param("isi", $userId, $message, $rating);
    if ($stmt->execute()) {
  header("Location: history.php");
  exit();
} else {
  $error = "Gagal menyimpan feedback.";
}

    $stmt->close();
  }
}
?>

<!DOCTYPE html>
<html lang="id">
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
.star-rating {
  display: flex;
  justify-content: center;
  flex-direction: row;
}

.star-rating input {
  display: none;
}

.star-rating label {
  font-size: 2rem;
  color: #ccc;
  cursor: pointer;
  transition: color 0.2s;
}

/* Saat hover: warnai semua sebelumnya */
.star-rating label:hover,
.star-rating label:hover ~ label {
  color: gold;
}

/* Saat checked: warnai semua sebelumnya */
.star-rating input:checked ~ label {
  color: #ccc; /* reset semua dulu */
}

.star-rating input:checked + label,
.star-rating input:checked + label ~ label {
  color: gold;
}

  </style>
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h3 class="card-title text-center mb-4">Beri Feedback</h3>

        <?php if ($success): ?>
          <div class="alert alert-success"><?= $success ?></div>
        <?php elseif ($error): ?>
          <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="post">
          <div class="mb-3 text-center star-rating">
  <input type="radio" name="rating" value="1" id="rate1"><label for="rate1">★</label>
  <input type="radio" name="rating" value="2" id="rate2"><label for="rate2">★</label>
  <input type="radio" name="rating" value="3" id="rate3"><label for="rate3">★</label>
  <input type="radio" name="rating" value="4" id="rate4"><label for="rate4">★</label>
  <input type="radio" name="rating" value="5" id="rate5"><label for="rate5">★</label>
</div>
          </div>

          <div class="mb-3 px-4">
            <textarea name="message" class="form-control" rows="4" placeholder="Tulis pesan Anda di sini..."></textarea>
          </div>

          <div class="text-center mb-3">
            <button type="submit" class="btn btn-primary px-5">Kirim</button>
            <a href="history.php" class="btn btn-secondary ms-2">Kembali</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
<script>
  document.querySelectorAll('.star-rating input').forEach(radio => {
    radio.addEventListener('change', function () {
      const rating = parseInt(this.value);
      const labels = document.querySelectorAll('.star-rating label');
      labels.forEach((label, index) => {
        label.style.color = index < rating ? 'gold' : '#ccc';
      });
    });
  });
</script>

</html>
