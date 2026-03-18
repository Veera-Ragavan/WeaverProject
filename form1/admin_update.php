<?php

include 'config.php';
session_start();
$user_id = $_SESSION['user_id'];

if(isset($_POST['update_profile'])){

   $update_wages = mysqli_real_escape_string($conn, $_POST['update_wages']);
   $update_savings = mysqli_real_escape_string($conn, $_POST['update_savings']);
   $update_loaninformation = mysqli_real_escape_string($conn, $_POST['update_loaninformation']);

   mysqli_query($conn, "UPDATE `wev_reg` SET wages = '$update_wages', savings = '$update_savings', loaninformation = '$update_loaninformation' WHERE id = '$user_id'") or die('query failed');
   mysqli_query($conn, "UPDATE `salary_details` SET wages = '$update_wages', savings = '$update_savings', loaninformation = '$update_loaninformation' WHERE id = '$user_id'") or die('query failed');
   header('Location:profile.php');
  
      }

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>update profile</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="update_profile.css">

</head>
<body>
   
<div class="update-profile">

   <?php
      $select = mysqli_query($conn, "SELECT * FROM `wev_reg` WHERE id = '$user_id'") or die('query failed');
      if(mysqli_num_rows($select) > 0){
         $fetch = mysqli_fetch_assoc($select);
      }
   ?>

   <form action="" method="post" enctype="multipart/form-data">
      <div class="flex">
         <div class="inputBox">
            <span>Wages :</span>
            <input type="text" name="update_wages" value="<?php echo $fetch['wages']; ?>" class="box">
            <span>Savings :</span>
            <input type="text" name="update_savings" value="<?php echo $fetch['savings']; ?>" class="box">
            <span>Loan Information :</span>
            <input type="text" name="update_loaninformation" value="<?php echo $fetch['loaninformation']; ?>" class="box">
         </div>
      </div>
      <input type="submit" value="update profile" name="update_profile" class="btn">
      <a href="profile.php" class="delete-btn">go back</a>
   </form>

</div>

</body>
</html>