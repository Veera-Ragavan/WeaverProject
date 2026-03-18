<?php
include 'config.php';
session_start();
$user_id = $_SESSION['id'];
      $select=mysqli_query($conn, "SELECT wages,savings,loaninformation FROM `wev_reg` WHERE id = '$user_id'") or die('query failed');
      if(mysqli_num_rows($select) > 0){
         $fetch = mysqli_fetch_assoc($select);
      }

?>