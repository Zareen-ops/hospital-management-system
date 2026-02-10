<?php
session_start();
include '../includes/config.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$msg='';

if($_SERVER['REQUEST_METHOD']=='POST'){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=password_hash($_POST['password'],PASSWORD_DEFAULT);
    $phone=$_POST['phone'] ?? NULL;
    $specialization=$_POST['specialization'] ?? '';
    $qualification=$_POST['qualification'] ?? '';
    $fees=$_POST['fees'] ?? 0;
    $available_days=$_POST['available_days'] ?? 'Mon-Fri';
    $start_time=$_POST['start_time'] ?? '09:00:00';
    $end_time=$_POST['end_time'] ?? '17:00:00';

    // ✅ Column name change: 'status' -> 'is_active'
    mysqli_query($conn,"INSERT INTO doctors(name,email,password,phone,specialization,qualification,fees,available_days,start_time,end_time,is_active)
    VALUES('$name','$email','$password','$phone','$specialization','$qualification','$fees','$available_days','$start_time','$end_time',1)");

    $msg="Doctor added successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Doctor</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f4f6f9;}
.card{border-radius:12px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
</style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container mt-4 col-md-8">

<div class="card p-4">
<h3>Add Doctor</h3>

<?php if($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>

<form method="POST">
<div class="row">
    <div class="col-md-6">
        <input class="form-control mb-2" name="name" placeholder="Doctor Full Name" required>
    </div>
    <div class="col-md-6">
        <input class="form-control mb-2" name="email" type="email" placeholder="Email Address" required>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
    </div>
    <div class="col-md-6">
        <input class="form-control mb-2" name="phone" placeholder="Phone Number">
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <input class="form-control mb-2" name="specialization" placeholder="Specialization">
    </div>
    <div class="col-md-6">
        <input class="form-control mb-2" name="qualification" placeholder="Qualification">
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <input class="form-control mb-2" name="fees" type="number" placeholder="Consultation Fee">
    </div>
    <div class="col-md-4">
        <input class="form-control mb-2" name="available_days" placeholder="Available Days (e.g., Mon-Fri)">
    </div>
    <div class="col-md-4">
        <input class="form-control mb-2" name="start_time" type="time" placeholder="Start Time">
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <input class="form-control mb-2" name="end_time" type="time" placeholder="End Time">
    </div>
</div>

<button class="btn btn-primary w-100 mt-2">Add Doctor</button>
</form>

<a href="doctors.php" class="d-block mt-2">← Back to Doctors List</a>
</div>

</div>
</body>
</html>