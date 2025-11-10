<?php
require 'includes/db.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $age = $_POST['age'];
  $gender = $_POST['gender'];
  $blood_group = $_POST['blood_group'];
  $contact = $_POST['contact_no'];
  $email = $_POST['email'];
  $address = $_POST['address'];

  $sql = "INSERT INTO Recipients (name, age, gender, blood_group, contact_no, email, address)
          VALUES ('$name', '$age', '$gender', '$blood_group', '$contact', '$email', '$address')";
  if ($conn->query($sql)) $msg = "✅ Recipient registered successfully!";
  else $msg = "❌ Error: " . $conn->error;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Register Recipient | DonorHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container mt-5">
  <div class="col-md-6 mx-auto form-card">
    <h2 class="text-center mb-4"><i class="fas fa-hospital-user"></i> Register Recipient</h2>
    <?php if($msg): ?><div class="alert alert-info text-center"><?= $msg ?></div><?php endif; ?>
    <form method="POST">
      <div class="mb-3"><input type="text" name="name" class="form-control" placeholder="Recipient Name" required></div>
      <div class="row">
        <div class="col-md-6 mb-3"><input type="number" name="age" class="form-control" placeholder="Age" required></div>
        <div class="col-md-6 mb-3">
          <select name="gender" class="form-select" required>
            <option value="">Gender</option><option>Male</option><option>Female</option><option>Other</option>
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
      <div class="mb-3"><input type="text" name="contact_no" class="form-control" placeholder="Contact No" required></div>
      <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="Email"></div>
      <div class="mb-3"><input type="text" name="address" class="form-control" placeholder="Address"></div>
      <button type="submit" class="btn btn-primary w-100">Register Recipient</button>
    </form>
<div class="text-center mt-3">
  <a href="index.php" class="btn btn-outline-secondary">
    <i class="fas fa-arrow-left"></i> Back
  </a>
</div>

</div>
</body>
</html>
