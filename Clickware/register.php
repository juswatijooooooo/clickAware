<?php

session_start();
include 'db_connect.php';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match!";
        header("Location: register.php");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password, role)
            VALUES ('$username', '$email', '$hashed_password', 'user')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['success'] = "Registration successful!";
        header("Location: loginpage.php");
        exit();
    } else {
        $_SESSION['error'] = "Email already exists!";
        header("Location: register.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clickware</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>
    <div class="container">

        <?php if (isset($_SESSION['error'])): ?>
            <div class="error-message">
                <?= $_SESSION['error']; ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="success-message">
                <?= $_SESSION['success']; ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div>
            <form action="register.php" method="POST">
                <label>Username:</label>
                <input type="text" name="username" required>

                <label>Email:</label>
                <input type="email" name="email" required>

                <label>Password:</label>
                <input type="password" name="password" required>

                <label>Confirm Password:</label>
                <input type="password" name="confirm_password" required>

                <button type="submit" name="register">Register</button>
        </div>

        <div>
            <p>Have an account? Click <a href="loginpage.php">Login</a></p>
        </div>
        </form>

    </div>
</body>
</html>
