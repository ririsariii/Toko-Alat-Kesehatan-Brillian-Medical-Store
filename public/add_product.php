<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'vendor') {
  header("Location: login.php");
  exit();
}

$vendor_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name']; // dan field lainnya
    $image = $_FILES['image'];

    // Validasi upload
    if ($image['error'] === 0) {
        $uploadDir = '../uploads/';
        $filename = uniqid() . '_' . basename($image['name']);
        $uploadPath = $uploadDir . $filename;

        if (move_uploaded_file($image['tmp_name'], $uploadPath)) {
            // Simpan path ke database relatif dari root
            $imagePath = 'uploads/' . $filename;

             $stmt = $conn->prepare("INSERT INTO products_vendor (vendor_id, name, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)");
             $stmt->bind_param("issdis", $vendor_id, $name, $description, $price, $stock, $image);
            $stmt->execute();

            header("Location: manage_products_vendor.php");
            exit;
        } else {
            echo "❌ Gagal memindahkan file ke folder uploads/";
        }
    } else {
        echo "❌ Upload error: " . $image['error'];
    }
}
