<?php
session_start();
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $uname = trim($_POST['uname']);
    $pass = trim($_POST['pass']);

    try {
        $stmt = $conn->prepare("SELECT * FROM tb_dapresident WHERE username = ? AND password = ?");
        $stmt->bindParam(1, $uname);
        $stmt->bindParam(2, $pass);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $_SESSION['dapresident_id'] = $user['id'];
            $_SESSION['dapresident_name'] = $user['name'];
            $_SESSION['dapresident_username'] = $user['username'];

            echo "Login successful";
        } else {
            echo "Invalid username or password";
        }
    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
    }
}
?>
