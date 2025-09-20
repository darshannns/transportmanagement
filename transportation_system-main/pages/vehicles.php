<?php
include '../php/db.php';
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vehicles - RoadPulse</title>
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
            background-image: url('../truck2.jpeg'); /* Adjust path */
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

        .vehicle-form {
            background-color: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .vehicle-form input {
            padding: 10px;
            margin: 10px 10px 10px 0;
            width: calc(32% - 20px);
            border: 1px solid #ccc;
            border-radius: 10px;
        }

        .vehicle-form button {
            padding: 10px 20px;
            background-color: #003580;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
        }

        .vehicle-form button:hover {
            background-color: #002b66;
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

        .card form {
            margin-top: 10px;
        }

        .delete-btn {
            background-color: #d9534f;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
        }

        .delete-btn:hover {
            background-color: #c9302c;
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
    <h1>RoadPulse - Vehicles</h1>
    <nav>
        <a href="../dashboard.php">Dashboard</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</header>

<div class="container">
    <button class="back-btn" onclick="location.href='../dashboard.php'">← Back to Dashboard</button>

    <!-- Vehicle Add Form -->
    <form class="vehicle-form" method="POST" action="../php/add_vehicle.php">
        <input type="text" name="vtype" placeholder="Vehicle Type" required>
        <input type="text" name="halting_place" placeholder="Halting Place" required>
        <input type="text" name="model" placeholder="Model" required>
        <input type="date" name="last_checked_date" required>
        <button type="submit">Add Vehicle</button>
    </form>

    <!-- Cards Display -->
    <div class="cards">
        <?php
        $result = $conn->query("SELECT * FROM vehicle");
        while ($row = $result->fetch_assoc()):
        ?>
            <div class="card">
                <h3><?= htmlspecialchars($row['vtype']) ?></h3>
                <p><strong>Vehicle No:</strong> <?= $row['vno'] ?></p>
                <p><strong>Model:</strong> <?= htmlspecialchars($row['model']) ?></p>
                <p><strong>Halting Place:</strong> <?= htmlspecialchars($row['halting_place']) ?></p>
                <p><strong>Last Checked:</strong> <?= $row['last_checked_date'] ?></p>

                <!-- Delete Form -->
                <form method="POST" action="../php/delete_vehicle.php" onsubmit="return confirm('Are you sure you want to delete this vehicle?');">
                    <input type="hidden" name="vno" value="<?= $row['vno'] ?>">
                    <button type="submit" class="delete-btn">Delete</button>
                </form>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<div style="display: flex; justify-content: flex-end; padding: 0 40px 10px 0;">
    <form method="GET" action="../php/mechanic_vehicle_view.php">
        <button type="submit"
            style="padding: 10px 20px;
                   background-color: #17a2b8;
                   color: white;
                   border: none;
                   border-radius: 8px;
                   cursor: pointer;
                   font-weight: 600;
                   font-family: 'Inter', sans-serif;">
            View Assigned Vehicles for Each Mechanic
        </button>
    </form>
</div>

<footer>
    Contact us at <a href="mailto:roadlink@gmail.com" style="color:#ffeb3b;">roadlink@gmail.com</a>
</footer>

</body>
</html>
