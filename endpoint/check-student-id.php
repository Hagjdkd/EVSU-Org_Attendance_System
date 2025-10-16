<?php
// Assuming you have established a database connection earlier
require_once '../conn/conn.php'; // Include your database connection script

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];

    // Prepare and execute query to check if student ID exists
    $stmt = $conn->prepare("SELECT COUNT(*) FROM tbl_student WHERE student_id = ?");
    $stmt->execute([$student_id]);
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        echo 'exists';
    } else {
        echo 'not_exists';
    }
} else {
    http_response_code(405); // Method Not Allowed
    echo 'Method not allowed';
}
?>
