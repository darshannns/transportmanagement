<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mid = $_POST['mid'];
    $mname = $_POST['mname'];
    $salary = $_POST['salary'];
    $depot = $_POST['depot'];

    $sql = "INSERT INTO manager (mid, mname, salary, depot)
            VALUES ('$mid', '$mname', '$salary', '$depot')";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../pages/manager.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
