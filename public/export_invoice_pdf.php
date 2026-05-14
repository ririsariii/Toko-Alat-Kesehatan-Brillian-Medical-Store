<?php
require '../vendor/autoload.php';
require '../config/db.php';

use Dompdf\Dompdf;
use Dompdf\Options;

if (!isset($_GET['id'])) {
    die("ID pesanan tidak valid");
}

$orderId = intval($_GET['id']);

// Ambil data order dan user
$query = $conn->prepare("
    SELECT 
        o.*, 
        u.username, u.email, u.contact_no, u.paypal_id, u.address, u.city
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ?
");

$query->bind_param("i", $orderId);
$query->execute();
$order = $query->get_result()->fetch_assoc();

if (!$order) {
    die("Pesanan tidak ditemukan");
}

// Ambil data item pesanan
$stmt = $conn->prepare("SELECT p.name, oi.product_id, oi.quantity, oi.subtotal FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Hitung total
$grandTotal = array_sum(array_column($items, 'subtotal'));
$pajak = $grandTotal * 0.11;
$totalFinal = $grandTotal + $pajak;

// Simpan file PDF
$pdfFileName = "invoice_$orderId.pdf";
$pdfPath = "../invoices/$pdfFileName";

// Simpan nama file ke database
$update = $conn->prepare("UPDATE orders SET pdf_invoice = ? WHERE id = ?");
$update->bind_param("si", $pdfFileName, $orderId);
$update->execute();

// Buat HTML invoice
ob_start();
include 'invoice_template.php'; // akses $order, $items, $grandTotal, $pajak, $totalFinal
$html = ob_get_clean();

// DomPDF
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Simpan
file_put_contents($pdfPath, $dompdf->output());

// Kirim email
require '../send_invoice.php'; // Kita akan pastikan variabel $orderId tersedia

// Unduh file
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $pdfFileName . '"');
echo $dompdf->output();
exit;
