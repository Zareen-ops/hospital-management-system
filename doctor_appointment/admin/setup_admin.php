<?php
include '../includes/config.php';

/*
IMPORTANT:
- Ye file sirf 1 dafa use hogi
- Password change karne ke liye
*/

$email = "admin@gmail.com";
$password = "admin123"; // <<< apni marzi ka password

$hashed = password_hash($password, PASSWORD_DEFAULT);

// check agar admin pehle se hai
$check = mysqli_query($conn, "SELECT * FROM admins");
if(mysqli_num_rows($check) > 0){
    die("Admin already exists ❌");
}

// insert admin
$sql = "INSERT INTO admins (email, password) VALUES ('$email', '$hashed')";
mysqli_query($conn, $sql);

echo "Admin created successfully ✅";
