<?php


$name = $_POST['name'];

$email = $_POST['email'];

$password = $_POST['password'];

$state = $_POST['state'];

$address = $_POST['address'];



// Languages

if(isset($_POST['languages']))
{
    $languages = $_POST['languages'];
}
else
{
    $languages = [];
}



// File Upload

$fileName = $_FILES['file']['name'];

$tempName = $_FILES['file']['tmp_name'];


$uploadDir = "uploads/" . basename($fileName);


// Move file

move_uploaded_file($tempName,$uploadDir);



// Display Details


echo "<h2>Form Details</h2>";


echo "Name: ".$name."<br>";

echo "Email: ".$email."<br>";

echo "Password: ".$password."<br>";



echo "Languages: ";

if(count($languages)>0)
{

    for($i=0;$i<count($languages);$i++)
    {
        echo $languages[$i]." ";
    }

}
else
{
    echo "No languages selected";
}


echo "<br>";


echo "State: ".$state."<br>";

echo "Address: ".$address."<br>";

echo "Uploaded File: ".$fileName."<br>";



// PDF Preview


if(pathinfo($uploadDir,PATHINFO_EXTENSION)=="pdf")
{

    echo "<h3>PDF Preview</h3>";

    echo "<iframe src='$uploadDir' width='600' height='500'></iframe>";

}

else
{

    echo "Uploaded file is not a PDF";

}


?>
