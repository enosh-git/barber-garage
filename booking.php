<?php include 'includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - Barber Garage</title>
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

    <main class="bookingMain">
      <h2>Book an Appointment</h2>
      <form action="schedule.php" method="POST">
        <div class="fullName">
          <label for="fullname">Full Name</label>
          <input type="text" id="name" name="name" required>
        </div>

        <div class="contactNum">
          <label for="contactnum">Contact Number</label>
          <input type="tel" id="cNum" name="cNum" required>
        </div>

        <div class="submitBtn">
          <input type="submit" value="Submit">
        </div>
      </form>
      <a href="index.php">Back</a>
    </main>
  </body>
</html>