<?php
include '../includes/config.php';

// Check doctor login
if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];

// Get today's appointments
$today = date('Y-m-d');
$today_sql = "SELECT COUNT(*) as total FROM appointments 
              WHERE doctor_id = '$doctor_id' 
              AND appointment_date = '$today'
              AND status IN ('pending', 'confirmed')";
$today_result = mysqli_query($conn, $today_sql);
$today_count = mysqli_fetch_assoc($today_result)['total'];

// Get pending appointments
$pending_sql = "SELECT COUNT(*) as total FROM appointments 
                WHERE doctor_id = '$doctor_id' 
                AND status = 'pending'";
$pending_result = mysqli_query($conn, $pending_sql);
$pending_count = mysqli_fetch_assoc($pending_result)['total'];

// Get monthly appointments
$month_start = date('Y-m-01');
$month_end = date('Y-m-t');
$monthly_sql = "SELECT COUNT(*) as total FROM appointments 
                WHERE doctor_id = '$doctor_id' 
                AND appointment_date BETWEEN '$month_start' AND '$month_end'";
$monthly_result = mysqli_query($conn, $monthly_sql);
$monthly_count = mysqli_fetch_assoc($monthly_result)['total'];

// Get total earnings
$earnings_sql = "SELECT SUM(d.fees) as total FROM appointments a
                 JOIN doctors d ON a.doctor_id = d.id
                 WHERE a.doctor_id = '$doctor_id' 
                 AND a.status = 'completed'
                 AND a.appointment_date = '$today'";
$earnings_result = mysqli_query($conn, $earnings_sql);
$earnings = mysqli_fetch_assoc($earnings_result)['total'] ?: 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { background: #f8f9fa; }
        .sidebar { 
            background: #2c3e50; 
            min-height: 100vh;
            color: white;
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
        .stats-card { 
            border-radius: 10px; 
            transition: transform 0.3s;
        }
        .stats-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 p-0 sidebar">
                <div class="p-3">
                    <h4 class="text-center">Dr. <?php echo $_SESSION['doctor_name']; ?></h4>
                    <hr>
                    <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="appointments.php"><i class="fas fa-calendar-alt"></i> Appointments</a>
                    <a href="schedule.php"><i class="fas fa-clock"></i> Schedule</a>
                    <a href="patients.php"><i class="fas fa-users"></i> Patients</a>
                    <a href="profile.php"><i class="fas fa-user-cog"></i> Profile</a>
                    <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <!-- Welcome Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Welcome, Dr. <?php echo $_SESSION['doctor_name']; ?></h2>
                    <div class="text-muted"><?php echo date('l, F j, Y'); ?></div>
                </div>

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card stats-card bg-primary text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-calendar-day fa-3x mb-3"></i>
                                <h3><?php echo $today_count; ?></h3>
                                <h6>Today's Appointments</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card bg-warning text-dark">
                            <div class="card-body text-center">
                                <i class="fas fa-clock fa-3x mb-3"></i>
                                <h3><?php echo $pending_count; ?></h3>
                                <h6>Pending Approvals</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card bg-success text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-calendar-alt fa-3x mb-3"></i>
                                <h3><?php echo $monthly_count; ?></h3>
                                <h6>This Month</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card bg-info text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-money-bill-wave fa-3x mb-3"></i>
                                <h3>Rs. <?php echo $earnings; ?></h3>
                                <h6>Today's Earnings</h6>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Today's Appointments -->
                <div class="card">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="fas fa-list"></i> Today's Appointments (<?php echo date('M j, Y'); ?>)</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Time</th>
                                        <th>Patient</th>
                                        <th>Phone</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT a.*, p.full_name, p.phone 
                                            FROM appointments a
                                            JOIN patients p ON a.patient_id = p.id
                                            WHERE a.doctor_id = '$doctor_id'
                                            AND a.appointment_date = '$today'
                                            ORDER BY a.appointment_time";
                                    $result = mysqli_query($conn, $sql);
                                    
                                    if(mysqli_num_rows($result) > 0) {
                                        while($row = mysqli_fetch_assoc($result)) {
                                            $status_color = '';
                                            if($row['status'] == 'confirmed') $status_color = 'success';
                                            elseif($row['status'] == 'pending') $status_color = 'warning';
                                            elseif($row['status'] == 'cancelled') $status_color = 'danger';
                                            else $status_color = 'secondary';
                                            
                                            echo "<tr>
                                                <td>{$row['appointment_time']}</td>
                                                <td>{$row['full_name']}</td>
                                                <td>{$row['phone']}</td>
                                                <td><span class='badge bg-$status_color'>{$row['status']}</span></td>
                                                <td>
                                                    <button class='btn btn-sm btn-info view-btn' data-id='{$row['id']}'>View</button>
                                                    <button class='btn btn-sm btn-success confirm-btn' data-id='{$row['id']}'>Confirm</button>
                                                    <button class='btn btn-sm btn-danger cancel-btn' data-id='{$row['id']}'>Cancel</button>
                                                </td>
                                            </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='5' class='text-center'>No appointments today</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fas fa-calendar-plus fa-3x text-primary mb-3"></i>
                                <h5>Add Schedule</h5>
                                <p>Set your availability</p>
                                <a href="schedule.php" class="btn btn-primary">Set Schedule</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fas fa-file-prescription fa-3x text-success mb-3"></i>
                                <h5>Write Prescription</h5>
                                <p>For today's patients</p>
                                <a href="prescription.php" class="btn btn-success">Write Now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fas fa-chart-line fa-3x text-info mb-3"></i>
                                <h5>View Reports</h5>
                                <p>Monthly performance</p>
                                <a href="reports.php" class="btn btn-info">View Reports</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Appointment Actions
        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                window.location.href = 'view_appointment.php?id=' + id;
            });
        });

        document.querySelectorAll('.confirm-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                if(confirm('Confirm this appointment?')) {
                    window.location.href = 'update_status.php?action=confirm&id=' + id;
                }
            });
        });

        document.querySelectorAll('.cancel-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const reason = prompt('Enter cancellation reason:');
                if(reason) {
                    window.location.href = 'update_status.php?action=cancel&id=' + id + '&reason=' + encodeURIComponent(reason);
                }
            });
        });
    </script>
</body>
</html>