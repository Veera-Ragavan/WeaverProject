<?php

include 'config.php';
session_start();
$user_id = $_SESSION['user_id'];

if(isset($_POST['update_profile'])){

   $update_fname = mysqli_real_escape_string($conn, $_POST['update_fname']);
   $update_lname = mysqli_real_escape_string($conn, $_POST['update_lname']);
   $update_age = mysqli_real_escape_string($conn, $_POST['update_age']);
   $update_number = mysqli_real_escape_string($conn, $_POST['update_number']);
   $update_address = mysqli_real_escape_string($conn, $_POST['update_address']);
   $update_email = mysqli_real_escape_string($conn, $_POST['update_email']);

   mysqli_query($conn, "UPDATE `wev_reg` SET fname = '$update_fname', lname = '$update_lname', age = '$update_age', number = '$update_number', address = '$update_address', email = '$update_email' WHERE id = '$user_id'") or die('query failed');

   $update_image = $_FILES['update_image']['name'];
   $update_image_size = $_FILES['update_image']['size'];
   $update_image_tmp_name = $_FILES['update_image']['tmp_name'];
   $update_image_folder = 'uploaded_img/'.$update_image;

   if(!empty($update_image)){
      if($update_image_size > 2000000){
         $message[] = 'image is too large';
      }else{
         $image_update_query = mysqli_query($conn, "UPDATE `wev_reg` SET image = '$update_image' WHERE id = '$user_id'") or die('query failed');
         if($image_update_query){
            move_uploaded_file($update_image_tmp_name, $update_image_folder);
         }
         $message[] = 'image updated succssfully!';
      }
   }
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
   <link rel="stylesheet" href="">
   <style>
      /* :root{
    --blue:#3498db;
    --dark-blue:#2980b9;
    --red:#e74c3c;
    --dark-red:#c0392b;
    --black:#333;
    --white:#fff;
    --light-bg:#eee;
    --box-shadow:0 5px 10px rgba(0,0,0,.1);
 }
 
 *{
    font-family: 'Poppins', sans-serif;
    margin:0; padding:0;
    box-sizing: border-box;
    outline: none; border: none;
    text-decoration: none;
    overflow-y: hidden;
 }

 
 *::-webkit-scrollbar{
    width: 10px;
 }
 
 *::-webkit-scrollbar-track{
    background-color: transparent;
 }
 
 *::-webkit-scrollbar-thumb{
    background-color: var(--blue);
 } */

 *{
   padding: 0px;
   margin: 0px;
   box-sizing: border-box;
 }

li{
   list-style-type: none;
   font-size: 20px;
   font-weight: 800;
   border: 1px solid transparent;
   width: 200px;
}
ul li{
   padding: 10px 10px;
}
ul li:hover{
   color: blue;
   background-color: rgba(221, 194, 194, 0.942);
}
a{
   text-decoration: none;
   width: 100%;
   color: purple;
}
a:hover{
   color: black;
}
.navbar{
   height: 800px;
   width: 200px;
   background-color: black;
}
.heading{
   width: 100%;
   height: 50px;
   background-color: rgb(23, 131, 202);
   padding: 10px 50px;
   color: white;
   overflow-x: hidden;
   overflow-y: hidden;
}
h3{
 position: relative;
 left: 1100px;
 bottom:20px;

}
 
 .btn,
 .delete-btn{
    width: 50%;
    border-radius: 5px;
    padding:10px 30px;
    color:var(--white);
    display: inline;
    text-align: center;
    cursor: pointer;
    font-size: 20px;
    background-color: green;
 }
 
 .btn{
   background-color: blue;
   width: 35%;
   margin: 0px 100px;
 }
 
 .btn:hover{
    background-color: var(--dark-blue);
 }
 
 .delete-btn{
    background-color: var(--red);
   
   

 }
 
 .delete-btn:hover{
    background-color: var(--dark-red);
 }
 
 .message{
    margin:10px 0;
    width: 100%;
    border-radius: 5px;
    padding:10px;
    text-align: center;
    background-color: var(--red);
    color:var(--white);
    font-size: 20px;
 }
 
 .form-container{
    min-height: 100vh;
    background-color: var(--light-bg);
    display: flex;
    align-items: center;
    justify-content: center;
    padding:20px;
 }
 
 .form-container form{
    padding:20px;
    background-color: var(--white);
    box-shadow: var(--box-shadow);
    text-align: center;
    width: 500px;
    border-radius: 5px;
 }
 
 .form-container form h3{
    margin-bottom: 10px;
    font-size: 30px;
    color:var(--black);
    text-transform: uppercase;
 }
 
 .form-container form .box{
    width: 100%;
    border-radius: 5px;
    padding:12px 14px;
    font-size: 18px;
    color:var(--black);
    margin:10px 0;
 }
 
 .form-container form p{
    margin-top: 15px;
    font-size: 20px;
    color:var(--black);
 }
 
 .form-container form p a{
    color:var(--red);
 }
 
 .form-container form p a:hover{
    text-decoration: underline;
 }
 
 .container{
    min-height: 100vh;
    background-color: gainsboro;
    display: flex;
   
 } 
 
 #profile{
   height: 150px;
   width: 150px;
   border-radius: 50%;
   margin: 20px 180px;
}
 .container .profile{
    padding:20px;
    background-color: var(--white);
    box-shadow: var(--box-shadow);
    text-align: center;
    width: 400px;
    border-radius: 5px;
 }
 
 .container .profile img{
    height: 130px;
    width: 150px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 5px;
 }
 
 .container .profile h3{
    margin:5px 0;
    font-size: 20px;
    color:var(--black);
 }
 
 .container .profile p{
    margin-top: 20px;
    color:var(--black);
    font-size: 20px;
 }
 
 .container .profile p a{
    color:var(--red);
 }
 
 .container .profile p a:hover{
    text-decoration: underline;
 }
 
 .update-profile{
    min-height: 100vh;
    background-color: var(--light-bg);
    display: flex;
    align-items: center;
    justify-content: center;
    padding:20px;
 }
 
 .update-profile form{
    padding:20px;
    background-color: var(--white);
    box-shadow: var(--box-shadow);
    text-align: center;
    width: 700px;
    border-radius: 5px;
    margin: 0px 250px;
    width:600px;
    border: 1px solid white;
    background-color: white;
 }
 
 .update-profile form img{
    height: 200px;
    width: 200p;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 5px;
 }
 
 .update-profile form .flex{
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
    gap:15px;
 }
 
 .update-profile form .flex .inputBox{
    width: 49%;
 }
 
 .update-profile form .flex .inputBox span{
    text-align: left;
    display: block;
    margin-top: 15px;
    font-size: 17px;
    color:var(--black);
 }
 
 .update-profile form .flex .inputBox .box{
    width: 100%;
    border-radius: 5px;
    background-color: var(--light-bg);
    padding:12px 14px;
    font-size: 17px;
    color:var(--black);
    margin-top: 10px;
 }
 
 @media (max-width:650px){
    .update-profile form .flex{
       flex-wrap: wrap;
       gap:0;
    }
    .update-profile form .flex .inputBox{
       width: 100%;
    }
 }
   </style>

