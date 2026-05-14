<?php
ob_start();
session_start();
include_once '../config/db.php';
include 'admin_header.php';

// Cek apakah admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header("Location: ../login.php");
  exit();
}

// Jika form daisubmit (approve / reject)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $request_id = $_POST['request_id'];
  $action = $_POST['action']; // 'approve' or 'reject'

  if ($action === 'approve') {
    // Update status permintaan jadi approved & update user jadi vendor
    $stmt1 = $conn->prepare("UPDATE vendor_requests SET status = 'approved' WHERE id = ?");
    $stmt1->bind_param("i", $request_id);
    $stmt1->execute();

    // Ambil user_id dari request
    $getUser = $conn->prepare("SELECT user_id FROM vendor_requests WHERE id = ?");
    $getUser->bind_param("i", $request_id);
    $getUser->execute();
    $result = $getUser->get_result();
    $user = $result->fetch_assoc();
    $user_id = $user['user_id'];

    // Set user menjadi vendor & aktif
    $stmt2 = $conn->prepare("UPDATE users SET role = 'vendor', vendor_requested = 1 WHERE id = ?");
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();

  } elseif ($action === 'reject') {
    $stmt = $conn->prepare("UPDATE vendor_requests SET status = 'rejected' WHERE id = ?");
    $stmt->bind_param("i", $request_id);
    $stmt->execute();
  }

//   header("Location: admin_vendor_request.php");
  exit();
}

// Ambil semua permintaan vendor
$requests = $conn->query("SELECT vr.*, u.username, u.email FROM vendor_requests vr JOIN users u ON vr.user_id = u.id ORDER BY vr.created_at DESC");
?>


<div class="container-fluid">
  <h1 class="h3 mb-4 text-gray-800">Guest Book</h1>

  <div class="card shadow mb-4">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable">
          <thead class="thead">
        <tr>
          <th>#</th>
          <th>Username</th>
          <th>Nama Toko</th>
          <th>Owner</th>
          <th>Alamat</th>
          <th>Deskripsi</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; while ($row = $requests->fetch_assoc()): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td><?= htmlspecialchars($row['store_name']) ?></td>
          <td><?= htmlspecialchars($row['owner_name']) ?></td>
          <td><?= htmlspecialchars($row['address']) ?></td>
          <td><?= htmlspecialchars($row['description']) ?></td>
          <td><span class="badge bg-<?= $row['status'] === 'pending' ? 'warning' : ($row['status'] === 'approved' ? 'success' : 'danger') ?>">
            <?= ucfirst($row['status']) ?>
          </span></td>
          <td>
            <?php if ($row['status'] === 'pending'): ?>
              <form method="POST" class="d-flex gap-1">
                <input type="hidden" name="request_id" value="<?= $row['id'] ?>">
                <button type="submit" name="action" value="approve" class="btn btn-success btn-sm" onclick="return confirm('Setujui permintaan ini?')">Setujui</button>
                <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm" onclick="return confirm('Tolak permintaan ini?')">Tolak</button>
              </form>
            <?php else: ?>
              <em>-</em>
            <?php endif; ?>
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
