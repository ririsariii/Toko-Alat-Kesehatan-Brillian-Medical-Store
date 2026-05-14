<?php
session_start();
include_once 'config/db.php';

if (isset($_POST['change_password'])) {
  $id = $_POST['id'];
  $old_password = $_POST['old_password'];
  $new_password = $_POST['new_password'];
  $confirm_password = $_POST['confirm_password'];

  if ($new_password !== $confirm_password) {
    die("Password baru dan konfirmasi tidak cocok.");
  }

  // Ambil password lama dari DB
  $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();
  $user = $result->fetch_assoc();

  if (!password_verify($old_password, $user['password'])) {
    die("Password lama salah.");
  }

  // Update password baru
  $hashed = password_hash($new_password, PASSWORD_BCRYPT);
  $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
  $update->bind_param("si", $hashed, $id);

  if ($update->execute()) {
    echo "Password berhasil diperbarui. <a href='profile.php'>Kembali</a>";
  } else {
    echo "Gagal memperbarui password: " . $update->error;
  }

  $stmt->close();
  $update->close();
  $conn->close();
} else {
  echo "Akses tidak sah.";
}
