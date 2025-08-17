<?php
require_once __DIR__ . '/../src/config/db.php';

if (!isset($_GET['id'])) {
  die('Plan ID not provided.');
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM plans WHERE id = ?");
$stmt->execute([$id]);
$plan = $stmt->fetch();

if (!$plan) {
  die('Plan not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $price = $_POST['price'];
  $duration = $_POST['duration'];
  $description = $_POST['description'];

  $stmt = $pdo->prepare("UPDATE plans SET name = ?, price = ?, duration = ?, description = ? WHERE id = ?");
  $stmt->execute([$name, $price, $duration, $description, $id]);

  header('Location: plans.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Plan</title>
  <link href="css/style.css" rel="stylesheet">
  <style>
    /* Global Body Styling */
    body {
      font-family: Arial, sans-serif;
      background-color: #f8f9fa;
      padding: 20px;
    }

    h1 {
      text-align: center;
      color: #333;
      margin-bottom: 30px;
    }

    /* Form Container Styling */
    .form-container {
      background-color: #fff;
      padding: 30px;
      max-width: 600px;
      margin: 0 auto;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .form-container label {
      font-weight: bold;
      color: #333;
    }

    .form-container input,
    .form-container textarea,
    .form-container button {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-sizing: border-box;
    }

    .form-container input:focus,
    .form-container textarea:focus {
      border-color: #007bff;
    }

    .form-container button {
      background-color: #28a745;
      color: white;
      border: none;
      cursor: pointer;
      font-size: 16px;
    }

    .form-container button:hover {
      background-color: #218838;
    }

    .form-container .error-message {
      color: red;
      font-size: 14px;
      text-align: center;
    }

  </style>
</head>
<body>
  <div class="form-container">
    <h1>Edit Plan</h1>

    <form method="POST" action="edit_plan.php?id=<?= $plan['id'] ?>">
      <label for="name">Plan Name:</label>
      <input type="text" name="name" value="<?= htmlspecialchars($plan['name']) ?>" required />

      <label for="price">Price:</label>
      <input type="number" name="price" value="<?= $plan['price'] ?>" step="0.01" required />

      <label for="duration">Duration (months):</label>
      <input type="number" name="duration" value="<?= $plan['duration'] ?>" required />

      <label for="description">Description:</label>
      <textarea name="description"><?= htmlspecialchars($plan['description']) ?></textarea>

      <button type="submit">Update Plan</button>
    </form>
  </div>
</body>
</html>
