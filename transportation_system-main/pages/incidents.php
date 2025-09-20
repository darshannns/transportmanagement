<?php include '../php/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Incidents</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg,rgb(126, 142, 212) 0%,rgb(56, 47, 179) 100%);
            margin: 0;
            padding: 0;
        }
        /* .background {
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            height: 100%;
            background-image: url('../bengaluru2.jpeg'); /* Adjust path */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: -2;
        } */


        h2 {
            text-align: center;
            margin-top: 20px;
            color: white;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 2rem;
        }

        .incident-form {
            background-color: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }

        .incident-form input {
            padding: 10px;
            width: calc(24% - 20px);
            border: 1px solid #ccc;
            border-radius: 10px;
        }

        .incident-form button {
            padding: 10px 20px;
            background-color: #0066cc;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
        }

        .incident-form button:hover {
            background-color: #004d99;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .card {
            background-color: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .card h3 {
            margin-top: 0;
            color: #003580;
        }

        .card p {
            margin: 6px 0;
            color: #333;
        }

        footer {
            text-align: center;
            color: white;
            margin-top: 50px;
            padding: 1rem;
        }
    </style>
</head>
<body>
     <div class="background"></div>

<h2><center>Incident Records</center></h2>

<div class="container">
    <!-- Form to add an incident -->
    <form class="incident-form" method="POST" action="../php/add_incidents.php">
        <input type="date" name="date" required>
        <input type="text" name="description" placeholder="Description" required>
        <input type="number" name="driver_id" placeholder="Driver ID" required>
        <input type="number" name="vehicle_id" placeholder="Vehicle ID" required>
        <button type="submit">Add Incident</button>
    </form>

    <!-- Cards displaying incidents -->
    <div class="cards">
        <?php
        $res = $conn->query("SELECT * FROM incidents");
        while($row = $res->fetch_assoc()) {
            echo "<div class='card'>
                    <h3>Incident #{$row['incident_id']}</h3>
                    <p><strong>Date:</strong> {$row['date']}</p>
                    <p><strong>Description:</strong> " . htmlspecialchars($row['description']) . "</p>
                    <p><strong>Driver ID:</strong> {$row['driver_id']}</p>
                    <p><strong>Vehicle ID:</strong> {$row['vehicle_id']}</p>
                  </div>";
        }
        ?>
    </div>
</div>

<footer>
    &copy; <?= date('Y') ?> RoadPulse. All rights reserved.
</footer>

</body>
</html>
