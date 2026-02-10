<?php 
session_start();
include '../includes/config.php';

$error = '';

// agar admin already login hai
if(isset($_SESSION['admin_id'])){
    header("Location: dashboard.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if(empty($email) || empty($password)){
        $error = "Please enter email and password";
    }else{

$sql = "SELECT * FROM admins WHERE email = '$email' LIMIT 1";
        $res = mysqli_query($conn, $sql);

        if(mysqli_num_rows($res) == 1){

            $admin = mysqli_fetch_assoc($res);

            // password verify (hashed password)
            if(password_verify($password, $admin['password'])){

                $_SESSION['admin_id']   = $admin['id'];
                $_SESSION['admin_name'] = $admin['email'];


                header("Location: dashboard.php");
                exit();

            }else{
                $error = "Invalid email or password";
            }

        }else{
            $error = "Invalid email or password";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 col-md-4 mx-auto shadow">
        <h3 class="text-center mb-3">Admin Login</h3>

        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

       <form method="POST">
    <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Admin Email" required>
    </div>

    <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>

    <button class="btn btn-primary w-100">Login</button>
</form>

    </div>
</div>

</body>
</html>
