<?php
session_start();
include_once '../config/db.php';

// 🚫 Catatan: Jangan redirect dulu di awal file, karena akan langsung lompat ke login.php
// header("Location: login.php?error=password");

if (isset($_POST['login'])) {
  $username = trim($_POST['username']);
  $password = $_POST['password'];

  if (empty($username) || empty($password)) {
    echo "Username dan password wajib diisi.";
    exit();
  }

  $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $storedPassword = $user['password'];

    if (password_verify($password, $storedPassword)) {
      // ✅ Login berhasil
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['username'] = $user['username'];
      $_SESSION['role'] = $user['role'];

      // ✅ PERUBAHAN: Load keranjang dari database ke session
      if ($user['role'] === 'customer') {
        $userId = $user['id'];
        $resultCart = $conn->query("SELECT product_id, quantity FROM carts WHERE user_id = $userId");
        while ($row = $resultCart->fetch_assoc()) {
          $_SESSION['cart'][$row['product_id']] = $row['quantity'];
        }
      }

      // Redirect berdasarkan role
      if ($user['role'] === 'admin') {
        header("Location: ../admin/dashboard.php");
      } else {
        header("Location: ../public/index.php");
      }
      exit();

    } else {
      echo "Password salah!";
      exit();
    }
  } else {
    echo "Username tidak ditemukan.";
    exit();
  }

  $stmt->close();
  $conn->close();

} else {
  echo "Akses tidak sah.";
  exit();
}
?>
