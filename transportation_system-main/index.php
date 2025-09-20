<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>
<?php
// Redirect to dashboard directly
header("Location: dashboard.php");
exit();
?>
