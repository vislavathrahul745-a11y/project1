<?php

session_start();

include "db.php";

$username = $_POST["username"];
$passwd = $_POST["passwd"];


$sql = "SELECT * FROM users WHERE username='$username' AND pass='$passwd'";


$result = mysqli_query($conn,$sql);


if(mysqli_num_rows($result)>0)
{
    $_SESSION["username"] = $username;

    header("location:home.php");
    exit();
}
else
{
    echo "Invalid Login";
}

?>
