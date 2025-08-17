<?php
session_start();

// If the user is not logged in or is not an admin, redirect to login page
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
  header('Location: login.php');
  exit;
}
?>

<?php
require_once __DIR__ . '/../src/config/db.php';

// Fetch dashboard data
$total_members = $pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(amount) FROM payments WHERE status = 'paid'")->fetchColumn();

// Fetch total number of trainers
$total_trainers = $pdo->query("SELECT COUNT(*) FROM trainers")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <style>
    body {
      padding-top: 60px;
    }
    .sidebar {
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      width: 250px;
      background-color: #343a40;
      color: white;
      padding-top: 20px;
    }
    .sidebar a {
      color: white;
      padding: 10px;
      text-decoration: none;
      display: block;
    }
    .sidebar a:hover {
      background-color: #034f52ff;
    }
    .content {
      margin-left: 260px;
    }
    .card {
      margin: 15px 0;
    }

    /* Navbar Centering */
    .navbar-brand {
      margin-left: auto;
      margin-right: auto;
      text-align: center;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h3 class="text-center text-white">Dashboard</h3>
    <ul class="nav flex-column">
      <li class="nav-item">
        <a href="dashboard.php" class="nav-link text-white">Home</a>
      </li>
      <li class="nav-item">
        <a href="index.php" class="nav-link text-white">Members</a>
      </li>
      <li class="nav-item">
        <a href="trainers.php" class="nav-link text-white">Trainers</a>
      </li>
      <li class="nav-item">
        <a href="plans.php" class="nav-link text-white">Plans</a>
      </li>
      <li class="nav-item">
        <a href="payments.php" class="nav-link text-white">Payments</a>
      </li>
      <li class="nav-item">
        <a href="attendance.php" class="nav-link text-white">Attendance</a>
      </li>
      <li class="nav-item">
        <a href="reports.php" class="nav-link text-white">Reports</a>
      </li>
      <li class="nav-item">
        <a href="logout.php" class="nav-link text-white">Logout</a>
      </li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="content">
    <!-- Top Bar -->
     <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <a class="navbar-brand" href="#">Admin Panel</a> <!-- Navbar Brand is now centered -->
    </nav>

    <!-- Dashboard Cards -->
    <div class="container mt-3">
      <div class="row">
        <!-- Total Members -->
        <div class="col-md-3">
          <div class="card text-white bg-primary">
            <div class="card-body">
              <h5 class="card-title">Total Members</h5>
              <p class="card-text"><?= $total_members ?></p>
            </div>
          </div>
        </div>

        <!-- Total Trainers -->
        <div class="col-md-3">
          <div class="card text-white bg-success">
            <div class="card-body">
              <h5 class="card-title">Total Trainers</h5>
              <p class="card-text"><?= $total_trainers ?></p>
            </div>
          </div>
        </div>

        <!-- Total Revenue -->
        <div class="col-md-3">
          <div class="card text-white bg-warning">
            <div class="card-body">
              <h5 class="card-title">Total Revenue</h5>
              <p class="card-text"><?= number_format($total_revenue, 2) ?> Tk</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Links -->
    <div class="container mt-3">
      <h2>Quick Actions</h2>
      <div class="row">
        <div class="col-md-3">
          <a href="index.php" class="btn btn-block btn-primary">Manage Members</a>
        </div>
        <div class="col-md-3">
          <a href="trainers.php" class="btn btn-block btn-info">Manage Trainers</a>
        </div>
        <div class="col-md-3">
          <a href="plans.php" class="btn btn-block btn-warning">Manage Plans</a>
        </div>
        <div class="col-md-3">
          <a href="payments.php" class="btn btn-block btn-success">Manage Payments</a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
