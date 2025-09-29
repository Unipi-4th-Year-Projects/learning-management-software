<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    echo "<h2>Access denied. Please log in to access the forum.</h2>";
    exit();
}


if (!isset($_GET['forum_id'])) {
    echo "<h2>No topic selected. Please go back and choose a topic.</h2>";
    echo '<a href="studentforum.php" class="back-button">Back</a>';
    exit();
}

$forumId = $_GET['forum_id'];

try {

    $db = new PDO('sqlite:users.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_text']) && empty($_POST['edit_reply_id'])) {
        $replyText = trim($_POST['reply_text']);
        $repliedBy = $_SESSION['user_name'];
        $repliedAt = date('Y-m-d H:i:s');

        try {
            $stmt = $db->prepare('INSERT INTO forum_replies (forum_id, reply_text, replied_by, replied_at) VALUES (:forum_id, :reply_text, :replied_by, :replied_at)');
            $stmt->bindValue(':forum_id', $forumId, PDO::PARAM_INT);
            $stmt->bindValue(':reply_text', $replyText, PDO::PARAM_STR);
            $stmt->bindValue(':replied_by', $repliedBy, PDO::PARAM_STR);
            $stmt->bindValue(':replied_at', $repliedAt, PDO::PARAM_STR);
            $stmt->execute();


            header("Location: forumdetails.php?forum_id=$forumId");
            exit();
        } catch (PDOException $e) {
            echo "Error inserting reply: " . $e->getMessage();
            exit();
        }
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_reply_id'])) {
        $editReplyId = $_POST['edit_reply_id'];
        $updatedReplyText = trim($_POST['updated_reply_text']);

        $stmt = $db->prepare(
            'UPDATE forum_replies 
             SET reply_text = :reply_text 
             WHERE id = :id AND (replied_by = :user_name OR :user_role = "instructor")'
        );
        $stmt->bindValue(':reply_text', $updatedReplyText, PDO::PARAM_STR);
        $stmt->bindValue(':id', $editReplyId, PDO::PARAM_INT);
        $stmt->bindValue(':user_name', $_SESSION['user_name'], PDO::PARAM_STR);
        $stmt->bindValue(':user_role', $_SESSION['user_role'], PDO::PARAM_STR);
        $stmt->execute();


        header("Location: forumdetails.php?forum_id=$forumId");
        exit();
    }

    // selides
    $repliesPerPage = 5;
    $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1; // Current page
    $offset = ($page - 1) * $repliesPerPage;


    $countStmt = $db->prepare('SELECT COUNT(*) FROM forum_replies WHERE forum_id = :forum_id');
    $countStmt->bindValue(':forum_id', $forumId, PDO::PARAM_INT);
    $countStmt->execute();
    $totalReplies = $countStmt->fetchColumn();


    $repliesStmt = $db->prepare(
        'SELECT * FROM forum_replies WHERE forum_id = :forum_id ORDER BY replied_at ASC LIMIT :limit OFFSET :offset'
    );
    $repliesStmt->bindValue(':forum_id', $forumId, PDO::PARAM_INT);
    $repliesStmt->bindValue(':limit', $repliesPerPage, PDO::PARAM_INT);
    $repliesStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $repliesStmt->execute();
    $replies = $repliesStmt->fetchAll(PDO::FETCH_ASSOC);


    $totalPages = ceil($totalReplies / $repliesPerPage);


    $forumStmt = $db->prepare('SELECT * FROM forums WHERE id = :forum_id');
    $forumStmt->bindValue(':forum_id', $forumId, PDO::PARAM_INT);
    $forumStmt->execute();
    $forum = $forumStmt->fetch(PDO::FETCH_ASSOC);

    if (!$forum) {
        echo "<h2>Topic not found. Please go back and choose a valid topic.</h2>";
        echo '<a href="studentforum.php" class="back-button">Back</a>';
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
    <title>Forum Topic</title>
    <link rel="stylesheet" href="studentforumstyle.css">
    <script>
        function enableEdit(replyId) {

            document.getElementById(`reply-text-${replyId}`).style.display = 'none';
            document.getElementById(`edit-form-${replyId}`).style.display = 'block';
        }

        function cancelEdit(replyId) {

            document.getElementById(`reply-text-${replyId}`).style.display = 'block';
            document.getElementById(`edit-form-${replyId}`).style.display = 'none';
        }
    </script>
</head>
<body>
    <main>
        <header>
            <h1><?php echo htmlspecialchars($forum['title']); ?></h1>
            <p><strong>Created by:</strong> <?php echo htmlspecialchars($forum['created_by']); ?></p>
            <p><strong>Created at:</strong> <?php echo date('F j, Y, g:i A', strtotime($forum['created_at'])); ?></p>
        </header>


        <section class="replies">
            <h2>Replies</h2>
            <?php if (!empty($replies)): ?>
                <?php foreach ($replies as $reply): ?>
                    <div class="reply">
                        <p class="reply-text" id="reply-text-<?php echo $reply['id']; ?>">
                            <?php echo nl2br(htmlspecialchars($reply['reply_text'])); ?>
                        </p>

                        <form action="forumdetails.php?forum_id=<?php echo $forumId; ?>" method="POST" class="edit-form" id="edit-form-<?php echo $reply['id']; ?>" style="display: none;">
                            <textarea name="updated_reply_text" rows="4" required><?php echo htmlspecialchars($reply['reply_text']); ?></textarea>
                            <input type="hidden" name="edit_reply_id" value="<?php echo $reply['id']; ?>">
                            <button type="submit">Save</button>
                            <button type="button" onclick="cancelEdit(<?php echo $reply['id']; ?>)">Cancel</button>
                        </form>

                        <p class="reply-meta">
                            <strong>Replied by:</strong> <?php echo htmlspecialchars($reply['replied_by']); ?>
                            <span><strong>At:</strong> <?php echo date('F j, Y, g:i A', strtotime($reply['replied_at'])); ?></span>
                        </p>

                        <!-- Edit kai Delete -->
<div class="reply-actions">
    <?php if ($_SESSION['user_role'] === 'instructor' || $_SESSION['user_name'] === $reply['replied_by']): ?>
        <button type="button" class="edit-button" onclick="enableEdit(<?php echo $reply['id']; ?>)">Edit</button>
        <form action="delete_reply.php" method="POST" class="delete-form" onsubmit="return confirm('Are you sure you want to delete this reply?');">
            <input type="hidden" name="reply_id" value="<?php echo $reply['id']; ?>">
            <input type="hidden" name="forum_id" value="<?php echo $forumId; ?>">
            <button type="submit" class="delete-button">Delete</button>
        </form>
    <?php endif; ?>
</div>

                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No replies yet. Be the first to reply!</p>
            <?php endif; ?>
        </section>

        <nav class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?forum_id=<?php echo $forumId; ?>&page=<?php echo $i; ?>" class="pagination-link <?php echo $i === $page ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </nav>

        <section class="reply-form">
            <h2>Add a Reply</h2>
            <form action="forumdetails.php?forum_id=<?php echo $forumId; ?>" method="POST">
                <textarea name="reply_text" rows="4" placeholder="Write your reply here..." required></textarea>
                <button type="submit">Post Reply</button>
            </form>
        </section>

        <a href="studentforum.php" class="back-button">Back</a>
    </main>
</body>
</html>
