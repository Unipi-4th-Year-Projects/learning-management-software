<?php
session_start();


if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'instructor') {
    echo "<h2>Access denied. This page is for instructors only.</h2>";
    exit();
}

$uploadDir = 'uploads/';

try {

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $subject = $_POST['subject'];
        $description = $_POST['description'];
        $file = $_FILES['file'];

        if (empty($subject) || $file['error'] !== UPLOAD_ERR_OK) {
            echo "<h2>Error: Please select a subject and upload a valid file.</h2>";
        } else {

            $fileName = time() . '_' . basename($file['name']);
            $filePath = $uploadDir . $fileName;

            if (move_uploaded_file($file['tmp_name'], $filePath)) {

                $db = new PDO('sqlite:users.db');
                $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $stmt = $db->prepare('INSERT INTO materials (subject, file_name, description) VALUES (:subject, :file_name, :description)');
                $stmt->bindValue(':subject', $subject, PDO::PARAM_STR);
                $stmt->bindValue(':file_name', $fileName, PDO::PARAM_STR);
                $stmt->bindValue(':description', $description, PDO::PARAM_STR);
                $stmt->execute();

                echo "<h2>Material uploaded successfully!</h2>";
            } else {
                echo "<h2>Error uploading the file. Please try again.</h2>";
            }
        }
    }
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Material</title>
    <link rel="stylesheet" href="instructoruploadmaterialstyle.css">
</head>
<body>
    <a href="instructor.php" class="back-top-left-button"><- Back</a>
    <header>
        <h1>Upload Material</h1>
    </header>
    <main>
        <form action="" method="POST" enctype="multipart/form-data" class="upload-form">
            <label for="subject">Select Subject:</label>
            <select id="subject" name="subject" required>
                <option value="" disabled selected>-- Choose a Subject --</option>
                <option value="Python">Python</option>
                <option value="C">C</option>
                <option value="Web Development">Web Development</option>
                <option value="Java">Java</option>
                <option value="Prolog">Prolog</option>
                <option value="Logic Design">Logic Design</option>
            </select>

            <label for="file">Upload File:</label>
            <input type="file" id="file" name="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.txt" required>

            <label for="description">Description (Optional):</label>
            <textarea id="description" name="description" rows="4" placeholder="Enter a description of the material..."></textarea>

            <div class="button-container">
                <button type="submit" class="button upload-button">Upload</button>
                <a href="instructor.php" class="button back-button">Back</a>
            </div>
        </form>
    </main>
</body>
</html>

