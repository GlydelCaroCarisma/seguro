<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['admin'])) {
  header("Location: ../html/adminlog.html");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard | SeguroSaka</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: #f9fdfb;
      color: #222;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      font-size: 20px;
    }

    header {
      background-color: #4caf50;
      padding: 30px 5%;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    .logo {
      font-size: 2.5rem;
      font-weight: 700;
    }

    nav {
      display: flex;
      gap: 30px;
      flex-wrap: wrap;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-weight: 600;
      font-size: 1.3rem;
      padding: 15px 20px;
      border-radius: 8px;
      transition: background 0.3s;
    }

    nav .home {
      text-decoration: underline;
    }

    nav a i {
      margin-right: 10px;
    }

    nav a:hover {
      background-color: #388e3c;
    }

    .introduction-section {
      background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.5)), 
                  url('../img/bg.jpg') center center/cover;
      color: white;
      padding: 140px 5%;
      text-align: center;
    }

    .introduction-section h2 {
      font-size: 2.8rem;
      margin-bottom: 25px;
    }

    .introduction-section p {
      font-size: 1.5rem;
      opacity: 0.95;
    }

    .container {
      background-position: center;
      background-repeat: no-repeat;
      background-size: cover;
      flex: 1;
      padding: 35px 5%;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 30px;
      text-align: center;
    }

    .grid-item {
      background-color: rgba(205, 201, 201, 0.859);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }

    .grid-item:hover {
      transform: translateY(-5px);
    }

    .grid-item i {
      font-size: 2.5rem;
      color: #4caf50;
      margin-bottom: 15px;
    }

    .grid-item h3 {
      font-size: 2rem;
      color: #2e7d32;
      margin-bottom: 15px;
    }

    .grid-item p {
      font-size: 1.3rem;
      color: #444;
    }

    footer {
      background-color: #2e7d32;
      color: white;
      padding: 15px 2%;
      text-align: center;
      font-size: 1.2rem;
    }

    footer .social {
      margin-top: 10px;
    }

    footer .social a {
      color: white;
      font-size: 2rem;
      margin: 0 15px;
      text-decoration: none;
    }

    footer .social a:hover {
      color: #a5d6a7;
    }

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

      .grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 576px) {
      .grid {
        grid-template-columns: 1fr;
      }

      .logo {
        font-size: 2rem;
      }

      nav a {
        font-size: 1.2rem;
        padding: 12px 16px;
      }

      .grid-item h3 {
        font-size: 1.6rem;
      }

      .grid-item p {
        font-size: 1.2rem;
      }

      .introduction-section h2 {
        font-size: 2.2rem;
      }

      .introduction-section p {
        font-size: 1.2rem;
      }
    }
  </style>
</head>

<body>
  <header>
    <div class="logo">SeguroSaka | Admin</div>
    <nav>
      <a href="admindashboard.php" class="home"><i class="fas fa-home"></i>Home</a>
      <a href="dapresident.php"><i class="fas fa-user-tie"></i>DAPresident</a>
      <a href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a>
    </nav>
  </header>

  <div class="container">
    <div class="grid">
      <div class="grid-item">
        <i class="fas fa-users"></i>
        <h3>Manage Farmers</h3>
        <p>Approve or decline farmer accounts and monitor their activity in the system.</p>
      </div>
      <div class="grid-item">
        <i class="fas fa-file-alt"></i>
        <h3>Insurance Reports</h3>
        <p>Generate and view reports of rice insurance applications and claims.</p>
      </div>
      <div class="grid-item">
        <i class="fas fa-user-tie"></i>
        <h3>DAPresident Access</h3>
        <p>Communicate and share updates with the Department of Agriculture President.</p>
      </div>
    </div>
  </div>

  <section class="introduction-section">
    <h2>Welcome to the Admin Dashboard</h2>
    <p>Monitor the activities, manage insurance applications, and collaborate with DA officials efficiently.</p>
  </section>

  <footer>
    <p>&copy; 2025 SeguroSaka | Department of Agriculture</p>
    <div class="social">
      <a href="#"><i class="fab fa-facebook"></i></a>
      <a href="#"><i class="fab fa-twitter"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
    </div>
  </footer>
</body>
</html>