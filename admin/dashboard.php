<?php
session_start();

include '../includes/db.php';

// Protect the dashboard
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

$query = "SELECT * FROM bookings ORDER BY booking_date ASC, booking_time ASC";
$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Barber Garage</title>
    <link rel="stylesheet" href="../css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  </head>
  <body>

    <header>
      <a href="../index.php">
        <img src="images/barber_garage_Logo.png" alt="barber garage logo">
      </a>
    </header>

    <main class="adminDbMain">
      <div class="dashboardHeader">
        <h2>Bookings</h2>
        <form method="POST" action="clear_bookings.php">
            <button type="submit" class="clearBtn">
                Clear Done & Cancelled
            </button>
        </form>
      </div>

      <div class="tableWrapper">
        <table class="adminDb">
          <thead>
              <tr>
                  <th>Name</th>
                  <th>Date</th>
                  <th>Time</th>
                  <th>Booking Code</th>
                  <th>Status</th>
                  <th>Actions</th>
              </tr>
          </thead>
          <tbody>
              <?php while ($booking = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= $booking['customer_name'] ?></td>
                <td><?= $booking['booking_date'] ?></td>
                <td><?= $booking['booking_time'] ?></td>
                <td><?= $booking['booking_code'] ?></td>
                <td><?= $booking['status'] ?></td>
                <td>
                  <form method="POST" action="update_status.php" class="actionForm">
                    <input type="hidden" name="id" value="<?= $booking['id'] ?>">
                    <button type="submit" name="status" value="done" class="doneBtn">Done</button>
                    <button type="submit" name="status" value="cancelled" class="cancelBtn">Cancel</button>
                  </form>
                  <form method="POST" action="delete_booking.php">
                    <input type="hidden" name="id" value="<?= $booking['id'] ?>">
                    <button type="submit" class="deleteBtn">Delete</button>
                  </form>
              </td>
              </tr>
              <?php endwhile; ?>
          </tbody>
        </table>
      </div>

      <a href="logout.php">Logout</a>
    </main>
  </body>
</html>