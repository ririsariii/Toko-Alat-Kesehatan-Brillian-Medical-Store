<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
  die("Unauthorized");
}

if (!isset($_GET['id']) || !isset($_GET['action'])) {
  header("Location: cart.php");
  exit;
}

$id = (int)$_GET['id'];
$action = $_GET['action'];

if (!isset($_SESSION['cart'][$id])) {
  header("Location: cart.php");
  exit;
}

if ($action === 'increase') {
  $_SESSION['cart'][$id]++;
} elseif ($action === 'decrease') {
  $_SESSION['cart'][$id]--;
  if ($_SESSION['cart'][$id] <= 0) {
    unset($_SESSION['cart'][$id]);
  }
}

header("Location: cart.php");
exit;
