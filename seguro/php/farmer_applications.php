<?php
session_start();
include 'conn.php';

// Check if logged in
if (!isset($_SESSION['farmer_id'])) {
    header("Location: ../html/login.html");
    exit();
}

$farmer_id = $_SESSION['id'];
$farmer_name = $_SESSION['farmer_name']; // Already stored during login

// Get all applications of this farmer
$query = $conn->prepare("
    SELECT date_applied, application_type
    FROM farmer_applications
    WHERE id = ?
    ORDER BY date_applied DESC
");
$query->execute([$farmer_id]);
$applications = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Applications</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #f4f6f3;
        margin: 0;
    }
    header {
        background: #4CAF50;
        padding: 20px;
        color: white;
        font-size: 1.5rem;
    }
    .container {
        padding: 40px 7%;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 12px rgba(0,0,0,0.1);
    }
    th, td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #ddd;
        font-size: 1.1rem;
    }
    th {
        background: #4CAF50;
        color: white;
    }
    tr:hover { background: #f3f3f3; }
</style>
</head>

<body>

<header>My Applications</header>

<div class="container">
    <h2>Welcome, Farmer <?php echo htmlspecialchars($firstname); ?>!</h2>
    <p>Here are your application submissions:</p>

    <?php if (count($applications) == 0): ?>
        <p>No applications yet.</p>

    <?php else: ?>
        <table>
            <tr>
                <th>Name</th>
                <th>Date Applied</th>
                <th>Type of Application</th>
            </tr>

            <?php foreach ($applications as $app): ?>
            <tr>
                <td><?= htmlspecialchars($farmer_name); ?></td>
                <td><?= htmlspecialchars($app['date_applied']); ?></td>
                <td><?= htmlspecialchars($app['type_of_application']); ?></td>
            </tr>
            <?php endforeach; ?>

        </table>
    <?php endif; ?>
</div>

</body>
</html>
