<?php

include("db.php");

$id=$_GET['id'];

$sql="DELETE FROM complaint WHERE id=$id";

if(mysqli_query($conn,$sql))
{
header("Location: display.php");
}
else
{
echo "Delete Failed";
}

?>
