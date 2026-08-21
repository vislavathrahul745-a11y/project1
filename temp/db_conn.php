<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "anilkumar";

$con = mysqli_connect($servername, $username, $password, $dbname);

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
