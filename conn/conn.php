<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "qr_attendance_db";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Log detailed error message
    error_log("Database connection failed: " . $e->getMessage());
    // Display a generic error message to the user
    die("Unable to connect to the database. Please try again later.");
}
?>
