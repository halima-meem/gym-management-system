<?php
require_once __DIR__ . '/../src/config/db.php';

$stmt = $pdo->query("SELECT * FROM members ORDER BY id DESC");
$members = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Members</title>
    <link href="css/style.css" rel="stylesheet"> <!-- Fixed the link tag -->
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

        /* Body Styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin-left: 260px; /* To give space for sidebar */
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        /* Table Styling */
        table {
            width: 100%;
            margin: 0 auto;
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

        .btn-edit {
            background-color: #28a745;
        }

        .btn-edit:hover {
            background-color: #217288;
        }

        .btn-delete {
            background-color: #217288;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }

        /* Add New Member Button */
        .btn-add-member {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            margin: 20px 0;
            text-decoration: none;
        }

        .btn-add-member:hover {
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
  <div class="container">
    <h1>Gym Members</h1>
<a href="add_member.php" class="btn-add-member">+ Add New Member</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Gender</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($members as $m): ?>
                <tr>
                    <td><?= $m['id'] ?></td>
                    <td><?= htmlspecialchars($m['first_name'] . ' ' . $m['last_name']) ?></td>
                    <td><?= htmlspecialchars($m['phone']) ?></td>
                    <td><?= htmlspecialchars($m['email']) ?></td>
                    <td><?= $m['gender'] ?></td>
                    <td><?= $m['join_date'] ?></td>
                    <td>
                        <a href="edit_member.php?id=<?= $m['id'] ?>" class="btn btn-edit">Edit</a> | 
                        <a href="delete_member.php?id=<?= $m['id'] ?>" class="btn btn-delete" onclick="return confirm('Delete?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    
  </div>

</body>
</html>
