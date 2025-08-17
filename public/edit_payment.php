<?php
require_once __DIR__ . '/../src/config/db.php';

if (!isset($_GET['id'])) {
  die('Payment ID not provided.');
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM payments WHERE id = ?");
$stmt->execute([$id]);
$payment = $stmt->fetch();

if (!$payment) {
  die('Payment not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $member_id = $_POST['member_id'];
  $plan_id = $_POST['plan_id'];
  $amount = $_POST['amount'];
  $status = $_POST['status'];

  $stmt = $pdo->prepare("UPDATE payments SET member_id = ?, plan_id = ?, amount = ?, status = ? WHERE id = ?");
  $stmt->execute([$member_id, $plan_id, $amount, $status, $id]);

  header('Location: payments.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Payment</title>
</head>
<body>
  <h1>Edit Payment</h1>
  <form method="POST" action="edit_payment.php?id=<?= $payment['id'] ?>">
    <label for="member_id">Member ID:</label>
    <input type="number" name="member_id" value="<?= $payment['member_id'] ?>" required /><br><br>

    <label for="plan_id">Plan ID:</label>
    <input type="number" name="plan_id" value="<?= $payment['plan_id'] ?>" required /><br><br>

    <label for="amount">Amount:</label>
    <input type="number" name="amount" value="<?= $payment['amount'] ?>" step="0.01" required /><br><br>

    <label for="status">Status:</label>
    <select name="status">
      <option value="pending" <?= $payment['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
      <option value="paid" <?= $payment['status'] === 'paid' ? 'selected' : '' ?>>Paid</option>
      <option value="overdue" <?= $payment['status'] === 'overdue' ? 'selected' : '' ?>>Overdue</option>
    </select><br><br>

    <button type="submit">Update Payment</button>
  </form>
</body>
</html>
