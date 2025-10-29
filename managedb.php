<?php
include 'dbconfig.php';


session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: adminlogin.php");
    exit();
}


// Fetch bookings
$sql = "SELECT * FROM booking";
$result = $conn->query($sql);
?>

