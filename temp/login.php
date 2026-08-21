<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
<div class="login">
    <h1>Login</h1>
    <h4>Welcome back</h4>

    <form action="pass_verify.php" method="POST">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <input type="submit" value="Login">
    </form>

    <p>Don’t have an account? <a href="signup.php">Sign up</a></p>
</div>
</body>
</html>
