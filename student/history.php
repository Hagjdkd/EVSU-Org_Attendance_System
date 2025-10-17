<?php
session_start();
include("../conn/conn.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit;
}

$student_id = $_SESSION['student_id'];

// Fetch attendance history
$stmt1 = $conn->prepare("SELECT attendance_date, attendance_id, student_id, attendance_time, att_point 
                         FROM tbl_attendance 
                         WHERE student_id = ?
                         ORDER BY attendance_date DESC");
$stmt1->execute([$student_id]);
$attendance = $stmt1->fetchAll(PDO::FETCH_ASSOC);

// Fetch points/action history
$stmt2 = $conn->prepare("SELECT datep, student_id, type, points, action, history_id 
                         FROM p_history 
                         WHERE student_id = ?
                         ORDER BY datep DESC");
$stmt2->execute([$student_id]);
$history = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVSU || Student History</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="wrapper">
    <?php include('assets/sidebar.php'); ?>

    <div class="content">
        <div class="title">
            <h4>History</h4>
            <span>Attendance & Points</span>
        </div>

        <div class="info-card mb-4">
            <h5><i class="bi bi-calendar-check"></i> Attendance History</h5>
            <div class="table-responsive mt-3">
                <table class="table table-bordered table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Points</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($attendance) > 0): ?>
                            <?php foreach ($attendance as $index => $row): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($row['attendance_date']) ?></td>
                                    <td><?= htmlspecialchars($row['attendance_time']) ?></td>
                                    <td><?= htmlspecialchars($row['att_point']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center text-muted">No attendance records found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="info-card">
            <h5><i class="bi bi-clipboard-data"></i> Points & Action History</h5>
            <div class="table-responsive mt-3">
                <table class="table table-bordered table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Points</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($history) > 0): ?>
                            <?php foreach ($history as $index => $row): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($row['datep']) ?></td>
                                    <td><?= htmlspecialchars($row['type']) ?></td>
                                    <td><?= htmlspecialchars($row['points']) ?></td>
                                    <td><?= htmlspecialchars($row['action']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center text-muted">No points history found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
