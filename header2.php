<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>
   <style>
      .sub-menu-link p{
   width: 100%;
   font-size:18px;
   color: black;
}
   </style>
</head>
<body>

<?php
// Include protection mechanism to ensure the user is logged in

// Include header
include 'config.php';
// Check if the user is logged in and is a seller (you may need to adapt this based on your login mechanism)


// Include database connection
$conn = new mysqli("localhost", "root", "", "weaveradmin"); // Update with your database credentials

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the logged-in seller's ID from the session
$seller_id = $_SESSION["user_id"];

// Fetch seller's profile information
$sql = "SELECT * FROM users WHERE id = '$seller_id'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
   $row = $result->fetch_assoc();
}


?>
<header class="header">

   <div class="flex">

      <a href="#" class="logo">Welcome Buyer</a>
      <?php
      $buyer_id = $_SESSION["user_id"];
      $sql = "SELECT * FROM cart WHERE buyer_id = '$buyer_id'";
      $result = $conn->query($sql);
      $row_count = mysqli_num_rows($result);

      ?>

      <nav class="navbar">
        <div>
         <a href="machinery.php">Machineries</a>
         <a href="index_buyer.php">Colths</a>
         <a href="order_history_buyer.php">Order History</a>
         <?php
            $count_wishlist_items = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE buyer_id = '$buyer_id'");
            $row_wish = mysqli_num_rows($count_wishlist_items);

            $count_cart_items = mysqli_query($conn, "SELECT * FROM `cart` WHERE buyer_id = '$buyer_id'");
            $row_cart = mysqli_num_rows($count_cart_items);
         ?>
         <div id="menu-btn" class="fas fa-bars"></div>
         <a href="search_page.php"><i class="fas fa-search"></i></a>
         <a href="wishlist.php"><i class="fas fa-heart"></i><span>(<?= $row_wish; ?>)</span></a>
         <a href="cart.php"><i class="fas fa-shopping-cart"></i><span>(<?= $row_cart; ?>)</span></a>

         <div id="menu-btn" class="fas fa-bars"></div>
         <img src="uploaded_img/user.png" class="user-pic" onclick="toggleMenu()"> 
         

</div>
         <div class="sub-menu-wrap" id="subMenu">
            <div class="sub-menu">
               <div class="user-info">
                  <img src="uploaded_img/user.png">
                 <?php
                 
                 echo "<h2>" .$row["name"]. "</h2>";
                 ?>
               </div>
               <hr>

               <a href="buyer_profile.php" class="sub-menu-link">
                  <img src="uploaded_img/profile.png">
                  <p>Profile</p>
                  <span>></span>
               </a>
               <a href="log.html" class="sub-menu-link">
                  <img src="uploaded_img/logout.png">
                  <p>Logout</p>
                  <span>></span>
               </a>
            </div>
         </div>
</div>
      </nav>
</div>
      <script>
         let subMenu = document.getElementById("subMenu");

         function toggleMenu(){
            subMenu.classList.toggle("open-menu");
         }
         </script>
</header>

</body>
</html>