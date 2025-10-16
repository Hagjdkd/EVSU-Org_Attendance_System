<?php
session_start();
require '../conn/conn.php'; // Ensure this file connects to your database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $student_id = $_POST['student_id'];
    $points = (int) $_POST['points'];
    $action = $_POST['action'];
    $info = $_POST['info'];

    try {
        // Begin a transaction
        $conn->beginTransaction();

        if ($action == 'add_single' || $action == 'add_all') {
            $newAttPoints = $points;
            $type = 'add';
        } elseif ($action == 'deduct_single' || $action == 'deduct_all') {
            $newAttPoints = -$points;
            $type = 'subtract';
        } else {
            throw new Exception('Invalid action');
        }

        if ($action == 'add_single' || $action == 'deduct_single') {
            // Update points for one student
            $stmt = $conn->prepare("UPDATE tbl_attendance SET att_point = att_point + ? WHERE student_id = ?");
            $stmt->execute([$newAttPoints, $student_id]);

            $stmt = $conn->prepare("INSERT INTO p_history(student_id, type, points, action) VALUES (?, ?, ?, ?)");
            $stmt->execute([$student_id, $type, $points, $info]);
        } elseif ($action == 'add_all' || $action == 'deduct_all') {
            // Update points for all students
            $stmt = $conn->prepare("UPDATE tbl_attendance SET att_point = att_point + ?");
            $stmt->execute([$newAttPoints]);

            // Insert history for all students
            $stmt = $conn->prepare("SELECT student_id FROM tbl_student");
            $stmt->execute();
            $students = $stmt->fetchAll(PDO::FETCH_COLUMN);

            $stmt = $conn->prepare("INSERT INTO p_history(student_id, type, points, action) VALUES (?, ?, ?, ?)");
            $stmt->execute(['00-00-00000', $type, $points, $info]);
        }

        // Commit the transaction
        $conn->commit();

        // Redirect or inform the user of success
        echo "Points updated successfully.";
    } catch (Exception $e) {
        // Rollback the transaction on error
        $conn->rollBack();
        echo "Failed to update points: " . $e->getMessage();
    }
}
?>
