<?php
session_start();
if (isset($_SESSION['student_id'])) {
    header("Location: home.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVSU || SSG-ORG</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://unpkg.com/@zxing/library@latest"></script>
    <style>
        body {
            background: linear-gradient(to bottom, #E85D04 0%, #F4BC06 100%);
            background-blend-mode: multiply;
            background-attachment: fixed;
            background-repeat: no-repeat;
            background-size: cover;
            font-size: 14px;
        }
        .scanner-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 60vh;
            margin-top: 20px;
        }
        .scanner-card {
            width: 100%;
            max-width: 400px;
            padding: 20px;
            border-radius: 20px;
            background-color: rgba(255, 255, 255, 0.9);
            box-shadow: rgba(0, 0, 255) 0px 0px 10px;
            text-align: center;
        }
        video {
            width: 100%;
            border-radius: 10px;
            border: 2px solid #D00000;
            transform: scaleX(-1);
        }
        .alert {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <br><br>
    <div class="text-center">
        <img src="../img/org_logo.png" alt="CTEAS-SSC Logo" class="rounded-circle" width="200" height="180" style="box-shadow: 0 0 10px #D00000;">
    </div>
    <br>
    <h2 class="text-center text-white" style="text-shadow: 0 0 40px blue;">EVSU SSG-ORG ATTENDANCE SYSTEM</h2>

    <div class="scanner-container">
        <div class="scanner-card">
            <h3 class="mb-3">Student QR Login</h3>
            <video id="video"></video>

            <form id="qrForm" action="endpoint/student_login.php" method="POST">
                <input type="hidden" name="qr_code" id="qr_code">
            </form>

            <div id="message" class="mt-3 text-center"></div>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger mt-3">Invalid QR Code. Please try again.</div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        const codeReader = new ZXing.BrowserQRCodeReader();
        const videoElement = document.getElementById('video');
        const messageBox = document.getElementById('message');

        codeReader.decodeFromVideoDevice(null, videoElement, (result, err) => {
            if (result) {
                document.getElementById('qr_code').value = result.text;
                messageBox.innerHTML = '<span class="text-success">QR detected! Logging in...</span>';
                codeReader.reset();
                document.getElementById('qrForm').submit();
            }
        }).catch(err => {
            console.error(err);
            messageBox.innerHTML = '<span class="text-danger">Camera error. Please refresh.</span>';
        });
    </script>
</body>
</html>
