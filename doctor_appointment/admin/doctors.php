<?php
session_start();
include '../includes/config.php';

// security
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

// delete doctor
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM doctors WHERE id=$id");
    header("Location: doctors.php");
    exit();
}

// toggle active / inactive
if(isset($_GET['toggle'])){
    $id = intval($_GET['toggle']);

    // get current status
    $q = mysqli_query($conn,"SELECT is_active FROM doctors WHERE id=$id");
    $row = mysqli_fetch_assoc($q);

    $new_status = ($row['is_active'] == 1) ? 0 : 1;

    mysqli_query($conn,"UPDATE doctors SET is_active=$new_status WHERE id=$id");
    header("Location: doctors.php");
    exit();
}

$res = mysqli_query($conn,"SELECT * FROM doctors ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Doctors</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f4f6f9;}
.page-title{
    background:linear-gradient(135deg,#3498db,#2c3e50);
    color:white;
    padding:20px;
    border-radius:8px;
}
.card{
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
.table th{
    background:#2c3e50;
    color:white;
}
</style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container mt-4">

<div class="page-title d-flex justify-content-between align-items-center">
    <h3>👨‍⚕️ Manage Doctors</h3>
    <a href="doctor_add.php" class="btn btn-light">➕ Add Doctor</a>
</div>

<div class="card p-3 mt-3">
<table class="table table-hover align-middle">
<tr>
<th>#</th>
<th>Name</th>
<th>Email</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php $i=1; while($d=mysqli_fetch_assoc($res)): ?>
<tr>
<td><?= $i++; ?></td>

<td><?= htmlspecialchars($d['name']); ?></td>

<td><?= htmlspecialchars($d['email']); ?></td>

<td>
<?php if($d['is_active']==1): ?>
    <span class="badge bg-success">Active</span>
<?php else: ?>
    <span class="badge bg-secondary">Inactive</span>
<?php endif; ?>
</td>

<td>
<a href="?toggle=<?= $d['id']; ?>" 
class="btn <?= ($d['is_active']==1)?'btn-warning':'btn-success'; ?> btn-sm">
<?= ($d['is_active']==1)?'Deactivate':'Activate'; ?>
</a>

<a onclick="return confirm('Remove this doctor?')"
href="?delete=<?= $d['id']; ?>"
class="btn btn-danger btn-sm">
Delete
</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<a href="dashboard.php">← Back</a>
</div>

</div>

</body>
</html>
