<!-- ===== edit_user.php ===== -->
<?php
include_once '../config/db.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  echo "Akses ditolak.";
  exit();
}

if (isset($_GET['id'])) {
  $id = (int)$_GET['id'];
  $stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND role = 'customer'");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();
  $user = $result->fetch_assoc();

  if (!$user) {
    echo "Data tidak ditemukan.";
    exit();
  }
}

if (isset($_POST['update'])) {
  $id = $_POST['id'];
  $email = $_POST['email'];
  $city = $_POST['city'];
  $contact_no = $_POST['contact_no'];
  $paypal_id = $_POST['paypal_id'];

  $stmt = $conn->prepare("UPDATE users SET email=?, city=?, contact_no=?, paypal_id=? WHERE id=? AND role='customer'");
  $stmt->bind_param("ssssi", $email, $city, $contact_no, $paypal_id, $id);

  if ($stmt->execute()) {
    header("Location: manage_users.php");
    exit();
  } else {
    echo "Gagal memperbarui data.";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Pengguna</title>
  <link href="templates/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <h2>Edit Data Pengguna</h2>
  <form method="POST">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">

    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
    </div>

    <div class="form-group">
      <label>Kota</label>
      <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($user['city']) ?>" required>
    </div>

    <div class="form-group">
      <label>No HP</label>
      <input type="text" name="contact_no" class="form-control" value="<?= htmlspecialchars($user['contact_no']) ?>" required>
    </div>

    <div class="form-group">
      <label>PayPal ID</label>
      <input type="email" name="paypal_id" class="form-control" value="<?= htmlspecialchars($user['paypal_id']) ?>" required>
    </div>

    <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
    <a href="manage_users.php" class="btn btn-secondary">Kembali</a>
  </form>
</body>
</html>
