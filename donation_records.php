<?php
require 'includes/db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set('Asia/Kolkata');

// Fetch all donation records
$sql = "
SELECT d.name AS donor_name, d.blood_group, dn.donation_date, dn.disease
FROM Donations dn
JOIN Donors d ON dn.donor_id = d.donor_id
ORDER BY dn.donation_date DESC
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Donors Donation History | DonorHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: "Poppins", sans-serif;
    }
    .navbar {
      background-color: #dc3545;
    }
    .navbar-brand {
      font-weight: bold;
      color: white !important;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .table th {
      background-color: #dc3545;
      color: white;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand"><i class="fas fa-tint"></i> DonorHub | Donation History</a>
    <a href="admin_dashboard.php" class="btn btn-light btn-sm ms-auto"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
  </div>
</nav>

<!-- Main Content -->
<div class="container mt-5">
  <h2 class="text-center text-danger mb-4"><i class="fas fa-history"></i> Donor Donation History</h2>

  <?php if ($result->num_rows > 0): ?>
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead>
        <tr class="text-center">
          <th>Donor Name</th>
          <th>Blood Group</th>
          <th>Donation Date</th>
          <th>Disease (if any)</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr class="text-center">
          <td><?= htmlspecialchars($row['donor_name']) ?></td>
          <td><?= htmlspecialchars($row['blood_group']) ?></td>
          <td><?= date('d M Y', strtotime($row['donation_date'])) ?></td>
          <td><?= htmlspecialchars($row['disease']) ?></td>
          <td>
            <?php
              if (strtolower($row['disease']) == 'no') {
                  echo "<span class='badge bg-success'>Healthy</span>";
              } else {
                  echo "<span class='badge bg-danger'>Not Eligible</span>";
              }
            ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <?php else: ?>
    <div class="alert alert-warning text-center">No donation records found.</div>
  <?php endif; ?>

  <div class="text-center mt-4">
    <a href="donation_history.php" class="btn btn-outline-danger"><i class="fas fa-user-clock"></i> Check Eligibility Page</a>
  </div>
</div>

</body>
</html>
