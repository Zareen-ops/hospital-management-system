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

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $patient_id = $_SESSION['patient_id'];
    $doctor_id = clean_input($_POST['doctor_id'], $conn);
    $appointment_date = clean_input($_POST['appointment_date'], $conn);
    $appointment_time = clean_input($_POST['appointment_time'], $conn);
    $symptoms = clean_input($_POST['symptoms'], $conn);
    
    // Validate data
    $errors = [];
    
    if (empty($doctor_id)) {
        $errors[] = "Please select a doctor";
    }
    if (empty($appointment_date)) {
        $errors[] = "Please select appointment date";
    }
    if (empty($appointment_time)) {
        $errors[] = "Please select appointment time";
    }
    
    // Check if slot is already booked
    $check_sql = "SELECT id FROM appointments 
                  WHERE doctor_id = '$doctor_id' 
                  AND appointment_date = '$appointment_date' 
                  AND appointment_time = '$appointment_time'
                  AND status IN ('pending', 'confirmed')";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        $errors[] = "This time slot is already booked. Please choose another time.";
    }
    
    // If no errors, insert booking
    if (empty($errors)) {
        // Get doctor details
        $doctor_sql = "SELECT name, specialization, fees FROM doctors WHERE id = '$doctor_id'";
        $doctor_result = mysqli_query($conn, $doctor_sql);
        $doctor = mysqli_fetch_assoc($doctor_result);
        
        // Insert appointment
        $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, symptoms, status) 
                VALUES ('$patient_id', '$doctor_id', '$appointment_date', '$appointment_time', '$symptoms', 'pending')";
        
        if (mysqli_query($conn, $sql)) {
            $appointment_id = mysqli_insert_id($conn);
            
            // Success - Redirect to confirmation page
            header("Location: booking_confirmation.php?id=" . $appointment_id);
            exit();
        } else {
            $errors[] = "Database error: " . mysqli_error($conn);
        }
    }
    
    // If errors, go back to booking form
    $_SESSION['booking_errors'] = $errors;
    $_SESSION['form_data'] = $_POST;
    header("Location: book_appointment.php");
    exit();
} else {
    // If not POST, redirect to booking page
    header("Location: book_appointment.php");
    exit();
}
?>