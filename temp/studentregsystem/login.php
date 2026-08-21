<?php

session_start();

include("db.php");


$email=$_POST['email'];
$password=$_POST['password'];


$sql="SELECT * FROM student WHERE email='$email' AND password='$password'";


$result=mysqli_query($conn,$sql);


if(mysqli_num_rows($result)>0)
{

$_SESSION['email']=$email;

header("Location:home.php");

exit();

}

else
{

echo "Invalid Login";

echo "<br>";
echo "Email: ".$email;
echo "<br>";
echo "Password: ".$password;

}


?>
