<?php

session_start();


if(!isset($_SESSION['email']))
{
header("Location:login.html");
}


?>


<h2>

Welcome Student

</h2>


<p>
Login Email:
<?php echo $_SESSION['email']; ?>
</p>


<a href="logout.php">
Logout
</a>
