<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    echo "<h2>Access denied. Please log in to edit replies.</h2>";
    exit();
}


if (!isset($_GET['reply_id']) || !isset($_GET['forum_id'])) {
    echo "<h2>Invalid request. Please go back and try again.</h2>";
    echo '<a href="forumdetails.php?forum_id=' . $_GET['forum_id'] . '" class="back-button">Back</a>';
    exit();
}

$replyId = $_GET['reply_id'];
$forumId = $_GET['forum_id'];

try {

    $db = new PDO('sqlite:users.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    $stmt = $db->prepare('SELECT * FROM forum_replies WHERE id = :reply_id');
    $stmt->bindValue(':reply_id', $replyId, PDO::PARAM_INT);
    $stmt->execute();
    $reply = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$reply) {
        echo "<h2>Reply not found. Please go back and try again.</h2>";
        echo '<a href="forumdetails.php?forum_id=' . $forumId . '" class="back-button">Back</a>';
        exit();
    }


    if ($_SESSION['user_name'] !== $reply['replied_by'] && $_SESSION['user_role'] !== 'instructor') {
        echo "<h2>You are not authorized to edit this reply.</h2>";
        echo '<a href="forumdetails.php?forum_id=' . $forumId . '" class="back-button">Back</a>';
        exit();
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $updatedReplyText = $_POST['reply_text'];
        $stmt = $db->prepare('UPDATE forum_replies SET reply_text = :reply_text WHERE id = :reply_id');
        $stmt->bindValue(':reply_text', $updatedReplyText, PDO::PARAM_STR);
        $stmt->bindValue(':reply_id', $replyId, PDO::PARAM_INT);
        $stmt->execute();

        header('Location: forumdetails.php?forum_id=' . $forumId);
        exit();
    }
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
    <title>Edit Reply</title>
    <link rel="stylesheet" href="studentforumstyle.css">
</head>
<body>
    <main>
        <header>
            <h1>Edit Reply</h1>
        </header>
        <form action="edit_reply.php?reply_id=<?php echo $replyId; ?>&forum_id=<?php echo $forumId; ?>" method="POST">
            <textarea name="reply_text" rows="6" required><?php echo htmlspecialchars($reply['reply_text']); ?></textarea>
            <button type="submit">Update Reply</button>
        </form>
        <a href="forumdetails.php?forum_id=<?php echo $forumId; ?>" class="back-button">Back</a>
    </main>
</body>
</html>
