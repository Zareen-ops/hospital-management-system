<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../includes/config.php';


if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];

// Get current schedule
$sql = "SELECT * FROM doctors WHERE id = '$doctor_id'";
$result = mysqli_query($conn, $sql);
$doctor = mysqli_fetch_assoc($result);

// Update schedule
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $available_days = implode(',', $_POST['days'] ?? []);
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    // ✅ slot_duration remove kiya kyunke database mein nahi hai
    // $slot_duration = $_POST['slot_duration']; // REMOVE THIS
    
    $update_sql = "UPDATE doctors SET 
                   available_days = '$available_days',
                   start_time = '$start_time',
                   end_time = '$end_time'
                   WHERE id = '$doctor_id'"; // ✅ slot_duration remove kiya
    
    if(mysqli_query($conn, $update_sql)) {
        $message = "Schedule updated successfully!";
        $message_type = "success";
        
        // Refresh doctor data
        $result = mysqli_query($conn, $sql);
        $doctor = mysqli_fetch_assoc($result);
    } else {
        $message = "Error: " . mysqli_error($conn);
        $message_type = "danger";
    }
}

$days = explode(',', $doctor['available_days'] ?? '');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Schedule - Doctor Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            padding: 15px 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            color: white !important;
            font-weight: 600;
            font-size: 1.5rem;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .navbar-nav .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white !important;
        }

        .navbar-nav .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white !important;
        }

        .container-main {
            padding: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .page-header {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            color: #333;
            font-weight: 600;
            margin: 0;
        }

        .doctor-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .doctor-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #1a73e8;
        }

        .doctor-details h6 {
            margin: 0;
            font-weight: 600;
            color: #333;
        }

        .doctor-details small {
            color: #666;
        }

        .schedule-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .days-container {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .day-checkbox {
            flex: 1;
            min-width: 120px;
        }

        .day-checkbox input[type="checkbox"] {
            display: none;
        }

        .day-checkbox label {
            display: block;
            padding: 15px;
            background: #f8f9fa;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        .day-checkbox input[type="checkbox"]:checked + label {
            background: #1a73e8;
            color: white;
            border-color: #1a73e8;
        }

        .time-inputs {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .form-group label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
            display: block;
        }

        .form-control, .form-select {
            padding: 12px 15px;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: #1a73e8;
            box-shadow: 0 0 0 0.2rem rgba(26, 115, 232, 0.25);
        }

        .slots-preview {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            border: 2px dashed #dee2e6;
            margin-bottom: 30px;
            min-height: 150px;
        }

        .slot-badge {
            display: inline-block;
            background: #17a2b8;
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            font-size: 14px;
            margin: 5px;
            font-weight: 500;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            font-size: 16px;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 115, 232, 0.3);
        }

        .alert {
            border-radius: 8px;
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .container-main {
                padding: 15px;
            }
            
            .page-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .days-container {
                gap: 10px;
            }
            
            .day-checkbox {
                min-width: calc(50% - 10px);
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-user-md me-2"></i>Doctor Panel
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="appointments.php">
                            <i class="fas fa-calendar-check me-1"></i> Appointments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="schedule.php">
                            <i class="fas fa-clock me-1"></i> Schedule
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="patients.php">
                            <i class="fas fa-user-injured me-1"></i> Patients
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">
                            <i class="fas fa-user-cog me-1"></i> Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-main">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Manage Schedule & Availability</h1>
            <div class="doctor-info">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($doctor['name'] ?? 'Doctor'); ?>&background=1a73e8&color=fff&size=128" 
                     alt="Doctor" class="doctor-avatar">
                <div class="doctor-details">
                    <h6>Dr. <?php echo htmlspecialchars($doctor['name'] ?? 'User'); ?></h6>
                    <small><?php echo htmlspecialchars($doctor['specialization'] ?? 'Doctor'); ?></small>
                </div>
            </div>
        </div>

        <?php if(isset($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Schedule Card -->
        <div class="schedule-card">
            <form method="POST">
                <!-- Available Days -->
                <h5 class="mb-4">Available Days</h5>
                <div class="days-container">
                    <?php 
                    $week_days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                    foreach($week_days as $day): 
                        $isChecked = in_array($day, $days);
                    ?>
                    <div class="day-checkbox">
                        <input type="checkbox" name="days[]" 
                               value="<?php echo $day; ?>" 
                               id="day_<?php echo strtolower($day); ?>"
                               <?php echo $isChecked ? 'checked' : ''; ?>>
                        <label for="day_<?php echo strtolower($day); ?>">
                            <?php echo $day; ?>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Timing -->
                <h5 class="mb-4">Timing Configuration</h5>
                <div class="time-inputs">
                    <div class="form-group">
                        <label>Start Time</label>
                        <input type="time" name="start_time" class="form-control" 
                               value="<?php echo $doctor['start_time'] ?? '09:00'; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>End Time</label>
                        <input type="time" name="end_time" class="form-control" 
                               value="<?php echo $doctor['end_time'] ?? '17:00'; ?>" required>
                    </div>
                    <!-- ✅ Slot Duration Section Remove kiya -->
                    <!--
                    <div class="form-group">
                        <label>Slot Duration</label>
                        <select name="slot_duration" class="form-select" required>
                            <option value="15" <?php echo ($doctor['slot_duration'] ?? 30) == 15 ? 'selected' : ''; ?>>15 minutes</option>
                            <option value="30" <?php echo ($doctor['slot_duration'] ?? 30) == 30 ? 'selected' : ''; ?>>30 minutes</option>
                            <option value="45" <?php echo ($doctor['slot_duration'] ?? 30) == 45 ? 'selected' : ''; ?>>45 minutes</option>
                            <option value="60" <?php echo ($doctor['slot_duration'] ?? 30) == 60 ? 'selected' : ''; ?>>60 minutes</option>
                        </select>
                    </div>
                    -->
                </div>

                <!-- Generated Slots Preview -->
                <h5 class="mb-3">Generated Time Slots</h5>
                <div id="slots-preview" class="slots-preview">
                    <p class="text-muted mb-0">Adjust timings above to generate slots preview</p>
                </div>

                <!-- Submit Button -->
                <div class="text-end">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-2"></i>Save Schedule
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function generateTimeSlots() {
            const start = document.querySelector('[name="start_time"]').value;
            const end = document.querySelector('[name="end_time"]').value;
            const duration = 30; // Fixed duration since slot_duration column nahi hai
            
            if(!start || !end) {
                document.getElementById('slots-preview').innerHTML = 
                    '<p class="text-muted mb-0">Please select start and end time</p>';
                return;
            }
            
            let slots = [];
            let current = new Date(`2000-01-01T${start}`);
            const endTime = new Date(`2000-01-01T${end}`);
            
            // If end time is earlier than start time, add 24 hours to end time
            if (endTime <= current) {
                endTime.setHours(endTime.getHours() + 24);
            }
            
            while(current < endTime) {
                const slotStart = current.toLocaleTimeString('en-US', { 
                    hour: '2-digit', 
                    minute: '2-digit',
                    hour12: true 
                });
                
                current.setMinutes(current.getMinutes() + duration);
                
                // Check if we've exceeded 24 hours
                if (current.getDate() > 1) {
                    break;
                }
                
                const slotEnd = current.toLocaleTimeString('en-US', { 
                    hour: '2-digit', 
                    minute: '2-digit',
                    hour12: true 
                });
                
                if(current <= endTime) {
                    slots.push(`${slotStart} - ${slotEnd}`);
                }
            }
            
            const container = document.getElementById('slots-preview');
            if(slots.length > 0) {
                let html = '<div class="text-center">';
                slots.forEach(slot => {
                    html += `<span class="slot-badge">${slot}</span>`;
                });
                html += '</div>';
                html += `<p class="text-center mt-3 mb-0 text-muted"><strong>${slots.length}</strong> slots generated</p>`;
                container.innerHTML = html;
            } else {
                container.innerHTML = '<p class="text-center text-muted mb-0">No slots generated. Check your timings.</p>';
            }
        }
        
        // Generate slots when any input changes
        document.querySelectorAll('[name="start_time"], [name="end_time"]').forEach(input => {
            input.addEventListener('change', generateTimeSlots);
            input.addEventListener('input', generateTimeSlots);
        });
        
        // Initial generation
        generateTimeSlots();
    </script>
</body>
</html>