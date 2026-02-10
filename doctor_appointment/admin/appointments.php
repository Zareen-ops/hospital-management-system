<?php
session_start();
include '../includes/config.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$sql = "SELECT 
            a.appointment_date,
            a.status,
            p.full_name AS patient_name,
            d.name AS doctor_name
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        JOIN doctors d ON a.doctor_id = d.id
        ORDER BY a.appointment_date DESC";

$res = mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>Appointments</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
}
.page-title{
    background: linear-gradient(135deg, #3498db, #2c3e50);
    color:white;
    padding:25px;
    border-radius:8px;
    margin-bottom:20px;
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

<div class="container mt-4">
<h2>All Appointments</h2>

<table class="table table-bordered">
<tr>
<th>Patient</th>
<th>Doctor</th>
<th>Date</th>
<th>Status</th>
</tr>

<?php while($a=mysqli_fetch_assoc($res)): ?>
<tr>
<td><?= $a['patient_name']; ?></td>
<td><?= $a['doctor_name']; ?></td>
<td><?= $a['appointment_date']; ?></td>
<td><?= ucfirst($a['status']); ?></td>
</tr>
<?php endwhile; ?>

</table>

<a href="dashboard.php">← Back</a>
</div>
</body>
</html>
