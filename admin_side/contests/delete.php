<?php
session_start();
require '../../UHab/admin/inc/essentials.php';
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true || (!isSuperAdmin() && !isContestManager())) {
    header('Location: ../../UHab/admin/dashboard.php');
    exit;
}

require 'db_config3.php';

if(isset($_GET['deleteid'])){
    $sr_no = (int)$_GET['deleteid'];  // sanitize

    $sql = "DELETE FROM contests WHERE sr_no = $sr_no";
    $result = mysqli_query($con, $sql);

    if($result){
        header('Location: display.php');
        exit;
    } else {
        die(mysqli_error($con));
    }
}
?>
