<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mid = intval($_POST['mid']);

    $stmt = $conn->prepare("DELETE FROM manager WHERE mid = ?");
    $stmt->bind_param("i", $mid);
    if ($stmt->execute()) {
        header("Location: ../pages/manager.php");
        exit;
    } else {
        echo "Failed to delete manager.";
    }
}
?>
