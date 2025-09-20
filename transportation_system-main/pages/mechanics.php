<?php
include '../php/db.php';
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mechanics</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, rgb(11, 18, 49), rgb(127, 132, 201));
            margin: 0;
            padding: 0;
            color: #333;
        }
        .background {
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            height: 100%;
            background-image: url('../mech2.jpeg'); /* Adjust path */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: -2;
        }


        h2 {
            text-align: center;
            padding: 20px;
            color: white;
        }

        form {
            max-width: 700px;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }

        input[type="text"],
        input[type="number"] {
            padding: 10px;
            width: 30%;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        button {
            padding: 10px 20px;
            background-color: #0066cc;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background-color: #004d99;
        }

        .card-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin: 30px auto;
            max-width: 1200px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 280px;
            position: relative;
        }

        .card h3 {
            margin-top: 0;
            color: #003580;
        }

        .delete-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: red;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 5px 10px;
            cursor: pointer;
        }

        .delete-btn:hover {
            background: darkred;
        }
    </style>
</head>
<body>
     <div class="background"></div> 

<h2>Mechanics</h2>



<form method="POST" action="../php/add_mechanic.php">
    <input type="text" name="mecname" placeholder="Name" required>
    <input type="text" name="specialization" placeholder="Specialization" required>
    <input type="number" name="salary" placeholder="Salary" step="0.01" required>
    <input type="number" name="age" placeholder="Age" required>
    <button type="submit">Add Mechanic</button>
</form>

<div class="card-container">
<?php
$result = $conn->query("SELECT * FROM Mechanic");
while ($row = $result->fetch_assoc()) {
    echo "
    <div class='card'>
        <form method='POST' action='../php/delete_mechanic.php' onsubmit=\"return confirm('Delete this mechanic?');\">
            <input type='hidden' name='mecid' value='{$row['mecid']}'>
            <button type='submit' class='delete-btn'>&times;</button>
        </form>
        <h3>{$row['mecname']}</h3>
        <p><strong>Specialization:</strong> {$row['specialization']}</p>
        <p><strong>Salary:</strong> ₹{$row['salary']}</p>
        <p><strong>Age:</strong> {$row['age']}</p>
        <p><strong>ID:</strong> {$row['mecid']}</p>
    </div>";
}
?>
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

</body>
</html>
