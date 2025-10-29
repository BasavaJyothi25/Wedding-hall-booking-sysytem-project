<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include 'dbconfig.php';

$sql = "SELECT * FROM hall";
$result = $conn->query($sql);
?>