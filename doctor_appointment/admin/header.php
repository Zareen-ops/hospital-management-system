<?php
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Admin Panel</a>

    <div class="d-flex">
      <span class="text-white me-3">
        👋 <?php echo $_SESSION['admin_name']; ?>
      </span>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>
