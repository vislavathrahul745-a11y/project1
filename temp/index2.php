<!DOCTYPE html>
<html>
<head>
    <title>Job Application Form</title>
</head>
<body>

<h2>Job Application Form</h2>

<form action="process.php" method="POST">

    Full Name: <br>
    <input type="text" name="fullname" required><br><br>

    Email Address: <br>
    <input type="email" name="email" required><br><br>

    Gender: <br>
    <input type="radio" name="gender" value="Male" required> Male
    <input type="radio" name="gender" value="Female"> Female
    <input type="radio" name="gender" value="Other"> Other
    <br><br>

    Position Applied For: <br>
    <select name="position" required>
        <option value="Software Engineer">Software Engineer</option>
        <option value="Data Analyst">Data Analyst</option>
        <option value="Designer">Designer</option>
        <option value="Manager">Manager</option>
    </select><br><br>

    Highest Qualification: <br>
    <input type="text" name="qualification" required><br><br>

    Date of Birth: <br>
    <input type="date" name="dob" required><br><br>

    <input type="submit" name="submit" value="Apply">

</form>

</body>
</html>
