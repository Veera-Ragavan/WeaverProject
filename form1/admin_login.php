<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$adminUsername = 'admin';
$adminPassword = 'admin123';
$userid = $_POST['userid'];
$password =$_POST['password'];
if ($userid === $adminUsername && $password === $adminPassword) {
    // Successful login
    header('Location: admin_home.php'); // Redirect to the home page
    exit();
}
    // Invalid login
else{
      echo "<h3>Invalid Username or Password</h3>";
}
 
}
?>
<style>
  h3{
  
    text-align:center;
    color:red;
    margin-bottom:20px;
  }
</style>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ad_log.css">
    <title>Login</title>
</head>
<body>
  <div class="signup-form">
    <img src="ad_log.jpg" class="sgin" alt="Picture">
    <form action="" method="POST" enctype="multipart/form-data" action="admin_login.php">
    <h2 class="heading">Admin Login</h2>
    
    <div class="input-container">
      <label >User Name : </label>
      <input type="text"  name="userid" id="userid" size="27" placeholder="Enter Username" required>
    </div>
    <div class="input-container">
      <label >Password : </label>
      <input type="password" id="password" name="password" size="27" placeholder="Enter Password" required>
    </div>
    <div>
      <button type="submit" class="submit">Sign Up</button>
    </div>
  </form>
</div>
</body>
</html>
