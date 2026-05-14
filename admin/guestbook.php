<?php
include_once '../config/db.php';
include_once 'check_admin.php';
$page = 'guestbook';
include 'admin_header.php';

// Hapus entri jika diminta
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $conn->query("DELETE FROM guest_book WHERE id = $id");
  echo "<script>alert('Data berhasil dihapus'); window.location='guestbook.php';</script>";
}
?>

<div class="container-fluid">
  <h1 class="h3 mb-4 text-gray-800">Guest Book</h1>

  <div class="card shadow mb-4">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable">
          <thead class="thead">
            <tr>
              <th>No</th>
              <th>Name</th>
              <th>Email</th>
              <th>Message</th>
              <th>Created At</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
$result = $conn->query("SELECT * FROM guest_book ORDER BY created_at DESC");
$no = 1;
while ($row = $result->fetch_assoc()) {
  echo "<tr>
          <td>" . $no . "</td>
          <td>" . htmlspecialchars($row['name']) . "</td>
          <td>" . htmlspecialchars($row['email']) . "</td>
          <td>" . htmlspecialchars($row['message']) . "</td>
          <td>" . $row['created_at'] . "</td>
          <td>
            <a href='?delete=" . $row['id'] . "' onclick=\"return confirm('Hapus guestbook ini?')\" class='btn btn-danger btn-sm'>
              <i class='fas fa-trash'></i>
            </a>
          </td>
        </tr>";
  $no++;
}
?>

          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include 'admin_footer.php'; ?>
