<?php
require 'includes/db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

$msg = '';

// Fetch recipients from the database
$recipients = $conn->query("SELECT recipient_id, name FROM Recipients ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recipient_id = intval($_POST['recipient_id']);
    $quantity_ml = intval($_POST['quantity_ml']);

    $bank_id = 1; // default bank, change as needed
    $request_date = date('Y-m-d');

    $sql = "INSERT INTO Requests (recipient_id, bank_id, request_date, quantity_ml, status)
            VALUES ('$recipient_id', '$bank_id', '$request_date', '$quantity_ml', 'Pending')";

    if ($conn->query($sql)) {
        $msg = "<div class='alert alert-success text-center'>✅ Request submitted successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger text-center'>❌ Error: " . htmlspecialchars($conn->error) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Make a Blood Request | DonorHub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  body {
    background-color: #f8f9fa;
    font-family: 'Poppins', sans-serif;
  }
  .navbar {
    background-color: #dc3545;
  }
  .navbar-brand {
    font-weight: bold;
    color: white !important;
  }
  .form-box {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    padding: 30px;
    margin-top: 50px;
  }
  .btn-custom {
    background-color: #dc3545;
    color: white;
    border: none;
    transition: 0.3s;
  }
  .btn-custom:hover {
    background-color: #b02a37;
  }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand"><i class="fas fa-tint"></i> DonorHub | Make a Request</a>
    <a href="admin_dashboard.php" class="btn btn-light btn-sm ms-auto">
      <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
  </div>
</nav>

<!-- Form Section -->
<div class="container col-md-6 form-box">
  <h3 class="text-center text-danger mb-4"><i class="fas fa-hand-holding-medical"></i> Make a Blood Request</h3>

  <?= $msg ?>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Select Recipient</label>
      <select name="recipient_id" class="form-select" required>
        <option value="">-- Select Recipient --</option>
        <?php if ($recipients && $recipients->num_rows > 0): ?>
          <?php while($r = $recipients->fetch_assoc()): ?>
            <option value="<?= $r['recipient_id'] ?>">
              <?= htmlspecialchars($r['name']) ?>
            </option>
          <?php endwhile; ?>
        <?php else: ?>
          <option disabled>No recipients found</option>
        <?php endif; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Quantity (ml)</label>
      <input name="quantity_ml" type="number" class="form-control" placeholder="Quantity in ml" min="100" required>
    </div>

    <button type="submit" class="btn btn-custom w-100">
      <i class="fas fa-paper-plane"></i> Submit Request
    </button>
  </form>

  <div class="text-center mt-4">
    <a href="index.php" class="btn btn-outline-secondary">
      <i class="fas fa-home"></i> Back to Home
    </a>
  </div>
</div>

</body>
</html>
