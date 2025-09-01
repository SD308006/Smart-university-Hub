<?php
session_start();
unset($_SESSION['login']);
unset($_SESSION['uId']);
unset($_SESSION['uName']);
unset($_SESSION['uPhone']);
session_destroy();
header('Location: ../UHab/student/index.php');
exit;
?> 