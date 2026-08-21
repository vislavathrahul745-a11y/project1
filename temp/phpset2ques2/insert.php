<?php

include("db.php");

$username=$_POST['username'];
$email=$_POST['email'];
$ctype=$_POST['ctype'];
$description=$_POST['description'];

$sql="INSERT INTO complaint(username,email,ctype,description)
VALUES('$username','$email','$ctype','$description')";

if(mysqli_query($conn,$sql))
{
echo "Complaint Submitted Successfully";
echo "<br><br>";
echo "<a href='display.php'>View Complaints</a>";
}
else
{
echo "Insertion Failed";
}

?>
