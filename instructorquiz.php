<?php
session_start();


if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'instructor') {
    echo "<h2>Access denied. This page is for instructors only.</h2>";
    exit();
}


$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $subject = $_POST['subject'];
        $quizTitle = $_POST['quiz_title'];
        $questions = $_POST['questions'];
        $timestamp = date('Y-m-d H:i:s');


        $db = new PDO('sqlite:users.db');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $db->prepare('INSERT INTO quizzes (subject, quiz_title, created_at) VALUES (?, ?, ?)');
        $stmt->execute([$subject, $quizTitle, $timestamp]);

        $quizId = $db->lastInsertId();

        $stmt = $db->prepare(
            'INSERT INTO quiz_questions (quiz_id, question, option_a, option_b, option_c, option_d, correct_answer) 
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );

        foreach ($questions as $q) {
            $stmt->execute([
                $quizId,
                $q['question'],
                $q['option_a'],
                $q['option_b'],
                $q['option_c'],
                $q['option_d'],
                $q['correct_answer']
            ]);
        }

        $message = "Quiz with multiple questions successfully uploaded!";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructor Quiz Upload</title>
    <link rel="stylesheet" href="instructorquizstyle.css">
</head>
<body>
    <main>
        <header>
            <h1>Upload a Multiple-Question Quiz</h1>
            <p>Fill out the form below to create a quiz with multiple questions for your students.</p>
        </header>
        <form action="instructorquiz.php" method="POST" id="quiz-form">
            <label for="subject">Subject</label>
            <select name="subject" id="subject" required>
                <option value="">-- Select Subject --</option>
                <option value="Python">Python</option>
                <option value="C">C</option>
                <option value="Web Development">Web Development</option>
                <option value="Java">Java</option>
                <option value="Prolog">Prolog</option>
                <option value="Logic Design">Logic Design</option>
            </select>

            <label for="quiz_title">Quiz Title</label>
            <input type="text" name="quiz_title" id="quiz_title" placeholder="Enter quiz title" required>

            <div id="questions-container">
                <div class="question-block">
                    <label for="questions[0][question]">Question</label>
                    <textarea name="questions[0][question]" rows="3" required></textarea>

                    <label for="questions[0][option_a]">Option A</label>
                    <input type="text" name="questions[0][option_a]" required>

                    <label for="questions[0][option_b]">Option B</label>
                    <input type="text" name="questions[0][option_b]" required>

                    <label for="questions[0][option_c]">Option C</label>
                    <input type="text" name="questions[0][option_c]" required>

                    <label for="questions[0][option_d]">Option D</label>
                    <input type="text" name="questions[0][option_d]" required>

                    <label for="questions[0][correct_answer]">Correct Answer</label>
                    <select name="questions[0][correct_answer]" required>
                        <option value="">-- Select Correct Answer --</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                    </select>
                </div>
            </div>

            <button type="button" id="add-question-button">Add Another Question</button>
            <button type="submit">Upload Quiz</button>
        </form>

        <?php if ($message): ?>
            <div class="success-message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <a href="instructor.php" class="back-button">Back</a>
    </main>

    <script>
        let questionIndex = 1;
        document.getElementById('add-question-button').addEventListener('click', () => {
            const container = document.getElementById('questions-container');
            const newQuestion = document.createElement('div');
            newQuestion.className = 'question-block';
            newQuestion.innerHTML = `
                <label for="questions[${questionIndex}][question]">Question</label>
                <textarea name="questions[${questionIndex}][question]" rows="3" required></textarea>

                <label for="questions[${questionIndex}][option_a]">Option A</label>
                <input type="text" name="questions[${questionIndex}][option_a]" required>

                <label for="questions[${questionIndex}][option_b]">Option B</label>
                <input type="text" name="questions[${questionIndex}][option_b]" required>

                <label for="questions[${questionIndex}][option_c]">Option C</label>
                <input type="text" name="questions[${questionIndex}][option_c]" required>

                <label for="questions[${questionIndex}][option_d]">Option D</label>
                <input type="text" name="questions[${questionIndex}][option_d]" required>

                <label for="questions[${questionIndex}][correct_answer]">Correct Answer</label>
                <select name="questions[${questionIndex}][correct_answer]" required>
                    <option value="">-- Select Correct Answer --</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>
            `;
            container.appendChild(newQuestion);
            questionIndex++;
        });
    </script>
</body>
</html>
