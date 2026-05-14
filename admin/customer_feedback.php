<?php
include_once '../config/db.php';
include_once 'check_admin.php';
$page = 'feedback';
include 'admin_header.php';
?>
<style>
  .star {
    color: gold;
    font-size: 18px;
  }
</style>

<div class="container-fluid">
  <h1 class="h3 mb-4 text-gray-800">Customer Feedback</h1>

  <div class="card shadow mb-4">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable">
          <thead class="thead">
            <tr>
              <th>No</th>
              <th>User ID</th>
              <th>Rating</th>
              <th>Message</th>
              <th>Created At</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result = $conn->query("SELECT * FROM feedback ORDER BY created_at DESC");
            $no = 1;
            while ($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?= $no ?></td>
                <td><?= $row['user_id'] ?></td>
                <td>
  <?php
    $rating = (int)$row['rating'];
    for ($i = 1; $i <= 5; $i++) {
      echo '<span class="star">' . ($i <= $rating ? '★' : '☆') . '</span>';
    }
  ?>
</td>

                <td><?= htmlspecialchars($row['message']) ?></td>
                <td><?= $row['created_at'] ?></td>
            </tr>
            <?php
            $no++;
        endwhile;
        ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include 'admin_footer.php'; ?>
