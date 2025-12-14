<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "travel_booking_system";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed");
}
?>
