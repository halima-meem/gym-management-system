<?php
require_once __DIR__ . '/../src/config/db.php';

// Fetch payment data
$payment_data = $pdo->query("SELECT * FROM payments WHERE status = 'paid'")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment Report</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Global Body Styling */
    body {
      font-family: Arial, sans-serif;
      background-color: #f8f9fa;
      padding: 20px;
    }

    /* Sidebar Styling */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      width: 250px;
      background-color: #343a40;
      color: white;
      padding-top: 20px;
      height: 100%;
    }

    .sidebar h3 {
      text-align: center;
      color: white;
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

    /* Main Content */
    .content {
      margin-left: 260px;
      padding: 20px;
    }

    /* Table Styling */
    .table {
      width: 100%;
      margin-top: 20px;
      background-color: white;
      border-collapse: collapse;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .table th,
    .table td {
      padding: 12px;
      text-align: left;
      border: 1px solid #ddd;
    }

    .table th {
      background-color: #034f52ff;
      color: white;
    }

    .table tr:nth-child(even) {
      background-color: #f2f2f2;
    }

    .table tr:hover {
      background-color: #ddd;
    }

    /* Heading Styling */
    h3 {
      color: #333;
      margin-bottom: 20px;
      font-size: 24px;
    }

    /* Quick Links Button */
    .btn-add {
      background-color: #28a745;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
      margin-bottom: 20px;
      text-decoration: none;
    }

    .btn-add:hover {
      background-color: #218838;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h3>Dashboard</h3>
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
    <h3>Payment Report</h3>

    <!-- Payment Data Table -->
    <table class="table">
      <thead>
        <tr>
          <th scope="col">Payment ID</th>
          <th scope="col">Member ID</th>
          <th scope="col">Amount</th>
          <th scope="col">Date</th>
          <th scope="col">Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($payment_data as $payment): ?>
          <tr>
            <td><?= $payment['id'] ?></td>
            <td><?= $payment['member_id'] ?></td>
            <td><?= $payment['amount'] ?>Tk</td>
            <td><?= $payment['payment_date'] ?></td>
            <td><?= $payment['status'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
