<?php
$conn=mysqli_connect("localhost","root","","study");
if(!$conn){
die("database connection failed".mysqli_connect_error());
}
echo "database connected";
?>
