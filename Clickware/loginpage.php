
<?php
session_start();
include 'db_connect.php';

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    
    $stmt = $conn->prepare("SELECT id, username, email, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

   
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

       
        if (password_verify($password, $user['password'])) {

            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            
            if ($user['role'] === "admin") {
                header("Location: admin.php");
                exit();
            }

            
            header("Location: home.php");
            exit();
        } 
        else {
            $_SESSION['error'] = "Incorrect password!";
            header("Location: loginpage.php");
            exit();
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clickware - Login</title>
    <link rel="stylesheet" href="webpage.css"> 
</head>
<body>
    <nav>
        <p>Clickware</p>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="threats.php">Threats</a></li>
            <li><a href="tips.php">Tips</a></li>
            <li><a href="quiz.php">Quiz</a></li>
            <li><a href="report.php">Reports</a></li>
            <li><a href="contact.php">Contacts</a></li>
            <li><a href="loginpage.php" class="active">Login</a></li>
            <li><a href="logout.php" class="logout-btn">Logout</a></li>
        </ul>
    </nav>

    <div class="input_container">
        <p class="click">Clickware</p>

        
        <?php if (isset($_SESSION['error'])): ?>
            <p style="color: red;"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></p>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <p style="color: green;"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></p>
        <?php endif; ?>

        <form action="loginpage.php" method="POST">
            <div class="gmail_con">
                <input type="email" name="email" class="username" required placeholder="Username (Email)">
                <label>Username (Email)</label>
            </div>

            <div class="password_con">
                <input type="password" name="password" class="username" required placeholder="Password">
                <label>Password</label>
            </div>

            <button type="submit" name="login">Login</button>

            <div>
                <a href="register.php">Create new account</a>
            </div>
        </form>
    </div>

    <footer>
        <p> © 2025 Clickware - Stay Safe Online - Creator: John Joshua S. Montejo 
            - Learn more about the page click <a href="about.php">About</a>
        </p>
    </footer>
</body>
</html>
