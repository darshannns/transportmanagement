<?php
include 'db.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dname = $_POST['dname'];
    $join_date = $_POST['join_date'];
    $salary = $_POST['salary'];
    $vehicle_types = $_POST['vehicle_types'];
    $age = $_POST['age'];
    $mid = $_POST['mid'];

    // ✅ Check if Manager ID exists
    $checkManager = $conn->prepare("SELECT mid FROM Manager WHERE mid = ?");
    $checkManager->bind_param("i", $mid);
    $checkManager->execute();
    $result = $checkManager->get_result();

    if ($result->num_rows === 0) {
        // ❌ Manager does not exist, show alert and redirect back
        echo "<script>alert('Error: Manager ID does not exist. Please enter a valid Manager ID.'); window.history.back();</script>";
        exit;
    }

    // ✅ Manager exists, proceed to insert
    $stmt = $conn->prepare("INSERT INTO Driver (dname, join_date, salary, vehicle_types, age, mid) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdssi", $dname, $join_date, $salary, $vehicle_types, $age, $mid);
    $stmt->execute();

    echo "<script>alert('Driver added successfully!'); window.location.href='../pages/driver.php';</script>";
    exit;
}
?>
