<?php
session_start();
include_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $id         = $_POST['id'];
  $name       = $_POST['name'];
  $category   = $_POST['category_id'];
  $desc       = $_POST['description'];
  $price      = $_POST['price'];
  $stock      = $_POST['stock'];

  // Ambil data lama
  $old = $conn->query("SELECT image FROM products WHERE id = $id")->fetch_assoc();
  $oldImage = $old['image'];

  // Proses upload jika ada file baru
  if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $fileName = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];
    $uploadDir = '../uploads/';
    $targetFile = $uploadDir . basename($fileName);

    // Pindahkan file baru
    if (move_uploaded_file($tmpName, $targetFile)) {
      $imageToSave = $fileName;

      // Hapus foto lama jika ada
      if (!empty($oldImage) && file_exists($uploadDir . $oldImage)) {
        unlink($uploadDir . $oldImage);
      }
    } else {
      echo "Upload gambar gagal.";
      exit();
    }
  } else {
    // Jika tidak upload baru, tetap pakai foto lama
    $imageToSave = $oldImage;
  }

  // Simpan ke database
  $stmt = $conn->prepare("UPDATE products SET name=?, category_id=?, description=?, price=?, stock=?, image=? WHERE id=?");
  $stmt->bind_param("sisdisi", $name, $category, $desc, $price, $stock, $imageToSave, $id);

  if ($stmt->execute()) {
    header("Location: manage_products.php?updated=1");
    exit();
  } else {
    echo "Gagal memperbarui produk.";
  }
} else {
  echo "Akses tidak sah.";
}
?>
