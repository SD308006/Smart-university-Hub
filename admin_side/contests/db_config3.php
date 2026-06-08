<?php
$con = new mysqli('localhost', 'root', '', 'university_hub');

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
?>
