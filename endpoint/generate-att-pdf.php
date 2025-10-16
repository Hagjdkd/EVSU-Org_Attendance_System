<?php
require('../lib/fpdf.php'); // Adjust path as necessary

// Database connection
include('../conn/conn.php');

// Create instance of FPDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14); // Use Arial, a built-in font

// Get the date from the query parameter, default to today if not provided
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$pdf->Cell(0, 10, 'Attendance List - Date: ' . $date, 0, 1, 'C');
$pdf->Ln();
$pdf->SetFont('Arial', 'B', 10); // Use Arial, a built-in font

// Table header
$pdf->Cell(10, 10, 'No', 1);
$pdf->Cell(40, 10, 'Student ID', 1);
$pdf->Cell(60, 10, 'Full Name', 1);
$pdf->Cell(40, 10, 'College', 1);
$pdf->Cell(40, 10, 'Time In', 1);
$pdf->Ln();
$pdf->SetFont('Arial', '', 10);

// Fetch student data from database for the specified date
$stmt = $conn->prepare("
    SELECT tbl_attendance.*, tbl_student.fname, tbl_student.lname, tbl_student.mname, tbl_student.department, tbl_student.year, tbl_student.section 
    FROM tbl_attendance 
    JOIN tbl_student ON tbl_student.student_id = tbl_attendance.student_id
    WHERE tbl_attendance.attendance_date = :date
");
$stmt->bindParam(':date', $date);
$stmt->execute();
$result = $stmt->fetchAll();

$studentnumber = 0;

foreach ($result as $row) {
    $studentnumber++;
    $attendanceID = htmlspecialchars($row["attendance_id"]);
    $studentID = htmlspecialchars($row["student_id"]);
    $studentlName = htmlspecialchars($row["lname"]);
    $studentfName = htmlspecialchars($row["fname"]);
    $studentmName = htmlspecialchars($row["mname"]);

    if (strlen($studentmName) != 0) {
        $studentName = htmlspecialchars($studentlName . ", " . $studentfName . " " . $row["mname"][0] . ".");
    } else {
        $studentName = htmlspecialchars($studentlName . ", " . $studentfName);
    }

    $studentCourse = htmlspecialchars($row["department"]);
    $studentYear = htmlspecialchars($row["year"]);
    $studentBlock = htmlspecialchars($row["section"]);
    $timeIn = htmlspecialchars($row["attendance_time"]);

    $pdf->Cell(10, 10, $studentnumber, 1);
    $pdf->Cell(40, 10, $studentID, 1);
    $pdf->Cell(60, 10, $studentName, 1);
    $pdf->Cell(40, 10, $studentCourse ." - ". $studentYear ."  ". $studentBlock, 1);
    $pdf->Cell(40, 10, $timeIn, 1);
    $pdf->Ln();
}

$pdf->SetY(-15);
$pdf->SetFont('Arial', '', 8);
$pdf->SetTextColor(169, 169, 169); // Gray color
$dateDownloaded = 'Downloaded ' . date('F j, Y');
$pdf->Cell(0, 10, $dateDownloaded, 0, 0, 'R');

// Output the PDF
$pdf->Output('D', 'Attendance_List_' . $date . '.pdf');
?>
