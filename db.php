<?php
$conn = mysqli_connect("localhost", "root", "", "laundry_system");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>