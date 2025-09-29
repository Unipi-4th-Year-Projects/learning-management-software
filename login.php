<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

try {

    $db = new PDO('sqlite:users.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'];
        $password = $_POST['password'];


        $stmt = $db->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {

            if (password_verify($password, $user['password'])) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_name'] = $user['name'];


                if ($user['role'] === 'instructor') {
                    header('Location: instructor.php');
                    exit();
                }elseif ($user['role'] === 'student') {
                    header('Location: student.php');
                    exit();
                } else {
                    echo "<h2>Access denied. Only instructors can access this area.</h2>";
                }
            } else {
                echo "<h2>Incorrect password. Please try again.</h2>";
            }
        } else {
            echo "<h2>User not found. Please register first.</h2>";
        }
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
