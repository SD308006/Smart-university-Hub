<?php
$conn = new mysqli("localhost", "root", "", "university_hub");
if($conn->connect_error){
    die("DB Connection Failed");
}
session_start();

/* TEMP student login */
if(!isset($_SESSION['student_id'])){
    $_SESSION['student_id'] = 1;
}
?>
