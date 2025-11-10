<?php
require 'includes/db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Approve or reject logic
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];

    if ($action == 'approve') {
        $conn->query("UPDATE Requests SET status='Approved' WHERE request_id=$id");
    } elseif ($action == 'reject') {
        $conn->query("UPDATE Requests SET status='Rejected' WHERE request_id=$id");
    }

    // Redirect back to refresh the page
    header("Location: manage_requests.php");
    exit;
}

// Fetch all requests with recipient and bank details
$sql = "
SELECT r.request_id, rec.name AS recipient_name, rec.blood_group, 
       b.name AS bank_name, r.quantity_ml, r.status, r.request_date
FROM Requests r
JOIN Recipients rec USING(recipient_id)
JOIN Blood_Banks b USING(bank_id)
ORDER BY r.request_date DESC;
";
$requests = $conn->query($sql);
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Manage Requests | DonorHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand"><i class="fas fa-tint"></i> DonorHub Admin</a>
    <a href="admin_dashboard.php" class="btn btn-light btn-sm ms-auto"><i class="fas fa-arrow-left"></i> Back</a>
  </div>
</nav>

<div class="container mt-5">
  <h2 class="text-danger text-center mb-4"><i class="fas fa-file-medical"></i> Manage Blood Requests</h2>

  <div class="table-section">
    <table class="table table-hover align-middle text-center">
      <thead class="table-danger">
        <tr>
          <th>ID</th>
          <th>Recipient</th>
          <th>Blood Group</th>
          <th>Bank</th>
          <th>Quantity (ml)</th>
          <th>Date</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($r = $requests->fetch_assoc()): ?>
        <tr>
          <td><?= $r['request_id'] ?></td>
          <td><?= htmlspecialchars($r['recipient_name']) ?></td>
          <td><?= htmlspecialchars($r['blood_group']) ?></td>
          <td><?= htmlspecialchars($r['bank_name']) ?></td>
          <td><?= $r['quantity_ml'] ?></td>
          <td><?= $r['request_date'] ?></td>
          <td>
            <span class="badge bg-<?= 
              $r['status'] == 'Approved' ? 'success' :
              ($r['status'] == 'Rejected' ? 'danger' : 'warning') ?>">
              <?= $r['status'] ?>
            </span>
          </td>
          <td>
            <?php if ($r['status'] == 'Pending'): ?>
              <a href="?action=approve&id=<?= $r['request_id'] ?>" class="btn btn-success btn-sm"><i class="fas fa-check"></i></a>
              <a href="?action=reject&id=<?= $r['request_id'] ?>" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></a>
            <?php else: ?>
              <i class="text-muted">No action</i>
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
