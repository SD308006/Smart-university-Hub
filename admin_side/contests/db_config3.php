<?php
$con = new mysqli('localhost', 'root', '', 'university_hub');

if (!$con) {
    die(mysqli_error($con));
}
?>
