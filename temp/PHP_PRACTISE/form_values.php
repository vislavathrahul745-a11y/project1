<!DOCTYPE html>
<html>
<head>
    <title>Form Values</title>
</head>

<body>

<h2>Student Details</h2>

<?php

$name = $_POST["name"];
$email = $_POST["email"];
$age = $_POST["age"];
$course = $_POST["course"];
$gender = $_POST["gender"];

echo "Name : " . $name . "<br>";
echo "Email : " . $email . "<br>";
echo "Age : " . $age . "<br>";
echo "Course : " . $course . "<br>";
echo "Gender : " . $gender;

?>

</body>
</html>
