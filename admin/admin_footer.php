    </div> <!-- End of Content -->
  </div> <!-- End of Content Wrapper -->
</div> <!-- End of Page Wrapper -->

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
  <i class="fas fa-angle-up"></i>
</a>

<!-- JS Assets -->
<script src="templates/vendor/jquery/jquery.min.js"></script>
<script src="templates/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="templates/vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="templates/js/sb-admin-2.min.js"></script>

<!-- DataTables -->
<script src="templates/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="templates/vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script>
  $(document).ready(function () {
    $('#dataTable').DataTable();
  });
</script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<?php
// Persiapan data pie chart warna status
$status_colors = [
  'completed' => '#28a745', // hijau
  'cancelled' => '#dc3545', // merah
  'shipped'   => '#ffc107', // kuning
  'pending'   => '#6c757d', // abu-abu
  'approved'  => '#007bff', // biru
];

// Jika belum di-set, siapkan pie_data default dari database atau kosong
if (!isset($pie_data)) {
  $pie_data = [];

  // Contoh query data status dari database
  $query = "SELECT status, COUNT(*) as total FROM orders GROUP BY status";
  $result = $conn->query($query);

  while ($row = $result->fetch_assoc()) {
    $pie_data[$row['status']] = (int)$row['total'];
  }
}

$pie_labels = array_keys($pie_data);
$pie_values = array_values($pie_data);
$pie_colors = [];
foreach ($pie_labels as $status) {
    $pie_colors[] = $status_colors[$status] ?? '#cccccc'; // fallback abu-abu
}
?>

<!-- Chart Rendering -->
<script>
document.addEventListener("DOMContentLoaded", function () {
  // Chart Pendapatan Bulanan
  const incomeCtx = document.getElementById('incomeChart').getContext('2d');
  const labels = <?= json_encode(array_column($monthly_data, 'month')) ?>;
  const data = <?= json_encode(array_map('intval', array_column($monthly_data, 'total'))) ?>;

  const incomeChart = new Chart(incomeCtx, {
    type: 'line',
    data: {
      labels: labels,
      datasets: [{
        label: 'Pendapatan (Rp)',
        data: data,
        borderColor: 'rgba(78, 115, 223, 1)',
        backgroundColor: 'rgba(78, 115, 223, 0.2)',
        tension: 0.3
      }]
    },
    options: {
      responsive: true,
      animation: {
        duration: 0
      },
      hover: {
        animationDuration: 0
      },
      responsiveAnimationDuration: 0,
      plugins: {
        legend: {
          display: false
        }
      }
    }
  });

  // Filter Tahun (hindari update berulang)
  let currentYear = document.getElementById('filterYear').value;
  document.getElementById('filterYear').addEventListener('change', function () {
    const selectedYear = this.value;
    if (selectedYear === currentYear) return;
    currentYear = selectedYear;

    const filteredLabels = [];
    const filteredData = [];

    labels.forEach((label, i) => {
      if (label.startsWith(selectedYear)) {
        filteredLabels.push(label);
        filteredData.push(data[i]);
      }
    });

    incomeChart.data.labels = filteredLabels;
    incomeChart.data.datasets[0].data = filteredData;
    incomeChart.update();
  });

  // Chart Status Pesanan
  const statusCtx = document.getElementById('statusChart').getContext('2d');
  const statusChart = new Chart(statusCtx, {
    type: 'doughnut',
    data: {
      labels: <?= json_encode($pie_labels) ?>,
      datasets: [{
        data: <?= json_encode($pie_values) ?>,
        backgroundColor: <?= json_encode($pie_colors) ?>,
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      animation: {
        duration: 0
      },
      plugins: {
        legend: {
          position: 'bottom'
        }
      }
    }
  });
});
</script>

</body>
</html>
