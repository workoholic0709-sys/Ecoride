<?php
$conn = new mysqli("localhost", "root", "Tanvi_0709", "Eco_Ride");

$booking_id = (int)($_GET['booking_id'] ?? 0);

if ($booking_id <= 0) {
    die("Invalid booking");
}

$sql = "
SELECT rb.*, r.*
FROM ride_bookings rb
JOIN rides r ON rb.ride_id = r.id
WHERE rb.id = $booking_id
";

$res = $conn->query($sql);
if ($res->num_rows === 0) {
    die("Booking not found");
}

$b = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Ride Booked</title>
<style>
body{font-family:Poppins;background:#f4f8fb;text-align:center;}
.card{
    background:#fff;
    width:400px;
    margin:80px auto;
    padding:25px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,.1);
}
a{color:#00bfa5;text-decoration:none;font-weight:600;}
</style>
</head>

<body>

<div class="card">
<h2>✅ Ride Booked Successfully</h2>
<p><b>From:</b> <?= $b['from_location'] ?></p>
<p><b>To:</b> <?= $b['to_location'] ?></p>
<p><b>Departure:</b> <?= $b['departure_time'] ?></p>
<p><b>Price:</b> ₹<?= $b['price'] ?></p>
<p><b>Booking Time:</b> <?= $b['booking_time'] ?></p>

<br>
<a href="search1.html">⬅ Back to Home</a>
</div>

</body>
</html>
