<?php
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
    echo "<h2>Access denied. This page is for students only.</h2>";
    exit();
}

try {

    $db = new PDO('sqlite:users.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $quizzesStmt = $db->query('SELECT * FROM quizzes ORDER BY created_at DESC');
    $quizzes = $quizzesStmt->fetchAll(PDO::FETCH_ASSOC);

    $studentId = $_SESSION['user_id'];
    $takenQuizzesStmt = $db->prepare('SELECT quiz_id FROM student_scores WHERE student_id = :student_id');
    $takenQuizzesStmt->bindValue(':student_id', $studentId, PDO::PARAM_INT);
    $takenQuizzesStmt->execute();
    $takenQuizzes = $takenQuizzesStmt->fetchAll(PDO::FETCH_COLUMN);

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
    <title>Available Quizzes</title>
    <link rel="stylesheet" href="studentquizstyle.css">
</head>
<body>
    <main>
        <header>
            <h1>Available Quizzes</h1>
            <p>Choose a quiz to start answering! Quizzes already taken are disabled.</p>
        </header>
        <section class="quiz-list">
            <?php if (!empty($quizzes)): ?>
                <?php foreach ($quizzes as $quiz): ?>
                    <div class="quiz-card">
                        <h2><?php echo htmlspecialchars($quiz['quiz_title']); ?></h2>
                        <p><strong>Subject:</strong> <?php echo htmlspecialchars($quiz['subject']); ?></p>
                        <p><strong>Created At:</strong> <?php echo date('F j, Y, g:i A', strtotime($quiz['created_at'])); ?></p>
                        <?php if (in_array($quiz['id'], $takenQuizzes)): ?>
                            <button class="start-button disabled" disabled>Quiz Taken</button>
                            <span class="taken-message">You have already taken this quiz.</span>
                        <?php else: ?>
                            <a href="studentanswerquiz.php?quiz_id=<?php echo $quiz['id']; ?>" class="start-button">Start Quiz</a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No quizzes are available at the moment.</p>
            <?php endif; ?>
        </section>
        <a href="student.php" class="back-button">Back</a>
    </main>
</body>
</html>
