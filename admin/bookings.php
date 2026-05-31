<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

// Cancel Booking
if (isset($_GET["delete"])) {
    $booking_id = $_GET["delete"];

    // Free booked seats in DB
    $pdo->prepare("UPDATE show_seats SET booked = 0 WHERE id IN (SELECT seat_id FROM ticket_bookings WHERE id = ?)")
        ->execute([$booking_id]);

    // Delete booking
    $pdo->prepare("DELETE FROM ticket_bookings WHERE id = ?")->execute([$booking_id]);

    header("Location: bookings.php");
    exit;
}

// Fetch all bookings
$bookings = $pdo->query("
  SELECT b.id, u.name AS user, u.email, m.title AS movie,
         s.screen_name, s.show_time, b.seats, b.total_price, b.booked_at
  FROM ticket_bookings b
  JOIN user_accounts u ON u.id = b.user_id
  JOIN movie_shows s ON s.id = b.show_id
  JOIN movie_list m ON m.id = s.movie_id
  ORDER BY b.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Bookings | Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#0d0d0d;color:white;">
<?php include "sidebar.php"; ?>
<div style="margin-left:240px; padding:25px;">

<h2>🎟 Manage Bookings</h2>
<hr>

<table class="table table-dark table-bordered table-hover align-middle">
  <thead class="text-center">
    <tr>
      <th>#</th>
      <th>User</th>
      <th>Email</th>
      <th>Movie</th>
      <th>Screen</th>
      <th>Show Time</th>
      <th>Seats</th>
      <th>Total Price</th>
      <th>Booked On</th>
      <th>Action</th>
    </tr>
  </thead>

  <?php foreach ($bookings as $b): ?>
  <tr>
    <td class="text-center"><?= $b["id"] ?></td>
    <td><?= $b["user"] ?></td>
    <td><?= $b["email"] ?></td>
    <td><?= $b["movie"] ?></td>
    <td><?= $b["screen_name"] ?></td>
    <td><?= $b["show_time"] ?></td>
    <td><?= $b["seats"] ?></td>
    <td>₹ <?= $b["total_price"] ?></td>
    <td><?= $b["booked_at"] ?></td>

    <td class="text-center">
      <a href="/ticket.html?booking=<?= $b['id'] ?>" target="_blank" class="btn btn-info btn-sm mb-1">View Ticket</a>
      <a href="bookings.php?delete=<?= $b['id'] ?>" class="btn btn-danger btn-sm"
        onclick="return confirm('Cancel this booking? Seats will be freed.');">
        Cancel
      </a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

</div>
</body>
</html>
