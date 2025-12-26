<?php
$conn = new mysqli("localhost", "root", "Tanvi_0709", "Eco_Ride");

if ($conn->connect_error) {
    die("Database error");
}

$ride_id = (int)($_POST['ride_id'] ?? 0);

if ($ride_id <= 0) {
    die("Invalid ride");
}

/* Insert booking */
$conn->query("
    INSERT INTO ride_bookings (ride_id, rider_id)
    VALUES ($ride_id, 1)
");

/* Get booking ID */
$booking_id = $conn->insert_id;

/* Redirect */
header("Location: ride_booked.php?booking_id=$booking_id");
exit;
