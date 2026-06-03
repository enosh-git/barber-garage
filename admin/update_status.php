<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

$id = $_POST['id'];
$status = $_POST['status'];

$query = "UPDATE bookings SET status = '$status' WHERE id = '$id'";
mysqli_query($conn, $query);

header('Location: dashboard.php');
exit();
?>