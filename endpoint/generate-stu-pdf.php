<?php
require('../lib/fpdf.php');
// Database connection
include('../conn/conn.php'); // Adjust path as necessary

// Create instance of FPDF
$pdf = new FPDF();
$pdf->AddPage();
// Set font to Arial, bold, size 14
$pdf->SetFont('Arial', 'B', 14); 

// Add a title to the PDF with the current date
$date = date('Y-m-d');
$pdf->Cell(0, 10, 'CTEAS Students List - Downloaded: ' . $date, 0, 1, 'C');
$pdf->Ln(); // Line break

// Reset font to Arial, bold, size 10 for the rest of the document
$pdf->SetFont('Arial', 'B', 10);
// Table header
$pdf->Cell(10, 10, 'No', 1);
$pdf->Cell(40, 10, 'Student ID', 1);
$pdf->Cell(60, 10, 'Full Name', 1);
$pdf->Cell(40, 10, 'Department', 1);
$pdf->Cell(20, 10, 'Year', 1);
$pdf->Cell(20, 10, 'Points', 1);
$pdf->Ln();
$pdf->SetFont('Arial', '', 10);
// Fetch student data from database
try {
    $stmt = $conn->prepare("SELECT * FROM tbl_student ORDER BY lname ASC");
    $stmt->execute();
    $result = $stmt->fetchAll();
} catch (PDOException $e) {
    die('Database query failed: ' . $e->getMessage());
}

$studentnumber = 0;

foreach ($result as $row) {
    $studentnumber++;
    $studentID = $row["student_id"];

    $studentlName = htmlspecialchars($row["lname"]);
    $studentfName = htmlspecialchars($row["fname"]);
    $studentmName = htmlspecialchars($row["mname"]);

    if(strlen($studentmName)!=0){
        $studentName = htmlspecialchars($studentlName.", ".$studentfName." ".$row["mname"]);
    } else {
        $studentName = htmlspecialchars($studentlName.", ".$studentfName);
    }

    $studentDepartment = $row["department"];
    $studentYear = $row["year"];

    $stmt = $conn->prepare("SELECT 
    SUM(CASE WHEN type = 'add' THEN points ELSE 0 END) AS add_points,
    SUM(CASE WHEN type = 'subtract' THEN points ELSE 0 END) AS subtract_points
    FROM p_history
    WHERE student_id = ?");
    $stmt->execute([$studentID]);
    $result = $stmt->fetch();
    $add_points = $result['add_points'] ?: 0; 
    $subtract_points = $result['subtract_points'] ?: 0;

    // Calculate total points
    $total_points = $add_points - $subtract_points;

    // Set points to 0 if negative
    if ($total_points < 0) {
    $total_points = 0;
    }
    $studentPoint = $total_points;

    $pdf->Cell(10, 10, $studentnumber, 1);
    $pdf->Cell(40, 10, $studentID, 1);
    $pdf->Cell(60, 10, $studentName, 1);
    $pdf->Cell(40, 10, $studentDepartment, 1);
    $pdf->Cell(20, 10, $studentYear, 1);
    $pdf->Cell(20, 10, $studentPoint, 1);
    $pdf->Ln();
}

// Add downloaded date at the bottom right corner
$pdf->SetY(5); // Position at 1.5 cm from top of page
$pdf->SetFont('Arial', '', 8);
$pdf->SetTextColor(169, 169, 169); // Gray color
$dateDownloaded = 'Downloaded ' . date('F j, Y');
$pdf->Cell(0, 10, $dateDownloaded, 0, 0, 'R');

// Output the PDF
$pdf->Output('D', 'Student_List.pdf');
?>
