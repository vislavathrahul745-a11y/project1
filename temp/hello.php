<!DOCTYPEtml>
<html>
<body>

<form method="post">
Name: <input type="text" name="name"><br>
Roll No: <input type="text" name="roll"><br>
Exam: <input type="text" name="exam"><br>
Date: <input type="date" name="date"><br>
Center: <input type="text" name="center"><br>
<input type="submit" name="submit">
</form>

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

</body>
</html> h
