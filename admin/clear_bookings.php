<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

$query = "DELETE FROM bookings WHERE status = 'done' OR status = 'cancelled'";
mysqli_query($conn, $query);

header('Location: dashboard.php');
exit();
?>