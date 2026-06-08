<?php

    require('../UHab/admin/inc/essentials.php');
     if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
  
    session_destroy();
    redirect('student/base.php');

?>