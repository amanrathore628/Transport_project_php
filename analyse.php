<?php
session_start();
include 'header.php';
include 'db_connect.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

// Get total bookings
$total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];

// Get total transports
$total_transports = $conn->query("SELECT COUNT(*) as count FROM transports")->fetch_assoc()['count'];

// Get total users
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];

// Get total active transports today
$total_active_transports_today = $conn->query("SELECT COUNT(*) as count FROM transports WHERE status = 'active' AND date = CURDATE()")->fetch_assoc()['count'];

// Get bookings by month
$bookings_by_month = $conn->query("
    SELECT DATE_FORMAT(booking_date, '%Y-%m') as month, COUNT(*) as count 
    FROM bookings 
    GROUP BY month 
    ORDER BY month DESC 
    LIMIT 12
");

// Get popular routes
$popular_routes = $conn->query("
    SELECT t.from_city, t.to_city, COUNT(b.id) as booking_count
    FROM transports t
    JOIN bookings b ON t.id = b.transport_id
    GROUP BY t.from_city, t.to_city
    ORDER BY booking_count DESC
    LIMIT 5
");

// Get vehicle type distribution
$vehicle_types = $conn->query("
    SELECT vehicle_type, COUNT(*) as count
    FROM transports
    GROUP BY vehicle_type
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transport Analysis - Admin Dashboard</title>
    <link rel="stylesheet" href="analyse.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<!-- Animated floating shapes background -->
<div class="animated-bg-shape shape1"></div>
<div class="animated-bg-shape shape2"></div>
<div class="animated-bg-shape shape3"></div>
<div class="animated-bg-shape shape4"></div>
<!-- Analysis dashboard content overlays background -->
<div class="analysis-container analysis-overlay">
  <h1>Transport System Analysis</h1>
  <div class="stats-grid">
    <div class="stat-card">
      <h3>Total Bookings</h3>
      <p class="stat-number"><?php echo $total_bookings; ?></p>
    </div>
    <div class="stat-card">
      <h3>Total Transports</h3>
      <p class="stat-number"><?php echo $total_transports; ?></p>
    </div>
    <div class="stat-card">
      <h3>Total Users</h3>
      <p class="stat-number"><?php echo $total_users; ?></p>
    </div>
    <div class="stat-card">
      <h3>Active Transports Today</h3>
      <p class="stat-number"><?php echo $total_active_transports_today; ?></p>
    </div>
  </div>
  <div class="charts-grid">
    <div class="chart-card">
      <h3>Bookings Over Time</h3>
      <canvas id="bookingsChart"></canvas>
    </div>
    <div class="chart-card">
      <h3>Popular Routes</h3>
      <canvas id="routesChart"></canvas>
    </div>
    <div class="chart-card">
      <h3>Vehicle Type Distribution</h3>
      <canvas id="vehicleChart"></canvas>
    </div>
  </div>
</div>

    <script>
        // Bookings over time chart
        const bookingsData = {
            labels: [
                <?php 
                $months = [];
                $counts = [];
                while($row = $bookings_by_month->fetch_assoc()) {
                    $months[] = $row['month'];
                    $counts[] = $row['count'];
                }
                echo "'" . implode("','", array_reverse($months)) . "'";
                ?>
            ],
            datasets: [{
                label: 'Number of Bookings',
                data: [<?php echo implode(',', array_reverse($counts)); ?>],
                borderColor: '#f9a825',
                backgroundColor: 'rgba(249, 168, 37, 0.1)',
                tension: 0.4
            }]
        };

        new Chart(document.getElementById('bookingsChart'), {
            type: 'line',
            data: bookingsData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });

        // Popular routes chart
        const routesData = {
            labels: [
                <?php 
                $routes = [];
                $routeCounts = [];
                while($row = $popular_routes->fetch_assoc()) {
                    $routes[] = $row['from_city'] . ' to ' . $row['to_city'];
                    $routeCounts[] = $row['booking_count'];
                }
                echo "'" . implode("','", $routes) . "'";
                ?>
            ],
            datasets: [{
                label: 'Number of Bookings',
                data: [<?php echo implode(',', $routeCounts); ?>],
                backgroundColor: [
                    'rgba(249, 168, 37, 0.8)',
                    'rgba(32, 58, 67, 0.8)',
                    'rgba(249, 168, 37, 0.6)',
                    'rgba(32, 58, 67, 0.6)',
                    'rgba(249, 168, 37, 0.4)'
                ]
            }]
        };

        new Chart(document.getElementById('routesChart'), {
            type: 'bar',
            data: routesData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Vehicle type distribution chart
        const vehicleData = {
            labels: [
                <?php 
                $types = [];
                $typeCounts = [];
                while($row = $vehicle_types->fetch_assoc()) {
                    $types[] = $row['vehicle_type'];
                    $typeCounts[] = $row['count'];
                }
                echo "'" . implode("','", $types) . "'";
                ?>
            ],
            datasets: [{
                data: [<?php echo implode(',', $typeCounts); ?>],
                backgroundColor: [
                    'rgba(249, 168, 37, 0.8)',
                    'rgba(32, 58, 67, 0.8)',
                    'rgba(249, 168, 37, 0.6)',
                    'rgba(32, 58, 67, 0.6)'
                ]
            }]
        };

        new Chart(document.getElementById('vehicleChart'), {
            type: 'doughnut',
            data: vehicleData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });
    </script>
    <script>
    // Staggered pop-in animation for cards
    document.addEventListener('DOMContentLoaded', function() {
        const statCards = document.querySelectorAll('.stat-card');
        const chartCards = document.querySelectorAll('.chart-card');
        statCards.forEach((card, i) => {
            card.style.animationDelay = (0.2 + i * 0.15) + 's';
        });
        chartCards.forEach((card, i) => {
            card.style.animationDelay = (0.6 + i * 0.18) + 's';
        });
    });

    // Ripple effect on card click
    function createRipple(event) {
        const card = event.currentTarget;
        const circle = document.createElement('span');
        const diameter = Math.max(card.clientWidth, card.clientHeight);
        const radius = diameter / 2;
        circle.style.width = circle.style.height = `${diameter}px`;
        circle.style.left = `${event.clientX - card.getBoundingClientRect().left - radius}px`;
        circle.style.top = `${event.clientY - card.getBoundingClientRect().top - radius}px`;
        circle.classList.add('ripple');
        const ripple = card.getElementsByClassName('ripple')[0];
        if (ripple) ripple.remove();
        card.appendChild(circle);
    }
    document.querySelectorAll('.stat-card, .chart-card').forEach(card => {
        card.addEventListener('click', createRipple);
    });
    </script>
</body>
</html>

<?php include 'footer.php'; ?> 