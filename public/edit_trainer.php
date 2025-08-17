<?php
require_once __DIR__ . '/../src/config/db.php';

if (!isset($_GET['id'])) {
  die('Trainer ID not provided.');
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM trainers WHERE id = ?");
$stmt->execute([$id]);
$trainer = $stmt->fetch();

if (!$trainer) {
  die('Trainer not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $phone = $_POST['phone'];
  $email = $_POST['email'];
  $specialty = $_POST['specialty'];

  $stmt = $pdo->prepare("UPDATE trainers SET name = ?, phone = ?, email = ?, specialty = ? WHERE id = ?");
  $stmt->execute([$name, $phone, $email, $specialty, $id]);

  header('Location: trainers.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Trainer</title>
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
    <h1>Edit Trainer</h1>

    <form method="POST" action="edit_trainer.php?id=<?= $trainer['id'] ?>">
      <label for="name">Trainer Name:</label>
      <input type="text" name="name" value="<?= htmlspecialchars($trainer['name']) ?>" required />

      <label for="phone">Phone:</label>
      <input type="text" name="phone" value="<?= htmlspecialchars($trainer['phone']) ?>" required />

      <label for="email">Email:</label>
      <input type="email" name="email" value="<?= htmlspecialchars($trainer['email']) ?>" required />

      <label for="specialty">Specialty:</label>
      <input type="text" name="specialty" value="<?= htmlspecialchars($trainer['specialty']) ?>" required />

      <button type="submit">Update Trainer</button>
    </form>
  </div>
</body>
</html>
