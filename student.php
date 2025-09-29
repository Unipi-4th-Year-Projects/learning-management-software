<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
    echo "<h2>Access denied. This page is for students only.</h2>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="studentstyle.css">
</head>
<body>
    <header>
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
    </header>
    <main>
        <h2>Student Dashboard</h2>
        <ul>
            <li><a href="studentseematerial.php">View Study Materials</a></li>
            <li><a href="studentquiz.php">Take a Quiz</a></li>
            <li><a href="studentforum.php">View Forums</a></li>
            <li><a href="studentview_grades.php">View Grades</a></li>
            <li><a href="studentannouncements.php">View Subject Announcements</a></li>
        </ul>
    </main>
    <footer>
        <a href="logout.php">Logout</a>
    </footer>
</body>
</html>
