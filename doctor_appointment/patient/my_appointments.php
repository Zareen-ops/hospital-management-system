<?php
include '../includes/config.php';
check_patient_login();

// Get patient's appointments
$patient_id = $_SESSION['patient_id'];
$sql = "SELECT a.*, d.name as doctor_name, d.specialization, d.fees 
        FROM appointments a
        JOIN doctors d ON a.doctor_id = d.id
        WHERE a.patient_id = '$patient_id'
        ORDER BY a.appointment_date DESC, a.appointment_time DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .page-header {
            background: linear-gradient(135deg, #3498db 0%, #2c3e50 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 30px;
        }
        .appointment-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            transition: transform 0.3s;
        }
        .appointment-card:hover {
            transform: translateY(-5px);
        }
        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        .status-pending { background: #ffc107; color: #000; }
        .status-confirmed { background: #28a745; color: #fff; }
        .status-cancelled { background: #dc3545; color: #fff; }
        .status-completed { background: #6c757d; color: #fff; }
    </style>
</head>
<body>

    <!-- Navigation -->
    <?php include '../includes/header.php'; ?>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1 class="display-5"><i class="fas fa-list-alt"></i> My Appointments</h1>
            <p class="lead">View and manage all your appointments</p>
        </div>
    </div>

    <div class="container">
        <!-- Appointment Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white text-center p-3">
                    <h3><?php 
                        $count_sql = "SELECT COUNT(*) as total FROM appointments WHERE patient_id = '$patient_id'";
                        $count_result = mysqli_query($conn, $count_sql);
                        $count = mysqli_fetch_assoc($count_result);
                        echo $count['total'];
                    ?></h3>
                    <p class="mb-0">Total Appointments</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white text-center p-3">
                    <h3><?php 
                        $confirmed_sql = "SELECT COUNT(*) as total FROM appointments WHERE patient_id = '$patient_id' AND status = 'confirmed'";
                        $confirmed_result = mysqli_query($conn, $confirmed_sql);
                        $confirmed = mysqli_fetch_assoc($confirmed_result);
                        echo $confirmed['total'];
                    ?></h3>
                    <p class="mb-0">Confirmed</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-dark text-center p-3">
                    <h3><?php 
                        $pending_sql = "SELECT COUNT(*) as total FROM appointments WHERE patient_id = '$patient_id' AND status = 'pending'";
                        $pending_result = mysqli_query($conn, $pending_sql);
                        $pending = mysqli_fetch_assoc($pending_result);
                        echo $pending['total'];
                    ?></h3>
                    <p class="mb-0">Pending</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white text-center p-3">
                    <h3><?php 
                        $cancelled_sql = "SELECT COUNT(*) as total FROM appointments WHERE patient_id = '$patient_id' AND status = 'cancelled'";
                        $cancelled_result = mysqli_query($conn, $cancelled_sql);
                        $cancelled = mysqli_fetch_assoc($cancelled_result);
                        echo $cancelled['total'];
                    ?></h3>
                    <p class="mb-0">Cancelled</p>
                </div>
            </div>
        </div>

        <!-- Appointments List -->
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Appointment History</h5>
            </div>
            <div class="card-body">
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Ref No.</th>
                                    <th>Doctor</th>
                                    <th>Date & Time</th>
                                    <th>Fee</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($appointment = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td>AP-<?php echo str_pad($appointment['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                    <td>
                                        <strong><?php echo $appointment['doctor_name']; ?></strong><br>
                                        <small class="text-muted"><?php echo $appointment['specialization']; ?></small>
                                    </td>
                                    <td>
                                        <?php echo date('M j, Y', strtotime($appointment['appointment_date'])); ?><br>
                                        <small class="text-muted"><?php echo $appointment['appointment_time']; ?></small>
                                    </td>
                                    <td>Rs. <?php echo $appointment['fees']; ?></td>
                                    <td>
                                        <?php 
                                        $status_class = 'status-' . $appointment['status'];
                                        echo '<span class="status-badge ' . $status_class . '">' . ucfirst($appointment['status']) . '</span>';
                                        ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info view-details" data-id="<?php echo $appointment['id']; ?>">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                        <?php if($appointment['status'] == 'pending' || $appointment['status'] == 'confirmed'): ?>
                                            <button class="btn btn-sm btn-danger cancel-appointment" data-id="<?php echo $appointment['id']; ?>">
                                                <i class="fas fa-times"></i> Cancel
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                        <h4>No Appointments Found</h4>
                        <p class="text-muted">You haven't booked any appointments yet.</p>
                        <a href="book_appointment.php" class="btn btn-primary">
                            <i class="fas fa-calendar-plus"></i> Book Your First Appointment
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // View appointment details
        document.querySelectorAll('.view-details').forEach(btn => {
            btn.addEventListener('click', function() {
                const appointmentId = this.getAttribute('data-id');
                alert('Appointment details will be shown here for ID: ' + appointmentId);
                // In future, you can implement modal to show details
            });
        });

        // Cancel appointment
        document.querySelectorAll('.cancel-appointment').forEach(btn => {
            btn.addEventListener('click', function() {
                const appointmentId = this.getAttribute('data-id');
                if(confirm('Are you sure you want to cancel this appointment?')) {
                    // Send AJAX request to cancel appointment
                    alert('Appointment cancellation requested for ID: ' + appointmentId);
                    // In future: window.location.href = 'cancel_appointment.php?id=' + appointmentId;
                }
            });
        });
    </script>
</body>
</html>