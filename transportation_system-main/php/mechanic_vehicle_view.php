<?php
include '../php/db.php';
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mechanic-Vehicle View</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #2c3e50, #3498db);
            margin: 0;
            padding: 0;
            color: white;
        }
       .background {
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            height: 100%;
            background-image: url('../mech.jpeg'); /* Adjust path */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: -2;
        }

        h2 {
            text-align: center;
            padding: 20px;
        }

        .card-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin: 20px auto;
            max-width: 1200px;
        }

        .card {
            background: white;
            color: #333;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 280px;
            position: relative;
        }

        .card h3 {
            margin-top: 0;
            color: #2c3e50;
        }

        .card p {
            margin: 5px 0;
        }

        .back-btn {
            display: inline-block;
            margin: 20px auto;
            text-align: center;
            background: #0066cc;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: block;
            width: fit-content;
        }

        .back-btn:hover {
            background: #004999;
        }
    </style>
</head>
<body>
 <div class="background"></div>
<h2>Mechanic - Vehicle Assignments</h2>

<div class="card-container">
<?php
$res = $conn->query("SELECT * FROM mechanicvehicleview");
if ($res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        echo "
        <div class='card'>
            <h3>{$row['mecname']}</h3>
            <p><strong>Specialization:</strong> {$row['specialization']}</p>
            <p><strong>Vehicle No:</strong> {$row['vno']}</p>
            <p><strong>Model:</strong> {$row['model']}</p>
            
        </div>";
    }
} else {
    echo "<p style='text-align:center;'>No records found in view.</p>";
}
?>
</div>

<a href="mechanic.php" class="back-btn">← Back to Mechanics</a>

</body>
</html>
