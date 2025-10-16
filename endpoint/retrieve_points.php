<?php
session_start(); // Start the session

header('Content-Type: application/json');

include('../conn/conn.php'); // Adjust path if necessary

$response = ['status' => 'error', 'message' => 'An unknown error occurred.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qr_code = isset($_POST['qr_code']) ? $_POST['qr_code'] : '';

    // Validate qr_code
    if (empty($qr_code)) {
        $_SESSION['message'] = 'QR code is missing.';
        header("Location: ../admin/points.php");
        exit;
    }

    try {
        // Retrieve student_id using the qr_code
        $stmt = $conn->prepare("SELECT student_id FROM tbl_student WHERE generated_code = ?");
        $stmt->execute([$qr_code]);
        $student = $stmt->fetch();
        $student_id = $student['student_id'];

        // Initialize total points variables
        $total_add_points = 0;
        $total_subtract_points = 0;

        // Get points for the provided student_id
        $stmt = $conn->prepare("SELECT 
                                    SUM(CASE WHEN type = 'add' THEN points ELSE 0 END) AS add_points,
                                    SUM(CASE WHEN type = 'subtract' THEN points ELSE 0 END) AS subtract_points
                                FROM p_history
                                WHERE student_id = ?");
        $stmt->execute([$student_id]);
        $result = $stmt->fetch();
        $total_add_points += $result['add_points'] ?: 0; // Default to 0 if null
        $total_subtract_points += $result['subtract_points'] ?: 0; // Default to 0 if null

        // Get points for the special student_id '00-00-00000' if it exists
        $stmt = $conn->prepare("SELECT 
                                    SUM(CASE WHEN type = 'add' THEN points ELSE 0 END) AS add_points,
                                    SUM(CASE WHEN type = 'subtract' THEN points ELSE 0 END) AS subtract_points
                                FROM p_history
                                WHERE student_id = '00-00-00000'");
        $stmt->execute();
        $result = $stmt->fetch();
        $total_add_points += $result['add_points'] ?: 0; // Default to 0 if null
        $total_subtract_points += $result['subtract_points'] ?: 0; // Default to 0 if null

        // Calculate total points
        $total_points = $total_add_points - $total_subtract_points;

        // Set points to 0 if negative
        if ($total_points < 0) {
            $total_points = 0;
        }

        // Store points in session
        $_SESSION['points'] = $total_points;
        $_SESSION['stid'] = $student_id;

        header("Location: ../admin/points.php");
        exit;

    } catch (PDOException $e) {
        $_SESSION['message'] = 'Database error: ' . $e->getMessage();
        header("Location: ../admin/attendance.php");
        exit;
    }
}
?>
