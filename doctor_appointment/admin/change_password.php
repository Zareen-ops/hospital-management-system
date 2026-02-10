<?php
session_start();
include '../includes/config.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Change Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="card col-md-4 mx-auto p-4 shadow">

<h4 class="text-center mb-3">Change Password</h4>

<form method="POST" action="update_password.php">
    <input type="password" name="old_password" class="form-control mb-2" placeholder="Old Password" required>
    <input type="password" name="new_password" class="form-control mb-2" placeholder="New Password" required>
    <button class="btn btn-primary w-100">Update Password</button>
</form>

<a href="dashboard.php" class="d-block text-center mt-3">← Back</a>

</div>
</div>

</body>
</html>
