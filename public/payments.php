<?php
require_once __DIR__ . '/../src/config/db.php';

$stmt = $pdo->query("SELECT p.*, m.first_name, m.last_name, pl.name AS plan_name 
                    FROM payments p 
                    JOIN members m ON p.member_id = m.id 
                    JOIN plans pl ON p.plan_id = pl.id");
$payments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payments</title>
  <link href="css/style.css" rel="stylesheet">
  <style>
    /* Global Body Styling */
    body {
      font-family: Arial, sans-serif;
      background-color: #f8f9fa;
      padding: 0;
      margin: 0;
    }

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

    /* Main Content Styling */
    .content {
      margin-left: 260px;
      padding: 20px;
    }

    h1 {
      text-align: center;
      color: #333;
      margin-bottom: 30px;
    }

    /* Table Styling */
    table {
      width: 100%;
      margin-top: 20px;
      border-collapse: collapse;
      background-color: #fff;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    table th, table td {
      padding: 12px;
      text-align: left;
      border: 1px solid #ddd;
    }

    table th {
      background-color: #034f52;
      color: white;
    }

    table tr:nth-child(even) {
      background-color: #f2f2f2;
    }

    table tr:hover {
      background-color: #ddd;
    }

    /* Action Links as Buttons */
    .btn {
      text-decoration: none;
      padding: 6px 12px;
      border-radius: 5px;
      margin: 5px;
      color: white;
      background-color: #007bff;
    }

    .btn:hover {
      background-color: #0056b3;
    }

    /* Add New Payment Button */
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
    <h3 class="text-center text-white">Admin Panel</h3>
    <ul class="nav flex-column">
      <li class="nav-item">
        <a href="dashboard.php" class="nav-link text-white">Dashboard</a>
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
        <a href="reports.php" class="nav-link text-white">Manage Reports</a>
      </li>
      <li class="nav-item">
        <a href="logout.php" class="nav-link text-white">Logout</a>
      </li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="content">
    <h1>Payments</h1>
    <a href="add_payment.php" class="btn-add">+ Add New Payment</a><br><br>

    <table>
      <thead>
        <tr>
          <th>Payment ID</th>
          <th>Member Name</th>
          <th>Plan Name</th>
          <th>Amount</th>
          <th>Status</th>
          <th>Payment Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($payments as $payment): ?>
          <tr>
            <td><?= $payment['id'] ?></td>
            <td><?= htmlspecialchars($payment['first_name'] . ' ' . $payment['last_name']) ?></td>
            <td><?= htmlspecialchars($payment['plan_name']) ?></td>
            <td><?= $payment['amount'] ?></td>
            <td><?= htmlspecialchars($payment['status']) ?></td>
            <td><?= $payment['payment_date'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</body>
</html>
