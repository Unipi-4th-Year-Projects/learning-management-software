<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);


$dbFile = 'users.db';

try {

    $db = new PDO("sqlite:$dbFile");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 
        $role = $_POST['role'];

        $db->beginTransaction();

        try {

            $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)");
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $password);
            $stmt->bindParam(':role', $role);
            $stmt->execute();


            $userId = $db->lastInsertId();

            if ($role === 'student') {
                $stmtStudent = $db->prepare("
                    INSERT INTO student (id, name, python, C, webdev, java, prolog, logicdesign)
                    VALUES (:id, :name, 0, 0, 0, 0, 0, 0)
                ");
                $stmtStudent->bindParam(':id', $userId, PDO::PARAM_INT);
                $stmtStudent->bindParam(':name', $name, PDO::PARAM_STR);
                $stmtStudent->execute();
            }

            $db->commit();

            echo "Registration successful!";
            echo '<br><br><a href="startpage.html"><button>Go back</button></a>';
        } catch (PDOException $e) {

            $db->rollBack();
            throw $e;
        }
    }
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}
?>
