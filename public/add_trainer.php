<?php
require_once __DIR__ . '/../src/config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $phone = $_POST['phone'];
  $email = $_POST['email'];
  $specialty = $_POST['specialty'];

  $stmt = $pdo->prepare("INSERT INTO trainers (name, phone, email, specialty) VALUES (?, ?, ?, ?)");
  $stmt->execute([$name, $phone, $email, $specialty]);

  header('Location: trainers.php'); // Redirect to trainers list
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add New Trainer</title>
  <link href="css/style.css" rel="stylesheet">
  <style>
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
    .form-container select,
    .form-container button {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-sizing: border-box;
    }

    .form-container input:focus,
    .form-container select:focus {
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
    <h1>Add New Trainer</h1>

    <form method="POST" action="add_trainer.php">
      <label for="name">Trainer Name:</label>
      <input type="text" name="name" required />

      <label for="phone">Phone:</label>
      <input type="text" name="phone" required />

      <label for="email">Email:</label>
      <input type="email" name="email" required />

      <label for="specialty">Specialty:</label>
      <input type="text" name="specialty" required />

      <button type="submit">Add Trainer</button>
    </form>
  </div>
</body>
</html>
