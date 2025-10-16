<?php
require('../lib/fpdf.php');
include('../conn/conn.php'); // Adjust path as necessary

// Start session
session_start();

// Check if student ID is set in the session
if (!isset($_SESSION['stid'])) {
    die('Student ID not set in session.');
}
$student_id = $_SESSION['stid'];
$overall_points = $_SESSION['points'];

// Clear session variables
unset($_SESSION['stid']);
unset($_SESSION['points']);

// Create instance of FPDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);

// Function to fetch student details (name)
function fetchStudentName($conn, $student_id) {
    try {
        // Fetch all students and search for the specific student ID
        $stmt = $conn->prepare("SELECT * FROM tbl_student");
        $stmt->execute();
        $result = $stmt->fetchAll();

        foreach ($result as $row) {
            $currentStudentID = htmlspecialchars($row["student_id"]);

            if ($currentStudentID === $student_id) {
                $studentlName = htmlspecialchars($row["lname"]);
                $studentfName = htmlspecialchars($row["fname"]);
                $studentmName = htmlspecialchars($row["mname"]);

                if (strlen($studentmName) != 0) {
                    return htmlspecialchars($studentlName . ", " . $studentfName . " " . $studentmName[0] . ".");
                } else {
                    return htmlspecialchars($studentlName . ", " . $studentfName);
                }
            }
        }

        return 'Unknown Student'; // Default if student ID not found
    } catch (PDOException $e) {
        die('Database query failed: ' . $e->getMessage());
    }
}

// Fetch student name
$student_name = fetchStudentName($conn, $student_id);

// Title with student ID and name
$pdf->Cell(0, 10, 'Points History for Student ID: ' . $student_id, 0, 1, 'C');
$pdf->Ln();


$pdf->Cell(0, 10, 'Student Name: ' . $student_name, 0, 1);
$pdf->Cell(0, 10, 'Total Points: ' . $overall_points, 1, 1);
$pdf->SetFont('Arial', 'B', 10);

// Table headers
$pdf->Cell(40, 10, 'Date', 1);
$pdf->Cell(40, 10, 'Type', 1);
$pdf->Cell(30, 10, 'Points', 1);
$pdf->Cell(80, 10, 'Action', 1);
$pdf->Ln();
$pdf->SetFont('Arial', '', 10);

// Function to fetch and output student history
function fetchAndOutputHistory($pdf, $conn, $student_id) {
    try {
        $stmt = $conn->prepare("SELECT datep, type, points, action FROM p_history WHERE student_id = ? ORDER BY datep ASC");
        $stmt->execute([$student_id]);
        $result = $stmt->fetchAll();
        
        if (empty($result)) {
            $pdf->Cell(0, 10, 'No records found for student ID: ' . $student_id, 0, 1, 'C');
        } else {
            foreach ($result as $row) {
                $date = $row['datep'];
                $type = $row['type'];
                $points = $row['points'];
                $action = htmlspecialchars($row['action']);

                $pdf->Cell(40, 10, $date, 1);
                $pdf->Cell(40, 10, $type, 1);
                $pdf->Cell(30, 10, $points, 1);
                $pdf->Cell(80, 10, $action, 1);
                $pdf->Ln();
            }
        }
    } catch (PDOException $e) {
        die('Database query failed: ' . $e->getMessage());
    }
}

// Output history for the session student ID
fetchAndOutputHistory($pdf, $conn, $student_id);

// Output history for student ID 00-00-00000
$special_id = '00-00-00000';
$pdf->Ln();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Points for all', 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
fetchAndOutputHistory($pdf, $conn, $special_id);

// Add download date
$pdf->SetY(5);
$pdf->SetFont('Arial', '', 8);
$pdf->SetTextColor(169, 169, 169); 
$dateDownloaded = 'Downloaded ' . date('F j, Y');
$pdf->Cell(0, 10, $dateDownloaded, 0, 0, 'R');

// Output the PDF
$pdf->Output('D', 'Transaction_History_' . $student_id . '.pdf');
?>
