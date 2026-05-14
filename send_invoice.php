<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';
require '../config/db.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
echo $_ENV['MAIL_USERNAME']; 

// Gunakan variabel global $orderId dari file pemanggil
if (!isset($orderId)) {
    die("ID pesanan tidak ditemukan.");
}

// Ambil data order & user
$stmt = $conn->prepare("
    SELECT o.id AS order_id, o.total_amount, o.bank_name, o.billing_type, o.order_date, o.pdf_invoice,
           u.username, u.email, u.address, u.city, u.contact_no, u.paypal_id
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.id = ?
");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Data pesanan tidak ditemukan.");
}

$order = $result->fetch_assoc();
$customerEmail = $order['email'];
$customerName  = $order['username'];
$invoicePath   = '../invoices/' . $order['pdf_invoice'];

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = $_ENV['MAIL_HOST'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $_ENV['MAIL_USERNAME'];
    $mail->Password   = $_ENV['MAIL_PASSWORD'];
    $mail->SMTPSecure = 'tls';
    $mail->Port       = $_ENV['MAIL_PORT'];

    $mail->setFrom($_ENV['MAIL_FROM'], $_ENV['MAIL_FROM_NAME']);
    $mail->addAddress($customerEmail, $customerName);

    $mail->isHTML(true);
    $mail->Subject = 'Invoice Pembelian #' . $orderId;
    $mail->Body    = "
        <p>Halo <strong>{$customerName}</strong>,</p>
        <p>Terima kasih atas pembelian Anda di <strong>Brillian Medical Store</strong>.</p>
        <p>Berikut ini kami lampirkan invoice pembelian Anda:</p>
        <ul>
            <li><strong>Tanggal:</strong> {$order['order_date']}</li>
            <li><strong>Bank:</strong> {$order['bank_name']}</li>
            <li><strong>Cara Bayar:</strong> {$order['billing_type']}</li>
            <li><strong>Total:</strong> Rp" . number_format($order['total_amount'], 0, ',', '.') . "</li>
        </ul>
        <p>Salam sehat,</p>
        <p><strong>Brillian Medical Store</strong></p>
    ";

    if (file_exists($invoicePath)) {
        $mail->addAttachment($invoicePath, 'Invoice_' . $orderId . '.pdf');
    } else {
        throw new Exception("File invoice tidak ditemukan: $invoicePath");
    }

    $mail->send();
    echo "Invoice berhasil dikirim ke <strong>{$customerEmail}</strong>";
} catch (Exception $e) {
    echo "Gagal mengirim invoice. Error: {$mail->ErrorInfo}";
}
