<?php
// Logo embedded base64 (PNG) — ganti jika ingin pakai yang lain
$logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents('../assets/img/logo.png'));
$signatureBase64 = base64_encode(file_get_contents('../assets/img/signature.png'));
?>

<style>
    body {
      font-family: 'Segoe UI', Tahoma, sans-serif;
      font-size: 12px;
      padding: 40px;
      color: #333;
    }

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}

.header-left h1 {
  font-size: 36px;
  margin: 0;
  color: #2b3784;
}

.header-left small {
  font-size: 18px;
  color: #666;
  margin-bottom: 30px;
}

.header-right {
  text-align: right;
}

.header-right img {
  height: 130px;  
  object-fit: contain;
}


table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
        }
        table th, table td {
            border: 1px solid #ccc;
            padding: 10px 12px;
            text-align: center;
        }
        table th {
            background-color: #f1f5f9;
            color: #333;
        }
        .no-border {
            border: none;
            margin-bottom: 20px;
        }
        .no-border td {
            border: none;
            padding: 6px 0;
        }
        .text-left {
            text-align: left;
        }
    .info-section {
      display: flex;
      justify-content: space-between;
      gap: 20px;
      margin-top: 20px;
    }

    .info-column {
      width: 48%;
    }

    .info-column p {
      margin: 5px 0;
      font-size: 12px;
    }

    table.order-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 30px;
    }

    table.order-table th {
      background-color: #2b3784;
      color: #fff;
      padding: 8px;
      border: 1px solid #ccc;
    }

    table.order-table td {
      padding: 8px;
      border: 1px solid #ccc;
      text-align: center;
    }

    .summary {
      width: 300px;
      margin-top: 20px;
      margin-left: auto;
      border: 0;
      padding: 12px;
      background-color: #ffffff;
    }

    .summary table {
      width: 100%;
    }

    .summary td {
      text-align: right;
      padding: 5px 0;
    }

    .summary td:first-child {
      text-align: left;
    }

    .signature {
      margin-top: 50px;
      text-align: right;
    }

    .signature img {
      height: 170px;
      transform: translateX(50px);
    }

    .signature p {
      margin-bottom: 5px;
    }
  </style>


<div class="header">
  <div class="header-left">
    <h1>INVOICE</h1>
    <small>Toko Alat Kesehatan</small>
  </div>
  
</div>


<!-- info invoice -->

<table class="no-border">
  <tr>
    <td class="text-left"><strong>User ID: </strong> <?= htmlspecialchars($order['user_id']) ?></td>
    <td class="text-left"><strong>Tanggal: </strong><?= date('d M Y, H:i', strtotime($order['order_date'])) ?></td>
  </tr>
  <tr>
    <td class="text-left"><strong>Nama: </strong> <?= htmlspecialchars($order['username']) ?></td>
    <td class="text-left"><strong>ID Paypal: </strong><?= htmlspecialchars($order['paypal_id'] ?? '-') ?></td>
  </tr>
  <tr>
    <td class="text-left"><strong>Alamat: </strong><?= htmlspecialchars($order['address'] ?? '-') ?></td>
    <td class="text-left"><strong>Nama Bank: </strong><?= htmlspecialchars($order['bank_name']) ?></td>
  </tr>
  <tr>
    <td class="text-left"><strong>No. HP:</strong> <?= htmlspecialchars($order['contact_no'] ?? '-') ?></td>
    <td class="text-left"><strong>Billing Type:</strong> <?= htmlspecialchars($order['billing_type']) ?></td>
  </tr>
</table>


 </div>
<table class="order-table">
  <thead>
    <tr>
      <th>No</th>
      <th>Nama Produk</th>
      <th>ID Produk</th>
      <th>Jumlah</th>
      <th>Harga</th>
      <th>Subtotal</th>
    </tr>
  </thead>
  <tbody>
    <?php 
    $no = 1; 
    $grandTotal = 0;
    foreach ($items as $item): 
      $price = $item['subtotal'] / $item['quantity'];
      $grandTotal += $item['subtotal'];
    ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $item['name'] ?></td>
      <td><?= $item['product_id'] ?></td>
      <td><?= $item['quantity'] ?></td>
      <td>Rp<?= number_format($price) ?></td>
      <td>Rp<?= number_format($item['subtotal']) ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php 
$pajak = 0.11 * $grandTotal;
$totalFinal = $grandTotal + $pajak;
?>

<div class="summary">
  <table class="no-border">
    <tr>
      <td><strong>Subtotal :</strong></td>
      <td>Rp<?= number_format($grandTotal) ?></td>
    </tr>
    <tr>
      <td><strong>Pajak (11%) :</strong></td>
      <td>Rp<?= number_format($pajak) ?></td>
    </tr>
    <tr>
      <td><strong>Total Akhir :</strong></td>
      <td><strong>Rp<?= number_format($totalFinal) ?></strong></td>
    </tr>
  </table>
</div>

<div class="signature">
  <p>Hormat Kami,</p>
  <img src="data:image/png;base64,<?= base64_encode(file_get_contents('../assets/img/logo_brillian.png')) ?>" alt="Signature">
</div>
