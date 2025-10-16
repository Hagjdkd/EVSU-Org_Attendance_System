<?php
include('../conn/conn.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if all required POST parameters are set
    if (isset($_POST['student_id'], $_POST['first_name'], $_POST['last_name'], $_POST['course'], $_POST['year'], $_POST['section'], $_POST['payment'])) {
        // Sanitize and trim input values
        $studentId = htmlspecialchars(trim($_POST['student_id']));
        $firstName = htmlspecialchars(trim($_POST['first_name']));
        $lastName = htmlspecialchars(trim($_POST['last_name']));
        $middleName = !empty($_POST['middle_name']) ? htmlspecialchars(trim($_POST['middle_name'])) : null;
        $department = htmlspecialchars(trim($_POST['course'])); // Ensure consistency with form field name
        $year = htmlspecialchars(trim($_POST['year']));
        $section = htmlspecialchars(trim($_POST['section']));
        $payment = htmlspecialchars(trim($_POST['payment']));
        
        try {
            // Prepare the SQL UPDATE statement
            $stmt = $conn->prepare("
                UPDATE tbl_student 
                SET fname = :first_name, lname = :last_name, mname = :middle_name, department = :department, year = :year, section = :section, student_payment = :payment 
                WHERE student_id = :student_id
            ");
            
            // Bind parameters to the prepared statement
            $stmt->bindParam(":student_id", $studentId, PDO::PARAM_STR);
            $stmt->bindParam(":first_name", $firstName, PDO::PARAM_STR);
            $stmt->bindParam(":last_name", $lastName, PDO::PARAM_STR);
            $stmt->bindParam(":middle_name", $middleName, PDO::PARAM_STR);
            $stmt->bindParam(":department", $department, PDO::PARAM_STR);
            $stmt->bindParam(":year", $year, PDO::PARAM_INT);
            $stmt->bindParam(":section", $section, PDO::PARAM_STR);
            $stmt->bindParam(":payment", $payment, PDO::PARAM_STR);

            // Execute the statement and handle success or failure
            if ($stmt->execute()) {
                header("Location: ../admin/masterlist.php?success=" . urlencode("Student updated successfully"));
                exit();
            } else {
                $errorInfo = $stmt->errorInfo(); // Get SQL error info
                error_log("SQL error: " . $errorInfo[2], 0);
                header("Location: ../admin/masterlist.php?error=" . urlencode("Failed to update student"));
                exit();
            }
        } catch (PDOException $e) {
            // Log and handle database errors
            error_log("Database error: " . $e->getMessage(), 0);
            header("Location: ../admin/masterlist.php?error=" . urlencode("Database error"));
            exit();
        }
    } else {
        // Handle missing fields
        header("Location: ../admin/masterlist.php?error=" . urlencode("All fields are required"));
        exit();
    }
} else {
    // Handle invalid request method
    header("Location: ../admin/masterlist.php?error=" . urlencode("Invalid request method"));
    exit();
}
?>
