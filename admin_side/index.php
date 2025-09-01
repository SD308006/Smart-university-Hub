<?php
session_start();

// Check if admin is already logged in
if (isset($_SESSION['adminLogin']) && $_SESSION['adminLogin'] == true) {
    // If logged in, redirect to UHab admin dashboard
    header('Location: ../UHab/admin/dashboard.php');
    exit;
} else {
    // If not logged in, redirect to UHab admin login
    header('Location: ../UHab/admin/index.php');
    exit;
}
?>