<?php
require_once __DIR__ . '/../src/config/db.php';

if (!isset($_GET['id'])) {
  die('Payment ID not provided.');
}

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM payments WHERE id = ?");
$stmt->execute([$id]);

header('Location: payments.php');
exit;
