<?php
include 'db.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stype = $_POST['stype'];
    $cost = $_POST['cost'];
    $vno = $_POST['vno'];

    try {
        $stmt = $conn->prepare("INSERT INTO shipment (stype, cost, vno) VALUES (?, ?, ?)");
        $stmt->bind_param("sdi", $stype, $cost, $vno);
        $stmt->execute();
        header("Location: ../pages/shipment.php");
        exit;
    } catch (mysqli_sql_exception $e) {
        if (strpos($e->getMessage(), 'foreign key constraint fails') !== false) {
            echo "<script>alert('Error: Vehicle No $vno does not exist. Please provide a valid Vehicle No.'); window.history.back();</script>";
        } else {
            echo "<script>alert('Error: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
        }
    }
}
?>
