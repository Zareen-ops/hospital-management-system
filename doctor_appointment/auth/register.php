<?php
include '../includes/config.php';

$error = '';
$success = '';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $full_name = clean_input($_POST['full_name'], $conn);
    $phone = clean_input($_POST['phone'], $conn);
    $email = clean_input($_POST['email'], $conn);
    $password = clean_input($_POST['password'], $conn);
    $confirm_password = clean_input($_POST['confirm_password'], $conn);
    $gender = clean_input($_POST['gender'], $conn);
    $age = clean_input($_POST['age'], $conn);
    
    // Validation
    if (empty($full_name) || empty($phone) || empty($password)) {
        $error = "Required fields cannot be empty";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif (strlen($phone) < 11) {
        $error = "Phone number must be at least 11 digits";
    } else {
        // Check if phone already exists
        $check_sql = "SELECT id FROM patients WHERE phone = '$phone'";
        $check_result = mysqli_query($conn, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = "Phone number already registered";
        } else {
            // Hash password for security
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert into database
            $sql = "INSERT INTO patients (full_name, phone, email, password, gender, age) 
                    VALUES ('$full_name', '$phone', '$email', '$hashed_password', '$gender', '$age')";
            
            if (mysqli_query($conn, $sql)) {
                $success = "Registration successful! You can now login.";
                // Redirect to login page after 2 seconds
                header("refresh:2; url=login.php");
            } else {
                $error = "Registration error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .register-container {
            max-width: 500px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        .register-header {
            background: #2c3e50;
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .register-form {
            padding: 30px;
        }
        
        .form-label {
            font-weight: bold;
        }
        
        .btn-register {
            background: #27ae60;
            border: none;
            padding: 12px;
            font-size: 18px;
            width: 100%;
        }
        
        .btn-register:hover {
            background: #219653;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="register-container">
                    <!-- Header -->
                    <div class="register-header">
                        <h2><i class="fas fa-user-plus"></i> Patient Registration</h2>
                        <p class="mb-0">Create account to book appointments</p>
                    </div>
                    
                    <!-- Registration Form -->
                    <div class="register-form">
                        <!-- Display Messages -->
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <!-- Full Name -->
                            <div class="mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" class="form-control" name="full_name" 
                                       value="<?php echo isset($_POST['full_name']) ? $_POST['full_name'] : ''; ?>" 
                                       required>
                            </div>
                            
                            <!-- Phone and Age -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control" name="phone" 
                                           value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>" 
                                           placeholder="03001234567" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Age</label>
                                    <input type="number" class="form-control" name="age" 
                                           value="<?php echo isset($_POST['age']) ? $_POST['age'] : ''; ?>" 
                                           min="1" max="120">
                                </div>
                            </div>
                            
                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label">Email (Optional)</label>
                                <input type="email" class="form-control" name="email" 
                                       value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>">
                            </div>
                            
                            <!-- Gender -->
                            <div class="mb-3">
                                <label class="form-label">Gender</label>
                                <select class="form-select" name="gender">
                                    <option value="">-- Select Gender --</option>
                                    <option value="Male" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                                    <option value="Other" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            
                            <!-- Passwords -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Password *</label>
                                    <input type="password" class="form-control" name="password" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Confirm Password *</label>
                                    <input type="password" class="form-control" name="confirm_password" required>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-register btn-success mb-3">
                                <i class="fas fa-user-plus"></i> Register Now
                            </button>
                            
                            <!-- Links -->
                            <div class="text-center">
                                <p>Already have an account? <a href="login.php">Login here</a></p>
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
    
    <script>
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            let password = document.querySelector('input[name="password"]').value;
            let confirm = document.querySelector('input[name="confirm_password"]').value;
            
            if (password.length < 6) {
                alert("Password must be at least 6 characters");
                e.preventDefault();
            } else if (password !== confirm) {
                alert("Passwords do not match");
                e.preventDefault();
            }
        });
    </script>
</body>
</html>