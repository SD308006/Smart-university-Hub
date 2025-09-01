<?php
session_start();
unset($_SESSION['adminLogin']);
unset($_SESSION['adminId']);
session_destroy();
header('Location: ../UHab/admin/index.php');
exit;
?> 