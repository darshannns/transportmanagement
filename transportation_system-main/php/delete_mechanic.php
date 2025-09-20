<?php
include 'db.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $mecid = $_POST['mecid'];

    $stmt = $conn->prepare("DELETE FROM Mechanic WHERE mecid = ?");
    $stmt->bind_param("i", $mecid);
    $stmt->execute();

    header("Location: ../pages/mechanics.php");
    exit;
} catch (mysqli_sql_exception $e) {
    echo "<h3 style='color:red; text-align:center;'>Error deleting mechanic: " . htmlspecialchars($e->getMessage()) . "</h3>";
    echo "<p style='text-align:center;'><a href='../pages/mechanics.php'>← Go Back</a></p>";
}
?>
