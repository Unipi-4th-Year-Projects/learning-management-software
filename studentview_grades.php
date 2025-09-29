<?php
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
    echo "<h2>Access denied. This page is for students only.</h2>";
    exit();
}

try {

    $db = new PDO('sqlite:users.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $studentId = $_SESSION['user_id'];

    $stmt = $db->prepare('SELECT * FROM student WHERE id = :id');
    $stmt->bindValue(':id', $studentId, PDO::PARAM_INT);
    $stmt->execute();
    $studentData = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$studentData) {
        echo "<h2>No grades found for this student.</h2>";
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
    <title>Student Grades</title>
    <link rel="stylesheet" href="studentview_gradesstyle.css">
</head>
<body>
    <header>
        <h1>Here are all your grades!</h1>
    </header>
    <main>
        <h2>Your Grades</h2>
        <table>
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>Python</td><td><?php echo $studentData['python']; ?></td></tr>
                <tr><td>C</td><td><?php echo $studentData['C']; ?></td></tr>
                <tr><td>Web Development</td><td><?php echo $studentData['webdev']; ?></td></tr>
                <tr><td>Java</td><td><?php echo $studentData['java']; ?></td></tr>
                <tr><td>Prolog</td><td><?php echo $studentData['prolog']; ?></td></tr>
                <tr><td>Logic Design</td><td><?php echo $studentData['logicdesign']; ?></td></tr>
            </tbody>
        </table>
        <div class="button-container">
            <a href="student.php" class="button back-button">Go Back</a>
            <a href="logout.php" class="button logout-button">Logout</a>
        </div>
    </main>
</body>
</html>
