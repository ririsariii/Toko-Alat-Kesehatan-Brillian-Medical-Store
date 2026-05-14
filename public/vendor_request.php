<?php
include_once '../config/db.php';
include 'head.php'; 
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $store_name = trim($_POST['store_name']);
  $owner_name = trim($_POST['owner_name']);
  $address = trim($_POST['address']);
  $description = trim($_POST['description']);

  $stmt = $conn->prepare("INSERT INTO vendor_requests (user_id, store_name, owner_name, address, description) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("issss", $user_id, $store_name, $owner_name, $address, $description);

  if ($stmt->execute()) {
    echo "<script>alert('Pengajuan toko berhasil dikirim. Menunggu persetujuan admin.'); location.href='profile.php';</script>";
  } else {
    echo "<script>alert('Gagal mengirim pengajuan. Silakan coba lagi.');</script>";
  }
}
?>


<body class="bg-light">

  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-0">
          <div class="card-header bg-primary text-white fw-semibold">
            Ajukan Toko Online
          </div>
          <div class="card-body">

            <form method="POST">
  <div class="mb-3">
    <label for="store_name" class="form-label">Nama Toko</label>
    <input type="text" name="store_name" id="store_name" class="form-control" required>
  </div>

  <div class="mb-3">
    <label for="owner_name" class="form-label">Nama Pemilik</label>
    <input type="text" name="owner_name" id="owner_name" class="form-control" required>
  </div>

  <div class="mb-3">
    <label for="address" class="form-label">Alamat Toko</label>
    <textarea name="address" id="address" class="form-control" rows="2" required></textarea>
  </div>

  <div class="mb-3">
    <label for="description" class="form-label">Deskripsi Toko</label>
    <textarea name="description" id="description" class="form-control" rows="3"></textarea>
  </div>

  <div class="d-grid gap-2">
    <button type="submit" class="btn btn-success">Kirim Pengajuan</button>
    <a href="profile.php" class="btn btn-secondary">Kembali ke Profil</a>
  </div>
</form>


          </div>
        </div>
      </div>
    </div>
  </div>

</body>