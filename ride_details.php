<?php
$conn = new mysqli("localhost", "root", "Tanvi_0709", "Eco_Ride");
if ($conn->connect_error) die("DB Error");

$ride_id = (int)($_GET['id'] ?? 0);
if ($ride_id <= 0) die("Invalid ride");

$ride = $conn->query("SELECT * FROM rides WHERE id=$ride_id")->fetch_assoc();
if (!$ride) die("Ride not found");
?>

<!DOCTYPE html>
<html>
<head>
<title>Ride Details</title>
</head>
<body>

<h2><?php echo $ride['from_location']; ?> → <?php echo $ride['to_location']; ?></h2>
<p>Departure: <?php echo $ride['departure_time']; ?></p>
<p>Price: ₹<?php echo $ride['price']; ?></p>

<form action="book_ride.php" method="POST">
    <input type="hidden" name="ride_id" value="<?php echo $ride['id']; ?>">
    <button type="submit">Book Ride</button>
</form>

</body>
</html>
