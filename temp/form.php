<!DOCTYPE html>
<html>
<head>
    <title>Job Application Form</title>
</head>
<body>

<h2>Job Application Form</h2>

<form method="post" action="process.php">

    Full Name:<br>
    <input type="text" name="fullname" required><br><br>

    Email:<br>
    <input type="email" name="email" required><br><br>

    Gender:<br>
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female
    <input type="radio" name="gender" value="Other"> Other
    <br><br>

    Position Applied For:<br>
    <select name="position">
        <option>Software Engineer</option>
        <option>Data Analyst</option>
        <option>Designer</option>
        <option>Manager</option>
    </select>
    <br><br>

    Highest Qualification:<br>
    <input type="text" name="qualification"><br><br>

    Date of Birth:<br>
    <input type="date" name="dob"><br><br>

    <input type="submit" value="Apply">

</form>

</body>
</html>
