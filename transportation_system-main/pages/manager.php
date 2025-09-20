<?php include '../php/db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Manager List</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #364CAF 0%, #382FB3 100%);
            min-height: 100vh;
            margin: 0;
            padding: 0;
            color: #fff;
        }

        h1 {
            text-align: center;
            margin-top: 20px;
        }

        form {
            margin: 20px auto;
            max-width: 800px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }

        input[type="text"],
        input[type="number"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            width: 28%;
        }

        button {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #218838;
        }

        .card-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 30px;
        }

        .manager-card {
            background: #fff;
            color: #000;
            border-radius: 12px;
            padding: 20px;
            width: 300px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            transition: transform 0.2s ease;
        }

        .manager-card:hover {
            transform: scale(1.03);
        }

        .manager-card h3 {
            margin-bottom: 10px;
            font-size: 20px;
        }

        .manager-card p {
            margin: 5px 0;
        }

        .delete-btn {
            margin-top: 10px;
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 8px;
            cursor: pointer;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

<h1>Manager List</h1>

<form method="POST" action="..\php\add_manager.php">
    <input type="number" name="mid" placeholder="Manager ID" required>
    <input type="text" name="mname" placeholder="Manager Name" required>
    <input type="number" name="salary" placeholder="Salary" step="0.01" required>
    <input type="text" name="depot" placeholder="Depot" required>
    <button type="submit">Add Manager</button>
</form>

<div class="card-container">
<?php
$result = $conn->query("SELECT * FROM manager");
while($row = $result->fetch_assoc()) {
    echo "<div class='manager-card'>
        <h3>{$row['mname']}</h3>
        <p><strong>ID:</strong> {$row['mid']}</p>
        <p><strong>Salary:</strong> ₹{$row['salary']}</p>
        <p><strong>Depot:</strong> {$row['depot']}</p>
        <form method='POST' action='../php/delete-manager.php' onsubmit=\"return confirm('Are you sure you want to delete this manager?');\">
            <input type='hidden' name='mid' value='{$row['mid']}'>
            <button class='delete-btn' type='submit'>Delete</button>
        </form>
    </div>";
}
?>
</div>

</body>
</html>
