<?php
session_start();
include 'conn.php';

// Check if the farmer is logged in
if (!isset($_SESSION['farmer_id'])) {
    header("Location: ../html/login.html");
    exit();
}

$firstname = $_SESSION['farmer_username'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Farmer Dashboard | SeguroSaka</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        background-color: #f5f7f4;
        color: #333;
        font-size: 22px;      
        line-height: 1.7;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    /* HEADER */
    header {
        background-color: #4CAF50;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 25px 6%;
        flex-wrap: wrap;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .logo {
        font-size: 2.5rem;
        font-weight: 700;
    }

    nav {
        display: flex;
        gap: 25px;
        flex-wrap: wrap;
    }

    nav a {
        color: white;
        text-decoration: none;
        font-weight: 600;
        font-size: 1.4rem;
        padding: 12px 20px;
        border-radius: 8px;
        transition: background 0.3s;
    }

    nav a:hover {
        background-color: #3c8c40;
    }

    .active {
        text-decoration: underline;
    }

    /* CONTAINER */
    .container {
        flex: 1;
        padding: 60px 8%;
    }

    /* WELCOME BOX */
    .welcome-box {
        background-color: rgba(205, 201, 201, 0.859);
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        margin-bottom: 40px;
        text-align: center;
    }

    .welcome-box h2 {
        color: #2e7d32;
        font-size: 2rem;
        margin-bottom: 12px;
    }

    .welcome-box p {
        font-size: 1.3rem;
    }

    /* DASHBOARD CARDS */
    .dashboard-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
    }

    .card {
        background-color: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        text-align: center;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    }

    .card i {
        font-size: 3.5rem;
        color: #4CAF50;
        margin-bottom: 18px;
    }

    .card h3 {
        font-size: 1.6rem;
        color: #333;
        margin-bottom: 10px;
    }

    .card p {
        font-size: 1.2rem;
        margin-bottom: 15px;
    }

    .card a {
        text-decoration: none;
        color: #2e7d32;
        font-weight: bold;
        font-size: 1.2rem;
    }

    /* FOOTER */
    footer {
        background-color: #2e7d32;
        color: white;
        text-align: center;
        padding: 20px;
        font-size: 1.2rem;
        margin-top: auto;
    }

    /* RESPONSIVE STYLES */
    @media (max-width: 768px) {
        header {
            flex-direction: column;
            text-align: center;
            gap: 20px;
        }

        nav {
            flex-direction: column;
            gap: 15px;
        }

        .dashboard-content {
            grid-template-columns: 1fr;
        }

        .card {
            padding: 25px;
        }

        .card i {
            font-size: 3rem;
        }

        .card h3 {
            font-size: 1.4rem;
        }

        .card p {
            font-size: 1.1rem;
        }

        .card a {
            font-size: 1.1rem;
        }

        .welcome-box h2 {
            font-size: 1.8rem;
        }

        .welcome-box p {
            font-size: 1.1rem;
        }
    }

    @media (max-width: 576px) {
        body {
            font-size: 20px;
        }

        header {
            padding: 20px 4%;
        }

        .logo {
            font-size: 2rem;
        }

        nav a {
            font-size: 1.2rem;
            padding: 10px 16px;
        }

        .welcome-box {
            padding: 30px;
        }

        .dashboard-content {
            gap: 20px;
        }

        .card {
            padding: 20px;
        }

        .card i {
            font-size: 2.8rem;
        }

        .card h3 {
            font-size: 1.3rem;
        }

        .card p {
            font-size: 1.1rem;
        }

        .card a {
            font-size: 1.1rem;
        }
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">SeguroSaka</div>
    <nav>
      <a href="farmerdashboard.php" class="active"><i class="fas fa-home"></i> Home</a>
      <a href="farmer_applications.php"><i class="fas fa-file-signature"></i> My Applications</a>
      <a href="farmer_report_damage.php"><i class="fas fa-file-alt"></i> Reports</a>
      <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
  </header>

  <main class="container">
    <section class="welcome-box">
      <h2>Welcome, Farmer <?php echo htmlspecialchars($firstname); ?>!</h2>
      <p>This is your dashboard to manage your insurance applications, view updates, and submit reports.</p>
    </section>

    <section class="dashboard-content">
      <div class="card">
        <i class="fas fa-file-signature"></i>
        <h3>Apply for Insurance</h3>
        <p>Submit a new crop insurance application for verification.</p>
        <a href="farmer_apply.php">Apply Now</a>
      </div>

      <div class="card">
        <i class="fas fa-file-alt"></i>
        <h3>View Reports</h3>
        <p>Track your submitted damage and progress reports.</p>
        <a href="farmer_reports.php">View Reports</a>
      </div>

      <div class="card">
        <i class="fas fa-info-circle"></i>
        <h3>Insurance Updates</h3>
        <p>Stay informed with the latest news and updates.</p>
        <a href="#">Coming Soon</a>
      </div>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 SeguroSaka | Department of Agriculture</p>
  </footer>

</body>
</html>