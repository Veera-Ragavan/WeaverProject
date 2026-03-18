<?php
include 'config.php';
session_start();
$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login_wev.php');
};
$fetch = []; // Initialize $fetch as an empty array

$conn = mysqli_connect('localhost', 'root', '', 'weaveradmin');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$select = mysqli_query($conn, "SELECT * FROM `wev_reg` WHERE id = '$user_id'") or die('Query failed: ' . mysqli_error($conn));

if (mysqli_num_rows($select) > 0) {
    $fetch = mysqli_fetch_assoc($select);
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>home</title>
   <link rel="stylesheet" href="profile.css">
   <style>
      .details{
    height: 500px;
    width: 500px;
    border: 1px solid white;
    background-color: white;
    box-shadow: 0px 0px 10px 0px white;
    margin: 50px 300px;
    text-align: center;
}
 *{
   padding: 0px;
   margin: 0px;
   box-sizing: border-box;
 }
 .btn{
    height: 30px;
    background-color: yellow;
   width: 20%;
   margin: 0px 100px;
   color: black;
 }
 
 .btn:hover{
    background-color: pink;
 }
 </style>
</head>
<body>
<div class="heading">
      <div class="title">
         <h2> Welcome Weaver</h2>
         <div class="welcome">
         </div>
      </div>
   </div>
<div class="container">
    <div class="navbar">
        <ul>
            <li><a href="weaver_home.php">HOME</a></li>
           <li><a href="profile.php">PROFILE</a></li>
           <li><a href="wev_feedback.html">FEEDBACK</a></li>
           <li><a href="loan_details.php">LOAN DETAILS</a></li>
           <li><a href="view_salary.php">REPORT</a></li>
           <li><a href="query.php">QUERIES FORM</a></li>
           <li><a href="index.html">LOGOUT</a></li>
        </ul>
     </div>
     <div>
   <div class="details">

   <?php
            if (isset($fetch['image']) && $fetch['image'] != '') {
               echo '<img src="uploaded_img/' . $fetch['image'] . '" id="profile">';
            } else {
               echo '<img src="images/default-avatar.png" id="profile">';
            }
         ?>
         <h3>First Name:<?php echo isset($fetch['fname']) ? $fetch['fname'] : ''; ?></h3>
         <h3>Last Name:<?php echo isset($fetch['lname']) ? $fetch['lname'] : ''; ?></h3>
         <h3>Age:<?php echo isset($fetch['age']) ? $fetch['age'] : ''; ?></h3>
         <h3>Gender:<?php echo isset($fetch['gender']) ? $fetch['gender'] : ''; ?></h3>
         <h3>Number:<?php echo isset($fetch['number']) ? $fetch['number'] : ''; ?></h3>
         <h3>Address:<?php echo isset($fetch['address']) ? $fetch['address'] : ''; ?></h3>
         <h3>Email Id:<?php echo isset($fetch['email']) ? $fetch['email'] : ''; ?></h3>
         <h3>Wages:<?php echo isset($fetch['wages']) ? $fetch['wages'] : ''; ?></h3>
         <h3>Savings:<?php echo isset($fetch['savings']) ? $fetch['savings'] : ''; ?></h3>
         <h3>Loan Information:<?php echo isset($fetch['loaninformation']) ? $fetch['loaninformation'] : ''; ?></h3><br>
         <button class="btn" ><a href="update_profile.php" value="update profile" name="update_profile" >EDIT</a></button>
      </div>
         </div>
         </div>
</body>
</html>