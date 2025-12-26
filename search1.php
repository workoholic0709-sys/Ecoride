<?php
error_reporting(0);

$conn = new mysqli("localhost", "root", "Tanvi_0709", "Eco_Ride");

if ($conn->connect_error) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT * FROM rides";
$result = $conn->query($sql);

$rides = [];
while ($row = $result->fetch_assoc()) {
    $rides[] = $row;
}

header("Content-Type: application/json");
echo json_encode($rides);
