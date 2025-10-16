<?php
session_start();

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Adjust the path to conn.php as necessary
$path = __DIR__ . '/../conn/conn.php';
if (file_exists($path)) {
    include($path);
} else {
    die("Database connection file not found.");
}

// Fetch and sanitize input
$username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
$password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);

// Debugging output
error_log("Username: $username");
error_log("Password: $password");

try {
    // Check if $conn is defined
    if (!isset($conn)) {
        throw new Exception("Database connection not established.");
    }

    // Fetch user from the database
    $stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Debugging output
    error_log("User fetched: " . print_r($user, true));

    // Verify password
    if ($user && $password === $user['password']) {
        // Set session variables
        $_SESSION['user_id'] = $user['id']; // Assuming you have an 'id' field
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['type'];

        header("Location: ../admin/settings.php"); // Redirect to the main page
        exit;
    } else {
        // Redirect back to login with error message
        header("Location: ../admin/login.php?er=!");
        exit;
    }
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    header("Location: ../admin/login.php?er=?");
    exit;
} catch (Exception $e) {
    error_log("General error: " . $e->getMessage());
    header("Location: ../admin/login.php?er=?");
    exit;
}
?>
