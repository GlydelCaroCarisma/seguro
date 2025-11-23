<?php
session_start();
include "../php/conn.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo "Please fill in all fields.";
    exit;
}

try {
    // Check if farmer exists
    $stmt = $conn->prepare("SELECT * FROM tb_farmer WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $farmer = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($farmer) {
        // Validate password
        if ($password === $farmer['password']) {
            $_SESSION['farmer_id'] = $farmer['id'];
            $_SESSION['farmer_username'] = $farmer['username'];
            echo "Login Successfully";
        } else {
            echo "Incorrect password.";
        }
    } else {
        echo "Invalid account.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>