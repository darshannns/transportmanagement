<?php
include '../php/db.php';
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = "SELECT * FROM customer WHERE cname LIKE ?";
$stmt = $conn->prepare($query);
$searchTerm = "%" . $search . "%";
$stmt->bind_param("s", $searchTerm);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customers - RoadPulse</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            background-color: #f5f5f5;
            background: linear-gradient(135deg,rgb(126, 142, 212) 0%,rgb(56, 47, 179) 100%);
        }
        /* .background {
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            height: 100%;
            background-image: url('../customers.jpeg'); 
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: -2;
        } */

        header {
            background-color:rgb(48, 93, 151);
            padding: 15px 30px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        nav a {
            color: #fff;
            margin-left: 20px;
            text-decoration: none;
            font-weight: 500;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .search-bar {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }

        .search-bar input {
            width: 60%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        .btn-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .btn {
            padding: 10px 18px;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            color: white;
            background-color: #0071c2;
        }

        .btn:hover {
            background-color: #005fa3;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            margin-top: 0;
            font-size: 20px;
            color:rgb(44, 105, 190);
        }

        .card p {
            margin: 5px 0;
            font-size: 14px;
        }

        .trigger-form {
            margin-top: 40px;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .trigger-form h4 {
            margin: 0 0 15px;
            color: #003580;
        }

        .trigger-form input[type="text"] {
            padding: 10px;
            width: 50%;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .trigger-form button {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            background: #0071c2;
            color: white;
            cursor: pointer;
        }

        footer {
            margin-top: 60px;
            background-color: #003580;
            text-align: center;
            color: white;
            padding: 1rem;
        }

        @media (max-width: 768px) {
            .search-bar input {
                width: 90%;
            }

            .btn-bar {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
   <!-- <div class="background"></div> -->
<header>
    <h2>RoadPulse - Customer Management</h2>
    <nav>
        <a href="../dashboard.php">Dashboard</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</header>

<div class="container">

    <form class="search-bar" method="GET">
        <input type="text" name="search" placeholder="Search by customer name..." value="<?= htmlspecialchars($search) ?>">
    </form>

    <div class="btn-bar">
        <a href="http://localhost/transportation_system-main/php/add_customer.php" class="btn"><i class="fas fa-user-plus"></i> Add Customer</a>
        <button class="btn" onclick="document.getElementById('viewAll').scrollIntoView();"><i class="fas fa-eye"></i> View All Customers</button>
    </div>

    <div id="viewAll" class="cards">
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="card">
                <h3><?= htmlspecialchars($row['cname']) ?></h3>
                <p><strong>ID:</strong> <?= $row['cid'] ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($row['phone']) ?></p>
                <p><strong>Address:</strong> <?= htmlspecialchars($row['address']) ?></p>
                <a href="../php/delete_customers.php?cid=<?= $row['cid'] ?>" 
   onclick="return confirm('Are you sure you want to delete this customer?');" 
   style="color:red; text-decoration:none; font-weight:bold;">
   Delete
</a>

            </div>
        <?php endwhile; ?>
    </div>

    <!-- <div class="trigger-form">
        <h4>Trigger Simulation (for audit logging)</h4>
        <form method="POST" action="simulate-trigger.php">
            <input type="text" name="action" placeholder="Enter dummy action like 'Insert' or 'Update'" required />
            <button type="submit">Trigger</button>
        </form>
    </div> -->

</div>

<footer>
    Contact us at <a href="mailto:roadlink@gmail.com" style="color:#ffeb3b;">roadlink@gmail.com</a>
</footer>

</body>
</html>
