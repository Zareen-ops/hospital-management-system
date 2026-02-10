<?php
include '../includes/config.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['patient_id'])) {
    header("Location: ../patient/dashboard.php");
    exit();
}

$error = '';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone = clean_input($_POST['phone'], $conn);
    $password = clean_input($_POST['password'], $conn);
    
    // Basic validation
    if (empty($phone) || empty($password)) {
        $error = "Please enter phone and password";
    } else {
        // Check patient in database
        $sql = "SELECT * FROM patients WHERE phone = '$phone'";
        $result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($result) == 1) {
            $patient = mysqli_fetch_assoc($result);
            
            // Verify password
            if (password_verify($password, $patient['password'])) {
                // Set session variables
                $_SESSION['patient_id'] = $patient['id'];
                $_SESSION['patient_name'] = $patient['full_name'];
                $_SESSION['patient_phone'] = $patient['phone'];
                
                // Redirect to dashboard
                header("Location: ../patient/dashboard.php");
                exit();
            } else {
                $error = "Incorrect password";
            }
        } else {
            $error = "No account found with this phone number";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Login</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .login-container {
            max-width: 400px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        .login-header {
            background: #2c3e50;
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .login-form {
            padding: 30px;
        }
        
        .btn-login {
            background: #3498db;
            border: none;
            padding: 12px;
            font-size: 18px;
            width: 100%;
        }
        
        .btn-login:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="login-container">
                    <!-- Header -->
                    <div class="login-header">
                        <h2><i class="fas fa-sign-in-alt"></i> Patient Login</h2>
                        <p class="mb-0">Access your account</p>
                    </div>
                    
                    <!-- Login Form -->
                    <div class="login-form">
                        <!-- Error Message -->
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <!-- Phone Number -->
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" name="phone" 
                                       placeholder="03001234567" required 
                                       value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>">
                            </div>
                            
                            <!-- Password -->
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            
                            <!-- Remember Me -->
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>
                            
                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-login btn-primary mb-3">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </button>
                            
                            <!-- Links -->
                            <div class="text-center">
                                <p>New user? <a href="register.php">Register here</a></p>
                                <p><a href="../index.php">← Back to Home</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>