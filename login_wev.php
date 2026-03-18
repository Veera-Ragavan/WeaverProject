<?php

include 'config.php';
session_start();

if(isset($_POST['submit'])){

   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $upswd1 = mysqli_real_escape_string($conn, ($_POST['upswd1']));
   $select = mysqli_query($conn, "SELECT id FROM `wev_reg` WHERE email = '$email' AND upswd1 = '$upswd1'") or die('query failed');
   

if ($select->num_rows > 0) {
    $row = $select->fetch_assoc();
    $user_id = $row['id'];
    $_SESSION['user_id'] = $user_id;
}

    


   $status="";

// Set the user ID in the session

   $select = mysqli_query($conn, "SELECT * FROM `wev_reg` WHERE email = '$email' AND upswd1 = '$upswd1'") or die('query failed');

   if ($select->num_rows > 0) 
   { 
    while($row = $select->fetch_assoc()) 
    { 
        $status = $row["status"]; 
    }

    if ($status != "Approved") 
    {
        $message[] = "<p>Your request has not been approved yet. Please wait for admin approval !</p>";
    } 
    else{
        header("Location: weaver_home.php");

    }
    
}
    else {
        // Display an error message for invalid credentials
        $message[] = "<p>Invalid email or password. Please try again.</p>";
    }
    $conn->close(); 

}
      



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
      body{
    width: 100%;
    height: 100vh;
    font-family: sans-serif;
    align-content: center;
    background: url(./images/wev.jpg);
background-repeat: no-repeat;
background-size: cover;
    overflow-y: hidden;
}
.signup{
    width: 400px;
    height: 900px;
    margin: auto;
    background-color: transparent;
    border: 1px solid rgba(196, 163, 163, 0.724);
    border-radius: 3px;
}
.login{
    width: 400px;
    height: 350px;
    border: 1px solid none;
    position: relative;
    left: 160px;
    top: 5px;
    padding: 10px 10px;
    border-radius: 3px; 
    background-color: rgb(216, 210, 210);
}

h1{
    text-align: center;
    color:black;
}
form{
    width: 320px;
    margin-left: 20px;
}
form label{
    display: flex;
    margin-top: 20px;
    font-size: 18px;
}
form input{
    width: 100%;
    padding: 7px;
    border: none;
    background-color: transparent;
    border: 1px solid gray;
    border-radius: 6px;
    outline:none;
    font-size:15px;
}
button[type="submit"]{
    width: 200px;
    height: 35px;
    margin-top: 20px;
    margin-left:50px;
    border: none;
    background-color: #ff7200;
    color: white;
    font-size: 18px;
    cursor: pointer;
    
}
button[type="submit"]:hover{
    color: white;
    background: rgb(13,211,247);
}
p{
    text-align: center;
    padding-top: 0px;
    font-size: 18px;
}
span{
    color: black;
    font-size:15px;
}
.message{
    border: 1px solid red;
    width:210px;
    padding:10px 50px;
    border-radius: 6px;
    background-color: red;
    color:white;
    margin: 0px auto;
}
    </style>
</head>
<body>
<?php
    if(isset($message)){
         foreach($message as $message){
            echo '<div class="message">'.$message.'</div>';
         }
      }
      ?>
    <div class="login">
        <form action="" method="POST" enctype="multipart/form-data">
        <h1 align="center">LOGIN NOW</h1>
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter Your Emailid" id="email" required>

            <label>Password</label>
            <input type="password" name="upswd1" placeholder="Enter Your Password" id="upswd1" required><br>
            <button type="submit" name="submit" id="loginForm" >Login</button> 
            <p>Not have an account?<a href="wev_reg.html">Signup Here</a></p>
        </form>
        
    </div>
</body>
</html>