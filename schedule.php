<?php
include 'includes/db.php';

$name = $_POST['name'];
$cNum = $_POST['cNum'];

$dates = [];
for ($i = 1; $i <= 7; $i++) {
  $dates[] = date('Y-m-d', strtotime("+$i days"));
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule - Barber Garage</title>
    <link rel="stylesheet" href="css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  </head>
  <body>
    <header>
      <a href="index.php">
        <img src="images/barber_garage_logo.png" alt="barber garage logo">
      </a>
    </header>

    <main class="schedMain">
      <h2>Select a Date</h2>

      <!-- Date Buttons -->
      <div class="dateButtons">
        <?php foreach ($dates as $date): ?>
          <button class="dateBtn" onclick="selectDate('<?= $date ?>', this)">
            <?= date('D, M d', strtotime($date)) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <!-- Time Slots (hidden until date is selected) -->
      <div class="timeSlots" id="timeSlots" style="display:none;">
        <h2>Select a Time</h2>
        <div id="timeSlotsContainer"></div>
      </div>

      <!-- Hidden form to submit booking -->
      <form action="confirmation.php" method="POST" id="bookingForm">
        <input type="hidden" name="name" value="<?= $name ?>">
        <input type="hidden" name="cNum" value="<?= $cNum ?>">
        <input type="hidden" name="date" id="selectedDate">
        <input type="hidden" name="time" id="selectedTime">
      </form>
    </main>

    <script src="js/schedule.js"></script>
  </body>
</html>