<?php
$password = "123456"; // user ka original password

$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

echo $hashedPassword;
?>
