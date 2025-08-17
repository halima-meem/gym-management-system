<?php
require_once __DIR__ . '/../src/config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $member_id = $_POST['member_id'];
  $plan_id = $_POST['plan_id'];
  $amount = $_POST['amount'];
  $status = $_POST['status'];

  // Insert payment details
  $stmt = $pdo->prepare("INSERT INTO payments (member_id, plan_id, amount, status) VALUES (?, ?, ?, ?)");
  $stmt->execute([$member_id, $plan_id, $amount, $status]);

  header('Location: payments.php'); // Redirect to payment list
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Payment</title>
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
    <h1>Add New Payment</h1>

    <form method="POST" action="add_payment.php">
      <label for="member_id">Member ID:</label>
      <input type="number" name="member_id" required />

      <label for="plan_id">Plan ID:</label>
      <input type="number" name="plan_id" required />

      <label for="amount">Amount:</label>
      <input type="number" name="amount" step="0.01" required />

      <label for="status">Status:</label>
      <select name="status">
        <option value="pending">Pending</option>
        <option value="paid">Paid</option>
        <option value="overdue">Overdue</option>
      </select>

      <button type="submit">Add Payment</button>
    </form>
  </div>
</body>
</html>
