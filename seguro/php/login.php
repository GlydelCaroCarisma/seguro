<?php
session_start();
header('Content-Type: text/plain; charset=UTF-8'); // fixes content-type charset warning
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM tb_admin WHERE adminUsername = ? AND adminPassword = ?");
    $stmt->bindParam(1, $username);
    $stmt->bindParam(2, $password);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        $_SESSION['admin'] = $admin['adminUsername'];
        $_SESSION['admin_id'] = $admin['admin_id'] ?? null;
        echo "login successfully";
    } else {
        echo "Invalid account";
    }
}
?>