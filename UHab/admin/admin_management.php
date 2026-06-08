<?php
session_start();
require('inc/essentials.php');
requireSuperAdmin();

// Redirect to the new admin management interface
header("Location: admin_management/index.php");
exit();
?>
