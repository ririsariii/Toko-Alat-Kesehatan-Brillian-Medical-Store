<?php
session_start();
include_once '../config/db.php';

// Cek apakah method POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name         = $_POST['name'];
    $category_id  = $_POST['category_id'];
    $description  = $_POST['description'];
    $price        = $_POST['price'];
    $stock        = $_POST['stock'];

    // Folder penyimpanan file gambar
    $uploadDir = '../uploads/';
    
    // Pastikan file diupload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $fileName  = basename($_FILES['image']['name']);
        $tmpName   = $_FILES['image']['tmp_name'];
        $fileType  = pathinfo($fileName, PATHINFO_EXTENSION);
        $allowed   = ['jpg', 'jpeg', 'png', 'gif'];

        // Validasi ekstensi file
        if (in_array(strtolower($fileType), $allowed)) {
            // Buat nama file unik
            $newFileName = uniqid('prod_', true) . '.' . $fileType;
            $targetFile = $uploadDir . $newFileName;

            // Upload file ke server
            if (move_uploaded_file($tmpName, $targetFile)) {
                // Simpan ke database
                $stmt = $conn->prepare("INSERT INTO products (name, category_id, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sisdis", $name, $category_id, $description, $price, $stock, $newFileName);

                if ($stmt->execute()) {
                    header("Location: manage_products.php?success=1");
                    exit();
                } else {
                    echo "❌ Gagal menyimpan data ke database.";
                }
            } else {
                echo "❌ Gagal mengupload gambar.";
            }
        } else {
            echo "❌ Format file tidak diizinkan. Hanya jpg, jpeg, png, gif.";
        }
    } else {
        echo "❌ Gambar tidak dipilih atau error saat upload.";
    }
} else {
    echo "❌ Akses tidak sah.";
}
?>
