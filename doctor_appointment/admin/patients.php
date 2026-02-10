<?php
session_start();
include '../includes/config.php';
include 'header.php';

$res = mysqli_query($conn,"SELECT * FROM patients");
?>
<!DOCTYPE html>
<html>
<head>
<title>Patients</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f4f6f9;}
.card{border-radius:12px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
.table th{background:#2c3e50;color:white;}
</style>
</head>
<body>

<div class="container mt-4">

<div class="page-title">
<h3>🧑 Patients List</h3>
</div>

<div class="card p-3">
<table class="table table-hover">
<tr>
<th>#</th>
<th>Name</th>
<th>Phone</th>
</tr>

<?php $i=1; while($p=mysqli_fetch_assoc($res)): ?>
<tr>
<td><?= $i++; ?></td>
<td><?= $p['full_name']; ?></td>
<td><?= $p['phone']; ?></td>
</tr>
<?php endwhile; ?>

</table><a href="dashboard.php">← Back</a>
</div>

</div>
</body>
</html>
