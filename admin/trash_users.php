<?php
session_start();
$page = 'trash_users';
include_once '../config/db.php';
include 'admin_header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  echo "Akses ditolak.";
  exit();
}

// Ambil user yang sudah dihapus (soft delete)
$result = $conn->query("SELECT id, username, email, city, contact_no, paypal_id, deleted_at FROM users WHERE role = 'customer' AND deleted_at IS NOT NULL");
?>

<div class="container-fluid">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 text-gray-800"><i class="fas fa-user-slash"></i> Keranjang Sampah Pengguna</h1>
  </div>
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Pengguna yang Dihapus</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead class="thead-light">
            <tr>
              <th>No</th>
              <th>Username</th>
              <th>Email</th>
              <th>Kota</th>
              <th>No HP</th>
              <th>Dihapus Pada</th>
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
                <td><?= date("d-m-Y H:i", strtotime($row['deleted_at'])) ?></td>
                <td>
                  <a href="restore_users.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm"><i class="fas fa-undo"></i> Pulihkan</a>
                  <a href="permanent_delete_user.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus permanen pengguna ini?')"><i class="fas fa-trash-alt"></i> Hapus Permanen</a>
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
