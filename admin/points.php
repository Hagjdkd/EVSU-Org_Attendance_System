<?php
session_start(); // Start the session

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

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

        * {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
             background: linear-gradient(to bottom, #E85D04 0%, #F4BC06 100%);
            background-blend-mode: multiply,multiply;
            background-attachment: fixed;
            background-repeat: no-repeat;
            background-size: cover;
            font-size: 14px;
        }

        .main {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 91.5vh;
        }

        .attendance-container {
            height: 90%;
            width: 90%;
            border-radius: 20px;
            padding: 40px;
            background-color: rgba(255, 255, 255, 0.8);
            display: flex;
            flex-wrap: wrap;
        }

        .attendance-container > div {
            box-shadow: #D00000 0px 3px 8px;
            border-radius: 10px;
            padding: 30px;
        }

        .qr-container {
            flex: 2;
            display: flex;
            justify-content: center; /* Center horizontally */
            align-items: center; /* Center vertically */
            flex-direction: column;
            position: relative;
        }

        .scanner-con {
            width: 70%; /* Adjust width as needed */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .scanner-con h5 {
            margin-bottom: 10px; /* Add some space between the text and the video */
            background: rgba(255, 255, 255, 0.8);
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            width: 100%;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        #interactive {
            width: 100%; /* Make the video take up the full width of the container */
            max-width: 100%; /* Ensure the video does not exceed the container's width */
            height: auto; /* Maintain aspect ratio */
            max-height: 500px; /* Limit height to ensure it fits well */
            object-fit: contain; /* Fit the video within the container without cropping */
            border: 1px solid #ddd; /* Optional: adds a border around the video */
        }

        .list-container {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .table-container {
            max-height: 500px; /* Adjust height as needed */
            overflow-y: auto; /* Adds scrollbar if content exceeds max-height */
        }
    </style>
</head>
<body>
    <?php include("../plugin/header.php"); ?>

    <div class="main">
        <div class="attendance-container row">
            <div class="qr-container col-9">
                <div class="scanner-con">
                    <h5 class="text-center">Scan here!</h5>
                    <video id="interactive" class="viewport"></video>
                </div>

                <div class="qr-detected-container" style="display: none;">
                    <form action="../endpoint/retrieve_points.php" method="POST">
                        <h4 class="text-center">QR Code Detected!</h4>
                        <input type="hidden" id="detected-qr-code" name="qr_code">
                        <button type="submit" class="btn btn-dark form-control">View Points</button>
                    </form>
                </div>
            </div>
            <div class="list-container col-3">
                <div class="list">
                    <h4 class="text-center">Student ID:</h4>
                    <hr>
                    <div class="alert mt-3" style="background-color: #d4edda; color: #155724; border-color: #c3e6cb;">
                        <?php if(isset($_SESSION['stid'])){
                            echo htmlspecialchars($_SESSION['stid']);
                            //unset($_SESSION['stid']);
                            }
                        ?>
                    </div>
                    <br>
                    <h4 class="text-center">Points:</h4>
                    <hr>
                    <div class="alert mt-3" style="background-color: #d4edda; color: #155724; border-color: #c3e6cb;">
                        <?php if(isset($_SESSION['points'])){
                            echo htmlspecialchars($_SESSION['points']);
                            //unset($_SESSION['points']);
                            }
                        ?>
                    </div>
                    <br>
                    <hr>
                    <div class="list text-center">
                        <h5 class="text">Actions:</h5>
                        <br>
                        <?php 
                        $student_id = isset($_SESSION['stid']) ? $_SESSION['stid'] : null;
                        ?>
                        <button class="btn" style="background-color: #A90000;color:white; width: 80%"
                            onclick="saveAsPDF(<?php echo $student_id; ?>)"
                            <?php echo is_null($student_id) ? 'disabled' : ''; ?>>
                            <img src="../img/print1.png" alt="Save" width="24" height="24" style="margin-right: 10px;"> History
                        </button>
                        <hr>
                        <button class="btn " style="background-color: #A90000;color:white;width:80%" data-toggle="modal" data-target="#updatePointsOptionModal">
                            Edit Points
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

    <!-- Instascan JS -->
    <script src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script>

    <script>
        let scanner;

        function startScanner() {
            scanner = new Instascan.Scanner({ video: document.getElementById('interactive') });

            scanner.addListener('scan', function (content) {
                $("#detected-qr-code").val(content);
                scanner.stop();
                document.querySelector(".qr-detected-container").style.display = '';
                document.querySelector(".scanner-con").style.display = 'none';
            });

            Instascan.Camera.getCameras()
                .then(function (cameras) {
                    if (cameras.length > 0) {
                        scanner.start(cameras[0]);
                    } else {
                        console.error('No cameras found.');
                        alert('No cameras found.');
                    }
                })
                .catch(function (err) {
                    console.error('Camera access error:', err);
                    alert('Camera access error: ' + err);
                });
        }

        document.addEventListener('DOMContentLoaded', startScanner);

        function saveAsPDF(student_id) {
            if (student_id) {
                window.location.href = '../endpoint/generate-p_history-pdf.php';
            }
        }
    </script>
    <?php include("../plugin/footer.php"); ?>
</body>
</html>
