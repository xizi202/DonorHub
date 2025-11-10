<?php
require 'includes/db.php';
$msg = '';
$msg_type = ''; // to style success/error messages

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $age = (int)$_POST['age'];
    $gender = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $diseases = strtolower(trim($_POST['diseases'])); // Normalize to lowercase

    // ❌ Disqualifying medical conditions
    $disqualify_keywords = [
        "hiv", "aids", "hepatitis", "cancer", "heart", "cardiac",
        "kidney", "liver", "surgery", "operation", "pregnant", "pregnancy",
        "tattoo", "piercing", "malaria", "cold", "fever", "flu",
        "covid", "infection", "syphilis", "tuberculosis"
    ];

    $is_ineligible = false;
    $reason = "";

    // 🔍 Age check
    if ($age < 18 || $age > 65) {
        $is_ineligible = true;
        $reason = "Donor age must be between 18 and 65 years.";
    }

    // 🔍 Disease keyword check
    foreach ($disqualify_keywords as $keyword) {
        if (strpos($diseases, $keyword) !== false) {
            $is_ineligible = true;
            $reason = "You are not eligible to donate blood due to medical condition: " . ucfirst($keyword) . ".";
            break;
        }
    }

    if ($is_ineligible) {
        // ❌ Show error on the same page
        $msg = "❌ Not Eligible to Donate Blood. " . $reason;
        $msg_type = "danger";
    } else {
        // ✅ Eligible, insert into database
        $sql = "INSERT INTO donors (name, age, gender, blood_group, contact_no, email, address, diseases)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sissssss", $name, $age, $gender, $blood_group, $contact, $email, $address, $diseases);

        if ($stmt->execute()) {
            $msg = "✅ Donor registered successfully! You are eligible to donate blood.";
            $msg_type = "success";
        } else {
            $msg = "❌ Error: " . $stmt->error;
            $msg_type = "danger";
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Register Donor | DonorHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container mt-5">
  <div class="col-md-6 mx-auto form-card shadow p-4 rounded">
    <h2 class="text-center mb-4"><i class="fas fa-user-plus"></i> Register Donor</h2>

    <?php if($msg): ?>
      <div class="alert alert-<?= $msg_type ?> text-center fw-bold">
        <?= $msg ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div class="row">
        <div class="col-md-6 mb-3">
          <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>
        <div class="col-md-3 mb-3">
          <input type="number" name="age" class="form-control" placeholder="Age" required>
        </div>
        <div class="col-md-3 mb-3">
          <select name="gender" class="form-select" required>
            <option value="">Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
          </select>
        </div>
      </div>

      <div class="mb-3">
        <select name="blood_group" class="form-select" required>
          <option value="">Select Blood Group</option>
          <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
          <option>AB+</option><option>AB-</option><option>O+</option><option>O-</option>
        </select>
      </div>

      <div class="mb-3">
        <input type="text" name="contact" class="form-control" placeholder="Contact No" required>
      </div>

      <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email">
      </div>

      <div class="mb-3">
        <input type="text" name="address" class="form-control" placeholder="Address">
      </div>

      <!-- Diseases Field -->
      <div class="mb-3">
        <label for="diseases" class="form-label">Any Diseases or Health Conditions?</label>
        <textarea class="form-control" id="diseases" name="diseases"
          placeholder="List any medical conditions (e.g., fever, hepatitis, surgery...)" rows="3"></textarea>
        <small class="text-danger">
          ⚠️ Note: People with HIV, Hepatitis, Cancer, Heart/Kidney/Liver diseases, recent surgeries or infections
          cannot donate blood.
        </small>
      </div>

      <button type="submit" class="btn btn-primary w-100">Register Donor</button>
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
