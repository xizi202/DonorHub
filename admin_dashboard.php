<?php
session_start();
require 'includes/db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 🛑 Redirect if admin not logged in
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

// Helper to count table rows safely
function getCount($conn, $table) {
    $result = $conn->query("SELECT COUNT(*) AS total FROM $table");
    if (!$result) {
        die("Query failed for table '$table': " . $conn->error);
    }
    $row = $result->fetch_assoc();
    return $row['total'];
}

// 📊 Fetch counts
$donors_count = getCount($conn, 'donors');
$recipients_count = getCount($conn, 'recipients');
$requests_count = getCount($conn, 'requests');
$inventory_count = getCount($conn, 'inventory');

// 🩸 Blood stock (ensure all groups show)
$all_groups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
$stock = array_fill_keys($all_groups, 0);

$inv = $conn->query("
    SELECT UPPER(TRIM(blood_group)) AS blood_group, SUM(quantity_ml) AS total_qty 
    FROM inventory 
    GROUP BY UPPER(TRIM(blood_group))
");
if ($inv) {
    while ($row = $inv->fetch_assoc()) {
        $group = strtoupper($row['blood_group']);
        if (isset($stock[$group])) {
            $stock[$group] = (int)$row['total_qty'];
        }
    }
}

$blood_groups = array_keys($stock);
$quantities = array_values($stock);

// 🧍 Donor History
$donation_history = $conn->query("
    SELECT d.name AS donor_name, d.blood_group, dn.quantity_ml, dn.donation_date, dn.disease
    FROM donations dn
    JOIN donors d ON dn.donor_id = d.donor_id
    ORDER BY dn.donation_date DESC
    LIMIT 10
");

// 🏥 Recipient History
$request_history = $conn->query("
    SELECT r.name AS recipient_name, rq.quantity_ml, rq.request_date, rq.status
    FROM requests rq
    JOIN recipients r ON rq.recipient_id = r.recipient_id
    ORDER BY rq.request_date DESC
    LIMIT 10
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>DonorHub Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { background: #f8f9fa; font-family: 'Poppins', sans-serif; }
    .navbar { background-color: #dc3545; }
    .navbar-brand { font-weight: bold; color: #fff !important; }
    .card { border: none; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: 0.3s; }
    .card:hover { transform: translateY(-3px); }
    .chart-container, .table-container {
      background: #fff; border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      padding: 20px; margin-top: 40px;
    }
    .btn-custom { background-color: #dc3545; color: white; border: none; transition: 0.3s; }
    .btn-custom:hover { background-color: #bb2d3b; }
    .back-btn { background-color: #6c757d; color: #fff; border: none; }
    .back-btn:hover { background-color: #5a6268; }
  </style>
</head>
<body>

<!-- 🔴 Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand"><i class="fas fa-tint"></i> DonorHub Admin Dashboard</a>
    <div class="ms-auto d-flex">
      <span class="text-white me-3">
        <i class="fas fa-user-shield"></i> Welcome, <b><?= htmlspecialchars($_SESSION['admin']); ?></b>
      </span>
      <a href="admin_logout.php" class="btn btn-light btn-sm">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </div>
</nav>

<!-- 📊 Dashboard Stats -->
<div class="container mt-5">
  <div class="row text-center g-4">
    <div class="col-md-3"><div class="card p-3 bg-light"><h3 class="text-danger"><?= $donors_count ?></h3><h6 class="text-muted"><i class="fas fa-user"></i> Donors</h6></div></div>
    <div class="col-md-3"><div class="card p-3 bg-light"><h3 class="text-danger"><?= $recipients_count ?></h3><h6 class="text-muted"><i class="fas fa-hospital-user"></i> Recipients</h6></div></div>
    <div class="col-md-3"><div class="card p-3 bg-light"><h3 class="text-danger"><?= $requests_count ?></h3><h6 class="text-muted"><i class="fas fa-file-medical"></i> Requests</h6></div></div>
    <div class="col-md-3"><div class="card p-3 bg-light"><h3 class="text-danger"><?= $inventory_count ?></h3><h6 class="text-muted"><i class="fas fa-syringe"></i> Inventory Items</h6></div></div>
  </div>
</div>

<!-- 📈 Blood Stock Chart -->
<div class="container chart-container">
  <h5 class="text-center text-danger"><i class="fas fa-chart-pie"></i> Blood Stock Overview</h5>
  <canvas id="bloodChart" height="120"></canvas>

  <!-- 🩸 Stock Table -->
  <div class="table-responsive mt-4">
    <table class="table table-bordered text-center">
      <thead class="table-danger">
        <tr>
          <th>Blood Group</th>
          <th>Available Quantity (ml)</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($stock as $group => $qty): ?>
          <tr>
            <td><?= htmlspecialchars($group) ?></td>
            <td><?= htmlspecialchars($qty) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ⚙️ Quick Actions -->
<div class="container text-center mt-5">
  <h5 class="text-secondary mb-3">Quick Actions</h5>
  <div class="d-flex flex-wrap justify-content-center gap-3">
    <a href="register_donor.php" class="btn btn-custom"><i class="fas fa-user-plus me-2"></i> Register Donor</a>
    <a href="register_recipient.php" class="btn btn-custom"><i class="fas fa-hospital-user me-2"></i> Register Recipient</a>
    <a href="manage_requests.php" class="btn btn-custom"><i class="fas fa-tasks me-2"></i> Manage Requests</a>
    <a href="donation_history.php" class="btn btn-custom"><i class="fas fa-history me-2"></i> Donation History</a>
  </div>

  <!-- 🔙 Back Button -->
  <div class="text-center mt-4">
    <a href="index.php" class="btn back-btn">
      <i class="fas fa-arrow-left me-2"></i> Back to Home
    </a>
  </div>
</div>

<!-- 🩸 Donor History -->
<div class="container table-container">
  <h5 class="text-danger mb-3"><i class="fas fa-history"></i> Recent Donor History</h5>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead class="table-danger">
        <tr>
          <th>Donor Name</th>
          <th>Blood Group</th>
          <th>Quantity (ml)</th>
          <th>Date</th>
          <th>Disease</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($donation_history && $donation_history->num_rows > 0): ?>
          <?php while($d = $donation_history->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($d['donor_name']) ?></td>
              <td><?= htmlspecialchars($d['blood_group']) ?></td>
              <td><?= htmlspecialchars($d['quantity_ml']) ?></td>
              <td><?= htmlspecialchars($d['donation_date']) ?></td>
              <td><?= htmlspecialchars($d['disease']) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="5" class="text-center text-muted">No donations yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- 🏥 Recipient History -->
<div class="container table-container mb-5">
  <h5 class="text-danger mb-3"><i class="fas fa-hand-holding-medical"></i> Recent Recipient Requests</h5>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead class="table-danger">
        <tr>
          <th>Recipient Name</th>
          <th>Quantity (ml)</th>
          <th>Request Date</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($request_history && $request_history->num_rows > 0): ?>
          <?php while($r = $request_history->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($r['recipient_name']) ?></td>
              <td><?= htmlspecialchars($r['quantity_ml']) ?></td>
              <td><?= htmlspecialchars($r['request_date']) ?></td>
              <td><?= htmlspecialchars($r['status']) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="4" class="text-center text-muted">No recipient requests found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- 📊 Chart Script -->
<script>
const ctx = document.getElementById('bloodChart');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?= json_encode($blood_groups) ?>,
    datasets: [{
      label: 'Available Quantity (ml)',
      data: <?= json_encode($quantities) ?>,
      backgroundColor: [
        '#dc3545','#c82333','#e4606d','#ff6b81',
        '#f56565','#f87171','#e11d48','#b91c1c'
      ],
      borderRadius: 6
    }]
  },
  options: {
    scales: { y: { beginAtZero: true } },
    plugins: { legend: { display: false } }
  }
});
</script>

</body>
</html>
