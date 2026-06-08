<?php
$con = mysqli_connect("localhost", "root", "", "university_hub");

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
