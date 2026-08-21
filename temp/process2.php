<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "jobdb");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check form submission
if (isset($_POST['submit'])) {

    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $position = $_POST['position'];
    $qualification = $_POST['qualification'];
    $dob = $_POST['dob'];

    // Insert query
    $sql = "INSERT INTO internal_lab (fullname, email, gender, position, qualification, dob)
            VALUES ('$name', '$email', '$gender', '$position', '$qualification', '$dob')";

    if (mysqli_query($conn, $sql)) {
        echo "Application submitted successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Close connection
mysqli_close($conn);
?>
