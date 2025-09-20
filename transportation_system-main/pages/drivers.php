<?php
include '../php/db.php';
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$drivers = $conn->query("SELECT * FROM Driver");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Drivers - RoadPulse</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }
        .background {
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            height: 100%;
            background-image: url('../driver1.jpeg'); /* Adjust path */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: -2;
        }

        header {
            background-color: #003580;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
            font-size: 24px;
        }

        nav a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
            font-weight: 600;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 2rem;
        }

        .form-section {
            background-color: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .form-section h2 {
            margin-bottom: 1rem;
            color: #003580;
        }

        .form-section form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .form-section input, .form-section button {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .form-section button {
            background-color: #003580;
            color: white;
            border: none;
            font-weight: 600;
            transition: 0.3s;
            cursor: pointer;
        }

        .form-section button:hover {
            background-color: #002a66;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .card {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            padding: 20px;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }

        .card h3 {
            margin: 0;
            color: #003580;
            font-size: 20px;
        }

        .card p {
            margin: 8px 0;
            color: #333;
        }

        footer {
            background-color: #003580;
            color: white;
            text-align: center;
            padding: 1rem;
            margin-top: 50px;
        }

        .back-btn {
            background-color: #003580;
            color: white;
            border: none;
            padding: 10px 20px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .back-btn:hover {
            background-color: #002a66;
        }
    </style>
</head>
<body>
    <div class="background"></div>

<header>
    <h1>RoadPulse - Drivers</h1>
    <nav>
        <a href="../dashboard.php">Dashboard</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</header>

<div class="container">

    <button class="back-btn" onclick="location.href='../dashboard.php'">← Back to Dashboard</button>

    <div class="form-section">
        <h2>Add Driver</h2>
        <form method="POST" action="../php/add-driver.php">
            <input type="text" name="dname" placeholder="Driver Name" required>
            <input type="date" name="join_date" required>
            <input type="number" name="salary" placeholder="Salary" step="0.01" required>
            <input type="text" name="vehicle_types" placeholder="Vehicle Types" required>
            <input type="number" name="age" placeholder="Age" required>
            <input type="number" name="mid" placeholder="Manager ID" required>
            <button type="submit">Add Driver</button>
        </form>
    </div>

    <div class="cards">
        <?php while ($row = $drivers->fetch_assoc()): ?>
            <div class="card">
                <h3><?= htmlspecialchars($row['dname']) ?></h3>
                <p><strong>ID:</strong> <?= $row['did'] ?></p>
                <p><strong>Join Date:</strong> <?= $row['join_date'] ?></p>
                <p><strong>Salary:</strong> ₹<?= $row['salary'] ?></p>
                <p><strong>Vehicle Types:</strong> <?= htmlspecialchars($row['vehicle_types']) ?></p>
                <p><strong>Age:</strong> <?= $row['age'] ?></p>
                <p><strong>Manager ID:</strong> <?= $row['mid'] ?></p>
            </div>
        <?php endwhile; ?>
    </div>

</div>

<footer>
    Contact us at <a href="mailto:roadlink@gmail.com" style="color:#ffeb3b;">roadlink@gmail.com</a>
</footer>

</body>
</html>
