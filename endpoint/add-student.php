<?php
// Include database connection
include('../conn/conn.php');

// Get POST data
$student_id = $_POST['student_id'];
$first_name = $_POST['first_name'];
$middle_name = $_POST['middle_name'];
$last_name = $_POST['last_name'];
$course = $_POST['course'];
$year = $_POST['year'];
$section = $_POST['section'];
$payment = $_POST['payment'];
$qrCode = $_POST['generated_code'];

// Validate input
if (empty($student_id) || empty($first_name) || empty($last_name) || empty($course) || empty($year) || empty($section)) {
    die('Please fill in all required fields.');
}

// Check if student ID already exists
$stmt = $conn->prepare("SELECT COUNT(*) FROM tbl_student WHERE student_id = ?");
$stmt->execute([$student_id]);
if ($stmt->fetchColumn() > 0) {
    die('Student ID already exists.');
}

// Prepare SQL statement
$sql = "INSERT INTO tbl_student (student_id, fname, mname, lname, department, year, section, student_payment, generated_code) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

try {
    // Execute the query
    $stmt->execute([$student_id, $first_name, $middle_name, $last_name, $course, $year, $section, $payment, $qrCode]);
    header('Location: ../admin/masterlist.php?status=success');
} catch (Exception $e) {
    // Handle errors
    echo 'Error: ' . $e->getMessage();
}
?>
