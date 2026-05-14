<?php
include_once '../config/db.php';

if (isset($_POST['register'])) {
  $username = trim($_POST['username']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  $retype_password = $_POST['retype_password'];
  $date_of_birth = $_POST['date_of_birth'];
  $gender = $_POST['gender'];
  $address = trim($_POST['address']);
  $city = trim($_POST['city']);
  $contact_no = trim($_POST['contact_no']);
  $paypal_id = trim($_POST['paypal_id']);

  // Validasi password
  if ($password !== $retype_password) {
    die("Password tidak cocok.");
  }

  // Cek email atau username sudah dipakai
  $check = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
  $check->bind_param("ss", $email, $username);
  $check->execute();
  $check->store_result();
  
  if ($check->num_rows > 0) {
    die("Email atau username sudah digunakan.");
  }

  // Hash password
  $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

  // Simpan data
  $stmt = $conn->prepare("INSERT INTO users 
    (username, password, email, date_of_birth, gender, address, city, contact_no, paypal_id)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

  $stmt->bind_param("sssssssss", $username, $hashedPassword, $email, $date_of_birth, $gender, $address, $city, $contact_no, $paypal_id);

  if ($stmt->execute()) {
    // Redirect ke login jika berhasil
    header("Location: login.php");
    exit();
  } else {
    echo "Gagal menyimpan data: " . $stmt->error;
  }

  $stmt->close();
  $check->close();
  $conn->close();
} else {
  echo "Akses ditolak.";
}
?>
