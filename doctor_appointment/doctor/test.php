<?php
session_start();
include '../includes/config.php';

$error = '';

if (isset($_SESSION['doctor_id'])) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // DEBUG: Dekhte hain kya data aa raha hai
    echo "<div style='background:#f0f0f0; padding:10px; margin:10px;'>";
    echo "DEBUG INFO:<br>";
    echo "Email entered: $email<br>";
    echo "Password entered: $password<br>";
    echo "</div>";

    $sql = "SELECT * FROM doctors WHERE email='$email' AND is_active=1 LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo "Query error: " . mysqli_error($conn);
    } elseif (mysqli_num_rows($result) == 1) {
        $doctor = mysqli_fetch_assoc($result);
        
        // More debug info
        echo "<div style='background:#e0e0e0; padding:10px; margin:10px;'>";
        echo "Doctor found:<br>";
        echo "ID: " . $doctor['id'] . "<br>";
        echo "Name: " . $doctor['name'] . "<br>";
        echo "Email: " . $doctor['email'] . "<br>";
        echo "Password hash from DB: " . $doctor['password'] . "<br>";
        echo "</div>";
        
        // Password verify
        if (password_verify($password, $doctor['password'])) {
            echo "<div style='background:#90EE90; padding:10px; margin:10px;'>";
            echo "✅ Password verified successfully!<br>";
            echo "</div>";
            
            $_SESSION['doctor_id'] = $doctor['id'];
            $_SESSION['doctor_name'] = $doctor['name'];
            
            echo "<script>alert('Login successful! Redirecting...'); 
                  window.location='dashboard.php';</script>";
            exit();
        } else {
            echo "<div style='background:#FFB6C1; padding:10px; margin:10px;'>";
            echo "❌ Password verification FAILED!<br>";
            echo "Trying to verify '$password' with hash in DB<br>";
            echo "</div>";
            $error = "❌ Invalid Password";
        }
    } else {
        echo "<div style='background:#FFB6C1; padding:10px; margin:10px;'>";
        echo "❌ No doctor found with email: $email<br>";
        echo "Or doctor is inactive<br>";
        echo "</div>";
        $error = "❌ Doctor not found or inactive";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Doctor Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background: linear-gradient(135deg,#11998e,#38ef7d);
    height:100vh;
    display:flex;
    align-items:center;
}
.login-box{
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
}
</style>
</head>
<body>

<div class="container">
<div class="row justify-content-center">
<div class="col-md-4">
<div class="login-box">

<h3 class="text-center mb-4">Doctor Login</h3>

<?php if($error): ?>
<div class="alert alert-danger text-center"><?= $error ?></div>
<?php endif; ?>

<!-- TEST CREDENTIALS -->
<div class="alert alert-info">
    <strong>Test Credentials:</strong><br>
    Email: drahmed@test.com<br>
    Password: doctor123
</div>

<form method="POST" action="">
    <div class="mb-3">
        <label>Email:</label>
        <input type="email" name="email" class="form-control" placeholder="Email" required 
               value="drahmed@test.com">
    </div>
    <div class="mb-3">
        <label>Password:</label>
        <input type="password" name="password" class="form-control" placeholder="Password" required 
               value="doctor123">
    </div>
    <button type="submit" class="btn btn-success w-100">Login</button>
</form>

</div>
</div>
</div>
</div>

</body>
</html>