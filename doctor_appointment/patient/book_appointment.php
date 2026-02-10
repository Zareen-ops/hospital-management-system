<?php
include '../includes/config.php';
check_patient_login();

// Display booking errors if any
if (isset($_SESSION['booking_errors']) && !empty($_SESSION['booking_errors'])) {
    echo '<div class="container mt-4">';
    foreach ($_SESSION['booking_errors'] as $error) {
        echo '<div class="alert alert-danger">' . $error . '</div>';
    }
    echo '</div>';
    unset($_SESSION['booking_errors']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 30px;
        }
        .doctor-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            margin-bottom: 20px;
        }
        .doctor-card:hover {
            transform: translateY(-5px);
        }
        .time-slot {
            display: inline-block;
            padding: 8px 15px;
            margin: 5px;
            border: 2px solid #3498db;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .time-slot:hover, .time-slot.selected {
            background: #3498db;
            color: white;
        }
        .booking-form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .hidden-time-input {
            display: none;
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <?php include '../includes/header.php'; ?>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1 class="display-5"><i class="fas fa-calendar-plus"></i> Book New Appointment</h1>
            <p class="lead">Select doctor, date and time for your appointment</p>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <!-- Left Sidebar -->
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="fas fa-user"></i> Patient Info</h6>
                    </div>
                    <div class="card-body">
                        <p><strong>Name:</strong> <?php echo $_SESSION['patient_name']; ?></p>
                        <p><strong>Phone:</strong> <?php echo $_SESSION['patient_phone']; ?></p>
                        <a href="profile.php" class="btn btn-sm btn-outline-primary">Update Profile</a>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="fas fa-info-circle"></i> Instructions</h6>
                    </div>
                    <div class="card-body">
                        <small>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check-circle text-success"></i> Select specialization</li>
                                <li><i class="fas fa-check-circle text-success"></i> Choose doctor</li>
                                <li><i class="fas fa-check-circle text-success"></i> Select date & time</li>
                                <li><i class="fas fa-check-circle text-success"></i> Confirm booking</li>
                            </ul>
                        </small>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                <!-- Specialization Filter -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-filter"></i> Filter by Specialization</h5>
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <button class="btn btn-primary specialization-btn" data-spec="all">
                                    All Specializations
                                </button>
                            </div>
                            <?php
                            // Get all specializations
                           $sql = "SELECT DISTINCT specialization FROM doctors";

                            $result = mysqli_query($conn, $sql);
                            while($row = mysqli_fetch_assoc($result)) {
                                echo '<div class="col-md-3 mb-2">
                                    <button class="btn btn-outline-primary specialization-btn" data-spec="'.$row['specialization'].'">
                                        '.$row['specialization'].'
                                    </button>
                                </div>';
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <!-- Doctors List -->
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-user-md"></i> Available Doctors</h5>
                    </div>
                    <div class="card-body">
                        <div class="row" id="doctors-list">
                            <?php
                            // Get all doctors
                            $sql = "SELECT * FROM doctors WHERE is_active = 1";
                            $result = mysqli_query($conn, $sql);
                            
                            if(mysqli_num_rows($result) > 0) {
                                while($doctor = mysqli_fetch_assoc($result)) {
                                    echo '<div class="col-md-6 mb-4 doctor-item" data-specialization="'.$doctor['specialization'].'">
                                        <div class="doctor-card">
                                            <div class="card-body">
                                                <h5 class="card-title">'.$doctor['name'].'</h5>
                                                <h6 class="card-subtitle mb-2 text-muted">'.$doctor['specialization'].'</h6>
                                                <p class="card-text">
                                                    <i class="fas fa-graduation-cap"></i> '.$doctor['qualification'].'<br>
                                                    <i class="fas fa-money-bill-wave"></i> Fee: Rs. '.$doctor['fees'].'<br>
                                                    <i class="fas fa-calendar-day"></i> Available: '.$doctor['available_days'].'<br>
                                                    <i class="fas fa-clock"></i> Timing: '.date('h:i A', strtotime($doctor['start_time'])).' - '.date('h:i A', strtotime($doctor['end_time'])).'
                                                </p>
                                                <button class="btn btn-primary select-doctor-btn" data-doctor-id="'.$doctor['id'].'" data-doctor-name="'.$doctor['name'].'">
                                                    <i class="fas fa-calendar-check"></i> Book Appointment
                                                </button>
                                            </div>
                                        </div>
                                    </div>';
                                }
                            } else {
                                echo '<div class="col-12 text-center">
                                    <p class="text-muted">No doctors available at the moment.</p>
                                </div>';
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <!-- Booking Form (Initially Hidden) -->
                <div class="booking-form" id="booking-form" style="display: none;">
                    <h4 class="mb-4"><i class="fas fa-calendar-alt"></i> Appointment Details</h4>
                    
                    <form id="appointmentForm" action="process_booking.php" method="POST">
                        <input type="hidden" name="doctor_id" id="selected-doctor-id">
                        <input type="hidden" name="appointment_time" id="selected-appointment-time">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Selected Doctor</label>
                                <input type="text" class="form-control" id="selected-doctor-name" readonly>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Appointment Date *</label>
                                <input type="date" class="form-control" name="appointment_date" 
                                       min="<?php echo date('Y-m-d'); ?>" 
                                       max="<?php echo date('Y-m-d', strtotime('+30 days')); ?>" required>
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Select Time Slot *</label><br>
                                <div id="time-slots">
                                    <!-- Time slots will be loaded here -->
                                </div>
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Symptoms / Reason for Visit</label>
                                <textarea class="form-control" name="symptoms" rows="3" placeholder="Describe your symptoms or reason for appointment..."></textarea>
                            </div>
                            
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-check-circle"></i> Confirm Booking
                                </button>
                                <button type="button" id="cancel-booking" class="btn btn-secondary btn-lg">
                                    <i class="fas fa-times"></i> Cancel
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Filter doctors by specialization
        document.querySelectorAll('.specialization-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const spec = this.getAttribute('data-spec');
                document.querySelectorAll('.doctor-item').forEach(item => {
                    if(spec === 'all' || item.getAttribute('data-specialization') === spec) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });

        // Select doctor
        document.querySelectorAll('.select-doctor-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const doctorId = this.getAttribute('data-doctor-id');
                const doctorName = this.getAttribute('data-doctor-name');
                
                // Set values in form
                document.getElementById('selected-doctor-id').value = doctorId;
                document.getElementById('selected-doctor-name').value = doctorName;
                
                // Show booking form
                document.getElementById('booking-form').style.display = 'block';
                
                // Scroll to form
                document.getElementById('booking-form').scrollIntoView({behavior: 'smooth'});
                
                // Generate time slots (example slots)
                const timeSlots = ['09:00 AM', '10:00 AM', '11:00 AM', '12:00 PM', '02:00 PM', '03:00 PM', '04:00 PM'];
                const timeSlotsContainer = document.getElementById('time-slots');
                timeSlotsContainer.innerHTML = '';
                
                timeSlots.forEach(slot => {
                    const slotDiv = document.createElement('div');
                    slotDiv.className = 'time-slot';
                    slotDiv.textContent = slot;
                    slotDiv.setAttribute('data-time', slot);
                    
                    slotDiv.addEventListener('click', function() {
                        document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
                        this.classList.add('selected');
                        document.getElementById('selected-appointment-time').value = slot;
                    });
                    
                    timeSlotsContainer.appendChild(slotDiv);
                });
            });
        });

        // Cancel booking
        document.getElementById('cancel-booking').addEventListener('click', function() {
            document.getElementById('booking-form').style.display = 'none';
            document.getElementById('selected-appointment-time').value = '';
            document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
        });

        // Form validation
        document.getElementById('appointmentForm').addEventListener('submit', function(e) {
            const selectedTime = document.getElementById('selected-appointment-time').value;
            const selectedDate = document.querySelector('input[name="appointment_date"]').value;
            
            if(!selectedTime) {
                alert('Please select a time slot');
                e.preventDefault();
                return;
            }
            
            if(!selectedDate) {
                alert('Please select a date');
                e.preventDefault();
                return;
            }
            
            // Form will submit to process_booking.php
        });
    </script>
</body>
</html>