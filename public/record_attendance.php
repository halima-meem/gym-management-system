<?php
require_once __DIR__ . '/../src/config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $member_id = $_POST['member_id'];
  $checkin_time = $_POST['checkin_time'];
  $checkout_time = $_POST['checkout_time'] ?? null; // Checkout time is optional

  // Insert attendance record
  $stmt = $pdo->prepare("INSERT INTO attendance (member_id, checkin_time, checkout_time) VALUES (?, ?, ?)");
  $stmt->execute([$member_id, $checkin_time, $checkout_time]);

  header('Location: attendance.php'); // Redirect to attendance list
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Record Attendance</title>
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
    .form-container button {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-sizing: border-box;
    }

    .form-container input:focus {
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
    <h1>Record Attendance</h1>

    <form method="POST" action="record_attendance.php">
      <label for="member_id">Member ID:</label>
      <input type="number" name="member_id" required />

      <label for="checkin_time">Check-in Time:</label>
      <input type="datetime-local" name="checkin_time" required />

      <label for="checkout_time">Check-out Time (Optional):</label>
      <input type="datetime-local" name="checkout_time" /> <!-- Optional field for checkout time -->

      <button type="submit">Record Attendance</button>
    </form>
  </div>
</body>
</html>
