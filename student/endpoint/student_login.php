<?php
session_start();
include('../../conn/conn.php'); // adjust path if needed

if (!isset($_POST['qr_code'])) {
    header("Location: ../index.php?error=1");
    exit;
}

$qr = trim($_POST['qr_code']);

$stmt = $conn->prepare("SELECT * FROM tbl_student WHERE generated_code = ?");
$stmt->execute([$qr]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if ($student) {
    $_SESSION['student_id'] = $student['student_id'];
    $_SESSION['fname'] = $student['fname'];
    $_SESSION['lname'] = $student['lname'];
    $_SESSION['mname'] = $student['mname'];
    $_SESSION['department'] = $student['department'];
    $_SESSION['section'] = $student['section'];
    $_SESSION['year'] = $student['year'];
    $_SESSION['student_payment'] = $student['student_payment'];
    $_SESSION['reg_date'] = $student['reg_date'];
    $_SESSION['generated_code'] = $student['generated_code'];
    header("Location: ../home.php");
    exit;
} else {
    header("Location: ../index.php?error=invalid");
    exit;
}
?>
