<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

$id = $_POST['id'];
$query = "DELETE FROM bookings WHERE id = '$id'";
mysqli_query($conn, $query);

header('Location: dashboard.php');
exit();
?>