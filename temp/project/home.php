<?php

session_start();

if(!isset($_SESSION["username"]))
{
    header("location:login.html");
    exit();
}

?>

<html>
<body>

<h2>
Welcome <?php echo $_SESSION["username"]; ?>
</h2>

<a href="logout.php">Logout</a>

</body>
</html>
