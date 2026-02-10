<?php
include '../includes/config.php';

if (!isset($_SESSION['doctor_id'])) {
    die(json_encode(['success' => false, 'message' => 'Not logged in']));
}

$doctor_id = $_SESSION['doctor_id'];
$appointment_id = $_POST['appointment_id'];
$action = $_POST['action'];
$reason = $_POST['reason'] ?? '';

// Verify doctor owns this appointment
$check_sql = "SELECT * FROM appointments 
              WHERE id = '$appointment_id' AND doctor_id = '$doctor_id'";
$check_result = mysqli_query($conn, $check_sql);

if(mysqli_num_rows($check_result) == 0) {
    die(json_encode(['success' => false, 'message' => 'Appointment not found']));
}

$appointment = mysqli_fetch_assoc($check_result);

// Update status based on action
$new_status = '';
$message = '';

switch($action) {
    case 'confirm':
        $new_status = 'confirmed';
        $message = 'Appointment confirmed';
        break;
        
    case 'cancel':
        $new_status = 'cancelled';
        $message = 'Appointment cancelled';
        
        // Send cancellation notification to patient (in real system)
        $patient_sql = "SELECT phone FROM patients WHERE id = '{$appointment['patient_id']}'";
        $patient_result = mysqli_query($conn, $patient_sql);
        $patient = mysqli_fetch_assoc($patient_result);
        
        // Here you would send SMS/email
        // sendSMS($patient['phone'], "Your appointment has been cancelled. Reason: $reason");
        break;
        
    case 'complete':
        $new_status = 'completed';
        $message = 'Appointment marked as completed';
        break;
        
    default:
        die(json_encode(['success' => false, 'message' => 'Invalid action']));
}

// Update database
$update_sql = "UPDATE appointments SET status = '$new_status'";
if($action == 'cancel' && !empty($reason)) {
    $update_sql .= ", cancellation_reason = '$reason'";
}
$update_sql .= " WHERE id = '$appointment_id'";

if(mysqli_query($conn, $update_sql)) {
    echo json_encode([
        'success' => true,
        'message' => $message,
        'new_status' => $new_status
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . mysqli_error($conn)
    ]);
}
?>