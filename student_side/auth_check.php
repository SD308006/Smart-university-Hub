<?php
session_start();

// Check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../UHab/student/base.php');
    exit;
}

// Include database connection
require_once '../db/db.php';
?> 