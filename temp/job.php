<!DOCTYPE html>
<html>
<head>
    <title>Job Application</title>
</head>
<body>

<h2>Job Application Form</h2>

<form method="post">

    Full Name:<br>
    <input type="text" name="fullname" required><br><br>

    Email:<br>
    <input type="email" name="email" required><br><br>

    Gender:<br>
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female
    <input type="radio" name="gender" value="Other"> Other
    <br><br>

    Position Applied For:<br>
    <select name="position">
        <option>Software Engineer</option>
        <option>Data Analyst</option>
        <option>Designer</option>
        <option>Manager</option>
    </select>
    <br><br>

    Highest Qualification:<br>
    <input type="text" name="qualification"><br><br>

    Date of Birth:<br>
    <input type="date" name="dob"><br><br>

    <input type="submit" name="submit" value="Apply">

</form>

</body>
</html>

<?php
if(isset($_POST['submit']))
{
    // Database connection
    $conn = mysqli_connect("localhost", "root", "", "jobdb");

    if(!$conn){
        die("Connection Failed: " . mysqli_connect_error());
    }

    // Get form data
    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $position = $_POST['position'];
    $qualification = $_POST['qualification'];
    $dob = $_POST['dob'];

    // Insert query
    $sql = "INSERT INTO InternalLab 
            (fullname, email, gender, position, qualification, dob)
            VALUES 
            ('$name', '$email', '$gender', '$position', '$qualification', '$dob')";

    if(mysqli_query($conn, $sql)){
        echo "<h3>Application Submitted Successfully!</h3>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
