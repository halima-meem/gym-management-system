<?php
require_once __DIR__ . '/../src/config/db.php';

if (!isset($_GET['id'])) {
  die('Plan ID not provided.');
}

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM plans WHERE id = ?");
$stmt->execute([$id]);

header('Location: plans.php');
exit;
