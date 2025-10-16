<?php
session_start();

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Update the session with the selected date from POST request if available
if (isset($_POST['attendance_date'])) {
    $_SESSION['attendance_date'] = $_POST['attendance_date'];
}

// Default date to today if no date is selected
$selectedDate = isset($_SESSION['attendance_date']) ? $_SESSION['attendance_date'] : date('Y-m-d');

// Database connection
include('../conn/conn.php');

// Prepare the query to fetch all attendance data
$stmt = $conn->prepare("
    SELECT tbl_attendance.*, tbl_student.fname, tbl_student.lname, tbl_student.mname, tbl_student.department, tbl_student.year, tbl_student.section 
    FROM tbl_attendance 
    JOIN tbl_student ON tbl_student.student_id = tbl_attendance.student_id
");
$stmt->execute();
$result = $stmt->fetchAll();

include("../settings/modals.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VSU || CTEAS-SS</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap');
        * { margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
        body {   background: linear-gradient(to bottom, #E85D04 0%, #F4BC06 100%);  background-blend-mode: multiply,multiply; background-attachment: fixed; background-repeat: no-repeat; background-size: cover; font-size: 14px; }
        .main { display: flex; justify-content: center; align-items: center; height: 91.5vh; }
        .attendance-container { height: 90%; width: 90%; border-radius: 20px; padding: 40px; background-color: rgba(255, 255, 255, 0.8); display: flex; flex-wrap: wrap; }
        .attendance-container > div { box-shadow:#D00000 0px 3px 8px; border-radius: 10px; padding: 30px; }
        .attendance-list { flex: 2; display: flex; flex-direction: column; }
        .qr-container { flex: 1; display: flex; flex-direction: column; justify-content: center; align-items: center; position: relative; }
        .scanner-con { width: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .scanner-con h5 { margin-bottom: 10px; background: rgba(255, 255, 255, 0.8); padding: 10px; border-radius: 5px; text-align: center; width: 100%; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        #interactive { width: 100%; max-width: 100%; height: auto; max-height: 500px; object-fit: contain; border: 1px solid #ddd; transform: scaleX(-1); } /* Flip the video horizontally */
        .table-container { max-height: 500px; overflow-y: auto; }
        .save-pdf-button { position: absolute; bottom: 10px; left: 50%; transform: translateX(-50%); z-index: 10; }
    </style>

</head>
<body>
    <?php include("../plugin/header.php"); ?>

    <div class="main">
        <div class="attendance-container row">
            <div class="attendance-list col-8">
                <div class="d-flex justify-content-between align-items-center">
                    <h4>Present students on <?= htmlspecialchars($selectedDate) ?></h4>
                    <form method="POST" class="form-inline">
                        <input type="date" name="attendance_date" id="attendance_date" class="form-control mr-2" value="<?= htmlspecialchars($selectedDate) ?>" placeholder="Select Date">
                        <button type="submit" class="btn" style="background-color: #D00000;color:white;">Filter</button>
                    </form>
                </div>
                <?php if (isset($_GET['m'])): ?>
                    <div class="alert mt-3" style="
                        <?php 
                        if ($_GET['m'] == "?" || $_GET['m'] == "??" || $_GET['m'] == "!!" || $_GET['m'] == "1") {
                            echo 'background-color: #f8d7da; color: #721c24; border-color: #f5c6cb;';
                        } else {
                            echo 'background-color: #d4edda; color: #155724; border-color: #c3e6cb;';
                        }
                        ?>">
                        <?php 
                        if ($_GET['m'] == "?") {
                            echo "Failed to record attendance";
                        } elseif ($_GET['m'] == "??") {
                            echo "QR Code not registered.";
                        } elseif ($_GET['m'] == "!!") {
                            echo "Student is already registered for this day.";
                        } elseif ($_GET['m'] == "1") {
                            echo "Failed to delete attendance.";
                        } elseif ($_GET['m'] == "0") {
                            echo "Attendance successfully deleted.";
                        } else {
                            echo "Attendance Added!";
                        }
                        ?>
                    </div>
                <?php endif; ?>

                <div class="table-container table-responsive">
                    <table class="table text-center table-sm" id="attendanceTable">
                        <thead class="thead-dark green">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Student ID</th>
                                <th scope="col">Full Name</th>
                                <th scope="col">College</th>
                                <th scope="col">Time In</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $filteredResults = array_filter($result, function($row) use ($selectedDate) {
                                    return $row["attendance_date"] === $selectedDate;
                                });

                                if (empty($filteredResults)): ?>
                                    <tr>
                                        <td colspan="6">No records for this day.</td>
                                    </tr>
                                <?php else: 
                                    $attnumber = 0;
                                    foreach ($filteredResults as $row) {
                                        $attnumber += 1;
                                        $attendanceID = htmlspecialchars($row["attendance_id"]);
                                        $studentID = htmlspecialchars($row["student_id"]);
                                        $studentlName = htmlspecialchars($row["lname"]);
                                        $studentfName = htmlspecialchars($row["fname"]);
                                        $studentmName = htmlspecialchars($row["mname"]);

                                        $studentName = strlen($studentmName) != 0 
                                            ? htmlspecialchars($studentlName.", ".$studentfName." ".$row["mname"][0].".") 
                                            : htmlspecialchars($studentlName.", ".$studentfName);

                                        $studentCourse = htmlspecialchars($row["department"]);
                                        $studentYear = htmlspecialchars($row["year"]);
                                        $studentBlock = htmlspecialchars($row["section"]);
                                        $timeIn = htmlspecialchars($row["attendance_time"]);
                                ?>

                                <tr>
                                    <th scope="row"><?= $attnumber ?></th>
                                    <td><?= $studentID ?></td>
                                    <td><?= $studentName ?></td>
                                    <td><?= $studentCourse." - ".$studentYear." ".$studentBlock ?></td>
                                    <td><?= $timeIn ?></td>
                                    <td>
                                        <div class="action-button">
                                            <button class="btn btn-danger delete-button" onclick="deleteAttendance(<?= $attendanceID ?>)">
                                                <img src="../img/remove.png" alt="Delete" width="20" height="20">
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <?php
                                    }
                                endif;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="qr-container col-4">
                <div class="scanner-con">
                    <h5 class="text-center">Scan here!</h5>
                    <video id="interactive" class="viewport"></video>
                </div>

                <div class="qr-detected-container" style="display: none;">
                    <form action="../endpoint/add-attendance.php" method="POST">
                        <h4 class="text-center">QR Code Detected!</h4>
                        <input type="hidden" id="detected-qr-code" name="qr_code">
                        <input type="hidden" name="attendance_date" value="<?= htmlspecialchars($selectedDate) ?>">
                        <button type="submit" class="btn btn-dark form-control">Add attendance</button>
                    </form>
                </div>
                
                <button class="btn save-pdf-button"style="background-color:#D00000;color:white;" onclick="savePDF()"><img src="../img/print1.png" alt="Save" width="24" height="24" style="margin-right: 10px;"> PDF</button>
            </div>
        </div>
    </div>

    <!-- JS scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/@zxing/library@latest"></script>
    <script src="../js/pdfmake.min.js"></script>
    <script src="../js/vfs_fonts.js"></script>
    <script src="../js/custom.js"></script>

    <script>
        const codeReader = new ZXing.BrowserQRCodeReader();
        const videoElement = document.getElementById('interactive');

        codeReader.decodeFromVideoDevice(null, videoElement, (result, err) => {
            if (result) {
                document.getElementById('detected-qr-code').value = result.text;
                document.querySelector('.qr-detected-container').style.display = 'block';
                codeReader.reset();
            }
        }).catch(err => {
            console.error(err);
        });

        function deleteAttendance(id) {
            if (confirm('Are you sure you want to delete this attendance record?')) {
                $.ajax({
                    url: '../endpoint/delete-attendance.php',
                    type: 'GET',
                    dataType: 'json',
                    data: { id: id },
                    success: function(response) {
                        if (response.status === 'success') {
                            // Reload the page to reflect changes
                            window.location.href = 'attendance.php?m=0';
                        } else {
                            // Show error message
                            alert(response.message);
                            // Optionally, you could reload the page with a different message
                            window.location.href = 'attendance.php?m=1';
                        }
                    },
                    error: function() {
                        alert('An error occurred while deleting the record.');
                    }
                });
            }
        }

        function savePDF() {
            window.location.href = '../endpoint/generate-att-pdf.php?date=' + encodeURIComponent('<?= $selectedDate ?>');
        }
    </script>
</body>
</html>
