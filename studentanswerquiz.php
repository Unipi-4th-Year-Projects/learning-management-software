<?php
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
    echo "<h2>Access denied. This page is for students only.</h2>";
    exit();
}


if (!isset($_GET['quiz_id'])) {
    echo "<h2>No quiz selected. Please go back and choose a quiz.</h2>";
    echo '<a href="studentquiz.php" class="back-button">Back</a>';
    exit();
}

$quizId = $_GET['quiz_id'];
$studentId = $_SESSION['user_id'];

try {

    $db = new PDO('sqlite:users.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $db->prepare('SELECT * FROM student_scores WHERE quiz_id = :quiz_id AND student_id = :student_id');
    $stmt->bindValue(':quiz_id', $quizId, PDO::PARAM_INT);
    $stmt->bindValue(':student_id', $studentId, PDO::PARAM_INT);
    $stmt->execute();
    $score = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($score) {

        echo "<h2>You have already taken this quiz!</h2>";
        echo "<p>Your Score: " . htmlspecialchars($score['score']) . "%</p>";
        echo '<a href="studentquiz.php" class="back-button">Back to Quizzes</a>';
        exit();
    }

    $quizStmt = $db->prepare('SELECT * FROM quizzes WHERE id = :quiz_id');
    $quizStmt->bindValue(':quiz_id', $quizId, PDO::PARAM_INT);
    $quizStmt->execute();
    $quiz = $quizStmt->fetch(PDO::FETCH_ASSOC);

    if (!$quiz) {
        echo "<h2>Quiz not found. Please go back and choose a valid quiz.</h2>";
        echo '<a href="studentquiz.php" class="back-button">Back</a>';
        exit();
    }

    $questionsStmt = $db->prepare('SELECT * FROM quiz_questions WHERE quiz_id = :quiz_id');
    $questionsStmt->bindValue(':quiz_id', $quizId, PDO::PARAM_INT);
    $questionsStmt->execute();
    $questions = $questionsStmt->fetchAll(PDO::FETCH_ASSOC);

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
    <title>Take Quiz</title>
    <link rel="stylesheet" href="studentquizstyle.css">
</head>
<body>
    <main>
        <header>
            <h1><?php echo htmlspecialchars($quiz['quiz_title']); ?></h1>
            <p>Subject: <?php echo htmlspecialchars($quiz['subject']); ?></p>
        </header>
        <form action="submit_quiz.php" method="POST" class="quiz-form">
            <input type="hidden" name="quiz_id" value="<?php echo htmlspecialchars($quizId); ?>">
            <?php foreach ($questions as $index => $question): ?>
                <div class="question-block">
                    <h2>Question <?php echo $index + 1; ?></h2>
                    <p><?php echo htmlspecialchars($question['question']); ?></p>
                    <div class="options">
                        <label>
                            <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="A" required>
                            A. <?php echo htmlspecialchars($question['option_a']); ?>
                        </label>
                        <label>
                            <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="B">
                            B. <?php echo htmlspecialchars($question['option_b']); ?>
                        </label>
                        <label>
                            <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="C">
                            C. <?php echo htmlspecialchars($question['option_c']); ?>
                        </label>
                        <label>
                            <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="D">
                            D. <?php echo htmlspecialchars($question['option_d']); ?>
                        </label>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="button-container">
                <button type="submit" class="submit-button">Submit Quiz</button>
                <a href="studentquiz.php" class="back-button">Back</a>
            </div>
        </form>
    </main>
</body>
</html>
