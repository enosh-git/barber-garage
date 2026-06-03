<?php
include 'includes/db.php';

$date = $_GET['date'];

$query = "SELECT booking_time FROM bookings
          WHERE booking_date = '$date'
          AND status = 'pending'";

$result = mysqli_query($conn, $query);

$bookedSlots = [];
while ($row = mysqli_fetch_assoc($result)) {
  $bookedSlots[] = $row['booking_time'];
}

echo json_encode($bookedSlots);
?>