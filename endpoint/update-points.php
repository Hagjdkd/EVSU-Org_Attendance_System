<?php
session_start();
require '../conn/conn.php'; // Database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $points = (int) $_POST['points'];
    $action = $_POST['action'];
    $info = $_POST['info'];

    try {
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

            $stmt = $conn->prepare("INSERT INTO p_history (student_id, type, points, action) VALUES (?, ?, ?, ?)");
            $stmt->execute([$student_id, $type, $points, $info]);
        } elseif ($action == 'add_all' || $action == 'deduct_all') {
            // Update points for all students
            $stmt = $conn->prepare("UPDATE tbl_attendance SET att_point = att_point + ?");
            $stmt->execute([$newAttPoints]);

            $stmt = $conn->prepare("SELECT student_id FROM tbl_student");
            $stmt->execute();
            $students = $stmt->fetchAll(PDO::FETCH_COLUMN);

            // Log one entry for system-wide update
            $stmt = $conn->prepare("INSERT INTO p_history (student_id, type, points, action) VALUES (?, ?, ?, ?)");
            $stmt->execute(['00-00-00000', $type, $points, $info]);
        }

        $conn->commit();

        // Redirect with success message
        echo "<script>
                alert('Points updated successfully.');
                window.location.href = '../admin/masterlist.php';
              </script>";
        exit;

    } catch (Exception $e) {
        $conn->rollBack();
        echo "<script>
                alert('Failed to update points: " . addslashes($e->getMessage()) . "');
                window.history.back();
              </script>";
        exit;
    }
}
?>
