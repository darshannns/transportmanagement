<?php
session_start();
include 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = $conn->prepare("SELECT * FROM Admin WHERE username = ?");
$query->bind_param("s", $username);
$query->execute();
$result = $query->get_result();

if ($user = $result->fetch_assoc()) {
    if (password_verify($password, $user['password'])) {
        $_SESSION['admin'] = $user['username'];
        header("Location: ../dashboard.php");
    } else {
        echo "Wrong password";
    }
} else {
    echo "User not found";
}
?>
