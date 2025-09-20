<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['vno'])) {
    $vno = $_POST['vno'];

    $stmt = $conn->prepare("DELETE FROM vehicle WHERE vno = ?");
    $stmt->bind_param("i", $vno);
    $stmt->execute();

    header("Location: ../pages/vehicles.php");
    exit;
}
?>
