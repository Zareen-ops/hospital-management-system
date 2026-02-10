<?php
session_start();
include '../includes/config.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];

if(isset($_FILES['profile']) && $_FILES['profile']['error'] == 0){

    $file = $_FILES['profile'];
    $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    $allowed = ['jpg','jpeg','png'];

    if(in_array($ext, $allowed)){

        // uploads folder ka correct path
        $folder = __DIR__ . '/uploads/';

        if(!is_dir($folder)){
            mkdir($folder, 0777, true);
        }

        $filename = 'admin_'.$admin_id.'.'.$ext;
        $fullpath = $folder . $filename;

        move_uploaded_file($file['tmp_name'], $fullpath);

        mysqli_query($conn,
            "UPDATE admins SET image='$filename' WHERE id='$admin_id'"
        );
    }
}

header("Location: dashboard.php");
exit();
