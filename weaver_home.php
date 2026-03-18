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

// Logout logic
if(isset($_POST['logout'])){
    // Unset all session variables
    
    // Redirect to login page
    header("Location: login.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weaver Home Page</title>
    <style>
        *{
    padding: 0px;
    margin: 0px;
    box-sizing: border-box;
}
body{
    align-items: center;
    
    /* background-color: gainsboro; */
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
.container{
    display:flex;
    flex-direction: row;
}
h4{
  font-size: 40px;
}
h1{
    margin: 100px 0px;
    color: white;
}
.notification {
    background-color: #dff0d8;
    border: 1px solid #3c763d;
    color: #3c763d;
    padding: 10px;
    margin-bottom: 5px;
}
p{
    font-size: 20px;
}
.slideshow-container {
  max-width: 1200px;
  position: relative;
}

/* Caption text */

/* The dots/bullets/indicators */
.dot {
  height: 15px;
  width: 15px;
  margin: 0 2px;
  background-color: #bbb;
  border-radius: 50%;
  display: inline-block;
  transition: background-color 0.6s ease;
}

.active {
  background-color: #717171;
}

/* Fading animation */
.fade {
  animation-name: fade;
  animation-duration: 1.5s;
}

@keyframes fade {
  from {opacity: .4} 
  to {opacity: 1}
}

/* On smaller screens, decrease text size */
@media only screen and (max-width: 300px) {
  .text {font-size: 11px}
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
   <?php
   $notificationsQuery = mysqli_query($conn, "SELECT * FROM `user_notifications` WHERE user_id = '$user_id'");

   // Check if the query was successful
   if ($notificationsQuery) {
       // Check if there are notifications
       if (mysqli_num_rows($notificationsQuery) > 0) {
           // Display notifications
           while ($notification = mysqli_fetch_assoc($notificationsQuery)) {
               echo '<div class="notification">' . $notification['message'] . '</div>';
           }
   
           // Clear notifications after displaying
           $clearNotificationsSql = "DELETE FROM user_notifications WHERE user_id = '$user_id'";
           $conn->query($clearNotificationsSql);
       }
   } else {
       echo "Error fetching notifications: " . mysqli_error($conn);
   }
    ?>
     <div class="container">
    <div class="navbar">
        <ul>
            <li><a href="#">HOME</a></li>
           <li><a href="profile.php">PROFILE</a></li>
           <li><a href="wev_feedback.php">FEEDBACK</a></li>
           <li><a href="loan_details.php">LOAN DETAILS</a></li>
           <li><a href="view_salary.php">REPORT</a></li>
           <li><a href="query.php">QUERIES FORM</a></li>
           <li><a href="index.html">LOGOUT</a></li>
        </ul>
     </div>
     <div>
     <div class="slideshow-container">
     <div class="slideshow-container">

<div class="mySlides fade">
  <img src="./img/weaver.jpg" height="400px" width="100%">
</div>

<div class="mySlides fade">
  <img src="./img/1704624655980.jpg" height="400px" width="100%">
</div>

<div class="mySlides fade">
  <img src="./img/home.jpg" height="400px" width="100%">
</div>

</div>
<br>

<div style="text-align:center">
  <span class="dot"></span> 
  <span class="dot"></span> 
  <span class="dot"></span> 
</div>

        <center>
    <h4>Aboutus</h4>
    <p>The Integrated weavers system project is a web application designed to streamline interactions for admin can overseeing the weavers operation. Weavers can view their profile, displaying basic details, savings, loan information, and the quantity of products woven this month. The admin credits the weavers' wages for their work, notifying them through this website. Admin can also post the products through this web application, they can update products on daily basis. Admin and Weavers can view their monthly income and also check their yearly income or profit through this website. This website creates a user-friendly experience. Admin can manage stock delivery, orders and they can add, update, and manage daily stock. Customers can tell the feedback for their product through this website. The individual weavers can post their products such as silk saree, cotton saree, silk dhoti on this web application, facilitating sales to the customers. Customers can search for specific product types, add items to their shipping cart, view shipping details, place order, feedback and rating their product. The website provides information on product delivery. Additionally, the project allows weavers to sell their machinery by listing it on this web application, enabling all weavers to easily sell their products. Weavers Organization this is useful for all Weavers can report or raise quires for any issues through this website, this can be helpful to solve the problem immediately by the owner.</p>
</center>
    </div>
     </div>
     <script>
let slideIndex = 0;
showSlides();

function showSlides() {
  let i;
  let slides = document.getElementsByClassName("mySlides");
  let dots = document.getElementsByClassName("dot");
  for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";  
  }
  slideIndex++;
  if (slideIndex > slides.length) {slideIndex = 1}    
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex-1].style.display = "block";  
  dots[slideIndex-1].className += " active";
  setTimeout(showSlides, 2000); // Change image every 2 seconds
}
</script>

</body>
</html>
