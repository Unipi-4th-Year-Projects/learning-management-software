<?php
session_start();

// elegxei an o xrhsths exei syndethei
if (!isset($_SESSION['user_id'])) {
    echo "<h2>Access denied. Please log in to delete replies.</h2>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_id'], $_POST['forum_id'])) {
    $replyId = $_POST['reply_id'];
    $forumId = $_POST['forum_id'];

    try {

        $db = new PDO('sqlite:users.db');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $db->prepare('SELECT replied_by FROM forum_replies WHERE id = :id');
        $stmt->bindValue(':id', $replyId, PDO::PARAM_INT);
        $stmt->execute();
        $reply = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$reply || ($_SESSION['user_name'] !== $reply['replied_by'] && $_SESSION['user_role'] !== 'instructor')) {
            echo "<h2>Unauthorized action.</h2>";
            exit();
        }

        // Delete reply
        $stmt = $db->prepare('DELETE FROM forum_replies WHERE id = :id');
        $stmt->bindValue(':id', $replyId, PDO::PARAM_INT);
        $stmt->execute();

        header("Location: forumdetails.php?forum_id=$forumId");
        exit();
    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
        exit();
    }
} else {
    echo "<h2>Invalid request.</h2>";
    exit();
}
?>
