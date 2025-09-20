<?php
include 'db.php';

// Enable detailed error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Get POST values
    $date = $_POST['date'];
    $description = $_POST['description'];
    $driver_id = $_POST['driver_id'];
    $vehicle_id = $_POST['vehicle_id'];

    // Prepare statement
    $stmt = $conn->prepare("INSERT INTO incidents (date, description, driver_id, vehicle_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssii", $date, $description, $driver_id, $vehicle_id);
    $stmt->execute();

    // Redirect on success
    header("Location: ../pages/incidents.php");
    exit();
} catch (mysqli_sql_exception $e) {
    // Check if it's a foreign key violation
    if (strpos($e->getMessage(), 'foreign key constraint fails') !== false) {
        echo "<h3 style='color:red; text-align:center; font-family:Inter,sans-serif;'>Error: Driver ID or Vehicle ID does not exist. Please check your input.</h3>";
        echo "<p style='text-align:center;'><a href='../pages/incidents.php'>← Go back to Incidents Page</a></p>";
    } else {
        // General database error
        echo "<h3 style='color:red; text-align:center; font-family:Inter,sans-serif;'>Database Error: " . htmlspecialchars($e->getMessage()) . "</h3>";
        echo "<p style='text-align:center;'><a href='../pages/incidents.php'>← Go back to Incidents Page</a></p>";
    }
}
?>
