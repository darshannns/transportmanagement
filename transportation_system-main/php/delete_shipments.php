<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['shipid'])) {
    $shipid = $_POST['shipid'];

    $stmt = $conn->prepare("DELETE FROM shipment WHERE shipid = ?");
    $stmt->bind_param("i", $shipid);
    $stmt->execute();

    header("Location: ../pages/shipment.php");
    exit;
}
?>
