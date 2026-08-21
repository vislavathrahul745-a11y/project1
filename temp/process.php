<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB connection
$conn = mysqli_connect("localhost", "root", "", "jobdb");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

// Check if form submitted
if(isset($_POST['process'])){

    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $gender = isset($_POST['gender']) ? $_POST['gender'] : "";
    $position = $_POST['position'];
    $qualification = $_POST['qualification'];
    $dob = $_POST['dob'];

    // Insert query
    $sql = "INSERT INTO InternalLab 
    (fullname, email, gender, position, qualification, dob)
    VALUES 
    ('$name', '$email', '$gender', '$position', '$qualification', '$dob')";

    if(!mysqli_query($conn, $sql)){
        die("Insert Error: " . mysqli_error($conn));
    }

    // Fetch data
    $result = mysqli_query($conn, "SELECT * FROM InternalLab");

    echo "<h2>All Job Applications</h2>";
    echo "<table border='1'>
    <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Gender</th>
    <th>Position</th>
    <th>Qualification</th>
    <th>DOB</th>
    </tr>";

    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['fullname']."</td>";
        echo "<td>".$row['email']."</td>";
        echo "<td>".$row['gender']."</td>";
        echo "<td>".$row['position']."</td>";
        echo "<td>".$row['qualification']."</td>";
        echo "<td>".$row['dob']."</td>";
        echo "</tr>";
    }

    echo "</table>";
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Job Application Form</title>
</head>
<body>

<h2>Job Application Form</h2>

<form method="post" action="process.php">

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

    <input type="submit" value="Apply">

</form>

</body>
</html>
