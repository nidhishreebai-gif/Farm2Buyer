<?php
$conn = mysqli_connect("localhost", "root", "", "farmer_marketplace");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>