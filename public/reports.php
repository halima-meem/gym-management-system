<?php
require_once __DIR__ . '/../src/config/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Reports Overview</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Sidebar Styling */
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
      background-color: #575757;
    }

    /* Content area styling */
    .content {
      margin-left: 260px;
      padding: 20px;
    }
    .content h2 {
      margin-bottom: 30px;
    }

    /* List of reports */
    .list-group-item {
      font-size: 1.1rem;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    .list-group-item:hover {
      background-color: #007bff;
      color: white;
    }

    /* Top bar */
    .navbar {
      background-color: #343a40;
    }
    .navbar .navbar-brand {
      color: white;
    }

    .btn-logout {
      background-color: #dc3545;
      color: white;
      border: none;
    }
    .btn-logout:hover {
      background-color: #c82333;
    }

    /* Quick Actions Section */
    .quick-actions {
      margin-top: 30px;
    }

    .quick-actions .btn {
      margin-bottom: 10px;
    }

    /* Custom Card Styling */
    .card {
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h3 class="text-center text-white">Admin Panel</h3>
    <ul class="nav flex-column">
      <li class="nav-item">
        <a href="dashboard.php" class="nav-link text-white">Dashboard</a>
      </li>
      <li class="nav-item">
        <a href="index.php" class="nav-link text-white">Manage Members</a>
      </li>
      <li class="nav-item">
        <a href="trainers.php" class="nav-link text-white">Manage Trainers</a>
      </li>
      <li class="nav-item">
        <a href="plans.php" class="nav-link text-white">Manage Plans</a>
      </li>
      <li class="nav-item">
        <a href="payments.php" class="nav-link text-white">Manage Payments</a>
      </li>
      <li class="nav-item">
        <a href="attendance.php" class="nav-link text-white">Manage Attendance</a>
      </li>
      <li class="nav-item">
        <a href="logout.php" class="nav-link text-white">Logout</a>
      </li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="content">
  
    <!-- Admin Reports Overview -->
    <h2>Admin Reports Overview</h2>
    <p>Here you can access all types of reports:</p>

    <!-- List of Reports -->
    <div class="list-group">
      <a href="revenue_report.php" class="list-group-item list-group-item-action">Revenue Report</a>
      <a href="attendance_report.php" class="list-group-item list-group-item-action">Attendance Report</a>
      <a href="payment_report.php" class="list-group-item list-group-item-action">Payment Report</a>
    
    </div>

    <!-- Quick Actions Section -->
    <div class="quick-actions">
      <h4>Quick Actions</h4>
      <a href="index.php" class="btn btn-primary btn-block">Manage Members</a>
      <a href="plans.php" class="btn btn-info btn-block">Manage Plans</a>
      <a href="payments.php" class="btn btn-warning btn-block">Manage Payments</a>
      <a href="attendance.php" class="btn btn-success btn-block">Manage Attendance</a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
