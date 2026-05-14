<?php
session_start();
include_once '../config/db.php';

if (isset($_POST['update_profile'])) {
  $id = $_POST['id'];
  $email = trim($_POST['email']);
  $address = trim($_POST['address']);
  $city = trim($_POST['city']);
  $contact_no = trim($_POST['contact_no']);
  $paypal_id = trim($_POST['paypal_id']);

  $stmt = $conn->prepare("UPDATE users SET email = ?, address = ?, city = ?, contact_no = ?, paypal_id = ? WHERE id = ?");
  $stmt->bind_param("sssssi", $email, $address, $city, $contact_no, $paypal_id, $id);

 if ($stmt->execute()) {
  $_SESSION['success_message'] = "Profil berhasil diperbarui.";
  header("Location: profile.php");
  exit();
} else {
  $_SESSION['error_message'] = "Gagal memperbarui profil: " . $stmt->error;
  header("Location: profile.php");
  exit();
}


  $stmt->close();
  $conn->close();
} else {
  echo "Akses ditolak.";
}
