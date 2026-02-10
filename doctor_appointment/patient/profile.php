<?php
// Enable errors
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include config
include '../includes/config.php';

// Check login
if (!isset($_SESSION['patient_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Get patient details
$patient_id = $_SESSION['patient_id'];
$sql = "SELECT * FROM patients WHERE id = '$patient_id'";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database error: " . mysqli_error($conn));
}

$patient = mysqli_fetch_assoc($result);

$message = '';
$message_type = '';

// Update profile
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    
    // Update query
    $update_sql = "UPDATE patients SET 
                   full_name = '$full_name',
                   email = '$email',
                   gender = '$gender',
                   age = '$age'
                   WHERE id = '$patient_id'";
    
    if (mysqli_query($conn, $update_sql)) {
        // Update session
        $_SESSION['patient_name'] = $full_name;
        
        $message = "Profile updated successfully!";
        $message_type = "success";
        
        // Refresh patient data
        $result = mysqli_query($conn, $sql);
        $patient = mysqli_fetch_assoc($result);
    } else {
        $message = "Error updating profile: " . mysqli_error($conn);
        $message_type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            padding-top: 70px;
        }
        .profile-container {
            max-width: 800px;
            margin: 30px auto;
        }
        .profile-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .profile-header {
            background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .profile-body {
            padding: 40px;
        }
        .profile-pic {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 5px solid white;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <!-- Simple Navigation -->
    <nav class="navbar navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <i class="fas fa-hospital-alt"></i> Doctor Appointment
            </a>
            <div>
                <a href="dashboard.php" class="btn btn-outline-light btn-sm">Dashboard</a>
                <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="profile-container">
            <div class="profile-card">
                <!-- Header -->
                <div class="profile-header">
                    <div class="profile-pic-placeholder">
                        <i class="fas fa-user-circle fa-6x"></i>
                    </div>
                    <h1 class="display-6">My Profile</h1>
                    <p class="lead">Manage your personal information</p>
                </div>
                
                <!-- Body -->
                <div class="profile-body">
                    <!-- Messages -->
                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $message_type; ?>">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="row">
                            <!-- Full Name -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" class="form-control" name="full_name" 
                                       value="<?php echo htmlspecialchars($patient['full_name']); ?>" required>
                            </div>
                            
                            <!-- Phone -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" class="form-control" 
                                       value="<?php echo htmlspecialchars($patient['phone']); ?>" readonly>
                                <small class="text-muted">Phone number cannot be changed</small>
                            </div>
                            
                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" name="email" 
                                       value="<?php echo htmlspecialchars($patient['email']); ?>">
                            </div>
                            
                            <!-- Gender -->
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Gender</label>
                                <select class="form-select" name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="Male" <?php echo ($patient['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo ($patient['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                                    <option value="Other" <?php echo ($patient['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            
                            <!-- Age -->
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Age</label>
                                <input type="number" class="form-control" name="age" 
                                       value="<?php echo htmlspecialchars($patient['age']); ?>" 
                                       min="1" max="120">
                            </div>
                            
                            <!-- Account Created -->
                            <div class="col-md-12 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h6><i class="fas fa-info-circle"></i> Account Information</h6>
                                        <p class="mb-1">
                                            <strong>Member Since:</strong> 
                                            <?php echo date('F j, Y', strtotime($patient['created_at'])); ?>
                                        </p>
                                        <p class="mb-0">
                                            <strong>Patient ID:</strong> 
                                            PAT-<?php echo str_pad($patient['id'], 5, '0', STR_PAD_LEFT); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Submit Buttons -->
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save"></i> Update Profile
                                </button>
                                <a href="dashboard.php" class="btn btn-secondary btn-lg">
                                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                                </a>
                                <a href="../auth/logout.php" class="btn btn-danger btn-lg float-end">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>