<?php
require_once __DIR__ . '/../src/config/db.php';

// Check if the ID is set and valid
if (!isset($_GET['id'])) {
  die('No member ID provided.');
}

$id = $_GET['id'];

// Fetch the member to confirm deletion
$stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$id]);
$member = $stmt->fetch();

if (!$member) {
  die('Member not found.');
}

// Handle deletion if confirmed
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Delete the member from the database
  $stmt = $pdo->prepare("DELETE FROM members WHERE id = ?");
  $stmt->execute([$id]);

  // Redirect back to the member list after deletion
  header('Location: index.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Member</title>
</head>
<body>
  <h1>Are you sure you want to delete this member?</h1>
  <p>Name: <?= htmlspecialchars($member['first_name'] . ' ' . $member['last_name']) ?></p>
  <p>Phone: <?= htmlspecialchars($member['phone']) ?></p>
  <p>Email: <?= htmlspecialchars($member['email']) ?></p>

  <form method="POST">
    <button type="submit">Yes, delete this member</button>
    <a href="index.php">Cancel</a>
  </form>
</body>
</html>
