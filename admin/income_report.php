<?php
include_once '../config/db.php';
include_once 'check_admin.php';
$page = 'income_report';
include 'admin_header.php';

// Query laporan pendapatan
$sql = "
SELECT 
  tahun,
  bulan,
  SUM(total_produk_terjual) AS total_produk_terjual,
  SUM(total_pendapatan) AS total_pendapatan
FROM (
  SELECT 
    YEAR(o.order_date) AS tahun,
    MONTH(o.order_date) AS bulan,
    oi.quantity AS total_produk_terjual,
    0 AS total_pendapatan
  FROM orders o
  JOIN order_items oi ON o.id = oi.order_id
  WHERE o.status = 'completed' AND o.deleted_at IS NULL

  UNION ALL

  SELECT 
    YEAR(o.order_date) AS tahun,
    MONTH(o.order_date) AS bulan,
    0 AS total_produk_terjual,
    o.total_amount AS total_pendapatan
  FROM orders o
  WHERE o.status = 'completed' AND o.deleted_at IS NULL
) AS combined
GROUP BY tahun, bulan
ORDER BY tahun DESC, bulan DESC;

";

$result = $conn->query($sql);
?>

<div class="container-fluid">
  <h1 class="h3 mb-4 text-gray-800">Income Report</h1>

  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Laporan Pendapatan per Bulan</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" width="100%" cellspacing="0">
          <thead class="thead-light">
            <tr>
              <th>No</th>
              <th>Tahun</th>
              <th>Bulan</th>
              <th>Total Produk Terjual</th>
              <th>Total Pendapatan</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            while ($row = $result->fetch_assoc()):
            ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $row['tahun'] ?></td>
              <td><?= DateTime::createFromFormat('!m', $row['bulan'])->format('F') ?></td>
              <td><?= number_format($row['total_produk_terjual']) ?> pcs</td>
              <td>Rp<?= number_format($row['total_pendapatan'], 0, ',', '.') ?></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include 'admin_footer.php'; ?>
