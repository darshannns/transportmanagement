<?php
include 'db.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Get POST data safely
$vtype = $_POST['vtype'];
$halting_place = $_POST['halting_place'];
$model = $_POST['model'];
$last_checked_date = $_POST['last_checked_date'];

try {
    // Use prepared statement to avoid SQL injection
    $stmt = $conn->prepare("INSERT INTO vehicle(vtype, halting_place, model, last_checked_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $vtype, $halting_place, $model, $last_checked_date);
    $stmt->execute();
    header("Location: ../pages/vehicles.php");
    exit;
} catch (mysqli_sql_exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
