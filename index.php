<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Login</h2>

    <form action="login.php" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <button class="login-btn" type="submit">Login</button>
        <button class="clear-btn" type="reset">Clear</button>
    </form>

    <p><a href="register.php">Create Account</a></p>
</div>

</body>
</html>