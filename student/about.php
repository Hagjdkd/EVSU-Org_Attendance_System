<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVSU || About Us</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/style.css">

    <style>
        .about-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            max-width: 1000px;
            margin: 40px auto;
        }

        .about-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .about-header h2 {
            font-weight: 700;
            color: #D00000;
        }

        .about-header p {
            font-size: 16px;
            color: #333;
        }

        .developer-section {
            margin-top: 50px;
        }

        .developer-card {
            text-align: center;
            background: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            transition: 0.3s;
        }

        .developer-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }

        .developer-card img {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 15px;
            border: 3px solid #D00000;
        }

        .developer-card h5 {
            font-weight: 600;
            color: #D00000;
        }

        .developer-card p {
            margin-bottom: 5px;
            color: #555;
        }

        .developer-role {
            font-size: 13px;
            color: #777;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <?php include('assets/sidebar.php'); ?>

    <div class="content">
        <div class="about-container">
            <div class="about-header">
                <h2>About EVSU Organization Attendance System</h2>
                <p>
                    The <strong>EVSU Organization Attendance System</strong> was developed to enhance and simplify 
                    attendance monitoring during school events, activities, and organization meetings.  
                    By integrating QR code technology, the system allows students to conveniently log in and record 
                    their attendance using a secure and automated process — minimizing errors and reducing manual effort.
                </p>
                <p>
                    This project was created as part of the effort to promote digital transformation within the university, 
                    ensuring efficiency, transparency, and accessibility for both administrators and students.  
                    The system provides a centralized platform where attendance data can be viewed, verified, and reported instantly.
                </p>
            </div>

            <div class="developer-section">
                <h4 class="text-center mb-4"><i class="bi bi-people-fill"></i> Meet the Developers</h4>
                <div class="row justify-content-center">
                    <div class="col-md-4 mb-4">
                        <div class="developer-card">
                            <img src="img/Rommel.jpg" alt="Developer 1">
                            <h5>Rommel S. Del Rosario</h5>
                            <p class="developer-role">Lead Developer / System Designer</p>
                            <p>Specializes in backend development and database design for efficient system flow and performance.</p>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="developer-card">
                            <img src="img/Emman.png" alt="Developer 2">
                            <h5>Emman A. VILLARINO</h5>
                            <p class="developer-role">Frontend Developer / UI Designer</p>
                            <p>Responsible for crafting user-friendly interfaces and ensuring responsive, aesthetic layouts.</p>
                            
                        </div>
                    </div>

                </div>
            </div>

            <p class="text-center mt-4 text-muted">
                <small>© <?= date('Y') ?> Eastern Visayas State University | All Rights Reserved.</small>
            </p>
        </div>
    </div>
</div>
</body>
</html>
