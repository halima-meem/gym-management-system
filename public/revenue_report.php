<?php
require_once __DIR__ . '/../src/config/db.php';

// Fetch total revenue for the report
$total_revenue = $pdo->query("SELECT SUM(amount) FROM payments WHERE status = 'paid'")->fetchColumn();
$revenue_by_month = $pdo->query("SELECT MONTH(payment_date) as month, SUM(amount) as total FROM payments WHERE status = 'paid' GROUP BY MONTH(payment_date)")->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Revenue Report</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
 

  <!-- Sidebar -->
  <div class="d-flex">
    <div class="sidebar bg-dark text-white p-3" style="width: 250px;">
      <h3>Dashboard</h3>
      <ul class="nav flex-column">
        <li class="nav-item">
          <a href="dashboard.php" class="nav-link text-white">Home</a>
        </li>
        <li class="nav-item">
          <a href="members.php" class="nav-link text-white">Members</a>
        </li>
        <li class="nav-item">
          <a href="trainers.php" class="nav-link text-white">Trainers</a>
        </li>
        <li class="nav-item">
          <a href="plans.php" class="nav-link text-white">Plans</a>
        </li>
        <li class="nav-item">
          <a href="payments.php" class="nav-link text-white">Payments</a>
        </li>
        <li class="nav-item">
          <a href="attendance.php" class="nav-link text-white">Attendance</a>
        </li>
        <li class="nav-item">
          <a href="revenue_report.php" class="nav-link text-white">Reports</a>
        </li>
        <li class="nav-item">
          <a href="logout.php" class="nav-link text-white">Logout</a>
        </li>
      </ul>
    </div>

    <!-- Main Content -->
    <div class="content" style="margin-left: 260px; padding: 20px;">
      <h3>Revenue Report</h3>

      <!-- Total Revenue -->
      <div class="card bg-light mb-3">
        <div class="card-header">Total Revenue</div>
        <div class="card-body">
          <h5 class="card-title">Total Revenue:<?= number_format($total_revenue, 2) ?> Tk </h5>
        </div>
      </div>

      <!-- Revenue by Month -->
      <h4>Revenue by Month</h4>
      <canvas id="revenueChart"></canvas>

      <script>
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const revenueData = <?= json_encode($revenue_by_month) ?>;

        const months = revenueData.map(item => item.month);
        const totals = revenueData.map(item => item.total);

        const chart = new Chart(ctx, {
          type: 'line', // Line chart
          data: {
            labels: months, // X-axis labels (Months)
            datasets: [{
              label: 'Total Revenue (Tk)',
              data: totals, // Y-axis values (Revenue by Month)
              borderColor: 'rgb(75, 192, 192)',
              fill: false
            }]
          },
          options: {
            responsive: true,
            plugins: {
              legend: {
                position: 'top',
              },
            },
            scales: {
              x: {
                title: {
                  display: true,
                  text: 'Month'
                }
              },
              y: {
                title: {
                  display: true,
                  text: 'Revenue (Tk)'
                },
                beginAtZero: true
              }
            }
          }
        });
      </script>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
