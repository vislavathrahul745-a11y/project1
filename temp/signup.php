<?php
// Enable errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include("db_conn.php"); // Make sure this file exists and DB connection works

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect POST data safely
    $fname   = trim($_POST['fname']);
    $lname   = trim($_POST['lname']);
    $gender  = trim($_POST['gender']);
    $number  = trim($_POST['number']);
    $address = trim($_POST['address']);
    $email   = trim($_POST['email']);
    $pass    = $_POST['password'];

    // Hash the password for security
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    // Use prepared statement to prevent SQL injection
    $stmt = $con->prepare("INSERT INTO first (fname, lname, gender, cnum, address, email, pass) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $fname, $lname, $gender, $number, $address, $email, $hashed_pass);

    if ($stmt->execute()) {
        // Redirect to login page on success
        header("Location: login.php");
        exit();
    } else {
        echo "<h2>Error during signup:</h2>";
        echo "<p>" . htmlspecialchars($stmt->error) . "</p>";
    }

    $stmt->close();
    $con->close();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Signup</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="signup">
    <h1>Sign Up</h1>
    <h4>It's free and only takes a minute</h4>

    <form action="signup.php" method="POST">
        <label>First Name</label>
        <input type="text" name="fname" required>

        <label>Last Name</label>
        <input type="text" name="lname" required>

        <label>Gender</label>
        <input type="text" name="gender" required>

        <label>Contact Number</label>
        <input type="text" name="number" required>

        <label>Address</label>
        <input type="text" name="address" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <input type="submit" value="Register">
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</div>
</body>
</html>
