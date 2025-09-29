<?php
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
    echo "<h2>Access denied. This page is for students only.</h2>";
    exit();
}

try {

    $db = new PDO('sqlite:users.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    $stmt = $db->prepare('SELECT subject, announcement, created_at FROM announcements ORDER BY created_at DESC');
    $stmt->execute();
    $announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Announcements</title>
    <link rel="stylesheet" href="studentannouncementsstyle.css">
</head>
<body>
    <main>
        <header>
            <h1>Announcements</h1>
            <p>Stay updated with the latest announcements from your instructors!</p>
        </header>
        <ul class="announcement-list">
            <?php if (count($announcements) > 0): ?>
                <?php foreach ($announcements as $announcement): ?>
                    <li class="announcement">
                        <h2><?php echo htmlspecialchars($announcement['subject']); ?></h2>
                        <p><?php echo nl2br(htmlspecialchars($announcement['announcement'])); ?></p>
                        <div class="timestamp">
                            Posted on: <?php echo date('F j, Y, g:i A', strtotime($announcement['created_at'])); ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No announcements to display.</p>
            <?php endif; ?>
        </ul>
        <a href="student.php" class="back-button">Back</a>
    </main>
</body>
</html>
