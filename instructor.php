<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'instructor') {
    echo "<h2>Access denied. This page is for instructors only.</h2>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructor Dashboard</title>
    <link rel="stylesheet" href="instructorstyle.css">
</head>
<body>
    <header>
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
    </header>
    <main>
        <h2>Instructor Dashboard</h2>
        <ul>
            <li><a href="instructoruploadmaterial.php">Upload Material</a></li>
            <li><a href="instructorquiz.php">Create Quiz</a></li>
            <li><a href="instructorgrades.php">View/Change Students' Grades</a></li>
            <li><a href="instructorannouncement.php">Post Announcements</a></li>
        </ul>
    </main>
    <footer>
        <a href="logout.php">Logout</a>
    </footer>
</body>
</html>
