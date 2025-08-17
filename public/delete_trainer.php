<?php
require_once __DIR__ . '/../src/config/db.php';

if (!isset($_GET['id'])) {
  die('Trainer ID not provided.');
}

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM trainers WHERE id = ?");
$stmt->execute([$id]);

header('Location: trainers.php');
exit;
