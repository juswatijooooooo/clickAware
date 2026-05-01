<?php
session_start();
include 'db_connect.php';


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    
    echo '<script>alert("Access denied! Admins only."); window.location.href = "home.php";</script>';
    exit();
}


$sql = "SELECT reports.report_id, users.username, reports.category, reports.description, reports.date_submitted
        FROM reports
        JOIN users ON reports.user_id = users.id
        ORDER BY reports.date_submitted DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Database query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Dashboard - Clickware</title>
    <link rel="stylesheet" href="webpage.css" />
</head>
<body>
    <nav>
        <p>Clickware Admin</p>
        <ul>
            <li><a href="admin.php" class="active">Dashboard</a></li>
        </ul>
    </nav>

    <div class="admin_container">
        <h1>Welcome, Admin</h1>
        <p>Reports from users</p>

        <section class="admin_section">
            <h2>Recent Reports</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Date Submitted</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['report_id']) ?></td>
                                <td><?= htmlspecialchars($row['username']) ?></td>
                                <td><?= htmlspecialchars($row['category']) ?></td>
                                <td><?= htmlspecialchars($row['description']) ?></td>
                                <td><?= htmlspecialchars($row['date_submitted']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">No reports found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

    </div>

    <footer>
        <p>© 2025 Clickware - Admin Panel</p>
    </footer>
</body>
</html>
