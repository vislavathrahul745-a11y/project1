<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HTML + PHP Example</title>
</head>
<body>

<h2>Say Hello</h2>

<form method="post">
    <label>
        Your name:
        <input type="text" name="username" required>
    </label>
    <br><br>
    <button type="submit">Submit</button>
</form>

<?php
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars($_POST["username"]);
    echo "<h3>Hello, $name! </h3>";
}
?>

</body>
</html>

