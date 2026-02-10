<?php
include("../includes/config.php");

if(isset($_POST['appointment_id'])){
    $id = $_POST['appointment_id'];
    $status = $_POST['status'];
    $response = $_POST['doctor_response'];

    $query = "UPDATE appointments 
              SET status='$status',
                  doctor_response='$response',
                  responded_at=NOW()
              WHERE id='$id'";

    mysqli_query($conn, $query);
}

header("Location: appointments.php");
exit;
