<?php
require 'includes/db.php';
date_default_timezone_set('Asia/Kolkata');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $donor_id = $_POST['donor_id'];
    $blood_group = $_POST['blood_group'];
    $disease = trim($_POST['disease']);
    $today = date('Y-m-d');

    // Check last donation date
    $check = $conn->query("SELECT donation_date FROM Donations WHERE donor_id = '$donor_id' ORDER BY donation_date DESC LIMIT 1");

    if ($check->num_rows > 0) {
        $row = $check->fetch_assoc();
        $last_date = new DateTime($row['donation_date']);
        $current_date = new DateTime($today);
        $diff = $current_date->diff($last_date)->days;

        if ($diff < 90) {
            $message = "⚠️ Donor must wait at least 3 months before donating again. Last donated on " . $last_date->format('d M Y');
        } elseif (strtolower($disease) != 'no') {
            $message = "❌ Donor cannot donate due to reported disease: $disease.";
        } else {
            $conn->query("INSERT INTO Donations (donor_id, blood_group, donation_date, disease) VALUES ('$donor_id', '$blood_group', '$today', '$disease')");
            $message = "✅ Donation recorded successfully!";
        }
    } else {
        if (strtolower($disease) != 'no') {
            $message = "❌ Donor cannot donate due to reported disease: $disease.";
        } else {
            $conn->query("INSERT INTO Donations (donor_id, blood_group, donation_date, disease) VALUES ('$donor_id', '$blood_group', '$today', '$disease')");
            $message = "✅ First donation recorded successfully!";
        }
    }
}

// Fetch all donors with their last donation
$sql = "
SELECT d.donor_id, d.name, d.blood_group, 
       (SELECT MAX(donation_date) FROM Donations WHERE donor_id = d.donor_id) AS last_donation_date
FROM Donors d
ORDER BY d.name ASC
";
$result = $conn->query($sql);
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Donation History | DonorHub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="container mt-4">
  <h2 class="text-center text-danger mb-4"><i class="fas fa-history"></i> Donation History & Eligibility</h2>

  <?php if($message): ?>
  <div class="alert alert-info text-center"><?= $message ?></div>
  <?php endif; ?>

  <form method="POST" class="mb-4">
    <div class="row">
      <div class="col-md-4">
        <label class="form-label">Select Donor</label>
        <select name="donor_id" class="form-select" required>
          <option value="">Select donor</option>
          <?php
          $donors = $conn->query("SELECT donor_id, name FROM Donors");
          while($d = $donors->fetch_assoc()):
          ?>
          <option value="<?= $d['donor_id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Blood Group</label>
        <input type="text" name="blood_group" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Disease (if any)</label>
        <input type="text" name="disease" class="form-control" placeholder="No if healthy" required>
      </div>
      <div class="col-md-2 align-self-end">
        <button type="submit" class="btn btn-danger w-100">Record Donation</button>
      </div>
    </div>
  </form>

  <h4 class="text-secondary">🩸 Donation History</h4>
  <table class="table table-bordered table-striped mt-3">
    <thead class="table-dark">
      <tr>
        <th>Donor Name</th>
        <th>Blood Group</th>
        <th>Last Donation Date</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['blood_group']) ?></td>
        <td><?= $row['last_donation_date'] ? date('d M Y', strtotime($row['last_donation_date'])) : 'Never Donated' ?></td>
        <td>
          <?php
          if(!$row['last_donation_date']) {
              echo "<span class='badge bg-success'>Eligible</span>";
          } else {
              $diff = (new DateTime())->diff(new DateTime($row['last_donation_date']))->days;
              echo ($diff >= 90) ? "<span class='badge bg-success'>Eligible</span>" : "<span class='badge bg-warning text-dark'>Wait " . (90 - $diff) . " days</span>";
          }
          ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <div class="text-center mt-4">
    <a href="admin_dashboard.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
  </div>
</div>
</body>
</html>
