<?php
// Delete Student Script - delete-student.php

// Include database connection
include('../conn/conn.php');

// Get student ID from query string
$student_id = $_GET['student_id'];

// Validate input
if (empty($student_id)) {
    die('Invalid student ID.');
}

// Prepare SQL statement
$sql = "DELETE FROM tbl_student WHERE student_id = ?";
$stmt = $conn->prepare($sql);

try {
    // Execute the query
    $stmt->execute([$student_id]);
    header('Location: ../admin/masterlist.php');
} catch (Exception $e) {
    // Handle errors
    echo 'Error: ' . $e->getMessage();
}
?>