</head>
<body>
   
<div class="heading">
      <div class="title">
         <h2>Weaver</h2 >
        </div>
        <?php
            if (isset($fetch['fname'])) {
                echo '<h3>Welcome ' . $fetch['fname'] . ' </h3>';
            }
         ?>
   </div>
   <div class="container">
    <div class="navbar">
        <ul>
            <li><a href="weaver_home.php">HOME</a></li>
           <li><a href="profile.php">PROFILE</a></li>
           <li><a href="wev_feedback.html">FEEDBACK</a></li>
           <li><a href="loan_request_form.php">LOAN REQUEST</a></li>
           <li><a href="view_salary.php">REPORT</a></li>
           <li><a href="query.php">QUERIES FORM</a></li>
           <li><a href="index.html">LOGOUT</a></li>
        </ul>
     </div>
    
<div class="update-profile">


   <?php
      $select = mysqli_query($conn, "SELECT * FROM `wev_reg` WHERE id = '$user_id'") or die('query failed');
      if(mysqli_num_rows($select) > 0){
         $fetch = mysqli_fetch_assoc($select);
      }
   ?>

   <form action="" method="post" enctype="multipart/form-data">
      <?php
         if($fetch['image'] == ''){
            echo '<img src="images/default-avatar.png">';
         }else{
            echo '<img src="uploaded_img/'.$fetch['image'].'" id="profile">';
         }
         if(isset($message)){
            foreach($message as $message){
               echo '<div class="message">'.$message.'</div>';
            }
         }
      
      ?>
      <div class="flex">
         <div class="inputBox">
            <span>FirstName :</span>
            <input type="text" name="update_fname" value="<?php echo $fetch['fname']; ?>" class="box">
            <span>LastName :</span>
            <input type="text" name="update_lname" value="<?php echo $fetch['lname']; ?>" class="box">
            <span>Age :</span>
            <input type="text" name="update_age" value="<?php echo $fetch['age']; ?>" class="box">
            <span>Number :</span>
            <input type="text" name="update_number" value="<?php echo $fetch['number']; ?>" class="box">
         </div>
            <div class="inputBox">
            <span>Address :</span>
            <input type="text" name="update_address" value="<?php echo $fetch['address']; ?>" class="box">
            <span>Email :</span>
            <input type="email" name="update_email" value="<?php echo $fetch['email']; ?>" class="box">
            <span>Update your pic :</span>
            <input type="file" name="update_image" accept="image/jpg, image/jpeg, image/png" class="box">
         </div>
      </div>
      <input type="submit" value="update profile" name="update_profile" class="btn">
      <!-- <a href="profile.php" class="delete-btn">go back</a> -->
   </form>

</div>
<div>
</body>
</html>