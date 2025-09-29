<?php
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'instructor') {
    echo "<h2>Access denied. This page is for instructors only.</h2>";
    exit();
}


$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = $_POST['subject'];
    $announcement = $_POST['announcement'];

    try {
        $db = new PDO('sqlite:users.db');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $db->prepare('INSERT INTO announcements (subject, announcement, created_at) VALUES (:subject, :announcement, :created_at)');
        $stmt->bindValue(':subject', $subject, PDO::PARAM_STR);
        $stmt->bindValue(':announcement', $announcement, PDO::PARAM_STR);
        $stmt->bindValue(':created_at', date('Y-m-d H:i:s'), PDO::PARAM_STR);
        $stmt->execute();

        $successMessage = 'Announcement successfully uploaded!';
    } catch (PDOException $e) {
        $errorMessage = 'Error: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Announcement</title>
    <link rel="stylesheet" href="instructorannouncementstyle.css">
</head>
<body>
    <main>
        <header>
            <h1>Upload Announcement</h1>
        </header>
        <form method="POST" action="instructorannouncement.php">
            <label for="subject">Select Subject:</label>
            <select id="subject" name="subject" required>
                <option value="">--Choose a Subject--</option>
                <option value="Python">Python</option>
                <option value="C">C</option>
                <option value="Web Development">Web Development</option>
                <option value="Java">Java</option>
                <option value="Prolog">Prolog</option>
                <option value="Logic Design">Logic Design</option>
            </select>

            <label for="announcement">Announcement:</label>
            <textarea id="announcement" name="announcement" rows="5" required></textarea>

            <div class="button-container">
                <a href="instructor.php" class="button back-button">Back</a>
                <button type="submit" class="button upload-button">Upload</button>
            </div>
        </form>
        <?php if (!empty($successMessage)): ?>
            <div class="success-message"><?php echo $successMessage; ?></div>
        <?php elseif (!empty($errorMessage)): ?>
            <div class="error-message"><?php echo $errorMessage; ?></div>
        <?php endif; ?>
    </main>
</body>
</html>
