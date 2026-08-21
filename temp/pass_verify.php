<?php
session_start();
include("db_conn.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare statement to fetch user
    $stmt = $con->prepare("SELECT id, fname, lname, pass FROM first WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Verify password hash
        if (password_verify($password, $row['pass'])) {
            // Password correct: Set session variables
            session_regenerate_id(true);
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['fname'] = $row['fname'];
            $_SESSION['lname'] = $row['lname'];

            echo "<h2>Login Successful</h2>";
            echo "<p>Welcome " . htmlspecialchars($row['fname']) . " " . htmlspecialchars($row['lname']) . "</p>";
            // You can redirect to dashboard here instead:
            // header("Location: dashboard.php"); exit();
        } else {
            echo "<p>Invalid Email or Password</p>";
        }
    } else {
        echo "<p>Invalid Email or Password</p>";
    }
}
?>
