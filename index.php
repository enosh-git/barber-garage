<?php include 'includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barber Garage</title>
    <link rel="stylesheet" href="css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  </head>
  <body>

    <header class="indexHeader">
      <a href="index.php">
        <img src="images/barber_garage_logo.png" alt="barber garage logo">
      </a>
    </header>  

    <section class="indexMain">
      <h2>"Where Every Cut Tells a Story"</h2>
      <p class="heroSectionP1">At Barber Garage, we believe a great haircut is more than just a trim — it's an experience. Our skilled barbers are dedicated to giving you a clean, precise, and personalized cut every single time. Whether you're coming in for a quick clean-up or a fresh new look, we've got you covered.</p>
      <p class="heroSectionCTA">Book your appointment today and experience the Barber Garage difference!</p>
      <div>
        <a href="booking.php" class="bookBtn">Book Now!</a>
        <a href="my-booking.php" class="findBkBtn">Find My Booking</a>
      </div>
    </section>

    <footer class="indexFooter">
      <div class="footerInfo">
        <h3>Location</h3>
        <p>Metro Subdivision, Bamban, Tarlac</p>
      </div>

      <div class="footerInfo">
        <h3>Hours</h3>
        <p>Weekdays 6PM-9PM</p>
        <p>Weekends 9AM-5PM</p>
      </div>

      <div class="footerInfo">
        <h3>Service</h3>
        <p>Haircut - ₱100</p>
      </div>

      <div class="footerInfo">
        <h3>Booking</h3>
        <p>Online appointment available</p>
      </div>

      <div class="adminLink">
        <a href="admin/login.php">Admin Login</a>
      </div>
    </footer>
  </body>
</html>