<?php
session_start();
include '../includes/config.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$id = $_SESSION['admin_id'];

$res = mysqli_query($conn,"SELECT * FROM admins WHERE id='$id'");
$admin = mysqli_fetch_assoc($res);

$name  = $admin['name'];
$image = $admin['image'] ?: 'default.png';
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f4f6f9;font-family:Segoe UI}
.wrapper{display:flex;min-height:100vh}
.sidebar{
    width:260px;background:#1f2d3d;color:#fff;padding:20px;text-align:center
}
.profile-pic{
    width:100px;height:100px;border-radius:50%;
    border:3px solid #fff;object-fit:cover;cursor:pointer
}
.sidebar a{
    display:block;color:#cfd8dc;padding:12px;border-radius:8px;
    margin:6px 0;text-decoration:none
}
.sidebar a:hover{background:#3498db;color:#fff}
.main{flex:1;padding:30px}
.top-title{
    background:linear-gradient(135deg,#3498db,#2c3e50);
    color:#fff;padding:25px;border-radius:12px;margin-bottom:30px
}
.card{border-radius:15px;box-shadow:0 8px 20px rgba(0,0,0,.12)}
</style>
</head>

<body>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">

<form action="upload_profile.php" method="POST" enctype="multipart/form-data">
<label>
<img src="uploads/<?= $image ?>" class="profile-pic">

<input type="file" name="profile" hidden onchange="this.form.submit()">
</label>
</form>

<h5 class="mt-3"><?= htmlspecialchars($name) ?></h5>
<small>Administrator</small>

<hr>

<a href="dashboard.php">🏠 Dashboard</a>
<a href="doctors.php">👨‍⚕️ Doctors</a>
<a href="patients.php">🧑‍🤝‍🧑 Patients</a>
<a href="appointments.php">📅 Appointments</a>
<a href="change_password.php">🔐 Change Password</a>
<a href="logout.php" class="text-danger">🚪 Logout</a>

</div>

<!-- MAIN -->
<div class="main">

<div class="top-title">
<h3>Welcome, <?= htmlspecialchars($name) ?></h3>
<p>Hospital Management System</p>
</div>

<div class="row">
<div class="col-md-4 mb-4">
<div class="card p-4 text-center">
<h4>👨‍⚕️ Doctors</h4>
<a href="doctors.php" class="btn btn-primary">Manage</a>
</div>
</div>

<div class="col-md-4 mb-4">
<div class="card p-4 text-center">
<h4>🧑‍🤝‍🧑 Patients</h4>
<a href="patients.php" class="btn btn-success">View</a>
</div>
</div>

<div class="col-md-4 mb-4">
<div class="card p-4 text-center">
<h4>📅 Appointments</h4>
<a href="appointments.php" class="btn btn-warning">Check</a>
</div>
</div>
</div>

</div>
</div>

</body>
</html>
