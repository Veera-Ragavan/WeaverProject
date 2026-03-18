<?php

include 'config.php';
session_start();
$user_id = $_SESSION['user_id'];

if(isset($_POST['update_profile'])){

   $update_fullname = mysqli_real_escape_string($conn, $_POST['update_fullname']);
   $update_number = mysqli_real_escape_string($conn, $_POST['update_number']);
  
   $update_email = mysqli_real_escape_string($conn, $_POST['update_email']);

   mysqli_query($conn, "UPDATE `users` SET name = '$update_fullname', phone = '$update_number', email = '$update_email' WHERE id = '$user_id'") or die('query failed');

   header('Location:index_buyer.php');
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
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
 
   <link rel="stylesheet" href="seller_style.css">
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

a{
   text-decoration: none;
   width: 100%;
   color: purple;
}
a:hover{
   color: black;
}

 
 .btn{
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
   width: 50%;
   margin: 0px 100px;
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
 .box{
    border: 1px solid black;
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

<?php include 'seller_header.php'; ?>

<div class="container">
<div class="update-profile">


   <?php
      $select = mysqli_query($conn, "SELECT * FROM `users` WHERE id = '$user_id'") or die('query failed');
      if(mysqli_num_rows($select) > 0){
         $fetch = mysqli_fetch_assoc($select);
      }
   ?>

   <form action="" method="post" enctype="multipart/form-data">
      <div class="flex">
         <div class="inputBox">
            <span>fullName :</span>
            <input type="text" name="update_fullname" value="<?php echo $fetch['name']; ?>" class="box">
            <span>Number :</span>
            <input type="text" name="update_number" value="<?php echo $fetch['phone']; ?>" class="box">
         </div>
         <div class="inputBox">
            <span>Email :</span>
            <input type="email" name="update_email" value="<?php echo $fetch['email']; ?>" class="box">
            <span>Role:</span>
            <select name="role" class="box" required>
                <option value="buyer">Buyer</option>
                <option value="seller">Seller</option>
            </select>
         </div>
      </div>
      <input type="submit" value="update profile" name="update_profile" class="btn">
      
      <!-- <a href="profile.php" class="delete-btn">go back</a> -->
   </form>
</div>
    </div>
</body>
</html>