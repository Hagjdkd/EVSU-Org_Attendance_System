<?php

include("../conn/conn.php"); 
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
            max-height: 90vh; /* Adjust as needed */
            border-radius: 20px;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.8);
            box-shadow: rgba(0, 0, 0, 0.2) 0px 4px 8px; /* Optional: Add a shadow for better visibility */
            position: relative; /* Ensure the container is positioned relative for inner elements */
            overflow: hidden; /* Prevent scrollbar on the container */
        }

        .student-list {
            max-height: 70vh; /* Set a fixed height for the scrollable area */
            overflow-y: auto; /* Enable vertical scrolling */
            padding-right: 15px; /* Space for scrollbar */
            box-sizing: content-box; /* Ensure padding is included in width */
        }

        .student-list::-webkit-scrollbar {
            width: 12px; /* Width of the scrollbar */
        }

        .student-list::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0.5); /* Color of the scrollbar thumb */
            border-radius: 10px; /* Rounded corners */
        }

        .student-list::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.1); /* Color of the scrollbar track */
            border-radius: 10px; /* Rounded corners */
        }

        .student-list {
            scrollbar-width: thin; /* Make scrollbar thin */
            scrollbar-color: rgba(0, 0, 0, 0.5) rgba(0, 0, 0, 0.1); /* Thumb and track color */
        }

        .title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #f8f9fa; /* Light background color for contrast */
            border: 1px solid #dee2e6; /* Light border to define the section */
            border-radius: 10px; /* Rounded corners for a modern look */
            padding: 15px 20px; /* Padding around the content */
            margin-bottom: 20px; /* Space below the title section */
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
        }

        .title h5 {
            margin: 0; /* Remove default margin from the heading */
            font-size: 18px; /* Increase font size for better visibility */
            font-weight: 600; /* Make the title bold */
        }

        .title .btn {
            margin-left: 10px; /* Space between buttons */
        }

        .title .btn-primary {
            background-color: #007bff; /* Bootstrap primary color */
            border: none; /* Remove default border */
        }

        .title .btn-dark {
            background-color: #343a40; /* Bootstrap dark color */
            border: none; /* Remove default border */
        }

    </style>
</head>
<body>
    <?php include("../plugin/header.php"); ?>

    <div class="main">
        <div class="student-container">
            <div class="title">
                <h5>System</h5>
                <?php include_once("../settings/modals.php"); ?>
                <button class="btn btn-dark" data-toggle="modal" data-target="#aboutVSU" aria-label="About VSU">About EVSU</button>
            </div>
            <div class="student-list">
                <div class="text-center">
                    <h5>Welcome to the Attendance QR Code System</h5>
                    <hr>
                    <p>This tutorial will guide you through how to use the system for recording attendance using QR codes.</p>
                    
                    <h6><strong>How to Use the System:</strong></h6>
                    
                    <strong>Step 1: Start the QR Code Scanner</strong>
                    <p>When you open the system, the QR code scanner will automatically start. Ensure that your device's camera is enabled and positioned to scan QR codes. If the scanner does not start, please check your camera settings or refresh the page.</p>
                        
                    <strong>Step 2: Scan the QR Code</strong>
                    <p>Students should present their QR codes to the camera. Once the QR code is detected, the system will automatically recognize it. The student's attendance will be recorded, and a confirmation message will appear.</p>
                        
                    <strong>Step 3: Confirm Attendance</strong>
                    <p>After a QR code is detected, a form will appear showing the detected QR code. Click on the 'Submit Attendance' button to record the student's presence. If the submission is successful, the page will refresh to show the updated attendance list.</p>
                        
                    <strong>Step 4: Review Attendance Records</strong>
                    <p>The list of students with their attendance records will be displayed on the right side of the screen. It includes details such as Student ID, Full Name, Year, Time In, and actions such as deleting a record if necessary.</p>
                        
                    <strong>Step 5: Handle Attendance Issues</strong>
                    <p>If there are any issues such as a QR code not being registered or a student already being marked present, appropriate error messages will be displayed. You can also delete attendance records by clicking the 'X' button next to each record if needed.</p>
                    <br>
                    <hr>
                    <p>Do you want to see the individuals behind this success?</p>
                    <button class="btn btn-dark" data-toggle="modal" data-target="#aboutUs" aria-label="About Us">About Us</button>
                    <br>
                    <hr>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
</body>
</html>
