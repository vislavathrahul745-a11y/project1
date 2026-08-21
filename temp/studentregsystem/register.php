<?php

include("db.php");


$name=$_POST['name'];

$email=$_POST['email'];

$password=$_POST['password'];



$sql="INSERT INTO student(name,email,password)
VALUES('$name','$email','$password')";


if(mysqli_query($conn,$sql))
{

echo "Registration Successful";

echo "<br><br>";

echo "<a href='login.html'>Login Here</a>";

}

else
{

echo "Registration Failed";

}


?>
