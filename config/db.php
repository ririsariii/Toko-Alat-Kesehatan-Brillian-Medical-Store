<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$dbname = "db_tokokesehatan";

$conn = new mysqli("localhost", "root", "", "db_tokokesehatan");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
