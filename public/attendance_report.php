<?php
require_once __DIR__ . '/../src/config/db.php';

// Query to calculate attendance for each member
$stmt = $pdo->query("SELECT m.first_name, m.last_name, COUNT(a.id) AS attendance_count
                     FROM attendance a
                     JOIN members m ON a.member_id = m.id
                     GROUP BY m.id");
$attendance_data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Attendance Report</title>
  <!-- Include Chart.js CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <h1>Attendance Report</h1>

  <canvas id="attendanceChart" width="400" height="200"></canvas>

  <script>
    var ctx = document.getElementById('attendanceChart').getContext('2d');
    var attendanceChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: [<?php foreach ($attendance_data as $data) echo "'" . $data['first_name'] . " " . $data['last_name'] . "',"; ?>],
        datasets: [{
          label: 'Attendance (Days)',
          data: [<?php foreach ($attendance_data as $data) echo $data['attendance_count'] . ","; ?>],
          backgroundColor: 'rgba(153, 102, 255, 0.2)',
          borderColor: 'rgba(153, 102, 255, 1)',
          borderWidth: 1
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
  </script>
</body>
</html>
