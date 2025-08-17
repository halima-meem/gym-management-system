<?php
require_once __DIR__ . '/../src/config/db.php';

// Fetch the member to edit
if (!isset($_GET['id'])) {
  die('No member ID provided.');
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$id]);
$member = $stmt->fetch();

if (!$member) {
  die('Member not found.');
}

// Handle form submission to update the member
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $first_name = $_POST['first_name'];
  $last_name = $_POST['last_name'];
  $phone = $_POST['phone'];
  $email = $_POST['email'];
  $gender = $_POST['gender'];
  $address = $_POST['address'];
  $emergency_contact = $_POST['emergency_contact'];

  // Update member in DB
  $stmt = $pdo->prepare(
    "UPDATE members SET first_name = ?, last_name = ?, phone = ?, email = ?, gender = ?, address = ?, emergency_contact = ? WHERE id = ?"
  );
  $stmt->execute([$first_name, $last_name, $phone, $email, $gender, $address, $emergency_contact, $id]);

  // Redirect to the members page
  header('Location: index.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Member</title>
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
    <h1>Edit Member</h1>

    <form method="POST" action="edit_member.php?id=<?= $member['id'] ?>">
      <label for="first_name">First Name:</label>
      <input type="text" name="first_name" value="<?= htmlspecialchars($member['first_name']) ?>" required />

      <label for="last_name">Last Name:</label>
      <input type="text" name="last_name" value="<?= htmlspecialchars($member['last_name']) ?>" required />

      <label for="phone">Phone:</label>
      <input type="text" name="phone" value="<?= htmlspecialchars($member['phone']) ?>" />

      <label for="email">Email:</label>
      <input type="email" name="email" value="<?= htmlspecialchars($member['email']) ?>" />

      <label for="gender">Gender:</label>
      <select name="gender">
        <option value="male" <?= $member['gender'] === 'male' ? 'selected' : '' ?>>Male</option>
        <option value="female" <?= $member['gender'] === 'female' ? 'selected' : '' ?>>Female</option>
        <option value="other" <?= $member['gender'] === 'other' ? 'selected' : '' ?>>Other</option>
      </select>

      <label for="address">Address:</label>
      <input type="text" name="address" value="<?= htmlspecialchars($member['address']) ?>" />

      <label for="emergency_contact">Emergency Contact:</label>
      <input type="text" name="emergency_contact" value="<?= htmlspecialchars($member['emergency_contact']) ?>" />

      <button type="submit">Update Member</button>
    </form>
  </div>
</body>
</html>
