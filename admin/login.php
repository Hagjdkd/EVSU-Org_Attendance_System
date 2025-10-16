<!-- login.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVSU || SSG-ORG</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to bottom, #E85D04 0%, #F4BC06 100%);
            background-blend-mode: multiply;
            background-attachment: fixed;
            background-repeat: no-repeat;
            background-size: cover;
            font-size: 14px;
        }
        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 50vh;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 20px;
            border-radius: 20px;
            background-color: rgba(255, 255, 255, 0.9);
        }

        .login-container > div {
            box-shadow: rgba(0, 0, 255) 0px 0px 10px;
            border-radius: 20px;
            padding: 15px;
        }

        .login-card h3 {
            margin-bottom: 20px;
        }
        .alert {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <br> <br>
    <div class=text-center>
     <img src="../img/org_logo.png" alt="CTEAS-SSC Logo" class="rounded-circle" width="200" height="180" style="box-shadow: 0 0 10px #D00000;">
    </div>
    <br>
    <h2 class="text-center text-white" style="text-shadow: 0 0 40px blue;">EVSU SSG-ORG ATTENDANCE SYSTEM</h2>
    <div class="login-container">
        <div class="card login-card">
            <div class="card-body">
                <h3 class="text-center">Log In</h3>
                <?php if (isset($_GET['er'])): ?>
                    <div class="alert alert-danger mt-3">
                        <?php if($_GET['er']=="!"){
                            echo("Invalid Username or Password.");
                        } else {
                            echo("Error logging in.");
                        }; ?>
                    </div>
                <?php endif; ?>
                <form action="../endpoint/login_process.php" method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-dark btn-block">Login</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>  