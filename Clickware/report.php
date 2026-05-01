<?php
session_start();
include 'db_connect.php';


if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "You must log in first before submitting a report.";
    header("Location: loginpage.php");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $category = $_POST['threat-type'];
    $description = $_POST['description'];

    
    $sql = "INSERT INTO reports (user_id, category, description)
            VALUES ('$user_id', '$category', '$description')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['success'] = "Your report has been submitted successfully!";
        header("Location: report.php");
        exit();
    } else {
        $_SESSION['error'] = "Something went wrong while submitting your report.";
        header("Location: report.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clickware-Reportpage</title>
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
        <li><a href="report.php" class="active">Reports</a></li>
        <li><a href="contact.php">Contacts</a></li>

        <?php if (!isset($_SESSION['user_id'])): ?>
            <li><a href="loginpage.php">Login</a></li>
        <?php else: ?>
            <li><a href="logout.php" class="logout-btn">Logout</a></li>
        <?php endif; ?>
    </ul>
</nav>

<main>
<section class="report-section">
    <h1>Report a Cyber Threat</h1>
    <p>If you've encountered any suspicious activity online, please report it here to help keep others safe.</p>

    
    <?php if (isset($_SESSION['error'])): ?>
        <p style="color:red;"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <p style="color:green;"><?= $_SESSION['success']; unset($_SESSION['success']); ?></p>
    <?php endif; ?>

    <form class="report-form" action="report.php" method="post">

      <label for="threat-type">Type of Threat:</label>
      <select id="threat-type" name="threat-type" required>
        <option value="">-- Select a threat --</option>
        <option value="phishing">Phishing</option>
        <option value="malware">Malware</option>
        <option value="ddos">DDoS Attack</option>
        <option value="mitm">Man-in-the-Middle</option>
        <option value="other">Other</option>
      </select>

      <label for="description">Description:</label>
      <textarea id="description" name="description" rows="5" required placeholder="Describe what happened..."></textarea>

      <button type="submit">Submit Report</button>
    </form>
</section>
</main>

<footer>
    <p>© 2025 Clickware - Stay Safe Online - Creator: John Joshua Montejo - Contact Us For More Information - Explore <a href="contact.php">Contact</a></p>
</footer>

</body>
</html>
