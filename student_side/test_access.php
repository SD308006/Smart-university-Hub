<?php
session_start();

// Set up a test student session for easy access
$_SESSION['login'] = true;
$_SESSION['uId'] = 1;
$_SESSION['student_name'] = 'Test Student';
$_SESSION['student_logged_in'] = true;

// Redirect to the jobs page
header('Location: jobs.php');
exit;
?> 