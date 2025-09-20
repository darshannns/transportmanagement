<?php
include 'db.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $mecname = $_POST['mecname'];
    $specialization = $_POST['specialization'];
    $salary = $_POST['salary'];
    $age = $_POST['age'];

    $stmt = $conn->prepare("INSERT INTO Mechanic (mecname, specialization, salary, age) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssdi", $mecname, $specialization, $salary, $age);
    $stmt->execute();

    header("Location: ../pages/mechanics.php");
    exit;
} catch (mysqli_sql_exception $e) {
    echo "<h3 style='color:red; text-align:center;'>Error: " . htmlspecialchars($e->getMessage()) . "</h3>";
    echo "<p style='text-align:center;'><a href='../pages/mechanics.php'>← Go Back</a></p>";
}
?>
