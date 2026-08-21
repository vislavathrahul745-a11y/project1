<?php

include("db.php");

$result=mysqli_query($conn,"SELECT * FROM complaint");

echo "<h2>Complaint Details</h2>";

echo "<table border='1' cellpadding='10'>";

echo "<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Type</th>
<th>Description</th>
<th>Delete</th>
</tr>";

while($row=mysqli_fetch_assoc($result))
{

echo "<tr>";

echo "<td>".$row['id']."</td>";

echo "<td>".$row['username']."</td>";

echo "<td>".$row['email']."</td>";

echo "<td>".$row['ctype']."</td>";

echo "<td>".$row['description']."</td>";

echo "<td><a href='delete.php?id=".$row['id']."'>Delete</a></td>";

echo "</tr>";

}

echo "</table>";

?>
