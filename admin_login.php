<?php
require 'includes/db.php';
session_start();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string($_POST['password']);

    $sql = "SELECT * FROM Admins WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $error = "<div class='alert alert-danger text-center'>❌ Invalid Username or Password</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login | DonorHub</title>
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
    color: #fff !important;
    font-weight: bold;
  }
  .login-box {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    padding: 30px;
    margin-top: 100px;
  }
  .btn-custom {
    background-color: #dc3545;
    color: white;
    border: none;
  }
  .btn-custom:hover {
    background-color: #b02a37;
  }
</style>
</head>
<body>

<nav class="navbar">
  <div class="container-fluid">
    <a class="navbar-brand"><i class="fas fa-user-shield"></i> DonorHub | Admin Login</a>
  </div>
</nav>

<div class="container col-md-4 login-box">
  <h3 class="text-center text-danger mb-4">
    <i class="fas fa-lock"></i> Admin Login
  </h3>

  <?= $error ?>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" placeholder="Enter username" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" placeholder="Enter password" required>
    </div>
    <button type="submit" class="btn btn-custom w-100">
      <i class="fas fa-sign-in-alt"></i> Login
    </button>
  </form>
</div>

</body>
</html>
