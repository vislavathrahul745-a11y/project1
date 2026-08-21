<?php

include "db.php";


$name = $_POST['name'];
$email = $_POST['email'];
$age = $_POST['age'];


$sql = "INSERT INTO students(name,email,age)
VALUES('$name','$email','$age')";


$result = mysqli_query($conn,$sql);


if($result)
{
    echo "Data Inserted Successfully";
}
else
{
    echo "Error";
}


mysqli_close($conn);

?>
