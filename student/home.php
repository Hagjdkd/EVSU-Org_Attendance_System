<?php
session_start();
include("../conn/conn.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit;
}

$student_id = $_SESSION['student_id'];
$stmt = $conn->prepare("SELECT * FROM tbl_student WHERE student_id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    echo "Student not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVSU || Student Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="wrapper">
    <?php include('assets/sidebar.php'); ?>

    <div class="content">
        <div class="title">
            <h4>Welcome, <?= htmlspecialchars($student['fname'] . ' ' . $student['lname']) ?></h4>
            <span>Student Dashboard</span>
        </div>

        <div class="info-card">
            <div class="row">
                <div class="col-md-6 info-row">
                    <span class="info-label">Student ID:</span> <?= htmlspecialchars($student['student_id']) ?>
                </div>
                <div class="col-md-6 info-row">
                    <span class="info-label">Full Name:</span> <?= htmlspecialchars($student['lname'] . ', ' . $student['fname'] . ' ' . $student['mname']) ?>
                </div>
                <div class="col-md-6 info-row">
                    <span class="info-label">Department:</span> <?= htmlspecialchars($student['department']) ?>
                </div>
                <div class="col-md-6 info-row">
                    <span class="info-label">Year Level:</span> <?= htmlspecialchars($student['year']) ?>
                </div>
                <div class="col-md-6 info-row">
                    <span class="info-label">Section:</span> <?= htmlspecialchars($student['section']) ?>
                </div>
                <div class="col-md-6 info-row">
                    <span class="info-label">Payment Status:</span> <?= htmlspecialchars($student['student_payment']) ?>
                </div>
                <div class="col-md-6 info-row">
                    <span class="info-label">Registered On:</span> <?= htmlspecialchars($student['reg_date']) ?>
                </div>
            </div>

            <div class="qr-section">
                <h5>Your QR Code</h5>
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= urlencode($student['generated_code']) ?>" alt="QR Code">
                <p class="mt-2 text-muted">Generated Code: <?= htmlspecialchars($student['generated_code']) ?></p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
