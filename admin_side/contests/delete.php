<?php
require 'db_config3.php';
if(isset($_GET['deleteid'])){
    $sr_no = $_GET['deleteid'];

    $sql = "DELETE FROM `contests` WHERE sr_no = $sr_no";
    $result=mysqli_query($con,$sql);
    if($result){
        header('location:display.php');
    }else{
     die(mysqli_error($con));
  }
}

?>