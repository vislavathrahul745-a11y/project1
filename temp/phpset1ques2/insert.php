<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

include("db.php");

$username=$_POST['username'];
$email=$_POST['email'];
$comments=$_POST['comments'];

$sql="INSERT INTO feedback(username,email,comments)
VALUES('$username','$email','$comments')";


if(mysqli_query($conn,$sql))
{
echo "Feedback Submitted Successfully";
}
else
{
echo "Error: ".mysqli_error($conn);
}

?>
