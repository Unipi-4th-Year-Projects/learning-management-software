<?php
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'instructor') {
    echo "<h2>Access denied. This page is for instructors only.</h2>";
    exit();
}


if (!isset($_GET['student_id'])) {
    echo "<h2>No student selected. Please go back and choose a student.</h2>";
    echo '<a href="instructor_manage_students.php" class="button">Back</a>';
    exit();
}

$studentId = $_GET['student_id'];

try {

    $db = new PDO('sqlite:users.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $db->prepare('SELECT * FROM student WHERE id = :id');
    $stmt->bindValue(':id', $studentId, PDO::PARAM_INT);
    $stmt->execute();
    $studentData = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$studentData) {
        echo "<h2>Student not found in the database.</h2>";
        echo '<a href="instructor_manage_students.php" class="button">Back</a>';
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $python = $_POST['python'];
        $C = $_POST['C'];
        $webdev = $_POST['webdev'];
        $java = $_POST['java'];
        $prolog = $_POST['prolog'];
        $logicdesign = $_POST['logicdesign'];

        $updateStmt = $db->prepare('
            UPDATE student
            SET python = :python, C = :C, webdev = :webdev, java = :java, prolog = :prolog, logicdesign = :logicdesign
            WHERE id = :id
        ');

        $updateStmt->bindValue(':python', $python, PDO::PARAM_INT);
        $updateStmt->bindValue(':C', $C, PDO::PARAM_INT);
        $updateStmt->bindValue(':webdev', $webdev, PDO::PARAM_INT);
        $updateStmt->bindValue(':java', $java, PDO::PARAM_INT);
        $updateStmt->bindValue(':prolog', $prolog, PDO::PARAM_INT);
        $updateStmt->bindValue(':logicdesign', $logicdesign, PDO::PARAM_INT);
        $updateStmt->bindValue(':id', $studentId, PDO::PARAM_INT);

        if ($updateStmt->execute()) {
            echo "<h2>Grades updated successfully for {$studentData['name']}.</h2>";
            echo '<a href="instructor.php" class="button">Back to Students</a>';
            exit();
        } else {
            echo "<h2>Error updating grades. Please try again.</h2>";
        }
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
    <title>Edit Student Grades</title>
    <link rel="stylesheet" href="instructoredit_gradesstyle.css">
</head>
<body>
    <header>
        <h1>Edit Grades for <?php echo htmlspecialchars($studentData['name']); ?></h1>
    </header>
    <main>
        <form action="" method="POST" class="grades-form">
            <label for="python">Python:</label>
            <input type="number" id="python" name="python" value="<?php echo $studentData['python']; ?>" min="0" max="100" required>
            
            <label for="C">C:</label>
            <input type="number" id="C" name="C" value="<?php echo $studentData['C']; ?>" min="0" max="100" required>
            
            <label for="webdev">Web Development:</label>
            <input type="number" id="webdev" name="webdev" value="<?php echo $studentData['webdev']; ?>" min="0" max="100" required>
            
            <label for="java">Java:</label>
            <input type="number" id="java" name="java" value="<?php echo $studentData['java']; ?>" min="0" max="100" required>
            
            <label for="prolog">Prolog:</label>
            <input type="number" id="prolog" name="prolog" value="<?php echo $studentData['prolog']; ?>" min="0" max="100" required>
            
            <label for="logicdesign">Logic Design:</label>
            <input type="number" id="logicdesign" name="logicdesign" value="<?php echo $studentData['logicdesign']; ?>" min="0" max="100" required>
            
            <div class="button-container">
                <button type="submit" class="button save-button">Save Grades</button>
                <a href="instructorgrades.php" class="button back-button">Back</a>
            </div>
        </form>
    </main>
</body>
</html>
