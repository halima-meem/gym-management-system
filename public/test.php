<?php
require_once __DIR__ . '/../src/config/db.php';

$stmt = $pdo->query("SELECT * FROM plans");
$plans = $stmt->fetchAll();

echo "<h1>Gym Plans</h1>";
foreach ($plans as $plan) {
  echo "Plan: " . htmlspecialchars($plan['name']) . " | Price: $" . $plan['price'] . "<br>";
}
