<!DOCTYPE html>
<html lang="en">
<head>
  <title>Brillian Medical Store</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="templates/css/vendor.css">
  <link rel="stylesheet" type="text/css" href="templates/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap" rel="stylesheet">
  

</head>
<body class="bg-light">

<div class="container my-5">
  <div class="bg-white p-4 rounded-4 shadow-sm">
    <h4 class="text-center mb-4">Riwayat Pembelian</h4>
<div class="bg-white p-3 ">
  <a href="index.php" class="btn btn-outline-primary">
    ← Back
  </a>
  </div>
    <?php
    session_start();
    include '../config/db.php';

    if (!isset($_SESSION['user_id'])) {
      header("Location: login.php");
      exit();
    }

    $userId = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? AND deleted_at IS NULL ORDER BY order_date DESC");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    ?>

    <?php if ($result->num_rows === 0): ?>
      <div class="alert alert-warning text-center">Belum ada riwayat pembelian.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table">
          <thead class="table-light">
            <tr>
              <th>No.</th>
              <th>Tanggal</th>
              <th>Total</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php 
          $no = 1; 
          while ($row = $result->fetch_assoc()): 
              $status = $row['status'];
              $badge = match($status) {
                  'pending'   => 'secondary',
                  'approved'  => 'primary',
                  'cancelled' => 'danger',
                  'shipped'   => 'warning',
                  'completed' => 'success',
                  default     => 'light'
              };
          ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= date('d M Y', strtotime($row['order_date'])) ?></td>
              <td>Rp<?= number_format($row['total_amount'], 0, ',', '.') ?></td>
              <td><span class="badge bg-<?= $badge ?> <?= ($badge === 'warning') ? 'text-dark' : 'text-light' ?> text-capitalize">
  <?= $status ?>
</span>
</td>
              <td>
                <a href="history_detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Lihat Detail</a>
              </td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
        

      </div>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
