<?php
include("../conn/conn.php"); 
include("../settings/modals.php"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVSU || SSG-ORG</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- Data Table -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.css" />

    <!-- Custom Styles -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap');

        * {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
             background: linear-gradient(to bottom, #E85D04 0%, #F4BC06 100%);
            background-blend-mode: multiply, multiply;
            background-attachment: fixed;
            background-repeat: no-repeat;
            background-size: cover;
            font-size: 14px;
        }

        .main {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 90vh;
            padding: 60px;
            box-sizing: border-box;
        }

        .student-container {
            width: 80%;
            max-height: 90vh;
            border-radius: 20px;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.8);
            box-shadow: rgba(0, 0, 0, 0.2) 0px 4px 8px;
            position: relative;
            overflow: hidden;
        }

        .student-list {
            max-height: 70vh;
            overflow-y: auto;
            padding-right: 15px;
            box-sizing: content-box;
        }

        .student-list::-webkit-scrollbar {
            width: 12px;
        }

        .student-list::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0.5);
            border-radius: 10px;
        }

        .student-list::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .student-list {
            scrollbar-width: thin;
            scrollbar-color: rgba(0, 0, 0, 0.5) rgba(0, 0, 0, 0.1);
        }

        .title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 20px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .title h4 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }

        .title .btn {
            margin-left: 10px;
        }

        .title .btn-primary {
            background-color: #007bff;
            border: none;
        }

        .title .btn-dark {
            background-color: #D00000;
            border: none;
        }

        .action-button .btn {
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <?php include("../plugin/header.php"); ?>

    <div class="main">
        <div class="student-container">
            <div class="title">
                <h4>List of Students</h4>
                <button class="btn" style="background-color: #D00000" onclick="saveAsPDF()">
                    <img src="../img/print1.png" alt="Save" width="24" height="24" style="color: white; margin-right: 10px;"> PDF
                </button>
                <button class="btn btn-dark" data-toggle="modal" data-target="#addStudentModal">Add Student</button>
            </div>
            <div class="student-list">
                <div class="table-container table-responsive">
                    <table class="table text-center table-sm" id="studentTable">
                        <thead class="thead-dark">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Student ID</th>
                                <th scope="col">Full Name</th>
                                <th scope="col" hidden>Last Name</th>
                                <th scope="col" hidden>First Name</th>
                                <th scope="col" hidden>Middle Name</th>
                                <th scope="col">College</th>
                                <th scope="col">Year</th>
                                <th scope="col">Block</th>
                                <th scope="col">Points</th>
                                <th scope="col">Payment</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                try {
                                    $stmt = $conn->prepare("SELECT * FROM tbl_student");
                                    $stmt->execute();
                                    $result = $stmt->fetchAll();
                                    $studentnumber = 0;

                                    foreach ($result as $row) {
                                        $studentnumber += 1;
                                        $studentID = htmlspecialchars($row["student_id"]);
                                        $studentlName = htmlspecialchars($row["lname"]);
                                        $studentfName = htmlspecialchars($row["fname"]);
                                        $studentmName = htmlspecialchars($row["mname"]);

                                        if(strlen($studentmName) != 0){
                                            $studentName = htmlspecialchars($studentlName . ", " . $studentfName . " " . $studentmName[0] . ".");
                                        } else {
                                            $studentName = htmlspecialchars($studentlName . ", " . $studentfName);
                                        }

                                        $studentDepartment = htmlspecialchars($row["department"]);
                                        $studentYear = htmlspecialchars($row["year"]);
                                        $studentSection = htmlspecialchars($row["section"]);
                                        $studentPayment = htmlspecialchars($row["student_payment"]);
                                        $qrCode = htmlspecialchars($row["generated_code"]);

                                        // Retrieve points for the current student
                                        $stmt = $conn->prepare("SELECT 
                                                                    SUM(CASE WHEN type = 'add' THEN points ELSE 0 END) AS add_points,
                                                                    SUM(CASE WHEN type = 'subtract' THEN points ELSE 0 END) AS subtract_points
                                                                FROM p_history
                                                                WHERE student_id = ?");
                                        $stmt->execute([$studentID]);
                                        $result = $stmt->fetch();
                                        $add_points = $result['add_points'] ?: 0; 
                                        $subtract_points = $result['subtract_points'] ?: 0;

                                        // Retrieve points for the special student ID '00-00-00000'
                                        $stmt = $conn->prepare("SELECT 
                                                                    SUM(CASE WHEN type = 'add' THEN points ELSE 0 END) AS add_points,
                                                                    SUM(CASE WHEN type = 'subtract' THEN points ELSE 0 END) AS subtract_points
                                                                FROM p_history
                                                                WHERE student_id = '00-00-00000'");
                                        $stmt->execute();
                                        $result = $stmt->fetch();
                                        $special_add_points = $result['add_points'] ?: 0;
                                        $special_subtract_points = $result['subtract_points'] ?: 0;

                                        // Calculate total points for the current student including special ID points
                                        $total_add_points = $add_points + $special_add_points;
                                        $total_subtract_points = $subtract_points + $special_subtract_points;
                                        $total_points = $total_add_points - $total_subtract_points;

                                        // Set points to 0 if negative
                                        if ($total_points < 0) {
                                            $total_points = 0;
                                        }

                                        $studentPoint = $total_points;
                                        ?>

                                        <tr>
                                            <th scope="row"> <?= $studentnumber ?> </th>
                                            <td id="studentID-<?= $studentID ?>"><?= $studentID ?></td>
                                            <td id="studentName-<?= $studentID ?>"><?= $studentName ?></td>
                                            <td id="studentlName-<?= $studentID ?>" hidden><?= $studentlName ?></td>
                                            <td id="studentfName-<?= $studentID ?>" hidden><?= $studentfName ?></td>
                                            <td id="studentmName-<?= $studentID ?>" hidden><?= $studentmName ?></td>
                                            <td id="studentDepartment-<?= $studentID ?>"><?= $studentDepartment ?></td>
                                            <td id="studentYear-<?= $studentID ?>"><?= $studentYear ?></td>
                                            <td id="studentSection-<?= $studentID ?>"><?= $studentSection ?></td>
                                            <td id="studentPoint-<?= $studentID ?>"><?= $studentPoint ?></td>
                                            <td id="studentPayment-<?= $studentID ?>"><?= $studentPayment ?></td>
                                            <td>
                                                <div class="action-button">
                                                    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#qrCodeModal<?= $studentID ?>">
                                                        <img src="https://cdn-icons-png.flaticon.com/512/1341/1341632.png" alt="" width="16">
                                                    </button>

                                                    <!-- QR Modal -->
                                                    <div class="modal fade" id="qrCodeModal<?= $studentID ?>" tabindex="-1" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title"><?= $studentName ?>'s QR Code</h5>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body text-center">
                                                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= urlencode($qrCode) ?>" alt="" width="300">
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <button class="btn btn-secondary btn-sm" onclick="updateStudent('<?= $studentID ?>')">&#128393;</button>
                                                    <button class="btn btn-danger btn-sm" onclick="deleteStudent('<?= $studentID ?>')">
                                                        <img src="../img/remove.png" alt="Delete" width="20" height="20">
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } catch (PDOException $e) {
                                    echo "<tr><td colspan='11'>Error fetching student data: " . htmlspecialchars($e->getMessage()) . "</td></tr>";
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals for Add and Update Students -->
    <?php include("../settings/modals.php"); ?>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#studentTable').DataTable();
        });

        function updateStudent(id) {
            $("#updateStudentModal").modal("show");

            // Fetch student data
            let studentID = $("#studentID-" + id).text();
            let studentlName = $("#studentlName-" + id).text();
            let studentfName = $("#studentfName-" + id).text();
            let studentmName = $("#studentmName-" + id).text();
            let studentDepartment = $("#studentDepartment-" + id).text();
            let studentYear = $("#studentYear-" + id).text();
            let studentSection = $("#studentSection-" + id).text();
            let studentPayment = $("#studentPayment-" + id).text(); // Ensure the ID matches

            // Fill form with student data
            $("#updateStudentId").val(studentID);
            $("#updateFirstName").val(studentfName);
            $("#updateMiddleName").val(studentmName);
            $("#updateLastName").val(studentlName);
            $("#updateCourse").val(studentDepartment); // Ensure consistency with form's name
            $("#updateYear").val(studentYear);
            $("#updateSection").val(studentSection);
            $("#updatePayment").val(studentPayment);
        }

        function deleteStudent(id) {
            if (confirm("Are you sure you want to delete this student?")) {
                window.location.href = `../endpoint/delete-student.php?student_id=${encodeURIComponent(id)}`;
            }
        }

        function saveAsPDF() {
            window.location.href = '../endpoint/generate-stu-pdf.php';
        }
    </script>
    
    <?php include("../plugin/footer.php"); ?>
</body>
</html>
