<?php
include 'includes/db.php';

$name = $_POST['name'];
$cNum = $_POST['cNum'];
$date = $_POST['date'];
$time = $_POST['time'];
$serviceId = 1;

$bookingCode = 'BG-' . strtoupper(substr(md5(uniqid()), 0, 8));

$query = "INSERT INTO bookings
          (customer_name, contact_number, service_id, booking_date, booking_time, status, booking_code) VALUES ('$name', '$cNum', '$serviceId', '$date', '$time', 'pending', '$bookingCode')";

mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation - Barber Garage</title>
    <link rel="stylesheet" href="css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  </head>
  <body>
    <header>
      <a href="index.php">
        <img src="images/barber_garage_Logo.png" alt="barber garage logo">
      </a>
    </header>


    <main class="confirmMain">
      <div class="confirmMessage"><h2>Successfully Booked!</h2></div>
      <div class="confirmDetails">
        <h3>Details:</h3>
        <p>Name: <?= $name?></p>
        <p>Date: <?= date('D, M d Y', strtotime($date)) ?></p>
        <p>Time: <?= date('h:i A', strtotime($time)) ?></p>
        <p>Booking Code: <?= $bookingCode ?></p>
      </div>
      
      <div>
        <a href="my-booking.php">Back to Booking</a>
      </div>

      <div>

        <a href="index.php">Back to Main Page</a>
      </div>
    </main>
    
  </body>
</html>