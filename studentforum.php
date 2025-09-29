<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<h2>Access denied. Please log in to access the forum.</h2>";
    exit();
}

try {
    
    $db = new PDO('sqlite:users.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_topic'])) {
        $title = $_POST['title'];
        $createdBy = $_SESSION['user_name'];
        $createdAt = date('Y-m-d H:i:s');

        $stmt = $db->prepare('INSERT INTO forums (title, created_by, created_at) VALUES (?, ?, ?)');
        $stmt->execute([$title, $createdBy, $createdAt]);
    }

    $topics = $db->query('SELECT * FROM forums ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Forum</title>
    <link rel="stylesheet" href="studentforumstyle.css">
</head>
<body>
    <main>
        <header>
            <h1>Student Forum</h1>
            <p>Discuss topics, ask questions, or share insights!</p>
        </header>

        <section class="new-topic">
            <h2>Create a New Topic</h2>
            <form action="studentforum.php" method="POST">
                <input type="text" name="title" placeholder="Enter topic title" required>
                <button type="submit" name="new_topic">Create Topic</button>
            </form>
        </section>

        <section class="forum-topics">
            <h2>Forum Topics</h2>
            <?php if (!empty($topics)): ?>
                <?php foreach ($topics as $topic): ?>
                    <div class="topic">
                        <h3><?php echo htmlspecialchars($topic['title']); ?></h3>
                        <p><strong>Created by:</strong> <?php echo htmlspecialchars($topic['created_by']); ?></p>
                        <p><strong>Created at:</strong> <?php echo date('F j, Y, g:i A', strtotime($topic['created_at'])); ?></p>
                        <a href="forumdetails.php?forum_id=<?php echo $topic['id']; ?>" class="view-button">View Topic</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No topics available. Be the first to create one!</p>
            <?php endif; ?>
        </section>

        <a href="student.php" class="back-button">Back</a>
    </main>
</body>
</html>
