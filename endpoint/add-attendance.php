<?php
// add-attendance.php

header('Content-Type: application/json');

include('../conn/conn.php'); // Adjust path if necessary

$response = ['status' => 'error', 'message' => 'An unknown error occurred.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qr_code = isset($_POST['qr_code']) ? $_POST['qr_code'] : '';
    $attendance_date = isset($_POST['attendance_date']) ? $_POST['attendance_date'] : date('Y-m-d');

    // Validate qr_code
    if (empty($qr_code)) {
        header("Location: ../admin/attendance.php?m=?");
        exit;
    }

    try {
        // Retrieve student_id using the qr_code
        $stmt = $conn->prepare("SELECT student_id FROM tbl_student WHERE generated_code = ?");
        $stmt->execute([$qr_code]);
        $student = $stmt->fetch();

        if (!$student) {
            header("Location: ../admin/attendance.php?m=??");
            exit;
        }

        $student_id = $student['student_id'];

        // Check if attendance record already exists for the given date
        $stmt = $conn->prepare("SELECT * FROM tbl_attendance WHERE student_id = ? AND attendance_date = ?");
        $stmt->execute([$student_id, $attendance_date]);
        $existingRecord = $stmt->fetch();

        if ($existingRecord) {
            header("Location: ../admin/attendance.php?m=!!");
            exit;
        } else {
            // Get current time in local timezone and format it to HH:MM
            date_default_timezone_set('Asia/Manila'); // Adjust to your timezone
            $currentTime = date('H:i');

            // Insert new attendance record with formatted time and selected date
            $stmt = $conn->prepare("INSERT INTO tbl_attendance (student_id, attendance_time, attendance_date) VALUES (?, ?, ?)");
            $result = $stmt->execute([$student_id, $currentTime, $attendance_date]);

            if ($result) {
                // Update attendance points for the student
                $stmt = $conn->prepare("SELECT att_point FROM tbl_attendance WHERE student_id = ?");
                $stmt->execute([$student_id]);
                $attPoints = $stmt->fetchColumn();

                if ($attPoints !== false) {
                    // Calculate new attendance points
                    $newAttPoints = $attPoints + 10;

                    // Update tbl_attendance with new attendance points
                    $stmt = $conn->prepare("UPDATE tbl_attendance SET att_point = ? WHERE student_id = ?");
                    $stmt->execute([$newAttPoints, $student_id]);

                    $stmt = $conn->prepare("INSERT INTO p_history(student_id, type, points, action, datep) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$student_id, "add", "10", "attendance", $attendance_date]);

                    header("Location: ../admin/attendance.php?m=!");
                    exit;
                } else {
                    header("Location: ../admin/attendance.php?m=?");
                    exit;
                }
            } else {
                header("Location: ../admin/attendance.php?m=?");
                exit;
            }
        }
    } catch (PDOException $e) {
        $response['message'] = 'Database error: ' . $e->getMessage();
    }

    echo json_encode($response);
}
?>
