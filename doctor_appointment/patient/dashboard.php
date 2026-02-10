<?php
include '../includes/config.php';
check_patient_login(); // Ensure user is logged in
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0 30px;
            margin-bottom: 30px;
        }
        .welcome-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .stats-card {
            border: none;
            border-radius: 10px;
            transition: transform 0.3s;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .sidebar {
            background: #2c3e50;
            color: white;
            min-height: 100vh;
            padding-top: 20px;
        }
        .sidebar a {
            color: #ddd;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
            border-left: 4px solid transparent;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: #3498db;
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <i class="fas fa-hospital-alt"></i> Doctor Appointment
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo $_SESSION['patient_name']; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                            <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user-cog"></i> Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-none d-md-block sidebar">
                <div class="position-sticky pt-3">
                    <h5 class="text-center mb-4">My Account</h5>
                    <ul class="nav flex-column">
                        <li>
                            <a href="dashboard.php" class="active">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="book_appointment.php">
                                <i class="fas fa-calendar-plus"></i> New Appointment
                            </a>
                        </li>
                        <li>
                            <a href="my_appointments.php">
                                <i class="fas fa-list-alt"></i> My Appointments
                            </a>
                        </li>
                        <li>
                            <a href="profile.php">
                                <i class="fas fa-user-cog"></i> Profile
                            </a>
                        </li>
                        <li>
                            <hr>
                        </li>
                        <li>
                            <a href="../auth/logout.php" class="text-danger">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="dashboard-header">
                    <div class="container">
                        <h1 class="display-5">Welcome, <?php echo $_SESSION['patient_name']; ?>!</h1>
                        <p class="lead">Manage your appointments and health records</p>
                    </div>
                </div>

                <div class="container">
                    <!-- Welcome Card -->
                    <div class="welcome-card">
                        <h3><i class="fas fa-user-md text-primary"></i> Doctor Appointment System</h3>
                        <p>You have successfully logged in to your account. You can now book appointments, view your medical history, and manage your profile.</p>
                    </div>

                    <!-- Stats Cards -->
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="card stats-card bg-primary text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-check fa-3x mb-3"></i>
                                    <h5>Book Appointment</h5>
                                    <p>Schedule a new appointment with doctor</p>
                                    <a href="book_appointment.php" class="btn btn-light">Book Now</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-4">
                            <div class="card stats-card bg-success text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-history fa-3x mb-3"></i>
                                    <h5>Appointment History</h5>
                                    <p>View all your past appointments</p>
                                    <a href="my_appointments.php" class="btn btn-light">View History</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-4">
                            <div class="card stats-card bg-warning text-dark">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-edit fa-3x mb-3"></i>
                                    <h5>Update Profile</h5>
                                    <p>Edit your personal information</p>
                                    <a href="profile.php" class="btn btn-dark">Edit Profile</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <a href="book_appointment.php" class="btn btn-outline-primary btn-block mb-2">
                                        <i class="fas fa-calendar-plus"></i> New Appointment
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="my_appointments.php" class="btn btn-outline-success btn-block mb-2">
                                        <i class="fas fa-list"></i> View Appointments
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="profile.php" class="btn btn-outline-warning btn-block mb-2">
                                        <i class="fas fa-user-edit"></i> Edit Profile
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="../auth/logout.php" class="btn btn-outline-danger btn-block mb-2">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>