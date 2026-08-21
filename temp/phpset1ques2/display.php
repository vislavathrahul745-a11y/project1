<?php

include("db.php");

$result=mysqli_query($conn,"SELECT * FROM feedback");


echo "<h2>Feedback Details</h2>";


echo "<table border='1' cellpadding='10'>";


echo "
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Comments</th>
</tr>
";


while($row=mysqli_fetch_assoc($result))
{

echo "<tr>";

echo "<td>".$row['id']."</td>";

echo "<td>".$row['username']."</td>";

echo "<td>".$row['email']."</td>";

echo "<td>".$row['comments']."</td>";

echo "</tr>";

}


echo "</table>";

?>
