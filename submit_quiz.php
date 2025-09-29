<?php
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
    echo "<h2>Access denied. This page is for students only.</h2>";
    exit();
}

if (!isset($_POST['quiz_id']) || !isset($_POST['answers'])) {
    echo "<h2>Invalid submission. Please go back and try again.</h2>";
    echo '<a href="studentquiz.php" class="back-button">Back</a>';
    exit();
}

$quizId = $_POST['quiz_id'];
$answers = $_POST['answers'];

try {

    $db = new PDO('sqlite:users.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $db->prepare('SELECT id, correct_answer FROM quiz_questions WHERE quiz_id = :quiz_id');
    $stmt->bindValue(':quiz_id', $quizId, PDO::PARAM_INT);
    $stmt->execute();
    $correctAnswers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $totalQuestions = count($correctAnswers);
    $correctCount = 0;

    foreach ($correctAnswers as $question) {
        $questionId = $question['id'];
        if (isset($answers[$questionId]) && $answers[$questionId] === $question['correct_answer']) {
            $correctCount++;
        }
    }

    $score = round(($correctCount / $totalQuestions) * 100, 2);

    $stmt = $db->prepare('INSERT INTO student_scores (student_id, quiz_id, score, submitted_at) VALUES (?, ?, ?, ?)');
    $stmt->execute([
        $_SESSION['user_id'], 
        $quizId,
        $score,
        date('Y-m-d H:i:s')
    ]);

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
    <title>Quiz Results</title>
    <link rel="stylesheet" href="studentquizstyle.css">
</head>
<body>
    <main>
        <header>
            <h1>Quiz Results</h1>
        </header>
        <section class="result-section">
            <p><strong>Your Score:</strong> <?php echo $score; ?>%</p>
            <p><strong>Total Questions:</strong> <?php echo $totalQuestions; ?></p>
            <p><strong>Correct Answers:</strong> <?php echo $correctCount; ?></p>
        </section>
        <div class="button-container">
            <a href="studentquiz.php" class="back-button">Back to Quizzes</a>
            <a href="student.php" class="submit-button">Back to Dashboard</a>
        </div>
    </main>
</body>
</html>
