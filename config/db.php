<?php
$conn = mysqli_connect("localhost", "root", "", "bankmanagementsystem");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
