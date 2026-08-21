<?php
if(isset($_POST['submit'])){
echo "<h2>Hall Ticket</h2>";
echo "Name: ".$_POST['name']."<br>";
echo "Roll No: ".$_POST['roll']."<br>";
echo "Exam: ".$_POST['exam']."<br>";
echo "Date: ".$_POST['date']."<br>";
echo "Center: ".$_POST['center']."<br>";
}
?>
