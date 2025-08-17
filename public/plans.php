<?php
require_once __DIR__ . '/../src/config/db.php';

$stmt = $pdo->query("SELECT * FROM plans");
$plans = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Plans</title>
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
      background-color: #034f52ff;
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
      padding: 4px 8px;
      border-radius: 3px;
      margin: 3px;
      color: white;
      background-color: #007bff;
    }

    .btn:hover {
      background-color: #0056b3;
    }

    .btn-edit {
      background-color: #28a745;
    }

    .btn-edit:hover {
      background-color: #216e88ff;
    }

    .btn-delete {
      background-color: #216e88ff;
    }

    .btn-delete:hover {
      background-color: #c82333;
    }

    /* Add New Plan Button */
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
    <h1>Gym Plans</h1>
    <a href="add_plan.php" class="btn-add">+ Add New Plan</a><br><br>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Price</th>
          <th>Duration (months)</th>
          <th>Description</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($plans as $plan): ?>
          <tr>
            <td><?= $plan['id'] ?></td>
            <td><?= htmlspecialchars($plan['name']) ?></td>
            <td><?= $plan['price'] ?></td>
            <td><?= $plan['duration'] ?></td>
            <td><?= htmlspecialchars($plan['description']) ?></td>
            <td>
              <a href="edit_plan.php?id=<?= $plan['id'] ?>" class="btn btn-edit">Edit</a> | 
              <a href="delete_plan.php?id=<?= $plan['id'] ?>" class="btn btn-delete" onclick="return confirm('Delete this plan?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</body>
</html>
