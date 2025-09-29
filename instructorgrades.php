<?php
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'instructor') {
    echo "<h2>Access denied. This page is for instructors only.</h2>";
    exit();
}

try {

    $db = new PDO('sqlite:users.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $db->prepare('SELECT id, name FROM student');
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$students) {
        echo "<h2>No students found.</h2>";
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
    <title>Manage Students</title>
    <link rel="stylesheet" href="instructorgradesstyle.css">
</head>
<body>
    <header>
        <h1>Instructor Dashboard</h1>
    </header>
    <main>
        <h2>Manage Students</h2>
        <form action="instructorview_grades.php" method="GET" class="student-form">
    <label for="student">Select a Student:</label>
    <select name="student_id" id="student" required>
        <option value="" disabled selected>-- Choose a Student --</option>
        <?php foreach ($students as $student): ?>
            <option value="<?php echo $student['id']; ?>">
                <?php echo htmlspecialchars($student['name']); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <div class="button-container">
        <button type="submit" class="button view-button">View Grades</button>
        <button type="button" onclick="redirectToEdit()" class="button edit-button">Edit Grades</button>
    </div>
</form>
<script>

    function redirectToEdit() {
        const studentId = document.getElementById('student').value;
        if (!studentId) {
            alert('Please select a student first!');
            return;
        }
        window.location.href = `instructoredit_grades.php?student_id=${studentId}`;
    }
</script>
        <div class="navigation-buttons">
            <a href="instructor.php" class="button back-button">Back</a>
            <a href="logout.php" class="button logout-button">Logout</a>
        </div>
    </main>
</body>
</html>
