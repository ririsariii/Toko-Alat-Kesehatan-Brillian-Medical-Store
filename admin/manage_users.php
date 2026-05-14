<?php
session_start();
$page = 'users';
include_once '../config/db.php';
include 'admin_header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  echo "Akses ditolak.";
  exit();
}

// Query hanya user aktif (belum dihapus)
$result = $conn->query("SELECT id, username, email, city, contact_no, paypal_id FROM users WHERE role = 'customer' AND deleted_at IS NULL");
?>

<div class="container-fluid">
  <!-- Heading -->
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 text-gray-800"><i class="fas fa-users-cog"></i> Manajemen Pengguna</h1>
  </div>

  <!-- Table -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Kelola Pengguna</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
          <thead class="thead">
            <tr>
              <th>No</th>
              <th>Username</th>
              <th>Email</th>
              <th>Kota</th>
              <th>No HP</th>
              <th>PayPal ID</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['city']) ?></td>
                <td><?= htmlspecialchars($row['contact_no']) ?></td>
                <td><?= htmlspecialchars($row['paypal_id']) ?></td>
                <td>
                  <a href="edit_user.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Edit
                  </a>
                  <a href="delete_user.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus pengguna ini?')" class="btn btn-danger btn-sm">
                    <i class="fas fa-trash-alt"></i> Hapus
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include 'admin_footer.php'; ?>
