<?php
include 'db.php';

// Check if form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get input values safely
    $start_location = $_POST['start_location'] ?? '';
    $end_location = $_POST['end_location'] ?? '';
    $distance_km = $_POST['distance_km'] ?? 0;
    $mid = $_POST['mid'] ?? 0;

    // Prepare the insert statement
    $stmt = $conn->prepare("INSERT INTO Routes (start_location, end_location, distance_km, mid) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssdi", $start_location, $end_location, $distance_km, $mid);

    if ($stmt->execute()) {
        // Redirect back to the routes page on success
        header("Location: ../pages/routes.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
