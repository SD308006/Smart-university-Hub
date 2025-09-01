<?php

require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

if(isset($_POST['get_users']))
{
   $res = selectAll('user_cred');
   $i=1;

   $data = "";

   while($row = mysqli_fetch_assoc($res))
   {
      $date = date("d-m-Y", strtotime($row['datentime']));

      // Escape output
      $name = htmlspecialchars($row['name']);
      $email = htmlspecialchars($row['email']);
      $phonenum = htmlspecialchars($row['phonenum']);
      $address = htmlspecialchars($row['address']);
      $dob = htmlspecialchars($row['dob']);

      $data .= "
        <tr>
          <td>$i</td>
          <td>$name</td>
          <td>$email</td>
          <td>$phonenum</td>
          <td>$address</td>
          <td>$dob</td>
          <td>$date</td>
        </tr>
      ";
      $i++;
   }
   echo $data;
}

if(isset($_POST['toggle_status']))
{
   $frm_data = filteration($_POST);

   // Using email to identify user instead of id
   $q = "UPDATE `user_cred` SET `status`=? WHERE `email`=?";
   $v = [$frm_data['value'], $frm_data['toggle_status']];  // toggle_status now holds email

   if(update($q, $v, 'is')){
      echo 1;
   }
   else{
      echo 0;
   }
}

if(isset($_POST['search_user']))
{
   $frm_data = filteration($_POST);
   $query = "SELECT * FROM `user_cred` WHERE `name` LIKE ?";
   $res = select($query, ["%$frm_data[name]%"], 's');
   $i=1;
   $data = "";

   while($row = mysqli_fetch_assoc($res))
   {
      $date = date("d-m-Y", strtotime($row['datentime']));

      $name = htmlspecialchars($row['name']);
      $email = htmlspecialchars($row['email']);
      $phonenum = htmlspecialchars($row['phonenum']);
      $address = htmlspecialchars($row['address']);
      $dob = htmlspecialchars($row['dob']);

      $data .= "
        <tr>
          <td>$i</td>
          <td>$name</td>
          <td>$email</td>
          <td>$phonenum</td>
          <td>$address</td>
          <td>$dob</td>
          <td>$date</td>
        </tr>
      ";
      $i++;
   }
   echo $data;
}

?>
