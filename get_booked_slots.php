<?php
include 'includes/db.php';

$date = $_GET['date'];

$query = "SELECT booking_time FROM bookings 
          WHERE booking_date = '$date' 
          AND status = 'pending'";

$result = mysqli_query($conn, $query);

$bookedSlots = [];
while ($row = mysqli_fetch_assoc($result)) {
    // Convert HH:MM:SS to HH:MM
    $bookedSlots[] = substr($row['booking_time'], 0, 5);
}

echo json_encode($bookedSlots);
?>