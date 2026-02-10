<?php include 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Appointment System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* Custom Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
            margin-bottom: 50px;
        }
        
        .feature-card {
            transition: transform 0.3s;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
        }
        
        .btn-appointment {
            background: #27ae60;
            color: white;
            padding: 12px 30px;
            font-size: 18px;
            border-radius: 50px;
        }
        
        .btn-appointment:hover {
            background: #219653;
            color: white;
        }
        
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-hospital-alt"></i> Doctor Appointment
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="auth/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="auth/register.php">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="display-4 fw-bold">Book Doctor Appointments Online</h1>
                    <p class="lead">Easy, fast, and secure way to book appointments with the best doctors.</p>
                    <a href="auth/register.php" class="btn btn-appointment">
                        <i class="fas fa-calendar-check"></i> Book Appointment Now
                    </a>
                </div>
                <div class="col-md-6 text-center">
                    <img src="https://cdn-icons-png.flaticon.com/512/2785/2785482.png" alt="Doctor" class="img-fluid" style="max-width: 300px;">
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container py-5">
        <h2 class="text-center mb-5">Why Choose Our System?</h2>
        
        <div class="row">
            <!-- Feature 1 -->
            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-calendar-alt fa-3x text-primary"></i>
                        </div>
                        <h4 class="card-title">Easy Booking</h4>
                        <p class="card-text">Book appointments in just a few clicks from anywhere, anytime.</p>
                    </div>
                </div>
            </div>
            
            <!-- Feature 2 -->
            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-user-md fa-3x text-success"></i>
                        </div>
                        <h4 class="card-title">Expert Doctors</h4>
                        <p class="card-text">Choose from our panel of qualified and experienced doctors.</p>
                    </div>
                </div>
            </div>
            
            <!-- Feature 3 -->
            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-bell fa-3x text-warning"></i>
                        </div>
                        <h4 class="card-title">Smart Reminders</h4>
                        <p class="card-text">Get SMS and email reminders before your appointment.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Booking Form -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-search"></i> Quick Appointment Search</h4>
                    </div>
                    <div class="card-body">
                        <form action="patient/book_appointment.php" method="GET">
                            <div class="row g-3">
                                <!-- Specialization Selection -->
                                <div class="col-md-6">
                                    <label class="form-label">Select Specialization</label>
                                    <select class="form-select" name="specialization" required>
                                        <option value="">-- Select Specialization --</option>
                                        <?php
                                        // Fetch specializations from database
                                        $sql = "SELECT DISTINCT specialization FROM doctors WHERE is_active = 1";
                                        $result = mysqli_query($conn, $sql);
                                        while($row = mysqli_fetch_assoc($result)) {
                                            echo '<option value="'.$row['specialization'].'">'.$row['specialization'].'</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                
                                <!-- Date Selection -->
                                <div class="col-md-6">
                                    <label class="form-label">Select Date</label>
                                    <input type="date" class="form-control" name="date" 
                                           min="<?php echo date('Y-m-d'); ?>" 
                                           max="<?php echo date('Y-m-d', strtotime('+30 days')); ?>" 
                                           required>
                                </div>
                                
                                <!-- Search Button -->
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="fas fa-search"></i> Find Doctors
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Doctor Appointment System</h5>
                    <p>Making healthcare accessible to everyone.</p>
                </div>
                <div class="col-md-6 text-end">
                    <p>&copy; <?php echo date('Y'); ?> All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Set minimum date to today
        document.querySelector('input[type="date"]').min = new Date().toISOString().split("T")[0];
    </script>
</body>
</html>