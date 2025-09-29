<?php
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
    echo "<h2>Access denied. This page is for students only.</h2>";
    exit();
}

try {

    $db = new PDO('sqlite:users.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $subject = $_GET['subject'] ?? null;
    $materials = [];
    if ($subject) {
        $stmt = $db->prepare('SELECT * FROM materials WHERE subject = :subject');
        $stmt->bindValue(':subject', $subject, PDO::PARAM_STR);
        $stmt->execute();
        $materials = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    <title>View Materials</title>
    <link rel="stylesheet" href="studentseematerialstyle.css">
</head>
<body>
    <header>
        <h1>View Materials</h1>
    </header>
    <main>

        <form action="" method="GET" class="subject-form">
            <label for="subject">Select a Subject:</label>
            <select name="subject" id="subject" required>
                <option value="" disabled selected>-- Choose a Subject --</option>
                <option value="Python" <?php if ($subject === 'Python') echo 'selected'; ?>>Python</option>
                <option value="C" <?php if ($subject === 'C') echo 'selected'; ?>>C</option>
                <option value="Web Development" <?php if ($subject === 'Web Development') echo 'selected'; ?>>Web Development</option>
                <option value="Java" <?php if ($subject === 'Java') echo 'selected'; ?>>Java</option>
                <option value="Prolog" <?php if ($subject === 'Prolog') echo 'selected'; ?>>Prolog</option>
                <option value="Logic Design" <?php if ($subject === 'Logic Design') echo 'selected'; ?>>Logic Design</option>
            </select>
            <div class="button-container">
                <button type="submit" class="button view-button">View Materials</button>
                <a href="student.php" class="button back-button">← Back</a>
            </div>
        </form>

        <?php if ($subject && $materials): ?>
            <h2>Materials for <?php echo htmlspecialchars($subject); ?></h2>
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Uploaded At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($materials as $material): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($material['description']); ?></td>
                            <td><?php echo htmlspecialchars($material['upload_date']); ?></td>
                            <td>
                                <div class="button-container2">
                                    <a href="uploads/<?php echo htmlspecialchars($material['file_name']); ?>" target="_blank" class="button view-button">View</a>
                                    <a href="uploads/<?php echo htmlspecialchars($material['file_name']); ?>" download class="button download-button">Download</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php elseif ($subject): ?>
            <h2>No materials found for <?php echo htmlspecialchars($subject); ?>.</h2>
        <?php endif; ?>
    </main>
</body>
</html>
