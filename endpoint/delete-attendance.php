<?php
// delete-attendance.php

header('Content-Type: application/json');

include('../conn/conn.php'); // Adjust path if necessary

$response = ['status' => 'error', 'message' => 'An unknown error occurred.'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $attendance_id = isset($_GET['id']) ? $_GET['id'] : '';

    // Validate attendance ID
    if (empty($attendance_id)) {
        $response['message'] = 'Attendance ID is missing.';
        echo json_encode($response);
        exit;
    }

    try {
        // Fetch student_id and attendance_date associated with the attendance_id
        $stmt = $conn->prepare("SELECT student_id, attendance_date FROM tbl_attendance WHERE attendance_id = ?");
        $stmt->execute([$attendance_id]);
        $attendance = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$attendance) {
            $response['message'] = 'Attendance record not found.';
            echo json_encode($response);
            exit;
        }

        $student_id = $attendance['student_id'];
        $attendance_date = $attendance['attendance_date'];

        // Delete the attendance record
        $stmt = $conn->prepare("DELETE FROM tbl_attendance WHERE attendance_id = ?");
        $result = $stmt->execute([$attendance_id]);

        $stmt = $conn->prepare("DELETE FROM p_history WHERE student_id = ? AND datep = ?");
        $stmt->execute([$student_id, $attendance_date]);

        $response['status'] = 'success';
        
    } catch (PDOException $e) {
        $response['message'] = 'Database error: ' . $e->getMessage();
    }
    
    echo json_encode($response);
}
?>
