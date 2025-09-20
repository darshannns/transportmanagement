<?php
include '../php/db.php';
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Get row counts from each table
$tables = ['customer', 'driver', 'routes', 'vehicle', 'shipment', 'mechanic', 'incidents'];
$data = [];

foreach ($tables as $table) {
    $res = $conn->query("SELECT COUNT(*) AS count FROM $table");
    $row = $res->fetch_assoc();
    $data[$table] = $row['count'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Analytics Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #003580;
            color: white;
            padding: 1rem 2rem;
            text-align: center;
        }

        .container {
            width: 90%;
            margin: auto;
            padding: 2rem;
        }

        canvas {
            max-width: 800px;
            margin: 40px auto;
        }

        footer {
            text-align: center;
            padding: 1rem;
            background-color: #003580;
            color: white;
        }
    </style>
</head>
<body>

<header>
    <h1>Analytics Dashboard - RoadPulse</h1>
</header>

<div class="container">
    <canvas id="analyticsChart"></canvas>
</div>

<script>
    const ctx = document.getElementById('analyticsChart').getContext('2d');
    const analyticsChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_keys($data)) ?>,
            datasets: [{
                label: 'Number of Records',
                data: <?= json_encode(array_values($data)) ?>,
                backgroundColor: '#003580'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>

<footer>
    Analytics powered by RoadPulse 🚚📊
</footer>

</body>
</html>
