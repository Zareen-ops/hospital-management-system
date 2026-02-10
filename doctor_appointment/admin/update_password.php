<?php
session_start();
include '../includes/config.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$admin_id     = $_SESSION['admin_id'];
$old_password = $_POST['old_password'];
$new_password = $_POST['new_password'];

// admin ka current password lao
$sql = "SELECT password FROM admins WHERE id = $admin_id";
$res = mysqli_query($conn, $sql);
$admin = mysqli_fetch_assoc($res);

// old password check
if(password_verify($old_password, $admin['password'])){

    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);

    mysqli_query($conn,
        "UPDATE admins SET password='$new_hash' WHERE id=$admin_id"
    );

    echo "<script>
        alert('Password updated successfully');
        window.location='dashboard.php';
    </script>";

}else{
    echo "<script>
        alert('Old password incorrect');
        window.location='change_password.php';
    </script>";
}
