<?php
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $bookingCode = $_POST['bookingCode'];

  $query = "SELECT * FROM bookings WHERE booking_code = '$bookingCode'";
  $result = mysqli_query($conn, $query);
    $rowCount = mysqli_num_rows($result);
    
    if ($rowCount > 0) {
        $booking = mysqli_fetch_assoc($result);
        $bookingFound = true;
    } else {
        $bookingFound = false;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Barber Garage</title>
    <link rel="stylesheet" href="css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  </head>
  <body>
    <header class="indexHeader">
      <a href="index.php">
        <img src="images/barber_garage_Logo.png" alt="barber garage logo">
      </a>
    </header>

    <main class="findBkMain">
      <h3>Find Your Booking</h3>
      <form method="POST">
        <input class="inputBkCode" type="text" name="bookingCode" placeholder="Enter Booking Code">
        <input class="submitBkCode" type="submit" value="Find My Booking"> 
      </form>

      <a href="index.php">Back</a>

      
      <?php if(isset($bookingFound) && $bookingFound): ?>
        <script>
            window.onload = function() {
                document.getElementById('bookingResult').scrollIntoView({
                    behavior: 'smooth'
                });
            }
        </script>
        <div id="bookingResult" class="bookingResult">
            <h3>Details:</h3>
            <p>Name: <?= $booking['customer_name'] ?></p>
            <p>Date: <?= date('D, M d Y', strtotime($booking['booking_date'])) ?></p>
            <p>Time: <?= date('h:i A', strtotime($booking['booking_time'])) ?></p>
            <p>Booking Code: <?= $booking['booking_code'] ?></p>
            <p>Status: <?= $booking['status'] ?></p>
        </div>
      <?php elseif (isset($bookingFound) && !$bookingFound): ?>
        <h3 class="BkNF">Booking Not Found!</h3>
      <?php endif; ?>
    </main>
  </body>
</html>