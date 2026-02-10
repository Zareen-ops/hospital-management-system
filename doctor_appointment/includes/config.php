<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database connection settings
$host = "localhost";
$username = "root";
$password = "";
$database = "doctor_appointment";

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8");

// Base URL for links
$base_url = "http://localhost/doctor_appointment/";

// Function to clean user input
function clean_input($data, $conn) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($conn, $data);
    return $data;
}

// Check if user is logged in (for protected pages)
function check_patient_login() {
    if (!isset($_SESSION['patient_id'])) {
        header("Location: ../auth/login.php");
        exit();
    }
}

// Check if admin is logged in
function check_admin_login() {
    if (!isset($_SESSION['admin_id'])) {
        header("Location: ../admin/login.php");
        exit();
    }
}
?>