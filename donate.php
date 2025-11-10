<?php
require 'includes/db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $donor_id = (int)$_POST['donor_id'];
  $bank_id = (int)$_POST['bank_id'];
  $quantity = (int)$_POST['quantity_ml'];
  $date = $_POST['donation_date'];

  // 🩸 1️⃣ Get donor details
  $donor_query = $conn->query("SELECT name, blood_group, diseases FROM Donors WHERE donor_id = $donor_id");
  if ($donor_query->num_rows === 0) {
    $msg = "❌ Invalid donor selected.";
  } else {
    $donor = $donor_query->fetch_assoc();
    $blood_group = strtoupper(trim($donor['blood_group']));
    $disease = strtolower(trim($donor['diseases']));

    // 🚫 2️⃣ Restrict donors with diseases
    if ($disease !== 'no' && $disease !== '') {
      $msg = "⚠️ Donor cannot donate due to medical condition.";
    } else {
      // 🕒 3️⃣ Check last donation (3-month restriction)
      $recent = $conn->query("SELECT donation_date FROM Donations WHERE donor_id = $donor_id ORDER BY donation_date DESC LIMIT 1");
      if ($recent->num_rows > 0) {
        $last_donation = $recent->fetch_assoc()['donation_date'];
        if (strtotime($last_donation) > strtotime('-3 months')) {
          $msg = "⚠️ Donor must wait 3 months between donations. Last donated on $last_donation.";
        }
      }

      // ✅ 4️⃣ Proceed if allowed
      if ($msg === '') {
        $stmt = $conn->prepare("INSERT INTO Donations (donor_id, bank_id, donation_date, quantity_ml, disease) VALUES (?, ?, ?, ?, ?)");
        $disease_text = 'No';
        $stmt->bind_param("iisis", $donor_id, $bank_id, $date, $quantity, $disease_text);
        if ($stmt->execute()) {

          // 🧮 5️⃣ Update inventory for this bank and blood group
          $check = $conn->prepare("SELECT inventory_id FROM Inventory WHERE bank_id = ? AND blood_group = ?");
          $check->bind_param("is", $bank_id, $blood_group);
          $check->execute();
          $result = $check->get_result();

          if ($result->num_rows > 0) {
            // Update existing stock
            $update = $conn->prepare("UPDATE Inventory SET quantity_ml = quantity_ml + ?, last_updated = NOW() WHERE bank_id = ? AND blood_group = ?");
            $update->bind_param("iis", $quantity, $bank_id, $blood_group);
            $update->execute();
            $update->close();
          } else {
            // Add new record
            $insert = $conn->prepare("INSERT INTO Inventory (bank_id, blood_group, quantity_ml, last_updated) VALUES (?, ?, ?, NOW())");
            $insert->bind_param("isi", $bank_id, $blood_group, $quantity);
            $insert->execute();
            $insert->close();
          }

          $msg = "✅ Donation recorded and inventory updated successfully!";
        } else {
          $msg = "❌ Error: " . $stmt->error;
        }
        $stmt->close();
      }
    }
  }
}

// 🔽 Fetch dropdown data
$donors = $conn->query("SELECT donor_id, name FROM Donors ORDER BY name ASC");
$banks = $conn->query("SELECT bank_id, name FROM Blood_Banks ORDER BY name ASC");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Register Donation | DonorHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
    .form-card {
      background: #fff; padding: 25px; border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    h2 { color: #dc3545; }
    .btn-primary {
      background-color: #dc3545; border: none;
    }
    .btn-primary:hover {
      background-color: #bb2d3b;
    }
  </style>
</head>
<body>
<div class="container mt-5">
  <div class="col-md-6 mx-auto form-card">
    <h2 class="text-center mb-4"><i class="fas fa-hand-holding-heart"></i> Register Donation</h2>
    <?php if($msg): ?><div class="alert alert-info text-center"><?= $msg ?></div><?php endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Select Donor</label>
        <select name="donor_id" class="form-select" required>
          <option value="">Select Donor</option>
          <?php while($d = $donors->fetch_assoc()): ?>
            <option value="<?= $d['donor_id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Select Blood Bank</label>
        <select name="bank_id" class="form-select" required>
          <option value="">Select Blood Bank</option>
          <?php while($b = $banks->fetch_assoc()): ?>
            <option value="<?= $b['bank_id'] ?>"><?= htmlspecialchars($b['name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Quantity (ml)</label>
        <input type="number" name="quantity_ml" class="form-control" placeholder="Enter quantity (ml)" min="100" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Donation Date</label>
        <input type="date" name="donation_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">Record Donation</button>
    </form>

    <div class="text-center mt-3">
      <a href="index.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back
      </a>
    </div>
  </div>
</div>
</body>
</html>
