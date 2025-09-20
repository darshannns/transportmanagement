<?php
include '../php/db.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../pages/login.php");
    exit;
}

if (isset($_GET['cid'])) {
    $cid = $_GET['cid'];

    $stmt = $conn->prepare("DELETE FROM customer WHERE cid = ?");
    $stmt->bind_param("i", $cid);
    
    if ($stmt->execute()) {
        header("Location: ../pages/customer.php?deleted=1");
        exit;
    } else {
        echo "Error deleting record: " . $stmt->error;
    }
}
?>
