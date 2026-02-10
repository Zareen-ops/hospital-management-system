<?php
include '../includes/config.php';
check_patient_login();

// Get appointment ID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: book_appointment.php");
    exit();
}

$appointment_id = clean_input($_GET['id'], $conn);

// Fetch appointment details
$sql = "SELECT a.*, d.name as doctor_name, d.specialization, d.fees, p.full_name as patient_name, p.phone 
        FROM appointments a
        JOIN doctors d ON a.doctor_id = d.id
        JOIN patients p ON a.patient_id = p.id
        WHERE a.id = '$appointment_id' AND a.patient_id = '{$_SESSION['patient_id']}'";
        
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: book_appointment.php");
    exit();
}

$appointment = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .confirmation-container {
            max-width: 800px;
            margin: 50px auto;
        }
        .confirmation-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .confirmation-header {
            background: linear-gradient(135deg, #27ae60 0%, #219653 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .confirmation-body {
            padding: 40px;
        }
        .success-icon {
            font-size: 80px;
            color: #27ae60;
            margin-bottom: 20px;
        }
        .details-card {
            background: #f8f9fa;
            border-left: 4px solid #3498db;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .action-buttons {
            margin-top: 30px;
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <?php include '../includes/header.php'; ?>

    <div class="container">
        <div class="confirmation-container">
            <div class="confirmation-card">
                <!-- Success Header -->
                <div class="confirmation-header">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h1 class="display-5">Appointment Booked Successfully!</h1>
                    <p class="lead">Your appointment has been confirmed. Details are below.</p>
                </div>
                
                <!-- Appointment Details -->
                <div class="confirmation-body">
                    <!-- Reference Number -->
                    <div class="alert alert-info">
                        <h5><i class="fas fa-ticket-alt"></i> Reference Number: AP-<?php echo str_pad($appointment['id'], 5, '0', STR_PAD_LEFT); ?></h5>
                        <p class="mb-0">Keep this number for future reference</p>
                    </div>
                    
                    <!-- Appointment Details -->
                    <div class="details-card">
                        <h4><i class="fas fa-calendar-alt"></i> Appointment Details</h4>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <p><strong><i class="fas fa-user-md"></i> Doctor:</strong><br>
                                <?php echo $appointment['doctor_name']; ?><br>
                                <span class="text-muted"><?php echo $appointment['specialization']; ?></span></p>
                                
                                <p><strong><i class="fas fa-user"></i> Patient:</strong><br>
                                <?php echo $appointment['patient_name']; ?><br>
                                <span class="text-muted"><?php echo $appointment['phone']; ?></span></p>
                            </div>
                            
                            <div class="col-md-6">
                                <p><strong><i class="fas fa-clock"></i> Date & Time:</strong><br>
                                <?php echo date('l, F j, Y', strtotime($appointment['appointment_date'])); ?><br>
                                <span class="text-muted"><?php echo $appointment['appointment_time']; ?></span></p>
                                
                                <p><strong><i class="fas fa-money-bill-wave"></i> Consultation Fee:</strong><br>
                                Rs. <?php echo $appointment['fees']; ?></p>
                                
                                <p><strong><i class="fas fa-info-circle"></i> Status:</strong><br>
                                <span class="badge bg-warning text-dark"><?php echo ucfirst($appointment['status']); ?></span></p>
                            </div>
                        </div>
                        
                        <?php if (!empty($appointment['symptoms'])): ?>
                        <div class="mt-3">
                            <strong><i class="fas fa-stethoscope"></i> Symptoms:</strong>
                            <p class="mt-2"><?php echo nl2br($appointment['symptoms']); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Important Notes -->
                    <div class="alert alert-warning">
                        <h5><i class="fas fa-exclamation-circle"></i> Important Instructions:</h5>
                        <ul class="mb-0">
                            <li>Please arrive 15 minutes before your appointment time</li>
                            <li>Carry your CNIC/ID card for verification</li>
                            <li>Consultation fee is payable at the clinic</li>
                            <li>Cancellation must be done at least 24 hours in advance</li>
                        </ul>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="action-buttons text-center">
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <a href="my_appointments.php" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-list-alt"></i> View All Appointments
                                </a>
                            </div>
                            <div class="col-md-4 mb-2">
                                <a href="book_appointment.php" class="btn btn-success btn-lg w-100">
                                    <i class="fas fa-calendar-plus"></i> Book Another
                                </a>
                            </div>
                            <div class="col-md-4 mb-2">
                                <a href="dashboard.php" class="btn btn-info btn-lg w-100">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a>
                            </div>
                        </div>
                        
                        <!-- Print Button -->
                        <div class="mt-4">
                            <button onclick="window.print()" class="btn btn-outline-dark">
                                <i class="fas fa-print"></i> Print Confirmation
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto-print option (optional)
        // window.onload = function() {
        //     setTimeout(function() {
        //         window.print();
        //     }, 2000);
        // };
        
        // Add to calendar function (future enhancement)
        function addToCalendar() {
            alert('Calendar feature will be added in future updates.');
        }
    </script>
</body>
</html>